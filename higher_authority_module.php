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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- jsPDF for pdf export-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- jsPDF AutoTable plugin -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <!-- SheetJS for Excel export -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-5/bootstrap-5.css" rel="stylesheet">

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>
    <!-- load datalabels AFTER Chart.js so it can register as a plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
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

        /* High Authority search table: prefer horizontal scrolling rather than wrapping.
       Keep header and cell content on one line; DataTables will provide the horizontal scroll container. */
        #highauth_searchdetails_Table {
            table-layout: auto;
            vertical-align: middle;
        }

        #highauth_searchdetails_Table th,
        #highauth_searchdetails_Table td {
            white-space: nowrap !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            vertical-align: middle;
        }

        /* Allow Reason column in search results to wrap within a fixed width */
        #highauth_searchdetails_Table td:nth-child(4) {
            min-width: 180px;
            max-width: 280px;
            width: 150px;
            white-space: normal !important;
            word-break: break-word !important;
            overflow-wrap: break-word !important;
        }

        /* Ensure the responsive wrapper allows horizontal scroll on very small screens */
        .highauth-table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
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

        /* loader */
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
            color: black;
            border: 2px solid white;
            border-radius: 30%;
            padding: 4px;
            font-size: 18px;
        }

        .nav-tabs .nav-link {
            color: #999;
            border: 1px solid #ddd;
            border-bottom: none;
            margin-right: 5px;
            border-radius: 5px 5px 0 0;
            transition: all 0.3s ease;
            background-color: white;
        }

        #high_auth_discipline-tab {
            color: #175f05ff;
            font-weight: 600;
        }

        #high_auth_discipline-tab.active {
            background: linear-gradient(135deg, #95f160ff, #175f05ff);
            color: white;
            border-color: #175f05ff;
        }

        #high_auth_suspension-tab {
            color: #ba2f2fff;
            font-weight: 600;
        }

        #high_auth_suspension-tab.active {
            background: linear-gradient(135deg, #be3434bb, #ba2f2fff);
            color: white;
            border-color: #ba2f2fff;
        }

        #high_auth_search-tab {
            color: #4e73df;
            font-weight: 600;
        }

        #high_auth_search-tab.active {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            border-color: #4e73df;
        }

        .nav-tabs .nav-link:hover {
            background-color: #f5f5f5;
            border-color: #999;
        }

        .nav-tabs .nav-link .tab-icon {
            margin-right: 8px;
        }

        /* Mobile-specific and table layout rules (moved here to keep all styles together) */
        @media (max-width: 576px) {

            /* Use horizontal scroll; prevent vertical stacking of text */
            /* Enable DataTables responsive collapse layout */


            table.dataTable>thead>tr>th,
            table.dataTable>tbody>tr>td {
                white-space: normal !important;
            }

            .table-responsive {
                overflow-x: auto !important;
            }


            /* Allow Action Taken to wrap on mobile for readability */
            #dishighauth td:nth-child(7),
            #highauthsuspensionTable td:nth-child(6) {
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

            .eye-icon {
                font-size: 1rem;
            }

            /* Smaller header text */
            #dishighauth thead th,
            #highauthsuspensionTable thead th {
                font-size: 11px !important;
            }

            /* Badges scale down */
            .badge {
                font-size: 10px;
                padding: 0.3em 0.45em;
            }

            /* Discipline column widths */
            #dishighauth {
                width: max-content;
            }

            #dishighauth th:nth-child(1),
            #dishighauth td:nth-child(1) {
                min-width: 50px;
            }

            #dishighauth th:nth-child(2),
            #dishighauth td:nth-child(2) {
                min-width: 150px;
            }

            #dishighauth th:nth-child(3),
            #dishighauth td:nth-child(3) {
                min-width: 160px;
            }

            #dishighauth th:nth-child(4),
            #dishighauth td:nth-child(4) {
                min-width: 80px;
            }

            #dishighauth th:nth-child(5),
            #dishighauth td:nth-child(5) {
                min-width: 200px;
            }

            #dishighauth th:nth-child(6),
            #dishighauth td:nth-child(6) {
                min-width: 80px;
            }

            #dishighauth th:nth-child(7),
            #dishighauth td:nth-child(7) {
                min-width: 260px;
            }

            #dishighauth th:nth-child(8),
            #dishighauth td:nth-child(8) {
                min-width: 80px;
            }

            #dishighauth th:nth-child(9),
            #dishighauth td:nth-child(9) {
                min-width: 140px;
            }

            #dishighauth th:nth-child(10),
            #dishighauth td:nth-child(10) {
                min-width: 120px;
            }

            #dishighauth th:nth-child(11),
            #dishighauth td:nth-child(11) {
                min-width: 120px;
            }

            #dishighauth th:nth-child(12),
            #dishighauth td:nth-child(12) {
                min-width: 100px;
            }
        }

        /* Laptop/Desktop: keep key columns in a single line with ellipsis */
        @media (min-width: 992px) {

            /* Discipline table */
            #dishighauth th:nth-child(2),
            #dishighauth td:nth-child(2) {
                white-space: nowrap;
                word-break: break-word;
                overflow-wrap: break-word;
                width: 200px;
            }

            #dishighauth th:nth-child(3),
            #dishighauth td:nth-child(3) {
                white-space: nowrap;
                word-break: break-word;
                overflow-wrap: break-word;
                width: 200px;
            }

            #dishighauth th:nth-child(5),
            #dishighauth td:nth-child(5) {
                /* Reason - fixed width and allow wrapping */
                white-space: normal;
                /* allow line breaks */
                word-break: break-word;
                overflow-wrap: break-word;
                width: 250px;
                max-width: 300px;
                min-width: 200px;
            }

            /* Action Taken: header stays single-line; cell content can wrap */
            #dishighauth th:nth-child(7) {
                white-space: nowrap;
            }

            #dishighauth td:nth-child(7) {
                white-space: normal;
                overflow: visible;
                text-overflow: clip;
                max-width: 360px;
                /* confines width so longer text wraps neatly */
            }

            #dishighauth th:nth-child(9),
            #dishighauth td:nth-child(9) {
                /* Mentor */
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                width: 140px;
            }

            #dishighauth th:nth-child(10),
            #dishighauth td:nth-child(10) {
                white-space: nowrap;
                word-break: break-word;
                overflow-wrap: break-word;
                width: 120px;
            }

            #dishighauth th:nth-child(11),
            #dishighauth td:nth-child(11) {
                white-space: nowrap;
                word-break: break-word;
                overflow-wrap: break-word;
                width: 120px;
            }

            /* Suspension table */
            #highauthsuspensionTable th:nth-child(4),
            #highauthsuspensionTable td:nth-child(4) {
                /* File */
                white-space: nowrap;
                width: 50px;
            }

            #highauthsuspensionTable th:nth-child(3),
            #highauthsuspensionTable td:nth-child(3) {
                /* Name */
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                width: 220px;
            }

            #highauthsuspensionTable th:nth-child(9),
            #highauthsuspensionTable td:nth-child(9) {
                /* Suspension Reason - fixed width and allow wrapping */
                white-space: normal;
                word-break: break-word;
                overflow-wrap: break-word;
                width: 300px;
                max-width: 480px;
            }

            #highauthsuspensionTable th:nth-child(10),
            #highauthsuspensionTable td:nth-child(10) {
                /* File */
                white-space: nowrap;
                width: 110px;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <!-- Topbar -->
    <?php include 'topbar.php'; ?>

    <!-- Main Content -->
    <div class="content">

        <div class="loader-container" id="loaderContainer">
            <div class="loader"></div>
        </div>



        <!-- Breadcrumb
        <div class="breadcrumb-area custom-gradient">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Discipline</li>
                </ol>
            </nav>

        </div> -->

        <!-- Content Area -->
        <!-- <div class="container-fluid" id="content-area-main"></div> -->

        <!-- <div class="loader-container" id="loaderContainer">
        <div class="loader"></div>
    </div> -->




        <div class="breadcrumb-area custom-gradient d-flex justify-content-between align-items-center px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" style="color:grey;">WELCOME</a></li>
                    <li class="breadcrumb-item active" aria-current="page">High Authority Corner</li>
                </ol>
            </nav>

            <button id="openDashboard" class="btn btn-success"
                style="background: linear-gradient(135deg, #95f160ff, #175f05ff); border:none;">
                <i class="fas fa-chart-line me-2"></i> Dashboard
            </button>

        </div>

        <div class="container-fluid mt-3" id="content" style="display: none;">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card shadow text-center p-3" style="border-left: 20px solid #175f05ff;">
                        <h6 class="fw-bold text-secondary">Total Strength</h6>
                        <h3 class="fw-bold text-dark" id="totalStrength"></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow text-center p-3" style="border-left: 20px solid #ba2f2fff;">
                        <h6 class="fw-bold text-secondary">Today's Count</h6>
                        <h3 class="fw-bold text-dark" id="todayCount"></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow text-center p-3" style="border-left: 20px solid #f7b731;">
                        <h6 class="fw-bold text-secondary">Today's Percentage</h6>
                        <h3 class="fw-bold text-dark" id="percentage"></h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow text-center p-3" style="border-left: 20px solid #100ce9ff;">
                        <h6 class="fw-bold text-secondary">Pending Cases</h6>
                        <h3 class="fw-bold text-dark" id="pendingCount">0</h3>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card shadow p-3" style="height: 350px;">
                        <h6 class="text-center">Year-wise Distribution</h6>
                        <div style="width:100%; height:250px;">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow p-3" style="height: 350px;">
                        <h6 class="text-center">Reason-wise Count</h6>
                        <div style="width:100%; height:250px;">
                            <canvas id="barChart2"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Section (Discipline / Suspension) -->
        <div class="container-fluid">

            <div id="contentToPrint">
                <div class="custom-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" id="high_auth_discipline-tab"
                                href="#high_auth_discipline" role="tab" aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="fas fa-user-shield tab-icon"></i> Discipline Activities</span>
                            </a>
                        </li>

                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="high_auth_suspension-tab"
                                href="#high_auth_suspension" role="tab" aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-exclamation-triangle-fill tab-icon"></i> Suspension</span>
                            </a>
                        </li>

                        <!--high authority search tab-->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="high_auth_search-tab" href="#high_auth_search"
                                role="tab" aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;">
                                    <i class="fa-brands fa-searchengin"></i> Search Student
                                </span>
                            </a>

                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Discipline Activities Tab -->
                        <div class="tab-pane fade show active" id="high_auth_discipline" role="tabpanel">
                            <div class="d-flex align-items-center gap-3 mt-4 flex-wrap">

                                <!-- From Date -->
                                <div class="d-flex align-items-center">
                                    <label for="filterFromDate" class="form-label fw-bold mb-0 me-2">From:</label>
                                    <input type="date" class="form-control" style="width:160px;" id="filterFromDate">
                                </div>

                                <!-- To Date -->
                                <div class="d-flex align-items-center">
                                    <label for="filterToDate" class="form-label fw-bold mb-0 me-2">To:</label>
                                    <input type="date" class="form-control" style="width:160px;" id="filterToDate">
                                </div>

                                <!-- Apply Filter -->
                                <button class="btn btn-primary d-flex align-items-center" id="filterApplyBtn">
                                    <i class="fas fa-filter me-1"></i> Apply
                                </button>

                                <!-- Reset Filter -->
                                <button class="btn btn-secondary d-flex align-items-center" id="filterResetBtn">
                                    <i class="fas fa-redo me-1"></i> Reset
                                </button>

                                <!-- Download Button (same functionality) -->
                                <button class="btn btn-outline-primary ms-auto"
                                    onclick="openExportModal('discipline')">
                                    <i class="fas fa-download me-2"></i> Download Report
                                </button>

                            </div>
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered align-middle" id="dishighauth" style="width:100%">
                                    <thead class="gradient-header text-white bg-dark">


                                        <tr>
                                            <th>S.No</th>
                                            <th>Register No</th>
                                            <th>Name</th>
                                            <th>Year</th>
                                            <th>Reason</th>
                                            <th>Occurrence</th>
                                            <th>Action Taken</th>
                                            <th>Proof</th>
                                            <th>Mentor</th>
                                            <th>Entry Date</th>
                                            <th>Close Date</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Suspension Tab -->
                        <div class="tab-pane fade" id="high_auth_suspension" role="tabpanel">
                            <div class="table-responsive mt-3">
                                <!-- download button removed as requested -->
                                <table class="table table-bordered align-middle" id="highauthsuspensionTable">

                                    <thead class="gradient-header text-white bg-dark">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Register Number</th>
                                            <th>Name</th>

                                            <th>Batch</th>
                                            <th>Department</th>
                                            <th>Enquiry Date</th>
                                            <th>Suspension Start</th>
                                            <th>Suspension End</th>
                                            <th>Reason</th>
                                            <th>File</th>
                                        </tr>
                                    </thead>
                                    <tbody id="highauthsuspensionBody">
                                        <!-- Suspension rows will be appended here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- High Auth Search Record Tab -->
                        <div class="tab-pane fade" id="high_auth_search" role="tabpanel">
                            <!-- Filter Card-->
                            <div class="container-fluid mb-4">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">Filter Records</h5>
                                        <form id="highauth_search_filterForm" class="row g-3" onsubmit="return false;">
                                            <div class="col-auto">
                                                <input type="text" class="form-control" id="highauth_search_sregInput"
                                                    placeholder="Enter Registration Number (sreg_no)" />
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" id="highauth_search_filterBtn"
                                                    class="btn btn-primary">Filter</button>
                                                <button type="button" id="highauth_search_resetBtn"
                                                    class="btn btn-secondary">Reset</button>
                                            </div>
                                        </form>

                                        <!-- Data Table -->
                                        <div class="container-fluid mb-4 ">

                                            <table id="highauth_searchdetails_Table"
                                                class="table table-hover table-bordered  w-100 text-center">
                                                <thead class="gradient-header">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Student Name</th>
                                                        <th>Entry Date</th>
                                                        <th>Issue</th>
                                                        <th>Occurrence</th>
                                                        <th>Close Date</th>
                                                        <th>Action Taken</th>
                                                        <th>Mentor</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="highauth_searchstudent_table_body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Date Range Modal for Downloads moved to end of document -->

                        <!-- Action Modal -->
                        <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form id="actionForm">
                                        <div class="modal-header"
                                            style="background: linear-gradient(135deg, #4e73df, #1cc88a); color: white;">
                                            <h5 class="modal-title"><i class="fas fa-clipboard-check me-2"></i>Action
                                                Taken</h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" id="recordIdInput">
                                            <div class="row g-3">
                                                <div class="col-md-4"><strong>Student ID:</strong>
                                                    <p id="studentId">-</p>
                                                </div>
                                                <div class="col-md-4"><strong>Student Name:</strong>
                                                    <p id="studentName">-</p>
                                                </div>
                                                <div class="col-md-4"><strong>Occurrence:</strong>
                                                    <p id="occurrenceCount">-</p>
                                                </div>
                                                <div class="col-12">
                                                    <label for="actionTakenText" class="form-label">Action Taken</label>
                                                    <textarea id="actionTakenText" class="form-control"
                                                        required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success"><i
                                                    class="fas fa-save me-1"></i>
                                                Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Footer -->

            </div>
            <?php include 'footer.php'; ?>
            <script>
                // const loaderContainer = document.getElementById('loaderContainer');

                // function showLoader() {
                //     loaderContainer.classList.add('show');
                // }

                // function hideLoader() {
                //     loaderContainer.classList.remove('show');
                // }

                // //    automatic loader
                // document.addEventListener('DOMContentLoaded', function () {
                //     //const loaderContainer = document.getElementById('loaderContainer');
                //     const contentWrapper = document.getElementById('contentWrapper');
                //     let loadingTimeout;

                //     function hideLoader() {
                //         loaderContainer.classList.add('hide');
                //         contentWrapper.classList.add('show');
                //     }

                //     //function showError() {
                //     //console.error('Page load took too long or encountered an error');
                //     // You can add custom error handling here
                //     // }

                //     // Set a maximum loading time (10 seconds)
                //     // loadingTimeout = setTimeout(showError, 10000);

                //     // Hide loader when everything is loaded
                //     window.onload = function () {
                //         clearTimeout(loadingTimeout);

                //         // Add a small delay to ensure smooth transition
                //         setTimeout(hideLoader, 500);
                //     };

                //     // Error handling
                //     window.onerror = function (msg, url, lineNo, columnNo, error) {
                //         clearTimeout(loadingTimeout);
                //         // showError();
                //         return false;
                //     };
                // });

                // Toggle Sidebar (safe, guarded)
                (function() {
                    const hamburger = document.getElementById('hamburger');
                    const sidebar = document.getElementById('sidebar');
                    const body = document.body;
                    const mobileOverlay = document.getElementById('mobileOverlay');

                    function isMobile() {
                        return window.innerWidth <= 768;
                    }

                    function toggleSidebar() {
                        if (!sidebar) return;

                        if (isMobile()) {
                            // Mobile: slide in/out
                            sidebar.classList.toggle('mobile-show');
                            if (mobileOverlay) mobileOverlay.classList.toggle('show');
                            body.classList.toggle('sidebar-open');
                            // Ensure body-level collapsed is not used on mobile
                            body.classList.remove('sidebar-collapsed');
                        } else {
                            // Desktop: toggle collapsed rail AND a full-hide body class so
                            // topbar/content/footer expand into the freed width (matches screenshot)
                            sidebar.classList.toggle('collapsed');
                            body.classList.toggle('sidebar-collapsed');
                        }
                    }

                    if (hamburger) hamburger.addEventListener('click', toggleSidebar);
                    if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);

                    // Toggle User Menu (guarded)
                    const userMenu = document.getElementById('userMenu');
                    if (userMenu) {
                        const dropdownMenu = userMenu.querySelector('.dropdown-menu');
                        userMenu.addEventListener('click', (e) => {
                            e.stopPropagation();
                            if (dropdownMenu) dropdownMenu.classList.toggle('show');
                        });

                        // Close dropdown when clicking outside
                        document.addEventListener('click', () => {
                            if (dropdownMenu) dropdownMenu.classList.remove('show');
                        });
                    }

                    // Toggle Submenu (guarded)
                    const submenuTriggers = document.querySelectorAll('.has-submenu');
                    if (submenuTriggers && submenuTriggers.length) {
                        submenuTriggers.forEach(item => {
                            item.addEventListener('click', () => {
                                const submenu = item.nextElementSibling;
                                item.classList.toggle('active');
                                if (submenu) submenu.classList.toggle('active');
                            });
                        });
                    }

                    // Handle responsive behavior
                    window.addEventListener('resize', () => {
                        if (!sidebar) return;
                        if (isMobile()) {
                            sidebar.classList.remove('collapsed');
                            sidebar.classList.remove('mobile-show');
                            if (mobileOverlay) mobileOverlay.classList.remove('show');
                            body.classList.remove('sidebar-open');
                            // remove desktop full-hide when switching to mobile
                            body.classList.remove('sidebar-collapsed');
                        } else {
                            sidebar.style.transform = '';
                            if (mobileOverlay) mobileOverlay.classList.remove('show');
                            body.classList.remove('sidebar-open');
                        }
                    });
                })();



                // to navigate tabs page
                $(document).on('click', '#DC-tabs-anchortag', function(e) {
                    e.preventDefault();

                    $('#DC_dashboard_section').hide();
                    $('#DC_tabs_section').show();

                    console.log("Showing tabs Section , Hiding Dashboard !! 📌📜");
                    // $('#content-area-main').load('DC_tabs.php');
                    // console.log("Delegated: Loading Dashboard.");

                });
                // navigate to dashboard back

                $(document).on('click', '#Go-back-DC-Dashboard-anchortag', function(e) {
                    e.preventDefault();

                    $('#DC_dashboard_section').show();
                    $('#DC_tabs_section').hide();
                    console.log("Hiding tabs Section , showing Dashboard !! 📌📄");

                    //  e.preventDefault();
                    // $('#content-area-main').load('DC_dashboard.php');
                    //console.log("Delegated: Loading Tabs Page.");

                });
                // When the High Authority Search tab becomes visible, force DataTable to recalc columns
                $('#high_auth_search-tab').on('shown.bs.tab', function() {
                    setTimeout(function() {
                        try {
                            if (window.highauthSearchTable) {
                                window.highauthSearchTable.columns.adjust();
                            }
                        } catch (e) {
                            console.debug('highauthSearchTable adjust failed on tab show:', e);
                        }
                    }, 150);
                });

                // Also adjust on window resize to keep layout correct
                window.addEventListener('resize', function() {
                    try {
                        if (window.highauthSearchTable) window.highauthSearchTable.columns.adjust();
                    } catch (e) {
                        /* ignore */
                    }
                });
            </script>

            <!-- Date Range Modal for Downloads (moved here so it's a direct child of <body>) -->
            <div class="modal fade" id="dateRangeModal" tabindex="-1" aria-labelledby="dateRangeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="dateRangeModalLabel">Generate Report
                                <span id="exportTargetLabel" class="badge bg-light text-dark ms-2"
                                    style="font-size:0.8rem;"></span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <form id="dateRangeForm">
                                <div class="mb-3">
                                    <label for="fromDate" class="form-label">From Date:</label>
                                    <input type="date" class="form-control" id="fromDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="toDate" class="form-label">To Date:</label>
                                    <input type="date" class="form-control" id="toDate" required>
                                </div>
                                <div class="alert alert-warning" id="dateWarning" style="display:none;">
                                    To Date must be after From Date.
                                </div>
                                <div class="d-flex justify-content-between gap-2 mt-3">
                                    <button type="button" class="btn btn-outline-success"
                                        onclick="downloadRangeAs('excel')" data-bs-dismiss="modal">
                                        <i class="fas fa-file-excel me-1"></i> Download as Excel
                                    </button>
                                    <button type="button" class="btn btn-outline-danger"
                                        onclick="downloadRangeAs('pdf')" data-bs-dismiss="modal">
                                        <i class="fas fa-file-pdf me-1"></i> Download as PDF
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <!-- Hidden trigger button kept for compatibility with existing handler -->
                            <button type="button" class="btn btn-primary d-none" id="downloadBtn">Download</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Proof Viewer Modal -->
            <div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="proofModalLabel">View Proof</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="" id="proofImage" class="img-fluid rounded shadow" alt="Letter Proof Image"
                                onerror="showAltText()">
                            <p id="altText" class="mt-3 text-muted" style="display:none;">Letter Proof Image not
                                available.</p>
                        </div>
                    </div>
                </div>
            </div>


            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                function formatDate(dateString) {
                    if (!dateString) return '-';
                    const s = String(dateString).trim();
                    // Treat common placeholders as empty
                    if (s === '---' || s === '0000-00-00' || s === '0000-00-00 00:00:00') return '-';
                    // If already in dd/mm/YYYY, return as-is
                    if (/^\d{2}\/\d{2}\/\d{4}$/.test(s)) return s;
                    // Else try to parse and format
                    const d = new Date(s);
                    if (isNaN(d)) return '-';
                    return d.toLocaleDateString('en-GB'); // DD/MM/YYYY
                }


                function formatDateToDDMMYYYY(dateString) {
                    if (!dateString) return '-';
                    const s = String(dateString).trim();
                    if (s === '---' || s === '0000-00-00' || s === '0000-00-00 00:00:00') return '-';
                    // If already in DD-MM-YYYY return as-is
                    if (/^\d{2}-\d{2}-\d{4}$/.test(s)) return s;
                    const d = new Date(s);
                    if (isNaN(d)) return '-';
                    const dd = String(d.getDate()).padStart(2, '0');
                    const mm = String(d.getMonth() + 1).padStart(2, '0');
                    const yyyy = d.getFullYear();
                    return `${dd}-${mm}-${yyyy}`;
                }

                function escapeHtml(value) {
                    if (value === null || value === undefined) return '-';
                    return String(value)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function fetchDashboardStats() {
                    $.post('DC_discipline_api.php', {
                        action: 'get_highauth_dashboard_stats'
                    }, function(response) {
                        if (response && response.success) {
                            $('#totalStrength').text(response.data.totalStrength);
                            $('#todayCount').text(response.data.todayCount);
                            $('#percentage').text((response.data.percentage ?? 0) + '%');
                            $('#pendingCount').text(response.data.pendingCount || '0');
                        } else {
                            console.error('Dashboard data load failed:', response && response.error);
                        }
                    }, 'json').fail(function(xhr, status, err) {
                        console.error('Failed to fetch dashboard stats:', status, err, xhr && xhr.responseText);
                    });
                }
                fetchDashboardStats(); // Run once when page loads


                // Load Suspension Data
                function loadSuspensionData() {
                    $.ajax({
                        url: 'DC_discipline_api.php',
                        type: 'POST',
                        data: {
                            action: 'get_highauth_suspension_data'
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                const tbody = $('#highauthsuspensionTable tbody');
                                tbody.empty();
                                response.data.forEach((row, index) => {
                                    // Normalize file URL similar to HOD suspension table
                                    let fileUrl = '';
                                    const raw = (row.file_upload || row.file || '').toString().trim();
                                    if (raw) {
                                        if (raw.startsWith('http') || raw.startsWith('/') || raw.startsWith('discipline/high_alerts/')) {
                                            fileUrl = raw;
                                        } else {
                                            fileUrl = 'discipline/high_alerts/' + raw;
                                        }
                                    }

                                    const fileCell = (fileUrl && fileUrl !== 'null' && fileUrl !== 'undefined' && fileUrl !== 'N/A') ?
                                        `<span class="ha-file-actions">
                                            <a class="btn btn-sm ha-file-view" 
                                               title="View" 
                                               href="#" 
                                               data-file-url="${fileUrl}" 
                                               data-bs-toggle="modal" 
                                               data-bs-target="#proofModal" 
                                               style="background:#14c4f0ff;border:2px solid #fff;color:black;padding:2px 6px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <a class="btn btn-sm ha-file-icon download" 
                                               title="Download" 
                                               href="${fileUrl}" 
                                               download
                                               style="background:#14c4f0ff;border:2px solid #fff;color:black;padding:2px 6px;border-radius:6px;margin-left:5px;display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        </span>` :
                                        '<span class="text-muted">-</span>';

                                    tbody.append(`<tr>
                        <td>${index + 1}</td>
                        <td>${row.sreg_no || '-'}</td>
                        <td>${row.sname || '-'}</td>
                        <td>${row.batch || '-'}</td>
                        <td>${row.dept || '-'}</td>
                        <td>${formatDate(row.enquiry_date)}</td>
                        <td>${formatDate(row.suspension_sdate)}</td>
                        <td>${formatDate(row.suspension_edate)}</td>
                        <td>${row.reason || '-'}</td>
                        <td>${fileCell}</td>
                    </tr>`);
                                });
                                // keep a global reference to suspension table for exports

                                window.highauthsuspensionTable = $('#highauthsuspensionTable').DataTable({
                                    pageLength: 10,
                                    responsive: {
                                        details: {
                                            type: 'column',
                                            target: 'tr'
                                        }
                                    },
                                    columnDefs: [{
                                            className: 'dtr-control',
                                            orderable: false,
                                            targets: 0
                                        },
                                        {
                                            responsivePriority: 1,
                                            targets: 1
                                        }, // Register
                                        {
                                            responsivePriority: 2,
                                            targets: 2
                                        } // Name
                                    ]
                                });
                            } else alert('Error loading suspension data: ' + response.error);
                        },
                        error: function() {
                            alert('Error loading suspension data: Server error.');
                        }
                    });
                }

                // timestamp function for filenames
                function tsForFile() {
                    const d = new Date();
                    return (
                        d.getFullYear().toString() +
                        String(d.getMonth() + 1).padStart(2, '0') +
                        String(d.getDate()).padStart(2, '0') + "_" +
                        String(d.getHours()).padStart(2, '0') +
                        String(d.getMinutes()).padStart(2, '0') +
                        String(d.getSeconds()).padStart(2, '0')
                    );
                }

                // Generate Excel export with sequential serial numbers
                function generateExcel(academicTable) {
                    try {
                        const fromDate = document.getElementById('fromDate').value;
                        const toDate = document.getElementById('toDate').value;

                        // Add date range information
                        const tableNode = (academicTable && typeof academicTable.table === 'function') ? academicTable
                            .table().node() : document.getElementById('dishighauth');
                        const headerRow = Array.from(tableNode.querySelectorAll('thead th')).map(th => th.innerText.trim());
                        const dataForExport = [
                            [`Date Range: ${formatDate(fromDate)} to ${formatDate(toDate)}`],
                            [], // Empty row for spacing
                            headerRow
                        ];

                        academicTable.rows({
                            search: 'applied'
                        }).every(function(rowIdx) {
                            const rowData = [];
                            rowData.push(rowIdx + 1); // Sequential S.No override
                            $(this.node()).find('td').each(function(index) {
                                if (index === 0) return; // Skip original S.No column
                                const $cell = $(this);
                                if ($cell.find('a').length) {
                                    rowData.push('Yes');
                                } else {
                                    // Use innerText to preserve visible text and normalize breaks
                                    const raw = ($cell[0] && $cell[0].innerText) ? $cell[0].innerText : $cell.text();
                                    const text = String(raw)
                                        .replace(/<br>/gi, ' ') // just in case
                                        .replace(/\n/g, ' ') // normalize newlines to spaces
                                        .trim()
                                        .replace(/"/g, '""'); // escape double quotes
                                    rowData.push(text);
                                }
                            });
                            dataForExport.push(rowData);
                        });

                        if (dataForExport.length <= 1) {
                            alert('No records to export.');
                            return;
                        }

                        const wb = XLSX.utils.book_new();
                        const ws = XLSX.utils.aoa_to_sheet(dataForExport);
                        // Compute column widths based on longest cell per column
                        try {
                            const colCount = Math.max(...dataForExport.map(r => (r || []).length));
                            const maxLens = new Array(colCount).fill(10);
                            dataForExport.forEach(row => {
                                for (let c = 0; c < colCount; c++) {
                                    const cell = (row && row[c]) ? String(row[c]) : '';
                                    const longest = cell.split('\n').reduce((m, s) => Math.max(m, s.length), 0);
                                    maxLens[c] = Math.max(maxLens[c], longest);
                                }
                            });
                            ws['!cols'] = maxLens.map(len => ({
                                wch: Math.min(Math.max(len + 2, 10), 60)
                            }));
                            if (ws['!cols'] && ws['!cols'].length > 0) ws['!cols'][0] = {
                                wch: 6
                            };
                            ws['!cols'][4] = {
                                wch: 40
                            }
                        } catch (e) {
                            // ignore and let defaults stand
                        }

                        XLSX.utils.book_append_sheet(wb, ws, "Discipline_Report");
                        const fileName = `discipline_report_${tsForFile()}.xlsx`;
                        XLSX.writeFile(wb, fileName);
                        // Success alert
                        const recCount = Math.max(0, dataForExport.length - 3);
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Report Downloaded',
                                text: `✅ ${recCount} Records saved as:\n${fileName}`,
                                timer: 2500,
                                showConfirmButton: false
                            });
                        } else {
                            alert('Report Downloaded\n' + recCount + ' records saved as: ' + fileName);
                        }
                    } catch (error) {
                        alert('Error generating Excel file. Check console.');
                        console.error(error);
                    }
                }

                async function generatePdf(disciplineTable, summaryData) {
                    try {
                        const {
                            jsPDF
                        } = window.jspdf;
                        const doc = new jsPDF('p', 'mm', 'a4');
                        const pageWidth = doc.internal.pageSize.getWidth();
                        const margin = 7;
                        let y = 11; // Increased initial spacing

                        // === Header: left logo, centered text, right logo ===
                        const loadImage = (src) => {
                            return new Promise((resolve) => {
                                const img = new Image();
                                img.onload = () => resolve(img);
                                img.onerror = () => resolve(null);
                                img.src = src;
                            });
                        };

                        const [leftImg, rightImg] = await Promise.all([
                            loadImage('image/mkce_logo2.jpg'),
                            /*                             loadImage('image/kr.jpg')
                             */
                        ]);
                        // Left logo (MKCE) - larger size
                        const leftLogoW = 28; // width in mm
                        const leftLogoH = 25; // height in mm
                        /*  // Right logo (KR) - smaller size
                         const rightLogoW = 20; // width in mm
                         const rightLogoH = 20; // height in mm */
                        try {
                            if (leftImg) doc.addImage(leftImg, leftImg.src.toLowerCase().endsWith('.png') ? 'PNG' :
                                'JPEG', margin, y - 4, leftLogoW, leftLogoH);
                        } catch (e) {
                            /* ignore */
                        }

                        // draw right logo if available
                        try {
                            if (rightImg) doc.addImage(rightImg, rightImg.src.toLowerCase().endsWith('.png') ? 'PNG' :
                                'JPEG', pageWidth - margin - rightLogoW, y - 6, rightLogoW, rightLogoH);
                        } catch (e) {
                            /* ignore */
                        }
                        try {
                            if (rightImg) {
                                const rx = pageWidth - margin - logoW;
                                doc.addImage(rightImg, rightImg.src.toLowerCase().endsWith('.png') ? 'PNG' : 'JPEG', rx,
                                    y - 6, logoW, logoH);
                            }
                        } catch (e) {
                            /* ignore */
                        }

                        // Centered header text
                        doc.setFont('helvetica', 'bold');
                        doc.setFontSize(11);
                        // College Name
                        doc.setTextColor(0, 83, 155); // Set color to blue
                        doc.text("M.Kumarasamy College Of Engineering, Karur-639 113", pageWidth / 2, y + 4, {
                            align: "center"
                        }); // Increased spacing after logos
                        doc.setTextColor(0, 0, 0); // Reset to black
                        doc.setFont("helvetica", "normal");
                        doc.setFontSize(9);
                        // Sub-header
                        doc.text("(An Autonomous Institution Affiliated to Anna University, Chennai)",
                            pageWidth / 2,
                            y + 9, {
                                align: 'center'
                            });
                        doc.setTextColor(0); // Reset back to black
                        doc.setFontSize(9);
                        doc.setFont(undefined, 'bold')
                        doc.text("Overall Discipline Activities", pageWidth / 2, y + 15, {
                            align: "center"
                        });
                        // More spacing between lines
                        doc.setFontSize(9);
                        doc.setFont(undefined, 'bold');
                        const fromDate = document.getElementById('fromDate').value;
                        const toDate = document.getElementById('toDate').value;
                        doc.text(`Action Taken Report (${formatDate(fromDate)} to ${formatDate(toDate)})`, pageWidth /
                            2, y + 20, {
                                align: "center"
                            }); // More spacing before date range

                        // Add more spacing before summary section
                        y += 40;

                        // === Summary & Bar Chart ===
                        // Fetch total students count directly from API so PDF always has correct value.
                        var totalStrength = 0;
                        try {
                            $.ajax({
                                url: 'DC_discipline_api.php?action=highauth_get_total_students',
                                method: 'GET',
                                dataType: 'json',
                                async: false, // synchronous to ensure value available for PDF rendering
                                success: function(resp) {
                                    if (resp && resp.success) {
                                        totalStrength = parseInt(resp.total || 0, 10);
                                    } else if (resp && typeof resp.total !== 'undefined') {
                                        totalStrength = parseInt(resp.total || 0, 10);
                                    } else {
                                        const el = document.getElementById('totalStrength');
                                        totalStrength = el ? parseInt(el.innerText || '0', 10) : 0;
                                    }
                                },
                                error: function() {
                                    const el = document.getElementById('totalStrength');
                                    totalStrength = el ? parseInt(el.innerText || '0', 10) : 0;
                                }
                            });
                        } catch (e) {
                            const el = document.getElementById('totalStrength');
                            totalStrength = el ? parseInt(el.innerText || '0', 10) : 0;
                        }
                        const recordsInPdf = disciplineTable.rows({
                            search: 'applied'
                        }).count();

                        // Calculate data for bar chart: prefer timing label when available
                        const reasonCounts = {};
                        disciplineTable.rows({
                            search: 'applied'
                        }).every(function() {
                            // Use DOM cell text to get the rendered Reason column (safer when HTML present)
                            const node = this.node();
                            const $cells = $(node).find('td');
                            // Heuristic: Issue/Reason is usually in the 5th visible column (index 4)
                            const issueCell = $cells.eq(4);
                            let issueText = issueCell.text() || '';
                            // Normalize newlines and remove leading spaces after breaks
                            issueText = issueText.replace(/\n\s+/g, '\n').trim();

                            // If a Time range exists in the text, extract it to use as the label
                            const timeMatch = issueText.match(/([0-9]{1,2}:[0-9]{2}\s*(?:AM|PM)\s*-\s*[0-9]{1,2}:[0-9]{2}\s*(?:AM|PM))/i);
                            let label;
                            if (timeMatch) {
                                label = timeMatch[1].trim();
                            } else {
                                // fallback to first line (short reason)
                                label = (issueText.split('\n')[0] || issueText).trim();
                            }

                            if (label) {
                                reasonCounts[label] = (reasonCounts[label] || 0) + 1;
                            }
                        });

                        // Create a new canvas for PDF
                        const tempCanvas = document.createElement('canvas');
                        tempCanvas.width = 600;
                        tempCanvas.height = 400;
                        document.body.appendChild(tempCanvas);

                        // Create new chart specifically for PDF
                        new Chart(tempCanvas, {
                            type: 'bar',
                            data: {
                                labels: Object.keys(reasonCounts),
                                datasets: [{
                                    label: 'Count',
                                    data: Object.values(reasonCounts),
                                    backgroundColor: ['#1abc9c', '#2ecc71', '#3498db', '#f39c12',
                                        '#e74c3c'
                                    ]
                                }]
                            },
                            options: {
                                responsive: false,
                                animation: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            stepSize: 1,
                                            font: {
                                                size: 14
                                            }
                                        }
                                    },
                                    x: {
                                        ticks: {
                                            font: {
                                                size: 14
                                            }
                                        }
                                    }
                                }
                            }
                        });

                        const contentWidth = pageWidth - 2 * margin;
                        const halfWidth = (contentWidth - 5) / 2;
                        const boxHeight = 30;
                        const boxY = y;

                        // Left Summary Box
                        doc.setDrawColor(0);
                        doc.rect(margin, boxY, halfWidth, boxHeight);
                        doc.setFont('helvetica', 'bold');
                        doc.setFontSize(13);
                        doc.text("Summary", margin + 5, boxY + 8);
                        doc.setFont('helvetica', 'normal');
                        doc.setFontSize(12);

                        const textY = boxY + 16;
                        doc.text("Total Strength:", margin + 5, textY);
                        doc.text(String(totalStrength), margin + 70, textY);
                        doc.text("Records in Selected Date Range:", margin + 5, textY + 8);
                        doc.text(String(recordsInPdf), margin + 70, textY + 8);

                        // Add the chart image to PDF
                        try {
                            const chartImg = tempCanvas.toDataURL('image/png', 1.0);
                            doc.addImage(chartImg, margin + halfWidth + 5, boxY, halfWidth, 40);
                        } catch (error) {
                            console.error("Error adding chart to PDF:", error);
                        } finally {
                            // Clean up
                            document.body.removeChild(tempCanvas);
                        }

                        // Move cursor below summary/chart
                        y = boxY + boxHeight + 20;

                        // === Table Data ===
                        // Determine header elements from the passed DataTable instance (if provided)
                        const tableNode = (disciplineTable && typeof disciplineTable.table === 'function') ?
                            disciplineTable
                            .table().node() : document.getElementById('dishighauth');
                        const headers = [
                            Array.from(tableNode.querySelectorAll('thead th')).map((th, idx) => idx === 0 ? 'S.No' :
                                th.innerText.trim())
                        ];
                        const occIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'occurrence');
                        const reasonIdxHeader = headers[0].findIndex(h => h && h.toLowerCase() === 'reason');

                        const body = [];
                        let recordCount = 0;

                        // Find reason column index (used to normalize spacing for Time/Place lines)
                        const reasonIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'reason');

                        // Build body rows from the DataTable rows (already filtered by dateRangeSearch)
                        disciplineTable.rows({
                            search: 'applied'
                        }).every(function(rowIdx) {
                            const rowData = [];
                            recordCount++;
                            rowData.push(recordCount); // Sequential S.No
                            $(this.node()).find('td').each(function(index) {
                                if (index === 0) return; // skip original S.No
                                const $cell = $(this);
                                // If cell contains a link (proof), mark as Yes/No
                                if ($cell.find('a').length) {
                                    rowData.push('Yes');
                                    return;
                                }
                                // Normalize Reason cell: read HTML so <br> becomes newline and tags removed for PDF
                                let cellHtml = $cell.html() || '';

                                // Convert <br> tags to newline
                                let cellText = cellHtml.replace(/<br\s*\/?>/gi, '\n');

                                // Remove <strong> and other HTML tags but keep spacing
                                cellText = cellText
                                    .replace(/<\/?strong>/gi, '') // remove strong tags
                                    .replace(/<\/?[^>]+>/g, '') // remove other tags but keep text
                                    .replace(/&nbsp;/g, ' '); // keep spaces

                                // IMPORTANT: DO NOT TRIM → this preserves indentation & alignment exactly
                                // DO NOT touch spaces or line formatting

                                // For Reason column: keep formatting exactly as HTML
                                if (index === reasonIdx) {
                                    // Only fix accidental extra blank lines, but DO NOT trim internal spacing
                                    cellText = cellText.replace(/\n{3,}/g, '\n\n');
                                }

                                // Push final text exactly as-is
                                rowData.push(cellText);

                            });
                            body.push(rowData);
                        });

                        // === Render Table or No Records Message ===
                        let finalY = y;
                        if (!body.length) {
                            doc.setFont('helvetica', 'bold');
                            doc.setFontSize(12);
                            doc.text("No records found for the selected date range.", pageWidth / 2, y, {
                                align: "center"
                            });
                            finalY = y + 10;
                        } else {
                            // Reserve some space at the bottom so autoTable doesn't collide with footer
                            const footerReserve = 18; // mm from bottom (adjust if you want more/less space)
                            const table = doc.autoTable({
                                columnStyles: {
                                    2: {
                                        cellWidth: 20
                                    },
                                    4: {
                                        cellWidth: 42
                                    },
                                    6: {
                                        cellWidth: 15
                                    },
                                    8: {
                                        cellWidth: 20
                                    }
                                },
                                startY: y,
                                head: headers,
                                body: body,
                                theme: 'striped',
                                styles: {
                                    fontSize: 7,
                                    cellPadding: 1,
                                    halign: 'center',
                                    overflow: 'linebreak',
                                    textColor: [0, 0, 0], //black text
                                    lineWidth: 0.1,
                                    fontStyle: 'normal'
                                },
                                headStyles: {
                                    fillColor: [40, 116, 166],
                                    textColor: [255, 255, 255], // White text for header
                                    fontStyle: 'bold',
                                    halign: 'center'
                                },

                                didParseCell: function(data) {
                                    if (data.section === 'body') {
                                        if (occIdx >= 0) {
                                            const val = data.row && Array.isArray(data.row.raw) ? parseInt(
                                                String(data.row.raw[occIdx]).trim(), 10) : NaN;
                                            if (!isNaN(val) && val > 6) {
                                                data.cell.styles.fillColor = [255, 204, 204];
                                            }
                                        }

                                        // Left-align Reason column in the PDF table
                                        if (reasonIdxHeader >= 0 && data.column && data.column.index === reasonIdxHeader) {
                                            data.cell.styles.halign = 'left';
                                            // ensure text doesn't get centered vertically
                                            data.cell.styles.valign = 'top';
                                        }
                                    }
                                },
                                margin: {
                                    left: margin,
                                    right: margin,
                                    bottom: footerReserve
                                },
                                tableWidth: 'auto'
                            });
                            //finalY = doc.lastAutoTable.finalY + 8;
                        }

                        // === Footer: timestamp left + page numbers right on every page ===
                        doc.setFont('helvetica', 'italic', 'bold');
                        doc.setFontSize(7);
                        doc.setTextColor(0); // black color

                        // Determine page size helpers
                        var computedPageWidth = (typeof pageWidth !== 'undefined') ? pageWidth : (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getWidth ? doc.internal.pageSize.getWidth() : doc.internal.pageSize.width)) || 210;
                        var computedPageHeight = (typeof pageHeight !== 'undefined') ? pageHeight : (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getHeight ? doc.internal.pageSize.getHeight() : doc.internal.pageSize.height)) || 297;

                        // Get total pages (compatible with different jspdf builds)
                        var totalPages = 1;
                        if (doc && typeof doc.getNumberOfPages === 'function') {
                            try {
                                totalPages = doc.getNumberOfPages();
                            } catch (e) {
                                /* ignore */
                            }
                        } else if (doc && doc.internal && typeof doc.internal.getNumberOfPages === 'function') {
                            try {
                                totalPages = doc.internal.getNumberOfPages();
                            } catch (e) {
                                /* ignore */
                            }
                        } else if (doc && doc.internal && doc.internal.pages) {
                            try {
                                totalPages = Object.keys(doc.internal.pages).length;
                            } catch (e) {
                                /* ignore */
                            }
                        }

                        // Footer Y position (10mm from bottom). Using mm units in most jsPDF setups.
                        var footerY = computedPageHeight - 10;

                        // Prepare a single timestamp in DD-MM-YYYY hh:mm:ss AM/PM format and stamp on every page
                        (function() {
                            var now = new Date();
                            var dd = String(now.getDate()).padStart(2, '0');
                            var mm = String(now.getMonth() + 1).padStart(2, '0');
                            var yyyy = now.getFullYear();
                            var hr = now.getHours();
                            var ampm = hr >= 12 ? 'PM' : 'AM';
                            hr = hr % 12;
                            hr = hr ? hr : 12; // convert 0 to 12
                            var hh = String(hr).padStart(2, '0');
                            var min = String(now.getMinutes()).padStart(2, '0');
                            var sec = String(now.getSeconds()).padStart(2, '0');
                            var ts = dd + '-' + mm + '-' + yyyy + ' ' + hh + ':' + min + ':' + sec + ' ' + ampm;

                            for (var p = 1; p <= totalPages; p++) {
                                try {
                                    doc.setPage(p);
                                } catch (e) {
                                    /* setPage may not exist on some builds */
                                }
                                // Left: timestamp (identical on every page)
                                doc.text('Generated by KR Connect on: ' + ts, margin, footerY);
                                // Right: page numbering
                                doc.text('Page ' + p + ' of ' + totalPages, computedPageWidth - margin, footerY, {
                                    align: 'right'
                                });
                            }
                        })();

                        // === Save PDF ===
                        const fileName = `discipline_report_${tsForFile()}.pdf`;
                        doc.save(fileName);
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'success',
                                title: 'PDF Downloaded',
                                text: `✅ ${recordCount} Records saved as:\n${fileName}`,
                                timer: 2500,
                                showConfirmButton: false
                            });
                        } else {
                            alert('PDF Downloaded\n' + recordCount + ' records saved as: ' + fileName);
                        }

                    } catch (error) {
                        alert("Error generating PDF. Please check the console.");
                        console.error(error);
                    }
                }

                // Render pie chart with fix for labels (reason)
                function renderPieChart(data) {
                    new Chart(document.getElementById('pieChart'), {
                        type: 'pie',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                data: data.data,
                                backgroundColor: ['#07f36aff', '#0b97f5ff', '#fa9d08ff', '#ec1c05ff']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }

                // Render bar chart with safe labels
                function renderBarChart(data) {
                    if (!data || !data.labels || !data.data) {
                        console.warn('Invalid reasonCounts data for bar chart');
                        return;
                    }
                    new Chart(document.getElementById('barChart2'), {
                        type: 'bar',
                        data: {
                            labels: data.labels.map(label => label || 'Unknown Reason'),
                            datasets: [{
                                label: 'Count',
                                data: data.data,
                                backgroundColor: ['#1abc9c', '#2ecc71', '#3498db', '#f39c12', '#e74c3c']
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                }

                // Populate discipline table with sequential S.No
                function populateDisciplineTable(data) {
                    const tbody = $('#dishighauth tbody');
                    tbody.empty();

                     let index=1;
                    data.forEach(row => {
                        // Always display the action_taken text. If empty, show a muted dash.
                        const actionCellHtml = (row.action_taken && String(row.action_taken).trim() !== '') ?
                            row.action_taken : `<span class="text-muted">-</span>`;

                        // Normalize file URL: backend may already store 'uploads/...' or full URL
                        let fileUrl = '';
                        if (row.proof) {
                            fileUrl = row.proof;
                        } else if (row.file_upload) {
                            if (typeof row.file_upload === 'string' && (row.file_upload.startsWith('discipline/normal_records/') ||
                                    row.file_upload.startsWith('/') || row.file_upload.startsWith('http'))) {
                                fileUrl = row.file_upload;
                            } else {
                                fileUrl = 'discipline/normal_records/' + row.file_upload;
                            }
                        } else {
                            fileUrl = '';
                        }

                        const proofLink = fileUrl ?
                            `<a href="#" data-bs-toggle="modal" data-bs-target="#proofModal" data-file-url="${fileUrl}"><i class="fa fa-eye eye-icon"></i></a>` :
                            `<i class="fa fa-eye-slash text-muted" title="No proof available"></i>`;

                        const status = row.status || '';
                        const badgeClass = status === 'Closed' ? 'bg-success' : status === 'Pending' ?
                            'bg-warning' :
                            'bg-secondary';
                        const entryDate = formatDate(row.entry_date);
                        const rawClose = row.close_date || row.closed_date || row.closeDate || row.closedDate || '';
                        let closeDate = formatDate(rawClose);
                        if (closeDate === '-' && status === 'Closed') {
                            const fallback = row.updated_at || row.modified_at || row.entry_date || '';
                            closeDate = formatDate(fallback);
                        }

                        //color based on occurrence
                        const occ = parseInt(row.occurrence, 10) || 0;
                        const rowClass = occ > 6 ? 'table-danger' : '';
                        //end color based on occurrence
                        // build reason cell with issue, reason, time, and place details if available
                        let reasonCell = row.issue_name || '';
                        // Add reason if it exists
                        if (row.reason) {
                            reasonCell += `<br><strong>Reason:</strong> ${escapeHtml(row.reason)}`;
                        }
                        // Add time and place if they exist. Prefer human-readable `timing_name` returned by the API;
                        // fall back to `t_id` when timing_name is not available.
                        if (row) {
                            const timeVal = (row.timing_name && String(row.timing_name).trim() !== '') ? row.timing_name : (row.t_id != null ? row.t_id : '');
                            if (timeVal) {
                                reasonCell += `<br><strong>Time:</strong> ${escapeHtml(timeVal)}`;
                            }
                            if (row.remarks != null && String(row.remarks).trim() !== '') {
                                reasonCell += `<br><strong>Place:</strong> ${escapeHtml(row.remarks)}`;
                            }
                        }
                       
                        const tr = `
              //color based on occurrence
                    <tr class='${rowClass}'>
                    //end color based on occurrence
                        <td>${index++}</td>
                <td>${row.sreg_no}</td>
                <td>${row.s_name}</td>
                <td>${row.year}</td>
                <td class="text-start">${reasonCell}</td>
                <td>${row.occurrence}</td>
                <td id='action-cell-${row.s_id}'>${actionCellHtml}</td>
                <td>${proofLink}</td>
                <td>${row.mentor || '-'}</td>
                <td>${entryDate}</td>
                <td>${closeDate}</td>
                <td><span class='badge ${badgeClass}'>${row.status}</span></td>
            
            </tr>`;

                        tbody.append(tr);
                    });

                    if (window.academicTable) window.academicTable.destroy();
                    window.academicTable = $('#dishighauth').DataTable({
                        pageLength: 10,
                        responsive: true
                    });

                    // Recalculate S.No on every draw/order/search so numbering stays 1..N
                    window.academicTable.on('order.dt search.dt draw.dt', function() {
                        try {
                            const info = window.academicTable.page.info();
                            // Number rows continuously across pages (start index + position on current page)
                            window.academicTable.column(0, {
                                page: 'current'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1 + (info.start || 0);
                            });
                        } catch (e) {
                            // fallback: number visible rows 1..n
                            window.academicTable.column(0, {
                                page: 'current'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    }).draw();
                }

                $(document).ready(function() {
                    loadSuspensionData();

                    let exportType = '';
                    let dateRangeSearch = null;

                    function loadInitialData() {
                        $.ajax({
                            url: 'DC_discipline_api.php',
                            type: 'POST',
                            data: {
                                action: 'get_highauth_initial_data'
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    // Count pending cases
                                    const pendingCount = (response.data.disciplineData || []).filter(
                                        item =>
                                        item.status === 'Pending'
                                    ).length;
                                    $('#pendingCount').text(pendingCount);

                                    //alert
                                    if (pendingCount > 0 && window.Swal) {
                                        Swal.fire({
                                            toast: true,
                                            position: 'top-end',
                                            icon: 'warning',
                                            title: pendingCount + ' Pending Case' + (
                                                pendingCount > 1 ? 's' : ''),
                                            showConfirmButton: false,
                                            timer: 4000,
                                            timerProgressBar: true
                                        });
                                    }
                                    //alert ends 
                                    // -------------------
                                    // Table: show all records
                                    // -------------------
                                    populateDisciplineTable(response.data.disciplineData);

                                    // -------------------
                                    // Charts: only today's entries
                                    // -------------------
                                    const today = new Date();
                                    const todayStr = today.getFullYear() + '-' +
                                        String(today.getMonth() + 1).padStart(2, '0') + '-' +
                                        String(today.getDate()).padStart(2, '0');

                                    const todayData = (response.data.disciplineData || []).filter(
                                        item => {
                                            if (!item.entry_date) return false;
                                            return item.entry_date.substring(0, 10) === todayStr;
                                        });

                                    // --- Reason counts for bar chart ---
                                    const reasonMap = {};
                                    todayData.forEach(item => {
                                        // Prefer timing label for chart; fallback to issue_name
                                        const reason = (item.timing_name && String(item.timing_name).trim() !== '') ? item.timing_name : (item.issue_name || 'Unknown');
                                        reasonMap[reason] = (reasonMap[reason] || 0) + 1;
                                    });
                                    const reasonLabels = Object.keys(reasonMap);
                                    const reasonCounts = Object.values(reasonMap);

                                    // --- Year counts for pie chart ---
                                    const yearMap = {};
                                    todayData.forEach(item => {
                                        const year = item.year || 'Unknown';
                                        yearMap[year] = (yearMap[year] || 0) + 1;
                                    });
                                    const yearLabels = Object.keys(yearMap);
                                    const yearCounts = Object.values(yearMap);

                                    // --- Render charts ---
                                    renderPieChart({
                                        labels: yearLabels.length ? yearLabels : [
                                            'No Data Today'
                                        ],
                                        data: yearCounts.length ? yearCounts : [0]
                                    });
                                    renderBarChart({
                                        labels: reasonLabels.length ? reasonLabels : [
                                            'No Data Today'
                                        ],
                                        data: reasonCounts.length ? reasonCounts : [0]
                                    });

                                    // --- Update summary ---
                                    if (window.academicTable) {
                                        window.academicTable.summaryData = {
                                            totalStrength: response.data.totalStrength || 0,
                                            todaysCount: todayData.length
                                        };
                                    }

                                } else {
                                    alert('Error fetching data: ' + response.error);
                                }
                            },
                            error: function() {
                                alert('Server communication error');
                            }
                        });
                    }

                    loadInitialData();

                    (function setDefaultDisciplineFilter() {
                        const todayStr = new Date().toISOString().split('T')[0];
                        currentDisciplineFilter = {
                            from: todayStr,
                            to: todayStr
                        };
                        applyDisciplineFilter(currentDisciplineFilter.from, currentDisciplineFilter.to);
                    })();

                    function initializeDateRangeFilter() {
                        const today = new Date().toISOString().split('T')[0];
                        $('#filterFromDate').val(today);
                        $('#filterToDate').val(today);
                        $('#filterFromDate').attr('max', today);
                        $('#filterToDate').attr('max', today);
                    }

                    initializeDateRangeFilter();

                    // Apply filter when button is clicked
                    $('#filterApplyBtn').on('click', function() {
                        const fromDate = $('#filterFromDate').val();
                        const toDate = $('#filterToDate').val();

                        if (!fromDate || !toDate) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Missing Dates',
                                text: 'Please select both From and To dates'
                            });
                            return;
                        }

                        if (new Date(toDate) < new Date(fromDate)) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Invalid Date Range',
                                text: 'To Date must be after From Date'
                            });
                            return;
                        }

                        currentDisciplineFilter = {
                            from: fromDate,
                            to: toDate
                        };
                        applyDisciplineFilter(currentDisciplineFilter.from, currentDisciplineFilter.to);
                    });

                    $('#filterResetBtn').on('click', function() {
                        initializeDateRangeFilter();
                        const todayStr = new Date().toISOString().split('T')[0];
                        currentDisciplineFilter = {
                            from: todayStr,
                            to: todayStr
                        };
                        applyDisciplineFilter(currentDisciplineFilter.from, currentDisciplineFilter.to);
                    });

                    function applyDisciplineFilter(fromDate, toDate) {
                        fromDate = fromDate || $('#filterFromDate').val();
                        toDate = toDate || $('#filterToDate').val();

                        const fromDateObj = new Date(fromDate);
                        fromDateObj.setHours(0, 0, 0, 0);
                        const toDateObj = new Date(toDate);
                        toDateObj.setHours(23, 59, 59, 999);

                        if (window.disciplineDateFilter) {
                            $.fn.dataTable.ext.search.pop();
                        }

                        window.disciplineDateFilter = function(settings, data) {
                            if (settings.nTable.id !== 'dishighauth') return true;

                            const entryDateStr = data[9];
                            const closeDateStr = data[10];

                            const dateToCheck = entryDateStr && entryDateStr !== '-' ? entryDateStr :
                                closeDateStr;

                            if (!dateToCheck || dateToCheck === '-') return false;

                            const parts = dateToCheck.split('/');
                            if (parts.length !== 3) return false;
                            const d = new Date(parts[2], parts[1] - 1, parts[0]);

                            return d >= fromDateObj && d <= toDateObj;
                        };

                        $.fn.dataTable.ext.search.push(window.disciplineDateFilter);

                        if (window.academicTable) {
                            window.academicTable.draw();
                        }

                        const fromStr = formatDate(fromDate);
                        const toStr = formatDate(toDate);
                        $('#filterInfoText').text(`Showing records from ${fromStr} to ${toStr}`);
                        $('#filterInfo').show();
                    }




                    // Your existing initialization code (loadSuspensionData etc) ...
                    // === Open Action Modal (Auto-fetch occurrence from table) ===
                    $(document).on('click', '.open-action-modal', function() {
                        const button = $(this);
                        const id = button.data('id');
                        const regNo = button.data('reg-no');
                        const sName = button.data('s-name');

                        // Find the occurrence from the same table row (6th column - index 5)
                        const occurrence = button.closest('tr').find('td:nth-child(6)').text().trim();

                        // Fill modal fields
                        $('#recordIdInput').val(id);
                        $('#studentId').text(regNo);
                        $('#studentName').text(sName);
                        $('#occurrenceCount').text(occurrence);
                        $('#actionTakenText').val('');

                        // Show the modal
                        $('#actionModal').modal('show');
                    });


                    // === Save Action Taken ===
                    $('#actionForm').on('submit', function(e) {
                        e.preventDefault();

                        const id = $('#recordIdInput').val();
                        const actionTaken = $('#actionTakenText').val().trim();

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
                                id: id,
                                action_taken: actionTaken
                            }),
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    // Hide modal
                                    const modalEl = document.getElementById('actionModal');
                                    const modalInstance = bootstrap.Modal.getInstance(modalEl);
                                    modalInstance.hide();

                                    // Update table cell text
                                    $('#action-cell-' + id).text(actionTaken);

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Remarked',
                                        text: 'Remark Saved Successfully',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Save Failed',
                                        text: 'Failed to save remark: ' + response
                                            .error,
                                        timer: 3000,
                                        showConfirmButton: false
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Server Error',
                                    text: 'Server error while saving remark.',
                                    timer: 3000,
                                    showConfirmButton: false
                                });
                            }
                        });
                    });

                    // Toggle Dashboard and Records view with breadcrumb update
                    const dashboardSection = $("#content");
                    const recordsSection = $("#contentToPrint");
                    const toggleBtn = $("#openDashboard");
                    const breadcrumb = $("#breadcrumbNav li.breadcrumb-item");

                    dashboardSection.show();
                    recordsSection.hide();
                    toggleBtn.html('<i class="fas fa-folder-open me-2"></i> View Records');
                    toggleBtn.removeClass("btn-danger").addClass("btn-success");
                    breadcrumb.text("Dashboard");

                    toggleBtn.on("click", function() {
                        if (dashboardSection.is(":visible")) {
                            dashboardSection.hide();
                            recordsSection.show();
                            toggleBtn.html('<i class="fas fa-arrow-left me-2"></i> Back to Dashboard');
                            toggleBtn.removeClass("btn-success").addClass("btn-danger");
                            breadcrumb.text("View Records");
                        } else {
                            recordsSection.hide();
                            dashboardSection.show();
                            toggleBtn.html('<i class="fas fa-folder-open me-2"></i> View Records');
                            toggleBtn.removeClass("btn-danger").addClass("btn-success");
                            breadcrumb.text("Dashboard");
                        }
                    });

                    // Export buttons
                    // Top-level buttons now open the date-range modal and set `window.exportTarget` inline.
                    // Provide a global helper that the modal's Download-as buttons call.
                    window.downloadRangeAs = function(format) {
                        // `exportType` is declared in this scope above; set it then trigger the existing handler
                        exportType = format;
                        $('#downloadBtn').trigger('click');
                    };

                    // Date range modal shown: pre-fill with current filter or today (HOD-like behavior)
                    $('#dateRangeModal').on('shown.bs.modal', function() {
                        $('#dateWarning').hide();
                        const todayStr = new Date().toISOString().split('T')[0];
                        if (window.currentDisciplineFilter && window.currentDisciplineFilter.from) {
                            $('#fromDate').val(window.currentDisciplineFilter.from);
                        } else {
                            $('#fromDate').val(todayStr);
                        }

                        if (window.currentDisciplineFilter && window.currentDisciplineFilter.to) {
                            $('#toDate').val(window.currentDisciplineFilter.to);
                        } else {
                            $('#toDate').val(todayStr);
                        }
                        $('#fromDate').focus();
                    });

                    // Helper to open the date-range modal for exports (uses Bootstrap 5 API)
                    window.openExportModal = function(target, label) {
                        window.exportTarget = target;
                        $('#exportTargetLabel').text(label || '');
                        const modalEl = document.getElementById('dateRangeModal');
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    };

                    $('#downloadBtn').off('click').on('click', function() {
                        const fromStr = $('#fromDate').val();
                        const toStr = $('#toDate').val();

                        if (!fromStr || !toStr) {
                            alert('Please select both dates.');
                            return;
                        }

                        const fromDate = new Date(fromStr);
                        fromDate.setHours(0, 0, 0, 0);
                        const toDate = new Date(toStr);
                        toDate.setHours(23, 59, 59, 999);

                        if (toDate < fromDate) {
                            $('#dateWarning').show();
                            return;
                        }

                        const modalEl = document.getElementById('dateRangeModal');
                        (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl)).hide();
                        $('#dateWarning').hide();

                        if (dateRangeSearch) {
                            $.fn.dataTable.ext.search.pop();
                            dateRangeSearch = null;
                        }

                        // Determine target table and compute date check based on correct columns:
                        // - For `academic` (discipline) prefer Entry Date (col 9) else Close Date (col 10)
                        // - For `suspension` use Enquiry Date (col 5)
                        const target = window.exportTarget || 'discipline';

                        dateRangeSearch = function(settings, data) {
                            try {
                                if (target === 'discipline') {
                                    const entryDateStr = data[9];
                                    const closeDateStr = data[10];
                                    const dateToCheck = (entryDateStr && entryDateStr !== '-') ?
                                        entryDateStr : closeDateStr;
                                    if (!dateToCheck || dateToCheck.trim() === '' || dateToCheck ===
                                        '-') return false;
                                    const parts = dateToCheck.split('/');
                                    if (parts.length !== 3) return false;
                                    const d = new Date(parts[2], parts[1] - 1, parts[0]);
                                    return d >= fromDate && d <= toDate;
                                } else {
                                    const dateStr = data[5]; // Enquiry Date column for suspension table
                                    if (!dateStr || dateStr.trim() === '' || dateStr === '-')
                                        return false;
                                    const parts = dateStr.split('/');
                                    if (parts.length !== 3) return false;
                                    const d = new Date(parts[2], parts[1] - 1, parts[0]);
                                    return d >= fromDate && d <= toDate;
                                }
                            } catch (err) {
                                // If parsing fails, do not match the row
                                return false;
                            }
                        };

                        $.fn.dataTable.ext.search.push(dateRangeSearch);

                        // pick the right DataTable instance
                        const tableRef = (target === 'suspension') ? window.highauthsuspensionTable : window
                            .academicTable;
                        if (tableRef) {
                            tableRef.one('draw.dt', function() {
                                setTimeout(function() {
                                    const filteredCount = tableRef.rows({
                                        search: 'applied'
                                    }).count();
                                    if (filteredCount === 0) {
                                        alert(
                                            'No records in selected date range. Download skipped.'
                                        );
                                    } else {
                                        try {
                                            if (exportType === 'excel') {
                                                generateExcel(tableRef);
                                            } else if (exportType === 'pdf') {
                                                // For PDF, existing generatePdf expects the academic table structure; it will still work for suspension
                                                generatePdf(tableRef, tableRef.summaryData);
                                            }
                                        } catch (e) {
                                            console.error('Export failed:', e);
                                            alert(
                                                'Export failed. See console for details.'
                                            );
                                        }
                                    }
                                    // cleanup
                                    if (dateRangeSearch) {
                                        $.fn.dataTable.ext.search.pop();
                                        dateRangeSearch = null;
                                    }
                                    setTimeout(() => tableRef.draw(), 100);
                                }, 100);
                            });
                            tableRef.draw();
                        }
                    });

                    // Proof modal helpers
                    function showAltText() {
                        document.getElementById('proofImage').style.display = 'none';
                        document.getElementById('altText').style.display = 'block';
                    }

                    $('#proofModal').on('show.bs.modal', function(event) {
                        const button = $(event.relatedTarget);
                        const fileUrl = button.attr('data-file-url') || '';
                        const ext = fileUrl ? fileUrl.split('.').pop().toLowerCase() : '';

                        const img = document.getElementById('proofImage');
                        const altText = document.getElementById('altText');

                        img.style.display = 'none';
                        altText.style.display = 'none';
                        img.src = '';

                        if (!fileUrl) {
                            $('#proofImage').hide();
                            $('#altText').text('No proof available.').show();
                            return;
                        }

                        if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                            img.src = fileUrl;
                            img.style.display = 'inline';
                        } else if (ext === 'pdf') {
                            $('#proofImage').hide();
                            $('#altText').html(`
              <iframe src="${fileUrl}" class="w-100" style="height:80vh;" frameborder="0"></iframe>
            `).show();
                        } else {
                            $('#proofImage').hide();
                            $('#altText').text('Preview not available.').show();
                        }
                    });

                    $('#proofModal').on('hidden.bs.modal', function() {
                        $('#proofImage').attr('src', '');
                        $('#altText').hide();
                    });
                });
                document.addEventListener('DOMContentLoaded', function() {
                    const fromDate = document.getElementById('fromDate');
                    const toDate = document.getElementById('toDate');

                    // Get today's date in YYYY-MM-DD format
                    const today = new Date().toISOString().split('T')[0];

                    // Allow any past date but disable future ones
                    fromDate.setAttribute('max', today);
                    toDate.setAttribute('max', today);

                    // Optional: make sure "toDate" can't be before "fromDate"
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




                //high authority search discipline records
                $(document).ready(function() {
                    create_report_datatable('#highauth_searchdetails_Table');

                    // Prevent Enter key from triggering submit or filter
                    $('#highauth_search_sregInput').on('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            return false;
                        }
                    });

                    // Filter button
                    $('#highauth_search_filterBtn').click(function() {
                        let sreg_no = $('#highauth_search_sregInput').val().trim();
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
                    $('#highauth_search_resetBtn').click(function() {
                        $('#highauth_search_sregInput').val('');
                        // Clear the table and keep it empty after reset
                        DisplayTable([]);
                    });
                });

                // Initialize datatable
                function create_report_datatable(tableid) {
                    // destroy existing instance safely
                    if ($.fn.DataTable.isDataTable(tableid)) {
                        try {
                            $(tableid).DataTable().clear().destroy();
                        } catch (e) {
                            try {
                                $(tableid).DataTable().destroy();
                            } catch (er) {
                                /* ignore */
                            }
                        }
                    }

                    // create datatable with horizontal scroll for all screens
                    const dt = $(tableid).DataTable({
                        searching: true,
                        paging: true,
                        ordering: true,
                        destroy: true,
                        responsive: false, // rely on horizontal scroll instead of responsive column hiding
                        scrollX: true,
                        scrollCollapse: true,
                        autoWidth: true,
                        pageLength: 10
                    });

                    // store reference to allow manual recalc later
                    window.highauthSearchTable = dt;

                    // Ensure columns/layout recalc after initialization so layout is correct
                    try {
                        dt.columns.adjust();
                    } catch (e) {
                        console.debug('DataTable columns adjust failed:', e);
                    }

                    return dt;
                }

                // Destroy datatable before reloading
                function destroy_report_datatable(tableid) {
                    if ($.fn.DataTable.isDataTable(tableid)) {
                        try {
                            $(tableid).DataTable().clear().destroy();
                        } catch (e) {
                            try {
                                $(tableid).DataTable().destroy();
                            } catch (er) {
                                /* ignore */
                            }
                        }
                    }
                }

                // Load all records initially
                function load_all_records() {
                    $.ajax({
                        url: 'DC_discipline_api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'highauth_read_all_records'
                        },
                        success: function(response) {
                            DisplayTable(response.data);
                        },
                        error: function(xhr) {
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
                            action: 'highauth_filter_by_sreg',
                            operation: 'filter',
                            sreg_no: sreg_no
                        },
                        success: function(response) {
                            DisplayTable(response.data);
                        },
                        error: function(xhr) {
                            console.log('Error filtering records:', xhr.responseText);
                        }
                    });
                }

                // Display the table data
                function DisplayTable(data) {
                    let tableid = "#highauth_searchdetails_Table";
                    let bodyid = "#highauth_searchstudent_table_body";
                    destroy_report_datatable(tableid);
                    $(bodyid).empty();

                    if (!data || data.length === 0) {
                        // Leave table empty until user provides a filter
                        create_report_datatable(tableid);
                        return;
                    }

                    let sno = 1;
                    data.forEach(item => {
                        // build reason cell: prefer timing_name (or t_id) and render as Timebased block
                        let reasonCell = '';

                        const hasTiming = (item && ((item.timing_name && String(item.timing_name).trim() !== '') ||
                            (item.t_id && String(item.t_id).trim() !== '')));
                        if (hasTiming) {
                            reasonCell = 'Timebased';
                            const timeVal = (item.timing_name && String(item.timing_name).trim() !== '') ? item
                                .timing_name : (item.t_id || '');
                            if (timeVal) reasonCell += `<br><strong>Time: </strong>${escapeHtml(timeVal)}`;
                            const placeVal = (item.remarks && String(item.remarks).trim() !== '') ? item.remarks : (
                                item.place || '');
                            if (placeVal) reasonCell += `<br><strong>Place: </strong>${escapeHtml(placeVal)}`;
                        } else {
                            reasonCell = escapeHtml(item.issue_name || item.issue || '');
                            // Add reason if it exists
                            if (item.reason && String(item.reason).trim() !== '') {
                                reasonCell += `<br><strong>Reason: </strong>${escapeHtml(item.reason)}`;
                            }
                        }

                        // Color the status text: green for Closed, red for Pending
                        const rawStatus = (item.status || '').toString();
                        let statusHtml = escapeHtml(rawStatus) || '';
                        if (rawStatus.toLowerCase() === 'closed') {
                            statusHtml = `<span class="text-success fw-bold">${escapeHtml(rawStatus)}</span>`;
                        } else if (rawStatus.toLowerCase() === 'pending') {
                            statusHtml = `<span class="text-danger fw-bold">${escapeHtml(rawStatus)}</span>`;
                        }

                        $(bodyid).append(`
                <tr>
                    <td><div class="px-1 text-nowrap">${sno++}</div></td>
             
                    <td><div class="px-1 text-nowrap">${escapeHtml(item.s_name) || '-'}</div></td>
                    <td><div class="px-1 text-nowrap">${formatDateToDDMMYYYY(item.entry_date)}</div></td>
                    <td><div class="px-1 text-nowrap">${reasonCell}</div></td>
                    <td><div class="px-1 text-nowrap">${escapeHtml(item.occurrence) || ''}</div></td>
                    <td><div class="px-1 text-nowrap">${formatDateToDDMMYYYY(item.close_date)}</div></td>
                    <td><div class="px-1 text-nowrap">${escapeHtml(item.action_taken) || ''}</div></td>
                    <td><div class="px-1 text-nowrap">${escapeHtml(item.mentor) || ''}</div></td>
                    <td><div class="px-1 text-nowrap">${statusHtml || ''}</div></td>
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
            </script>
</body>

</html>