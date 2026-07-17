<?php
include 'db_helpers.php';
// Start session before sending any markup so downstream pages can read user context
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
$_SESSION['mentor'] = 'Dr. Meena';
$_SESSION['mentor_dept'] = 'CSE';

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
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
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

        .table-responsive {
            overflow-x: auto;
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



        /* Table Styles */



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

        .nav-tabs .nav-link {
            background: #ffffff;
            color: #333;
            border: none;
            margin-right: 8px;
            border-radius: 10px 10px 0 0;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link.nav-link-mentor-green {
            color: #176805;
        }

        .nav-tabs .nav-link.nav-link-mentor-red {
            color: #b9071c;
        }

        .nav-tabs .nav-link.active.nav-link-mentor-green {
            background: linear-gradient(135deg, #95f160, #175f05);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(23, 95, 5, 0.25);
        }

        .nav-tabs .nav-link.active.nav-link-mentor-red {
            background: linear-gradient(135deg, #f16060, #b9071c);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(185, 7, 28, 0.25);
        }
    </style>

</head>

<body>
    <input type="hidden" id="sessionMentor" value="<?php echo $_SESSION['mentor']; ?>">
    <input type="hidden" id="sessionMentorDept" value="<?php echo $_SESSION['mentor_dept']; ?>">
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
                    <li class="breadcrumb-item"><a href="#" style="color:grey;">WELCOME</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mentor</li>
                </ol>
            </nav>
        </div>
        <!-- Content Area -->
        <div class="container-fluid">
            <div class="custom-tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link nav-link-mentor-green active" id="academic-main-tab" data-bs-toggle="tab"
                            href="#academic" role="tab" aria-controls="academic" aria-selected="true">
                            <i class="fa-solid fa-hands-holding-child"></i> Mentee Discipline
                        </a>
                    </li>
                    <!-- search records-->

                    <li class="nav-item">
                        <a class="nav-link nav-link-mentor-red" id="search-tab" data-bs-toggle="tab"
                            href="#search_mentor_students" role="tab" aria-selected="true">
                            <i class="fa-brands fa-searchengin"></i> Search Student
                        </a>
                    </li>
                </ul>
            </div>

            <div class="tab-content mt-3">
                <!-- Academic -->
                <div class="tab-pane fade show active" id="academic" role="tabpanel"
                    aria-labelledby="academic-main-tab">
                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3 flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap"></div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mt-2z">
                            <button class="btn btn-outline-primary ms-2" data-bs-toggle="modal"
                                data-bs-target="#downloadModal">
                                <i class="fas fa-download me-1"></i> Download Report
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-striped table-hover w-100"
                            id="reportTablementor">
                            <thead class="gradient-header text-white">

                                <tr>
                                    <th>S.No</th>
                                    <th>Register number</th>
                                    <th>Name</th>
                                    <th>Year</th>
                                    <th>Occurrence</th>
                                    <th>Reason</th>
                                    <th>Action</th>
                                    <th>File</th>
                                    <th>Starting Date</th>
                                    <th>Entry Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <!--search records-->
                <div class="tab-pane fade show " id="search_mentor_students" role="tabpanel"
                    aria-labelledby="search-tab">
                    <div class="container-fluid mb-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Filter Records</h5>
                                <form id="filterForm" class="row g-3" onsubmit="return false;">
                                    <div class="col-auto">
                                        <input type="text" class="form-control" id="sregInput"
                                            placeholder="Enter Registration Number" />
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
                                            <tbody id="student_table_mentor_body"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        function adjustTableLayout(dtInstance) {
                            if (!dtInstance || typeof dtInstance.columns !== 'function') {
                                return;
                            }

                            setTimeout(function () {
                                if (typeof dtInstance.columns === 'function') {
                                    const columnsApi = dtInstance.columns();
                                    if (columnsApi && typeof columnsApi.adjust === 'function') {
                                        columnsApi.adjust();
                                    }
                                }
                            }, 0);
                        }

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
                            const $table = $(tableid);
                            const datatable = $table.DataTable({
                                searching: true,
                                paging: true,
                                ordering: true,
                                destroy: true,
                                autoWidth: false,
                                drawCallback: function () {
                                    adjustTableLayout(this.api());
                                },
                                initComplete: function () {
                                    adjustTableLayout(this.api());
                                }
                            });

                            adjustTableLayout(datatable);
                            return datatable;
                        }

                        // Destroy datatable before reloading
                        function destroy_report_datatable(tableid) {
                            if ($.fn.DataTable.isDataTable(tableid)) {
                                $(tableid).off('.dt');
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

                        // search record script
                        // Display the table data
                        function DisplayTable(data) {
                            let tableid = "#detailsTable"; //table-id
                            let bodyid = "#student_table_mentor_body"; //table-body id
                            destroy_report_datatable(tableid);
                            $(bodyid).empty();

                            if (!data || data.length === 0) {
                                // Leave table empty until user provides a filter
                                const dt = create_report_datatable(tableid);
                                adjustTableLayout(dt);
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
            <td>${status === 'closed' && item.close_date ? formatDateToDDMMYYYY(item.close_date) : '-'}</td>
            <td>${item.action_taken || '-'}</td>

            <td>
    ${item.file
                                        ? `<button type="button"
                class="btn btn-sm btn-info"
                style="background-color:#0dcaf0 !important; border-color:#0dcaf0 !important;"
                data-bs-toggle="modal"
                data-bs-target="#fileModal"
                data-file="${item.file}">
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





                            const dt = create_report_datatable(tableid);
                            adjustTableLayout(dt);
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
                        }         //change-1
                    </script>


                </div>
            </div>

        </div>
    </div>
    <!-- File View Modal -->
    <div class="modal fade" id="fileModal" tabindex="-1" aria-labelledby="fileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <!--  modal for files -->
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

            if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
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

            toDate.addEventListener('change', function () {
                const warning = document.getElementById('dateWarning');
                if (toDate.value < fromDate.value) {
                    warning.style.display = 'block';
                } else {
                    warning.style.display = 'none';
                }
            });
        });
    </script>

    <!-- jsPDF dependencies -->
    <!-- SheetJS for Excel (.xlsx) export -->
    <script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

    <script>
        async function generateRangeReport(format) {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;

            if (!fromDate || !toDate) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Dates',
                    text: '⚠ Please select both From and To dates.'
                });
                return;
            }

            const ext = (format === 'pdf') ? 'pdf' : (format === 'xlsx' ? 'xlsx' : 'csv');
            const fileName = `Action_Taken_Report_${fromDate}_to_${toDate}.${ext}`;

            try {
                Swal.fire({
                    title: 'Preparing report...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                let dataset = await fetchMentorReport(fromDate, toDate);
                Swal.close();

                if (!Array.isArray(dataset) || dataset.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Data Found',
                        text: '⚠ No records available for the selected date range.'
                    });
                    return;
                }

                // 🔥 AUTO-Detect mentor name from table (first row)
                const mentorName = document.getElementById('sessionMentor').value.trim();
                const mentor_dept = document.getElementById('sessionMentorDept').value.trim();// change

                // 🔥 Filter only this mentor’s data
                dataset = dataset.filter(row =>
                    (row.mentor || '').trim().toLowerCase() === mentorName.toLowerCase()
                );


                if (dataset.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Records',
                        text: '⚠ No records belong to this mentor in the selected date range.'
                    });
                    return;
                }

                if (format === 'pdf') {
                    await generateMentorPDF(dataset, fromDate, toDate, fileName, mentorName, mentor_dept); //change
                } else if (format === 'xlsx') {
                    // generate real .xlsx so columns can be auto-sized and visible in Excel
                    try {
                        generateMentorXLSX(dataset, fileName);
                    } catch (err) {
                        console.error('XLSX generation error:', err);
                        // fallback to CSV
                        generateMentorCSV(dataset, fileName.replace(/\.xlsx$/, '.csv'));
                    }
                } else {
                    generateMentorCSV(dataset, fileName);
                }

            } catch (error) {
                console.error('Report generation failed:', error);
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Download failed',
                    text: error.message || 'Unable to generate report at this time.'
                });
            }
        }

        async function fetchMentorReport(fromDate, toDate) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'mentor_export',
                        from_date: fromDate,
                        to_date: toDate
                    },
                    success: function (resp) {
                        if (!resp || resp.success === false) {
                            reject(new Error(resp && resp.message ? resp.message :
                                'Unknown error'));
                            return;
                        }
                        resolve(Array.isArray(resp.data) ? resp.data : []);
                    },
                    error: function (xhr) {
                        const message = (xhr.responseJSON && xhr.responseJSON.message) ?
                            xhr.responseJSON.message : 'Server error';
                        reject(new Error(message));
                    }
                });
            });
        }

        function csvEscape(value) {
            const str = value === null || value === undefined ? '' : String(value);
            const needsQuotes = /[",\n]/.test(str);
            const escaped = str.replace(/"/g, '""');
            return needsQuotes ? '"' + escaped + '"' : escaped;
        }

        function generateMentorCSV(dataset, fileName) {
            const header = ['S.No', 'Register number', 'Name', 'Year', 'Occurrence', 'Reason', 'Time', 'Place', 'Action',
                'File', 'Starting Date', 'Status'
            ];
            const lines = [header.map(csvEscape).join(',')];

            dataset.forEach((row, index) => {
                const record = [
                    index + 1,
                    row.sreg_no || '-',
                    row.s_name || '-',
                    row.year || '-',
                    row.occurrence ?? '-',
                    row.issue_name || '-',
                    row.timing_name || '-',
                    row.remarks || '-',
                    row.action_taken || '-',
                    row.file_url || '',
                    row.entry_date || '----',
                    row.status_label || row.status || '-'
                ];
                lines.push(record.map(csvEscape).join(','));
            });

            const blob = new Blob([lines.join('\n')], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = fileName;
            link.click();

            Swal.fire({
                icon: 'success',
                title: 'Report Downloaded',
                text: `✅ ${dataset.length} Records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }

        // Create a real .xlsx file where Reason, Time and Place are combined into one wrapped column
        function generateMentorXLSX(dataset, fileName) {
            if (!window.XLSX) throw new Error('SheetJS (XLSX) is not loaded');

            const header = ['S.No', 'Register number', 'Name', 'Year', 'Occurrence', 'Reason / Time / Place', 'Action', 'Starting Date', 'Status'];

            const rows = dataset.map((row, index) => {
                const reason = row.issue_name || '';
                const time = row.timing_name ? ('  Time: ' + row.timing_name) : '';
                const place = row.remarks ? ('  Place: ' + row.remarks) : '';
                const combined = [reason, time, place].filter(Boolean).join('\r\n');

                return [
                    index + 1,
                    row.sreg_no || '-',
                    row.s_name || '-',
                    row.year || '-',
                    row.occurrence ?? '-',
                    combined || '-',
                    row.action_taken || '-',
                    row.entry_date || '----',
                    row.status_label || row.status || '-'
                ];
            });

            const aoa = [header].concat(rows);
            const ws = XLSX.utils.aoa_to_sheet(aoa);

            // Auto column width heuristic based on max string length per column
            const colsCount = header.length;
            const colWidths = new Array(colsCount).fill(10).map((v, i) => {
                let max = (header[i] || '').length;
                for (let r = 0; r < rows.length; r++) {
                    const len = String(rows[r][i] || '').length;
                    if (len > max) max = len;
                }
                return { wch: Math.min(Math.max(max + 2, 10), 80) };
            });
            ws['!cols'] = colWidths;

            // Enable wrapText for the combined column and set row heights based on line counts
            const reasonColIndex = 5; // zero-based
            const encode = XLSX.utils.encode_cell;
            const rowsMeta = [];

            for (let r = 0; r < rows.length; r++) {
                const combined = String(rows[r][reasonColIndex] || '');
                const lines = (combined.match(/(\r\n|\n)/g) || []).length + 1;
                // base height 18 pt, add ~12pt per extra line, cap to 200
                const hpt = Math.min(18 + (lines - 1) * 12, 200);
                rowsMeta.push({ hpt: hpt });

                const cellAddr = encode({ r: r + 1, c: reasonColIndex }); // +1 because header row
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
        }

        function loadImage(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('Unable to load ' + src));
                img.src = src;
            });
        }

        async function generateMentorPDF(dataset, fromDateStr, toDateStr, fileName, mentorName, mentor_dept) { //change
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4'
            });

            // Export header: include separate Time and Place columns so CSV/Excel/PDF show everything
            const header = ['S.No', 'Register number', 'Name', 'Year', 'Occurrence', 'Reason', 'Time', 'Place', 'Action',
                'Starting Date', 'Status'
            ];

            const tableRows = dataset.map((row, index) => {
                const reason = row.issue_name || '-';
                const time = row.timing_name || '-';
                const place = row.remarks || '-';

                return {
                    display: [
                        index + 1,
                        row.sreg_no || '-',
                        row.s_name || '-',
                        row.year || '-',
                        row.occurrence ?? '-',
                        reason,
                        time,
                        place,
                        row.action_taken || '-',
                        row.entry_date || '----',
                        row.status_label || row.status || '-'
                    ],
                    occurrence: Number(row.occurrence) || 0
                };
            });

            const [leftLogo] = await Promise.all([
                loadImage('image/mkce_logo2.jpg').catch(() => null),
                //loadImage('image/kr.jpg').catch(() => null)
            ]);

            if (leftLogo) doc.addImage(leftLogo, 'PNG', 10, 10, 36, 36);
            //if (rightLogo) doc.addImage(rightLogo, 'PNG', 260, 15, 20, 20);

            const pageWidth = doc.internal.pageSize.getWidth();

            // Title Section
            doc.setFontSize(16);
            doc.setTextColor(0, 0, 0); //color chage to black
            doc.setFont('helvetica', 'bold');
            doc.text('M.Kumarasamy College Of Engineering, Karur-639 113', pageWidth / 2, 20, {
                align: 'center'
            });

            doc.setFontSize(11); //change
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(0, 0, 0);
            doc.text('(An Autonomous Institution Affiliated to Anna University, Chennai)', pageWidth / 2, 28, {
                align: 'center'
            });

            // 🔥 Dynamic Title with Mentor Name
            doc.setFontSize(13);
            doc.setFont('helvetica', 'bold');
            doc.text(`${mentorName} - Mentees Discipline Report`, pageWidth / 2, 35, { //change
                align: 'center'
            });


            //department name

            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.text(`Department : ${mentor_dept}`, 55, 50, { //change
                align: 'right'
            });

            // Date Range Subtitle

            const fromDate = new Date(fromDateStr);
            const toDate = new Date(toDateStr);

            const formatDate = d => isNaN(d.getTime()) ? '-' : d.toLocaleDateString('en-GB');

            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');

            const formattedFrom = formatDate(fromDate);
            const formattedTo = formatDate(toDate);

            const dateText = (formattedFrom === formattedTo)
                ? `Date: ${formattedFrom}`
                : `Date: ${formattedFrom} - ${formattedTo}`;

            doc.text(dateText, 220, 50, {
                align: 'left'
            });



            // Horizontal line
            doc.setLineWidth(0.1);

            // Draw line: line(startX, startY, endX, endY)
            // This draws a line from the left margin (15) to the right margin (pageWidth - 15)
            doc.line(15, 55, pageWidth - 15, 55);

            // Optional: Reset line width back to default so it doesn't affect tables/other shapes
            //doc.setLineWidth(0.2);



            // Table

            doc.autoTable({
                head: [header],
                body: tableRows.map(r => r.display),
                startY: 60,
                styles: {
                    fontSize: 9,
                    cellPadding: 2,
                    overflow: 'linebreak'
                },
                headStyles: {
                  //fillColor: [40, 116, 166],
                    fillColor: [10, 54, 81],
                    textColor: 255
                },
                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                },
                didDrawPage: function (dataArg) {

                    const pageWidth = doc.internal.pageSize.getWidth();
                    const pageHeight = doc.internal.pageSize.getHeight();
                    const bottomY = pageHeight - 10;

                    // --- 1. Standard Page Numbering (All Pages) ---
                    doc.setFont("helvetica", "bold");
                    doc.setFontSize(10);
                    doc.setTextColor(0, 0, 0);
                    doc.text(
                        `Page ${doc.internal.getCurrentPageInfo().pageNumber}`,
                        pageWidth / 2,
                        bottomY,
                        { align: "center" }
                    )
                },
                didParseCell: function (data) {
                    if (data.section !== 'body') return;
                    const occ = tableRows[data.row.index].occurrence;
                  //if (occ > 6) {                        Object.values(data.row.cells).forEach(c => c.styles.fillColor = [255, 102, 102]);                    }
                }
            });

            // ---------- FOOTER START ----------
            const formatDateTime = d =>
                d.toLocaleDateString('en-GB').replace(/\//g, '-') +
                ', ' +
                d.toLocaleTimeString('en-US');

            doc.setFontSize(11);
            doc.setTextColor(80);

             // --- ADD SIGNATURES TO THE FINAL PAGE MANUALLY ---
                const totalPages = doc.internal.getNumberOfPages();
                doc.setPage(totalPages); // Go to the very last page
                
                const finalPageWidth = doc.internal.pageSize.getWidth();
                const finalPageHeight = doc.internal.pageSize.getHeight();
                const sigY = finalPageHeight - 18; 

                doc.setFont("helvetica", "bold");
                doc.setFontSize(11);
                doc.text("HOD Signnature", 33, sigY);
                doc.text("Principal Signature", finalPageWidth - 33, sigY, { align: "right" });




          //const pageHeight = doc.internal.pageSize.getHeight();
            //doc.text(`Total Records: ${dataset.length}`, 10, doc.lastAutoTable.finalY + 10);
          //doc.text(`page ${doc.getCurrentPageInfo().pageNumber}`, pageWidth / 2, pageHeight - 12);
            //doc.text(`Generated on ${formatDateTime(new Date())} by KR Connect`,    165,    doc.lastAutoTable.finalY + 10);


            // ---------- FOOTER END ----------

            doc.save(fileName);

            Swal.fire({
                icon: 'success',
                title: 'PDF Downloaded',
                text: `✅ ${dataset.length} Records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }

        
        

        document.getElementById('downloadModal').addEventListener('hidden.bs.modal', () => {
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
        });
    </script>



    <!-- Footer -->
    <?php include 'footer.php'; ?>
    </div>
    <script>
        // Loader handling is centralized in `sidebar.php`/`index.php`.
        // This file does not redefine loader helpers to avoid duplicate declarations.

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

    <!-- Action Taken Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">
                        <i class="fas fa-clipboard-check me-2"></i>
                        Action Taken
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="actionForm">
                        <input type="hidden" id="recordId"><!-- hidden id/serial no value for passing -->
                        <div class="row g-3">
                            <!-- Student Information Display -->
                            <div class="col-12">
                                <div class="card bg-light">
                                    <div class="card-body p-3">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Student ID:</strong>
                                                <p id="studentId" class="mb-1">-</p>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Student Name:</strong>
                                                <p id="studentName" class="mb-1">-</p>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Occurrence:</strong>
                                                <p id="occurrence" class="mb-1">No Entries Yet</p>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Taken Text Area -->
                            <div class="col-12">
                                <label for="actionTaken" class="form-label">
                                    <i class="fas fa-clipboard-list me-1 text-primary"></i>
                                    Action Taken
                                </label>
                                <textarea class="form-control" id="actionTaken" rows="5"
                                    placeholder="Enter the action taken for this incident..." required></textarea>
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Please provide detailed information about the action taken.
                                </div>
                            </div>

                            <!-- Action Status -->

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Cancel
                    </button>

                    <button type="button" class="btn btn-primary" id="saveActionBtn">
                        <i class="fas fa-save me-1"></i>
                        Save Action
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Unlock Request Modal -->
    <div class="modal fade" id="unlockModal" tabindex="-1" aria-labelledby="unlockModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="unlockModalLabel">
                        <i class="fas fa-unlock me-2"></i>
                        Request Unlock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="unlockRecordId">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <div class="form-control-plaintext" id="unlockStudentName">-</div>
                    </div>
                    <div class="mb-3">
                        <label for="unlockReason" class="form-label">Reason for unlock</label>
                        <textarea class="form-control" id="unlockReason" name="reason" rows="4"
                            placeholder="Explain why you need the record unlocked" required></textarea>
                        <div class="form-text">Saved in feedback.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitUnlockRequest">Submit Request</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Action Modal Functions
        function openActionModal(recordId, studentId, studentName, occurrence, currentAction) {
            // Populate modal
            const recordInput = document.getElementById('recordId');
            if (recordInput) {
                recordInput.value = recordId || '';
            }
            document.getElementById('studentId').textContent = studentId;
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('occurrence').textContent =
                (occurrence && occurrence.toLowerCase() !== "null") ? occurrence : "-";

            document.getElementById('actionTaken').value = currentAction || '';

            // Store record ID in save button
            document.getElementById('saveActionBtn').setAttribute('data-record-id', recordId);
        }

        // Save Action Function (sends AJAX to DC_discipline_api.php)
        document.addEventListener('DOMContentLoaded', function () {
            const saveActionBtn = document.getElementById('saveActionBtn');
            const closeActionBtn = document.getElementById('closeActionBtn');
            const unlockModalEl = document.getElementById('unlockModal');
            const submitUnlockBtn = document.getElementById('submitUnlockRequest');

            const unlockModal = unlockModalEl ? new bootstrap.Modal(unlockModalEl) : null;
            const unlockStatusCache = {};

            function setUnlockPendingState(recordId, isPending) {
                if (!recordId || !window.mentorTable) return;
                try {
                    let updated = false;
                    window.mentorTable.rows().every(function () {
                        const d = this.data();
                        if (d && String(d.s_id) === String(recordId)) {
                            d.unlock_pending = !!isPending;
                            this.data(d);
                            updated = true;
                        }
                    });
                    // Avoid redraw here to prevent flicker; cell will refresh on next normal draw.
                } catch (err) {
                    console.warn('Failed to mark unlock pending state:', err);
                }
            }

            function fetchUnlockStatus(recordId) {
                if (!recordId || unlockStatusCache[recordId]) return;
                $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'check_unlock_status',
                        s_id: recordId
                    },
                    success: function (resp) {
                        if (resp && resp.success) {
                            const pending = !!resp.pending;
                            unlockStatusCache[recordId] = pending;
                            setUnlockPendingState(recordId, pending);
                        }
                    },
                    error: function (xhr) {
                        console.warn('Unlock status check failed', xhr.responseText || xhr.statusText);
                    }
                });
            }

            // Expose for DataTable rowCallback scope
            window.fetchUnlockStatus = fetchUnlockStatus;

            function openUnlockModal(recordId, studentName) {
                if (!unlockModal) return;
                document.getElementById('unlockRecordId').value = recordId || '';
                document.getElementById('unlockStudentName').textContent = studentName || '-';
                document.getElementById('unlockReason').value = '';
                unlockModal.show();
            }

            // Expose for handlers outside this scope
            window.openUnlockModal = openUnlockModal;

            if (submitUnlockBtn) {
                submitUnlockBtn.addEventListener('click', function () {
                    const recordId = (document.getElementById('unlockRecordId') || { value: '' }).value.trim();
                    const reason = (document.getElementById('unlockReason') || { value: '' }).value.trim();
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
                            text: 'Please describe why you need the record unlocked.'
                        }).then(() => {
                            const reasonEl = document.getElementById('unlockReason');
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
                            action: 'remark_request_by_mentor',
                            s_id: recordId,
                            scope: 'remark',
                            reason: reason,
                            requested_by: 'mentor'
                        },
                        success: function (resp) {
                            if (resp && resp.success) {
                                unlockStatusCache[recordId] = true;
                                setUnlockPendingState(recordId, true);
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Request sent',
                                    text: resp.message || 'Unlock request submitted.'
                                });
                                if (unlockModal) unlockModal.hide();
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Request failed',
                                    text: (resp && resp.message) ? resp.message : 'Unable to submit unlock request.'
                                });
                            }
                        },
                        error: function (xhr) {
                            let message = 'Unable to submit unlock request. Please try again.';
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
            }

            // Attach Close Action AJAX handler
            if (closeActionBtn) {
                closeActionBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    var recordField = document.getElementById('recordId');
                    var recordId = recordField ? recordField.value.trim() : '';
                    if (!recordId) {
                        Swal.fire({
                            icon: 'error',
                            title: 'No record selected',
                            text: 'Could not determine the record to close.'
                        });
                        return;
                    }

                    // Read action taken from textarea so we can require it before closing
                    var actionTaken = (document.getElementById('actionTaken') || {
                        value: ''
                    }).value.trim();

                    // Enforce non-empty Action Taken: do not allow closing with an empty form
                    if (!actionTaken) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Action Required',
                            text: 'Please enter the Action Taken before closing this record.'
                        }).then(function () {
                            var ta = document.getElementById('actionTaken');
                            if (ta) ta.focus();
                        });
                        return;
                    }

                    Swal.fire({
                        title: 'Confirm Close',
                        text: 'Are you sure you want to close this record?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Close it',
                        cancelButtonText: 'Cancel'
                    }).then(function (result) {
                        if (!result.isConfirmed) return;

                        Swal.fire({
                            title: 'Closing...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });

                        var today = new Date().toISOString().split('T')[0];

                        // Helper: update table row in-place. Accepts optional closerName to display "Closed by <name>".
                        function updateRowAfterClose(closerName) {
                            try {
                                if (window.mentorTable) {
                                    var table = window.mentorTable;
                                    var found = false;
                                    table.rows().every(function () {
                                        var d = this.data();
                                        if (d && String(d.s_id) === String(recordId)) {
                                            if (actionTaken) {
                                                d.action_taken = actionTaken;
                                                d.has_remark = 1;
                                            }
                                            if (closerName) {
                                                d.status_label = 'Closed by ' + closerName;
                                            } else {
                                                d.status_label = 'Closed';
                                            }
                                            d.status_lower = 'closed';
                                            // store closer for future use
                                            d.closed_by = closerName || null;
                                            this.data(d);
                                            found = true;
                                        }
                                    });
                                    if (found) table.draw(false);
                                }
                            } catch (err) {
                                // ignore and fallback to reload
                                if (window.mentorTable && typeof window.mentorTable.ajax ===
                                    'object') {
                                    window.mentorTable.ajax.reload(null, false);
                                }
                            }
                        }

                        // perform close (actual API call)
                        function performClose() {
                            $.ajax({
                                url: 'DC_discipline_api.php',
                                method: 'POST',
                                dataType: 'json',
                                data: {
                                    action: 'close_discipline',
                                    s_id: recordId,
                                    close_date: today
                                },
                                success: function (resp) {
                                    if (resp && (resp.status === 'success' || resp
                                        .success)) {
                                        // Determine who closed the record from response if provided
                                        var closerName = null;
                                        if (resp) {
                                            closerName = resp.closed_by || resp
                                                .closed_by_name || resp.closer || resp
                                                    .closer_name || resp.closed_by_user ||
                                                resp.user || resp.username || null;
                                        }
                                        // Fallback to window.currentUserName if the page exposes it
                                        if (!closerName && window.currentUserName)
                                            closerName = window.currentUserName;

                                        // Update UI immediately with closer info if available
                                        updateRowAfterClose(closerName);

                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Closed',
                                            text: resp.message ||
                                                'Record closed successfully',
                                            timer: 1400,
                                            showConfirmButton: false
                                        });
                                        const modal = bootstrap.Modal.getInstance(
                                            document.getElementById('actionModal'));
                                        if (modal) modal.hide();
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: (resp && resp.message) ? resp
                                                .message :
                                                'Unable to close record'
                                        });
                                    }
                                },
                                error: function (xhr) {
                                    let message =
                                        'Unable to close record. Please try again.';
                                    if (xhr.responseJSON && xhr.responseJSON.message)
                                        message = xhr.responseJSON.message;
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: message
                                    });
                                }
                            });
                        }

                        // If user entered an action, save it first, then close. Otherwise just close.
                        if (actionTaken) {
                            $.ajax({
                                url: 'DC_discipline_api.php',
                                method: 'POST',
                                dataType: 'json',
                                data: {
                                    action: 'mentor_remark',
                                    record_id: recordId,
                                    action_taken: actionTaken
                                },
                                success: function (resp) {
                                    if (resp && resp.success) {
                                        // After saving remark, proceed to close
                                        performClose();
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error saving remark',
                                            text: (resp && resp.message) ? resp
                                                .message :
                                                'Unable to save action before closing.'
                                        });
                                    }
                                },
                                error: function (xhr) {
                                    let message =
                                        'Unable to save action before closing. Please try again.';
                                    if (xhr.responseJSON && xhr.responseJSON.message)
                                        message = xhr.responseJSON.message;
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: message
                                    });
                                }
                            });
                        } else {
                            performClose();
                        }
                    });
                });
            }

            if (saveActionBtn) {
                saveActionBtn.addEventListener('click', function () {
                    const recordField = document.getElementById('recordId');
                    let recordId = recordField ? recordField.value.trim() : '';
                    if (!recordId) {
                        recordId = this.getAttribute('data-record-id') || '';
                    }
                    const actionTaken = document.getElementById('actionTaken').value.trim();

                    // Basic client-side validation: ensure recordId exists
                    if (!recordId) {
                        console.error('No record id available to update');
                        Swal.fire({
                            icon: 'error',
                            title: 'No record selected',
                            text: 'Unable to determine which record to update. Please re-open the remark modal and try again.'
                        });
                        return;
                    }

                    if (!actionTaken) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Incomplete Form',
                            text: 'Please fill in action taken.',
                            confirmButtonColor: '#4e73df'
                        });
                        return;
                    }

                    // Show loading
                    Swal.fire({
                        title: 'Saving Action...',
                        html: 'Please wait while we save the action taken.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Send AJAX
                    $.ajax({
                        url: 'DC_discipline_api.php',
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'mentor_remark',
                            record_id: recordId,
                            action_taken: actionTaken
                        },
                        success: function (resp) {
                            if (resp.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Saved',
                                    text: resp.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Try to update the row in-place so the Action column reflects the remark immediately.
                                if (window.mentorTable) {
                                    try {
                                        var table = window.mentorTable;
                                        var found = false;

                                        // Iterate rows and update the matching s_id
                                        table.rows().every(function (rowIdx, tableLoop,
                                            rowLoop) {
                                            var d = this.data();
                                            if (d && String(d.s_id) === String(
                                                recordId)) {
                                                d.action_taken = actionTaken;
                                                d.has_remark = 1;
                                                d.is_remark_timeout = false; // Remarks entered, so no longer timeout
                                                this.data(d);
                                                found = true;
                                            }
                                        });

                                        if (found) {
                                            // Redraw current page without resetting paging
                                            table.draw(false);
                                        } else if (typeof table.ajax === 'object') {
                                            // Fallback: reload from server
                                            table.ajax.reload(null, false);
                                        }
                                    } catch (err) {
                                        // On any error, fallback to full reload
                                        if (window.mentorTable && typeof window.mentorTable
                                            .ajax === 'object') {
                                            window.mentorTable.ajax.reload(null, false);
                                        }
                                    }
                                }

                                // close modal
                                const modal = bootstrap.Modal.getInstance(document
                                    .getElementById('actionModal'));
                                if (modal) modal.hide();
                            } else {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'error',
                                    title: 'Error',
                                    text: resp.message
                                });
                            }
                        },
                        error: function (xhr) {
                            let message = 'Unable to save action. Please try again.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: message
                            });
                        }

                    });
                });
            }
        });
    </script>
    <!-- Mentor DataTable Script -->
    <script>
        (function () {
            let mentorToastShown = false;
            let mentorLastPending = null;

            function escapeHtml(value) {
                return (value || '').replace(/[&<>"']/g, function (match) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    }[match];
                });
            }

            function escapeAttr(value) {
                return escapeHtml(value || '');
            }

            function showMentorPendingToast(count) {
                if (!window.Swal || typeof count !== 'number') {
                    return;
                }
                if (mentorToastShown && mentorLastPending === count) {
                    return;
                }
                mentorToastShown = true;
                mentorLastPending = count;

                const icon = count > 0 ? 'warning' : 'success';
                const title = count > 0 ?
                    count + ' Pending Case' + (count > 1 ? 's' : '') :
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

            function buildActionCell(row) {
                if (!row) {
                    return '-';
                }

               


                // Check if remarks have been entered (either via has_remark flag or by checking action_taken content)
                if (row.has_remark || (row.action_taken && row.action_taken.trim() !== '')) {
                    return '<span class="enteredremark">' + escapeHtml(row.action_taken || '') + '</span>';
                }

                // For occurrences > 3, only HOD should enter remarks
                if (parseInt(row.occurrence || 0) > 3) {
                    return '<button type="button" class="btn btn-sm btn-secondary" disabled title="HOD will enter remarks for this occurrence."><i class="fas fa-user-tie me-1"></i>HOD Only</button>';
                }

                if (row.show_meet_hod) {
                    return '<button type="button" class="btn btn-sm btn-danger" disabled><i class="fas fa-user-tie me-1"></i>Meet HOD</button>';
                }

                // Check if weekly (Saturday) deadline for remark entry has been reached
                if (row.is_remark_timeout) {
                    if (row.unlock_pending) {
                        return '<button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Unlock requested and pending approval."><i class="fas fa-hourglass-half me-1"></i>Requested</button>';
                    }

                    return '<button type="button" class="btn btn-sm btn-outline-primary btn-request-unlock" title="Request to unlock for remark entry."><i class="fas fa-unlock me-1"></i>Request Unlock</button>';
                }

                return '<button type="button" class="btn btn-sm btn-primary btn-remark" data-bs-toggle="modal" data-bs-target="#actionModal"><i class="fas fa-edit me-1"></i>Remark</button>';
            }

            function buildFileCell(filePath) {
                if (!filePath) {
                    return '----';
                }
                return '<button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#fileModal" data-file="' +
                    escapeAttr(filePath) + '"><i class="fa-solid fa-eye"></i></button>';
            }

            document.addEventListener('DOMContentLoaded', function () {
                const $table = $('#reportTablementor');
                window.mentorTable = $table.DataTable({
                    processing: false,
                    serverSide: true,
                    deferRender: true,
                    autoWidth: false,
                    responsive: false,
                    scrollX: true,
                    ajax: function (data, callback) {
                        $.ajax({
                            url: 'DC_discipline_api.php',
                            type: 'POST',
                            dataType: 'json',
                            data: $.extend({}, data, { action: 'mentor_list' })
                        }).always(function () {
                            $('#reportTablementor_processing').hide();
                        }).done(function (json) {
                           //console.log("💥💥💥💥" ,json);   
                            if (!json) {
                                window.mentorPendingCount = 0;
                                callback({ data: [], recordsTotal: 0, recordsFiltered: 0, draw: data.draw });
                                return;
                            }
                            if (json.success === false) {
                                const message = json.message || 'Unable to load mentor records.';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Load failed',
                                    text: message
                                });
                                window.mentorPendingCount = 0;
                                callback({ data: [], recordsTotal: 0, recordsFiltered: 0, draw: data.draw });
                                return;
                            }

                            window.mentorPendingCount = (typeof json.pendingCount === 'number') ? json.pendingCount : 0;
                            callback(json);
                        }).fail(function (xhr) {
                            console.error('Mentor list request failed:', xhr.responseText || xhr.statusText);
                            window.mentorPendingCount = 0;
                            callback({ data: [], recordsTotal: 0, recordsFiltered: 0, draw: data.draw });
                        });
                    },
                    columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row, meta) {
                            const index = Number(meta.row) + 1 + Number(meta.settings._iDisplayStart);
                            return index;
                        }
                    },
                    {
                        data: 'sreg_no',
                        defaultContent: '-'
                    },
                    {
                        data: 's_name',
                        defaultContent: '-'
                    },
                    {
                        data: 'year',
                        defaultContent: '-'
                    },
                    {
                        data: 'occurrence',
                        defaultContent: '-'
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            if (type !== 'display') {
                                return row.issue_name || '';
                            }

                            // Combine issue_name + timing_name + remarks
                            var issueDetails = '';
                            if (row.issue_name) issueDetails += row.issue_name;
                            if (row.timing_name || row.remarks) {
                                issueDetails += '<br>';
                                if (row.timing_name) issueDetails +=
                                    '<strong>Time:</strong> ' + row.timing_name + '<br>';
                                if (row.remarks) issueDetails +=
                                    '<strong>Place:</strong> ' + row.remarks;
                            }
                            return issueDetails || '';
                        },
                        defaultContent: '-'
                    },

                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            if (type !== 'display') {
                                return row && row.action_taken ? row.action_taken : '';
                            }
                            return buildActionCell(row);
                        }
                    },
                    {
                        data: 'file_url',
                        orderable: false,
                        searchable: false,
                        render: function (data, type) {
                            if (type !== 'display') {
                                return data || '';
                            }
                            return buildFileCell(data);
                        }
                    },
                    {
                        data: 'entry_date',
                        defaultContent: '----'
                    },
                    {
                        data: 'entry_time',
                        defaultContent: '----',
                        render: function (data, type) {
                            if (type !== 'display') return data || '';
                            if (!data) return '----';
                            const t = String(data).trim();
                            return t.length >= 5 ? t.substring(0, 5) : t;
                        }
                    },
                    {
                        data: 'status_label',
                        render: function (data, type, row) {
                            if (type !== 'display') {
                                return row && row.status ? row.status : '';
                            }
                            const statusColors = {
                                    'pending': 'text-danger fw-bold',
                                    'rejected': 'text-danger fw-bold',
                                    'closed': 'text-success fw-bold',
                                    'locked': 'text-warning fw-bold' // Example for future use
                                };

                            const cls = (row && statusColors[row.status_lower]) ? 
                                        statusColors[row.status_lower] : 'text-secondary';
                                         // dc unlock rejection show
                if (row.status.toLowerCase() == 'rejected') {
                    let displayHtml = '<div class="rejection-container">';
                    displayHtml += '<span class="text-danger fw-bold" title="Reason for rejection">' + 
                           escapeHtml(row.rejection_feedback) + '</span>';
                           return displayHtml;
                   }else{
                            return '<span class="' + cls + '">' + escapeHtml(data || '') +
                                '</span>';
}
                        }
                    }
                    ],
                    order: [],
                    lengthMenu: [
                        [10, 20, 50, 100],
                        [10, 20, 50, 100]
                    ],
                    pageLength: 10,
                    language: {
                        lengthMenu: 'Show _MENU_ entries per page',
                        zeroRecords: 'No matching records found',
                        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                        infoEmpty: 'No entries available',
                        infoFiltered: '(filtered from _MAX_ total entries)',
                        processing: 'Loading records...'
                    },
                    rowCallback: function (row, data) {
                        $(row).removeClass('table-warning table-danger');
                        if (data && data.row_class) {
                            $(row).addClass(data.row_class);
                        }
                        if (data && data.s_id) {
                            $(row).attr('id', 'row-' + data.s_id);
                            if (data.is_remark_timeout) {
                                fetchUnlockStatus(data.s_id);
                            }
                        }
                    },
                    drawCallback: function () {
                        const api = this.api();
                        const pendingCount = (typeof window.mentorPendingCount === 'number') ? window.mentorPendingCount : 0;

                        showMentorPendingToast(pendingCount);
                    },
                    initComplete: function () {
                        $('#reportTablementor_processing').hide();
                    }

                });
                // Auto-reload disabled: load data once per page visit.

                // Ensure table layout correct when tabs are shown or window is resized
                function debounce(fn, ms) {
                    let timer;
                    return function () {
                        const ctx = this, args = arguments;
                        clearTimeout(timer);
                        timer = setTimeout(function () {
                            fn.apply(ctx, args);
                        }, ms);
                    };
                }

                // Table resize adjustments disabled to avoid flicker.

                $('#reportTablementor').on('click', '.btn-remark', function () {
                    const rowData = window.mentorTable.row($(this).closest('tr')).data();
                    if (!rowData) {
                        return;
                    }
                    openActionModal(
                        rowData.s_id,
                        rowData.sreg_no,
                        rowData.s_name,
                        rowData.occurrence !== null && rowData.occurrence !== undefined ? String(
                            rowData.occurrence) : '',
                        rowData.action_taken || ''
                    );
                });

                $('#reportTablementor').on('click', '.btn-request-unlock', function () {
                    const rowData = window.mentorTable.row($(this).closest('tr')).data();
                    if (!rowData || !rowData.s_id) {
                        return;
                    }
                    openUnlockModal(rowData.s_id, rowData.s_name || rowData.sreg_no || 'Student');
                });
            });
        })();
    </script>

</body>

</html>