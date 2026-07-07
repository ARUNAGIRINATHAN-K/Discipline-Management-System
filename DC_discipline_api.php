<?php

header('Content-Type: application/json; charset=utf-8');
include 'db-connection.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

// Use Indian Standard Time consistently for all server-generated timestamps.
date_default_timezone_set('Asia/Kolkata');
//1)ADMIN HIGH ALERT_session 
// Align MySQL session timezone too (affects TIMESTAMP/CURRENT_TIMESTAMP usage).
if (isset($db) && ($db instanceof mysqli)) {
    $db->query("SET time_zone = '+05:30'");
}
/* ==== ==== +/*
/* ============================================================
   1) ADMIN SETS ACADEMIC YEAR + SEMESTER START/END DATES
      → Odd and Even semesters individually
   ============================================================ */
if (isset($_POST['set_academic_year'])) {
    $_SESSION['academic_year'] = trim($_POST['academic_year']);
}

if (isset($_POST['set_semester_dates'])) {
    // Odd Semester
    $_SESSION['sem1_start'] = $_POST['sem1_start']; // format: Y-m-d
    $_SESSION['sem1_end']   = $_POST['sem1_end'];   // format: Y-m-d

    // Even Semester
    $_SESSION['sem2_start'] = $_POST['sem2_start'];
    $_SESSION['sem2_end']   = $_POST['sem2_end'];
}
if (empty($_SESSION['academic_year'])) {
    $_SESSION['academic_year'] = '2025-2026';
}

if (empty($_SESSION['sem1_start'])) {
    $_SESSION['sem1_start'] = '2025-07-24';
}
if (empty($_SESSION['sem1_end'])) {
    $_SESSION['sem1_end']   = '2026-01-07';
}

// Provide reasonable defaults for even semester (can be adjusted via admin UI)
if (empty($_SESSION['sem2_start'])) {
    $_SESSION['sem2_start'] = '2026-01-08';
}
if (empty($_SESSION['sem2_end'])) {
    $_SESSION['sem2_end']   = '2026-06-30';
}
$activeAcademicYear = $_SESSION['academic_year'] ?? null;

/* ============================================================
   2) DETERMINE MAX SEMESTERS BY DEPARTMENT
   ============================================================ */
function getMaxSemesters($dept)
{
    if (!$dept) return 8; // Default UG

    $dept = strtolower(trim($dept));

    $pgKeywords = [
        'mba',
        'master of business administration',
        'mca',
        'master of computer applications'
    ];

    foreach ($pgKeywords as $k) {
        if (strpos($dept, $k) !== false) {
            return 4; // PG
        }
    }

    return 8; // UG
}

/* ============================================================
   3) DETERMINE SEMESTER PART (1 OR 2) USING ENTRY DATE
      → Checks both odd and even semester dates
   ============================================================ */
function getSemesterPartFromSession($entryDate)
{
    $entryDate = date('Y-m-d', strtotime($entryDate));

    if (isset($_SESSION['sem1_start'], $_SESSION['sem1_end'])) {
        if ($entryDate >= $_SESSION['sem1_start'] && $entryDate <= $_SESSION['sem1_end']) {
            return 1; // Odd Semester
        }
    }

    if (isset($_SESSION['sem2_start'], $_SESSION['sem2_end'])) {
        if ($entryDate >= $_SESSION['sem2_start'] && $entryDate <= $_SESSION['sem2_end']) {
            return 2; // Even Semester
        }
    }

    return null; // Could not match
}

/* ============================================================
   4) MAIN FUNCTION: COMPUTE ACADEMIC YEAR, SEMESTER, YEAR
   ============================================================ */
function computeAcademicAndSemester($entryDate, $batchStartYear, $dept)
{
    if (session_status() === PHP_SESSION_NONE)
        session_start();

    $academic_year = $_SESSION['academic_year'] ?? null;
    if (!$academic_year) {
        return ['academic_year' => null, 'semester' => null, 'year' => null];
    }

    if (!$batchStartYear || !$entryDate) {
        return ['academic_year' => $academic_year, 'semester' => null, 'year' => null];
    }

    // STEP 1: Determine semPart (1 or 2)
    $semPart = getSemesterPartFromSession($entryDate) ?? 1;

    // STEP 2: UG = 8 sem, PG = 4 sem
    $maxSemester = getMaxSemesters($dept);

    // STEP 3: Determine academic year offset relative to batch start.
    // We align academic years to Jul-Dec (semPart=1) and Jan-Jun (semPart=2).
    $entryTs = strtotime($entryDate);
    $entryYear = (int)date('Y', $entryTs);
    $entryMonth = (int)date('n', $entryTs);

    // If we are in the Jan-Jun window (semPart 2), the academic year effectively started the previous calendar year.
    $academicYearStartYear = ($semPart === 2) ? ($entryYear - 1) : $entryYear;

    $yearDiff = $academicYearStartYear - (int)$batchStartYear;
    if ($yearDiff < 0) $yearDiff = 0;

    // STEP 4: Final semester = (yearDiff * 2) + semPart
    $semester = ($yearDiff * 2) + $semPart;
    if ($semester < 1) $semester = 1;
    if ($semester > $maxSemester) $semester = $maxSemester;

    // STEP 5: Convert to YEAR label (I/II/III/IV)
    $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
    $yearNo = (int)ceil($semester / 2);
    $yearLabel = $map[$yearNo] ?? null;

    return [
        'academic_year' => $academic_year,
        'semester'      => $semester,
        'year'          => $yearLabel
    ];
}

/* ============================================================
   5) Helper function: Cleaner usage
   ============================================================ */
function computeAcademicDetailsAuto($entryDate, $batchStartYear, $dept)
{
    return computeAcademicAndSemester($entryDate, $batchStartYear, $dept);
}

/* ============================================================
   6) Send Email Notification for Unlock
   ============================================================ */
/**
 * Send automated email notification when a record is unlocked
 * @param mysqli $db Database connection
 * @param array $staffData Student data (sreg_no, s_name, dept, year, batch)
 * @param string|null $feedback Optional coordinator feedback
 * @param string $scope Unlock type: 'remark' or 'close'
 * @param string|null $recipientEmail Email address to send to
 * @param array|null $mentorDetails Mentor details array with 'name' and 'email'
 * @return bool True if email sent successfully, false otherwise
 */
function sendUnlockNotificationEmail($db, $staffData, $feedback = null, $scope = 'remark', $recipientEmail = null, $mentorDetails = null)
{
    try {
        // Log function call
        error_log("[sendUnlockNotificationEmail] Function called with scope: " . $scope);

        // Use unified send_simple_email helper (no separate config file)
        require_once __DIR__ . '/send_simple_email.php';

        // From address defaults (can be overridden when calling send_simple_email)
        $fromEmail = '927623bit120@mkce.ac.in';
        $fromName  = 'KR CONNECT - MKCE';

        // Extract staff details
        $staffRegNo = $staffData['sreg_no'] ?? '';
        $staffName = $staffData['s_name'] ?? 'Student';
        $dept = $staffData['dept'] ?? '';
        $year = $staffData['year'] ?? '';
        $batch = $staffData['batch'] ?? '';

        error_log("[sendUnlockNotificationEmail] Student data - RegNo: {$staffRegNo}, Name: {$staffName}");

        if (empty($staffRegNo)) {
            error_log("[sendUnlockNotificationEmail] FAILED: Missing registration number");
            return false;
        }

        // Resolve email address (default to test override when not provided)
        $toEmail = $recipientEmail ?: '927623bit120@mkce.ac.in';

        error_log("[sendUnlockNotificationEmail] Preparing to send email TO: {$toEmail}");

        // Determine unlock type
        $unlockType = ($scope === 'close') ? 'Close Window' : 'Remark Window';
        $actionLabel = 'Unlocked';
        $statusColor = '#17a2b8'; // Info blue color
        $buttonGradient = '135deg, #17a2b8 0%, #138496 100%';
        $borderColor = '#138496';

        // Determine recipient name and email greeting based on scope
        if ($scope === 'close') {
            // For department close
            $recipientName = 'Department Coordinator';
            $greeting = "Dear <strong style='color: {$statusColor};'>Department Coordinator</strong>,";
            $emailIntro = "We would like to inform you that the discipline record for student <strong>{$staffName} ({$staffRegNo})</strong> has been unlocked for <strong style='color: {$statusColor};'>{$unlockType}</strong> by the Discipline Coordinator.";
        } else {
            // For mentor remark
            if ($mentorDetails && !empty($mentorDetails['name'])) {
                $recipientName = $mentorDetails['name'];
                $greeting = "Dear <strong style='color: {$statusColor};'>{$recipientName}</strong>,";
                $emailIntro = "We would like to inform you that your mentee's discipline record has been unlocked for <strong style='color: {$statusColor};'>{$unlockType}</strong> by the Discipline Coordinator.";
            } else {
                // Fallback if mentor details not available
                $recipientName = $staffData['mentor'] ?? 'Mentor';
                $greeting = "Dear <strong style='color: {$statusColor};'>{$recipientName}</strong>,";
                $emailIntro = "We would like to inform you that your mentee's discipline record has been unlocked for <strong style='color: {$statusColor};'>{$unlockType}</strong> by the Discipline Coordinator.";
            }
        }

        // Build student details HTML
        $detailsHtml = '';
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d; border-bottom: 1px solid #e9ecef;'><strong>Registration No:</strong></td><td style='padding: 10px 0; text-align: right; border-bottom: 1px solid #e9ecef;'>{$staffRegNo}</td></tr>";
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d; border-bottom: 1px solid #e9ecef;'><strong>Student Name:</strong></td><td style='padding: 10px 0; text-align: right; border-bottom: 1px solid #e9ecef;'>{$staffName}</td></tr>";
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d; border-bottom: 1px solid #e9ecef;'><strong>Department:</strong></td><td style='padding: 10px 0; text-align: right; border-bottom: 1px solid #e9ecef;'>{$dept}</td></tr>";
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d; border-bottom: 1px solid #e9ecef;'><strong>Year:</strong></td><td style='padding: 10px 0; text-align: right; border-bottom: 1px solid #e9ecef;'>{$year}</td></tr>";
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d; border-bottom: 1px solid #e9ecef;'><strong>Batch:</strong></td><td style='padding: 10px 0; text-align: right; border-bottom: 1px solid #e9ecef;'>{$batch}</td></tr>";
        $detailsHtml .= "<tr><td style='padding: 10px 0; color: #6c757d;'><strong>Unlock Type:</strong></td><td style='padding: 10px 0; text-align: right;'>{$unlockType}</td></tr>";

        // Email subject
        $subject = "Record Unlocked - {$unlockType} | KR CONNECT";

        // Email body HTML template
        $message = "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Record Unlocked - {$unlockType}</title>
</head>
<body style='margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;'>
    <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='100%'>
        <tr>
            <td style='padding: 20px 0;'>
                <table role='presentation' cellspacing='0' cellpadding='0' border='0' width='600' style='margin: 0 auto; background-color: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); overflow: hidden;'>

                    <!-- Header -->
                    <tr>
                        <td style='background: linear-gradient(135deg, #1565c0 0%, #0d47a1 100%); padding: 30px; text-align: center;'>
                            <h1 style='color: white; margin: 0; font-size: 26px; font-weight: bold; text-shadow: 0 2px 4px rgba(0,0,0,0.3);'>
                                <span style='background-color: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 25px;'>KR CONNECT</span>
                            </h1>
                            <p style='color: #e3f2fd; margin: 10px 0 0 0; font-size: 16px;'>
                                M. Kumarasamy College of Engineering
                            </p>
                        </td>
                    </tr>

                    <!-- Status Badge -->
                    <tr>
                        <td style='padding: 0;'>
                            <div style='background-color: #e7f6fd; border-left: 5px solid {$statusColor}; padding: 20px; margin: 20px; border-radius: 8px; text-align: center;'>
                                <h2 style='color: {$statusColor}; margin: 0; font-size: 22px;'>
                                    <span style='background-color: {$statusColor}; color: white; padding: 8px 20px; border-radius: 25px; font-size: 16px;'>{$actionLabel}</span>
                                    <br><br>Record {$unlockType} Unlocked
                                </h2>
                            </div>
                        </td>
                    </tr>

                    <!-- Main Content -->
                    <tr>
                        <td style='padding: 0 30px;'>
                            <div style='color: #333; line-height: 1.6; font-size: 16px;'>
                                <p style='margin: 0 0 20px 0; font-size: 18px;'>{$greeting}</p>

                                <p style='margin: 0 0 25px 0;'>
                                    {$emailIntro}
                                </p>

                                <!-- Student Details -->
                                <div style='background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; padding: 25px; margin: 25px 0; border: 2px solid #dee2e6;'>
                                    <h3 style='color: #495057; margin: 0 0 20px 0; font-size: 18px; text-align: center;'>
                                        <span style='background-color: #6c757d; color: white; padding: 6px 15px; border-radius: 20px; font-size: 14px;'>STUDENT DETAILS</span>
                                    </h3>
                                    <table style='width: 100%; border-collapse: collapse;'>
                                        {$detailsHtml}
                                    </table>
                                </div>

                                " . (!empty($feedback) ? "
                                <!-- Feedback Section -->
                                <div style='background-color: #fff3cd;
                                            border-radius: 10px;
                                            padding: 20px;
                                            margin: 25px 0;
                                            border-left: 4px solid {$statusColor};'>

                                    <h4 style='color: #856404;
                                            margin: 0 0 15px 0;
                                            font-size: 16px;
                                            font-weight: bold;'>
                                        COORDINATOR FEEDBACK
                                    </h4>

                                    <div style='background: #fff;
                                                border: 1px solid #ffeeba;
                                                padding: 12px 15px;
                                                border-radius: 8px;
                                                font-size: 14px;
                                                color: #856404;'>
                                        <strong style='color:#856404;'>Comment:</strong><br>
                                        " . htmlspecialchars($feedback) . "
                                    </div>

                                </div>
                                " : "") . "

                                <!-- Action Required -->
                                <div style='background-color: #d1ecf1; border-radius: 10px; padding: 20px; margin: 25px 0; border-left: 4px solid #17a2b8; text-align: center;'>
                                    <h4 style='color: #0c5460; margin: 0 0 10px 0; font-size: 16px;'>
                                        <span style='background-color: #17a2b8; color: white; padding: 6px 12px; border-radius: 15px; font-size: 14px;'>ACTION REQUIRED</span>
                                    </h4>
                                    <p style='margin: 10px 0 0 0; color: #0c5460; font-weight: bold;'>
                                        " . ($scope === 'close'
                                            ? "Please proceed to close the record within the given timeframe."
                                            : "Please add your remarks for this record within the given timeframe.") . "
                                    </p>
                                </div>

                                <p style='margin: 25px 0 0 0;'>
                                    <strong>Regards,</strong><br>
                                    <span style='color: #888; font-size: 14px;'>Discipline Coordinator, MKCE</span>
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Access Portal Button -->
                    <tr>
                        <td style='padding: 30px; text-align: center;'>
                            <a href='https://krconnect.mkce.ac.in'
                                style='background:linear-gradient({$buttonGradient});
                                    color:white;padding:15px 35px;text-decoration:none;
                                    border-radius:30px;font-size:16px;border:2px solid {$borderColor};'>
                                Access KR CONNECT Portal
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style='background-color: #2c3e50; padding: 25px; text-align: center;'>
                            <p style='color: #bdc3c7; margin: 0; font-size: 14px;'>
                                <span style='background-color: rgba(255,255,255,0.1); padding: 4px 8px; border-radius: 10px; margin-right: 5px; font-size: 12px;'>Discipline</span>
                                © 2025 KR Connect | M. Kumarasamy College of Engineering
                            </p>
                            <p style='color: #95a5a6; margin: 10px 0 0 0; font-size: 12px;'>
                                This is an automated notification. Please do not reply to this message.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>";

        error_log("[sendUnlockNotificationEmail] Attempting to send email via SMTP...");

        // Send using the simple helper
        $opts = [
            'from_email' => $fromEmail,
            'from_name'  => $fromName,
        ];
        $emailResult = send_simple_email($toEmail, $subject, $message, $opts);

        if ($emailResult) {
            error_log("[sendUnlockNotificationEmail] SUCCESS: Email sent to: {$toEmail}");
            return true;
        } else {
            error_log("[sendUnlockNotificationEmail] FAILED: Could not send email (transport error)");
            return false;
        }

    } catch (Exception $e) {
        error_log("[sendUnlockNotificationEmail] Exception caught: " . $e->getMessage());
        error_log("[sendUnlockNotificationEmail] Stack trace: " . $e->getTraceAsString());
        return false;
    } catch (Throwable $e) {
        // Catch any PHP errors that might occur
        error_log("[sendUnlockNotificationEmail] Throwable caught: " . $e->getMessage());
        error_log("[sendUnlockNotificationEmail] Stack trace: " . $e->getTraceAsString());
        return false;
    }
}

/**
 * Resolve mentor email from assigned staff or staff directory.
 * Tries staff id match first, then staff name match.
 */
function resolveMentorEmail(mysqli $db, $mentorValue)
{
    $mentorValue = trim((string)$mentorValue);
    if ($mentorValue === '') {
        return null;
    }

    $sql = "SELECT asg.d_email
            FROM assigned_staff asg
            LEFT JOIN staff s ON s.fac_id = asg.d_staff_id
            WHERE asg.d_status = 1
              AND asg.d_email IS NOT NULL
              AND asg.d_email <> ''
              AND (asg.d_staff_id = ? OR s.fac_name = ?)
            LIMIT 1";
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('ss', $mentorValue, $mentorValue);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    $email = $row['d_email'] ?? null;
    return $email ? trim($email) : null;
}



// Start session so we can read/write academic year selection
// if (session_status() === PHP_SESSION_NONE)
//     session_start();
// /**
//  * ALWAYS use server timezone to avoid device-date issues.
//  */
// date_default_timezone_set('Asia/Kolkata');

// // Automatically set `academic_year` in session if not already set.
// // Academic year runs June -> May. e.g. Jun-Dec 2025 and Jan-May 2026 both map to 2025-2026
// if (empty($_SESSION['academic_year'])) {
//     $serverDate = new DateTime("now", new DateTimeZone('Asia/Kolkata'));
//     $month = (int) date('n');
//     $year = (int) date('Y');
//     if ($month >= 6) {
//         $_SESSION['academic_year'] = $year . '-' . ($year + 1);
//     } else {
//         $_SESSION['academic_year'] = ($year - 1) . '-' . $year;
//     }
// }

// /**
//  * Compute academic_year (YYYY-YYYY), semester (1..8) and year label (I..IV)
//  * based on entry date and batch start year.
//  */
// function computeAcademicAndSemester($entryDate, $batchStartYear = null, $maxSemester = 8)
// {
//     // Ensure session is available and use session academic year as authoritative
//     if (session_status() === PHP_SESSION_NONE)
//         session_start();
//     $academic_year = $_SESSION['academic_year'] ?? null;

//     if (!$academic_year) {
//         return ['academic_year' => null, 'semester' => null, 'year' => null];
//     }

//     if (!$entryDate || !$batchStartYear) {
//         return ['academic_year' => $academic_year, 'semester' => null, 'year' => null];
//     }

//     try {
//         $dt = new DateTime($entryDate);
//     } catch (Exception $e) {
//         return ['academic_year' => $academic_year, 'semester' => null, 'year' => null];
//     }

//     $month = (int) $dt->format('n');
//     $year = (int) $dt->format('Y');

//     // Semester calculation based on batch start year and current date
//     $yearDiff = $year - (int) $batchStartYear;
//     if ($yearDiff < 0)
//         $yearDiff = 0;

//     // Jun-Nov -> first half (odd semester), Dec-May -> second half (even semester)
//     $semester = ($yearDiff * 2) + (($month >= 6 && $month <= 11) ? 1 : 2);
//     $semester = max(1, min($maxSemester, (int) $semester));

//     $yearNo = $yearDiff + 1;
//     $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
//     $yearLabel = $map[$yearNo] ?? null;

//     return [
//         'academic_year' => $academic_year,
//         'semester' => $semester,
//         'year' => $yearLabel
//     ];
// }

//dashboard-handler
// to get current day date
$today_date = $_POST['date'] ?? null; // Date("Y-m-d")

$start_date = $_POST['start_date'] ?? null;
$end_date = $_POST['end_date'] ?? null;
$Current_day = date("Y-m-d");
//$action = $_POST['action'] ?? null;
//$action = $_POST['action'] ?? $_GET['action'] ?? ($_REQUEST['action'] ?? '');


$action = $_REQUEST['action'] ?? null; // accept action from GET or POST (or other request sources)

// // Fallback so legacy callers that still use action_op continue to work
// if (!$action && $action_op) {
//     $action = $action_op;
// }

switch ($action) {

    case 'ha_read_all':
        ha_read_all($db);
        break;
    case 'yi_read_daywise_table':
        yi_selectrecords_date_range($db, $start_date, $end_date);
        break;
    case "read-daywise-table":
        selectrecords($db, $today_date, $end_date);
        break;
    case "dept-chart-read":
        readdeptchart($db, $today_date, $end_date);
        break;
    case "year-chart-read":
        readyearchart($db, $today_date, $end_date);
        break;
    case "issue-chart-read":
        readissuechart($db, $today_date, $end_date);
        break;
    case "cards-data-read":
        readcards($db, $today_date, $end_date, $Current_day);
        break;

    //report handler
    /*  case "current_read":
         fetchCurrentDayReport($db);
         break; */

    case "filter_read":
        fetchfilteredReport($db);
        break;
    case "get_department_dropdown_options":
        get_department_dropdown_options($db);
        break;
    case "get_year_dropdown_options":
        get_year_dropdown_options($db);
        break;
    case "get_issue_dropdown_options":
        get_issue_dropdown_options($db);
        break;
    case "get_occurrence_dropdown_options":
        get_occurrence_dropdown_options($db);
        break;
    case "get_status_dropdown_options":
        get_status_dropdown_options($db);
        break;
    case "get_mentor_dropdown_options":
        get_mentor_dropdown_options($db);
        break;
    case "get_academicYear_dropdown_options":
        get_academicYear_dropdown_options($db);
        break;
    case "get_semester_dropdown_options":
        get_semester_dropdown_options($db);
        break;
    case 'get_student_counts_by_dept':
        get_student_counts_by_dept($db);
        break;
    //timing -table
    case "read_timings":
        read_timings($db);
        break;
    case "create_timing":
        create_timing($db);
        break;
    case "edit_timing":
        edit_timing($db);
        break;
    case "delete_timing":
        delete_timing($db);
        break;
    //search student discipline records
    case 'read_all_records':
        read_all_records($db);
        break;
    // filter common feature - case
    case 'filter_by_sreg':
        $sreg_no = $_POST['sreg_no'] ?? '';
        filter_by_sreg($db, $sreg_no);
        break;
    //discipline view by student module - case
    case 'fetch_by_sreg':
        fetch_by_sreg($db, trim($_POST['sreg_no'] ?? ''));
        break;
    //highalert
    case 'ha_validate':
        ha_validate($db);
        break;

    case 'ha_read':
        ha_read($db);
        break;

    case 'ha_get':
        ha_get($db);
        break;

    case 'ha_update':
        ha_update($db);
        break;

    case 'ha_delete':
        ha_delete($db);
        break;

    case 'ha_submit':
        ha_submit($db);
        break;
    //discipline management
    case 'dm_read':
        action_read($db);
        break;

    case 'dm_create':
        action_create($db);
        break;

    case 'dm_edit':
        action_edit($db);
        break;

    case 'dm_delete':
        action_delete($db);
        break;

    case 'dm_fetch_departments':
        action_fetch_departments($db);
        break;

    case 'dm_fetch_staff':
        action_fetch_staff($db);
        break;

    case 'dm_list_staff':
        action_list_staff($db);
        break;

    case 'dm_assign_staff':
        action_assign_staff($db);
        break;

    case 'dm_edit_assigned_staff':
        action_edit_assigned_staff($db);
        break;

    case 'dm_delete_assigned_staff':
        action_delete_assigned_staff($db);
        break;

    case 'dm_fetch_assigned_staff':
        action_fetch_assigned_staff($db);
        break;
    //high authority
    case "get_highauth_dashboard_stats":
        get_highauth_dashboard_stats($db);
        break;

    case "get_highauth_initial_data":
        get_highauth_initial_data($db);
        break;

    case "get_highauth_suspension_data":
        get_highauth_suspension_data($db);
        break;
    case 'highauth_read_all_records':
        highauth_read_all_records($db);
        break;
    // filter common feature - case
    case 'highauth_filter_by_sreg':
        $sreg_no = $_POST['sreg_no'] ?? '';
        highauth_filter_by_sreg($db, $sreg_no);
        break;

    // get total number of students for higher authority report
    case 'highauth_get_total_students':
        highauth_get_total_students($db);
        break;


    //TEAM-01 SEARCH FILTER
    case 'dc_search_records':
        $operation = $_POST['operation'] ?? '';
        if ($operation === 'delete') {
            $s_id = $_POST['s_id'] ?? '';
            dc_search_records_delete($db, $s_id);
        } else {
            $sreg_no = $_POST['sreg_no'] ?? '';
            dc_search_records_filter($db, $sreg_no);
        }
        break;

        

    //TEAM-02 NEW
    case 'fetch_student':
        fetchStudent($db);
        break;
    case 'list_issues':
        listIssues($db);
        break;
    case 'fetch_pending':
        fetchPending($db);
        break;
    case 'fetch_closed':
        fetchClosed($db);
        break;
    case 'fetch_timings':
        fetchTimings($db);
        break;
    case 'read_validated':
        read_validated($db);
        break;


    case 'insert_yearly_inchage': // legacy spelling
    case 'insert_yearly':
        insertYearlyIncharge($db);
        break;

    case 'mentor_list':
        mentorList($db);
        break;

    case 'mentor_export':
        mentorExport($db);
        break;

    case 'mentor_remark':
        mentorRemark($db);
        break;

    case 'close_discipline':
        closeDiscipline($db);
        break;

    case 'check_remark_timeout':
        checkRemarkTimeout($db);
        break;

    case 'remark_request_by_mentor':
        remark_request_by_mentor($db);
        break;
    case 'request_unlock_hod':
        request_unlock_hod($db);
        break;
    case 'request_unlock_dept':
        request_unlock_dept($db);
        break;

    case 'list_unlock_requests':
        list_unlock_requests($db);
        break;

    case 'approve_unlock_request_mentor':
        remark_approve_for_mentor($db);
        break;
  

    case 'dc_reject_unlock_request':
        reject_unlock_request($db);
        break;
    
    case 'fetch_unlock_data':
        fetch_unlock_data($db);
        break;

    case 'check_unlock_status':
        check_unlock_status($db);
        break;

    case 'hod_unlock_timeout':
        hodUnlockTimeout($db);
        break;


    //TEAM-03

    case "get_dashboard_stats":
        get_dashboard_stats($db);
        break;

    case "get_initial_data":
        get_initial_data($db);
        break;

    case "get_suspension_data":
        get_suspension_data($db);
        break;

    case "get_default_advisor_data":
        get_default_advisor_data($db);
        break;

    case "get_advisor_data_by_date":
        get_advisor_data_by_date($db);
        break;

    case 'save_action_ajax':
    case 'save_action':
        save_action($db);




        // admin
    case 'reset-data':
        echo updateDisciplineStatus($db, 1, 'Reset');
        exit;

    case 'revoke-data':
        echo updateDisciplineStatus($db, 0, 'Revoke');
        exit;
    case 'year_dropdown_admin':
        echo  get_year_dropdown_options_admin($db);
        break;

    case 'get_mentors_by_departments':
        get_mentors_by_departments($db);
        break;

    case 'get_unlock_locked_records':
        get_unlock_locked_records($db);
        break;

    default:
        // Clean default handler
        echo json_encode(['success' => false, 'message' => 'Invalid action operation on switch case']);
        break;
}

function yi_selectrecords_date_range($db, $start_date, $end_date)
{
    // New API for Yearly Incharge Student Search (do not reuse the existing dashboard case/function)
    $data = [];
    $from = $start_date ?? '';
    $to = $end_date ?? '';

    $stmt = $db->prepare(
        "SELECT RD.*, I.issue_name, T.timing_name
         FROM regular_discipline RD
         JOIN issue_table I ON RD.issue_id = I.i_id
         LEFT JOIN timing_table T ON RD.t_id = T.t_id
         WHERE RD.high_alert = 0
           AND RD.sem_status = 0
           AND (? = '' OR DATE(RD.entry_date) >= ?)
           AND (? = '' OR DATE(RD.entry_date) <= ?)
                 ORDER BY
                     CASE
                         WHEN UPPER(RD.status) = 'PENDING' THEN 1
                         WHEN UPPER(RD.status) = 'LOCKED' THEN 2
                         WHEN UPPER(RD.status) = 'CLOSED' THEN 3
                         ELSE 4
                     END ASC,
           RD.occurrence DESC;"
    );

    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepare statement failed - yi_read_daywise_table'
        ]);
        exit;
    }

    $stmt->bind_param('ssss', $from, $from, $to, $to);
    $success = $stmt->execute();
    if (!$success) {
        echo json_encode([
            'success' => false,
            'message' => 'failed query execution - yi_read_daywise_table'
        ]);
        $stmt->close();
        exit;
    }

    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        while ($row_data = $result->fetch_assoc()) {
            $data[] = $row_data;
        }
    }
    $stmt->close();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'start_date' => $from,
        'end_date' => $to,
        'message' => 'successfully retrieved yi student-search records'
    ]);
    exit;
}

// TEAM - 01 FUNCTIONS ()

//admin
function updateDisciplineStatus(mysqli $db, int $status, string $actionName): string
{
    // Filters are expected from POST as JSON string in 'filters'. Example:
    // {"department":["CSE"],"batch":["2022"],"academic_year":["2022-23"],"sem":["odd"]}
    $filtersJson = $_POST['filters'] ?? null;
    $filters = [];
    if ($filtersJson) {
        $decoded = json_decode($filtersJson, true);
        if (is_array($decoded)) $filters = $decoded;
    }

    // Require at least one filter to avoid accidental full-table updates.
    $hasAnyFilter = false;
    $whereClauses = [];

    if (!empty($filters['department']) && is_array($filters['department'])) {
        $vals = array_filter($filters['department'], fn($v) => $v !== null && $v !== '');
        if (count($vals) > 0) {
            $escaped = array_map(fn($v) => "'" . $db->real_escape_string($v) . "'", $vals);
            $whereClauses[] = "dept IN (" . implode(',', $escaped) . ")";
            $hasAnyFilter = true;
        }
    }

    if (!empty($filters['batch']) && is_array($filters['batch'])) {
        $vals = array_filter($filters['batch'], fn($v) => $v !== null && $v !== '');
        if (count($vals) > 0) {
            $escaped = array_map(fn($v) => "'" . $db->real_escape_string($v) . "'", $vals);
            $whereClauses[] = "batch IN (" . implode(',', $escaped) . ")";
            $hasAnyFilter = true;
        }
    }

    if (!empty($filters['academic_year']) && is_array($filters['academic_year'])) {
        $vals = array_filter($filters['academic_year'], fn($v) => $v !== null && $v !== '');
        if (count($vals) > 0) {
            $escaped = array_map(fn($v) => "'" . $db->real_escape_string($v) . "'", $vals);
            $whereClauses[] = "academic_year IN (" . implode(',', $escaped) . ")";
            $hasAnyFilter = true;
        }
    }

    // sem filter: expect values 'odd' and/or 'even'
    if (!empty($filters['sem']) && is_array($filters['sem'])) {
        $semVals = array_map('strtolower', array_filter($filters['sem'], fn($v) => $v !== null && $v !== ''));
        $hasOdd = in_array('odd', $semVals, true);
        $hasEven = in_array('even', $semVals, true);
        if ($hasOdd && !$hasEven) {
            // only odd
            $whereClauses[] = "MOD(COALESCE(CAST(semester AS SIGNED),0),2) = 1";
            $hasAnyFilter = true;
        } elseif ($hasEven && !$hasOdd) {
            // only even
            $whereClauses[] = "MOD(COALESCE(CAST(semester AS SIGNED),0),2) = 0";
            $hasAnyFilter = true;
        }
        // if both selected, do not filter by sem
    }

    if (!$hasAnyFilter) {
        return json_encode(['success' => false, 'message' => 'No filters provided. Select at least one filter before running this operation.']);
    }

    $whereSql = implode(' AND ', $whereClauses);

    // Update regular_discipline
    $stmtSql = "UPDATE regular_discipline SET sem_status = ? WHERE " . $whereSql;
    $stmt = $db->prepare($stmtSql);
    if ($stmt === false) {
        return json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $stmt->bind_param('i', $status);
    $ok1 = $stmt->execute();
    $affected1 = $stmt->affected_rows;
    $stmt->close();

    // Update deleted_discipline as well
    $stmtSql2 = "UPDATE deleted_discipline SET sem_status = ? WHERE " . $whereSql;
    $stmt2 = $db->prepare($stmtSql2);
    if ($stmt2 === false) {
        return json_encode(['success' => false, 'message' => 'Prepare failed for deleted_discipline: ' . $db->error]);
    }
    $stmt2->bind_param('i', $status);
    $ok2 = $stmt2->execute();
    $affected2 = $stmt2->affected_rows;
    $stmt2->close();

    if ($ok1 || $ok2) {
        $symbol = ($status === 1) ? '✅' : '↩️';
        $message = "$symbol SUCCESS: {$actionName} operation completed. Records updated: regular_discipline={$affected1}, deleted_discipline={$affected2}.";
        return json_encode(['success' => true, 'message' => $message]);
    } else {
        return json_encode(['success' => false, 'message' => 'No rows updated or SQL error.']);
    }
}
function get_year_dropdown_options_admin($db)
{
    $data = [];
    // Historically this endpoint was used to populate the "Batch" filter in the UI.
    // Use the `batch` column (e.g. '2023-2027') so the frontend shows batches like '2023-2027'.
    $data = [];
    $sql = "SELECT DISTINCT batch FROM regular_discipline WHERE batch IS NOT NULL AND batch != '' ORDER BY batch ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for year'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        // Keep the same response shape but use 'batch' as value/text
        $data[] = ['value' => $row['batch'], 'text' => $row['batch']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
function selectrecords($db, $today_date, $end_date)
{
    // varaiable to store and tranfer fetached data
    $data = [];
    // For Table in dashboard showing day wise record
    // Join query to select reason name from issue table with reason id on regular_discipline record table
    // to get current day date
    // old query -> select SD.* , I.issue_name from regular_discipline SD JOIN issue_table I ON SD.issue_id = I.i_id WHERE DATE(entry_date) = ? AND SD.high_alert = 0
    //v2 -> SELECT RD.* , I.issue_name , T.timing_name FROM regular_discipline RD JOIN issue_table I ON RD.issue_id = I.i_id LEFT JOIN timing_table T ON RD.t_id = T.t_id WHERE DATE(entry_date)= ? AND RD.high_alert = 0 
    //v3 (ORDER and priority) -> SELECT RD.*, I.issue_name, T.timing_name FROM regular_discipline RD JOIN issue_table I ON RD.issue_id = I.i_id LEFT JOIN timing_table T ON RD.t_id = T.t_id WHERE DATE(RD.entry_date) = ? AND RD.high_alert = 0 ORDER BY     CASE         WHEN UPPER(RD.status) = 'PENDING' THEN 1          WHEN UPPER(RD.status) = 'CLOSED' THEN 2         ELSE 3                                 END ASC,                                     RD.occurrence DESC;
    $stmt = $db->prepare("SELECT RD.*, I.issue_name, T.timing_name  FROM regular_discipline RD JOIN issue_table I ON RD.issue_id = I.i_id  LEFT JOIN timing_table T ON RD.t_id = T.t_id  WHERE RD.high_alert = 0 AND RD.sem_status=0
      AND (? = '' OR DATE(RD.entry_date) >= ?) 
        AND (? = '' OR DATE(RD.entry_date) <= ?)  
                ORDER BY 
                    CASE 
                        WHEN UPPER(RD.status) = 'PENDING' THEN 1  
                        WHEN UPPER(RD.status) = 'LOCKED' THEN 2  
                        WHEN UPPER(RD.status) = 'CLOSED' THEN 3 
                        ELSE 4                                   
                    END ASC,                                      
                    RD.occurrence DESC;");
    if ($stmt == false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepare statement failed - day-wise(table)'
        ]);
        return;
    }
    $stmt->bind_param('ssss', $today_date, $today_date, $end_date, $end_date); // here we used each variable twice for NullCheck and entry check. 
    $success = $stmt->execute();

    // check query fail
    if ($success) {
        $result = $stmt->get_result();
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'failed query execution - day-wise(table)'
        ]);
        return;
    }

    if ($result->num_rows > 0) {
        while ($row_data = $result->fetch_assoc()) {
            $data[] = $row_data;
        }
    }

    $stmt->close();
    echo json_encode([
        'success' => true,
        'data' => $data, // has 1pline records and issue name from issue_table
        'end_date' => $end_date,
        'message' => "successfully retrieved day-wise(table) records data -{$end_date} "
    ]);
    exit;
}

// function for selecting data for dept-wise graph
function readdeptchart($db, $today_date, $end_date)
{
    $data = [];
    //  SELECT dept , COUNT(dept) AS dept_count FROM regular_discipline RD WHERE DATE(entry_date) = ? AND RD.high_alert = 0 GROUP BY  dept 
    $sql = "SELECT dept, COUNT(dept) AS dept_count 
            FROM regular_discipline RD 
            WHERE RD.high_alert = 0 
                AND RD.sem_status = 0 
                AND (? = '' OR DATE(RD.entry_date) >= ?) 
                AND (? = '' OR DATE(RD.entry_date) <= ?) 
            GROUP BY dept;";
    $stmt = $db->prepare($sql);
    if ($stmt == false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepared statement failed ❌ - dept-wise'

        ]);
        return;
    }
    $stmt->bind_param('ssss', $today_date, $today_date, $end_date, $end_date);
    $success = $stmt->execute();

    if ($success == false) {
        echo json_encode([
            'success' => false,
            'message' => 'query execution failed- dept-wise'
        ]);
        return;
    }

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Successfully retrieved dept-wise graph data'
    ]);
    exit;
}

// function for selecting data for year-wise graph
function readyearchart($db, $today_date, $end_date)
{
    $data = [];
    $sql = "SELECT year, COUNT(year) AS year_count 
    FROM regular_discipline RD 
    WHERE RD.high_alert = 0 
         AND RD.sem_status = 0 
        AND (? = '' OR DATE(RD.entry_date) >= ?) 
        AND (? = '' OR DATE(RD.entry_date) <= ?) 
    GROUP BY year;";
    $stmt = $db->prepare($sql);
    if ($stmt == false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepared statement failed ❌ - year-wise'
        ]);
        return;
    }
    $stmt->bind_param('ssss', $today_date, $today_date, $end_date, $end_date);
    $success = $stmt->execute();
    if ($success == false) {
        echo json_encode([
            'success' => false,
            'message' => 'query execution failed - year-wise'
        ]);
        return;
    }
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Successfully retrieved year-wise graph data'
    ]);
    exit;
}

// function for selecting data for issue-wise graph
function readissuechart($db, $today_date, $end_date)
{
    $data = [];
    $sql = "SELECT I.issue_name, COUNT(RD.issue_id) AS issue_occurrence 
    FROM regular_discipline RD 
    JOIN issue_table I ON RD.issue_id = I.i_id 
    WHERE RD.high_alert = 0 
        AND RD.sem_status = 0 
        AND (? = '' OR DATE(RD.entry_date) >= ?) 
        AND (? = '' OR DATE(RD.entry_date) <= ?) 
    GROUP BY RD.issue_id;";
    $stmt = $db->prepare($sql);
    if ($stmt == false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepared statement failed ❌ - issue wise'
        ]);
        return;
    }
    $stmt->bind_param('ssss', $today_date, $today_date, $end_date, $end_date);
    $success = $stmt->execute();
    if ($success == false) {
        echo json_encode([
            'success' => false,
            'message' => 'query execution failed - issue wise'
        ]);
        return;
    }
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Successfully retrieved issue-wise graph data'
    ]);
    exit;
}


function readcards($db, $today_date, $end_date, $Current_day)
{
    $data = [];

    $sql = "SELECT 
               COUNT(s_id) AS total_count, 
               COUNT(CASE WHEN DATE(entry_date) = ? THEN 1 END) AS today_count,
               COUNT(CASE WHEN UPPER(STATUS) = 'PENDING' THEN 1 END) AS pending_count,
               COUNT(CASE WHEN UPPER(STATUS) = 'CLOSED' THEN 1 END) AS closed_count  
            FROM regular_discipline RD 
            WHERE RD.high_alert = 0 
              AND RD.sem_status = 0 
             AND (? = '' OR DATE(RD.entry_date) >= ?) 
        AND (? = '' OR DATE(RD.entry_date) <= ?);";

    $stmt = $db->prepare($sql);
    if ($stmt == false) {
        echo json_encode([
            'success' => false,
            'message' => 'prepared statement failed - cards data',
            'error' => $db->error
        ]);
        return;
    }

    // Bind three parameters: today_date (for today count), today_date (for range start), end_date (for range end)
    $bind_success = $stmt->bind_param('sssss', $Current_day, $today_date, $today_date, $end_date, $end_date);
    if ($bind_success === false) {
        echo json_encode([
            'success' => false,
            'message' => 'bind_param failed - cards data (Error: ' . $stmt->error . ')'
        ]);
        $stmt->close();
        return;
    }

    $success = $stmt->execute();
    if ($success == false) {
        echo json_encode([
            'success' => false,
            'message' => 'query execution failed - cards data',
            'error' => $stmt->error
        ]);
        $stmt->close();
        return;
    }

    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc(); // Just get the single row, not an array
    }

    $stmt->close();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Successfully retrieved cards data'
    ]);
    exit;
}




// Discipline Management functions

// ✅ READ
function action_read($db)
{
    $result = $db->query("SELECT * FROM issue_table WHERE i_status=1");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['success' => true, 'data' => $data, 'message' => 'successfully read the data from db']);
    $result->close();
}

// ✅ CREATE
function action_create($db)
{
    $issueText = trim($_POST['issue_name']);
    // store and compare using lowercase only
    $issueTextLower = strtolower($issueText);
    $dupStmt = $db->prepare("SELECT i_id, i_status FROM issue_table WHERE LOWER(issue_name) = LOWER(?)");
    $dupStmt->bind_param("s", $issueTextLower);
    $dupStmt->execute();
    $existingId = null;
    $existingStatus = null;
    $dupStmt->bind_result($existingId, $existingStatus);
    if ($dupStmt->fetch()) {
        $dupStmt->close();
        if ($existingStatus == 1) {
            echo json_encode(['success' => false, 'message' => 'Duplicate issue. This issue already exists.']);
        } else {
            $updateStmt = $db->prepare("UPDATE issue_table SET i_status=1 WHERE i_id=?");
            $updateStmt->bind_param("i", $existingId);
            if ($updateStmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Issue re-added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to re-add issue']);
            }
            $updateStmt->close();
        }
        return;
    }
    $dupStmt->close();

    $stmt = $db->prepare("INSERT INTO issue_table (issue_name, i_status) VALUES (?, 1)");
    // ensure the stored value is all-lowercase
    $stmt->bind_param("s", $issueTextLower);
    $ok = $stmt->execute();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Issue added successfully' : 'Failed to add issue']);
    $stmt->close();
}

// ✅ EDIT
function action_edit($db)
{
    $issueId = $_POST['issue_id'];
    $issueText = trim($_POST['issue_name']);
    // convert to lowercase before comparing/updating
    $issueTextLower = strtolower($issueText);
    $dupStmt = $db->prepare("SELECT COUNT(*) FROM issue_table WHERE LOWER(issue_name)=LOWER(?) AND i_status=1 AND i_id != ?");
    $dupStmt->bind_param("si", $issueTextLower, $issueId);
    $dupStmt->execute();
    $dupCount = 0;
    $dupStmt->bind_result($dupCount);
    $dupStmt->fetch();
    $dupStmt->close();
    if ($dupCount > 0) {
        echo json_encode(['success' => false, 'message' => 'Duplicate issue. This issue already exists.']);
        return;
    }
    $stmt = $db->prepare("UPDATE issue_table SET issue_name=? WHERE i_id=?");
    // store lowercase value
    $stmt->bind_param("si", $issueTextLower, $issueId);
    $ok = $stmt->execute();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Issue updated successfully' : 'Failed to update issue']);
    $stmt->close();
}

// ✅ DELETE
function action_delete($db)
{
    $issueId = $_POST['issue_id'];
    $stmt = $db->prepare("UPDATE issue_table SET i_status=0 WHERE i_id=?");
    $stmt->bind_param("i", $issueId);
    $ok = $stmt->execute();
    echo json_encode(['success' => $ok, 'message' => $ok ? 'Issue deleted successfully' : 'Failed to delete issue']);
    $stmt->close();
}

// ✅ FETCH DEPARTMENTS
function action_fetch_departments($db)
{
    $result = $db->query("SELECT DISTINCT department FROM staff WHERE status=1");
    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $departments]);
}

// ✅ FETCH STAFF BY STAFF ID
function action_fetch_staff($db)
{
    // Only allow lookup by fac_id. Return error if missing or not found.
    $fac_id = isset($_POST['fac_id']) ? trim($_POST['fac_id']) : null;
    if (!$fac_id) {
        echo json_encode(['status' => 'error', 'message' => 'fac_id is required']);
        return;
    }

    // select only columns that exist in your staff table
    $sql = "SELECT fac_id, fac_name, department, designation, role, additional_role, created_at FROM staff WHERE fac_id = ? AND status=1 LIMIT 1";
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        echo json_encode(['status' => 'error', 'message' => 'DB prepare failed: ' . $db->error]);
        return;
    }
    $stmt->bind_param('s', $fac_id);
    if (!$stmt->execute()) {
        echo json_encode(['status' => 'error', 'message' => 'DB execute failed: ' . $stmt->error]);
        $stmt->close();
        return;
    }

    // Use bind_result to avoid relying on get_result (mysqlnd)
    $out_fac_id = $out_fac_name = $out_dept = $out_designation = $out_role = $out_additional = $out_created = null;
    $stmt->bind_result($out_fac_id, $out_fac_name, $out_dept, $out_designation, $out_role, $out_additional, $out_created);
    if ($stmt->fetch()) {
        // staff table doesn't store contact fields per your schema. Provide empty contact keys
        $row = [
            'staff_id' => $out_fac_id,
            'staff_name' => $out_fac_name,
            'department' => $out_dept,
            'designation' => $out_designation,
            'role' => $out_role,
            'additional_role' => $out_additional,
            'created_at' => $out_created,
            'staff_email' => '',
            'phone_number' => ''
        ];
        echo json_encode(['status' => 'success', 'data' => $row]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Staff not found']);
    }
    $stmt->close();
}


// ✅ ASSIGN STAFF
function action_assign_staff($db)
{
    $staff_id = isset($_POST['staff_id']) ? trim($_POST['staff_id']) : null;
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    // role will be derived from staff.department (server-side) — do not trust client role
    if (!$staff_id) {
        echo json_encode(['status' => 'error', 'message' => 'Missing staff_id']);
        return;
    }

    // ensure the provided staff_id corresponds to a staff.fac_id and fetch department
    $chk = $db->prepare("SELECT department FROM staff WHERE fac_id = ? AND status = 1 LIMIT 1");
    $chk->bind_param('s', $staff_id);
    $chk->execute();
    $resChk = $chk->get_result();
    if (!$resChk || $resChk->num_rows == 0) {
        echo json_encode(['status' => 'error', 'message' => 'No staff found with provided id']);
        $chk->close();
        return;
    }
    $rowDept = $resChk->fetch_assoc();
    $department = $rowDept['department'] ?? '';
    $chk->close();

    // derive role from department: 'DD' -> Yearly Incharge, otherwise Department Incharge
    $derivedRole = (strtoupper(trim($department)) === 'DD') ? 'Yearly Incharge' : 'Department Incharge';

    // CHECK DUPLICATES
    // 1) Check if this staff is already assigned (active)
    $chkStmt = $db->prepare("SELECT d_assign_id FROM assigned_staff WHERE d_staff_id = ? AND d_status = 1 LIMIT 1");
    if ($chkStmt) {
        $chkStmt->bind_param('s', $staff_id);
        $chkStmt->execute();
        $res = $chkStmt->get_result();
        if ($res && $res->num_rows > 0) {
            $chkStmt->close();
            echo json_encode(['status' => 'error', 'message' => 'Duplicate entry: staff is already assigned']);
            return;
        }
        $chkStmt->close();
    }

    // 2) If phone provided, ensure it's not used by another active assignment
    if ($phone && $phone !== '') {
        $pStmt = $db->prepare("SELECT d_staff_id FROM assigned_staff WHERE d_phone_number = ? AND d_status = 1 LIMIT 1");
        if ($pStmt) {
            $pStmt->bind_param('s', $phone);
            $pStmt->execute();
            $pRes = $pStmt->get_result();
            if ($pRes && $pRes->num_rows > 0) {
                $row = $pRes->fetch_assoc();
                $existingStaff = $row['d_staff_id'] ?? null;
                $pStmt->close();
                echo json_encode(['status' => 'error', 'message' => 'Duplicate entry: phone number already used by another assigned staff']);
                return;
            }
            $pStmt->close();
        }
    }

    // 3) If email provided, ensure it's not used by another active assignment
    if ($email && $email !== '') {
        $eStmt = $db->prepare("SELECT d_staff_id FROM assigned_staff WHERE d_email = ? AND d_status = 1 LIMIT 1");
        if ($eStmt) {
            $eStmt->bind_param('s', $email);
            $eStmt->execute();
            $eRes = $eStmt->get_result();
            if ($eRes && $eRes->num_rows > 0) {
                $row = $eRes->fetch_assoc();
                $existingStaff = $row['d_staff_id'] ?? null;
                $eStmt->close();
                echo json_encode(['status' => 'error', 'message' => 'Duplicate entry: email already used by another assigned staff']);
                return;
            }
            $eStmt->close();
        }
    }

    // Insert using new assigned_staff column names (d_ prefix)
    $stmt = $db->prepare("INSERT INTO assigned_staff (d_staff_id, d_role, d_phone_number, d_email, d_status) VALUES (?, ?, ?, ?, 1)");
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'message' => 'DB prepare failed: ' . $db->error]);
        return;
    }
    $stmt->bind_param('ssss', $staff_id, $derivedRole, $phone, $email);
    $ok = $stmt->execute();
    if ($ok) {
        // update staff.additional_role when assigned
        $up = $db->prepare("UPDATE staff SET additional_role = ? WHERE fac_id = ?");
        $up->bind_param('ss', $derivedRole, $staff_id);
        $up->execute();
        $up->close();
    }
    $msg = $ok ? 'Staff assigned successfully' : ('Failed to assign staff: ' . $stmt->error);
    $response = [
        'status' => $ok ? 'success' : 'error',
        'success' => $ok ? true : false,
        'message' => $msg
    ];
    if ($ok) {
        // include the newly created assign id for client use
        $response['assign_id'] = $stmt->insert_id ?? null;
    }
    echo json_encode($response);
    $stmt->close();
}

// ✅ EDIT ASSIGNED STAFF
function action_edit_assigned_staff($db)
{
    $assign_id = isset($_POST['assign_id']) ? intval($_POST['assign_id']) : null;
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    if (!$assign_id) {
        echo json_encode(['status' => 'error', 'message' => 'Missing assign_id']);
        return;
    }

    // Fetch staff id for this assignment
    $g = $db->prepare("SELECT d_staff_id FROM assigned_staff WHERE d_assign_id = ? LIMIT 1");
    $g->bind_param('i', $assign_id);
    $g->execute();
    $gRes = $g->get_result();
    if (!$gRes || $gRes->num_rows == 0) {
        $g->close();
        echo json_encode(['status' => 'error', 'message' => 'Assignment not found']);
        return;
    }
    $gRow = $gRes->fetch_assoc();
    $assignedStaffId = $gRow['d_staff_id'];
    $g->close();

    // fetch department to derive role
    $chk = $db->prepare("SELECT department FROM staff WHERE fac_id = ? LIMIT 1");
    $chk->bind_param('s', $assignedStaffId);
    $chk->execute();
    $chkRes = $chk->get_result();
    $department = '';
    if ($chkRes && $chkRes->num_rows) {
        $deptRow = $chkRes->fetch_assoc();
        $department = $deptRow['department'] ?? '';
    }
    $chk->close();

    $derivedRole = (strtoupper(trim($department)) === 'DD') ? 'Yearly Incharge' : 'Department Incharge';

    // Update using d_ prefixed columns
    $stmt = $db->prepare("UPDATE assigned_staff SET d_role = ?, d_phone_number = ?, d_email = ? WHERE d_assign_id = ?");
    $stmt->bind_param('sssi', $derivedRole, $phone, $email, $assign_id);
    $ok = $stmt->execute();
    echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $ok ? 'Assignment updated' : 'Failed to update assignment']);
    $stmt->close();
}

// ✅ DELETE ASSIGNED STAFF
function action_delete_assigned_staff($db)
{
    $assign_id = isset($_POST['assign_id']) ? intval($_POST['assign_id']) : null;
    if (!$assign_id) {
        echo json_encode(['status' => 'error', 'message' => 'Missing assign_id']);
        return;
    }
    $stmt = $db->prepare("UPDATE assigned_staff SET d_status=0 WHERE d_assign_id=?");
    $stmt->bind_param('i', $assign_id);
    $ok = $stmt->execute();
    if ($ok) {
        // fetch staff_id of this assignment
        $get = $db->prepare("SELECT d_staff_id FROM assigned_staff WHERE d_assign_id = ?");
        $get->bind_param('i', $assign_id);
        $get->execute();
        $res = $get->get_result();
        $row = $res->fetch_assoc();
        $staff_id = $row['d_staff_id'] ?? null;
        $get->close();

        // set staff.additional_role to NULL
        if ($staff_id) {
            $u = $db->prepare("UPDATE staff SET additional_role = NULL WHERE fac_id = ?");
            $u->bind_param('s', $staff_id);
            $u->execute();
            $u->close();
        }
    }

    echo json_encode(['status' => $ok ? 'success' : 'error', 'message' => $ok ? 'Assignment removed' : 'Failed to remove assignment']);
    $stmt->close();
}

// ✅ FETCH ASSIGNED STAFF
function action_fetch_assigned_staff($db)
{
    $sql = "SELECT asg.d_assign_id AS assign_id, asg.d_staff_id AS staff_id, s.fac_name AS staff_name, s.department, asg.d_role AS role, asg.d_phone_number AS phone_number, asg.d_email AS email, asg.d_assigned_at AS assigned_at
            FROM assigned_staff asg
            JOIN staff s ON asg.d_staff_id = s.fac_id
            WHERE asg.d_status = 1 ORDER BY asg.d_assign_id DESC";
    $result = $db->query($sql);
    $assignedStaff = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $assignedStaff[] = $row;
        }
        $result->close();
    }
    echo json_encode(['status' => 'success', 'data' => $assignedStaff]);
}

// LIST STAFF - minimal fields for front-end selection
function action_list_staff($db)
{
    $sql = "SELECT fac_id AS staff_id, fac_name AS staff_name, department FROM staff WHERE status = 1 ORDER BY fac_name ASC";
    $result = $db->query($sql);
    $list = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        $result->close();
    }
    echo json_encode(['status' => 'success', 'data' => $list]);
}


//Timing functions

//timing functions
function read_timings($db)
{
    $result = $db->query("SELECT t_id, timing_name, t_status FROM timing_table WHERE t_status=1 ORDER BY t_id ASC");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'successfully read timings'
    ]);
    $result->close();
    exit;
}

function convertTo24($time, $ampm)
{
    list($h, $m) = explode(':', $time);
    $h = intval($h);
    if (strtoupper($ampm) === 'PM' && $h !== 12)
        $h += 12;
    if (strtoupper($ampm) === 'AM' && $h === 12)
        $h = 0;
    return sprintf('%02d:%02d', $h, $m);
}

function create_timing($db)
{
    $timingName = isset($_POST['timing_name']) ? trim($_POST['timing_name']) : null;
    if (!$timingName) {
        echo json_encode(['success' => false, 'message' => 'Timing name is required']);
        exit;
    }

    // Expect format "HH:MM AM/PM - HH:MM AM/PM"
    $pairRe = '/^\s*(0?[1-9]|1[0-2]):[0-5]\d\s*(AM|PM)\s*-\s*(0?[1-9]|1[0-2]):[0-5]\d\s*(AM|PM)\s*$/i';
    if (!preg_match($pairRe, $timingName, $matches)) {
        echo json_encode(['success' => false, 'message' => 'Invalid time format. Use "HH:MM AM/PM - HH:MM AM/PM"']);
        exit;
    }

    // Extract and validate times
    $parts = preg_split('/-/', $timingName);
    $startParts = preg_split('/\s+/', trim($parts[0]));
    $endParts = preg_split('/\s+/', trim($parts[1]));

    $start24 = convertTo24($startParts[0], $startParts[1]);
    $end24 = convertTo24($endParts[0], $endParts[1]);

    if ($start24 >= $end24) {
        echo json_encode(['success' => false, 'message' => 'Start time must be before end time']);
        exit;
    }

    // Normalize spacing and case for AM/PM
    $timingName = $startParts[0] . ' ' . strtoupper($startParts[1]) . ' - ' .
        $endParts[0] . ' ' . strtoupper($endParts[1]);

    // Check duplicate by timing_name
    $dupStmt = $db->prepare("SELECT t_id, t_status FROM timing_table WHERE timing_name = ?");
    if (!$dupStmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        exit;
    }

    $dupStmt->bind_param("s", $timingName);
    $dupStmt->execute();
    $result = $dupStmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $dupStmt->close();
        if ($row['t_status'] == 1) {
            echo json_encode(['success' => false, 'message' => 'This timing already exists']);
        } else {
            // Reactivate deleted timing
            $updateStmt = $db->prepare("UPDATE timing_table SET t_status=1 WHERE t_id=?");
            $updateStmt->bind_param("i", $row['t_id']);
            if ($updateStmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Timing re-added successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to re-add timing']);
            }
            $updateStmt->close();
        }
        exit;
    }
    $dupStmt->close();

    $stmt = $db->prepare("INSERT INTO timing_table (timing_name, t_status) VALUES (?, 1)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        exit;
    }
    $stmt->bind_param("s", $timingName);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Timing added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add timing']);
    }
    $stmt->close();
    exit;
}

function edit_timing($db)
{
    $timingId = isset($_POST['timing_id']) ? $_POST['timing_id'] : null;
    $timingName = isset($_POST['timing_name']) ? trim($_POST['timing_name']) : null;
    if (!$timingId || !$timingName) {
        echo json_encode(['success' => false, 'message' => 'Timing ID and name are required']);
        exit;
    }

    // Validate expected format (HH:MM AM/PM - HH:MM AM/PM)
    $pairRe = '/^\s*(0?[1-9]|1[0-2]):[0-5]\d\s*(AM|PM)\s*-\s*(0?[1-9]|1[0-2]):[0-5]\d\s*(AM|PM)\s*$/i';
    if (!preg_match($pairRe, $timingName)) {
        echo json_encode(['success' => false, 'message' => 'Invalid time format. Use "HH:MM AM/PM - HH:MM AM/PM"']);
        exit;
    }

    // Extract and validate times
    $parts = preg_split('/-/', $timingName);
    $startParts = preg_split('/\s+/', trim($parts[0]));
    $endParts = preg_split('/\s+/', trim($parts[1]));

    $start24 = convertTo24($startParts[0], $startParts[1]);
    $end24 = convertTo24($endParts[0], $endParts[1]);

    if ($start24 >= $end24) {
        echo json_encode(['success' => false, 'message' => 'Start time must be before end time']);
        exit;
    }

    // Normalize spacing and case for AM/PM
    $timingName = $startParts[0] . ' ' . strtoupper($startParts[1]) . ' - ' .
        $endParts[0] . ' ' . strtoupper($endParts[1]);

    // Check duplicate excluding self
    $dupStmt = $db->prepare("SELECT COUNT(*) as count FROM timing_table WHERE timing_name = ? AND t_status=1 AND t_id != ?");
    if (!$dupStmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        exit;
    }
    $dupStmt->bind_param("si", $timingName, $timingId);
    $dupStmt->execute();
    $result = $dupStmt->get_result();
    $row = $result->fetch_assoc();
    $dupStmt->close();

    if ($row['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'This timing already exists']);
        exit;
    }

    $stmt = $db->prepare("UPDATE timing_table SET timing_name=? WHERE t_id=?");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        exit;
    }
    $stmt->bind_param("si", $timingName, $timingId);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Timing updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update timing']);
    }
    $stmt->close();
    exit;
}

function delete_timing($db)
{
    $timingId = $_POST['timing_id'];
    $stmt = $db->prepare("UPDATE timing_table SET t_status=0 WHERE t_id = ?");
    $stmt->bind_param("i", $timingId);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Timing deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete timing']);
    }
    $stmt->close();
    exit;
}


//highalert functions
// Return all high_alert entries for table display
function ha_read_all($db)
{
    $sql = "SELECT ha.h_id, ha.s_id, ha.sreg_no, rd.s_name, rd.year, rd.batch, rd.dept, rd.entry_date, ha.reason, ha.enquiry_date, ha.suspension_sdate, ha.suspension_edate, rd.mentor, rd.advisor, rd.action_taken, rd.file_upload FROM high_alert ha LEFT JOIN regular_discipline rd ON ha.s_id = rd.s_id ORDER BY ha.h_id DESC";
    $rows = [];
    $res = $db->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc())
            $rows[] = $r;
        $res->close();
    }
    echo json_encode(['success' => true, 'data' => $rows]);
}
function norm_date($v)
{
    if (!isset($v) || $v === '' || $v === null)
        return null;
    $v = trim($v);
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $v)) {
        $parts = explode('-', $v);
        return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
    }
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $v))
        return $v;
    $ts = strtotime($v);
    return $ts ? date('Y-m-d', $ts) : null;
}

// ✅ CASE: validate
function ha_validate($db)
{
    $reg = isset($_POST['reg']) ? trim($_POST['reg']) : '';
    if ($reg === '') {
        echo json_encode(['success' => false, 'message' => 'Empty register number']);
        return;
    }

    $stmt = $db->prepare("SELECT sid, sname, batch, dept, section, mentor, status FROM student WHERE UPPER(sid) = UPPER(?) LIMIT 1");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement']);
        return;
    }

    $stmt->bind_param('s', $reg);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo json_encode(['success' => true, 'data' => $row, 'message' => 'Student found']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
    }
    $stmt->close();
}

// ✅ CASE: read
function ha_read($db)
{
    $sql = "SELECT rd.s_id, rd.sreg_no, rd.s_name, rd.year, rd.batch, rd.dept, rd.entry_date,
                ha.h_id, ha.reason, ha.enquiry_date, ha.suspension_sdate, ha.suspension_edate,
                rd.mentor, rd.advisor, rd.action_taken, rd.file_upload 
            FROM regular_discipline rd
            LEFT JOIN high_alert ha ON ha.h_id = (
                SELECT MAX(h2.h_id) FROM high_alert h2 WHERE h2.sreg_no = rd.sreg_no
            )
            ORDER BY rd.entry_date DESC LIMIT 2000";
    $rows = [];
    $res = $db->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc())
            $rows[] = $r;
        $res->close();
    }
    echo json_encode(['success' => true, 'data' => $rows]);
}

// ✅ CASE: get
function ha_get($db)
{
    $s_id = isset($_POST['s_id']) ? intval($_POST['s_id']) : 0;
    $h_id = isset($_POST['h_id']) ? intval($_POST['h_id']) : 0;
    if ($s_id <= 0 || $h_id <= 0) {
        echo json_encode(['success' => false, 'message' => 's_id and h_id required']);
        return;
    }

    $sql = "SELECT rd.*, ha.enquiry_date, ha.suspension_sdate, ha.suspension_edate, ha.reason 
            FROM regular_discipline rd 
            LEFT JOIN high_alert ha ON ha.s_id = rd.s_id AND ha.h_id = ?
            WHERE rd.s_id = ? LIMIT 1";
    $stmtG = $db->prepare($sql);
    if (!$stmtG) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare get statement']);
        return;
    }
    $stmtG->bind_param('ii', $h_id, $s_id);
    $stmtG->execute();
    $rg = $stmtG->get_result();
    $rowG = $rg->fetch_assoc() ?: null;
    $stmtG->close();
    echo json_encode(['success' => true, 'data' => $rowG]);
}

// ✅ CASE: update
function ha_update($db)
{
    $s_id = intval($_POST['s_id'] ?? 0);
    if ($s_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Missing or invalid s_id']);
        return;
    }

    $sreg_no = trim($_POST['sreg_no'] ?? '');
    $s_name = trim($_POST['s_name'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $batch = trim($_POST['batch'] ?? '');
    $dept = trim($_POST['dept'] ?? '');
    $mentor = trim($_POST['mentor'] ?? '');
    $advisor = trim($_POST['advisor'] ?? '');
    $action_taken = trim($_POST['action_taken'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    $entry_date = norm_date($_POST['entry_date'] ?? null);
    $enquiry_date = norm_date($_POST['enquiry_date'] ?? null);
    $suspension_sdate = norm_date($_POST['suspension_sdate'] ?? null);
    $suspension_edate = norm_date($_POST['suspension_edate'] ?? null);



    // Optional file upload (max 2 MB)
    $file_rel = '';
    if (!empty($_FILES['file_upload']['name']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
        $maxSize = 2 * 1024 * 1024; // 2 MB in bytes
        if (!empty($_FILES['file_upload']['size']) && $_FILES['file_upload']['size'] > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'File size must be 2 MB or less']);
            return;
        }

        $uploadDir = __DIR__ . '/discipline/high_alerts';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);
        $orig = basename($_FILES['file_upload']['name']);
        $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
        $fname = time() . '_' . $safe;
        $dest = $uploadDir . DIRECTORY_SEPARATOR . $fname;
        if (move_uploaded_file($_FILES['file_upload']['tmp_name'], $dest)) {
            $file_rel = 'discipline/high_alerts/' . $fname;
        }
    }

    $db->begin_transaction();
    try {
        // 1️⃣ Update regular_discipline
        $stmt1 = $db->prepare(
            "UPDATE regular_discipline
            SET sreg_no=?, s_name=?, year=?, batch=?, dept=?, mentor=?, advisor=?, action_taken=?,
                file_upload=IF(? != '', ?, file_upload), entry_date=?
            WHERE s_id=?"
        );
        $stmt1->bind_param(
            'sssssssssssi',
            $sreg_no,
            $s_name,
            $year,
            $batch,
            $dept,
            $mentor,
            $advisor,
            $action_taken,
            $file_rel,
            $file_rel,
            $entry_date,
            $s_id
        );
        $stmt1->execute();
        $stmt1->close();

        // 2️⃣ Update the high_alert row for this s_id
        $stmt2 = $db->prepare(
            "UPDATE high_alert SET sreg_no=?, reason=?, enquiry_date=?, suspension_sdate=?, suspension_edate=? WHERE s_id=?"
        );
        $stmt2->bind_param('sssssi', $sreg_no, $reason, $enquiry_date, $suspension_sdate, $suspension_edate, $s_id);
        $stmt2->execute();
        $stmt2->close();

        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Record updated successfully']);
    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}

// ✅ CASE: delete
function ha_delete($db)
{
    $h_id = intval($_POST['h_id'] ?? 0);
    if ($h_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'h_id required']);
        return;
    }

    $db->begin_transaction();
    try {
        // Fetch s_id and sreg_no from high_alert using h_id
        $stmtFetch = $db->prepare('SELECT s_id, sreg_no FROM high_alert WHERE h_id = ? LIMIT 1');
        if (!$stmtFetch)
            throw new Exception('Failed to prepare high_alert fetch');
        $stmtFetch->bind_param('i', $h_id);
        $stmtFetch->execute();
        $s_id = 0;
        $sreg_no = '';
        $stmtFetch->bind_result($s_id, $sreg_no);
        if (!$stmtFetch->fetch()) {
            $stmtFetch->close();
            $db->rollback();
            echo json_encode(['success' => false, 'message' => 'No high_alert found for given h_id']);
            return;
        }
        $stmtFetch->close();

        // Delete from high_alert using h_id and s_id
        $stmt2 = $db->prepare('DELETE FROM high_alert WHERE h_id = ? AND s_id = ?');
        if (!$stmt2)
            throw new Exception('Failed to prepare high_alert delete');
        $stmt2->bind_param('ii', $h_id, $s_id);
        $ok2 = $stmt2->execute();
        $affected2 = $stmt2->affected_rows;
        $stmt2->close();

        $affected1 = 0;
        $delete_error = '';
        if ($ok2) {
            // Always delete from regular_discipline by s_id
            $stmtDel = $db->prepare('DELETE FROM regular_discipline WHERE s_id = ?');
            if ($stmtDel) {
                $stmtDel->bind_param('i', $s_id);
                $ok1 = $stmtDel->execute();
                $affected1 = $stmtDel->affected_rows;
                if (!$ok1)
                    $delete_error = $stmtDel->error;
                $stmtDel->close();
            }

            $db->commit();
            echo json_encode([
                'success' => true,
                'message' => 'Deleted successfully',
                'high_alert_deleted' => $affected2,
                'regular_discipline_deleted' => $affected1,
                'deleted_high_alert_s_id' => $s_id,
                'debug_delete_error' => $delete_error
            ]);
        } else {
            $db->rollback();
            echo json_encode([
                'success' => false,
                'message' => 'Delete failed',
                'high_alert_deleted' => $affected2 ?? 0,
                'regular_discipline_deleted' => $affected1,
                'deleted_high_alert_s_id' => $s_id,
                'debug_delete_error' => $delete_error
            ]);
        }
    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}
// ✅ CASE: submit
function ha_submit($db)
{
    $sreg_no = trim($_POST['sreg_no'] ?? '');
    $s_name = trim($_POST['s_name'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $batch = trim($_POST['batch'] ?? '');
    $dept = trim($_POST['dept'] ?? '');
    $mentor = trim($_POST['mentor'] ?? '');
    $advisor = trim($_POST['advisor'] ?? '');
    $action_taken = trim($_POST['action_taken'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    $entry_date = norm_date($_POST['entry_date'] ?? null);
    $enquiry_date = norm_date($_POST['enquiry_date'] ?? null);
    $suspension_sdate = norm_date($_POST['suspension_sdate'] ?? null);
    $suspension_edate = norm_date($_POST['suspension_edate'] ?? null);



    // Validate required fields
    $missing = [];
    if ($sreg_no === '')
        $missing[] = 'register number';
    if ($s_name === '')
        $missing[] = 'student name';
    if ($dept === '')
        $missing[] = 'department';
    if ($entry_date === null)
        $missing[] = 'entry date';
    if (!empty($missing)) {
        echo json_encode(['success' => false, 'message' => 'Missing required: ' . implode(', ', $missing)]);
        return;
    }

    // Handle optional file upload with max size 2 MB
    $file_rel = '';
    if (!empty($_FILES['file_upload']['name']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {
        $maxSize = 2 * 1024 * 1024; // 2 MB in bytes
        if (!empty($_FILES['file_upload']['size']) && $_FILES['file_upload']['size'] > $maxSize) {
            echo json_encode(['success' => false, 'message' => 'File size must be 2 MB or less']);
            return;
        }

        $uploadDir = __DIR__ . '/discipline/high_alerts';
        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);
        $orig = basename($_FILES['file_upload']['name']);
        $safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
        $fname = time() . '_' . $safe;
        $dest = $uploadDir . '/' . $fname;
        if (move_uploaded_file($_FILES['file_upload']['tmp_name'], $dest)) {
            $file_rel = 'discipline/high_alerts/' . $fname;
        }
    }

    // Compute academic year/semester using the same helper as the main insert flow
    $batchStartYear = null;
    if ($batch && preg_match('/^([0-9]{4})/', $batch, $m)) {
        $batchStartYear = intval($m[1]);
    }

    $computed = computeAcademicAndSemester($entry_date, $batchStartYear, $dept);
    $academic_year_val = trim((string)($_SESSION['academic_year'] ?? ($computed['academic_year'] ?? '')));
    // Fallback academic year if session/computed missing
    if ($academic_year_val === '' && $entry_date) {
        $ayTs = strtotime($entry_date);
        if ($ayTs !== false) {
            $y = (int)date('Y', $ayTs);
            $m = (int)date('n', $ayTs);
            $academic_year_val = ($m >= 6)
                ? sprintf('%d-%d', $y, $y + 1)
                : sprintf('%d-%d', $y - 1, $y);
        }
    }

    $semester_val = $computed['semester'] ?? null;
    $year_label_val = $computed['year'] ?? $year;

    $db->begin_transaction();
    try {
        // Always insert a new record in regular_discipline
        $stmt1 = $db->prepare(
            "INSERT INTO regular_discipline 
            (sreg_no, s_name, year, batch, dept, mentor, advisor, action_taken, file_upload, entry_date, high_alert, status, academic_year, semester)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, '', ?, ?)"
        );
        // 11 string params followed by integer semester
        $stmt1->bind_param('sssssssssssi', $sreg_no, $s_name, $year_label_val, $batch, $dept, $mentor, $advisor, $action_taken, $file_rel, $entry_date, $academic_year_val, $semester_val);
        $ok1 = $stmt1->execute();
        $s_id = $db->insert_id;
        $stmt1->close();

        // Always insert a new high_alert record for this s_id
        if ($ok1 && $s_id > 0) {
            $stmt2 = $db->prepare(
                "INSERT INTO high_alert (s_id, sreg_no, reason, enquiry_date, suspension_sdate, suspension_edate) 
                VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt2->bind_param('isssss', $s_id, $sreg_no, $reason, $enquiry_date, $suspension_sdate, $suspension_edate);
            $ok2 = $stmt2->execute();
            $stmt2->close();
            if ($ok2) {
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Record added successfully', 's_id' => $s_id]);
            } else {
                $db->rollback();
                echo json_encode(['success' => false, 'message' => 'Failed to create high_alert record']);
            }
        } else {
            $db->rollback();
            echo json_encode(['success' => false, 'message' => 'Failed to create regular_discipline record']);
        }
    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}


// report handler


// fetch current day report 
/* function fetchCurrentDayReport($db)
{
    $data = [];

    // Base query
    $sql = "SELECT SD.*, I.issue_name,T.timing_name 
           FROM regular_discipline SD 
           JOIN issue_table I ON SD.issue_id = I.i_id LEFT JOIN timing_table T ON SD.t_id = T.t_id WHERE DATE(SD.entry_date)=CURRENT_DATE() AND SD.high_alert = 0 AND SD.sem_status = 0";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result == false) {
        echo json_encode([
            'success' => false,
            'message' => 'Query execution failed'
        ]);
        return;
    }
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    $stmt->close();
    echo json_encode([
        'success' => true,
        'data' => $data, // has student_displine records and issue name from issue_table
        'message' => 'successfully retrieved current day records data'
    ]);
    exit;
} */
//fetch filtered report
function fetchfilteredReport($db)
{
    $currentYear = $_SESSION['academic_year'];
    $data = [];
    // Collect all filter inputs
    $department = $_POST['department'] ?? '';
    $year = $_POST['year'] ?? '';
    $issue = $_POST['issue'] ?? '';
    $occurrence = $_POST['occurrence'] ?? '';
    $status = $_POST['status'] ?? '';
    $mentor = $_POST['mentor'] ?? '';
    $academicYear = $_POST['academicYear'] ?? '';
    $semester = $_POST['semester'] ?? '';
    $from_date = $_POST['from_date'] ?? '';
    $to_date = $_POST['to_date'] ?? '';
    // By default we don't restrict here — we'll apply high_alert filter below
    // $sql = "SELECT SD.*, I.issue_name, T.timing_name
    //         FROM regular_discipline SD
    //         JOIN issue_table I ON SD.issue_id = I.i_id
    //         LEFT JOIN timing_table T ON SD.t_id = T.t_id
    //         WHERE 1=1 AND SD.academic_year IS NOT NULL 
    //       AND SD.high_alert = 0";
    $sql = "SELECT SD.*, I.issue_name, T.timing_name, ST.fac_name AS mentor_name
            FROM regular_discipline SD
            JOIN issue_table I ON SD.issue_id = I.i_id
            LEFT JOIN timing_table T ON SD.t_id = T.t_id
            LEFT JOIN staff ST ON SD.mentor = ST.fac_id
            WHERE 1=1 AND SD.academic_year IS NOT NULL 
          AND SD.high_alert = 0";

    $params = [];
    $types = '';

    // Add filters dynamically
    if (!empty($department)) {
        $sql .= " AND SD.dept = ?";
        $params[] = $department;
        $types .= 's';
    }
    if (!empty($year)) {
        $sql .= " AND SD.year = ?";
        $params[] = $year;
        $types .= 's';
    }
    if (!empty($issue)) {
        // Support a special string value 'high_alert' (added to issue dropdown)
        // which means: return records where SD.high_alert = 1. Otherwise
        // expect a numeric issue id and filter by SD.issue_id.
        if ($issue === 'high_alert') {
            // handled later when applying high_alert filter; do nothing here
        } elseif (ctype_digit(strval($issue))) {
            $sql .= " AND SD.issue_id = ?";
            $params[] = (int) $issue;
            $types .= 'i';
        }
    }
    if (!empty($occurrence)) {
        if ($occurrence == '4') {
            $sql .= " AND SD.occurrence > 3";
        } else {
            $sql .= " AND SD.occurrence = ? ";
            $params[] = $occurrence;
            $types .= 'i';
        }
    }
    if (!empty($status)) {
        $sql .= " AND SD.status = ?";
        $params[] = $status;
        $types .= 's';
    }
    // FIX: Removed invalid 'where department = ?' and ensure single binding
    if (!empty($mentor)) {
        $sql .= " AND SD.mentor = ?";
        $params[] = $mentor;
        $types .= 's';
    }

    // Academic year handling:
    // - If a date range filter is provided by the user, give it precedence and DO NOT force the session academic year.
    //   In that case, only apply an academic_year filter if the user explicitly selected one.
    // - If no date range given, default behaviour remains: session AY (active data only) unless user selected an AY.
    if (!empty($from_date) && !empty($to_date)) {
        // Date-range query: don't force session AY. Apply AY only if explicitly selected by user.
        if (!empty($academicYear)) {
            $sql .= " AND (SD.academic_year = ? OR (SD.academic_year IS NULL AND (CASE WHEN MONTH(SD.entry_date) >= 6 THEN CONCAT(YEAR(SD.entry_date), '-', YEAR(SD.entry_date)+1) ELSE CONCAT(YEAR(SD.entry_date)-1, '-', YEAR(SD.entry_date)) END) = ?))";
            $params[] = $academicYear;
            $params[] = $academicYear;
            $types .= "ss";
        }
    } else {
        // No date-range provided: preserve previous behaviour
        //default current AY filter if no AY selected
        if (empty($academicYear)) {
            $sql .= " AND SD.academic_year = ? AND SD.sem_status = 0";
            $params[] = $currentYear;
            $types .= "s";
        } else {
            $sql .= " AND (SD.academic_year = ?)";
            $params[] = $academicYear;
            $types .= "s";
        } //selected AY filter (sem_status=0 or 1)
    }
    if (!empty($semester)) {
        $sql .= " AND SD.semester = ?";
        $params[] = $semester;
        $types .= 's';
    }



    // FIX: Logical check to ONLY apply default date if no date or dropdown filters are set.
    if (!empty($from_date) && !empty($to_date)) {
        $sql .= " AND DATE(SD.entry_date) BETWEEN ? AND ?";
        $params[] = $from_date;
        $params[] = $to_date;
        $types .= 'ss';
    }
    $sql .= " ORDER BY SD.entry_date DESC";
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for filtered report'
        ]);
        return;
    }
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    // Debug: log the constructed SQL and parameters to help trace date-filter issues
    error_log('[fetchfilteredReport] SQL: ' . $sql);
    error_log('[fetchfilteredReport] params/types: ' . json_encode(['types' => $types, 'params' => $params]));

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    $stmt->close();

    echo json_encode([
        'success' => true,
        'data' => $data,
        'message' => 'Successfully fetched filtered report',
        'debug' => [
            'received_filters' => ['from_date' => $from_date, 'to_date' => $to_date, 'academicYear' => $academicYear],
            'sql' => $sql,
            'params' => $params,
            'types' => $types
        ]
    ]);
    exit;
}
// fetch department dropdown options
function get_department_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT DISTINCT dept FROM student ORDER BY dept ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for department'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['dept'], 'text' => $row['dept']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

//fetch year dropdown options
function get_year_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT DISTINCT year FROM regular_discipline WHERE high_alert = 0 ORDER BY year asc";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for year'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['year'], 'text' => $row['year']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
//fetch issue dropdown options
function get_issue_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT i_id, issue_name FROM issue_table WHERE i_status = 1  ORDER BY issue_name asc";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for issue'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['i_id'], 'text' => $row['issue_name']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
//fetch occurence dropdown options
function get_occurrence_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT DISTINCT occurrence FROM regular_discipline where occurrence IN (1,2,3) ORDER BY occurrence ASC ";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for occurrence <3'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['occurrence'], 'text' => $row['occurrence']];
    }
    // $data[] = ['value' => '4', 'text' => 'More than 3'];
    $sql = "SELECT 1 FROM regular_discipline WHERE occurrence > 3 AND sem_status = 0 LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for occurrence >3'
        ]);
        return;
    }

    if ($result->num_rows > 0) {
        // If one exists, add the 'More than 3' option.
        // We use value '4' as defined in your filter_read function to represent '> 3'.
        $data[] = ['value' => '4', 'text' => 'More than 3'];
    }

    $stmt->close();

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
// fetch status dropdown options
function get_status_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT DISTINCT BINARY status FROM regular_discipline ";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for status'
        ]);
        return;
    }
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['status'], 'text' => $row['status']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
// fetch mentor dropdown options

function get_mentor_dropdown_options($db)
{
    $department = $_POST['department'] ?? '';
    $data = [];

    if (!empty($department)) {
        $sql = "SELECT DISTINCT s.mentor, sf.fac_name 
                FROM student s
                LEFT JOIN staff sf ON s.mentor = sf.fac_id
                WHERE s.dept = ? AND s.mentor IS NOT NULL 
                ORDER BY sf.fac_name ASC";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $department);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($stmt === false) {
            echo json_encode([
                'success' => false,
                'message' => 'Prepared statement failed for mentor based on department'
            ]);
            return;
        }
        while ($row = $result->fetch_assoc()) {
            $data[] = ['value' => $row['mentor'], 'text' => $row['fac_name'] ?: $row['mentor']];
        }
        $stmt->close();
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
function get_academicYear_dropdown_options($db)
{
    $data = [];
    $sql = "SELECT DISTINCT academic_year FROM regular_discipline WHERE academic_year IS NOT NULL  ORDER BY academic_year ASC";
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Prepared statement failed for academic year'
        ]);
        return;
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['academic_year'], 'text' => $row['academic_year']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

function get_semester_dropdown_options($db)
{
    $data = [];
    // Optionally filter semesters by academic year if provided
    $academicYear = $_POST['academicYear'] ?? '';
    if (!empty($academicYear)) {
        $sql = "SELECT DISTINCT semester FROM regular_discipline WHERE academic_year = ?  ORDER BY semester ASC";
        $stmt = $db->prepare($sql);
        if ($stmt === false) {
            echo json_encode([
                'success' => false,
                'message' => 'Prepared statement failed for semester (by academic year)'
            ]);
            return;
        }
        $stmt->bind_param('s', $academicYear);
    } else {
        $sql = "SELECT DISTINCT semester FROM regular_discipline ORDER BY semester ASC";
        $stmt = $db->prepare($sql);
        if ($stmt === false) {
            echo json_encode([
                'success' => false,
                'message' => 'Prepared statement failed for semester'
            ]);
            return;
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $data[] = ['value' => $row['semester'], 'text' => $row['semester']];
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
/**
 * Return department-wise student totals and incident (discipline) student counts for a date range
 * Response: { success: true, overall: { total_students, incidents_students, percentage }, data: [ { dept, total_students, incidents_students, percentage }, ... ] }
 */
function get_student_counts_by_dept($db)
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    date_default_timezone_set('Asia/Kolkata');

    // POST filters
    $from_date = trim($_POST['from_date'] ?? '');
    $to_date = trim($_POST['to_date'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    // Current academic year from session
    $currentAY = $_SESSION['academic_year'];

    // ---------------------------
    // 1) DEPARTMENT TOTAL STUDENT COUNTS (status 0 or 1 depending)
    // ---------------------------

    // If user does not pass academic year → use current AY
    if ($academic_year === '') {
        $academic_year = $currentAY;
    }

    // Extract selected AY start year (YYYY of YYYY-YYYY)
    $parts = explode('-', $academic_year);
    $selStart = isset($parts[0]) ? (int)$parts[0] : null;

    // Students belong to this AY if their batch includes this AY
    // Batch format expected: "2021-2025"
    // Student belongs if batch_start <= selStart < batch_end
    $ayMatchCondition = "
        (
            CAST(SUBSTRING_INDEX(batch, '-', 1) AS UNSIGNED) <= $selStart
        AND CAST(SUBSTRING_INDEX(batch, '-', -1) AS UNSIGNED) > $selStart
        )
    ";

    // Status logic
    if ($academic_year === $currentAY) {
        // Current year -> only active students
        $statusCondition = "status = 0";
    } else {
        // Past year -> include both status
        $statusCondition = "status IN (0,1)";
    }

    // Department student totals
    $deptTotals = [];
    $sqlTotals = "
        SELECT dept, COUNT(*) AS total_students
        FROM student
        WHERE $ayMatchCondition
          AND $statusCondition
        GROUP BY dept
    ";

    $res = $db->query($sqlTotals);
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $dept = $r['dept'] ?? '';
            $deptTotals[$dept] = (int)$r['total_students'];
        }
        $res->close();
    }

    // ---------------------------
    // 2) INCIDENT COUNTS per department
    // ---------------------------

    $params = [];
    $types = '';
    $where = "WHERE rd.sem_status = 0";

    if ($from_date !== '' && $to_date !== '') {
        $where .= " AND DATE(rd.entry_date) BETWEEN ? AND ?";
        $params[] = $from_date;
        $params[] = $to_date;
        $types .= 'ss';
    }

    if ($academic_year !== '') {
        $where .= " AND rd.academic_year = ?";
        $params[] = $academic_year;
        $types .= 's';
    }

    if ($semester !== '') {
        $where .= " AND rd.semester = ?";
        $params[] = $semester;
        $types .= 's';
    }

    $sqlInc = "
        SELECT rd.dept AS dept, COUNT(DISTINCT rd.sreg_no) AS incidents_students
        FROM regular_discipline rd
        $where
        GROUP BY rd.dept
    ";

    $incData = [];
    $incStmt = $db->prepare($sqlInc);
    if ($incStmt) {
        if (!empty($params)) {
            $incStmt->bind_param($types, ...$params);
        }
        if ($incStmt->execute()) {
            $res2 = $incStmt->get_result();
            while ($r = $res2->fetch_assoc()) {
                $dept = $r['dept'] ?? '';
                $incData[$dept] = (int)$r['incidents_students'];
            }
            $res2->close();
        }
        $incStmt->close();
    }

    // ---------------------------
    // 3) Combine results + percentages
    // ---------------------------

    $rows = [];
    $overall_total_students = 0;
    $overall_incidents = 0;

    $allDepts = array_values(
        array_unique(
            array_merge(array_keys($deptTotals), array_keys($incData))
        )
    );
    sort($allDepts, SORT_STRING);

    foreach ($allDepts as $d) {
        $ts = $deptTotals[$d] ?? 0;
        $inc = $incData[$d] ?? 0;
        $pct = ($ts > 0) ? round(($inc / $ts) * 100, 2) : 0.00;

        $rows[] = [
            'dept' => $d,
            'total_students' => $ts,
            'incidents_students' => $inc,
            'percentage' => $pct
        ];

        $overall_total_students += $ts;
        $overall_incidents += $inc;
    }

    $overall_pct = ($overall_total_students > 0)
        ? round(($overall_incidents / $overall_total_students) * 100, 2)
        : 0.00;

    echo json_encode([
        'success' => true,
        'data' => $rows,
        'overall' => [
            'total_students' => $overall_total_students,
            'incidents_students' => $overall_incidents,
            'percentage' => $overall_pct
        ]
    ]);
    exit;
}

/* $from_date = trim($_POST['from_date'] ?? '');
    $to_date = trim($_POST['to_date'] ?? '');
    $academic_year = trim($_POST['academic_year'] ?? '');
    $semester = trim($_POST['semester'] ?? '');

    // get total students per department (active students: status=0)
    $deptTotals = [];
    $sql = "SELECT dept, COUNT(*) AS total_students FROM student WHERE status = 0 GROUP BY dept";
    $res = $db->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $dept = ($r['dept'] === null) ? '' : $r['dept'];
            $deptTotals[$dept] = (int)$r['total_students'];
        }
        $res->close();
    }

    // get incident (discipline) student counts per department (distinct students) with optional filters
    $params = [];
    $types = '';
    $where = "WHERE rd.sem_status = 0"; // only active semester records

    if ($from_date !== '' && $to_date !== '') {
        $where .= " AND DATE(rd.entry_date) BETWEEN ? AND ?";
        $params[] = $from_date;
        $params[] = $to_date;
        $types .= 'ss';
    }

    if ($academic_year !== '') {
        $where .= " AND rd.academic_year = ?";
        $params[] = $academic_year;
        $types .= 's';
    }
    if ($semester !== '') {
        $where .= " AND rd.semester = ?";
        $params[] = $semester;
        $types .= 's';
    }

    $sqlInc = "SELECT rd.dept AS dept, COUNT(DISTINCT rd.sreg_no) AS incidents_students FROM regular_discipline rd " . $where . " GROUP BY rd.dept";
    $incStmt = $db->prepare($sqlInc);
    $incData = [];
    if ($incStmt) {
        if (!empty($params)) {
            $incStmt->bind_param($types, ...$params);
        }
        if ($incStmt->execute()) {
            $res2 = $incStmt->get_result();
            while ($r = $res2->fetch_assoc()) {
                $dept = ($r['dept'] === null) ? '' : $r['dept'];
                $incData[$dept] = (int)$r['incidents_students'];
            }
            $res2->close();
        }
        $incStmt->close();
    }

    // 3) combine and compute percentages
    $rows = [];
    $overall_total_students = 0;
    $overall_incidents = 0;
    // include all departments seen in either map
    $allDepts = array_values(array_unique(array_merge(array_keys($deptTotals), array_keys($incData))));
    sort($allDepts, SORT_STRING);
    foreach ($allDepts as $d) {
        $ts = isset($deptTotals[$d]) ? $deptTotals[$d] : 0;
        $inc = isset($incData[$d]) ? $incData[$d] : 0;
        $pct = ($ts > 0) ? round(($inc / $ts) * 100, 2) : 0.00;
        $rows[] = [
            'dept' => $d,
            'total_students' => $ts,
            'incidents_students' => $inc,
            'percentage' => $pct
        ];
        $overall_total_students += $ts;
        $overall_incidents += $inc;
    }

    $overall_pct = ($overall_total_students > 0) ? round(($overall_incidents / $overall_total_students) * 100, 2) : 0.00;

    echo json_encode([
        'success' => true,
        'data' => $rows,
        'overall' => [
            'total_students' => $overall_total_students,
            'incidents_students' => $overall_incidents,
            'percentage' => $overall_pct
        ]
    ]);
    exit;
} */


// Process AJAX request or show page
if (isset($_GET['action']) && $_GET['action'] === 'fetch_records') {
    header('Content-Type: application/json');
    $sreg_no = isset($_GET['sreg_no']) ? trim($_GET['sreg_no']) : '';
    // Prepare SQL with filter if provided
    if ($sreg_no !== '') {
        $stmt = $db->prepare(
            "SELECT sd.s_id, sd.entry_date, it.issue_name, sd.status, sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
       FROM regular_discipline sd
       LEFT JOIN issue_table it ON sd.issue_id = it.i_id
       WHERE sd.sreg_no LIKE CONCAT('%', ?, '%')
       ORDER BY sd.entry_date DESC"
        );
        $stmt->bind_param('s', $sreg_no);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT sd.s_id, sd.entry_date, it.issue_name, sd.status, sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
            FROM regular_discipline sd
            LEFT JOIN issue_table it ON sd.issue_id = it.i_id
            ORDER BY sd.entry_date DESC";
        $result = $db->query($sql);
    }
    $data = [];
    if ($result) {
        $serial = 1;
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'serial' => $serial++,
                'entry_date' => date('Y-m-d', strtotime($row['entry_date'])),
                'issue' => $row['issue_name'],
                'status' => $row['status'],
                'close_date' => ($row['close_date'] ? date('Y-m-d', strtotime($row['close_date'])) : '-'),
                'action_taken' => $row['action_taken'] ?? '-',
                'mentor' => $row['mentor'] ?? '-',
                'occurrence' => $row['occurrence'] ?? '-'
            ];
        }
    }
    echo json_encode(['data' => $data]);
    exit;
}



/* // Process AJAX request or show page
if (isset($_GET['action']) && $_GET['action'] === 'fetch_records') {
    header('Content-Type: application/json');
    $sreg_no = isset($_GET['sreg_no']) ? trim($_GET['sreg_no']) : '';
    // Prepare SQL with filter if provided
    if ($sreg_no !== '') {
        $stmt = $db->prepare(
            "SELECT sd.s_id, sd.entry_date, it.issue_name, sd.status, sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
       FROM regular_discipline sd
       LEFT JOIN issue_table it ON sd.issue_id = it.i_id
       WHERE sd.sreg_no LIKE CONCAT('%', ?, '%')
       ORDER BY sd.entry_date DESC"
        );
        $stmt->bind_param('s', $sreg_no);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $sql = "SELECT sd.s_id, sd.entry_date, it.issue_name, sd.status, sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
            FROM regular_discipline sd
            LEFT JOIN issue_table it ON sd.issue_id = it.i_id
            ORDER BY sd.entry_date DESC";
        $result = $db->query($sql);
    }
    $data = [];
    if ($result) {
        $serial = 1;
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'serial' => $serial++,
                'entry_date' => date('Y-m-d', strtotime($row['entry_date'])),
                'issue' => $row['issue_name'],
                'status' => $row['status'],
                'close_date' => ($row['close_date'] ? date('Y-m-d', strtotime($row['close_date'])) : '-'),
                'action_taken' => $row['action_taken'] ?? '-',
                'mentor' => $row['mentor'] ?? '-',
                'occurrence' => $row['occurrence'] ?? '-'
            ];
        }
    }
    echo json_encode(['data' => $data]);
    exit;
} else {
    renderPage();
} */
//function to filter by sreg no
function read_all_records($db)
{
    $sql = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.entry_date, sd.entry_time, it.issue_name, sd.status,
             sd.close_date, sd.unlocked_at, sd.action_taken, sd.mentor, sd.occurrence
         FROM regular_discipline sd
         LEFT JOIN issue_table it ON sd.issue_id = it.i_id
         ORDER BY sd.entry_date DESC";
    $result = $db->query($sql);
    $data = [];
    if ($result) {
        $serial = 1;
        while ($row = $result->fetch_assoc()) {
            // Check 1-day timeout for remarks using entry time when available
            $isRemarkTimeout = isRemarkTimedOut(
                $row['entry_date'] ?? '',
                $row['entry_time'] ?? '',
                $row['close_date'] ?? '',
                $row['action_taken'] ?? '',
                $row['unlocked_at'] ?? ''
            );
            $isCloseTimeout = isCloseTimedOut(
                $row['close_date'] ?? '',
                $row['status'] ?? '',
                $row['action_taken'] ?? '',
                $row['unlocked_at'] ?? ''
            );

            $data[] = [
                'serial' => $serial++,
                's_id' => $row['s_id'],
                's_name' => $row['s_name'] ?? '-',
                'entry_date' => $row['entry_date'],
                'entry_time' => $row['entry_time'] ?? '',
                'issue' => $row['issue_name'] ?? '-',
                'status' => $row['status'] ?? '-',
                'close_date' => $row['close_date'] ?? '-',
                'action_taken' => $row['action_taken'] ?? '-',
                'mentor' => $row['mentor'] ?? '-',
                'occurrence' => $row['occurrence'] ?? '-',
                'is_remark_timeout' => $isRemarkTimeout,
                'is_close_timeout' => $isCloseTimeout
            ];
        }
    }
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

function filter_by_sreg($db, $sreg_no)
{
    if (empty($sreg_no)) {
        echo json_encode(['success' => true, 'data' => []]);
        return;
    }

    $query = "SELECT 
                        sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.entry_date, sd.entry_time,
                        sd.close_date,
                        sd.unlocked_at,
                        sd.issue_id, IFNULL(it.issue_name, '') AS issue_name,
                        sd.occurrence, sd.action_taken, sd.file_upload,
                        sd.mentor, sd.status, sd.t_id,
                        IFNULL(tt.timing_name, '') AS timing_name,
                        sd.remarks
                FROM regular_discipline sd
                LEFT JOIN issue_table it ON sd.issue_id = it.i_id
                LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
                WHERE sd.sem_status=0
                    AND sd.sreg_no = ?
                ORDER BY sd.status='pending' desc";


    $stmt = $db->prepare($query);
    $stmt->bind_param('s', $sreg_no);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    $serial = 1;

    while ($row = $result->fetch_assoc()) {
        // Check 1-day timeout for remarks using entry time when available
        $isRemarkTimeout = isRemarkTimedOut(
            $row['entry_date'] ?? '',
            $row['entry_time'] ?? '',
            $row['close_date'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );
        $isCloseTimeout = isCloseTimedOut(
            $row['close_date'] ?? '',
            $row['status'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );
        $isCloseTimeout = isCloseTimedOut(
            $row['close_date'] ?? '',
            $row['status'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );

        // format date for consistency
        $entryDateFormatted = !empty($row['entry_date'])
            ? date('d/m/Y', strtotime($row['entry_date']))
            : '----';

        $data[] = [
            'serial' => $serial++,
            's_id' => $row['s_id'],
            'sreg_no' => $row['sreg_no'],
            's_name' => $row['s_name'],
            'year' => $row['year'],
            'department' => $row['dept'],
            'entry_date' => $row['entry_date'],
            'entry_time' => $row['entry_time'] ?? '',

            'issue_name' => $row['issue_name'],
            'timing_name' => $row['timing_name'],
            'remarks' => $row['remarks'],

            'occurrence' => $row['occurrence'],
            'close_date' => !empty($row['close_date'])
                ? date('d/m/Y', strtotime($row['close_date']))
                : '----',

            'action_taken' => $row['action_taken'],
            'file' => $row['file_upload'],
            'file_upload' => $row['file_upload'],
            'mentor' => $row['mentor'],
            'status' => $row['status'],
            'is_remark_timeout' => $isRemarkTimeout,
            'is_close_timeout' => $isCloseTimeout
        ];
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

//discipline view by students
function fetch_by_sreg($db, $sreg_no)
{
    if (empty($sreg_no)) {
        echo json_encode(['success' => true, 'data' => []]);
        return;
    }

    $query = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.entry_date, it.issue_name, sd.status,
            sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
        FROM regular_discipline sd
        LEFT JOIN issue_table it ON sd.issue_id = it.i_id
        WHERE sd.sreg_no = ? ANd sd.sem_status=0
        ORDER BY sd.entry_date DESC";

    $stmt = $db->prepare($query);
    $stmt->bind_param('s', $sreg_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    $serial = 1;

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'serial' => $serial++,
            's_name' => $row['s_name'] ?? '-',
            'entry_date' => $row['entry_date'],
            'issue' => $row['issue_name'] ?? '-',
            'status' => $row['status'] ?? '-',
            'close_date' => $row['close_date'] ?? '-',
            'action_taken' => $row['action_taken'] ?? '-',
            'mentor' => $row['mentor'] ?? '-',
            'occurrence' => $row['occurrence'] ?? '-'
        ];
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

// Read validated records (rows moved to deleted_discipline)
function read_validated($db)
{
    $data = [];
    // Optionally accept date filters
    $from_date = trim($_POST['from_date'] ?? '');
    $to_date = trim($_POST['to_date'] ?? '');

    $baseSql = "SELECT dd.s_id, dd.sreg_no, dd.s_name, dd.year, dd.batch, dd.dept, dd.entry_date, dd.issue_id, IFNULL(it.issue_name, '') AS issue_name, dd.status, dd.close_date, dd.occurrence, dd.file_upload, dd.action_taken, dd.mentor, dd.advisor, dd.academic_year, dd.semester, dd.t_id, dd.remarks, dd.entered_by, IFNULL(tt.timing_name, '') AS timing_name
            FROM deleted_discipline dd 
            LEFT JOIN issue_table it ON dd.issue_id = it.i_id
            LEFT JOIN timing_table tt ON dd.t_id = tt.t_id WHERE dd.sem_status =0";

    $params = [];
    $types = '';
    if ($from_date !== '' && $to_date !== '') {
        $baseSql .= ' WHERE DATE(dd.entry_date) BETWEEN ? AND ?';
        $params[] = $from_date;
        $params[] = $to_date;
        $types .= 'ss';
    }

    $baseSql .= ' ORDER BY dd.s_id DESC';

    if (!empty($params)) {
        $stmt = $db->prepare($baseSql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
            $stmt->close();
        }
    } else {
        $res = $db->query($baseSql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $data[] = $row;
            }
            $res->close();
        }
    }

    echo json_encode(['success' => true, 'data' => $data, 'message' => 'Successfully retrieved validated (deleted) records']);
    exit;
}
//highauth
function get_highauth_dashboard_stats($db)
{
    try {
        // Get today's date in server timezone
        $today = date('Y-m-d');

        // Get total student strength - Modified query to count all active students
        $totalQuery = "SELECT COUNT(*) AS totalStrength FROM student where status=0";
        $totalStmt = $db->prepare($totalQuery);
        if (!$totalStmt) {
            throw new Exception("Failed to prepare total strength query");
        }
        $totalStmt->execute();
        $totalResult = $totalStmt->get_result();
        $totalRow = $totalResult->fetch_assoc();
        $totalStrength = (int) ($totalRow['totalStrength'] ?? 0);
        $totalStmt->close();

        // Get today's discipline records count using prepared statement
        $todayQuery = "SELECT COUNT(*) AS todayCount 
                      FROM regular_discipline 
                      WHERE DATE(entry_date) = ? 
                      AND high_alert = 0 AND sem_status =0";
        $todayStmt = $db->prepare($todayQuery);
        if (!$todayStmt) {
            throw new Exception("Failed to prepare today's count query");
        }
        $todayStmt->bind_param('s', $today);
        $todayStmt->execute();
        $todayResult = $todayStmt->get_result();
        $todayRow = $todayResult->fetch_assoc();
        $todayCount = (int) ($todayRow['todayCount'] ?? 0);
        $todayStmt->close();

        // Get pending cases count using prepared statement
        $pendingQuery = "SELECT COUNT(*) AS pendingCount 
                        FROM regular_discipline 
                        WHERE LOWER(status) = 'pending'
                        AND high_alert = 0 AND sem_status =0";
        $pendingStmt = $db->prepare($pendingQuery);
        if (!$pendingStmt) {
            throw new Exception("Failed to prepare pending count query");
        }
        $pendingStmt->execute();
        $pendingResult = $pendingStmt->get_result();
        $pendingRow = $pendingResult->fetch_assoc();
        $pendingCount = (int) ($pendingRow['pendingCount'] ?? 0);
        $pendingStmt->close();

        // Calculate percentage with proper error handling
        $percentage = $totalStrength > 0 ? round(($todayCount / $totalStrength) * 100, 2) : 0.00;

        // Return success response with debugging info
        echo json_encode([
            'success' => true,
            'data' => [
                'totalStrength' => $totalStrength,
                'todayCount' => $todayCount,
                'pendingCount' => $pendingCount,
                'percentage' => $percentage
            ],
            'debug' => [
                'date' => $today,
                'sql_total' => $totalQuery
            ]
        ]);
    } catch (Exception $e) {
        // Return error response
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching dashboard stats: ' . $e->getMessage()
        ]);
    }
    exit;
}

function highauth_lock_unlock(array $row): array
{
    $entryDateRaw = $row['entry_date'] ?? '';
    $entryTimeRaw = $row['entry_time'] ?? '';
    $closeDateRaw = $row['close_date'] ?? '';

    $row['is_remark_timeout'] = isRemarkTimedOut(
        $entryDateRaw,
        $entryTimeRaw,
        $closeDateRaw,
        $row['action_taken'] ?? '',
        $row['unlocked_at'] ?? ''
    );
    $row['is_close_timeout'] = isCloseTimedOut(
        $closeDateRaw,
        $row['status'] ?? '',
        $row['action_taken'] ?? '',
        $row['unlocked_at'] ?? ''
    );

    $previousStatus = strtolower(trim((string) ($row['previous_status'] ?? '')));
    $row['unlock_pending'] = ($previousStatus === 'locked');

    return $row;
}

function get_highauth_initial_data($db)
{
    $disciplineData = [];
    $yearCounts = [];
    $reasonCounts = [];

    // $sql = "
    //       SELECT sd.*, COALESCE(sd.occurrence, 0) AS occurrence, i.issue_name,
    //                         IFNULL(tt.timing_name, '') AS timing_name,
    //                         sd.feedback AS remark_unlock_reason,
    //                         sd.feedback AS close_unlock_reason
    //         FROM regular_discipline sd
    //         LEFT JOIN issue_table i ON sd.issue_id = i.i_id
    //         LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
    //         WHERE sd.high_alert = 0 AND sd.sem_status=0 AND 
    //         ORDER BY 
    //             CASE LOWER(sd.status) WHEN 'pending' THEN 0 WHEN 'locked' THEN 1 WHEN 'closed' THEN 2 ELSE 3 END ASC,
    //             sd.occurrence DESC";
     $sql = "
    SELECT sd.*, COALESCE(sd.occurrence, 0) AS occurrence, i.issue_name,
           IFNULL(tt.timing_name, '') AS timing_name
    FROM regular_discipline sd
    LEFT JOIN issue_table i ON sd.issue_id = i.i_id
    LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
    WHERE sd.high_alert = 0 AND sd.sem_status=0
    ORDER BY 
        CASE LOWER(sd.status) WHEN 'pending' THEN 0 WHEN 'locked' THEN 1 WHEN 'closed' THEN 2 ELSE 3 END ASC,
        sd.occurrence DESC";
    $res = $db->query($sql);

    while ($row = $res->fetch_assoc()) {
        // Compute timeout flags before formatting dates/status so IQAC can show locked windows
        $row = highauth_lock_unlock($row);

        $statusLower = strtolower(trim((string) $row['status']));
        if ($statusLower === 'closed') {
            $row['status'] = 'Closed';
        } elseif ($statusLower === 'locked') {
            $row['status'] = 'Locked';
        } else {
            $row['status'] = 'Pending';
        }
        $row['entry_date'] = !empty($row['entry_date']) ? date('Y-m-d', strtotime($row['entry_date'])) : '';
        $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '';
        $disciplineData[] = $row;
    }

    $rY = $db->query("SELECT year, COUNT(*) cnt FROM regular_discipline  WHERE high_alert = 0 GROUP BY year");
    while ($row = $rY->fetch_assoc()) {
        if ($row['year'] !== null && $row['year'] !== '') {
            $yearCounts[$row['year']] = (int) $row['cnt'];
        }
    }

    $rR = $db->query("
        SELECT i.issue_name reason, COUNT(*) cnt
        FROM regular_discipline  sd
        LEFT JOIN issue_table i ON sd.issue_id=i.i_id
        WHERE sd.high_alert = 0 and sd.sem_status=0
        GROUP BY i.issue_name
    ");
    while ($row = $rR->fetch_assoc()) {
        $reasonCounts[$row['reason'] ?? 'Unknown'] = (int) $row['cnt'];
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'yearCounts' => $yearCounts,
            'reasonCounts' => $reasonCounts,
            'disciplineData' => $disciplineData
        ]
    ]);
    exit;
}

function get_highauth_suspension_data($db)
{
    $data = [];
    // Include file_upload from regular_discipline (if present) so frontend can show view/download links
    $sql = "
      SELECT h.h_id, h.s_id, h.sreg_no, h.reason, h.enquiry_date, h.suspension_sdate, h.suspension_edate,
             s.sname, s.batch, s.dept, rd.file_upload
      FROM high_alert h
      LEFT JOIN student s ON h.sreg_no = s.sid
      LEFT JOIN regular_discipline rd ON h.s_id = rd.s_id
      where rd.sem_status=0 and s.status=0
      ORDER BY 
        CASE s.status WHEN 'Pending' THEN 0 WHEN 'Closed' THEN 1 ELSE 2 END ASC,
        h.enquiry_date DESC";
    $res = $db->query($sql);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $data[] = [
                'h_id' => $row['h_id'] ?? null,
                's_id' => $row['s_id'] ?? null,
                'sreg_no' => $row['sreg_no'] ?? '',
                'reason' => $row['reason'] ?? '',
                'enquiry_date' => $row['enquiry_date'] ?? '',
                'suspension_sdate' => $row['suspension_sdate'] ?? '',
                'suspension_edate' => $row['suspension_edate'] ?? '',
                'sname' => $row['sname'] ?? '',
                'batch' => $row['batch'] ?? '',
                'dept' => $row['dept'] ?? '',
                'file_upload' => $row['file_upload'] ?? ''
            ];
        }
        $res->close();
    }
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
//high authority search records
function highauth_read_all_records($db)
{
    $sql = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.entry_date, sd.entry_time, it.issue_name, sd.status,
             sd.close_date, sd.action_taken, sd.mentor, sd.occurrence
         FROM regular_discipline sd
         LEFT JOIN issue_table it ON sd.issue_id = it.i_id
         where sd.high_alert = 0 and sd.sem_status=0
         ORDER BY sd.occurrence DESC";
    $result = $db->query($sql);
    $data = [];
    if ($result) {
        $serial = 1;
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'serial' => $serial++,
                's_name' => $row['s_name'] ?? '-',
                'entry_date' => $row['entry_date'],
                'entry_time' => $row['entry_time'] ?? '',
                'issue' => $row['issue_name'] ?? '-',
                'occurrence' => $row['occurrence'] ?? '-',
                'close_date' => $row['close_date'] ?? '-',
                'action_taken' => $row['action_taken'] ?? '-',
                'mentor' => $row['mentor'] ?? '-',

                'status' => $row['status'] ?? '-'
            ];
        }
    }
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
//high authority search

function highauth_filter_by_sreg($db, $sreg_no)
{
    if (empty($sreg_no)) {
        echo json_encode(['success' => true, 'data' => []]);
        return;
    }

    $query = "SELECT 
            sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.entry_date, sd.entry_time,
            sd.close_date,
            sd.issue_id, IFNULL(it.issue_name, '') AS issue_name,
            sd.occurrence, sd.action_taken, sd.file_upload,
            sd.mentor, sd.status, sd.t_id,
            IFNULL(tt.timing_name, '') AS timing_name,
            sd.remarks
        FROM regular_discipline sd
        LEFT JOIN issue_table it ON sd.issue_id = it.i_id
        LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
        WHERE sd.sreg_no = ? and sd.sem_status=0
        ORDER BY sd.occurrence DESC";
    $stmt = $db->prepare($query);
    $stmt->bind_param('s', $sreg_no);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    $serial = 1;

    while ($row = $result->fetch_assoc()) {

        // format date for consistency
        $row['entry_date'] = !empty($row['entry_date'])
            ? date('d-m-Y', strtotime($row['entry_date']))
            : '-';

        $data[] = [
            'serial' => $serial++,

            's_name' => $row['s_name'],
            'year' => $row['year'],
            'department' => $row['dept'],
            'entry_date' => $row['entry_date'],
            'entry_time' => $row['entry_time'] ?? '',

            'issue_name' => $row['issue_name'],
            'timing_name' => $row['timing_name'],
            'remarks' => $row['remarks'],

            'occurrence' => $row['occurrence'],
            'close_date' => !empty($row['close_date'])
                ? date('d-m-Y', strtotime($row['close_date']))
                : '-',

            'action_taken' => $row['action_taken'],
            'file' => $row['file_upload'],
            'mentor' => $row['mentor'],
            'status' => $row['status']
        ];
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}


// high authority total count in report
// get total students count (prepared statement)
function highauth_get_total_students($db)
{
    $response = ['success' => false, 'total' => 0];

    $sql = "SELECT COUNT(*) AS total FROM student where status=0";
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        $response['message'] = 'Prepare failed: ' . $db->error;
        echo json_encode($response);
        exit;
    }

    if (!$stmt->execute()) {
        $response['message'] = 'Execution failed: ' . $stmt->error;
        $stmt->close();
        echo json_encode($response);
        exit;
    }

    $result = $stmt->get_result();
    if ($result) {
        $row = $result->fetch_assoc();
        $response['total'] = isset($row['total']) ? (int) $row['total'] : 0;
        $response['success'] = true;
    } else {
        $response['message'] = 'Failed to retrieve result: ' . $stmt->error;
    }

    $stmt->close();
    echo json_encode($response);
    exit;
}

/**
 * Return department-wise student totals and incident (discipline) student counts for a date range
 * Response: { success: true, overall: { total_students, incidents_students, percentage }, data: [ { dept, total_students, incidents_students, percentage }, ... ] }
 */

function dc_search_records_filter($db, $sreg_no)
{
    if (empty($sreg_no)) {
        echo json_encode(['success' => true, 'data' => []]);
        return;
    }

    $query = "SELECT 
            sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.entry_date, sd.entry_time,
            sd.close_date,
            sd.issue_id, IFNULL(it.issue_name, '') AS issue_name,
            sd.occurrence, sd.action_taken, sd.file_upload,
            sd.mentor, sd.status, sd.t_id,
            IFNULL(tt.timing_name, '') AS timing_name,
            sd.remarks
                FROM regular_discipline sd
                LEFT JOIN issue_table it ON sd.issue_id = it.i_id
                LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
                WHERE sd.sreg_no = ?
                    AND sd.sem_status = 0
        ORDER BY 
            CASE WHEN sd.status = 'pending' THEN 0 ELSE 1 END,
            sd.entry_date DESC";

    $stmt = $db->prepare($query);
    $stmt->bind_param('s', $sreg_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = [];
    $serial = 1;

    while ($row = $result->fetch_assoc()) {

        // format date for consistency
        $row['entry_date'] = !empty($row['entry_date'])
            ? date('d/m/Y', strtotime($row['entry_date']))
            : '----';

        $data[] = [
            'serial' => $serial++,

            's_id' => $row['s_id'],
            'sreg_no' => $row['sreg_no'],
            's_name' => $row['s_name'],
            'year' => $row['year'],
            'department' => $row['dept'],
            'entry_date' => $row['entry_date'],
            'entry_time' => $row['entry_time'] ?? '',

            'issue_name' => $row['issue_name'],
            'timing_name' => $row['timing_name'],
            'remarks' => $row['remarks'],

            'occurrence' => $row['occurrence'],
            'close_date' => !empty($row['close_date'])
                ? date('d/m/Y', strtotime($row['close_date']))
                : '----',

            'action_taken' => $row['action_taken'],
            'file' => $row['file_upload'],
            'mentor' => $row['mentor'],
            'status' => $row['status']
        ];
    }
    echo json_encode(['success' => true, 'data' => $data]);
    $stmt->close();
}

function dc_search_records_delete($db, $s_id)
{
    if (empty($s_id)) {
        echo json_encode(['success' => false, 'message' => 'Record ID is required']);
        return;
    }
    // We will move the record to deleted_discipline (archive) and then delete
    $db->begin_transaction();
    try {
        // Fetch the record to be deleted
        $sel = $db->prepare('SELECT * FROM regular_discipline WHERE s_id = ? AND sem_status = 0 LIMIT 1');
        if (!$sel)
            throw new Exception('Prepare select failed: ' . $db->error);
        $sel->bind_param('i', $s_id);
        $sel->execute();
        $res = $sel->get_result();
        $row = $res->fetch_assoc();
        $sel->close();

        if (!$row) {
            $db->rollback();
            echo json_encode(['success' => false, 'message' => 'Record not found']);
            return;
        }

        $sreg_no = $row['sreg_no'];
        $deletedOccurrence = isset($row['occurrence']) ? (int) $row['occurrence'] : 0;

        // Insert into deleted_discipline (archive) - adapt columns to match table
        $insSql = "INSERT INTO deleted_discipline (s_id, sreg_no, s_name, year, batch, dept, entry_date, issue_id, status, close_date, occurrence, file_upload, action_taken, mentor, advisor, academic_year, semester, t_id, remarks, entered_by , sem_status)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? ,?)";
        $ins = $db->prepare($insSql);
        if (!$ins)
            throw new Exception('Prepare insert failed: ' . $db->error);
        $ins->bind_param(
            'issssssississssssissi',
            $row['s_id'],
            $row['sreg_no'],
            $row['s_name'],
            $row['year'],
            $row['batch'],
            $row['dept'],
            $row['entry_date'],
            $row['issue_id'],
            $row['status'],
            $row['close_date'],
            $row['occurrence'],
            $row['file_upload'],
            $row['action_taken'],
            $row['mentor'],
            $row['advisor'],
            $row['academic_year'],
            $row['semester'],
            $row['t_id'],
            $row['remarks'],
            $row['entered_by'],
            $row['sem_status']
        );
        $okIns = $ins->execute();
        $ins->close();
        if (!$okIns)
            throw new Exception('Failed to archive record: ' . $db->error);

        // Delete from regular_discipline
        $del = $db->prepare('DELETE FROM regular_discipline WHERE s_id = ? AND sem_status=0');
        if (!$del)
            throw new Exception('Prepare delete failed: ' . $db->error);
        $del->bind_param('i', $s_id);
        $okDel = $del->execute();
        $del->close();
        if (!$okDel)
            throw new Exception('Failed to delete record: ' . $db->error);

        // Decrement occurrence for same sreg_no where occurrence > deletedOccurrence
        if ($deletedOccurrence > 0 && !empty($sreg_no)) {
            $upd = $db->prepare('UPDATE regular_discipline SET occurrence = occurrence - 1 WHERE sreg_no = ? AND occurrence > ?');
            if ($upd) {
                $upd->bind_param('si', $sreg_no, $deletedOccurrence);
                $upd->execute();
                $upd->close();
            }
        }

        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Record validated and archived', 'sreg_no' => $sreg_no, 'deleted_occurrence' => $deletedOccurrence]);
        return;
    } catch (Exception $e) {
        $db->rollback();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        return;
    }
}


// TEAM - 02 FUNCTIONS ()

function fetchStudent(mysqli $db): void
{
    $sreg = trim($_POST['sreg_no'] ?? $_GET['sreg_no'] ?? '');
    if ($sreg === '') {
        respond(['error' => 'Student roll number is required']);
    }

    $stmt = $db->prepare('SELECT sid, sname, batch, dept, section, mentor FROM student WHERE sid = ? AND status = 0 LIMIT 1');
    if (!$stmt) {
        respond(['error' => 'Prepare failed: ' . $db->error]);
    }
    $stmt->bind_param('s', $sreg);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    $stmt->close();

    if ($data) {
        respond($data);
    }

    respond(['error' => 'No student found']);
}

function insertYearlyIncharge(mysqli $db): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['success' => false, 'message' => 'Invalid request method']);
    }

    // Useful for debugging when users check the wrong DB in phpMyAdmin
    $activeDb = '';
    $dbRes = $db->query('SELECT DATABASE() AS db');
    if ($dbRes && ($dbRow = $dbRes->fetch_assoc())) {
        $activeDb = (string)($dbRow['db'] ?? '');
    }

    $payload = $_POST;
    $sreg_no = trim($payload['sreg_no'] ?? '');
    $sname = trim($payload['sname'] ?? '');
    $dept = trim($payload['dept'] ?? '');
    $section = trim($payload['section'] ?? '');
    $batch = trim($payload['batch'] ?? '');
    $mentor = trim($payload['mentor'] ?? '');
    $entry_date = $payload['entry_date'] ?? null;
    $entry_time = trim($payload['entry_time'] ?? '');
    $client_tz_offset = $payload['client_tz_offset'] ?? null;
    $issue_id = $payload['issue_id'] ?? null;
    $issue_time = $payload['issue_time'] ?? null;
    $remarks = $payload['remarks'] ?? null;

    if ($issue_time === '') $issue_time = null;

    if ($sreg_no === '' || !$issue_id || !$entry_date) {
        respond(['success' => false, 'message' => 'Missing required fields', 'db' => $activeDb]);
    }

    // Normalize for DB storage:
    // - entry_time (TIME) must store the MANUAL time the user selected in the Entry Time field
    // - entry_date (DATETIME) must store the selected date + the ACTUAL system time-of-entry
    // This does not affect the manual time-based issue field (issue_time / t_id).
    $entryDateOnly = trim((string)$entry_date);
    $entryDateTs = strtotime($entryDateOnly);
    if ($entryDateTs === false) {
        respond(['success' => false, 'message' => 'Invalid entry date', 'db' => $activeDb]);
    }

    // Manual entry time from HTML <input type="time"> comes as HH:MM; store as HH:MM:SS
    if ($entry_time === '') {
        // Backward compatible default for older clients
        $entry_time = '00:00:00';
    } elseif (preg_match('/^\d{2}:\d{2}$/', $entry_time)) {
        $entry_time .= ':00';
    } elseif (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $entry_time)) {
        respond(['success' => false, 'message' => 'Invalid entry time', 'db' => $activeDb]);
    }

    // Convert the MANUAL time to IST if the client is not in IST.
    // We interpret the user's selected (date + time) in the client's local offset, then convert to Asia/Kolkata.
    // If offset is missing/invalid, we assume the manual time is already IST.
    if ($client_tz_offset !== null && $client_tz_offset !== '') {
        $offsetMinutes = filter_var($client_tz_offset, FILTER_VALIDATE_INT);
        if ($offsetMinutes !== false) {
            // JS getTimezoneOffset(): minutes to add to local time to get UTC.
            // Timezone offset from UTC is the negative of that.
            $utcOffsetMinutes = -$offsetMinutes;
            $sign = $utcOffsetMinutes >= 0 ? '+' : '-';
            $abs = abs($utcOffsetMinutes);
            $hh = str_pad((string)intdiv($abs, 60), 2, '0', STR_PAD_LEFT);
            $mm = str_pad((string)($abs % 60), 2, '0', STR_PAD_LEFT);
            $clientTz = new DateTimeZone($sign . $hh . ':' . $mm);

            try {
                $clientDt = new DateTimeImmutable(date('Y-m-d', $entryDateTs) . ' ' . $entry_time, $clientTz);
                $istDt = $clientDt->setTimezone(new DateTimeZone('Asia/Kolkata'));
                $entry_time = $istDt->format('H:i:s');
            } catch (Exception $e) {
                // If conversion fails, keep manual time as-is
            }
        }
    }

    // Actual system time-of-entry (server time)
    $actualEntryTime = date('H:i:s');
    $entry_date = date('Y-m-d', $entryDateTs) . ' ' . $actualEntryTime;

    // Determine next occurrence
    $checkSql = 'SELECT MAX(occurrence) AS last_occ FROM regular_discipline WHERE sreg_no = ?';
    $stmt = $db->prepare($checkSql);
    $stmt->bind_param('s', $sreg_no);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    $nextOccurrence = ($row && $row['last_occ']) ? ((int)$row['last_occ'] + 1) : 1;

    $entered_by = trim($payload['entered_by'] ?? '');

    // Fetch batch from student table if available
    $batchFromStudent = null;
    $batchStartYear = null;
    $studentStmt = $db->prepare('SELECT batch FROM student WHERE sid = ? LIMIT 1');
    if ($studentStmt) {
        $studentStmt->bind_param('s', $sreg_no);
        $studentStmt->execute();
        $res = $studentStmt->get_result();
        if ($r = $res->fetch_assoc()) {
            $batchFromStudent = $r['batch'] ?? null;
        }
        $studentStmt->close();
    }

    $effectiveBatch = $batchFromStudent ?: $batch;

    // Extract start year from batch string (e.g., 2023-2027)
    if ($effectiveBatch && preg_match('/^([0-9]{4})/', $effectiveBatch, $m)) {
        $batchStartYear = intval($m[1]);
    }

    // Compute academic year / semester / year label using session-based logic
    $computed = computeAcademicAndSemester($entry_date, $batchStartYear, dept: $dept);

    // Academic year:
    // Prefer session value when available, otherwise fall back to computed / derived
    $academic_year_val = trim((string)($_SESSION['academic_year'] ?? ($computed['academic_year'] ?? '')));
    if ($academic_year_val === '') {
        $ayTs = strtotime($entry_date);
        if ($ayTs !== false) {
            $y = (int)date('Y', $ayTs);
            $m = (int)date('n', $ayTs);
            // Typical academic year: Jun/Jul .. May/Jun
            $academic_year_val = ($m >= 6)
                ? sprintf('%d-%d', $y, $y + 1)
                : sprintf('%d-%d', $y - 1, $y);
        }
    }

    // Semester & year label should be computed from batch start year + entry date and session semester windows
    $year_label_val = $computed['year'];
    $semester_val = $computed['semester'];

    // Fallback: if semester couldn't be computed (missing batch), derive sem part from session semester ranges
    if (empty($semester_val)) {
        // Determine sem part (1 or 2) using session sem start/end
        $semPart = getSemesterPartFromSession($entry_date) ?? 1;
        // If we have a batch start year, try to compute relative semester using entry year
        if (!empty($batchStartYear)) {
            $entryYear = (int)date('Y', strtotime($entry_date));
            $yearDiff = $entryYear - (int)$batchStartYear;
            if ($yearDiff < 0) $yearDiff = 0;
            $maxSemester = getMaxSemesters($dept);
            $semester_val = ($yearDiff * 2) + $semPart;
            if ($semester_val < 1) $semester_val = 1;
            if ($semester_val > $maxSemester) $semester_val = $maxSemester;
            $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
            $year_label_val = $map[(int)ceil($semester_val / 2)] ?? null;
        } else {
            // No batch info - fall back to semester = semPart and year label accordingly
            $semester_val = $semPart;
            $year_label_val = ($semPart == 1) ? 'I' : 'I';
        }
    }

    // Log debug information for verification
    error_log(sprintf(
        "[insertYearlyIncharge] session_ay=%s, computed_ay=%s, stored_ay=%s, batchStart=%s, semester=%s, year=%s, entry_date=%s, entry_time=%s",
        $_SESSION['academic_year'] ?? 'NULL',
        $computed['academic_year'] ?? 'NULL',
        $academic_year_val ?: 'NULL',
        $batchStartYear ?? 'NULL',
        $semester_val ?? 'NULL',
        $year_label_val ?? 'NULL',
        $entry_date ?? 'NULL',
        $entry_time ?? 'NULL'
    ));

    // Ensure DB schema has entry_time column (otherwise INSERT will fail)
    $colRes = $db->query("SHOW COLUMNS FROM `regular_discipline` LIKE 'entry_time'");
    if ($colRes === false) {
        respond(['success' => false, 'message' => 'Schema check failed: ' . $db->error, 'db' => $activeDb]);
    }
    if ($colRes->num_rows === 0) {
        respond([
            'success' => false,
            'message' => "Database column missing: regular_discipline.entry_time. Run: ALTER TABLE regular_discipline ADD COLUMN entry_time TIME NULL AFTER entry_date;",
            'db' => $activeDb,
        ]);
    }

    // Note: We intentionally do not require any extra audit columns here.
    // Actual time-of-entry is stored via entry_time and the time portion of entry_date.

    // Insert into DB
    $insertSql = 'INSERT INTO regular_discipline 
        (sreg_no, s_name, dept, batch, mentor, entry_date, entry_time, issue_id, t_id, remarks, occurrence, entered_by, year, academic_year, semester) 
        VALUES (UPPER(?), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $insertStmt = $db->prepare($insertSql);
    if (!$insertStmt) {
        respond(['success' => false, 'message' => 'Insert prepare failed: ' . $db->error, 'db' => $activeDb]);
    }
    $insertStmt->bind_param(
        'sssssssiisisssi',
        $sreg_no,
        $sname,
        $dept,
        $effectiveBatch,
        $mentor,
        $entry_date,
        $entry_time,
        $issue_id,
        $issue_time,
        $remarks,
        $nextOccurrence,
        $entered_by,
        $year_label_val,
        $academic_year_val,
        $semester_val
    );

    if (!$insertStmt->execute()) {
        $message = 'Insert failed. stmt_errno=' . $insertStmt->errno . ' stmt_error=' . $insertStmt->error . ' db_errno=' . $db->errno . ' db_error=' . $db->error;
        $insertStmt->close();
        respond(['success' => false, 'message' => $message, 'db' => $activeDb]);
    }

    $insertStmt->close();
    $newId = $db->insert_id;

    // Fetch human-readable issue name
    $issueName = '';
    $issueStmt = $db->prepare('SELECT issue_name FROM issue_table WHERE i_id = ?');
    if ($issueStmt) {
        $issueStmt->bind_param('i', $issue_id);
        $issueStmt->execute();
        $issueRes = $issueStmt->get_result();
        if ($issueRow = $issueRes->fetch_assoc()) {
            $issueName = $issueRow['issue_name'];
        }
        $issueStmt->close();
    }

    $record = [
        's_id' => $newId,
        'sreg_no' => $sreg_no,
        's_name' => $sname,
        'batch' => $effectiveBatch,
        'dept' => $dept,
        'entry_date' => date('d/m/Y', strtotime($entry_date)),
        'entry_time' => $entry_time,
        'issue_name' => $issueName ?: $issue_id,
        't_id' => $issue_time,
        'remarks' => $remarks,
        'occurrence' => $nextOccurrence,
        'action_taken' => '',
        'mentor' => $mentor,
        'status' => 'Pending',
        'entered_by' => $entered_by,
        'year' => $year_label_val,
        'academic_year' => $academic_year_val,
        'semester' => $semester_val
    ];

    respond(['success' => true, 'message' => 'Record inserted successfully!', 'record' => $record, 'db' => $activeDb]);
}

function mentorRemark(mysqli $db): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['success' => false, 'message' => 'Invalid request method']);
    }

    $recordId = isset($_POST['record_id']) ? (int) $_POST['record_id'] : 0;
    $actionTaken = trim($_POST['action_taken'] ?? '');

    if ($recordId <= 0 || $actionTaken === '') {
        respond(['success' => false, 'message' => 'Invalid request. Missing required fields.']);
    }

    // Stamp remark time to start a 1-day close window immediately after mentor remarks.
    $remarkAt = date('Y-m-d H:i:s');

    $stmt = $db->prepare("UPDATE regular_discipline SET action_taken = ?, status = 'Pending', close_date = ? WHERE s_id = ?");
    if (!$stmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $stmt->bind_param('ssi', $actionTaken, $remarkAt, $recordId);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        respond(['success' => true, 'message' => 'Action saved. Department must close the issue within 2 days.']);
    }

    respond(['success' => false, 'message' => 'Error saving action']);
}

/**
 * Check if remark button should be disabled due to weekly deadline (upcoming Saturday).
 */
function checkRemarkTimeout(mysqli $db): void
{
    $recordId = isset($_POST['record_id']) ? (int) $_POST['record_id'] : 0;

    if ($recordId <= 0) {
        respond(['success' => false, 'message' => 'Invalid record ID']);
    }

    $stmt = $db->prepare("SELECT entry_date, entry_time, close_date, unlocked_at, action_taken FROM regular_discipline WHERE s_id = ?");
    if (!$stmt) {
        respond(['success' => false, 'message' => 'Prepare failed']);
    }
    $stmt->bind_param('i', $recordId);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    $stmt->close();

    if (!$record) {
        respond(['success' => false, 'message' => 'Record not found']);
    }

    $entryDate = $record['entry_date'] ?? '';
    $entryTime = $record['entry_time'] ?? '';
    $closeDate = $record['close_date'] ?? '';
    $actionTaken = $record['action_taken'] ?? '';
    $unlockedAt = $record['unlocked_at'] ?? '';

    $isTimeout = isRemarkTimedOut($entryDate, $entryTime, $closeDate, $actionTaken, $unlockedAt);

    $secondsPassed = 0;
    $baseDate = getTimeoutBaseDate($entryDate, $closeDate, $entryTime, $unlockedAt);
    if ($baseDate !== '') {
        $secondsPassed = time() - strtotime($baseDate);
    }

    respond([
        'success' => true,
        'is_timeout' => $isTimeout,
        'days_passed' => round($secondsPassed / (60 * 60 * 24), 2),
        'message' => $isTimeout ? 'Remark time limit exceeded. Discipline Coordinator approval needed.' : 'Remark button available'
    ]);
}

/**
 * Helper function to calculate the base timestamp for remark/close timeout.
 * Uses unlocked_at if set, otherwise uses close_date, otherwise entry_date.
 */
function getTimeoutBaseDate($entryDate, $closeDate, $entryTime = '', $unlockedAt = ''): string
{
    $baseDate = '';
    if (!empty($unlockedAt)) {
        $baseDate = trim((string) $unlockedAt);
    } elseif (!empty($closeDate)) {
        $baseDate = trim((string) $closeDate);
    } else {
        $baseDate = trim((string) $entryDate);
    }
    if ($baseDate === '') {
        return '';
    }

    // If the base already contains a time component, use it as-is
    if (strpos($baseDate, ' ') !== false || strpos($baseDate, 'T') !== false) {
        return str_replace('T', ' ', $baseDate);
    }

    $timePart = trim((string) $entryTime);
    if ($timePart === '') {
        $timePart = '00:00:00';
    }

    return $baseDate . ' ' . $timePart;
}

/**
 * Given a base datetime string, compute the deadline as the upcoming
 * Saturday of that week at 23:59:59 (server timezone).
 * Returns a UNIX timestamp or null on parse failure.
 */
function getWeeklyDeadlineTimestamp(string $baseDateTime): ?int
{
    $baseDateTime = trim($baseDateTime);
    if ($baseDateTime === '') {
        return null;
    }

    $ts = strtotime($baseDateTime);
    if ($ts === false) {
        return null;
    }

    // Work with date part only
    $dateOnly = date('Y-m-d', $ts);
    $dayTs = strtotime($dateOnly . ' 00:00:00');
    
    // PHP 'w' format: 0 (Sun) through 6 (Sat)
    $w = (int) date('w', $dayTs);

    if ($w === 6) {
        // Rule: If entered on Saturday, deadline is the following Thursday
        $daysToDeadline = 5; 
    } else {
        // Rule: If entered Mon-Fri (or Sun), deadline is the upcoming Saturday
        // If Sunday (0), it goes to Saturday (6 days away).
        // If Friday (5), it goes to Saturday (1 day away).
        $daysToDeadline = (6 - $w);
    }

    // Calculate the final date
    $deadlineDate = date('Y-m-d', strtotime("+{$daysToDeadline} day", $dayTs));
    
    // Set to the end of the day as per your original structure
    $deadlineTs = strtotime($deadlineDate . ' 23:59:59');

    return $deadlineTs === false ? null : $deadlineTs;
}

function isRemarkTimedOut($entryDate, $entryTime, $closeDate, $actionTaken, $unlockedAt = ''): bool
{
    // Once mentor has entered a remark, remark window should not be treated as timed out
    if (trim((string) $actionTaken) !== '') {
        return false;
    }

    $baseDateTime = getTimeoutBaseDate($entryDate, $closeDate, $entryTime, $unlockedAt);
    if ($baseDateTime === '') {
        return false;
    }

    // Remark window stays open until the upcoming Saturday 23:59:59
    $deadlineTs = getWeeklyDeadlineTimestamp($baseDateTime);
    if ($deadlineTs === null) {
        return false;
    }

    return time() > $deadlineTs;
}

/**
 * Check if department close window has timed out based on weekly (Saturday) deadline.
 *
 * Logic:
 *  - Close timeout only applies when status is Pending and a mentor remark exists.
 *  - Base datetime is taken from close_date (set when mentor remarks or when IQAC unlocks).
 *  - Compute upcoming Saturday 23:59:59 from that base.
 *  - If current time is past that Saturday, close window is locked => true.
 */
function isCloseTimedOut($closeDate, $status, $actionTaken, $unlockedAt = ''): bool
{
    $statusLower = strtolower(trim((string) $status));

    // Only pending records with a mentor remark can time out for close
    if ($statusLower !== 'pending') {
        return false;
    }
    if (trim((string) $actionTaken) === '') {
        return false;
    }

    $baseDateTime = getTimeoutBaseDate('', $closeDate, '', $unlockedAt);
    if ($baseDateTime === '') {
        return false;
    }

    $baseTs = strtotime($baseDateTime);
    if ($baseTs === false) {
        return false;
    }

    // Close window stays open for 2 days from base time (remark/unlock time)
    $deadlineTs = strtotime('+2 days', $baseTs);
    if ($deadlineTs === false) {
        return false;
    }

    return time() > $deadlineTs;
}

function request_unlock_mentor(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? 0);
    $scope = strtolower(trim($_POST['scope'] ?? 'remark'));
    if (!in_array($scope, ['remark', 'close'], true)) {
        $scope = 'remark';
    }
    $requestedBy = trim($_POST['requested_by'] ?? 'mentor');
    $reason = trim($_POST['reason'] ?? '');

    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $now = date('Y-m-d H:i:s');

    $dupStmt = $db->prepare("SELECT status, requested_at FROM regular_discipline WHERE s_id = ? LIMIT 1");
    if (!$dupStmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $dupStmt->bind_param('i', $sId);
    $dupStmt->execute();
    $dupRes = $dupStmt->get_result();
    $existing = $dupRes ? $dupRes->fetch_assoc() : null;
    $dupStmt->close();

    if (!$existing) {
        respond(['success' => false, 'message' => 'Record not found']);
    }

    $existingStatus = strtolower(trim((string) ($existing['status'] ?? '')));
    $existingRequestedAt = trim((string) ($existing['requested_at'] ?? ''));
    if ($existingStatus === 'locked' && $existingRequestedAt !== '') {
        respond(['success' => false, 'message' => 'An unlock request is already pending for this record.']);
    }

    $db->begin_transaction();
    try {
        $lockStmt = $db->prepare(
            "UPDATE regular_discipline
             SET previous_status = IF(LOWER(status) = 'locked', previous_status, status),
                 status = 'locked',
                 requested_at = ?,
                 unlocked_at = NULL,
                 feedback = CASE
                     WHEN feedback IS NULL OR feedback = '' THEN
                         CASE WHEN ? = '' THEN feedback ELSE ? END
                     ELSE feedback
                 END
             WHERE s_id = ?"
        );
        if (!$lockStmt) {
            throw new Exception('Prepare failed: ' . $db->error);
        }
        $lockStmt->bind_param('sssi', $now, $reason, $reason, $sId);
        $okLock = $lockStmt->execute();
        $lockStmt->close();

        if (!$okLock) {
            throw new Exception('Lock update failed: ' . $db->error);
        }

        $db->commit();
    } catch (Exception $e) {
        $db->rollback();
        respond(['success' => false, 'message' => $e->getMessage()]);
    }

    $_POST['requested_by'] = $requestedBy;
    respond(['success' => true, 'message' => 'Unlock request submitted']);
}

function request_unlock_hod(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? 0);
    $scope = strtolower(trim($_POST['scope'] ?? 'remark'));
    if (!in_array($scope, ['remark', 'close'], true)) {
        $scope = 'remark';
    }
    $requestedBy = trim($_POST['requested_by'] ?? 'hod');
    $reason = trim($_POST['reason'] ?? '');

    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $now = date('Y-m-d H:i:s');

    $dupStmt = $db->prepare("SELECT status, requested_at FROM regular_discipline WHERE s_id = ? LIMIT 1");
    if (!$dupStmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $dupStmt->bind_param('i', $sId);
    $dupStmt->execute();
    $dupRes = $dupStmt->get_result();
    $existing = $dupRes ? $dupRes->fetch_assoc() : null;
    $dupStmt->close();

    if (!$existing) {
        respond(['success' => false, 'message' => 'Record not found']);
    }

    $existingStatus = strtolower(trim((string) ($existing['status'] ?? '')));
    $existingRequestedAt = trim((string) ($existing['requested_at'] ?? ''));
    if ($existingStatus === 'locked' && $existingRequestedAt !== '') {
        respond(['success' => false, 'message' => 'An unlock request is already pending for this record.']);
    }

    $db->begin_transaction();
    try {
        $lockStmt = $db->prepare(
            "UPDATE regular_discipline
             SET previous_status = IF(LOWER(status) = 'locked', previous_status, status),
                 status = 'locked',
                 requested_at = ?,
                 unlocked_at = NULL,
                 feedback = CASE
                     WHEN feedback IS NULL OR feedback = '' THEN
                         CASE WHEN ? = '' THEN feedback ELSE ? END
                     ELSE feedback
                 END
             WHERE s_id = ?"
        );
        if (!$lockStmt) {
            throw new Exception('Prepare failed: ' . $db->error);
        }
        $lockStmt->bind_param('sssi', $now, $reason, $reason, $sId);
        $okLock = $lockStmt->execute();
        $lockStmt->close();

        if (!$okLock) {
            throw new Exception('Lock update failed: ' . $db->error);
        }

        $db->commit();
    } catch (Exception $e) {
        $db->rollback();
        respond(['success' => false, 'message' => $e->getMessage()]);
    }

    $_POST['requested_by'] = $requestedBy;
    respond(['success' => true, 'message' => 'Unlock request submitted']);
}

function request_unlock_dept(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? 0);
    $scope = strtolower(trim($_POST['scope'] ?? 'remark'));
    if (!in_array($scope, ['remark', 'close'], true)) {
        $scope = 'remark';
    }
    $requestedBy = trim($_POST['requested_by'] ?? 'department');
    $reason = trim($_POST['reason'] ?? '');

    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $now = date('Y-m-d H:i:s');

    $dupStmt = $db->prepare("SELECT status, requested_at FROM regular_discipline WHERE s_id = ? LIMIT 1");
    if (!$dupStmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $dupStmt->bind_param('i', $sId);
    $dupStmt->execute();
    $dupRes = $dupStmt->get_result();
    $existing = $dupRes ? $dupRes->fetch_assoc() : null;
    $dupStmt->close();

    if (!$existing) {
        respond(['success' => false, 'message' => 'Record not found']);
    }

    $existingStatus = strtolower(trim((string) ($existing['status'] ?? '')));
    $existingRequestedAt = trim((string) ($existing['requested_at'] ?? ''));
    if ($existingStatus === 'locked' && $existingRequestedAt !== '') {
        respond(['success' => false, 'message' => 'An unlock request is already pending for this record.']);
    }

    $db->begin_transaction();
    try {
        $lockStmt = $db->prepare(
            "UPDATE regular_discipline
             SET previous_status = IF(LOWER(status) = 'locked', previous_status, status),
                 status = 'locked',
                 requested_at = ?,
                 unlocked_at = NULL,
                 feedback = CASE
                     WHEN feedback IS NULL OR feedback = '' THEN
                         CASE WHEN ? = '' THEN feedback ELSE ? END
                     ELSE feedback
                 END
             WHERE s_id = ?"
        );
        if (!$lockStmt) {
            throw new Exception('Prepare failed: ' . $db->error);
        }
        $lockStmt->bind_param('sssi', $now, $reason, $reason, $sId);
        $okLock = $lockStmt->execute();
        $lockStmt->close();

        if (!$okLock) {
            throw new Exception('Lock update failed: ' . $db->error);
        }

        $db->commit();
    } catch (Exception $e) {
        $db->rollback();
        respond(['success' => false, 'message' => $e->getMessage()]);
    }

    $_POST['requested_by'] = $requestedBy;
    respond(['success' => true, 'message' => 'Unlock request submitted']);
}

/**
 * Mentor-specific remark unlock request.
 * Locks the record and records a mentor remark unlock request.
 */
function remark_request_by_mentor(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? 0);
    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $reason = trim($_POST['reason'] ?? '');
    $now = date('Y-m-d H:i:s');

    // Ensure there's no existing pending request
    $dupStmt = $db->prepare("SELECT status, requested_at FROM regular_discipline WHERE s_id = ? LIMIT 1");
    if (!$dupStmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $dupStmt->bind_param('i', $sId);
    $dupStmt->execute();
    $dupRes = $dupStmt->get_result();
    $existing = $dupRes ? $dupRes->fetch_assoc() : null;
    $dupStmt->close();

    if (!$existing) {
        respond(['success' => false, 'message' => 'Record not found']);
    }

    $existingStatus = strtolower(trim((string) ($existing['status'] ?? '')));
    $existingRequestedAt = trim((string) ($existing['requested_at'] ?? ''));
    if ($existingStatus === 'locked' && $existingRequestedAt !== '') {
        respond(['success' => false, 'message' => 'An unlock request is already pending for this record.']);
    }

    $db->begin_transaction();
    try {
        $lockStmt = $db->prepare(
            "UPDATE regular_discipline
             SET previous_status = IF(LOWER(status) = 'locked', previous_status, status),
                 status = 'locked',
                 requested_at = ?,
                 unlocked_at = NULL,
                 feedback = CASE
                     WHEN feedback IS NULL OR feedback = '' THEN
                         CASE WHEN ? = '' THEN feedback ELSE ? END
                     ELSE feedback
                 END
             WHERE s_id = ?"
        );
        if (!$lockStmt) {
            throw new Exception('Prepare failed: ' . $db->error);
        }
        $lockStmt->bind_param('sssi', $now, $reason, $reason, $sId);
        $okLock = $lockStmt->execute();
        $lockStmt->close();

        if (!$okLock) {
            throw new Exception('Lock update failed: ' . $db->error);
        }

        $db->commit();
    } catch (Exception $e) {
        $db->rollback();
        respond(['success' => false, 'message' => $e->getMessage()]);
    }

    $_POST['requested_by'] = 'mentor';
    respond(['success' => true, 'message' => 'Mentor remark unlock request submitted']);
}

/**
 * Mentor-specific approval for remark unlock requests.
 * Approves and unlocks the record, restoring previous status and stamping unlock time.
 */
function remark_approve_for_mentor(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? $_POST['record_id'] ?? 0);
    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $feedback = trim($_POST['feedback'] ?? '');
    $feedbackValue = ($feedback !== '') ? $feedback : null;
    $now = date('Y-m-d H:i:s');

    $up = $db->prepare(
        "UPDATE regular_discipline
         SET status = COALESCE(NULLIF(previous_status, ''), 'Pending'),
             previous_status = 'Locked',
             unlocked_at = ?,
             feedback = CASE WHEN ? IS NULL OR ? = '' THEN feedback ELSE ? END
         WHERE s_id = ?"
    );
    if (!$up) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $up->bind_param('ssssi', $now, $feedbackValue, $feedbackValue, $feedbackValue, $sId);
    $ok = $up->execute();
    $up->close();
    if (!$ok) {
        respond(['success' => false, 'message' => 'Unlock failed: ' . $db->error]);
    }

    respond(['success' => true, 'message' => 'Mentor remark window unlocked successfully']);
}

function list_unlock_requests(mysqli $db): void
{
    $sql = "SELECT s_id, sreg_no, s_name, dept, section, status AS lock_status, requested_at
            FROM regular_discipline
            WHERE LOWER(status) = 'locked' 
            AND requested_at IS NOT NULL
            AND feedback IS NOT NULL 
            AND feedback != ''
            ORDER BY requested_at DESC";

    $res = $db->query($sql);
    if (!$res || !is_object($res)) {
        respond(['success' => false, 'message' => 'Fetch failed: ' . $db->error]);
    }

    $rows = [];
    if ($res instanceof mysqli_result) {
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
        }
    }

    respond(['success' => true, 'data' => $rows]);
}

function check_unlock_status(mysqli $db): void
{
    $sId = (int) ($_POST['s_id'] ?? $_GET['s_id'] ?? 0);
    $scope = strtolower(trim($_POST['scope'] ?? $_GET['scope'] ?? ''));
    if ($sId <= 0) {
        respond(['success' => false, 'message' => 'Missing record id']);
    }

    $sql = "SELECT status, requested_at FROM regular_discipline WHERE s_id = ? LIMIT 1";
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $stmt->bind_param('i', $sId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    $statusLower = strtolower(trim((string) ($row['status'] ?? '')));
    $requestedAt = trim((string) ($row['requested_at'] ?? ''));
    $pending = ($statusLower === 'locked' && $requestedAt !== '');

    respond([
        'success' => true,
        'pending' => $pending,
        'data' => $row ? [$row] : []
    ]);
}

// function approve_unlock_request(mysqli $db): void
// {
//     $uId = (int) ($_POST['u_id'] ?? 0);
//     $sId = (int) ($_POST['s_id'] ?? $_POST['record_id'] ?? 0);
//     $now = date('Y-m-d H:i:s');

//     if ($sId <= 0 && $uId <= 0) {
//         respond(['success' => false, 'message' => 'Missing record id']);
//     }

//     if ($sId <= 0) {
//         respond(['success' => false, 'message' => 'Missing record id']);
//     }

//     $feedback = trim($_POST['feedback'] ?? '');
//     $feedbackValue = ($feedback !== '') ? $feedback : null;

//     // Unlock: stamp unlock time and restore previous status (default Pending)
//     // Set previous_status to 'Locked' to preserve the locked state
//     $up = $db->prepare(
//         "UPDATE regular_discipline
//          SET status = COALESCE(NULLIF(previous_status, ''), 'Pending'),
//              previous_status = 'Locked',
//              unlocked_at = ?,
//              feedback = CASE WHEN ? IS NULL OR ? = '' THEN feedback ELSE ? END
//          WHERE s_id = ?"
//     );
//     if (!$up) {
//         respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
//     }
//     $up->bind_param('ssssi', $now, $feedbackValue, $feedbackValue, $feedbackValue, $sId);
//     $ok = $up->execute();
//     $up->close();
//     if (!$ok) {
//         respond(['success' => false, 'message' => 'Unlock failed: ' . $db->error]);
//     }

//     $msg = 'Window unlocked successfully';
//     respond(['success' => true, 'message' => $msg]);
// }



function reject_unlock_request($db){

$record_id = $_POST['record_id'] ?? null;
    $feedback  = $_POST['feedback'] ?? null;

    // Basic validation
    if (empty($record_id) || empty($feedback)) {
        echo json_encode([
            'success' => false,
            'message' => 'Record ID and feedback are required.'
        ]);
        return;
    }

    // Prepare update query
    $sql = "UPDATE regular_discipline
            SET rejection_feedback = ? , status = 'rejected'
            WHERE s_id = ?";

    if ($stmt = $db->prepare($sql)) {

        // Bind parameters
        // s = string (feedback)
        // i = integer (record_id)
        $stmt->bind_param("si", $feedback, $record_id);

        if ($stmt->execute()) {

            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Unlock request rejected successfully.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No record found or already updated.'
                ]);
            }

        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Execution failed.'
            ]);
        }

        $stmt->close();

    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Statement preparation failed.'
        ]);
    }
}

function fetch_unlock_data($db){

    $disciplineData = [];
    $yearCounts = [];
    $reasonCounts = [];

    $sql = "
          SELECT sd.*, COALESCE(sd.occurrence, 0) AS occurrence, i.issue_name,
                            IFNULL(tt.timing_name, '') AS timing_name,
                            sd.feedback AS remark_unlock_reason,
                            sd.feedback AS close_unlock_reason
            FROM regular_discipline sd
            LEFT JOIN issue_table i ON sd.issue_id = i.i_id
            LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
            WHERE sd.high_alert = 0 AND sd.sem_status=0 AND status != 'rejected'
            ORDER BY 
                CASE LOWER(sd.status) WHEN 'pending' THEN 0 WHEN 'locked' THEN 1 WHEN 'closed' THEN 2 ELSE 3 END ASC,
                sd.occurrence DESC";
    $res = $db->query($sql);

    while ($row = $res->fetch_assoc()) {
        // Compute timeout flags before formatting dates/status so IQAC can show locked windows
        $isRemarkTimeout = isRemarkTimedOut(
            $row['entry_date'] ?? '',
            $row['entry_time'] ?? '',
            $row['close_date'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );
        $isCloseTimeout = isCloseTimedOut(
            $row['close_date'] ?? '',
            $row['status'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );

        $statusLower = strtolower(trim((string) $row['status']));
        if ($statusLower === 'closed') {
            $row['status'] = 'Closed';
        } elseif ($statusLower === 'locked') {
            $row['status'] = 'Locked';
        } else {
            $row['status'] = 'Pending';
        }
        $row['entry_date'] = !empty($row['entry_date']) ? date('Y-m-d', strtotime($row['entry_date'])) : '';
        $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '';
        $row = highauth_lock_unlock($row);
        $disciplineData[] = $row;
    }

    $rY = $db->query("SELECT year, COUNT(*) cnt FROM regular_discipline  WHERE high_alert = 0 GROUP BY year");
    while ($row = $rY->fetch_assoc()) {
        if ($row['year'] !== null && $row['year'] !== '') {
            $yearCounts[$row['year']] = (int) $row['cnt'];
        }
    }

    $rR = $db->query("
        SELECT i.issue_name reason, COUNT(*) cnt
        FROM regular_discipline  sd
        LEFT JOIN issue_table i ON sd.issue_id=i.i_id
        WHERE sd.high_alert = 0 and sd.sem_status=0
        GROUP BY i.issue_name
    ");
    while ($row = $rR->fetch_assoc()) {
        $reasonCounts[$row['reason'] ?? 'Unknown'] = (int) $row['cnt'];
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'yearCounts' => $yearCounts,
            'reasonCounts' => $reasonCounts,
            'disciplineData' => $disciplineData
        ]
    ]);
    exit;

}
/**
 * IQAC/HOD unlock timeout - resets the weekly timer (remark or close window)
 * by updating unlocked_at with the provided unlock timestamp.
 * entry_date and remarks remain unchanged. unlocked_at tracks the unlock/start
 * time for timeout calculation used by the weekly Saturday deadline.
 */
function hodUnlockTimeout(mysqli $db): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['success' => false, 'message' => 'Invalid request method']);
        exit;
    }

    $recordId = isset($_POST['record_id']) ? (int) $_POST['record_id'] : 0;
    $scope = strtolower(trim($_POST['scope'] ?? 'remark'));
    if (!in_array($scope, ['remark', 'close'], true)) {
        $scope = 'remark';
    }

    $unlockDate = trim($_POST['unlock_date'] ?? '');
    if ($unlockDate !== '') {
        $unlockDate = str_replace('T', ' ', $unlockDate);
        // Append seconds if missing (from datetime-local input)
        if (strlen($unlockDate) === 16) {
            $unlockDate .= ':00';
        }
    } else {
        $unlockDate = date('Y-m-d H:i:s');
    }
    if (strtotime($unlockDate) === false) {
        respond(['success' => false, 'message' => 'Invalid unlock date/time']);
        exit;
    }

    if ($recordId <= 0) {
        respond(['success' => false, 'message' => 'Invalid record ID']);
        exit;
    }

    // Get staff details before unlock for email notification
    $staffStmt = $db->prepare("SELECT sreg_no, s_name, dept, year, batch, mentor FROM regular_discipline WHERE s_id = ? LIMIT 1");
    $staffData = null;
    if ($staffStmt) {
        $staffStmt->bind_param('i', $recordId);
        $staffStmt->execute();
        $staffRes = $staffStmt->get_result();
        $staffData = $staffRes->fetch_assoc();
        $staffStmt->close();
    }

    // Only update close_date for timeout calculation, do NOT change status or action_taken
    // Only update unlocked_at for timeout calculation, do NOT change status or action_taken
    $feedback = trim($_POST['feedback'] ?? '');
    $feedbackValue = ($feedback !== '') ? $feedback : null;

    $stmt = $db->prepare(
        "UPDATE regular_discipline
         SET status = COALESCE(NULLIF(previous_status, ''), 'Pending'),
             previous_status = 'Locked',
             unlocked_at = ?,
             feedback = CASE WHEN ? IS NULL OR ? = '' THEN feedback ELSE ? END
         WHERE s_id = ? AND LOWER(status) = 'locked'"
    );
    if (!$stmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
        exit;
    }
    $stmt->bind_param('ssssi', $unlockDate, $feedbackValue, $feedbackValue, $feedbackValue, $recordId);
    $ok = $stmt->execute();
    $stmt->close();

    if ($ok) {
        // Determine recipient email and name based on unlock scope
        $recipientEmail = '927623bit120@mkce.ac.in'; // Default/Department email
        $recipientName = null;
        $mentorDetails = null;

        // For remark unlock, fetch mentor name from staff table for email greeting
        if ($scope === 'remark' && $staffData && !empty($staffData['mentor'])) {
            $mentorId = trim($staffData['mentor']); // This contains fac_id like "CSE002"

            // Fetch mentor name from staff table using fac_id
            // Email will still go to default address, but greeting will use actual name
            $mentorStaffStmt = $db->prepare("SELECT fac_name FROM staff WHERE fac_id = ? LIMIT 1");
            if ($mentorStaffStmt) {
                $mentorStaffStmt->bind_param('s', $mentorId);
                $mentorStaffStmt->execute();
                $mentorStaffRes = $mentorStaffStmt->get_result();
                if ($mentorStaffRow = $mentorStaffRes->fetch_assoc()) {
                    $recipientName = $mentorStaffRow['fac_name'];
                    error_log("[hodUnlockTimeout] Found mentor name: {$recipientName} (ID: {$mentorId})");

                    $mentorDetails = [
                        'name' => $recipientName,
                        'email' => $recipientEmail // Using default email
                    ];
                } else {
                    error_log("[hodUnlockTimeout] Mentor not found in staff table: {$mentorId}, using default");
                }
                $mentorStaffStmt->close();
            }
        }

        error_log("[hodUnlockTimeout] Scope: {$scope}, Recipient: {$recipientName}, Email: {$recipientEmail}");

        // Send email notification (wrapped in try-catch to prevent blocking unlock)
        $emailSent = false;

        try {
            if ($staffData && !empty($staffData['sreg_no'])) {
                $emailSent = @sendUnlockNotificationEmail($db, $staffData, $feedbackValue, $scope, $recipientEmail, $mentorDetails);
            }
        } catch (Throwable $e) {
            error_log("Email notification error in unlock: " . $e->getMessage());
            $emailSent = false;
        }

        $msg = ($scope === 'close')
            ? 'Close window unlocked by Discipline Coordinator. Department can act for 2 days from unlock time.'
            : 'Remark window unlocked by Discipline Coordinator. Mentor can act for 2 days from unlock time.';

        if ($emailSent && $staffData) {
            $msg .= ' Email notification sent successfully.';
        }

        respond([
            'success' => true,
            'message' => $msg,
            'emailSent' => $emailSent,
            'emailAddress' => $emailSent ? $recipientEmail : null
        ]);
        exit;
    }

    respond(['success' => false, 'message' => 'Error resetting timer']);
    exit;
}


function listIssues(mysqli $db): void
{
    $rows = [];
    $sql = "SELECT i_id, issue_name FROM issue_table WHERE i_status = 1 ORDER BY issue_name ASC";
    $hasOthers = false;
    $res = $db->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            if (strcasecmp($r['issue_name'] ?? '', 'Unauthorized roaming') === 0) {
                $hasOthers = true;
            }
            $rows[] = [
                'i_id' => $r['i_id'],
                'issue_name' => $r['issue_name'],
            ];
        }
    }

    if (!$hasOthers) {
        $label = 'Unauthorized roaming';
        $stmt = $db->prepare('INSERT INTO issue_table (issue_name, i_status) VALUES (?, 1)');
        if ($stmt) {
            if ($stmt->bind_param('s', $label)) {
                $stmt->execute(); // ignore duplicate errors; re-fetch below
            }
            $stmt->close();
        }

        $rows = [];
        $res = $db->query($sql);
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                if (strcasecmp($r['issue_name'] ?? '', 'Unauthorized roaming') === 0) {
                    $hasOthers = true;
                }
                $rows[] = [
                    'i_id' => $r['i_id'],
                    'issue_name' => $r['issue_name'],
                ];
            }
        }
    }

    respond(['success' => true, 'data' => $rows]);
}



function fetchPending(mysqli $db): void
{
    $query = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.entry_date, sd.entry_time, sd.close_date, sd.unlocked_at, sd.issue_id, IFNULL(it.issue_name, '') AS issue_name, sd.occurrence, sd.action_taken, sd.file_upload, sd.mentor, sd.status, sd.t_id, IFNULL(tt.timing_name, '') AS timing_name, sd.remarks
        FROM regular_discipline sd
        LEFT JOIN issue_table it ON sd.issue_id = it.i_id
        LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
        WHERE LOWER(sd.status) != 'closed' and high_alert = 0 and sd.dept='CSE' and sd.sem_status=0
        ORDER BY occurrence DESC";

    $data = [];
    $res = $db->query($query);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $row['is_close_timeout'] = isCloseTimedOut(
                $row['close_date'] ?? '',
                $row['status'] ?? '',
                $row['action_taken'] ?? '',
                $row['unlocked_at'] ?? ''
            );

            // format dates as d/m/Y for consistent client display
            $row['entry_date'] = !empty($row['entry_date']) ? date('d/m/Y', strtotime($row['entry_date'])) : '----';
            if (isset($row['entry_time'])) {
                $t = trim((string) $row['entry_time']);
                $row['entry_time'] = ($t === '') ? '----' : (strlen($t) >= 5 ? substr($t, 0, 5) : $t);
            }
            $data[] = $row;
        }
    }
    respond(['success' => true, 'data' => $data]);
}

function fetchClosed(mysqli $db): void
{
    $query = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.entry_date, sd.entry_time, sd.close_date, IFNULL(it.issue_name, '') AS issue_name, sd.occurrence, sd.action_taken, sd.file_upload, sd.mentor, sd.status, sd.t_id, IFNULL(tt.timing_name, '') AS timing_name, sd.remarks
        FROM regular_discipline sd
        LEFT JOIN issue_table it ON sd.issue_id = it.i_id
        LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
        WHERE LOWER(sd.status) = 'closed' and sd.dept='CSE' and sd.sem_status=0 and sd.high_alert = 0
        ORDER BY sd.close_date DESC";

    $data = [];
    $res = $db->query($query);
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $row['entry_date'] = !empty($row['entry_date']) ? date('d/m/Y', strtotime($row['entry_date'])) : '----';
            if (isset($row['entry_time'])) {
                $t = trim((string) $row['entry_time']);
                $row['entry_time'] = ($t === '') ? '----' : (strlen($t) >= 5 ? substr($t, 0, 5) : $t);
            }
            $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '----';
            $data[] = $row;
        }
    }
    respond(['success' => true, 'data' => $data]);
}

function closeDiscipline(mysqli $db): void
{
    $sId = isset($_POST['s_id']) ? (int) $_POST['s_id'] : 0;
    $closeDate = $_POST['close_date'] ?? '';

    if ($closeDate !== '') {
        $closeDate = str_replace('T', ' ', trim((string) $closeDate));
        // If only date provided, append current time for accurate timeout tracking
        if (strlen($closeDate) === 10) {
            $closeDate .= ' ' . date('H:i:s');
        }
    }

    if ($sId <= 0 || $closeDate === '') {
        respond(['status' => 'error', 'message' => 'Invalid request']);
    }

    // Guard: if close window expired, block until IQAC unlocks
    $guardStmt = $db->prepare("SELECT action_taken, status, close_date, unlocked_at FROM regular_discipline WHERE s_id = ?");
    if ($guardStmt) {
        $guardStmt->bind_param('i', $sId);
        $guardStmt->execute();
        $guardRes = $guardStmt->get_result();
        $guardRow = $guardRes ? $guardRes->fetch_assoc() : null;
        $guardStmt->close();

        if ($guardRow && isCloseTimedOut($guardRow['close_date'] ?? '', $guardRow['status'] ?? '', $guardRow['action_taken'] ?? '', $guardRow['unlocked_at'] ?? '')) {
            respond(['status' => 'error', 'message' => 'Close window expired. Please request IQAC to unlock.']);
        }
    }

    $relativePath = '';
    if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] === UPLOAD_ERR_OK) {

        // Updated upload directory
        $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'discipline' . DIRECTORY_SEPARATOR . 'normal_records' . DIRECTORY_SEPARATOR;

        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
                respond(['status' => 'error', 'message' => 'Unable to create upload directory']);
            }
        }

        $fileName = basename($_FILES['file_upload']['name']);
        $safeName = preg_replace('/[^a-zA-Z0-9.-]/', '', $fileName);

        // Updated relative path
        $relativePath = 'discipline/normal_records/' . time() . '_' . $safeName;

        $fullPath = __DIR__ . DIRECTORY_SEPARATOR . $relativePath;

        if (!move_uploaded_file($_FILES['file_upload']['tmp_name'], $fullPath)) {
            respond(['status' => 'error', 'message' => 'File upload failed']);
        }
    }

    $updateSql = "UPDATE regular_discipline 
                  SET status = 'Closed', close_date = ?, file_upload = ? 
                  WHERE s_id = ? AND LOWER(status) = 'pending' 
                  LIMIT 1";

    $stmt = $db->prepare($updateSql);
    if (!$stmt) {
        respond(['status' => 'error', 'message' => 'Prepare failed: ' . $db->error]);
    }

    $stmt->bind_param('ssi', $closeDate, $relativePath, $sId);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected > 0) {
        respond([
            'status' => 'success',
            'message' => 'Record closed successfully',
            'file' => $relativePath
        ]);
    }

    respond(['status' => 'error', 'message' => 'No matching pending record found for this ID']);
}

function mentorList(mysqli $db): void
{
    $draw = isset($_POST['draw']) ? (int) $_POST['draw'] : 0;
    $start = isset($_POST['start']) ? max(0, (int) $_POST['start']) : 0;
    $length = isset($_POST['length']) ? (int) $_POST['length'] : 10;
    if ($length < 0) {
        $length = 1000; // reasonable upper bound when "All" is requested
    }

    $searchValue = trim($_POST['search']['value'] ?? '');

    $columnsMap = [
        1 => 'sd.sreg_no',
        2 => 'sd.s_name',
        3 => 'sd.year',
        4 => 'sd.occurrence',
        5 => 'it.issue_name',
        6 => 'sd.action_taken',
        7 => 'sd.file_upload',
        8 => 'sd.entry_date',
        9 => 'sd.entry_time',
        10 => 'sd.status'
    ];

    $searchTypes = '';
    $searchParams = [];

    // ✅ Always show only non-high-alert records dept-CSE
    $whereClause = 'WHERE sd.high_alert = 0 and sd.dept="CSE" and sd.sem_status=0';
    if ($searchValue !== '') {
        $like = '%' . $searchValue . '%';
        $searchTypes = str_repeat('s', 8);
        $searchParams = [$like, $like, $like, $like, $like, $like, $like, $like];
        $whereClause .= ' AND (
            sd.sreg_no LIKE ?
            OR sd.s_name LIKE ?
            OR sd.year LIKE ?
            OR sd.dept LIKE ?
            OR sd.status LIKE ?
            OR sd.mentor LIKE ?
            OR it.issue_name LIKE ?
            OR sd.action_taken LIKE ?
        )';
    }

    // ✅ Count total non-high-alert records dept-CSE
    $totalSql = 'SELECT COUNT(*) AS total FROM regular_discipline WHERE high_alert = 0 and dept="CSE" and sem_status=0';
    $totalRes = $db->query($totalSql);
    $totalRow = $totalRes ? $totalRes->fetch_assoc() : ['total' => 0];
    $totalRecords = (int) ($totalRow['total'] ?? 0);

    $filteredRecords = $totalRecords;

    // ✅ Count filtered non-high-alert records
    $countSql = 'SELECT COUNT(*) AS total FROM regular_discipline sd 
                 LEFT JOIN issue_table it ON sd.issue_id = it.i_id ' . $whereClause;

    if ($searchValue !== '') {
        $countStmt = $db->prepare($countSql);
        if (!$countStmt) {
            respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
        }
        $countStmt->bind_param($searchTypes, ...$searchParams);
        $countStmt->execute();
        $countRes = $countStmt->get_result();
        $countRow = $countRes->fetch_assoc();
        $countStmt->close();
        $filteredRecords = (int) ($countRow['total'] ?? 0);
    }

    $orderSql = '';
    if (isset($_POST['order'][0]['column'])) {
        $orderColumnIdx = (int) $_POST['order'][0]['column'];
        $orderDir = strtolower($_POST['order'][0]['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
        if (isset($columnsMap[$orderColumnIdx])) {
            $orderSql = 'ORDER BY ' . $columnsMap[$orderColumnIdx] . ' ' . $orderDir . ', sd.s_id DESC';
        }
    }

    if ($orderSql === '') {
        $orderSql = "ORDER BY 
            CASE 
                WHEN sd.occurrence > 6 AND LOWER(sd.status) = 'pending' THEN 1
                WHEN (sd.action_taken IS NULL OR sd.action_taken = '') AND LOWER(sd.status) = 'pending' THEN 2
                WHEN sd.action_taken IS NOT NULL AND sd.action_taken != '' AND LOWER(sd.status) = 'pending' THEN 3
                WHEN LOWER(sd.status) = 'locked' THEN 4
                WHEN LOWER(sd.status) = 'closed' THEN 5
                ELSE 6
            END,
            sd.entry_date DESC,
            sd.s_id DESC";
    }

    // Final SELECT query with high_alert=0 condition enforced
    $selectSql = "
        SELECT 
            sd.s_id,
            sd.sreg_no,
            sd.s_name,
            sd.year,
            sd.dept,
            sd.batch,
            sd.entry_date,
            sd.entry_time,
            sd.close_date,
            sd.unlocked_at,
            sd.occurrence,
            sd.action_taken,
            sd.file_upload,
            sd.mentor,
            sd.status,
            sd.rejection_feedback,
            IFNULL(it.issue_name, '') AS issue_name,
            sd.t_id,
            IFNULL(tt.timing_name, '') AS timing_name,
            sd.remarks
        FROM regular_discipline sd
        LEFT JOIN issue_table it ON sd.issue_id = it.i_id
        LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
        {$whereClause}
        {$orderSql}
        LIMIT ?, ?";

    $dataStmt = $db->prepare($selectSql);
    if (!$dataStmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }

    if ($searchValue !== '') {
        $bindTypes = $searchTypes . 'ii';
        $params = array_merge($searchParams, [$start, $length]);
        $dataStmt->bind_param($bindTypes, ...$params);
    } else {
        $dataStmt->bind_param('ii', $start, $length);
    }

    $dataStmt->execute();
    $res = $dataStmt->get_result();
    $rows = [];

    while ($row = $res->fetch_assoc()) {
        $occurrence = (int) ($row['occurrence'] ?? 0);
        $statusRaw = (string) ($row['status'] ?? '');
        $statusLower = strtolower($statusRaw);

        $rowClass = '';
        //if ($occurrence > 3 && $occurrence <= 6) {
        //    $rowClass = 'table-warning';
        //}else
        if ($occurrence > 6) {
            $rowClass = 'table-danger';
        }

        // Check timeout for remarks (uses close_date if unlocked, otherwise entry_date + entry_time)
        $isRemarkTimeout = isRemarkTimedOut(
            $row['entry_date'] ?? '',
            $row['entry_time'] ?? '',
            $row['close_date'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );
        $isCloseTimeout = isCloseTimedOut(
            $row['close_date'] ?? '',
            $row['status'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );

        $entryDate = $row['entry_date'] ? date('d/m/Y', strtotime($row['entry_date'])) : '----';
        $entryTime = '';
        if (isset($row['entry_time'])) {
            $t = trim((string) $row['entry_time']);
            $entryTime = ($t === '') ? '----' : (strlen($t) >= 5 ? substr($t, 0, 5) : $t);
        }
        $rows[] = [
            's_id' => (int) $row['s_id'],
            'sreg_no' => $row['sreg_no'] ?? '',
            's_name' => $row['s_name'] ?? '',
            'year' => $row['year'] ?? '',
            'dept' => $row['dept'] ?? '',
            'batch' => $row['batch'] ?? '',
            'entry_date' => $entryDate,
            'entry_date_raw' => $row['entry_date'] ?? '',
            'entry_time' => $entryTime,
            'entry_time_raw' => $row['entry_time'] ?? '',
            'close_date' => $row['close_date'] ?? '',
            'occurrence' => $occurrence,
            'action_taken' => $row['action_taken'] ?? '',
            'file_upload' => $row['file_upload'] ?? '',
            'file_url' => $row['file_upload'] ?? '',
            'mentor' => $row['mentor'] ?? '',
            'status' => $statusRaw,
            'status_lower' => $statusLower,
            'status_label' => ucfirst($statusLower),
            'issue_name' => $row['issue_name'] ?? '',
            'timing_name' => $row['timing_name'] ?? '',
            'remarks' => $row['remarks'] ?? '',
            'row_class' => $rowClass,
            'is_remark_timeout' => $isRemarkTimeout,
            'is_close_timeout' => $isCloseTimeout,
            'has_remark' => !empty($row['action_taken']),
            'show_meet_hod' => $occurrence > 6 && $statusLower === 'pending',
           'rejection_feedback' => $row['rejection_feedback'] ?? '',
        ];
    }
    $dataStmt->close();

    // Count pending records matching current filters (non-high-alert CSE)
    $pendingCount = 0;
    $pendingSql = "SELECT COUNT(*) AS total FROM regular_discipline sd
                   LEFT JOIN issue_table it ON sd.issue_id = it.i_id
                   {$whereClause}
                   AND LOWER(sd.status) = 'pending'";

    if ($searchValue !== '') {
        $pendingStmt = $db->prepare($pendingSql);
        if ($pendingStmt) {
            $pendingStmt->bind_param($searchTypes, ...$searchParams);
            $pendingStmt->execute();
            $pendingRes = $pendingStmt->get_result();
            $pendingRow = $pendingRes ? $pendingRes->fetch_assoc() : ['total' => 0];
            $pendingCount = (int) ($pendingRow['total'] ?? 0);
            $pendingStmt->close();
        } else {
            respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
        }
    } else {
        $pendingRes = $db->query($pendingSql);
        $pendingRow = $pendingRes ? $pendingRes->fetch_assoc() : ['total' => 0];
        $pendingCount = (int) ($pendingRow['total'] ?? 0);
    }

    respond([
        'success' => true,
        'draw' => $draw,
        'recordsTotal' => $totalRecords,
        'recordsFiltered' => $filteredRecords,
        'data' => $rows,
        'pendingCount' => $pendingCount,
    ]);
}

function fetchTimings(mysqli $db): void
{
    $sql = "SELECT t_id, timing_name FROM timing_table WHERE t_status = 1 ORDER BY t_id";
    $result = $db->query($sql);

    if ($result === false) {
        respond(['success' => false, 'message' => 'Database error: ' . $db->error]);
        return;
    }

    if ($result->num_rows > 0) {
        $timings = [];
        while ($row = $result->fetch_assoc()) {
            $timings[] = $row;
        }
        respond(['success' => true, 'data' => $timings]);
    } else {
        respond(['success' => false, 'message' => 'No timings found in database']);
    }
}



function respond(array $payload): void
{
    echo json_encode($payload);
    exit;
}

function mentorExport(mysqli $db): void
{
    // Expect from_date and to_date in YYYY-MM-DD
    $from = trim($_POST['from_date'] ?? $_GET['from_date'] ?? '');
    $to = trim($_POST['to_date'] ?? $_GET['to_date'] ?? '');

    if ($from === '' || $to === '') {
        respond(['success' => false, 'message' => 'Missing from_date or to_date']);
    }

    $fromDate = DateTime::createFromFormat('Y-m-d', $from);
    $toDate = DateTime::createFromFormat('Y-m-d', $to);
    if (!$fromDate || !$toDate) {
        respond(['success' => false, 'message' => 'Invalid date format. Use YYYY-MM-DD']);
    }

    // Ensure correct order
    if ($fromDate > $toDate) {
        // swap
        $tmp = $fromDate;
        $fromDate = $toDate;
        $toDate = $tmp;
    }

    $fromSql = $fromDate->format('Y-m-d');
    $toSql = $toDate->format('Y-m-d');

    // Export all records (pending and closed) within date range by entry_date
    $sql = "SELECT sd.s_id, sd.sreg_no, sd.s_name, sd.year, sd.dept, sd.batch, sd.entry_date, sd.entry_time, sd.close_date,
               sd.occurrence, sd.action_taken, sd.file_upload, sd.mentor, sd.status,
               IFNULL(it.issue_name, '') AS issue_name,
               sd.t_id,
               IFNULL(tt.timing_name, '') AS timing_name,
               sd.remarks
            FROM regular_discipline sd
            LEFT JOIN issue_table it ON sd.issue_id = it.i_id
            LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
            WHERE DATE(sd.entry_date) BETWEEN ? AND ?
            ORDER BY sd.entry_date ASC, sd.s_id ASC";

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        respond(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
    }
    $stmt->bind_param('ss', $fromSql, $toSql);
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($row = $res->fetch_assoc()) {
        $occurrence = (int) ($row['occurrence'] ?? 0);
        $statusRaw = (string) ($row['status'] ?? '');
        $statusLower = strtolower($statusRaw);
        $rowClass = '';
        if ($occurrence > 6) {
            $rowClass = 'table-danger';
        }

        $entryTime = '';
        if (isset($row['entry_time'])) {
            $t = trim((string) $row['entry_time']);
            $entryTime = ($t === '') ? '----' : (strlen($t) >= 5 ? substr($t, 0, 5) : $t);
        }

        $rows[] = [
            's_id' => (int) $row['s_id'],
            'sreg_no' => $row['sreg_no'] ?? '',
            's_name' => $row['s_name'] ?? '',
            'year' => $row['year'] ?? '',
            'dept' => $row['dept'] ?? '',
            'batch' => $row['batch'] ?? '',
            'entry_date' => !empty($row['entry_date']) ? date('d/m/Y', strtotime($row['entry_date'])) : '----',
            'entry_time' => $entryTime,
            'close_date' => !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '----',
            'occurrence' => $occurrence,
            'issue_name' => $row['issue_name'] ?? '',
            'timing_name' => $row['timing_name'] ?? '',
            'remarks' => $row['remarks'] ?? '',
            'action_taken' => $row['action_taken'] ?? '',
            'file_upload' => $row['file_upload'] ?? '',
            'file_url' => $row['file_upload'] ?? '',
            'mentor' => $row['mentor'] ?? '',
            'status' => $statusRaw,
            'status_lower' => $statusLower,
            'status_label' => ucfirst($statusLower),
            'row_class' => $rowClass,
        ];
    }
    $stmt->close();

    respond(['success' => true, 'data' => $rows, 'from' => $fromSql, 'to' => $toSql]);
}

// TEAM - 03 FUNCTIONS ()
function get_dashboard_stats($db)
{
    try {
        $today = date('Y-m-d');
        $role = $_GET['role'] ?? 'hod';
        $section = $_GET['section'] ?? '';

        $deptFilter = "dept='CSE'";
        $advisorFilter = "";

        if ($role === 'advisor' && !empty($section)) {
            $advisorFilter = " AND section = ?";
        }

        // TOTAL STRENGTH
        $totalQuery = "SELECT COUNT(*) AS totalStrength 
                       FROM student 
                       WHERE $deptFilter $advisorFilter AND status = 0";

        $totalStmt = $db->prepare($totalQuery);
        if (!$totalStmt)
            throw new Exception("Total strength query failed");

        if ($advisorFilter)
            $totalStmt->bind_param("s", $section);

        $totalStmt->execute();
        $totalRes = $totalStmt->get_result();
        $totalStrength = (int) ($totalRes->fetch_assoc()['totalStrength'] ?? 0);
        $totalStmt->close();


        // TODAY'S CASE COUNT
        $todayQuery = "SELECT COUNT(*) AS todayCount 
                       FROM regular_discipline 
                       WHERE DATE(entry_date)=? 
                       AND $deptFilter 
                       AND high_alert=0 
                       AND sem_status=0
                       $advisorFilter";

        $todayStmt = $db->prepare($todayQuery);
        if (!$todayStmt)
            throw new Exception("Today's count query failed");

        if ($advisorFilter)
            $todayStmt->bind_param("ss", $today, $section);
        else
            $todayStmt->bind_param("s", $today);

        $todayStmt->execute();
        $todayRes = $todayStmt->get_result();
        $todayCount = (int) ($todayRes->fetch_assoc()['todayCount'] ?? 0);
        $todayStmt->close();

        // ALL PENDING CASE COUNT
        $pendingQuery = "SELECT COUNT(*) AS pendingCount 
                         FROM regular_discipline 
                         WHERE LOWER(status)='pending'
                         AND $deptFilter
                         AND high_alert=0 
                         AND sem_status=0
                         $advisorFilter";

        $pendingStmt = $db->prepare($pendingQuery);
        if (!$pendingStmt)
            throw new Exception("Pending count query failed");

        if ($advisorFilter)
            $pendingStmt->bind_param("s", $section);

        $pendingStmt->execute();
        $pendingRes = $pendingStmt->get_result();
        $pendingCount = (int) ($pendingRes->fetch_assoc()['pendingCount'] ?? 0);
        $pendingStmt->close();

        // PERCENTAGE
        $percentage = $totalStrength > 0
            ? round(($todayCount / $totalStrength) * 100, 2)
            : 0.00;


        echo json_encode([
            'success' => true,
            'data' => [
                'totalStrength' => $totalStrength,
                'todayCount' => $todayCount,
                'pendingCount' => $pendingCount,
                'percentage' => $percentage
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error fetching dashboard stats: ' . $e->getMessage()
        ]);
    }
    exit;
}


function get_initial_data($db)
{
    $disciplineData = [];
    $yearCounts = [];
    $reasonCounts = [];

    // Get user role from session
    $userRole = $_SESSION['role'] ?? 'hod';

    $sql = "
    SELECT 
        sd.*, 
        COALESCE(sd.occurrence, 0) AS occurrence, 
        i.issue_name,
        tt.timing_name,
        tt.t_id
    FROM regular_discipline sd
    LEFT JOIN issue_table i ON sd.issue_id = i.i_id
    LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
    WHERE sd.high_alert = 0 and sd.dept='CSE' and sd.sem_status=0
    ORDER BY 
        CASE LOWER(sd.status) 
            WHEN 'pending' THEN 0 
            WHEN 'locked' THEN 1 
            WHEN 'closed' THEN 2 
            ELSE 3 
        END ASC,
        sd.s_id DESC";
    $res = $db->query($sql);

    while ($row = $res->fetch_assoc()) {
        // Check timeout for remarks (uses close_date if unlocked, otherwise entry_date + entry_time)
        $isRemarkTimeout = isRemarkTimedOut(
            $row['entry_date'] ?? '',
            $row['entry_time'] ?? '',
            $row['close_date'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );
        $isCloseTimeout = isCloseTimedOut(
            $row['close_date'] ?? '',
            $row['status'] ?? '',
            $row['action_taken'] ?? '',
            $row['unlocked_at'] ?? ''
        );

        $statusLower = strtolower(trim((string) $row['status']));
        if ($statusLower === 'closed') {
            $row['status'] = 'Closed';
        } elseif ($statusLower === 'locked') {
            $row['status'] = 'Locked';
        } else {
            $row['status'] = 'Pending';
        }
        $row['entry_date'] = !empty($row['entry_date']) ? date('Y-m-d', strtotime($row['entry_date'])) : '';
        $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '';
        $row = highauth_lock_unlock($row);
        $disciplineData[] = $row;
    }

    $rY = $db->query("SELECT year, COUNT(*) cnt FROM regular_discipline  WHERE high_alert = 0 GROUP BY year");
    while ($row = $rY->fetch_assoc()) {
        if ($row['year'] !== null && $row['year'] !== '') {
            $yearCounts[$row['year']] = (int) $row['cnt'];
        }
    }

    $rR = $db->query("
        SELECT i.issue_name reason, COUNT(*) cnt
        FROM regular_discipline  sd
        LEFT JOIN issue_table i ON sd.issue_id=i.i_id
        WHERE sd.high_alert = 0 and sd.dept='CSE' and sd.sem_status=0
        GROUP BY i.issue_name
    ");
    while ($row = $rR->fetch_assoc()) {
        $reasonCounts[$row['reason'] ?? 'Unknown'] = (int) $row['cnt'];
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'yearCounts' => $yearCounts,
            'reasonCounts' => $reasonCounts,
            'disciplineData' => $disciplineData,
            'userRole' => $userRole
        ]
    ]);
    exit;
}

function get_suspension_data($db)
{
    $data = [];
    // Get the MOST RECENT file_upload for each student (to avoid duplicates from multiple discipline records)
    $sql = "
      SELECT 
        ha.*, 
        rd.s_name AS sname,
        rd.batch,
        rd.dept,
        rd.file_upload
      FROM high_alert ha
      LEFT JOIN regular_discipline rd ON ha.s_id = rd.s_id
      WHERE UPPER(rd.dept) = 'CSE' and rd.sem_status=0
      ORDER BY 
        CASE LOWER(rd.status) 
            WHEN 'pending' THEN 0 
            WHEN 'locked' THEN 1 
            WHEN 'closed' THEN 2 
            ELSE 3 
        END ASC,
        ha.enquiry_date DESC";

    $res = $db->query($sql);

    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}
function get_advisor_data_by_date($db)
{
    $start = isset($_REQUEST['start_date']) ? trim($_REQUEST['start_date']) : '';
    $end = isset($_REQUEST['end_date']) ? trim($_REQUEST['end_date']) : '';
    if ($start === '' || $end === '') {
        echo json_encode(['success' => false, 'error' => 'start_date and end_date are required']);
        exit;
    }

    $sql = "
    SELECT sd.*, 
           COALESCE(sd.occurrence, 0) AS occurrence, 
           it.issue_name,
           IFNULL(tt.timing_name, '') AS timing_name
    FROM regular_discipline sd
    JOIN issue_table it ON sd.issue_id = it.i_id
    LEFT JOIN timing_table tt ON sd.t_id = tt.t_id   -- <-- ADD THIS LINE
    WHERE sd.high_alert = 0
      AND UPPER(sd.dept) = 'CSE' and sd.sem_status=0
      AND DATE(sd.entry_date) >= ?
      AND DATE(sd.entry_date) <= ?
    ORDER BY sd.s_id ASC";

    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $db->error]);
        exit;
    }
    $stmt->bind_param('ss', $start, $end);
    if (!$stmt->execute()) {
        echo json_encode(['success' => false, 'error' => 'Execute failed: ' . $stmt->error]);
        $stmt->close();
        exit;
    }
    $res = $stmt->get_result();
    $rows = [];
    $sl = 1;
    while ($row = $res->fetch_assoc()) {
        $statusLower = strtolower(trim((string) $row['status']));
        if ($statusLower === 'closed') {
            $row['status'] = 'Closed';
        } elseif ($statusLower === 'locked') {
            $row['status'] = 'Locked';
        } else {
            $row['status'] = 'Pending';
        }
        $row['sl_no'] = $sl++;
        $row['entry_date'] = !empty($row['entry_date']) ? date('Y-m-d', strtotime($row['entry_date'])) : '';
        $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '---';
        $rows[] = $row;
    }
    $stmt->close();
    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

function get_default_advisor_data($db)
{
    $sql = "
        SELECT sd.*, COALESCE(sd.occurrence, 0) AS occurrence, i.issue_name,
                     IFNULL(tt.timing_name, '') AS timing_name
            FROM regular_discipline sd
            LEFT JOIN issue_table i ON sd.issue_id = i.i_id
            LEFT JOIN timing_table tt ON sd.t_id = tt.t_id
            WHERE sd.high_alert = 0 AND dept='CSE' and sd.sem_status=0
            ORDER BY 
                CASE LOWER(sd.status) WHEN 'pending' THEN 0 WHEN 'locked' THEN 1 WHEN 'closed' THEN 2 ELSE 3 END ASC,
                sd.entry_date DESC,s_id DESC";
    $result = $db->query($sql);
    if ($result === false) {
        echo json_encode(['success' => false, 'error' => 'Query failed: ' . $db->error]);
        exit;
    }

    $rows = [];
    $sl = 1;

    while ($row = $result->fetch_assoc()) {
        $statusLower = strtolower(trim((string) $row['status']));
        if ($statusLower === 'closed') {
            $row['status'] = 'Closed';
        } elseif ($statusLower === 'locked') {
            $row['status'] = 'Locked';
        } else {
            $row['status'] = 'Pending';
        }
        $row['sl_no'] = $sl++;
        $row['entry_date'] = !empty($row['entry_date']) ? date('Y-m-d', strtotime($row['entry_date'])) : '';
        $row['close_date'] = !empty($row['close_date']) ? date('d/m/Y', strtotime($row['close_date'])) : '---';
        $rows[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $rows]);
    exit;
}

function save_action($db)
{
    // Accept JSON or POST
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data))
        $data = $_POST;

    if (isset($data['id'], $data['action_taken'])) {
        $id = trim($data['id']);
        $action_taken = trim($data['action_taken']);

        // Get the occurrence and determine who can edit
        $query = is_numeric($id)
            ? "SELECT occurrence FROM regular_discipline WHERE s_id = $id"
            : "SELECT occurrence FROM regular_discipline WHERE sreg_no = '$id'";

        $result = $db->query($query);
        if (!$result || $result->num_rows === 0) {
            echo json_encode(['success' => false, 'error' => 'Record not found']);
            exit;
        }

        $row = $result->fetch_assoc();
        $occurrence = (int)($row['occurrence'] ?? 0);

        // Get user role from session
        $userRole = strtolower(trim($_SESSION['role'] ?? ''));

        // Determine if user can edit based on occurrence
        $canEdit = false;

        if ($occurrence <= 3) {
            // For occurrences 1-3: Mentor should edit
            $canEdit = ($userRole === 'mentor');
        } else {
            // For occurrences > 3: HOD should edit
            $canEdit = ($userRole === 'hod' || $userRole === 'department incharge');
        }

        if (!$canEdit) {
            echo json_encode([
                'success' => false,
                'error' => 'Permission denied. ' . ($occurrence <= 3 ? 'Mentor' : 'HOD') . ' should enter remarks for this occurrence.'
            ]);
            exit;
        }

        // Use prepared statement for safety
        // Detect if ID is numeric (s_id) or string (sreg_no)
        if (is_numeric($id)) {
            $stmt = $db->prepare("UPDATE regular_discipline  SET action_taken = ? WHERE s_id = ?");
            $stmt->bind_param('si', $action_taken, $id);
        } else {
            $stmt = $db->prepare("UPDATE regular_discipline  SET action_taken = ? WHERE sreg_no = ?");
            $stmt->bind_param('ss', $action_taken, $id);
        }

        if ($stmt === false) {
            echo json_encode(['success' => false, 'error' => 'Prepare failed: ' . $db->error]);
            exit;
        }

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Saved successfully']);
        } else {
            echo json_encode([
                'success' => false,
                'error' => $stmt->error,
                'debug_sql' => isset($id)
                    ? (is_numeric($id)
                        ? "UPDATE regular_discipline  SET action_taken = '$action_taken' WHERE s_id = $id"
                        : "UPDATE regular_discipline  SET action_taken = '$action_taken' WHERE sreg_no = '$id'")
                    : 'No sID'
            ]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
    }

    exit;
}

// Helper function
function get_single_value($db, $query, $column)
{
    $res = $db->query($query);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        return (int) ($row[$column] ?? 0);
    }
    return 0;
}

/**
 * Get mentors filtered by departments
 * Used for unlock download modal
 * Fetches from staff table instead of regular_discipline
 */
function get_mentors_by_departments($db)
{
    $departments = $_POST['departments'] ?? [];
    
    // Handle JSON-stringified data
    if (is_string($departments)) {
        $decoded = json_decode($departments, true);
        $departments = is_array($decoded) ? $decoded : [];
    }
    
    // Ensure departments is an array
    if (!is_array($departments)) {
        $departments = $departments ? [$departments] : [];
    }
    
    // Filter out empty values
    $departments = array_filter($departments, function($dept) {
        return !empty(trim($dept));
    });
    
    $mentors = [];

    try {
        if (empty($departments)) {
            // Get all staff members who can be mentors
            $query = "SELECT DISTINCT fac_name 
                      FROM staff 
                      WHERE status = 1 
                        AND fac_name IS NOT NULL 
                        AND fac_name != '' 
                      ORDER BY fac_name ASC";
            $result = $db->query($query);
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $mentors[] = $row['fac_name'];
                }
            }
        } else {
            // Get staff members for specific departments
            $placeholders = implode(',', array_fill(0, count($departments), '?'));
            $query = "SELECT DISTINCT fac_name 
                      FROM staff 
                      WHERE department IN ($placeholders) 
                        AND status = 1
                        AND fac_name IS NOT NULL 
                        AND fac_name != '' 
                      ORDER BY fac_name ASC";
            
            $stmt = $db->prepare($query);
            if ($stmt === false) {
                echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $db->error]);
                exit;
            }
            
            // Bind parameters dynamically
            $types = str_repeat('s', count($departments));
            $stmt->bind_param($types, ...$departments);
            
            if (!$stmt->execute()) {
                echo json_encode(['success' => false, 'message' => 'Failed to execute statement: ' . $stmt->error]);
                exit;
            }
            
            $result = $stmt->get_result();
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $mentors[] = $row['fac_name'];
                }
            }
            $stmt->close();
        }

        echo json_encode([
            'success' => true,
            'mentors' => $mentors
        ]);
    } catch (Exception $e) {
        error_log("Error in get_mentors_by_departments: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error fetching mentors: ' . $e->getMessage()]);
    }
    exit;
}

/**
 * Get locked records for unlock download
 * Filters by date range, departments, mentors, and unlock type
 */
function get_unlock_locked_records($db)
{
    $fromDate = $_POST['from_date'] ?? '';
    $toDate = $_POST['to_date'] ?? '';
    $departments = $_POST['departments'] ?? [];
    $mentors = $_POST['mentors'] ?? [];
    $unlockType = $_POST['unlock_type'] ?? 'mentor'; // 'mentor' or 'department'

    // Handle JSON-stringified data
    if (is_string($departments)) {
        $decoded = json_decode($departments, true);
        $departments = is_array($decoded) ? $decoded : [];
    }
    if (is_string($mentors)) {
        $decoded = json_decode($mentors, true);
        $mentors = is_array($decoded) ? $decoded : [];
    }
    
    // Ensure arrays
    if (!is_array($departments)) {
        $departments = $departments ? [$departments] : [];
    }
    if (!is_array($mentors)) {
        $mentors = $mentors ? [$mentors] : [];
    }
    
    // Filter out empty values
    $departments = array_filter($departments, function($val) { return !empty(trim($val)); });
    $mentors = array_filter($mentors, function($val) { return !empty(trim($val)); });

    // Validate required parameters
    if (empty($fromDate) || empty($toDate)) {
        echo json_encode(['success' => false, 'message' => 'Date range is required']);
        exit;
    }

    try {
        error_log("=== DEBUG: get_unlock_locked_records called ===");
        error_log("From Date: $fromDate, To Date: $toDate");
        error_log("Departments: " . json_encode($departments));
        error_log("Mentors: " . json_encode($mentors));

        // Build query dynamically to avoid parameter issues
        $whereConditions = [];
        $whereConditions[] = "(LOWER(TRIM(RD.status)) = 'locked' OR LOWER(TRIM(RD.previous_status)) = 'locked')";

        // Filter by requested date when available, otherwise entry date
        if (!empty($fromDate)) {
            $whereConditions[] = "DATE(COALESCE(RD.requested_at, RD.entry_date)) >= '$fromDate'";
        }
        if (!empty($toDate)) {
            $whereConditions[] = "DATE(COALESCE(RD.requested_at, RD.entry_date)) <= '$toDate'";
        }

        // Build the WHERE clause
        $whereClause = implode(" AND ", $whereConditions);

        // Base query
                $query = "SELECT 
                                        RD.s_id,
                                        RD.sreg_no,
                                        RD.s_name AS sname,
                                        RD.year AS years,
                                        RD.batch,
                                        RD.dept,
                                        RD.mentor AS mentor_name,
                                        RD.occurrence,
                                        I.issue_name,
                                        RD.requested_at,
                                        RD.unlocked_at,
                                        COALESCE(RD.feedback, RD.remarks) AS feedback_text,
                                        RD.entry_date,
                                        RD.entry_time,
                                        RD.close_date,
                                        RD.status,
                                        RD.previous_status
                                    FROM regular_discipline RD
                                    LEFT JOIN issue_table I ON RD.issue_id = I.i_id
                                    WHERE $whereClause";

        // Add department filter using IN clause
        if (!empty($departments)) {
            $deptList = implode("','", array_map(function($d) use ($db) { return $db->real_escape_string($d); }, $departments));
            $query .= " AND RD.dept IN ('$deptList')";
        }

        // Add mentor filter using IN clause
        if (!empty($mentors)) {
            $mentorList = implode("','", array_map(function($m) use ($db) { return $db->real_escape_string($m); }, $mentors));
            $query .= " AND RD.mentor IN ('$mentorList')";
        }

        // Order by entry date
        $query .= " ORDER BY RD.entry_date DESC, RD.sreg_no ASC";

        error_log("DEBUG: Full Query: " . $query);

        // Execute query directly without prepared statement
        $result = $db->query($query);
        
        if (!$result) {
            error_log("Query execution failed: " . $db->error);
            echo json_encode(['success' => false, 'message' => 'Query failed: ' . $db->error]);
            exit;
        }

        error_log("DEBUG: Rows returned: " . $result->num_rows);

        $data = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
                error_log("Found record: " . $row['sreg_no'] . " - Status: " . $row['status'] . ", Previous: " . $row['previous_status']);
            }
        }

        error_log("Total locked records found: " . count($data));

        echo json_encode([
            'success' => true,
            'data' => $data,
            'count' => count($data),
            'debug' => [
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'departments' => $departments,
                'mentors' => $mentors,
                'rowsReturned' => $result->num_rows
            ]
        ]);
    } catch (Exception $e) {
        error_log("Error in get_unlock_locked_records: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
