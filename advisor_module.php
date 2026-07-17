<?php
include 'db_helpers.php';   // ← Add this line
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
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        #reportTable th {
            text-align: center;
            vertical-align: middle;
            font-weight: 600;
            padding: 12px 8px;
        }

        #reportTable td {
            padding: 10px 8px;
            vertical-align: middle;
        }

        #reportTable tbody tr {
            transition: background-color 0.2s ease;
        }

        #reportTable tbody tr:hover {
            background-color: rgba(74, 175, 80, 0.05);
        }

        #reportTable tbody tr.pending-row {
            background-color: #ffebee;
        }

        #reportTable tbody tr.pending-row:hover {
            background-color: #ffcdd2;
        }

        #reportTable td:nth-child(1),
        #reportTable td:nth-child(4),
        #reportTable td:nth-child(7),
        #reportTable td:nth-child(11) {
            text-align: center;
        }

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
        }

        /* Certificate Preview Modal */
        .certificate-preview img,
        .certificate-preview iframe {
            width: 100%;
            height: 600px;
            border: 1px solid #ddd;
            border-radius: 5px;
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

            .modal.show {
                z-index: 1055;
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

            .certificate-preview img,
            .certificate-preview iframe {
                height: 300px;
            }
        }

        .container-fluid {
            padding: 20px;
        }

        .loader-container {
            position: fixed;
            left: var(--sidebar-width);
            right: 0;
            top: var(--topbar-height);
            bottom: var(--footer-height);
            background: rgba(255, 255, 255, 0.95);
            display: flex;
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

        .eye-icon {
            background-color: #14c4f0ff;
            /* Light blue background */
            color: black;
            /* White icon color */
            border: 2px solid white;
            /* White outline */
            border-radius: 30%;
            /* Circle shape */
            padding: 4px;
            /* Space around the icon */
            font-size: 18px;
            /* Adjust size */
        }

        @media (max-width: 576px) {

            #reportTable {
                display: block;
            }

            #reportTable thead,
            #reportTable tbody {
                display: table;
                width: 100%;
            }

            #reportTable td,
            #reportTable th {
                white-space: nowrap !important;
                word-break: normal !important;
                padding: 0.35rem 0.4rem !important;
                font-size: 12px !important;
                vertical-align: middle;
            }

            /* Allow Action Taken to wrap on mobile for readability */
            #reportTable td:nth-child(6) {
                white-space: normal !important;
                overflow: visible;
                text-overflow: clip;
                max-width: 220px;
            }

            /* Keep buttons/icons on one line */
            .btn {
                padding: 0.2rem 0.45rem;
                font-size: 0.75rem;
                white-space: nowrap;
            }

            #reportTable thead th {
                font-size: 11px !important;
            }

            .badge {
                font-size: 10px;
                padding: 0.3em 0.45em;
            }

            /* Column widths for advisor report table */
            #reportTable {
                width: max-content;
            }

            #reportTable th:nth-child(1),
            #reportTable td:nth-child(1) {
                min-width: 50px;
            }

            #reportTable th:nth-child(2),
            #reportTable td:nth-child(2) {
                min-width: 140px;
            }

            #reportTable th:nth-child(3),
            #reportTable td:nth-child(3) {
                min-width: 160px;
            }

            #reportTable th:nth-child(4),
            #reportTable td:nth-child(4) {
                min-width: 100px;
            }

            #reportTable th:nth-child(5),
            #reportTable td:nth-child(5) {
                min-width: 200px;
            }

            #reportTable th:nth-child(6),
            #reportTable td:nth-child(6) {
                min-width: 260px;
            }

            #reportTable th:nth-child(7),
            #reportTable td:nth-child(7) {
                min-width: 80px;
            }

            #reportTable th:nth-child(8),
            #reportTable td:nth-child(8) {
                min-width: 140px;
            }

            #reportTable th:nth-child(9),
            #reportTable td:nth-child(9) {
                min-width: 120px;
            }

            #reportTable th:nth-child(10),
            #reportTable td:nth-child(10) {
                min-width: 120px;
            }

            #reportTable th:nth-child(11),
            #reportTable td:nth-child(11) {
                min-width: 100px;
            }
        }

        /* Discipline tab styles */
        .nav-tabs .nav-link.tab-discipline {
            color: #ff0b0b;
            background: transparent;
        }

        .nav-tabs .nav-link.tab-discipline.active {
            color: #fff !important;
            background: linear-gradient(135deg, #e6e20f, #ff0b0b) !important;
            border-color: transparent !important;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <?php include 'topbar.php'; ?>
    <!-- Main Content -->
    <div class="content">

        <div class="loader-container" id="loaderContainer">
            <div class="loader"></div>
        </div>

        <!-- Breadcrumb -->
        <div class="breadcrumb-area custom-gradient">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" style="color:grey;">WELCOME</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Advisor</li>
                </ol>
            </nav>
        </div>

        <!-- Content Area -->
        <div class="container-fluid">
            <div class="custom-tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link tab-discipline active" id="discipline-records-tab" data-bs-toggle="tab"
                            href="#discipline-records" role="tab" aria-controls="discipline-records"
                            aria-selected="true">
                            <i class="fas fa-user-shield me-2"></i> Discipline Records
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" id="search-tab" href="#searchStudent" role="tab"
                            aria-selected="false">
                            <span class="hidden-xs-down" style="font-size: 0.9em;"><i class="fa-brands fa-searchengin"></i>
                                Search Student</span>
                        </a>
                    </li>
                </ul>

            </div>

            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="discipline-records" role="tabpanel"
                    aria-labelledby="discipline-records-tab">


                    <!-- Dashboard Cards -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="card shadow text-center p-3" style="border-left: 20px solid #175f05ff;">
                                <h6 class="fw-bold text-secondary mb-1">Total Strength</h6>
                                <h3 class="fw-bold text-dark mb-0" id="advTotalStrength">-</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow text-center p-3" style="border-left: 20px solid #ba2f2fff;">
                                <h6 class="fw-bold text-secondary mb-1">Today's Count</h6>
                                <h3 class="fw-bold text-dark mb-0" id="advTodayCount">-</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow text-center p-3" style="border-left: 20px solid #100ce9ff;">
                                <h6 class="fw-bold text-secondary mb-1">Pending Cases</h6>
                                <h3 class="fw-bold text-dark mb-0" id="advPendingCount">-</h3>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3 mb-3 flex-wrap gap-2">

                        <div class="d-flex align-items-center gap-3 mt-2 mb-2 flex-wrap">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-semibold">From:</span>
                                <input type="date" id="filterFromDate" class="form-control" style="width:220px;">
                                <span class="fw-semibold ms-2">To:</span>
                                <input type="date" id="filterToDate" class="form-control" style="width:220px;">
                                <button id="filterApplyBtn" class="btn btn-primary px-3 py-2"><i
                                        class="bi bi-funnel me-1"></i>Apply</button>
                                <button id="filterResetBtn" class="btn btn-secondary px-3 py-2"><i
                                        class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                            </div>
                            <!-- Removed info banner by request -->
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap"></div>

                        <button class="btn btn-outline-primary ms-auto" data-bs-toggle="modal"
                            data-bs-target="#downloadModal">
                            <i class="fas fa-download me-1"></i> Download Report
                        </button>
                    </div>

                    <!-- Inline Date Filter (From / To / Apply / Reset) -->


                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="reportTable">

                            <!-- Explicit column widths to keep layout stable when exporting/printing -->
                            <thead class="gradient-header text-white bg-dark">
                                <tr>
                                    <th style="width:4%; text-align:center;">S.No</th>
                                    <th style="width:11%; text-align:center;">Register number</th>
                                    <th style="width:14%; text-align:center;">Name</th>
                                    <th style="width:8%; text-align:center;">Occurrence</th>
                                    <th style="width:15%; text-align:center;">Reason</th>
                                    <th style="width:20%; text-align:center;">Action Taken</th>
                                    <th style="width:6%; text-align:center;">Proof</th>
                                    <th style="width:10%; text-align:center;">Mentor Name</th>
                                    <th style="width:9%; text-align:center;">Entry Date</th>
                                    <th style="width:7%; text-align:center;">Entry Time</th>
                                    <th style="width:9%; text-align:center;">Closing Date</th>
                                    <th style="width:8%; text-align:center;">Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="searchStudent" role="tabpanel" aria-labelledby="search-tab">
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


                                <div class="container-fluid mb-4">
                                    <div class="table-responsive">
                                        <table id="detailsTable"
                                            class="table table-hover table-bordered table-striped w-100 text-center">
                                            <thead class="gradient-header">
                                                <tr>
                                                    <th>Serial No</th>
                                                    <th>Student Name</th>
                                                    <th>Entry Date</th>
                                                    <th>Entry Time</th>
                                                    <th>Issue</th>
                                                    <th>Occurrence</th>
                                                    <th>Close Date</th>
                                                    <th>Action Taken</th>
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
                </div>
            </div>
        </div>

        <!-- Image/PDF Viewer Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Letter Proof</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="" id="proofImage" class="img-fluid" alt="Letter Proof Image">
                        <iframe id="proofPdf" src=""
                            style="display:none; width:100%; height:600px; border:1px solid #ddd; border-radius:5px;"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-footer">
        </div>
        </form>
    </div>
    </div>
    </div>

    <!-- Report Download Modal -->
    <div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="downloadModalLabel"><i class="fas fa-calendar-alt me-2"></i>Generate
                        Report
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
                        <button class="btn btn-outline-success" onclick="generateRangeReport('csv')"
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

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var imageModal = document.getElementById('imageModal');
            if (!imageModal) return;
            imageModal.addEventListener('show.bs.modal', function(event) {
                var trigger = event.relatedTarget;
                var url = trigger ? trigger.getAttribute('data-image-url') : '';
                var img = document.getElementById('proofImage');
                var pdf = document.getElementById('proofPdf');
                if (!url) return;
                var lower = url.toLowerCase();
                var isImage = /(\.png|\.jpg|\.jpeg|\.gif|\.webp|\.bmp)(\?.*)?$/.test(lower);
                var isPdf = /\.pdf(\?.*)?$/.test(lower);
                if (isImage) {
                    if (pdf) {
                        pdf.style.display = 'none';
                        pdf.removeAttribute('src');
                    }
                    if (img) {
                        img.style.display = 'block';
                        img.setAttribute('src', url);
                    }
                } else {
                    if (img) {
                        img.style.display = 'none';
                        img.removeAttribute('src');
                    }
                    if (pdf) {
                        pdf.style.display = 'block';
                        pdf.setAttribute('src', url);
                    }
                }
            });
            imageModal.addEventListener('hidden.bs.modal', function() {
                var img = document.getElementById('proofImage');
                var pdf = document.getElementById('proofPdf');
                if (img) {
                    img.removeAttribute('src');
                    img.style.display = 'block';
                }
                if (pdf) {
                    pdf.removeAttribute('src');
                    pdf.style.display = 'none';
                }
            });
        });
    </script>

    <!-- Script for DataTable and report functions -->
    <script>
        let reportTable;
        $(document).ready(function() {
            $.getJSON('DC_discipline_api.php', {
                    action: 'get_dashboard_stats'
                })
                .done(function(resp) {
                    if (resp && resp.success && resp.data) {
                        $('#advTotalStrength').text(resp.data.totalStrength ?? '-');
                        $('#advTodayCount').text(resp.data.todayCount ?? '-');
                        $('#advPendingCount').text(resp.data.pendingCount ?? '-');

                        //alert
                        const pc = Number(resp.data.pendingCount || 0);
                        if (pc > 0 && window.Swal) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'warning',
                                title: pc + ' Pending Case' + (pc > 1 ? 's' : ''),
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true
                            });
                        }
                        //alert ends 
                    }
                });

            // Initialize DataTable
            const table = $('#reportTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 20, 50],
                ordering: true,
                searching: true,
                rowCallback: function(row, data, index) {
                    const statusText = (data && typeof data === 'object' && 'status' in data) ?
                        String(data.status || '') :
                        String((data && data[11]) || '');
                    if (statusText.includes('Pending')) {
                        $(row).addClass('pending-row');
                    }
                },
                ajax: {
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    data: {
                        action: "get_default_advisor_data"
                    },
                    dataSrc: 'data',
                    error: function(xhr, error, thrown) {
                        console.error('DataTables AJAX Error:', error, thrown);
                        console.log('Raw XHR Response Status:', xhr.status);
                        console.log('Raw XHR Response Text (Check for non-JSON content):', xhr
                            .responseText);
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Failed to load advisor data. See console for details.'
                            });
                        }
                    },
                    success: function(json) {
                        console.log('DataTables AJAX Success. Received JSON:', json);
                        try {
                            if (json && Array.isArray(json.data) && json.data.length > 0) {

                                if ($('#reportTable').DataTable().rows().count() === 0) {
                                    const dt = $('#reportTable').DataTable();
                                    dt.clear();
                                    dt.rows.add(json.data);
                                    dt.draw();
                                }
                            }
                        } catch (e) {
                            console.warn('Fallback populate failed:', e);
                        }
                    }

                },
                createdRow: function(row, data) {
                    // Apply row class only for high severity (occurrence > 6)
                    const occ = parseInt(data && data.occurrence ? data.occurrence : 0, 10) || 0;
                    if (occ > 6) {
                        $(row).addClass('table-danger');
                    }
                },
                columns: [{
                        data: null
                    },
                    {
                        data: 'sreg_no'
                    },
                    {
                        data: 's_name'
                    },
                    {
                        data: 'occurrence'
                    },
                    {
                        data: 'issue_name',
                        render: function(data, type, row) {
                            let reason = data || '';
                            if (row.reason) {
                                reason += `<br><strong>Reason: </strong>${row.reason}`;
                            }
                            if (row && row.remarks != null && (row.timing_name != null || row
                                    .t_id != null)) {
                                reason += `
                <br><strong>Time: </strong>${row.timing_name || row.t_id}   
                <br><strong>Remarks: </strong>${row.remarks}`;
                            }
                            return reason || '-';
                        }
                    },
                    {
                        data: 'action_taken',
                        render: function(data, type, row, meta) {
                            const hasAction = data && String(data).trim() !== '';
                            if (!hasAction) return '';
                            const safeText = $('<div>').text(data).html();
                            const actor = row.action_by ? $('<div>').text(row.action_by).html() :
                                '';
                            return `<span class="action-text" ${actor ? `data-action-by="${actor}"` : ''}>${safeText}${actor ? ` (${actor})` : ''}</span>`;
                        }
                    },
                    {
                        data: 'file_upload',
                        render: function(data) {
                            // If there's no uploaded file, show a disabled/greyed-out icon with a tooltip
                            if (!data || data === null || data === undefined || data === '') {
                                return `<i class='fa fa-eye-slash text-muted' title='No proof available'></i>`;
                            }
                            // Normalize path: if backend already returns a path (starts with uploads/, / or http), use it as-is
                            let imageUrl = '';
                            if (typeof data === 'string' && (data.startsWith('discipline/normal_records/') || data
                                    .startsWith('/') || data.startsWith('http'))) {
                                imageUrl = data;
                            } else {
                                imageUrl = `discipline/normal_records/${data}`;
                            }
                            return `
                        <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-image-url="${imageUrl}">
                            <i class='fa fa-eye eye-icon' title='View proof'></i>
                        </a>`;
                        }
                    },
                    {
                        data: 'mentor'
                    },
                    {
                        data: 'entry_date',
                        render: function(data) {
                            if (!data || data === null || data === undefined || data === '')
                                return '----';
                            // Expecting entry_date in YYYY-MM-DD or a SQL datetime; try creating a Date
                            const d = new Date(data);
                            if (!isNaN(d.getTime())) {
                                const dd = String(d.getDate()).padStart(2, '0');
                                const mm = String(d.getMonth() + 1).padStart(2, '0');
                                const yyyy = d.getFullYear();
                                return `${dd}/${mm}/${yyyy}`;
                            }
                            return data;
                        }
                    },
                    {
                        data: 'entry_time',
                        render: function(data) {
                            if (!data || data === null || data === undefined || data === '') return '----';
                            const t = String(data).trim();
                            return t.length >= 5 ? t.substring(0, 5) : t;
                        }
                    },
                    {
                        data: 'close_date',
                        render: function (data, type, row) {
                            if (type !== 'display') return data || '';
                            const status = (row && row.status) ? String(row.status).toLowerCase() : '';
                            if (status !== 'closed') return '----';
                            return data || '----';
                        }
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            const badge = data === 'Closed' ? 'bg-success' : 'bg-warning';
                            return `<span class='badge ${badge}'>${data}</span>`;
                        }
                    }
                ],
                columnDefs: [{
                        targets: 0,
                        orderable: false
                    },
                    {
                        targets: 11,
                        orderDataType: 'status-sort'
                    }
                ],
                order: [
                    [11, 'asc']
                ]
            });

            window.reportTable = table;
            let currentAdvisorFilter = null;

            function initializeAdvisorDateFilter() {
                const today = new Date().toISOString().split('T')[0];
                $('#filterFromDate').val(today);
                $('#filterToDate').val(today);
                $('#filterFromDate').attr('max', today);
                $('#filterToDate').attr('max', today);
            }

            function applyAdvisorFilter(fromDate, toDate) {
                fromDate = fromDate || $('#filterFromDate').val();
                toDate = toDate || $('#filterToDate').val();

                const from = new Date(fromDate);
                from.setHours(0, 0, 0, 0);
                const to = new Date(toDate);
                to.setHours(23, 59, 59, 999);

                if (window.advisorDateFilter) {
                    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search.filter(fn => fn !== window
                        .advisorDateFilter);
                }
                window.advisorDateFilter = function(settings, data) {
                    if (settings.nTable.id !== 'reportTable') return true;
                    const entryDateStr = data[8];
                    const closeDateStr = data[10];
                    const dateStr = (entryDateStr && entryDateStr !== '-') ? entryDateStr : closeDateStr;
                    if (!dateStr || dateStr === '-') return false;
                    const parts = dateStr.split('/');
                    if (parts.length !== 3) return false;
                    const d = new Date(parts[2], parts[1] - 1, parts[0]);
                    return d >= from && d <= to;
                };
                $.fn.dataTable.ext.search.push(window.advisorDateFilter);
                table.draw();


            }
            // init defaults and set as today
            initializeAdvisorDateFilter();
            (function setDefaultAdvisorFilter() {
                const todayStr = new Date().toISOString().split('T')[0];
                currentAdvisorFilter = {
                    from: todayStr,
                    to: todayStr
                };
                applyAdvisorFilter(currentAdvisorFilter.from, currentAdvisorFilter.to);
            })();
            // handlers
            $('#filterApplyBtn').on('click', function() {
                const f = $('#filterFromDate').val();
                const t = $('#filterToDate').val();
                if (!f || !t) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Dates',
                        text: 'Please select both From and To dates'
                    });
                    return;
                }
                if (new Date(t) < new Date(f)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Invalid Date Range',
                        text: 'To Date must be after From Date'
                    });
                    return;
                }
                currentAdvisorFilter = {
                    from: f,
                    to: t
                };
                applyAdvisorFilter(f, t);
            });
            $('#filterResetBtn').on('click', function() {
                initializeAdvisorDateFilter();
                const todayStr = new Date().toISOString().split('T')[0];
                currentAdvisorFilter = {
                    from: todayStr,
                    to: todayStr
                };
                applyAdvisorFilter(currentAdvisorFilter.from, currentAdvisorFilter.to);
            });

            // Hide the page loader when DataTables completes its ajax request
            table.on('xhr.dt', function(e, settings, json, xhr) {
                const loader = document.getElementById('loaderContainer');
                if (loader) loader.classList.add('hide');

                if (json && json.success === false) {
                    console.error('API error while loading advisor data:', json.message || json.error ||
                        json);
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Data load error',
                            text: (json.message || json.error) ||
                                'Failed to load advisor data from server.'
                        });
                    }
                }
            });


            $.fn.dataTable.ext.order['status-sort'] = function(settings, colIndex) {

                return this.api().column(colIndex, {
                    order: 'index'
                }).nodes().map(function(td) {
                    const txt = $(td).text().trim().toLowerCase();
                    return txt === 'closed' ? 2 : 1;
                });
            };

            // Serial number update
            table.on('order.dt search.dt', function() {
                table.column(0, {
                        search: 'applied',
                        order: 'applied'
                    })
                    .nodes()
                    .each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
            }).draw();

            // Image modal setup
            $('#imageModal').on('show.bs.modal', function(e) {
                const imageUrl = $(e.relatedTarget).attr('data-image-url') || '';
                const $img = $(this).find('#proofImage');
                if (imageUrl && imageUrl !== 'discipline/normal_records/undefined' && imageUrl !== 'discipline/normal_records/null') {
                    $img.attr('src', imageUrl).show();
                } else {
                    $img.attr('src', '').hide();
                }
            }).on('hidden.bs.modal', function() {
                const $img = $(this).find('#proofImage');
                $img.attr('src', '').show();
            });

            let currentActionRow = null;

            // Open Action Modal when Remark button clicked
            $(document).on('click', '.open-action-modal', function() {
                const $btn = $(this);
                const row = table.row($btn.closest('tr'));
                if (!row.node()) {
                    const sid = $btn.attr('data-id');
                    table.rows().every(function(idx) {
                        const d = this.data();
                        if (String(d.s_id) === String(sid)) {
                            currentActionRow = this;
                        }
                    });
                } else {
                    currentActionRow = row;
                }

                const rowData = currentActionRow && currentActionRow.data ? currentActionRow.data() :
                    null;
                $('#recordIdInput').val(rowData ? (rowData.s_id || '') : '');
                $('#studentId').text(rowData ? (rowData.sreg_no || '-') : '-');
                $('#studentName').text(rowData ? (rowData.s_name || '-') : '-');
                $('#occurrenceCount').text(rowData ? (rowData.occurrence || '-') : '-');
                $('#actionTakenText').val('');

                $('#actionModal').modal('show');
            });

            $('#actionForm').on('submit', function(e) {
                e.preventDefault();
                const actionTaken = $('#actionTakenText').val().trim();
                const id = $('#recordIdInput').val();

                if (!actionTaken) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Empty Remark',
                        text: 'Please enter a remark before saving.'
                    });
                    return;
                }

                $.ajax({
                    url: 'DC_discipline_api.php?action=save_action',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        id: $('#recordIdInput').val(),
                        action_taken: actionTaken
                    }),
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success) {
                            const modalEl = document.getElementById('actionModal');
                            const modalInstance = bootstrap.Modal.getInstance(modalEl);
                            if (modalInstance) modalInstance.hide();

                            if (currentActionRow && currentActionRow.data) {
                                const d = currentActionRow.data();
                                d.action_taken = actionTaken;
                                d.action_by = 'Advisor';
                                currentActionRow.data(d);
                                table.draw(false);
                            } else if (window.reportTable && typeof window.reportTable
                                .ajax === 'function') {
                                window.reportTable.ajax.reload(null, false);
                            }

                            const sid = $('#recordIdInput').val();
                            const $btn = $(`[data-id="${sid}"]`);
                            if ($btn.length) {
                                $btn.closest('td').html(
                                    `<span class="action-text" data-action-by="Advisor">${$('<div>').text(actionTaken).html()} (Advisor)</span>`
                                );
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Remark Saved',
                                timer: 1800,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Save Failed',
                                text: response && response.error ? response.error : 'Unknown error',
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Server error while saving remark.'
                        });
                    }
                });

            });
        });

        // Report generation functions
        // Report generation functions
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
            if (new Date(fromDate) > new Date(toDate)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Date Range',
                    text: 'From date cannot be greater than To date.'
                });
                return;
            }

            const from = new Date(fromDate);
            const to = new Date(toDate);
            to.setHours(23, 59, 59, 999);
            const fileName = `Action_Taken_Report_${fromDate}_to_${toDate}.${format === 'pdf' ? 'pdf' : 'csv'}`;

            // Fetch complete dataset for the chosen range
            $.ajax({
                url: 'DC_discipline_api.php',
                method: 'GET',
                dataType: 'json',
                data: {
                    action: 'get_advisor_data_by_date',
                    start_date: fromDate,
                    end_date: toDate
                }
            }).done(function(resp) {
                if (!resp || resp.success === false) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error',
                        text: (resp && (resp.message || resp.error)) || 'Failed to fetch data for export.'
                    });
                    return;
                }
                const rows = Array.isArray(resp.data) ? resp.data : [];
                if (rows.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Data Found',
                        text: '⚠ No records available for the selected date range.'
                    });
                    return;
                }
                if (format === 'pdf') {
                    exportPDFWithData(rows, from, to, fileName);
                } else {
                    exportCSVWithData(rows, from, to, fileName);
                }
            }).fail(function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Unable to fetch data for export.'
                });
            });
        }
        // Single CSV export function with SweetAlert
        function exportCSVWithData(rows, from, to, fileName) {
            const fmtDate = d => d.toLocaleDateString('en-GB');

            // Import SheetJS library if not already loaded
            if (typeof XLSX === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js';
                document.head.appendChild(script);
                script.onload = () => exportCSVWithData(rows, from, to, fileName);
                return;
            }

            const header = [
                'S.No',
                'Register number',
                'Name',
                'Dept',
                'Year',
                'Entry Date',
                'Entry Time',
                'Reason',
                'Occurrence',
                'Status',
                'Closing Date',
            ];

            const data = [];
            let serialNo = 0;

            rows.forEach(r => {
                serialNo++;
                const entry = r.entry_date ? new Date(r.entry_date) : null;
                const entryDisp = entry && !isNaN(entry) ?
                    `${String(entry.getDate()).padStart(2, '0')}/${String(entry.getMonth() + 1).padStart(2, '0')}/${entry.getFullYear()}` :
                    '----';

                const entryTimeDisp = (r.entry_time && String(r.entry_time).trim() !== '') ?
                    String(r.entry_time).trim().substring(0, 5) :
                    '----';

                // Format closing date only for closed records
                let closingDisp = '---';
                if (String(r.status || '').toLowerCase() === 'closed' && r.close_date && r.close_date !== 'not closed') {
                    const closeDate = new Date(r.close_date);
                    if (!isNaN(closeDate)) {
                        closingDisp = `${String(closeDate.getDate()).padStart(2, '0')}/${String(closeDate.getMonth() + 1).padStart(2, '0')}/${closeDate.getFullYear()}`;
                    } else {
                        closingDisp = r.close_date;
                    }
                }

                let reasonTxt = "";
                if (r.issue_name)
                    reasonTxt += r.issue_name;

                if (r.reason)
                    reasonTxt += (reasonTxt ? ' | Reason: ' : 'Reason: ') + r.reason;

                let timeValue = "";
                if (r.timing_name && r.timing_name.trim() !== "") {
                    timeValue = r.timing_name;
                } else if (r.t_id && r.t_id.trim() !== "") {
                    timeValue = r.t_id;
                } else if (r.remarks && /(\d{1,2}[:.]\d{2}\s?(AM|PM)?)/i.test(r.remarks)) {
                    timeValue = r.remarks.match(/(\d{1,2}[:.]\d{2}\s?(AM|PM)?)/i)[0];
                }

                if (timeValue !== "") {
                    reasonTxt += (reasonTxt ? ' | Time: ' : 'Time: ') + timeValue;
                }

                if (r.remarks)
                    reasonTxt += (reasonTxt ? ' | Remarks: ' : 'Remarks: ') + r.remarks;

                const row = [
                    serialNo,
                    r.sreg_no || '',
                    r.s_name || '',
                    r.dept || '',
                    r.year || '',
                    entryDisp,
                    entryTimeDisp,
                    reasonTxt,
                    r.occurrence != null ? r.occurrence : '',
                    r.status || 'Pending',
                    closingDisp,
                ];

                data.push(row);
            });

            // Create workbook
            const wb = XLSX.utils.book_new();

            // Create worksheet data with title and header
            const wsData = [
                [`Entries Report (${fmtDate(from)} - ${fmtDate(to)})`],
                [], // Empty row
                header,
                ...data
            ];

            const ws = XLSX.utils.aoa_to_sheet(wsData);

            // Set column widths
            ws['!cols'] = [{
                    wch: 6
                }, // S.No
                {
                    wch: 15
                }, // Register number
                {
                    wch: 20
                }, // Name
                {
                    wch: 8
                }, // Dept
                {
                    wch: 6
                }, // Year
                {
                    wch: 12
                }, // Entry Date
                {
                    wch: 10
                }, // Entry Time
                {
                    wch: 50
                }, // Reason (wider)
                {
                    wch: 11
                }, // Occurrence
                {
                    wch: 10
                }, // Status
                {
                    wch: 12
                }, // Closing Date
            ];

            // Style the title row (row 1)
            const titleCell = 'A1';
            if (!ws[titleCell]) ws[titleCell] = {};
            ws[titleCell].s = {
                font: {
                    bold: true,
                    sz: 14
                },
                alignment: {
                    horizontal: 'center'
                }
            };

            // Merge title cells across all columns
            if (!ws['!merges']) ws['!merges'] = [];
            ws['!merges'].push({
                s: {
                    r: 0,
                    c: 0
                },
                e: {
                    r: 0,
                    c: 10
                }
            });

            // Style the header row (row 3)
            const headerRow = 2; // 0-indexed, so row 3 is index 2
            for (let col = 0; col < header.length; col++) {
                const cellRef = XLSX.utils.encode_cell({
                    r: headerRow,
                    c: col
                });
                if (!ws[cellRef]) ws[cellRef] = {};
                ws[cellRef].s = {
                    font: {
                        bold: true,
                        sz: 11
                    },
                    fill: {
                        fgColor: {
                            rgb: "D3D3D3"
                        }
                    },
                    alignment: {
                        horizontal: 'center',
                        vertical: 'center'
                    }
                };
            }

            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Entries Report');

            // Generate Excel file
            const excelFileName = fileName.replace(/\.(csv|xlsx?)$/i, '') + '.xlsx';
            XLSX.writeFile(wb, excelFileName);

            Swal.fire({
                icon: 'success',
                title: 'Excel Downloaded',
                text: `✅ ${rows.length} Records saved as:\n${excelFileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }
        // Fixed PDF export function with SweetAlert
        function exportPDFWithData(rows, from, to, fileName) {
            const {
                jsPDF
            } = window.jspdf;

            const doc = new jsPDF({
                orientation: "landscape",
                unit: "mm",
                format: "a4"
            });

            const formatDate = d => d.toLocaleDateString("en-GB");

            const header = [
                "S.No",
                "Register number",
                "Name",
                "Occurrence",
                "Reason",
                "Action Taken",
                "Mentor Name",
                "Entry Date",
                "Entry Time",
                "Closing Date"
            ];

            const body = [];
            let serial = 1;

            rows.forEach(r => {
                let issueDetails = "";

                if (r.issue_name) issueDetails += r.issue_name;

                if (r.timing_name || r.remarks) {
                    issueDetails += "\n";

                    if (r.timing_name)
                        issueDetails += "Time: " + r.timing_name + "\n";

                    if (r.remarks)
                        issueDetails += "Remarks: " + r.remarks;
                }

                let entryDisp = "----";
                if (r.entry_date) {
                    const d = new Date(r.entry_date);
                    if (!isNaN(d)) entryDisp = formatDate(d);
                }

                const entryTimeDisp = (r.entry_time && String(r.entry_time).trim() !== '') ?
                    String(r.entry_time).trim().substring(0, 5) :
                    "----";

                const closeDisp = (String(r.status || '').toLowerCase() === 'closed') ? (r.close_date || "---") : "---";

                body.push([
                    serial++,
                    r.sreg_no || "",
                    r.s_name || "",
                    r.occurrence || "",
                    issueDetails,
                    r.action_taken || "",
                    r.mentor || "",
                    entryDisp,
                    entryTimeDisp,
                    closeDisp
                ]);
            });

            const pageWidth = doc.internal.pageSize.getWidth();

            // Logo
            try {
                const leftLogo = new Image();
                leftLogo.src = "image/mkce_logo2.jpg";
                doc.addImage(leftLogo, "JPEG", 10, 8, 32, 30);
            } catch (e) {
                console.warn("Left logo failed to load:", e);
            }

            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(0, 0, 0);
            doc.text("M.Kumarasamy College Of Engineering", pageWidth / 2, 18, {
                align: "center"
            });

            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text("Class - Discipline Report", pageWidth / 2, 26, {
                align: "center"
            });

            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text(
                `Action Taken Report (${formatDate(from)} to ${formatDate(to)})`,
                pageWidth / 2,
                33, {
                    align: "center"
                }
            );

            // Table
            doc.autoTable({
                head: [header],
                body,
                startY: 40,
                theme: 'grid',
                styles: {
                    fontSize: 9,
                    cellPadding: 2,
                    overflow: "linebreak",
                    lineWidth: 0.1,
                    textColor: [0, 0, 0],
                    fontStyle: 'bold'
                },
                headStyles: {
                    fillColor: [40, 116, 166],
                    textColor: [0, 0, 0],
                    lineWidth: 0.1,
                    fontStyle: 'bold'
                },
                bodyStyles: {
                    lineWidth: 0.1,
                    textColor: [0, 0, 0],
                    fontStyle: 'bold'
                },
                alternateRowStyles: {
                    fillColor: [248, 248, 248]
                },
                didParseCell: function(data) {
                    if (data.section === 'body' && data.row && data.row.raw) {
                        const occurrence = parseInt(data.row.raw[3], 10);

                        if (!isNaN(occurrence) && occurrence > 6) {
                            // Entire row red
                            Object.values(data.row.cells).forEach(cell => {
                                cell.styles.fillColor = [255, 204, 204];
                                cell.styles.textColor = [0, 0, 0];
                                cell.styles.fontStyle = 'normal';
                            });
                        } else {
                            data.cell.styles.textColor = [0, 0, 0];
                            data.cell.styles.fontStyle = 'normal';
                        }
                    }
                },
                didDrawPage: function() {
                    const pageWidth = doc.internal.pageSize.getWidth();
                    const pageHeight = doc.internal.pageSize.getHeight();
                    const footerY = pageHeight - 10;
                    try {
                        const sigMargin = 10;
                        const sigWidth = 55;
                        const sigY = footerY - 8;
                        doc.setFont('helvetica', 'bold');
                        doc.setFontSize(10);
                        doc.setTextColor(0);
                        // Left: HOD Signature
                        doc.text('HOD Signature', sigMargin, sigY - 3);
                        doc.line(sigMargin, sigY, sigMargin + sigWidth, sigY);
                        // Right: Principal Signature
                        const rightX = pageWidth - sigMargin - sigWidth;
                        doc.text('Principal Signature', rightX, sigY - 3);
                        doc.line(rightX, sigY, rightX + sigWidth, sigY);
                    } catch (e) {
                        /* ignore */
                    }
                }
            });

            // Footer
            doc.setFontSize(10);
            doc.text(`Total Records: ${body.length}`, 10, doc.lastAutoTable.finalY + 10);

            const generated =
                `Generated by KR Connect on: ${new Date().toLocaleDateString("en-GB")} ${new Date().toLocaleTimeString()}`;
            doc.text(
                generated,
                pageWidth - doc.getTextWidth(generated) - 10,
                doc.lastAutoTable.finalY + 10
            );

            doc.save(fileName);

            Swal.fire({
                icon: "success",
                title: "PDF Downloaded",
                text: `✅ ${body.length} Records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });
        }

        // Pre-fill date inputs when the download modal opens
        document.getElementById('downloadModal').addEventListener('shown.bs.modal', function() {
            let selectedFrom = document.getElementById('filterFromDate')?.value || '';
            let selectedTo = document.getElementById('filterToDate')?.value || '';
            if (selectedFrom !== '' && selectedTo !== '') {
                document.getElementById('fromDate').value = selectedFrom;
                document.getElementById('toDate').value = selectedTo;
            } else {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('fromDate').value = today;
                document.getElementById('toDate').value = today;
            }
            document.getElementById('fromDate').focus();
        });

        // Reset date inputs after modal close
        document.getElementById('downloadModal').addEventListener('hidden.bs.modal', () => {
            document.getElementById('fromDate').value = '';
            document.getElementById('toDate').value = '';
        });

        document.addEventListener('DOMContentLoaded', function() {
            const fromDate = document.getElementById('fromDate');
            const toDate = document.getElementById('toDate');

            const today = new Date().toISOString().split('T')[0];

            fromDate.setAttribute('max', today);
            toDate.setAttribute('max', today);

            fromDate.addEventListener('change', function() {
                toDate.setAttribute('min', this.value);
            });

            toDate.addEventListener('change', function() {
                const warning = document.getElementById('dateWarning');
                if (toDate.value < fromDate.value) {
                    warning.style.display = 'block';
                } else {
                    warning.style.display = 'none';
                }
            });
        });
    </script>

    <!-- Search Student tab  -->
    <script>
        $(document).ready(function() {
            create_report_datatable('#detailsTable');

            $('#sregInput').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    return false;
                }
            });

            $('#filterBtn').click(function() {
                let sreg_no = $('#sregInput').val().trim();
                if (!sreg_no) {
                    DisplayTable([]);
                    alert('Please enter a Registration Number to filter.');
                    return;
                }
                load_filtered_records(sreg_no);
            });

            $('#resetBtn').click(function() {
                $('#sregInput').val('');
                DisplayTable([]);
            });
        });

        function load_all_records() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'read_all_records'
                },
                success: function(response) {
                    DisplayTable(response.data || []);
                }
            });
        }

        function load_filtered_records(sreg_no) {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'filter_by_sreg',
                    sreg_no: sreg_no
                },
                success: function(response) {
                    DisplayTable(response.data || []);
                }
            });
        }

        function DisplayTable(data) {
            let tableid = '#detailsTable';
            let bodyid = '#student_table_body';
            destroy_report_datatable(tableid);
            $(bodyid).empty();
            let sl = 1;
            (data || []).forEach(function(row) {

                const entryRaw = (row.entry_date !== undefined && row.entry_date !== null) ? String(row.entry_date)
                    .trim() : '';
                if (entryRaw) {
                    if (entryRaw.includes('/')) {
                        entryDisp = entryRaw;
                    } else {
                        const datePart = entryRaw.includes(' ') ? entryRaw.split(' ')[0] : (entryRaw.includes('T') ?
                            entryRaw.split('T')[0] : entryRaw);
                        const m = /^\d{4}-\d{2}-\d{2}$/.test(datePart) ? datePart.split('-') : null;
                        if (m) {
                            entryDisp = `${m[2]}/${m[1]}/${m[0]}`;
                        } else {
                            const d = new Date(entryRaw);
                            entryDisp = isNaN(d) ? entryRaw :
                                `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`;
                        }
                    }
                }
                const tr = `<tr>
    <td>${sl++}</td>
    <td>${row.s_name || ''}</td>
    <td>${entryDisp}</td>
    <td>${row.entry_time ? String(row.entry_time).trim().substring(0, 5) : '----'}</td>
    <td>
        ${row.issue_name || ''}
        ${(row.timing_name || row.remarks) ? '<br>' : ''}
        ${row.timing_name ? `<strong>Time:</strong> ${row.timing_name}<br>` : ''}
        ${row.remarks ? `<strong>Remarks:</strong> ${row.remarks}` : ''}
    </td>
    <td>${row.occurrence != null ? row.occurrence : ''}</td>
    <td>${(function() {
        if (row.status && String(row.status).trim().toLowerCase() === 'closed') {
            // Only show a valid closed date, not 'unlocked', 'not closed', '-', empty, or a future date
            if (row.close_date && typeof row.close_date === 'string') {
                const invalids = ['not closed', 'unlocked', '-', '', null, undefined];
                const trimmed = row.close_date.trim().toLowerCase();
                if (!invalids.includes(trimmed)) {
                    const d = new Date(row.close_date);
                    // Only show if date is valid and not in the future
                    if (!isNaN(d) && d <= new Date()) {
                        return `${String(d.getDate()).padStart(2,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${d.getFullYear()}`;
                    }
                }
            }
        }
        return '-';
    })()}</td>
    <td>${row.status && row.status.toLowerCase() === 'closed' && row.action_taken ? row.action_taken : '-'}</td>
    <td>${row.mentor || ''}</td>
    <td>
        ${
            String(row.status || '').trim().toLowerCase() === 'pending'
                ? "<span style='color:red; font-weight:700;'>Pending</span>"
                : String(row.status || '').trim().toLowerCase() === 'closed'
                ? "<span style='color:green; font-weight:700;'>Closed</span>"
                : (row.status || '-')
        }
    </td>
</tr>`;

                $(bodyid).append(tr);
            });
            create_report_datatable(tableid);
        }

        function create_report_datatable(selector) {
            if ($.fn.DataTable.isDataTable(selector)) return;
            $(selector).DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 20, 50],
                ordering: true,
                searching: true
            });
        }

        function destroy_report_datatable(selector) {
            if ($.fn.DataTable.isDataTable(selector)) {
                $(selector).DataTable().destroy();
            }
        }
    </script>

    <!-- Sidebar toggle (hamburger) - ensures body-level class toggles too -->
    <script>
        (function() {
            function safeGet(id) {
                try {
                    return document.getElementById(id);
                } catch (e) {
                    return null;
                }
            }

            const hamburger = safeGet('hamburger');
            const mobileOverlay = safeGet('mobileOverlay');
            const sidebar = document.querySelector('.sidebar');
            const body = document.body || document.getElementsByTagName('body')[0];

            if (!sidebar) return; // nothing to do if sidebar missing

            function toggleSidebar(e) {
                // If on small screens and sidebar uses mobile-show, handle mobile behaviour
                const isMobile = window.matchMedia('(max-width: 768px)').matches;
                if (isMobile) {
                    sidebar.classList.toggle('mobile-show');
                    if (mobileOverlay) mobileOverlay.classList.toggle('show');
                    body.classList.toggle('sidebar-open');
                    return;
                }

                // Desktop: toggle collapsed on sidebar and body-level class for layout
                sidebar.classList.toggle('collapsed');
                if (body) body.classList.toggle('sidebar-collapsed');
            }

            if (hamburger) {
                hamburger.addEventListener('click', toggleSidebar);
            }

            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', function() {
                    // close mobile sidebar when overlay clicked
                    sidebar.classList.remove('mobile-show');
                    mobileOverlay.classList.remove('show');
                    if (body) body.classList.remove('sidebar-open');
                });
            }

            // Ensure classes are cleaned up on resize to avoid stuck states
            window.addEventListener('resize', function() {
                const isMobile = window.matchMedia('(max-width: 768px)').matches;
                if (!isMobile) {
                    // remove mobile-only classes
                    if (sidebar) sidebar.classList.remove('mobile-show');
                    if (mobileOverlay) mobileOverlay.classList.remove('show');
                    if (body) body.classList.remove('sidebar-open');
                }
            });
        })();
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>