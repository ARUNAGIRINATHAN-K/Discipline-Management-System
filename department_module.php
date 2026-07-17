﻿<?php
include 'db_helpers.php';
// Start session before sending any markup so downstream pages can read user context
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
$_SESSION['name'] = 'Mr.K.Kalaiarasan';
$_SESSION1['department'] = 'CSE';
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

        body {
            background-color: #ffffff;
        }

        /* Content Area Styles */
        .content {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            transition: all 0.3s ease;
            min-height: 100vh;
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

        /* Support layouts where sidebar may not be an adjacent sibling
           by using a body-level class that indicates a collapsed sidebar. */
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
            padding: 20px;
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

        /* Ensure loader also repositions when sidebar is collapsed */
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

        .nav-tabs .nav-link {
            background: #ffffff;
            /* default white */
            color: #333;
            border: none;
            margin-right: 5px;
            border-radius: 8px 8px 0 0;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link.nav-link-red {
            background: #ffffff;
            color: #b60028;
        }

        .nav-tabs .nav-link.nav-link-green {
            background: #ffffff;
            color: #1b5e20;
        }

        .nav-tabs .nav-link.nav-link-blue {
            background: #ffffff;
            color: #0d47a1;
        }

        .nav-tabs .nav-link:hover {
            background: #f1f5ff;
            color: #111;
        }

        .nav-tabs .nav-link.active {
            border-color: transparent;
            box-shadow: 0 2px 6px rgba(78, 101, 255, 0.12);
        }

        .nav-tabs .nav-link.nav-link-red.active {
            background: linear-gradient(135deg, #ff5f6d, #ffc371) !important;
            color: #fff !important;
        }

        .nav-tabs .nav-link.nav-link-green.active {
            background: linear-gradient(135deg, #1cc88a, #a2f1b5) !important;
            color: #fff !important;
        }

        .nav-tabs .nav-link.nav-link-blue.active {
            background: linear-gradient(135deg, #4e73df, #92effd) !important;
            color: #fff !important;
        }

        /* Increase Issue column width and allow wrapping for long content */
        #tbl th:nth-child(7),
        #tbl td:nth-child(7),
        #reportTable th:nth-child(6),
        #reportTable td:nth-child(6),
        #student_table_body th:nth-child(7),
        #student_table_body td:nth-child(7) {
            min-width: 200px;
            max-width: 480px;
            width: 300px;
            white-space: normal;
            word-break: break-word;
        }
    </style>
    <script>
        window.currentUserName = <?php echo json_encode($_SESSION['name'] ?? null); ?>;
        window.currentUserId = <?php echo json_encode($_SESSION['user_id'] ?? $_SESSION['id'] ?? null); ?>;
    </script>
</head>

<body>
    <input type="hidden" id="sessionDept" value="<?php echo $_SESSION1['department']; ?>"><!--session1 department -->

    <!-- Sidebar -->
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
                    <li class="breadcrumb-item active" aria-current="page">Department</li>
                </ol>
            </nav>
        </div>

        <!-- Content Area -->


        <div class="container-fluid">
            <div class="custom-tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <a class="nav-link nav-link-red active" data-bs-toggle="tab" id="dept-dashboard-tab"
                        href="#dept_dashboard" role="tab">
                        <span style="font-size: 0.9em;"><i class="fas fa-book tab-icon"></i> Discipline Entry</span>
                    </a>
                    <a class="nav-link nav-link-green" data-bs-toggle="tab" id="dept-actiontaken-tab"
                        href="#dept_actiontaken" role="tab">
                        <span style="font-size: 0.9em;"><i class="fa-solid fa-check-to-slot"></i> Action Taken</span>
                    </a>
                    <a class="nav-link nav-link-blue" data-bs-toggle="tab" id="dept-search-tab" href="#search"
                        role="tab">
                        <span style="font-size: 0.9em;"><i class="fa-brands fa-searchengin"></i> Search Student</span>
                    </a>

                </ul>

                <div class="tab-content">

                    <!-- Discipline Entry Page -->
                    <div class="tab-pane fade show active" id="dept_dashboard" role="tabpanel">
                        <div class="mb-4 d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-toggle="modal"
                                data-bs-target="#disciplineReportModal">
                                <i class="fas fa-plus-circle me-2"></i> Add Student
                            </button>
                        </div>

                        <div class="card-body p-3">
                            <div class="table-responsive" id="disciplineTableContainer">
                                <table class="table table-hover table-bordered table-striped w-100" id="tbl">
                                    <thead class="gradient-header">
                                        <tr>
                                            <th>S.no</th>
                                            <th>Reg No</th>
                                            <th>Student Name</th>
                                            <th>Year</th>
                                            <th>Department</th>
                                            <th>Entry Date</th>
                                            <th>Entry Time</th>
                                            <th>Issue</th>
                                            <th>Occurrence</th>
                                            <th>Action Taken</th>
                                            <th>File</th>
                                            <!--file-->
                                            <th>Mentor</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="disciplineTableBody">
                                        <!-- Populated dynamically from DC_discipline_api.php?action=fetch_pending -->
                                        <tr>
                                            <td colspan="14" class="text-center">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- Action Taken Page -->
                    <div class="tab-pane fade" id="dept_actiontaken" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mt-3 mb-3 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap"></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mt-2">
                                <button class="btn btn-outline-primary ms-2" data-bs-toggle="modal"
                                    data-bs-target="#downloadModal">
                                    <i class="fas fa-download me-1"></i> Download Report
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-3">
                            <div class="table-responsive">
                                <table id="reportTable" class="table table-hover table-bordered table-striped w-100">
                                    <thead class="gradient-header">
                                        <tr>
                                            <th>S.no</th>
                                            <th>Reg No</th>
                                            <th>Name</th>
                                            <th>Year</th>
                                            <th>Department</th>
                                            <th>Issue</th>
                                            <th>Action Taken</th>
                                            <th>File</th>
                                            <th>Occurrence</th>
                                            <th>Mentor</th>
                                            <th>Entry Date</th>
                                            <th>Entry Time</th>
                                            <th>Close Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportTableBody">
                                        <!-- Populated dynamically from DC_discipline_api.php?action=fetch_closed -->
                                        <tr>
                                            <td colspan="14" class="text-center">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!--search records-->
                    <!--search records-->
                    <div class="tab-pane fade show" id="search" role="tabpanel" aria-labelledby="search-tab">
                        <div class="container-fluid mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Filter Records</h5>
                                    <form id="filterForm" class="row g-3" onsubmit="return false;">
                                        <div class="col-auto">
                                            <input type="text" class="form-control" id="sregInput"
                                                placeholder="Enter Registration Number (sreg_no)" />
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" id="filterBtn" class="btn btn-primary">Filter</button>
                                            <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
                                        </div>
                                    </form>


                                    <!-- Data Table -->
                                    <div class="container-fluid mb-4">
                                        <div class="table-responsive">
                                            <table id="detailsTable"
                                                class="table table-hover table-bordered table-striped w-100 text-center">
                                                <thead class="gradient-header">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Reg No</th>
                                                        <th>Student Name</th>
                                                        <th>Year</th>
                                                        <th>Department</th>
                                                        <th>Entry Date</th>
                                                        <th>Entry Time</th>
                                                        <th>Issue</th>
                                                        <th>Occurrence</th>
                                                        <th>Close Date</th>
                                                        <th>Action Taken</th>
                                                        <th>File</th>
                                                        <th>Mentor</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="student_table_body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function () {
                                create_report_datatable('#detailsTable');

                                // Prevent Enter key from triggering submit or filter
                                $('#sregInput').on('keydown', function (e) {
                                    if (e.key === 'Enter') {
                                        e.preventDefault();
                                        return false;
                                    }
                                });

                                // Filter button
                                $('#filterBtn').click(function () {
                                    let sreg_no = $('#sregInput').val().trim();
                                    if (!sreg_no) {
                                        // Keep table empty until a reg no is provided
                                        DisplayTable([]);
                                        // Optional: brief message
                                        alert('Please enter a Registration Number to filter.');
                                        return;
                                    }
                                    load_filtered_records(sreg_no);
                                });

                                // Reset button
                                $('#resetBtn').click(function () {
                                    $('#sregInput').val('');
                                    // Clear the table and keep it empty after reset
                                    DisplayTable([]);
                                });
                            });

                            // Initialize datatable
                            function create_report_datatable(tableid) {
                                $(tableid).DataTable({
                                    searching: true,
                                    paging: true,
                                    ordering: true,
                                    destroy: true
                                });
                            }

                            // Destroy datatable before reloading
                            function destroy_report_datatable(tableid) {
                                if ($.fn.DataTable.isDataTable(tableid)) {
                                    $(tableid).DataTable().destroy();
                                }
                            }

                            // Load all records initially
                            function load_all_records() {
                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        action: 'read_all_records'
                                    },
                                    success: function (response) {
                                        DisplayTable(response.data);
                                    },
                                    error: function (xhr) {
                                        console.log('Error loading all records:', xhr.responseText);
                                    }
                                });
                            }

                            // Load filtered records
                            function load_filtered_records(sreg_no) {
                                $.ajax({
                                    url: 'DC_discipline_api.php',
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        action: 'filter_by_sreg',
                                        sreg_no: sreg_no
                                    },
                                    success: function (response) {
                                        DisplayTable(response.data);
                                    },
                                    error: function (xhr) {
                                        console.log('Error filtering records:', xhr.responseText);
                                    }
                                });
                            }

                            // Display the table data
                            function DisplayTable(data) {
                                let tableid = "#detailsTable"; //table-id
                                let bodyid = "#student_table_body"; //table-body id
                                destroy_report_datatable(tableid);
                                $(bodyid).empty();

                                if (!data || data.length === 0) {
                                    // Leave table empty until user provides a filter
                                    create_report_datatable(tableid);
                                    return;
                                }

                                let sno = 1;
                                data.forEach(item => {

                                    // 🟩 STATUS COLORING 
                                    let status = (item.status || '').toLowerCase().trim();
                                    let statusText = item.status || '-';

                                    if (status === 'pending') {
                                        statusText = "<span style='color:red; font-weight:700;'>Pending</span>";
                                    } else if (status === 'closed') {
                                        statusText = "<span style='color:green; font-weight:700;'>Closed</span>";
                                    }

                                    // 🟩 Combine issue + timing + remarks (simplified)
                                    let issueDetails = item.issue_name || '';
                                    if (item.timing_name || item.remarks) {
                                        issueDetails += '<br>';
                                        if (item.timing_name)
                                            issueDetails += `<strong>Time:</strong> ${item.timing_name}<br>`;
                                        if (item.remarks)
                                            issueDetails += `<strong>Place:</strong> ${item.remarks}`;
                                    }

                                    const fileUrl = resolveFilePath(item.file);

                                    $(bodyid).append(`
        <tr>
            <td>${sno++}</td>
            <td>${item.sreg_no || '-'}</td>
            <td>${item.s_name || '-'}</td>
            <td>${item.year || '-'}</td>
            <td>${item.department || '-'}</td>
            <td>${formatDateToDDMMYYYY(item.entry_date)}</td>
            <td>${formatTimeToHHMM(item.entry_time)}</td>
            <td>${issueDetails}</td>
            <td>${item.occurrence}</td>
            <td>${formatDateToDDMMYYYY(item.close_date)}</td>
            <td>${item.action_taken || '-'}</td>

            <td>
    ${fileUrl
                                            ? `<button type="button"
                class="btn btn-sm btn-info"
                style="background-color:#0dcaf0 !important; border-color:#0dcaf0 !important;"
                data-bs-toggle="modal"
                data-bs-target="#fileModal"
                data-file="${fileUrl}">
                <i class="fa fa-eye"></i>
           </button>`
                                            : '-'
                                        }
</td>

            <td>${item.mentor}</td>
            <td>${statusText}</td>
        </tr>
    `);
                                });


                                create_report_datatable(tableid);
                            }

                            // Format date (YYYY-MM-DD → DD-MM-YYYY)
                            function formatDateToDDMMYYYY(dateString) {
                                if (!dateString || dateString === '-') return '-';
                                let date = new Date(dateString);
                                if (isNaN(date)) return dateString;
                                return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
                            }

                            function formatTimeToHHMM(timeString) {
                                if (!timeString || timeString === '-') return '----';
                                const t = String(timeString).trim();
                                if (!t) return '----';
                                return t.length >= 5 ? t.substring(0, 5) : t;
                            }

                            // Normalize file path so modal can inline-preview instead of hitting download endpoints
                            function resolveFilePath(file) {
                                if (!file) return '';
                                const f = String(file).trim();
                                if (!f) return '';
                                if (f.startsWith('http://') || f.startsWith('https://')) return f;
                                if (f.startsWith('/')) return f;
                                return 'discipline/normal_records/' + f;
                            }
                        </script>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File View Modal -->
    <div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
            <!-- Wider modal for large files -->
            <div class="modal-content rounded-3 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="fileModalLabel">
                        <i class="fas fa-file me-2"></i>View File
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-0">
                    <div class="file-viewer-container position-relative w-100">
                        <!-- PDF or Image will be loaded here -->
                        <iframe id="fileViewer" class="d-none" width="100%" height="600px" frameborder="0"></iframe>
                        <img id="fileImage" class="d-none img-fluid rounded" alt="Preview"
                            style="max-height: 80vh; object-fit: contain;" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var fileModal = document.getElementById('fileModal');
        fileModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var file = button.getAttribute('data-file');

            var iframe = document.getElementById('fileViewer');
            var img = document.getElementById('fileImage');

            // Reset views
            iframe.classList.add('d-none');
            img.classList.add('d-none');

            if (!file) return;

            // Detect file type by extension
            var ext = file.split('.').pop().toLowerCase();

            if (['jpg', 'jpeg', 'png'].includes(ext)) {
                // If it's an image
                img.src = file;
                img.classList.remove('d-none');
            } else if (ext === 'pdf') {
                // If it's a PDF
                iframe.src = file;
                iframe.classList.remove('d-none');
            } else {
                // Unsupported file type fallback
                iframe.src = file;
                iframe.classList.remove('d-none');
            }
        });

        // Clear iframe/img on modal hide (for performance)
        fileModal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('fileViewer').src = '';
            document.getElementById('fileImage').src = '';
        });
    </script>

    <style>
        /* Ensure modal is responsive */
        @media (max-width: 768px) {
            #fileModal .modal-dialog {
                max-width: 95vw;
                margin: auto;
            }

            #fileViewer {
                height: 70vh !important;
            }

            #fileImage {
                max-height: 70vh !important;
            }
        }
    </style>



    <!-- Modal for Date Selection -->
    <div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="downloadModalLabel">
                        <i class="fas fa-calendar-alt me-2"></i>Generate Report
                    </h5>
                    <button type="button" class="btn-close bg-primary" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">From Date:</label>
                        <input type="date" id="fromDate" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">To Date:</label>
                        <input type="date" id="toDate" class="form-control">
                    </div>
                    <div class="d-flex justify-content-between gap-2 mt-3">
                        <button class="btn btn-outline-success" onclick="generateRangeReport('xlsx')"
                            data-bs-dismiss="modal">
                            <i class="fas fa-file-excel me-1"></i> Download as Excel
                        </button>
                        <button class="btn btn-outline-danger" onclick="generateRangeReport('pdf')"
                            data-bs-dismiss="modal">
                            <i class="fas fa-file-pdf me-1"></i> Download as PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fromDate = document.getElementById('fromDate');
            const toDate = document.getElementById('toDate');

            const today = new Date().toISOString().split('T')[0];
            fromDate.setAttribute('max', today);
            toDate.setAttribute('max', today);

            fromDate.addEventListener('change', function () {
                toDate.setAttribute('min', this.value);
            });
        });
    </script>

    <!-- SheetJS for Excel (.xlsx) export -->
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
    <!-- SweetAlert + jsPDF -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

    <script>
        // 👉 SET YOUR DEPARTMENT COLUMN INDEX HERE (0-based)
        const departmentColIndex = 4; // dept name

        function getSelectedDepartment() {
            return document.getElementById("sessionDept")?.value.trim() || "";
        }


        // -----------------------------------------------------
        // MAIN RANGE REPORT
        // -----------------------------------------------------
        function generateRangeReport(format) {
            const fromDate = document.getElementById("fromDate").value;
            const toDate = document.getElementById("toDate").value;

            if (!fromDate || !toDate) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Dates',
                    text: '⚠ Please select both From and To dates.'
                });
                return;
            }

            const from = new Date(fromDate);
            const to = new Date(toDate);
            to.setHours(23, 59, 59, 999);

            const ext = (format === 'pdf') ? 'pdf' : (format === 'xlsx' ? 'xlsx' : 'csv');
            const fileName = `Action_Taken_Report_${fromDate}_to_${toDate}.${ext}`;

            if (format === 'pdf') {
                generatePDF(from, to, fileName);
            } else if (format === 'xlsx') {
                try {
                    generateXLSX(from, to, fileName);
                } catch (err) {
                    console.error('XLSX generation error:', err);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Excel export failed',
                        text: 'Falling back to CSV export. (' + (err.message || 'unknown') + ')'
                    });
                    // fallback to CSV
                    generateCSV(from, to, fileName.replace(/\.xlsx$/, '.csv'));
                }
            } else {
                generateCSV(from, to, fileName);
            }
        }

        // -----------------------------------------------------
        // CSV EXPORT WITH DEPARTMENT FILTER
        // -----------------------------------------------------
        function generateCSV(from, to, fileName) {
            const table = document.getElementById("reportTable");
            const rows = table.querySelectorAll("tr");
            let csv = [];
            let filteredData = [];
            let serialNo = 0;

            const selectedDept = getSelectedDepartment();

            // --- EXTRA HEADER ROWS LIKE EXCEL EXPORT ---
            const reportDate = new Date().toLocaleString('en-GB');  // 21/11/2025, 22:10:00
            const dateRangeText = `Date Range: ${from.toLocaleDateString('en-GB')} to ${to.toLocaleDateString('en-GB')}`;

            csv.push(`"Report Generated On: ${reportDate}"`);
            csv.push(`"${dateRangeText}"`);
            csv.push(""); // Blank line before header row

            rows.forEach((row, index) => {
                const cols = row.querySelectorAll("th, td");

                // HEADER ROW
                if (index === 0) {
                    const header = Array.from(cols).map(th => `"${th.innerText.replace(/"/g, '""')}"`);
                    csv.push(header.join(","));
                    return;
                }

                const entryStr = cols[10].innerText;
                if (entryStr && entryStr !== '----') {

                    const parts = entryStr.split('/');
                    const entryDate = new Date(parts[2], parts[1] - 1, parts[0]);
                    entryDate.setHours(12, 0, 0, 0);

                    // DATE RANGE CHECK
                    if (entryDate >= from && entryDate <= to) {

                        // DEPARTMENT FILTER
                        const rowDept = cols[departmentColIndex].innerText.trim();
                        if (rowDept !== selectedDept) return;

                        serialNo++;

                        const rowData = Array.from(cols).map((td, i) => {
                            // Use innerHTML to capture any <br> tags, replace them with a visible separator,
                            // then strip any remaining HTML tags to ensure both Time and Place are preserved.
                            let html = td.innerHTML || '';
                            // Normalize various BR variants to a separator
                            html = html.replace(/<br\s*\/?>/gi, ' | ');

                            // Create a temporary element to strip HTML tags reliably
                            const tmp = document.createElement('div');
                            tmp.innerHTML = html;
                            let text = (tmp.textContent || tmp.innerText || '').replace(/\n/g, ' ').trim();
                            text = text.replace(/"/g, '""'); // escape double quotes

                            // Override first column (S.No)
                            if (i === 0) text = serialNo;

                            return `"${text}"`;
                        });

                        csv.push(rowData.join(","));
                        filteredData.push(rowData);
                    }
                }
            });

            if (filteredData.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Data Found',
                    text: '⚠ No records available for the selected date range.'
                });
                return;
            }

            // (XLSX generator removed from inside CSV to keep global scope)

            // CSV DOWNLOAD
            const blob = new Blob([csv.join("\n")], { type: "text/csv;charset=utf-8;" });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = fileName;
            link.click();

            Swal.fire({
                icon: 'success',
                title: 'Report Downloaded',
                text: `✅ ${filteredData.length} Records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }

        // -----------------------------------------------------
        // Global XLSX exporter (match Mentor module layout)
        // -----------------------------------------------------
        function generateXLSX(from, to, fileName) {
            try {
                if (!window.XLSX) throw new Error('SheetJS (XLSX) not loaded');

                const table = document.getElementById('reportTable');
                const rows = table.querySelectorAll('tr');
                const selectedDept = getSelectedDepartment();

                // Mentor-like header for department action taken sheet
                const header = ['S.No', 'Register number', 'Name', 'Year', 'Occurrence', 'Reason / Time / Place', 'Action Taken', 'Entry Date', 'Entry Time', 'Close Date', 'Status'];
                const data = [];
                let serialNo = 0;

                rows.forEach((row, index) => {
                    if (index === 0) return; // skip header
                    const cols = row.querySelectorAll('td');
                    if (!cols || cols.length === 0) return;

                    const entryStr = (cols[10] && cols[10].innerText) ? cols[10].innerText : '';
                    if (!entryStr || entryStr === '----') return;

                    const parts = entryStr.split('/');
                    const entryDate = new Date(parts[2], parts[1] - 1, parts[0]);
                    entryDate.setHours(12, 0, 0, 0);
                    if (entryDate < from || entryDate > to) return;

                    const rowDept = (cols[4] && cols[4].innerText) ? cols[4].innerText.trim() : '';
                    if (rowDept !== selectedDept) return;

                    serialNo++;

                    // Build combined Reason / Time / Place from Issue column (index 5)
                    const issueCell = cols[5];
                    let issueCombined = '';
                    if (issueCell) {
                        const html = (issueCell.innerHTML || '').replace(/<br\s*\/?\>/gi, '\r\n');
                        const tmp = document.createElement('div');
                        tmp.innerHTML = html;
                        issueCombined = (tmp.textContent || tmp.innerText || '').trim();
                        issueCombined = issueCombined.replace(/^Time:/gmi, '  Time:').replace(/^Place:/gmi, '  Place:');
                        issueCombined = issueCombined.replace(/\r?\n/g, '\r\n');
                    }

                    const regNo = (cols[1] && cols[1].innerText) ? cols[1].innerText.trim() : '';
                    const sname = (cols[2] && cols[2].innerText) ? cols[2].innerText.trim() : '';
                    const year = (cols[3] && cols[3].innerText) ? cols[3].innerText.trim() : '';
                    const occurrence = (cols[8] && cols[8].innerText) ? cols[8].innerText.trim() : '';
                    const actionTaken = (cols[6] && cols[6].innerText) ? cols[6].innerText.trim() : '';
                    const entryTime = (cols[11] && cols[11].innerText) ? cols[11].innerText.trim() : '';
                    const closeDate = (cols[12] && cols[12].innerText) ? cols[12].innerText.trim() : '';
                    const status = (cols[13] && cols[13].innerText) ? cols[13].innerText.trim() : '';

                    data.push([
                        serialNo,
                        regNo || '-',
                        sname || '-',
                        year || '-',
                        occurrence || '-',
                        issueCombined || '-',
                        actionTaken || '-',
                        entryStr || '----',
                        entryTime || '----',
                        closeDate || '----',
                        status || '-'
                    ]);
                });

                if (data.length === 0) {
                    Swal.fire({ icon: 'info', title: 'No Data Found', text: '⚠ No records available for the selected date range.' });
                    return;
                }

                const aoa = [header].concat(data);
                const ws = XLSX.utils.aoa_to_sheet(aoa);

                // Auto column widths
                const colsCount = header.length;
                const colWidths = new Array(colsCount).fill(10).map((v, i) => {
                    let max = (header[i] || '').length;
                    for (let r = 0; r < data.length; r++) {
                        const len = String(data[r][i] || '').length;
                        if (len > max) max = len;
                    }
                    return { wch: Math.min(Math.max(max + 2, 10), 80) };
                });
                ws['!cols'] = colWidths;

                // Wrap the combined Issue column (index 5) and set row heights
                const issueColIndex = 5;
                const encode = XLSX.utils.encode_cell;
                const rowsMeta = [];
                for (let r = 0; r < data.length; r++) {
                    const val = data[r][issueColIndex] || '';
                    const lines = (String(val).match(/(\r\n|\n)/g) || []).length + 1;
                    const hpt = Math.min(18 + (lines - 1) * 12, 200);
                    rowsMeta.push({ hpt: hpt });
                    const cellAddr = encode({ r: r + 1, c: issueColIndex });
                    const cell = ws[cellAddr];
                    if (cell) {
                        cell.s = cell.s || {};
                        cell.s.alignment = Object.assign({}, cell.s.alignment || {}, { wrapText: true, vertical: 'top', horizontal: 'left' });
                    }
                }
                ws['!rows'] = rowsMeta;

                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, 'Report');
                XLSX.writeFile(wb, fileName);

                Swal.fire({ icon: 'success', title: 'Excel Downloaded', text: `✅ ${data.length} Records saved as:\n${fileName}`, timer: 1800, showConfirmButton: false });
            } catch (err) {
                console.error('generateXLSX error:', err);
                Swal.fire({ icon: 'error', title: 'Excel export error', text: err.message || 'Unable to create Excel file.' });
                throw err;
            }
        }


        // -----------------------------------------------------
        // PDF EXPORT WITH DEPARTMENT FILTER + DYNAMIC HEADING
        // -----------------------------------------------------
        async function generatePDF(from, to, fileName) {
            const { jsPDF } = window.jspdf;

            const doc = new jsPDF({
                orientation: "landscape",
                unit: "mm",
                format: "a4"
            });

            const table = document.getElementById("reportTable");
            if (!table) return;

            const rows = table.querySelectorAll("tr");

            let data = [];
            let header = [];
            let serialNo = 0;

            const selectedDept = getSelectedDepartment();

            const formatDate = d =>
                isNaN(d.getTime()) ? '-' : d.toLocaleDateString('en-GB');

            /* ------------ EXTRACT TABLE DATA ------------ */
            rows.forEach((row, index) => {
                const cols = row.querySelectorAll("th, td");

                // Remove File column (index 7)
                const filteredCols = Array.from(cols)
                    .filter((_, i) => i !== 7)
                    .map(td => td.innerText.trim());

                if (index === 0) {
                    header = filteredCols;
                    return;
                }

                const entryStr = cols[10]?.innerText;
                if (!entryStr || entryStr === '----') return;

                const parts = entryStr.split('/');
                if (parts.length !== 3) return;

                const entryDate = new Date(parts[2], parts[1] - 1, parts[0]);
                entryDate.setHours(12, 0, 0, 0);

                if (entryDate < from || entryDate > to) return;

                const rowDept = cols[departmentColIndex]?.innerText.trim();
                if (rowDept !== selectedDept) return;

                serialNo++;
                filteredCols[0] = serialNo;
                data.push(filteredCols);
            });

            if (!data.length) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Data Found',
                    text: '⚠ No records available for the selected date range.'
                });
                return;
            }

            /* ------------ LOAD LOGO ------------ */
            const loadImage = src =>
                new Promise((resolve, reject) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = reject;
                    img.src = src;
                });

            const leftLogo = await loadImage("image/mkce_logo2.jpg").catch(() => null);
            if (leftLogo) doc.addImage(leftLogo, "JPEG", 10, 10, 36, 36);

            const pageWidth = doc.internal.pageSize.getWidth();

            /* ------------ HEADER ------------ */
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(16);
            doc.text(
                'M.Kumarasamy College of Engineering, Karur - 639 113',
                pageWidth / 2,
                20,
                { align: 'center' }
            );

            doc.setFontSize(11);
            doc.setFont('helvetica', 'normal');
            doc.text(
                '(An Autonomous Institution Affiliated to Anna University, Chennai)',
                pageWidth / 2,
                28,
                { align: 'center' }
            );

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(13);
            doc.text(
                `${selectedDept} - Consolidated Discipline Report`,
                pageWidth / 2,
                35,
                { align: 'center' }
            );

            doc.setFontSize(11);
            doc.text(`Department : ${selectedDept}`, 15, 50);

            // ✅ DATE RANGE (FIXED)
            const formattedFrom = formatDate(from);
            const formattedTo = formatDate(to);

            const dateText =
                formattedFrom === formattedTo
                    ? `Date : ${formattedFrom}`
                    : `Date : ${formattedFrom}  To : ${formattedTo}`;

            doc.text(dateText, pageWidth - 15, 50, { align: 'right' });

            doc.line(15, 55, pageWidth - 15, 55);

            /* ------------ TABLE ------------ */
            doc.autoTable({
                head: [header],
                body: data,
                startY: 60,
                margin: { bottom: 20 },

                styles: {
                    fontSize: 9,
                    cellPadding: 2,
                    overflow: 'linebreak'
                },
                headStyles: {
                    fillColor: [10, 54, 81],
                    textColor: 255,
                    fontStyle: 'bold'
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },

                didDrawPage: () => {
                    const pageHeight = doc.internal.pageSize.getHeight();
                    const pageNo = doc.internal.getCurrentPageInfo().pageNumber;

                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(10);
                    doc.setTextColor(0);

                    doc.text(`Page ${pageNo}`, pageWidth / 2, pageHeight - 10, {
                        align: 'center'
                    });
                },

                didParseCell: tableData => {
                    if (tableData.section !== 'body' || tableData.column.index !== 0) return;

                    const occText = tableData.row.raw[7];
                    const occNum = parseInt(String(occText).match(/\d+/));

                    if (!isNaN(occNum) && occNum > 6) {
                        Object.values(tableData.row.cells).forEach(cell => {
                            cell.styles.fillColor = [255, 102, 102];
                            cell.styles.textColor = 255;
                        });
                    }
                }
            });

            /* ------------ SIGNATURES ------------ */
            const totalPages = doc.internal.getNumberOfPages();
            doc.setPage(totalPages);

            const pageHeight = doc.internal.pageSize.getHeight();
            const sigY = pageHeight - 15;

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(11);

            doc.text("HOD Signature", 25, sigY);
            doc.text("Principal Signature", pageWidth - 25, sigY, { align: 'right' });

            doc.save(fileName);

            Swal.fire({
                icon: 'success',
                title: 'PDF Downloaded',
                text: `✅ ${data.length} records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }

        document.getElementById('downloadModal').addEventListener('hidden.bs.modal', () => {
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
        });
    </script>




    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js">
    </script>



    <script>
        function getDeptStatusColumnIndex() {
            var idx = -1;
            $('#tbl thead th').each(function (i) {
                if ($(this).text().trim().toLowerCase() === 'status') {
                    idx = i;
                    return false;
                }
            });
            return idx !== -1 ? idx : 10; // default fallback
        }

        function showDeptPendingToast(tableInstance) {
            if (!window.Swal) {
                return;
            }

            var pending = 0;
            var statusIdx = getDeptStatusColumnIndex();

            try {
                if (tableInstance && $.fn.DataTable && typeof tableInstance.column === 'function') {
                    var colData = tableInstance.column(statusIdx, {
                        search: 'applied'
                    }).data().toArray();
                    pending = colData.reduce(function (acc, cell) {
                        var txt = $('<div>').html(cell).text().trim().toLowerCase();
                        return acc + (txt === 'pending');
                    }, 0);
                } else if (window.jQuery) {
                    $('#tbl tbody tr').each(function () {
                        var txt = $(this).find('td').eq(statusIdx).text().trim().toLowerCase();
                        if (txt === 'pending') pending++;
                    });
                }
            } catch (err) {
                console.error('Dept pending count toast error:', err);
            }

            var icon = pending > 0 ? 'warning' : 'success';
            var title = pending > 0 ?
                pending + ' Pending Case' + (pending > 1 ? 's' : '') :
                'No Pending Cases';

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        }

        $(document).ready(function () {
            window.setCloseUnlockPendingState = function (recordId, isPending) {
                if (!recordId) return;
                var cell = document.getElementById('close-action-cell-' + recordId);
                if (!cell) return;
                if (isPending) {
                    cell.innerHTML =
                        '<button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Unlock requested and pending approval."><i class="fas fa-hourglass-half me-1"></i>Requested</button>';
                }
            };

            window.fetchCloseUnlockStatus = function (recordId) {
                if (!recordId) return;
                $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'check_unlock_status',
                        s_id: recordId,
                        scope: 'close'
                    }
                }).done(function (resp) {
                    if (resp && resp.success && resp.pending) {
                        setCloseUnlockPendingState(recordId, true);
                    }
                }).fail(function (xhr) {
                    console.warn('Close unlock status check failed', xhr.responseText || xhr.statusText);
                });
            };

            window.openCloseUnlockRequestModal = function (recordId, regNo, sName) {
                $('#closeUnlockRequestRecordId').val(recordId || '');
                $('#closeUnlockRequestRegNo').text(regNo || '-');
                $('#closeUnlockRequestStudentName').text(sName || '-');
                $('#closeUnlockRequestReason').val('');
                var modalEl = document.getElementById('closeUnlockRequestModal');
                if (!modalEl) return;
                modalEl.removeAttribute('aria-hidden');
                var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            };
            // Fetch data from team2api and then initialize DataTables
            function listIssues() {
                return $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    data: {
                        action: 'list_issues'
                    },
                    dataType: 'json'
                }).done(function (resp) {
                    var sel = $('#issue_id');
                    sel.empty();
                    sel.append('<option value="">Select issue type</option>');
                    if (resp && resp.success && Array.isArray(resp.data)) {
                        resp.data.forEach(function (it) {
                            sel.append('<option value="' + it.i_id + '">' + $('<div>').text(it
                                .issue_name).html() + '</option>');
                        });
                    } else {
                        sel.html('<option value="">No issue types</option>');
                    }
                });
            }

            function fetchPending() {
                return $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    data: {
                        action: 'fetch_pending'
                    },
                    dataType: 'json'
                }).done(function (resp) {
                    var tbody = $('#disciplineTableBody');
                    tbody.empty();
                    if (resp && resp.success && Array.isArray(resp.data) && resp.data.length) {
                        var closeLockedIds = [];
                        var sorted = resp.data.slice().sort(function (a, b) {
                            var aStatus = (a.status || '').toLowerCase();
                            var bStatus = (b.status || '').toLowerCase();
                            var aAction = (a.action_taken || '').trim();
                            var bAction = (b.action_taken || '').trim();
                            var aEnabled = (aStatus === 'pending' && aAction !== '');
                            var bEnabled = (bStatus === 'pending' && bAction !== '');
                            if (aEnabled !== bEnabled) return aEnabled ? -1 : 1;
                            return 0; // keep original order otherwise
                        });

                        sorted.forEach(function (row, idx) {
                            // Determine row color based on occurrence (yellow for 4-6, red for >6)
                            var occVal = parseInt(row.occurrence, 10);
                            var dynClass = '';
                            if (!isNaN(occVal)) {
                                if (occVal > 3) {
                                    dynClass = 'table-danger';
                                }
                            }
                            var rowClass = [row.row_class || '', dynClass].filter(Boolean).join(' ')
                                .trim();
                            var statusLower = (row.status || '').toLowerCase();
                            var actionTaken = (row.action_taken || '').trim();
                            var isCloseLocked = !!row.is_close_timeout;
                            var disabled = (statusLower !== 'pending' || actionTaken === '' || isCloseLocked);
                            var btnClass = disabled ? (isCloseLocked ? 'btn-warning' : 'btn-secondary') : 'btn-danger';

                            var tr = $('<tr>').addClass(rowClass);
                            tr.append($('<td>').text(idx + 1));
                            tr.append($('<td>').text(row.sreg_no || ''));
                            tr.append($('<td>').text(row.s_name || ''));
                            tr.append($('<td>').text(row.year || ''));
                            tr.append($('<td>').text(row.dept || ''));
                            tr.append($('<td>').text(row.entry_date || '----'));
                            tr.append($('<td>').text((row.entry_time && String(row.entry_time).trim() !== '') ? String(row.entry_time).trim().substring(0, 5) : '----'));
                            // 🟩 Combine issue_name + timing_name + remarks
                            var issueDetails = '';
                            if (row.issue_name) issueDetails += row.issue_name;
                            if (row.timing_name || row.remarks) {
                                issueDetails += '<br>';
                                if (row.timing_name) issueDetails += '<strong>Time:</strong> ' + row
                                    .timing_name + '<br>';
                                if (row.remarks) issueDetails += '<strong>Place:</strong> ' + row
                                    .remarks;
                            }
                            tr.append($('<td>').html(issueDetails));
                            //end of combined column 
                            tr.append($('<td>').text(row.occurrence || ''));
                            tr.append($('<td>').text(row.action_taken || ''));

                            var fileCell = $('<td>');
                            var filePath = row.file_upload || row.file_url || '';
                            if (filePath) {
                                var viewBtn = $('<button>').addClass('btn btn-sm btn-info').attr(
                                    'data-bs-toggle', 'modal').attr('data-bs-target',
                                        '#fileModal').attr('data-file', filePath).html(
                                            '<i class="fa-solid fa-eye"></i>');
                                fileCell.append(viewBtn);
                            } else {
                                fileCell.text('----');
                            }
                            tr.append(fileCell);

                            tr.append($('<td>').text(row.mentor || ''));

                            var statusColor = 'text-secondary fw-bold';
                            if (statusLower === 'pending') statusColor = 'text-danger fw-bold';
                            if (statusLower === 'closed') statusColor = 'text-success fw-bold';
                            tr.append($('<td>').html('<span class="' + statusColor + '">' + $(
                                '<div>').text(row.status || '').html() + '</span>'));

                            var actionTd = $('<td>').attr('id', 'close-action-cell-' + row.s_id);
                            if (isCloseLocked) {
                                var reqBtn = $('<button>').attr('type', 'button').addClass(
                                    'btn btn-sm btn-outline-primary btn-request-unlock-close').attr(
                                        'data-id', row.s_id).attr('data-roll', row.sreg_no).attr(
                                            'data-name', row.s_name).attr('title',
                                                'Request to unlock close window.').html(
                                                    '<i class="fas fa-unlock me-1"></i>Request Unlock');
                                actionTd.append(reqBtn);
                                closeLockedIds.push(row.s_id);
                            } else {
                                var closeBtn = $('<button>').attr('type', 'button').addClass(
                                    'btn btn-sm ' + btnClass).attr('data-bs-toggle', 'modal').attr(
                                        'data-bs-target', '#disciplinecloseModal').attr('data-id', row
                                            .s_id).attr('data-roll', row.sreg_no).attr('data-name', row
                                                .s_name).attr('data-issue', row.issue_name || row.issue_id);
                                if (disabled) closeBtn.prop('disabled', true);
                                closeBtn.text('Close');
                                actionTd.append(closeBtn);
                            }
                            tr.append(actionTd);

                            tbody.append(tr);
                        });
                        if (closeLockedIds.length) {
                            closeLockedIds.forEach(fetchCloseUnlockStatus);
                        }
                    }
                });
            }

            function fetchClosed() {
                return $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    data: {
                        action: 'fetch_closed'
                    },
                    dataType: 'json'
                }).done(function (resp) {
                    var tbody = $('#reportTableBody');
                    tbody.empty();

                    if (resp && resp.success && Array.isArray(resp.data) && resp.data.length) {
                        resp.data.forEach(function (row, idx) {
                            // Determine row color based on occurrence
                            var occVal = parseInt(row.occurrence, 10);
                            var dynClass = '';
                            if (!isNaN(occVal)) {
                                //if (occVal > 3 && occVal <= 6) dynClass = 'table-warning';
                                if (occVal > 6) dynClass = 'table-danger';
                            }

                            var combinedClass = [row.row_class || '', dynClass].filter(Boolean)
                                .join(' ').trim();
                            var tr = $('<tr>').addClass(combinedClass);

                            tr.append($('<td>').text(idx + 1));
                            tr.append($('<td>').text(row.sreg_no || ''));
                            tr.append($('<td>').text(row.s_name || ''));
                            tr.append($('<td>').text(row.year || ''));
                            tr.append($('<td>').text(row.dept || ''));

                            // ✅ Combine issue_name + timing_name + remarks (main fix)
                            var issueDetails = '';
                            if (row.issue_name) issueDetails += row.issue_name;
                            if (row.timing_name || row.remarks) {
                                issueDetails += '<br>';
                                if (row.timing_name) issueDetails += '<strong>Time:</strong> ' + row
                                    .timing_name + '<br>';
                                if (row.remarks) issueDetails += '<strong>Place:</strong> ' + row
                                    .remarks;
                            }
                            tr.append($('<td>').html(issueDetails || ''));

                            tr.append($('<td>').text(row.action_taken || ''));

                            var fileCell = $('<td>');
                            var filePath = row.file_upload || row.file_url || '';
                            if (filePath) {
                                var viewBtn = $('<button>')
                                    .addClass('btn btn-sm btn-info')
                                    .attr('data-bs-toggle', 'modal')
                                    .attr('data-bs-target', '#fileModal')
                                    .attr('data-file', filePath)
                                    .html('<i class="fa-solid fa-eye"></i>');
                                fileCell.append(viewBtn);
                            } else {
                                fileCell.text('----');
                            }
                            tr.append(fileCell);

                            tr.append($('<td>').text(row.occurrence || ''));
                            tr.append($('<td>').text(row.mentor || ''));
                            tr.append($('<td>').text(row.entry_date || '----'));
                            tr.append($('<td>').text((row.entry_time && String(row.entry_time).trim() !== '') ? String(row.entry_time).trim().substring(0, 5) : '----'));
                            tr.append($('<td>').text(row.close_date || '----'));

                            var statusColor = (row.status === 'Closed') ?
                                'text-success fw-bold' :
                                'text-secondary fw-bold';
                            tr.append($('<td>').html('<span class="' + statusColor + '">' +
                                $('<div>').text(row.status || '').html() + '</span>'));

                            tbody.append(tr);
                        });
                    }
                });
            }

            // Load issues, pending and closed then initialize DataTables
            Promise.all([listIssues(), fetchPending(), fetchClosed()]).then(function () {
                // Destroy existing tables if present
                if ($.fn.DataTable.isDataTable('#reportTable')) {
                    $('#reportTable').DataTable().clear().destroy();
                }
                if ($.fn.DataTable.isDataTable('#tbl')) {
                    $('#tbl').DataTable().clear().destroy();
                }

                var table1 = $('#reportTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [
                        [10, 20, 50, 100],
                        [10, 20, 50, 100]
                    ],
                    "order": [],
                    "language": {
                        "lengthMenu": "Show _MENU_ entries per page",
                        "zeroRecords": "No matching records found",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "infoEmpty": "No entries available",
                        "infoFiltered": "(filtered from _MAX_ total entries)",
                        "emptyTable": "No action taken records available"
                    }
                });

                var table2 = $('#tbl').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [
                        [10, 20, 50, 100],
                        [10, 20, 50, 100]
                    ],
                    "order": [],
                    "language": {
                        "lengthMenu": "Show _MENU_ entries per page",
                        "zeroRecords": "No matching records found",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "infoEmpty": "No entries available",
                        "infoFiltered": "(filtered from _MAX_ total entries)",
                        "emptyTable": "No pending records available"
                    }
                });

                // Re-number S.no column on search, sort, or page change
                table1.on('order.dt search.dt draw.dt', function () {
                    table1.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }).draw();

                // Re-number S.no for second table
                table2.on('order.dt search.dt draw.dt', function () {
                    table2.column(0, {
                        search: 'applied',
                        order: 'applied'
                    }).nodes().each(function (cell, i) {
                        cell.innerHTML = i + 1;
                    });
                }).draw();

                // Hide loader after tables are initialized
                $('#loaderContainer').addClass('hide');

                setTimeout(function () {
                    showDeptPendingToast(table2);
                }, 200);
            }).catch(function (err) {
                console.error('Error loading data for dept page:', err);
                $('#loaderContainer').addClass('hide');
            });
        });
    </script>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
    </div>

    <!-- Dept Close Modal -->
    <div class="modal fade" id="disciplinecloseModal" tabindex="-1" aria-labelledby="disciplineReportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-clipboard-list me-2"></i> Close Form
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <form id="disciplineCloseForm" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="studentRollNo" class="form-label">
                                    <i class="fas fa-user me-1 text-primary"></i> Student Roll No
                                </label>
                                <input type="text" class="form-control" id="studentRollNo" name="roll" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="stud-name" class="form-label">
                                    <i class="fas fa-user me-1 text-primary"></i> Student Name
                                </label>
                                <input type="text" class="form-control" id="stud-name" readonly>
                            </div>

                            <div class="col-12">
                                <label for="issueType" class="form-label">
                                    <i class="fas fa-exclamation-triangle me-1 text-primary"></i> Type of
                                    Issue
                                </label>
                                <select class="form-select" id="issueType" disabled></select>
                            </div>
                            <div class="col-12">
                                <label for="fileUpload" class="form-label">
                                    <i class="fas fa-file-upload me-1 text-primary"></i> Upload File
                                </label>
                                <input type="file" class="form-control" id="fileUpload" name="file_upload">

                            </div>
                        </div>
                    </form>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="closeDisciplineBtn">
                        <i class="fas fa-check"></i> Close
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Close Unlock Request Modal -->
    <div class="modal fade" id="closeUnlockRequestModal" tabindex="-1" aria-labelledby="closeUnlockRequestModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="closeUnlockRequestModalLabel">
                        <i class="fas fa-unlock me-2"></i>Request Close Unlock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="closeUnlockRequestRecordId">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <div class="card shadow-sm border-info">
                                <div class="card-body py-2">
                                    <small class="text-muted d-block">Register Number</small>
                                    <span id="closeUnlockRequestRegNo" class="fw-bold fs-6">-</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="card shadow-sm border-primary">
                                <div class="card-body py-2">
                                    <small class="text-muted d-block">Student Name</small>
                                    <span id="closeUnlockRequestStudentName" class="fw-bold fs-6">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <label for="closeUnlockRequestReason" class="form-label">Reason for unlock</label>
                    <textarea id="closeUnlockRequestReason" name="reason" class="form-control" rows="4"
                        placeholder="Explain why you need the close window unlocked" required></textarea>
                    <div class="form-text">Saved in feedback.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitCloseUnlockRequest">Submit Request</button>
                </div>
            </div>
        </div>
    </div>
    <!--close script-->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var closeModal = document.getElementById('disciplinecloseModal');

            // Populate modal fields
            closeModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var roll = button.getAttribute('data-roll');
                var name = button.getAttribute('data-name');
                var issue = button.getAttribute('data-issue');

                this.querySelector('#studentRollNo').value = roll || '';
                this.querySelector('#stud-name').value = name || '';
                this.querySelector('#issueType').innerHTML = `<option selected>${issue || 'N/A'}</option>`;
                this.querySelector('form').setAttribute('data-id', id);
            });

            // Handle Close button click
            document.getElementById('closeDisciplineBtn').addEventListener('click', function () {
                var form = document.getElementById('disciplineCloseForm');
                var formData = new FormData(form);
                var id = form.getAttribute('data-id');
                formData.append('s_id', id);

                var roll = formData.get('roll');
                if (!roll) {
                    Swal.fire('Error', 'Student roll number is missing!', 'error');
                    return;
                }

                var fileInput = document.getElementById('fileUpload');

                // ✅ File required check
                if (fileInput.files.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing File',
                        text: 'Please upload a file before closing the record.'
                    });
                    // Highlight the file input field
                    fileInput.classList.add('is-invalid');
                    return; // 🚫 Stop execution
                } else {
                    fileInput.classList.remove('is-invalid');
                }

                const file = fileInput.files[0];

                // ✅ Allowed file types
                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'application/pdf'
                ];

                // ❌ File type validation
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire('Invalid File', 'Only images (JPG, PNG) and PDF files are allowed.', 'error');
                    fileInput.value = ''; // reset input
                    return;
                }

                // ❌ File size validation (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire('Error', 'File size should be less than 2MB', 'error');
                    fileInput.value = '';
                    return;
                }

                // Add required values
                var today = new Date().toISOString().split('T')[0];
                formData.append('close_date', today);
                formData.append('status', 'Closed');
                formData.append('file_upload', fileInput.files[0]);
                formData.append('action', 'close_discipline');

                Swal.fire({
                    title: 'Closing Record...',
                    html: 'Please wait while updating the record.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function (response) {
                        if (response && response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: response.message || 'Closed Successfully!'
                            }).then(() => {
                                var modal = bootstrap.Modal.getInstance(closeModal);
                                modal.hide();
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', (response && response.message) ? response
                                .message : 'Could not update record.', 'error');
                        }
                    },
                    error: function (xhr) {
                        var msg = 'Could not update record. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', msg, 'error');
                    }
                });
            });

            $(document).on('click', '.btn-request-unlock-close', function () {
                var button = $(this);
                var recordId = button.data('id');
                var regNo = button.data('roll');
                var sName = button.data('name');
                if (!recordId) return;
                openCloseUnlockRequestModal(recordId, regNo, sName);
            });

            $('#submitCloseUnlockRequest').on('click', function () {
                var recordId = ($('#closeUnlockRequestRecordId').val() || '').trim();
                var reason = ($('#closeUnlockRequestReason').val() || '').trim();
                if (!recordId) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Missing record',
                        text: 'Unable to determine which record to unlock.'
                    });
                    return;
                }
                if (!reason) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Reason required',
                        text: 'Please describe why you need the close window unlocked.'
                    }).then(() => {
                        var reasonEl = document.getElementById('closeUnlockRequestReason');
                        if (reasonEl) reasonEl.focus();
                    });
                    return;
                }

                Swal.fire({
                    title: 'Submitting request...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'request_unlock_dept',
                        s_id: recordId,
                        scope: 'close',
                        reason: reason,
                        requested_by: 'department'
                    },
                    success: function (resp) {
                        if (resp && resp.success) {
                            setCloseUnlockPendingState(recordId, true);
                            Swal.fire({
                                icon: 'success',
                                title: 'Request sent',
                                text: resp.message || 'Unlock request submitted.'
                            });
                            var modalEl = document.getElementById('closeUnlockRequestModal');
                            var modalInstance = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
                            if (modalInstance) modalInstance.hide();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Request failed',
                                text: (resp && resp.message) ? resp.message : 'Unable to submit unlock request.'
                            });
                        }
                    },
                    error: function (xhr) {
                        var message = 'Unable to submit unlock request. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Request failed',
                            text: message
                        });
                    }
                });
            });
        });
    </script>



    <!-- Discipline Entry Modal -->
    <div class="modal fade" id="disciplineReportModal" tabindex="-1" aria-labelledby="disciplineReportModalLabel"
        aria-hidden="true">
        <div class="modal-dialog  ">
            <div class="modal-content shadow-lg border-0">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="disciplineReportModalLabel">
                        <i class="fas fa-clipboard-list me-2"></i> Discipline Entry Form
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">

                    <form id="disciplineForm" method="POST">
                        <!-- Ensure API receives the identity explicitly -->
                        <input type="hidden" name="entered_by"
                            value="<?php echo htmlspecialchars($_SESSION['name'] ?? '', ENT_QUOTES); ?>">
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
                                <input type="date" class="form-control" id="entry_date" name="entry_date" required>
                                <button type="button" class="btn btn-outline-secondary" id="todayDateBtn"
                                    title="Set today">Today</button>
                            </div>
                        </div>

                        <!-- Time of Incident -->
                        <div class="mb-3">
                            <label class="form-label" for="entry_time"><i class="fas fa-clock me-1"></i> Entry
                                Time</label>
                            <div class="input-group">
                                <input type="time" class="form-control" id="entry_time" name="entry_time" required>
                                <button type="button" class="btn btn-outline-secondary" id="nowTimeBtn"
                                    title="Set current time">Now</button>
                            </div>
                        </div>

                        <!-- Client timezone offset (minutes) so backend can normalize manual time to IST if needed -->
                        <input type="hidden" id="client_tz_offset" name="client_tz_offset" value="">
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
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
                                    todayBtn.addEventListener('click', function () {
                                        entryDate.value = today;
                                        // trigger input event in case any listeners are attached
                                        entryDate.dispatchEvent(new Event('input', {
                                            bubbles: true
                                        }));
                                    });
                                }

                                const nowBtn = document.getElementById('nowTimeBtn');
                                if (nowBtn && entryTime) {
                                    nowBtn.addEventListener('click', function () {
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
                                <button type="button" class="btn btn-outline-primary btn-sm" id="timeIssueBtn">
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
                                <label class="form-label" for="remarks"><i class="fas fa-comment me-1"></i>
                                    Reason</label>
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




    <!-- overall js  -->
    <script>
        $(document).ready(function () {
            var studentData = {}; // Store fetched student info

            // Load issue options on page ready
            loadIssueOptions();

            // -------------------- LOAD ISSUE OPTIONS --------------------
            function loadIssueOptions() {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'list_issues'
                    }
                }).done(function (resp) {
                    if (!resp || resp.success === false || !Array.isArray(resp.data)) {
                        console.error('Failed to load issues', resp);
                        return;
                    }
                    var options = ['<option value="">Select issue type</option>'];
                    resp.data.forEach(function (item) {
                        options.push('<option value="' + item.i_id + '">' + item.issue_name +
                            '</option>');
                    });
                    $('#issue_id').html(options.join(''));
                }).fail(function (jqxhr) {
                    console.error('Issue list request failed', jqxhr.responseText);
                });
            }

            // -------------------- FETCH STUDENT DETAILS --------------------
            $('#checkStudent').click(function () {
                var roll = $('#sreg_no').val();

                if (roll === '') {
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
                    success: function (response) {
                        if (response.error) {
                            $('#studentDetails').html(
                                '<div class="alert alert-danger">' + response.error +
                                '</div>'
                            );
                            studentData = {};
                        } else {
                            studentData = response;

                            var html = `
                        <div class="row g-3">
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Name</div><div>${response.sname}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Register Number</div><div>${response.sid}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Branch</div><div>${response.dept}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Section</div><div>${response.section}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Batch</div><div>${response.batch}</div></div></div>
                            <div class="col-6"><div class="border rounded p-2"><div class="fw-bold">Mentor</div><div>${response.mentor}</div></div></div>
                        </div>
                    `;
                            $('#studentDetails').html(html);
                        }
                    }
                }).fail(function (jqxhr) {
                    console.error('Fetch student failed:', jqxhr.responseText);
                    Swal.fire('Error', 'Failed to fetch student details.', 'error');
                });
            });

            // -------------------- FORM SUBMISSION --------------------
            $('#disciplineForm').submit(function (e) {
                e.preventDefault();

                if ($.isEmptyObject(studentData)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Check Student First',
                        text: 'Please click the check button to fetch student details.',
                    });
                    return;
                }

                var formData = $(this).serializeArray().filter(function (item) {
                    return item.name !== 'entered_by';
                });

                formData.push({
                    name: 'entered_by',
                    value: 'Mr.K.Kalaiarasan'
                });

                // Check if this is a time-based issue (Timebased)
                var selectedIssueText = $('#issue_id option:selected').text().toLowerCase();
                var isTimeBased = selectedIssueText.includes('unauthorized roaming') || selectedIssueText === 'unauthorized roaming'; // Adjusted check to match exact text of unauthorized roaming

                console.log("Is time-based issue:", isTimeBased);

                // Remove timing + remarks if not a time-based issue
                if (!isTimeBased) {
                    formData = formData.filter(function (item) {
                        return item.name !== 'issue_time' && item.name !== 'remarks';
                    });
                }

                // Add student data
                $.each(studentData, function (key, value) {
                    formData.push({
                        name: key,
                        value: value
                    });
                });

                // Add API action
                formData.push({
                    name: 'action',
                    value: 'insert_yearly'
                });

                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    data: $.param(formData),
                    dataType: 'json',
                    success: function (resp) {
                        if (resp.success) {
                            Swal.fire('Success!', resp.message || 'Record saved', 'success');
                            $('#disciplineForm')[0].reset();
                            $('#studentDetails').html('');
                            $('#timeBasedFields').hide();
                            studentData = {};
                            $('#disciplineReportModal').modal('hide');
                        } else {
                            Swal.fire('Error', resp.message || 'Error saving record', 'error');
                        }
                    },
                    error: function (jqxhr) {
                        Swal.fire('Error', jqxhr.responseText || 'Server error', 'error');
                    }
                });
            });

            // -------------------- TIME-BASED ISSUE HANDLING --------------------

            $('#issue_id').change(function () {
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

            $('#timeIssueBtn').click(function () {

                // Find the "Unauthorized Roaming" option
                var roamingOption = $('#issue_id option').filter(function () {
                    return $(this).text().toLowerCase().includes('unauthorized roaming');// Adjusted to match "Unauthorized Roaming"
                }).first();

                if (roamingOption.length > 0) {

                    // Select it
                    roamingOption.prop('selected', true);

                    // Trigger change → this will show time fields
                    $('#issue_id').trigger('change');

                    // Focus the timing dropdown
                    setTimeout(function () {
                        $('#issue_time').focus();
                    }, 300);

                } else {
                    Swal.fire('Info', 'No "Unauthorized Roaming" option found in the issue list', 'info'); // Adjusted message to unauthorized roaming
                }
            });

            // -------------------- LOAD TIMINGS --------------------
            function loadTimings() {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'fetch_timings'
                    },
                    success: function (response) {
                        if (response.success) {
                            var options = '<option value="">Select timing</option>';
                            response.data.forEach(function (t) {
                                options +=
                                    `<option value="${t.t_id}">${t.timing_name}</option>`;
                            });
                            $('#issue_time').html(options);
                        } else {
                            $('#issue_time').html('<option value="">No timings available</option>');
                        }
                    },
                    error: function () {
                        $('#issue_time').html('<option value="">Error loading timings</option>');
                    }
                });
            }
        });
    </script>

    <!-- Main JS for sidebar and interactions -->

    <script>
        // Loader handling is centralized in `sidebar.php`/`index.php`.
        // Avoid redefining `loaderContainer` and its helper functions here to prevent
        // duplicate-declaration errors when fragments are included into the main layout.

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
                // Toggle collapsed state on the sidebar and a body-level flag.
                // Using a body-level class makes the layout rules work even when
                // the sidebar and .content are not adjacent in the DOM.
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
                // Ensure collapsed-class removed on mobile widths
                body.classList.remove('sidebar-collapsed');
            } else {
                sidebar.style.transform = '';
                mobileOverlay.classList.remove('show');
                body.classList.remove('sidebar-open');
                // Keep layout consistent when moving back to desktop
                // but do not force collapsed state; if sidebar was collapsed
                // keep the body class (user preference). If you prefer to
                // reset, uncomment the following line:
                // body.classList.remove('sidebar-collapsed');
            }
        });
    </script>
    <script>
        $(document).ready(function () {

            // Remove any old custom search input
            $('#searchInput').remove();
        });
    </script>
</body>

</html>