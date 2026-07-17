<?php
include 'db_helpers.php';
// Start session before any output and provide default yearly incharge identity
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

$_SESSION['name'] = 'Mr.S.Nandhakumar';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KR CONNECT - Smart College ERP</title>
    <link rel="icon" type="image/png" sizes="32x32" href="image/icons/mkce_s.png">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- Libraries for Excel and PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --topbar-height: 60px;
            --footer-height: 60px;
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --dark-bg: #1a1c23;
            --light-bg: #f8f9fc;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* General Styles with Enhanced Typography */

        /* Content Area Styles */
        .content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            transition: all 0.3s ease;
            min-height: 100vh;
        }

        /* Add to your existing CSS */
        #timeBasedFields {
            transition: all 0.3s ease;
        }

        #timeBasedFields .form-control:invalid {
            border-color: #dc3545;
        }

        /* Content Navigation */
        .content-nav {
            background: linear-gradient(45deg, #4e73df, #1cc88a);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .content-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 20px;
            overflow-x: auto;
        }

        .content-nav li a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .content-nav li a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Use body-level collapsed class so layout responds regardless of DOM adjacency */
        body.sidebar-collapsed .content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .breadcrumb-area {
            background: white;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            margin: 20px;
            padding: 15px 20px;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: #224abe;
        }

        .gradient-header {
            --bs-table-bg: transparent;
            --bs-table-color: white;
            background: linear-gradient(135deg, #4CAF50, #2196F3) !important;

            text-align: center;
            font-size: 0.9em;

        }

        td {
            text-align: left;
            font-size: 0.9em;
            vertical-align: middle;
            /* For vertical alignment */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }

            .sidebar.mobile-show {
                transform: translateX(0);
            }

            .topbar {
                left: 0 !important;
            }

            .mobile-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }

            .mobile-overlay.show {
                display: block;
            }

            .content {
                margin-left: 0 !important;
            }

            .brand-logo {
                display: block;
            }

            .user-profile {
                margin-left: 0;
            }

            .sidebar .logo {
                justify-content: center;
            }

            .sidebar .menu-item span,
            .sidebar .has-submenu::after {
                display: block !important;
            }

            body.sidebar-open {
                overflow: hidden;
            }

            .footer {
                left: 0 !important;
            }

            .content-nav ul {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .content-nav ul::-webkit-scrollbar {
                height: 4px;
            }

            .content-nav ul::-webkit-scrollbar-thumb {
                background: rgba(255, 255, 255, 0.3);
                border-radius: 2px;
            }
        }

        .container-fluid {
            width: 100%;
            height: auto;
            padding: auto;
        }


        /* loader */
        .loader-container {
            position: fixed;
            left: var(--sidebar-width);
            right: 0;
            top: var(--topbar-height);
            bottom: var(--footer-height);
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            /* Changed from 'none' to show by default */
            justify-content: center;
            align-items: center;
            z-index: 1000;
            transition: left 0.3s ease;
        }

        /* Loader reposition when sidebar collapsed (body-level class) */
        body.sidebar-collapsed .loader-container {
            left: var(--sidebar-collapsed-width);
        }

        @media (max-width: 768px) {
            .loader-container {
                left: 0;
            }
        }

        /* Hide loader when done */
        .loader-container.hide {
            display: none;
        }

        /* Loader Animation */
        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-radius: 50%;
            border-top: 5px solid var(--primary-color);
            border-right: 5px solid var(--success-color);
            border-bottom: 5px solid var(--primary-color);
            border-left: 5px solid var(--success-color);
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .breadcrumb-area {
            background-image: linear-gradient(to top, #fff1eb 0%, #ace0f9 100%);
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            margin: 20px;
            padding: 15px 20px;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: #224abe;
        }
    </style>
    <script>
        window.currentUserName = <?php echo json_encode($_SESSION['name'] ?? null); ?>;
        window.currentUserId = <?php echo json_encode($_SESSION['user_id'] ?? $_SESSION['id'] ?? null); ?>;
    </script>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="content">

        <div class="loader-container" id="loaderContainer">
            <div class="loader"></div>
        </div>

        <!-- Topbar -->
        <?php include 'topbar.php'; ?>

        <!-- Breadcrumb -->
        <div class="breadcrumb-area custom-gradient">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Discipline</li>
                </ol>
            </nav>
        </div>

        <!-- Content Area -->
        <div class="container-fluid">
            <ul class="nav nav-tabs mb-3" id="yearlyInchargeTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="yi-entry-tab" data-bs-toggle="tab"
                        data-bs-target="#yi-entry-pane" type="button" role="tab" aria-controls="yi-entry-pane"
                        aria-selected="true">
                        Discipline Entry Form
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="yi-search-tab" data-bs-toggle="tab"
                        data-bs-target="#yi-search-pane" type="button" role="tab" aria-controls="yi-search-pane"
                        aria-selected="false">
                        Student Search
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="yearlyInchargeTabsContent">
                <div class="tab-pane fade show active" id="yi-entry-pane" role="tabpanel" aria-labelledby="yi-entry-tab">
                    <div class="row">

                        <div class="col-lg-6" style="margin: auto;">
                            <div class="card shadow-sm">
                                <div class="card-header gradient-header">
                                    <h5 class="mb-0 text-white">
                                        <i class="fas fa-clipboard-list me-2"></i> Discipline Entry Form
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form id="disciplineForm" method="POST">
                                        <!-- Ensure API receives the identity explicitly -->
                                        <input type="hidden" name="entered_by" value="<?php echo htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES); ?>">
                                        <!-- Student Roll Number -->
                                        <div class="mb-3">
                                            <label class="form-label" for="sreg_no"><i class="fas fa-user me-1"></i> Student Roll
                                                No</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" id="sreg_no" name="sreg_no"
                                                    placeholder="Enter student roll number" required>
                                                <button type="button" class="btn btn-success" id="checkStudent">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Student details -->
                                        <div id="studentDetails" class="mt-3"></div>

                                        <!-- Date of Incident -->
                                        <div class="mb-3">
                                            <label class="form-label" for="entry_date"><i class="fas fa-calendar me-1"></i> Date of
                                                Incident</label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" id="entry_date" name="entry_date"
                                                    required>
                                                <button type="button" class="btn btn-outline-secondary" id="todayDateBtn"
                                                    title="Set today">Today</button>
                                            </div>
                                        </div>

                                        <!-- Time of Incident -->
                                        <div class="mb-3">
                                            <label class="form-label" for="entry_time"><i class="fas fa-clock me-1"></i> Entry Time</label>
                                            <div class="input-group">
                                                <input type="time" class="form-control" id="entry_time" name="entry_time" required>
                                                <button type="button" class="btn btn-outline-secondary" id="nowTimeBtn" title="Set current time">Now</button>
                                            </div>
                                        </div>

                                        <!-- Client timezone offset (minutes) so backend can normalize manual time to IST if needed -->
                                        <input type="hidden" id="client_tz_offset" name="client_tz_offset" value="">
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const entryDate = document.getElementById('entry_date');
                                                const today = new Date().toISOString().split('T')[
                                                    0]; // e.g., "2025-10-19"
                                                // Prevent selecting future dates
                                                entryDate.setAttribute('max', today);

                                                const entryTime = document.getElementById('entry_time');
                                                if (entryTime && !entryTime.value) {
                                                    const now = new Date();
                                                    const hh = String(now.getHours()).padStart(2, '0');
                                                    const mm = String(now.getMinutes()).padStart(2, '0');
                                                    entryTime.value = `${hh}:${mm}`;
                                                }

                                                // Set the date input to today when the button is clicked
                                                const todayBtn = document.getElementById('todayDateBtn');
                                                if (todayBtn) {
                                                    todayBtn.addEventListener('click', function() {
                                                        entryDate.value = today;
                                                        // trigger input event in case any listeners are attached
                                                        entryDate.dispatchEvent(new Event('input', {
                                                            bubbles: true
                                                        }));
                                                    });
                                                }

                                                const nowBtn = document.getElementById('nowTimeBtn');
                                                if (nowBtn && entryTime) {
                                                    nowBtn.addEventListener('click', function() {
                                                        const now = new Date();
                                                        const hh = String(now.getHours()).padStart(2, '0');
                                                        const mm = String(now.getMinutes()).padStart(2, '0');
                                                        entryTime.value = `${hh}:${mm}`;
                                                        entryTime.dispatchEvent(new Event('input', {
                                                            bubbles: true
                                                        }));
                                                    });
                                                }

                                                // Capture client timezone offset so server can convert manual time to IST.
                                                // JS returns minutes to add to local time to get UTC (e.g., India returns -330).
                                                const tzOffsetEl = document.getElementById('client_tz_offset');
                                                if (tzOffsetEl) {
                                                    tzOffsetEl.value = String(new Date().getTimezoneOffset());
                                                }
                                            });
                                        </script>


                                        <!-- Type of Issue -->
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label mb-0" for="issue_id"><i
                                                        class="fas fa-exclamation-triangle me-1"></i> Type of Issue</label>
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                    id="timeIssueBtn">
                                                    <i class="fas fa-clock me-1"></i> Time Issue
                                                </button>
                                            </div>
                                            <select class="form-select" id="issue_id" name="issue_id" required>
                                                <option value="">Select issue type</option>
                                            </select>
                                        </div>


                                        <!-- Time-based Issue Fields (Initially Hidden) -->
                                        <div id="timeBasedFields" class="mb-3" style="display: none;">
                                            <!-- Timing Selection -->
                                            <div class="mb-3">
                                                <label class="form-label" for="issue_time"><i class="fas fa-clock me-1"></i> Select
                                                    Timing</label>
                                                <select class="form-select" id="issue_time" name="issue_time" required>
                                                    <option value="">Select timing</option>
                                                </select>
                                            </div>

                                            <!-- Reason Input -->
                                            <div class="mb-3">
                                                <label class="form-label" for="remarks"><i class="fas fa-comment me-1"></i> Reason</label>
                                                <textarea class="form-control" id="remarks" name="remarks" rows="3"
                                                    placeholder="Enter the reason for this issue" required></textarea>
                                            </div>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-success">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        $(document).ready(function() {
                            var studentData = {}; // Store fetched student info

                            // Load issue options when the page is ready
                            loadIssueOptions();

                            // Function to load issue options
                            function loadIssueOptions() {
                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        action: 'list_issues'
                                    }
                                }).done(function(resp) {
                                    if (!resp || resp.success === false || !Array.isArray(resp.data)) {
                                        console.error('Failed to load issues', resp);
                                        return;
                                    }
                                    console.log("✅ Issues loaded successfully");
                                    var options = [
                                        '<option value="">Select issue type</option>'
                                    ];
                                    resp.data.forEach(function(item) {
                                        console.log("✅ Issue:", item.issue_name);
                                        options.push('<option value="' + item.i_id + '">' + item.issue_name + '</option>');
                                    });
                                    $('#issue_id').html(options.join(''));
                                }).fail(function(jqxhr, textStatus, errorThrown) {
                                    console.error('Issue list request failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                    console.error('Response body:', jqxhr.responseText);
                                });
                            }

                            // Fetch student details
                            $('#checkStudent').click(function() {
                                var roll = $('#sreg_no').val();

                                if (roll == '') {
                                    Swal.fire('Please enter a roll number');
                                    return;
                                }

                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    data: {
                                        action: 'fetch_student',
                                        sreg_no: roll
                                    },
                                    dataType: 'json',
                                    success: function(response) {
                                        if (response.error) {
                                            $('#studentDetails').html(
                                                '<div class="alert alert-danger">' +
                                                response.error + '</div>');
                                            studentData = {}; // clear previous data
                                        } else {
                                            // store fetched data in studentData object
                                            studentData = response;

                                            // display student details
                                            var html = `
                        <div class="row g-3">
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Name</div><div class="info-value">${response.sname}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Register Number</div><div class="info-value">${response.sid}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Branch</div><div class="info-value">${response.dept}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Section</div><div class="info-value">${response.section}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Batch</div><div class="info-value">${response.batch}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Mentor</div><div class="info-value">${response.mentor}</div></div></div>
                        </div>`;
                                            $('#studentDetails').html(html);
                                        }
                                    }
                                }).fail(function(jqxhr, textStatus, errorThrown) {
                                    console.error('Fetch student request failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                    console.error('Response body:', jqxhr.responseText);
                                    Swal.fire('Error', 'Failed to fetch student. See console for details.', 'error');
                                });
                            });

                            // Submit form + studentData together
                            $('#disciplineForm').submit(function(e) {
                                e.preventDefault();

                                // Check if studentData is populated
                                if ($.isEmptyObject(studentData)) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Check Student First',
                                        text: 'Please click the check button ✅ to fetch student details before submitting.',
                                        confirmButtonColor: '#d33'
                                    });
                                    return;
                                }

                                // Get form data
                                var formData = $(this).serializeArray().filter(function(item) {
                                    return item.name !== 'entered_by';
                                });

                                formData.push({
                                    name: 'entered_by',
                                    value: 'Mr.S.Nandhakumar'
                                });

                                // Check if this is a time-based issue (Timebased)
                                var selectedIssueText = $('#issue_id option:selected').text().toLowerCase();
                                var isTimeBased = selectedIssueText.includes('unauthorized roaming') || selectedIssueText === 'unauthorized roaming'; // Adjusted check to match exact text of unauthorized roaming

                                console.log("Is time-based issue:", isTimeBased);

                                // If not a time-based issue, remove the timing fields AND remarks
                                if (!isTimeBased) {
                                    formData = formData.filter(function(item) {
                                        return item.name !== 'issue_time' && item.name !== 'remarks';
                                    });

                                    // DO NOT add any remarks for non-time-based issues
                                    // This will make remarks = null in PHP
                                }

                                // Add student data and action
                                $.each(studentData, function(key, value) {
                                    formData.push({
                                        name: key,
                                        value: value
                                    });
                                });

                                formData.push({
                                    name: 'action',
                                    value: 'insert_yearly'
                                });

                                console.log('Submitting form data:', formData); // For debugging

                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    data: $.param(formData),
                                    dataType: 'json',
                                    success: function(resp) {
                                        if (resp && resp.success) {
                                            Swal.fire('Success!', resp.message || 'Record saved', 'success');
                                            $('#disciplineForm')[0].reset();
                                            $('#studentDetails').html('');
                                            $('#timeBasedFields').hide();
                                            studentData = {};
                                        } else {
                                            Swal.fire('Error', (resp && resp.message) ? resp.message : 'Error saving record', 'error');
                                        }
                                    },
                                    error: function(jqxhr, textStatus, errorThrown) {
                                        console.error('Submit form failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                        console.error('Response body:', jqxhr.responseText);
                                        Swal.fire('Error saving record', (jqxhr.responseText || 'Server error'), 'error');
                                    }
                                });
                            });

                            // Time-based issue functionality for "Timebased" option
                            $('#issue_id').change(function() {
                                var selectedText = $(this).find('option:selected').text().toLowerCase();
                                var selectedValue = $(this).val();

                                // Check if it's the "Timebased" option
                                if (selectedText.includes('unauthorized roaming') || selectedText == 'unauthorized roaming') { // Adjusted check to match exact text of unauthorized roaming
                                    $('#timeBasedFields').slideDown(300);
                                    loadTimings(); // Load timings from timing_table
                                    $('#issue_time').prop('required', true);
                                    $('#remarks').prop('required', true);
                                } else {
                                    $('#timeBasedFields').slideUp(300);
                                    $('#issue_time').prop('required', false);
                                    $('#remarks').prop('required', false);
                                    // Clear the fields when hidden
                                    $('#issue_time').val('');
                                    $('#remarks').val('');
                                }
                            });

                            $('#timeIssueBtn').click(function() {

                                // Find the "Unauthorized Roaming" option
                                var roamingOption = $('#issue_id option').filter(function() {
                                    return $(this).text().toLowerCase().includes('unauthorized roaming'); // Adjusted to match "Unauthorized Roaming"
                                }).first();

                                if (roamingOption.length > 0) {

                                    // Select it
                                    roamingOption.prop('selected', true);

                                    // Trigger change → this will show time fields
                                    $('#issue_id').trigger('change');

                                    // Focus the timing dropdown
                                    setTimeout(function() {
                                        $('#issue_time').focus();
                                    }, 300);

                                } else {
                                    Swal.fire('Info', 'No "Unauthorized Roaming" option found in the issue list', 'info'); // Adjusted message to unauthorized roaming
                                }
                            });


                            // Function to load timings from timing_table
                            function loadTimings() {
                                console.log('Loading timings...');

                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        action: 'fetch_timings'
                                    },
                                    success: function(response) {
                                        console.log('Timings response:', response);

                                        if (response.success && response.data) {
                                            console.log('Timings data:', response.data);
                                            var options = '<option value="">Select timing</option>';
                                            response.data.forEach(function(timing) {
                                                // Using 't_id' as the value and 'timing_name' as the display text
                                                options += '<option value="' + timing.t_id + '">' + timing.timing_name + '</option>';
                                            });
                                            $('#issue_time').html(options);
                                        } else {
                                            console.error('Failed to load timings:', response.message);
                                            $('#issue_time').html('<option value="">No timings available</option>');
                                        }
                                    },
                                    error: function(jqxhr, textStatus, errorThrown) {
                                        console.error('Error loading timings:', errorThrown);
                                        console.error('Status:', textStatus);
                                        console.error('Response:', jqxhr.responseText);
                                        $('#issue_time').html('<option value="">Error loading timings</option>');
                                    }
                                });
                            }
                        });
                    </script>

                </div>

                <div class="tab-pane fade" id="yi-search-pane" role="tabpanel" aria-labelledby="yi-search-tab">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row g-2 align-items-end mb-3">
                                <div class="col-12 col-md-4">
                                    <input type="date" class="form-control" id="yi_start_date_input" />
                                </div>
                                <div class="col-12 col-md-4">
                                    <input type="date" class="form-control" id="yi_end_date_input" />
                                </div>
                                <div class="col-12 col-md-4 d-flex gap-2">
                                    <button type="button" class="btn btn-primary" id="yi_date_submit">Filter</button>
                                    <button type="button" class="btn btn-outline-secondary" id="yi_date_clear">Clear</button>
                                    <button type="button" class="btn btn-outline-primary ms-auto" id="yi_download_btn">
                                        <i class="fas fa-download me-1"></i> Download
                                    </button>
                                </div>
                            </div>

                            <div class="card-title table-title">
                                <span id="entries-date"></span>
                                <span id="entries-end-date"></span>
                                Entries:
                            </div>
                            <!--// id for handling DataTable -->
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="Currentday_dprec_table">
                                    <thead class="gradient-header">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Register No</th>
                                            <th>Name</th>
                                            <th>Dept</th>
                                            <th>Year</th>
                                            <th>Entry Date</th>
                                            <th>Entry Time</th>
                                            <th>Reason</th>
                                            <th>Occurrence </th>
                                            <th>Status</th>
                                            <th>Closing Date</th>
                                            <th>Action Taken</th>
                                            <th>Entered By </th>
                                        </tr>
                                    </thead>
                                    <!-- // id for appending data to table -->
                                    <tbody id="Currentday_dprec_table_body"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <script>
                        $(document).ready(function() {
                            // Utilities (copied from existing dashboard patterns)
                            function change_date(entered_date) {
                                if (!entered_date) return '';
                                var parts = String(entered_date).split('-');
                                if (parts.length !== 3) return entered_date;
                                return parts[2] + '/' + parts[1] + '/' + parts[0];
                            }

                            function formatDateToDDMMYYYY(dateString) {
                                if (!dateString) return '';
                                var date = new Date(dateString);
                                if (isNaN(date.getTime())) return dateString;
                                var day = String(date.getDate()).padStart(2, '0');
                                var month = String(date.getMonth() + 1).padStart(2, '0');
                                var year = date.getFullYear();
                                return day + '/' + month + '/' + year;
                            }

                            function formatTimeToHHMM(timeValue) {
                                if (!timeValue) return '';
                                var timeStr = String(timeValue);
                                // Accept "HH:MM:SS" or "HH:MM"
                                var parts = timeStr.split(':');
                                if (parts.length >= 2) {
                                    return String(parts[0]).padStart(2, '0') + ':' + String(parts[1]).padStart(2, '0');
                                }
                                return timeStr;
                            }

                            function destroy_datatable(tableid) {
                                if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableid)) {
                                    $(tableid).DataTable().clear().destroy();
                                }
                            }

                            function DC_create_datatable(tableid) {
                                if (!$.fn.DataTable) return;
                                $(tableid).DataTable({
                                    pageLength: 10,
                                    lengthMenu: [
                                        [10, 25, 50, 100, -1],
                                        [10, 25, 50, 100, 'All']
                                    ],
                                    order: [],
                                    responsive: true
                                });
                            }

                            // Default to today's date
                            const todayStr = new Date().toISOString().split('T')[0];
                            let cdate = todayStr;
                            let end_date = todayStr;
                            let yiSearchTableLoaded = false;

                            function load_data(given_date, end_date) {
                                const todayForTitle = new Date().toISOString().split('T')[0];
                                if (!given_date && !end_date) {
                                    DateStringForTitle = 'All Records';
                                } else if (given_date === todayForTitle && end_date === todayForTitle) {
                                    DateStringForTitle = "Today's Records";
                                } else {
                                    DateStringForTitle = `${formatDateToDDMMYYYY(given_date)} - ${formatDateToDDMMYYYY(end_date) || ''}`;
                                }

                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        action: 'yi_read_daywise_table',
                                        start_date: given_date,
                                        end_date: end_date
                                    },
                                    success: function(response) {
                                        let data = (response && response.data) ? response.data : [];

                                        // Title handling
                                        const todayCheck = new Date().toISOString().split('T')[0];
                                        if (!given_date && !end_date) {
                                            $('#entries-date').html('(<u>All Time Records</u>)');
                                            $('#entries-end-date').empty();
                                        } else if (given_date === todayCheck && end_date === todayCheck) {
                                            $('#entries-date').html('(<u>Today\'s Records</u>)');
                                            $('#entries-end-date').empty();
                                        } else {
                                            $('#entries-date').html('(<u>' + change_date(given_date) + '</u>)');
                                            if (end_date && end_date !== given_date) {
                                                $('#entries-end-date').html(' To (<u>' + change_date(end_date) + '</u>)');
                                            } else {
                                                $('#entries-end-date').empty();
                                            }
                                        }

                                        DisplayDashboardTable(data);
                                    },
                                    error: function(xhr, error, status) {
                                        console.log('error ❌');
                                        console.log(error);
                                        console.log(status);
                                        console.log(xhr.responseText);
                                    }
                                });
                            }

                            function DisplayDashboardTable(data) {
                                let tableid = '#Currentday_dprec_table';
                                let tablebodyid = '#Currentday_dprec_table_body';

                                destroy_datatable(tableid);
                                $(tablebodyid).empty();

                                let sno = 1;
                                let stu;

                                for (let i = 0; i < data.length; i++) {
                                    stu = data[i];
                                    let Reason_cell = `${stu.issue_name}`;

                                    let isTimeBased = (stu.remarks != null && stu.t_id != null);
                                    if (isTimeBased) {
                                        Reason_cell += `<br><strong>Time:</strong> ${stu.timing_name} <br><strong>Place:</strong> ${stu.remarks}`;
                                    }

                                    let row_class = '';
                                    if (stu.occurrence > 6) {
                                        row_class = 'table-danger';
                                    }

                                    let content = `
                                        <tr class="${row_class}">
                                            <td>${sno++}</td>
                                            <td style="text-align: left;">${stu.sreg_no}</td>
                                            <td style="text-align: left;">${stu.s_name}</td>
                                            <td style="text-align: center;">${stu.dept}</td>
                                            <td style="text-align: center;">${stu.year}</td>
                                            <td>${formatDateToDDMMYYYY(stu.entry_date)}</td>
                                            <td>${formatTimeToHHMM(stu.entry_time)}</td>
                                            <td>${Reason_cell}</td>
                                            <td style="text-align: center;">${stu.occurrence}</td>
                                            <td>${stu.status}</td>
                                            <td>${stu.status && stu.status.toLowerCase() === 'closed' && stu.close_date ? formatDateToDDMMYYYY(stu.close_date) : '-'}</td>
                                            <td>${stu.status && stu.status.toLowerCase() === 'closed' && stu.action_taken ? stu.action_taken : '-'}</td>
                                            <td>${stu.entered_by ? stu.entered_by : 'not implemented yet'}</td>
                                        </tr>`;
                                    $(tablebodyid).append(content);
                                }

                                DC_create_datatable(tableid);

                                // If tab is visible, adjust columns
                                if ($.fn.DataTable && $.fn.DataTable.isDataTable(tableid)) {
                                    $(tableid).DataTable().columns.adjust();
                                }
                            }

                            // Load only when the Student Search tab is opened (prevents hidden-tab DataTable width issues)
                            $('#yi-search-tab').on('shown.bs.tab', function() {
                                if (!yiSearchTableLoaded) {
                                    yiSearchTableLoaded = true;
                                    load_data(cdate, end_date);
                                } else {
                                    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#Currentday_dprec_table')) {
                                        $('#Currentday_dprec_table').DataTable().columns.adjust();
                                    }
                                }
                            });

                            // Date-range filter (Yearly Incharge Student Search)
                            (function initYiDateRangeFilter() {
                                const today = new Date().toISOString().split('T')[0];
                                $('#yi_start_date_input').attr('max', today);
                                $('#yi_end_date_input').attr('max', today);
                                // Pre-fill with today's date by default
                                $('#yi_start_date_input').val(today);
                                $('#yi_end_date_input').val(today);

                                $('#yi_date_submit').on('click', function() {
                                    const start = $('#yi_start_date_input').val() || '';
                                    const end = $('#yi_end_date_input').val() || '';

                                    if (start && end && end < start) {
                                        Swal.fire('Invalid range', 'End date cannot be before start date.', 'warning');
                                        return;
                                    }

                                    load_data(start, end);
                                });

                                $('#yi_date_clear').on('click', function() {
                                    const todayReset = new Date().toISOString().split('T')[0];
                                    $('#yi_start_date_input').val('');
                                    $('#yi_end_date_input').val('');
                                    load_data(todayReset, todayReset);
                                });

                                // Download button - opens modal with dates from filter
                                $('#yi_download_btn').on('click', function() {
                                    const startVal = $('#yi_start_date_input').val() || '';
                                    const endVal = $('#yi_end_date_input').val() || '';
                                    const todayStr = new Date().toISOString().split('T')[0];

                                    // Pre-fill modal dates from filter inputs, or use today
                                    $('#yiFromDate').val(startVal || todayStr);
                                    $('#yiToDate').val(endVal || todayStr);
                                    $('#yiDateWarning').hide();

                                    $('#yiDateRangeModal').modal('show');
                                });

                                // Download as Excel
                                $('#yiDownloadExcel').on('click', function() {
                                    if (validateYiDates()) {
                                        generateYiExcel();
                                        $('#yiDateRangeModal').modal('hide');
                                    }
                                });

                                // Download as PDF
                                $('#yiDownloadPdf').on('click', function() {
                                    if (validateYiDates()) {
                                        generateYiPdf();
                                        $('#yiDateRangeModal').modal('hide');
                                    }
                                });
                            })();

                            // Validate date range
                            function validateYiDates() {
                                const fromStr = $('#yiFromDate').val();
                                const toStr = $('#yiToDate').val();

                                if (!fromStr || !toStr) {
                                    Swal.fire('Warning', 'Please select both dates.', 'warning');
                                    return false;
                                }

                                if (new Date(toStr) < new Date(fromStr)) {
                                    $('#yiDateWarning').show();
                                    return false;
                                }

                                $('#yiDateWarning').hide();
                                return true;
                            }

                            // Timestamp for filenames
                            function tsForFile() {
                                const d = new Date();
                                return (
                                    d.getFullYear() +
                                    String(d.getMonth() + 1).padStart(2, '0') +
                                    String(d.getDate()).padStart(2, '0') + '_' +
                                    String(d.getHours()).padStart(2, '0') +
                                    String(d.getMinutes()).padStart(2, '0') +
                                    String(d.getSeconds()).padStart(2, '0')
                                );
                            }

                            // Format date for display
                            function formatDateForReport(dateStr) {
                                if (!dateStr) return '';
                                const d = new Date(dateStr);
                                return String(d.getDate()).padStart(2, '0') + '-' +
                                    String(d.getMonth() + 1).padStart(2, '0') + '-' +
                                    d.getFullYear();
                            }

                            // Generate Excel export
                            function generateYiExcel() {
                                try {
                                    const fromDate = $('#yiFromDate').val();
                                    const toDate = $('#yiToDate').val();
                                    const tableid = '#Currentday_dprec_table';

                                    if (!$.fn.DataTable.isDataTable(tableid)) {
                                        Swal.fire('Error', 'Table not initialized.', 'error');
                                        return;
                                    }

                                    const table = $(tableid).DataTable();
                                    const tableNode = table.table().node();
                                    const headerRow = Array.from(tableNode.querySelectorAll('thead th')).map(th => th.innerText.trim());

                                    const dataRows = [];
                                    let serialNo = 0;

                                    // Filter rows by date range
                                    const fromDateObj = new Date(fromDate);
                                    fromDateObj.setHours(0, 0, 0, 0);
                                    const toDateObj = new Date(toDate);
                                    toDateObj.setHours(23, 59, 59, 999);

                                    table.rows().every(function() {
                                        const $row = $(this.node());
                                        const dateCell = $row.find('td').eq(5).text().trim(); // Entry Date column
                                        if (!dateCell) return;

                                        const parts = dateCell.split('/');
                                        if (parts.length !== 3) return;

                                        const rowDate = new Date(parts[2], parts[1] - 1, parts[0]);
                                        if (rowDate < fromDateObj || rowDate > toDateObj) return;

                                        serialNo++;
                                        const rowData = [serialNo];

                                        $row.find('td').each(function(index) {
                                            if (index === 0) return; // Skip original S.No
                                            rowData.push($(this).text().trim());
                                        });

                                        dataRows.push(rowData);
                                    });

                                    if (dataRows.length === 0) {
                                        Swal.fire('Info', 'No records found in the selected date range.', 'info');
                                        return;
                                    }

                                    // Create workbook
                                    const wb = XLSX.utils.book_new();
                                    const exportData = [
                                        [`Discipline Report (${formatDateForReport(fromDate)} - ${formatDateForReport(toDate)})`],
                                        [],
                                        headerRow,
                                        ...dataRows
                                    ];

                                    const ws = XLSX.utils.aoa_to_sheet(exportData);

                                    // Set column widths
                                    ws['!cols'] = headerRow.map((h, idx) => {
                                        if (idx === 0) return {
                                            wch: 8
                                        };
                                        if (h.toLowerCase().includes('reason')) return {
                                            wch: 40
                                        };
                                        if (h.toLowerCase().includes('name')) return {
                                            wch: 20
                                        };
                                        if (h.toLowerCase().includes('register')) return {
                                            wch: 15
                                        };
                                        return {
                                            wch: 12
                                        };
                                    });

                                    // Merge title row
                                    ws['!merges'] = [{
                                        s: {
                                            r: 0,
                                            c: 0
                                        },
                                        e: {
                                            r: 0,
                                            c: headerRow.length - 1
                                        }
                                    }];

                                    XLSX.utils.book_append_sheet(wb, ws, 'Discipline Report');

                                    const fileName = `yi_discipline_report_${tsForFile()}.xlsx`;
                                    XLSX.writeFile(wb, fileName);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Excel Downloaded',
                                        text: `${dataRows.length} records saved as ${fileName}`,
                                        timer: 2500,
                                        showConfirmButton: false
                                    });

                                } catch (error) {
                                    console.error('Excel Export Error:', error);
                                    Swal.fire('Error', 'Failed to generate Excel file.', 'error');
                                }
                            }

                            // Load image helper for PDF
                            function loadImage(src) {
                                return new Promise((resolve) => {
                                    const img = new Image();
                                    img.onload = () => resolve(img);
                                    img.onerror = () => resolve(null);
                                    img.src = src;
                                });
                            }

                            // Generate PDF export (Mentor Report Style)
                            async function generateYiPdf() {
                                try {
                                    const {
                                        jsPDF
                                    } = window.jspdf;
                                    const doc = new jsPDF({
                                        orientation: 'landscape',
                                        unit: 'mm',
                                        format: 'a4'
                                    });

                                    const pageWidth = doc.internal.pageSize.getWidth();
                                    const pageHeight = doc.internal.pageSize.getHeight();
                                    const margin = 15;

                                    const fromDate = $('#yiFromDate').val();
                                    const toDate = $('#yiToDate').val();
                                    const tableid = '#Currentday_dprec_table';

                                    if (!$.fn.DataTable.isDataTable(tableid)) {
                                        Swal.fire('Error', 'Table not initialized.', 'error');
                                        return;
                                    }

                                    const table = $(tableid).DataTable();

                                    // Load logo
                                    const leftLogo = await loadImage('image/mkce_logo2.jpg').catch(() => null);

                                    // Add logo
                                    if (leftLogo) {
                                        doc.addImage(leftLogo, 'JPEG', 10, 10, 36, 36);
                                    }

                                    // Title Section
                                    doc.setFontSize(16);
                                    doc.setTextColor(0, 0, 0);
                                    doc.setFont('helvetica', 'bold');
                                    doc.text('M.Kumarasamy College Of Engineering, Karur-639 113', pageWidth / 2, 20, {
                                        align: 'center'
                                    });

                                    doc.setFontSize(11);
                                    doc.setFont('helvetica', 'normal');
                                    doc.setTextColor(0, 0, 0);
                                    doc.text('(An Autonomous Institution Affiliated to Anna University, Chennai)', pageWidth / 2, 28, {
                                        align: 'center'
                                    });

                                    // Report Title
                                    doc.setFontSize(13);
                                    doc.setFont('helvetica', 'bold');
                                    doc.text('Yearly Incharge - Discipline Report', pageWidth / 2, 35, {
                                        align: 'center'
                                    });

                                    // Department
                                    doc.setFontSize(11);
                                    doc.setFont('helvetica', 'bold');
                                    doc.text('Department : ALL', 55, 50, {
                                        align: 'right'
                                    });

                                    // Date Range
                                    const fromDateObj = new Date(fromDate);
                                    const toDateObj = new Date(toDate);
                                    const formatDateDisplay = d => isNaN(d.getTime()) ? '-' : d.toLocaleDateString('en-GB');
                                    const formattedFrom = formatDateDisplay(fromDateObj);
                                    const formattedTo = formatDateDisplay(toDateObj);
                                    const dateText = (formattedFrom === formattedTo) ?
                                        `Date: ${formattedFrom}` :
                                        `Date: ${formattedFrom} - ${formattedTo}`;

                                    doc.text(dateText, 220, 50, {
                                        align: 'left'
                                    });

                                    // Horizontal line
                                    doc.setLineWidth(0.1);
                                    doc.line(15, 55, pageWidth - 15, 55);

                                    // Get table headers
                                    const tableNode = table.table().node();
                                    const headers = [Array.from(tableNode.querySelectorAll('thead th')).map(th => th.innerText.trim())];

                                    // Get filtered data
                                    const body = [];
                                    let recordCount = 0;

                                    fromDateObj.setHours(0, 0, 0, 0);
                                    toDateObj.setHours(23, 59, 59, 999);

                                    table.rows().every(function() {
                                        const $row = $(this.node());
                                        const dateCell = $row.find('td').eq(5).text().trim();
                                        if (!dateCell) return;

                                        const parts = dateCell.split('/');
                                        if (parts.length !== 3) return;

                                        const rowDate = new Date(parts[2], parts[1] - 1, parts[0]);
                                        if (rowDate < fromDateObj || rowDate > toDateObj) return;

                                        recordCount++;
                                        const rowData = [recordCount];

                                        $row.find('td').each(function(index) {
                                            if (index === 0) return;
                                            let text = $(this).text().trim();
                                            text = text.replace(/\s+/g, ' ');
                                            rowData.push(text);
                                        });

                                        body.push(rowData);
                                    });

                                    if (body.length === 0) {
                                        doc.setFontSize(12);
                                        doc.text('No records found for the selected date range.', pageWidth / 2, 80, {
                                            align: 'center'
                                        });
                                    } else {
                                        // Render table with mentor report styling
                                        doc.autoTable({
                                            head: headers,
                                            body: body,
                                            startY: 60,
                                            styles: {
                                                fontSize: 9,
                                                cellPadding: 2,
                                                overflow: 'linebreak',
                                                halign: 'center'
                                            },
                                            headStyles: {
                                                fillColor: [10, 54, 81],
                                                textColor: 255,
                                                fontStyle: 'bold'
                                            },
                                            alternateRowStyles: {
                                                fillColor: [245, 245, 245]
                                            },
                                            columnStyles: {
                                                0: {
                                                    cellWidth: 12
                                                }, // S.No
                                                7: {
                                                    cellWidth: 40,
                                                    halign: 'left'
                                                } // Reason
                                            },
                                            margin: {
                                                left: margin,
                                                right: margin,
                                                bottom: 25
                                            },
                                            didDrawPage: function(dataArg) {
                                                // Page number on each page
                                                const bottomY = pageHeight - 10;
                                                doc.setFont('helvetica', 'bold');
                                                doc.setFontSize(10);
                                                doc.setTextColor(0, 0, 0);
                                                doc.text(
                                                    `Page ${doc.internal.getCurrentPageInfo().pageNumber}`,
                                                    pageWidth / 2,
                                                    bottomY, {
                                                        align: 'center'
                                                    }
                                                );
                                            }
                                        });
                                    }

                                    // Add signatures to the final page
                                    const totalPages = doc.internal.getNumberOfPages();
                                    doc.setPage(totalPages);

                                    const sigY = pageHeight - 18;
                                    doc.setFont('helvetica', 'bold');
                                    doc.setFontSize(11);
                                    doc.setTextColor(0, 0, 0);
                                    doc.text('HOD Signature', 33, sigY);
                                    doc.text('Principal Signature', pageWidth - 33, sigY, {
                                        align: 'right'
                                    });

                                    const fileName = `yi_discipline_report_${tsForFile()}.pdf`;
                                    doc.save(fileName);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'PDF Downloaded',
                                        text: `${recordCount} records saved as ${fileName}`,
                                        timer: 2500,
                                        showConfirmButton: false
                                    });

                                } catch (error) {
                                    console.error('PDF Export Error:', error);
                                    Swal.fire('Error', 'Failed to generate PDF file.', 'error');
                                }
                            }
                        });
                    </script>
                </div>
            </div>



            <!-- Date Range Modal for Downloads -->
            <div class="modal fade" id="yiDateRangeModal" tabindex="-1" aria-labelledby="yiDateRangeModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="yiDateRangeModalLabel">Generate Report</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="yiDateRangeForm">
                                <div class="mb-3">
                                    <label for="yiFromDate" class="form-label">From Date:</label>
                                    <input type="date" class="form-control" id="yiFromDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="yiToDate" class="form-label">To Date:</label>
                                    <input type="date" class="form-control" id="yiToDate" required>
                                </div>
                                <div class="alert alert-warning" id="yiDateWarning" style="display:none;">
                                    To Date must be after From Date.
                                </div>
                                <div class="d-flex justify-content-between gap-2 mt-3">
                                    <button type="button" class="btn btn-outline-success" id="yiDownloadExcel">
                                        <i class="fas fa-file-excel me-1"></i> Download as Excel
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" id="yiDownloadPdf">
                                        <i class="fas fa-file-pdf me-1"></i> Download as PDF
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php include 'footer.php'; ?>
        </div>
        <script>
            // Loader handling is centralized in `sidebar.php`/`index.php`.
            // Avoid redefining the loader helpers here to prevent duplicate declarations
            // when the page fragment is loaded in the main layout.

            // Toggle Sidebar
            const hamburger = document.getElementById('hamburger');
            const sidebar = document.getElementById('sidebar');
            const body = document.body;
            const mobileOverlay = document.getElementById('mobileOverlay');

            function toggleSidebar() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.toggle('mobile-show');
                    mobileOverlay.classList.toggle('show');
                    body.classList.toggle('sidebar-open');
                } else {
                    // Toggle both sidebar collapsed class and a body-level flag
                    sidebar.classList.toggle('collapsed');
                    body.classList.toggle('sidebar-collapsed');
                }
            }
            hamburger.addEventListener('click', toggleSidebar);
            mobileOverlay.addEventListener('click', toggleSidebar);
            // Toggle User Menu
            const userMenu = document.getElementById('userMenu');
            const dropdownMenu = userMenu.querySelector('.dropdown-menu');

            userMenu.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', () => {
                dropdownMenu.classList.remove('show');
            });

            // Toggle Submenu
            const menuItems = document.querySelectorAll('.has-submenu');
            menuItems.forEach(item => {
                item.addEventListener('click', () => {
                    const submenu = item.nextElementSibling;
                    item.classList.toggle('active');
                    submenu.classList.toggle('active');
                });
            });

            // Handle responsive behavior
            window.addEventListener('resize', () => {
                if (window.innerWidth <= 768) {
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.remove('mobile-show');
                    mobileOverlay.classList.remove('show');
                    body.classList.remove('sidebar-open');
                    // ensure body-level collapsed flag removed on small screens
                    body.classList.remove('sidebar-collapsed');
                } else {
                    sidebar.style.transform = '';
                    mobileOverlay.classList.remove('show');
                    body.classList.remove('sidebar-open');
                    // Keep body.sidebar-collapsed if user had collapsed it on desktop
                }
            });
        </script>

</body>

</html>