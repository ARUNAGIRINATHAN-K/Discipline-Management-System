<?php
include 'db_helpers.php';   // ← Add this line

// Your existing code starts here...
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
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.24.0/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>
    <!-- load datalabels AFTER Chart.js so it can register as a plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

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

        .sidebar.collapsed+.content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* When `body.sidebar-collapsed` is present we collapse into a slim
           rail (showing icons). Content/topbar/footer align to the collapsed
           width so they appear to expand into the freed space (matches screenshot). */
        body.sidebar-collapsed .content {
            margin-left: var(--sidebar-collapsed-width);
            /* content takes collapsed rail width */
            transition: margin-left 0.25s ease;
        }

        /* Move topbar/footer to sit after the slim rail when collapsed */
        body.sidebar-collapsed .topbar {
            left: var(--sidebar-collapsed-width) !important;
            transition: left 0.25s ease;
        }

        body.sidebar-collapsed .footer {
            left: var(--sidebar-collapsed-width) !important;
            transition: left 0.25s ease;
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

        .table-title {
            margin: 0.5rem;
            margin-left: 0rem;
            margin-bottom: 1rem;
            line-height: 1.2;
            font-size: 1.5rem;
            font-weight: 600;

        }



        .gradient-header {
            --bs-table-bg: transparent;
            --bs-table-color: white;
            background: linear-gradient(135deg, #4CAF50, #2196F3) !important;

            text-align: center;
            font-size: 0.9em;


        }

        /* Unlock tables (moved from IQAC) */
        #dcUnlockRemarkTable,
        #dcUnlockCloseTable {
            table-layout: auto;
            vertical-align: middle;
        }

        #dcUnlockRemarkTable th,
        #dcUnlockRemarkTable td,
        #dcUnlockCloseTable th,
        #dcUnlockCloseTable td {
            white-space: nowrap !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            vertical-align: middle;
        }


        td {
            text-align: left;
            font-size: 0.9em;
            vertical-align: middle;
            /* For vertical alignment */
        }

        /* Increase Reason column width and allow wrapping for long content */
        #Currentday_dprec_table td:nth-child(8) {
            min-width: 180px;
            max-width: 280px;
            width: 150px;
            white-space: normal;
            word-break: break-word;
        }

        #Currentday_dprec_table td:nth-child(3) {
            min-width: 100px;
            max-width: 180px;
            width: 100px;
            white-space: normal;
            word-break: break-word;
        }

        /* Increase Entry column width and allow wrapping for long content */
        #detailsTable11 td:nth-child(3) {
            min-width: 80px;

            max-width: 280px;

            width: 80px;

            white-space: normal;

            word-break: break-word;

        }

        #detailsTable11 td:nth-child(4) {
            min-width: 120px;

            max-width: 300px;

            width: 250px;

            white-space: normal;

            word-break: break-word;

        }

        #detailsTable11 td:nth-child(5) {
            min-width: 80px;

            max-width: 280px;

            width: 80px;

            white-space: normal;

            word-break: break-word;

        }


        #detailsTable11 td:nth-child(9) {
            min-width: 50px;

            max-width: 280px;

            width: 50px;
            white-space: normal;

            word-break: break-word;

        }



        #detailsTable11 td:nth-child(8) {
            min-width: 200px;

            max-width: 300px;

            width: 250px;

            white-space: normal;

            word-break: break-word;

        }


        /*datatable - excel export button styling */
        #Currentday_dprec_table_wrapper .dt-buttons .dt-button {
            background-color: #006241 !important;
            color: white !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-weight: bold !important;
            border: none !important;
        }

        #Currentday_dprec_table_wrapper .dt-buttons {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        /* Reason column in report details: fixed width and wrap */
        /*change -line 273,274*/
        #report_detailsTable td:nth-child(8),
        #report_detailsTable th:nth-child(8) {
            min-width: 180px;
            max-width: 250px;
            width: 150px;
            white-space: normal;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* change - line 283-291*/
        #report_detailsTable td:nth-child(10),
        #report_detailsTable th:nth-child(10) {
            min-width: 180px;
            max-width: 250px;
            width: 150px;
            white-space: normal;
            word-break: break-word;
            overflow-wrap: break-word;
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
            padding: 0px;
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

        .sidebar.collapsed+.content .loader-container {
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


            display: flex;
            justify-content: space-between;
            align-items: center;

        }

        .breadcrumb-area .breadcrumb {
            margin-bottom: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: #224abe;
        }


        .tabs-icon-link {

            font-size: 1.2rem;
            color: #fff;

            padding: 5px;
            text-decoration: none;
            padding-right: 20px;
        }

        .tabs-icon-link:hover {
            color: #ddd;

        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="content">

        <div class="loader-container" id="loaderContainer">
            <div class="loader"></div>
        </div>

        <!-- Topbar -->
        <?php include 'topbar.php'; ?>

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
        <div class="container-fluid" id="content-area-main"></div>

        <!-- ------------------------------
    || Discipline Dashboard -> section ||
    ------------------------------ -->


        <div id="DC_dashboard_section" class="container-fluid" style="margin-bottom:0px;">
            <!-- Breadcrumb -->
            <div class="breadcrumb-area custom-gradient ">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Discipline Corner</li>
                    </ol>
                </nav>
                <a href="" class="tabs-icon-link" title="Go to Tabs Page" id="DC-tabs-anchortag">

                    <i class="fa-solid fa-layer-group text-dark" style="color:#212529;"></i>
                </a>
            </div>

            <!-- ------------------------------
    || Discipline Dashboard ||
    ------------------------------ -->
            <div class="tab-content" style="border:0; box-shadow:none; background-color:inherit; margin-top:0px;">
                <div class="container-fluid ">
                    <h3 class="text-center mb-4 fw-bold text-success">Student Discipline Dashboard</h3>
                    <div class="card  mb-4 mt-2 pt-3">
                        <div class="card-body">
                            <div class="row d-flex">
                                <div class="col-md-4">
                                    <div class="card shadow-sm p-3 h-100 dashboard-cards"
                                        style="background: linear-gradient(135deg, #ff9e00,#ff7b00)">
                                        <div class="card-body text-center">
                                            <div class="text-white  fw-bold"> Total Entries :<br> <span
                                                    class="display-4 fw-bold" id="total_entries">0</span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card shadow-sm p-3 h-100 dashboard-cards"
                                        style="background: linear-gradient(135deg, #e63946,#d90429);">
                                        <div class="card-body text-center">
                                            <div class="text-white  fw-bold">Pending :<br><span
                                                    class="display-4 fw-bold" id="pending_entries">0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card shadow-sm p-3 h-100 dashboard-cards"
                                        style=" background: linear-gradient(135deg, #2ec4b6,#06d6a0);">
                                        <div class="card-body text-center ">
                                            <div class="text-white fw-bold">Closed : <br> <span
                                                    class="display-4 fw-bold" id="closed_entries">0</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- validated pane moved to tabs section -->
                    </div>

                    <div class="card mb-4 mt-2 pt-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 mb-4">
                                    <div class="card shadow-sm p-0">

                                        <div class="card-body chart-container">
                                            <canvas id="deptwise-chart"></canvas>
                                            <div id="dept-chart-no-record-div">
                                                <h3>no records found! </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 mb-4">
                                    <div class="card shadow-sm p-0">

                                        <div class="card-body chart-container">
                                            <canvas id="yearwise-chart"></canvas>
                                            <div id="year-chart-no-record-div">
                                                <h3>no records found! </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 mb-4">
                                    <div class="card shadow-sm p-0">

                                        <div class="card-body chart-container">
                                            <canvas id="issuewise-chart"></canvas>

                                            <div id="issue-chart-no-record-div">
                                                <h3>no records found! </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4 pb-2 pt-2">
                        <div class="card-body">
                            <div class="table-responsive">
                                <div>
                                    <div class="mb-3"> <input type="date" id="entered_date_input"
                                            style="padding:7px;border: 1px solid #ced4da; border-radius: 3px; font-size: 16px;flex-grow: 1;   min-width: 150px;  box-sizing: border-box;">
                                        <input type="date" id="end_date_input"
                                            style="padding:7px;border: 1px solid #ced4da; border-radius: 3px; font-size: 16px;flex-grow: 1;   min-width: 150px;  box-sizing: border-box;">

                                        <button id="date_submit"
                                            style=" background-color: #035547ff;color: white;padding: 5px;border: none;border-radius: 5px;font-size: 16px; font-weight: bold; cursor: pointer;flex-shrink: 0; ">
                                            Search by date ✅</button>
                                    </div>
                                    <!-- ------------------------------
                        || Discipline Dashboard - Table ||
                         ------------------------------ -->
                                    <div class="card-title table-title"> <span id="entries-date"></span> <span
                                            id="entries-end-date">
                                        </span>Entries: </div>
                                    <!--// id for handling DataTable -->
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered " id="Currentday_dprec_table">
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
                                            <tbody id="Currentday_dprec_table_body">


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <!-- ------------------------------
    ||DC Discipline Tabs  Section||
    ------------------------------ -->

        <div id="DC_tabs_section">
            <div class="breadcrumb-area custom-gradient " style="margin-bottom:0px;">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Discipline Corner</li>
                    </ol>
                </nav>
                <a href="" class="tabs-icon-link btn btn-success btn-lg active" title="Go to Tabs Page"
                    id="Go-back-DC-Dashboard-anchortag" style="padding:4px 6px; font-size:0.75rem; line-height:1;">
                    <!-- // has jquery to load dashboard back -->

                    GO BACK TO DASHBOARD
                </a>
            </div>
            <div class="tab-content"
                style="border:0; box-shadow:none; background-color:inherit;margin-top:0px;padding-top:5px;">
                <div class="tab-content">
                    <!-- 1-tab -->
                    <ul class="nav nav-tabs" role="tablist">
                        <!-- Center the main tabs -->

                        <!-- 1-tab -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" id="family-main-tab"
                                href="#discipline-management" role="tab" aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i class="bi-calendar3"></i>
                                    Discipline Management </span>
                            </a>
                        </li>
                        <!-- 2-tab -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="high-alert-tab" href="#high-alert" role="tab"
                                aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-bell-fill tab-icon"></i>
                                    High Alert </span>
                            </a>
                        </li>
                        <!-- 3-tab -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="report-tab" href="#report" role="tab"
                                aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-file-earmark-bar-graph-fill tab-icon"></i>
                                    Report </span>
                            </a>
                        </li>
                        <!-- 4-tab -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="search-tab" href="#search" role="tab"
                                aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-file-earmark-bar-graph-fill tab-icon"></i>
                                    Search Records </span>
                            </a>
                        </li>
                        <!-- 5-tab: Validated Records -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="validated-tab" href="#validated" role="tab"
                                aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-check-circle-fill tab-icon"></i>
                                    Validated Records </span>
                            </a>
                        </li>

                        <!-- 6-tab: Unlock Windows (moved from IQAC) -->
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="dc-unlock-tab" href="#dc-unlock" role="tab"
                                aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="fas fa-unlock-alt tab-icon"></i>
                                    Unlock</span>
                            </a>
                        </li>


                    </ul>
                    <div class="tab-content" style="border:0; box-shadow:none; background-color:inherit;">
                        <!-- ------------------------------
    || Validated Records (deleted_discipline) inserted here ||
    ----------------------------- -->
                        <div class="tab-pane fade" id="validated" role="tabpanel" aria-labelledby="validated-tab">
                            <div class="container-fluid mb-4">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-secondary text-white">
                                        <i class="bi bi-check2-circle "></i> Validated Records
                                        <div class="float-end">
                                            <button class="btn btn-danger btn-sm me-2" id="validated_export_pdf">
                                                <i class="bi bi-file-earmark-pdf"></i> Download PDF
                                            </button>
                                            <button class="btn btn-success btn-sm" id="validated_export_excel">
                                                <i class="bi bi-file-earmark-excel"></i> Download Excel
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="validatedTable"
                                                class="table table-hover table-bordered table-striped w-100 text-center">
                                                <thead class="gradient-header">
                                                    <tr>
                                                        <th>S.No</th>
                                                        <th>Register No</th>
                                                        <th>Name</th>
                                                        <th>Dept</th>
                                                        <th>Year</th>
                                                        <th>Entry Date</th>
                                                        <th>Reason</th>
                                                        <th>Mentor</th>
                                                        <th>Occurrence</th>
                                                        <th>Status</th>
                                                        <th>Action Taken</th>
                                                        <th>Entered By</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="validated_table_body"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Date-range modal for Validated PDF export -->
                        <div class="modal fade" id="validatedExportModal" tabindex="-1"
                            aria-labelledby="validatedExportModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary text-white">
                                        <h5 class="modal-title" id="validatedExportModalLabel">Select Report Date Range
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form id="validatedExportForm" onsubmit="return false;">
                                            <div class="mb-2">
                                                <label for="validated_from_date" class="form-label">From Date</label>
                                                <input type="date" id="validated_from_date" class="form-control"
                                                    max="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                            <div class="mb-2">
                                                <label for="validated_to_date" class="form-label">To Date</label>
                                                <input type="date" id="validated_to_date" class="form-control"
                                                    max="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                            <div class="small text-muted">Leave blank to export all validated records.
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" id="validated_export_confirm_btn"
                                            class="btn btn-danger btn-sm">Download PDF</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- -----------------------------
    || Unlock Windows (moved from IQAC) ||
    ----------------------------- -->
                        <div class="tab-pane fade" id="dc-unlock" role="tabpanel" aria-labelledby="dc-unlock-tab">
                            <div class="container-fluid mb-4">
                                <div class="card shadow-sm">

                                    <div class="card-body">

                                        <!-- Inner tabs for separate mentor/department unlock lists -->
                                        <ul class="nav nav-pills mb-3" id="dcUnlockSubTabs" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="dc-unlock-remark-tab"
                                                    data-bs-toggle="tab" data-bs-target="#dc-unlock-remark-pane"
                                                    type="button" role="tab" aria-controls="dc-unlock-remark-pane"
                                                    aria-selected="true">
                                                    Remark Unlock
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="dc-unlock-close-tab" data-bs-toggle="tab"
                                                    data-bs-target="#dc-unlock-close-pane" type="button" role="tab"
                                                    aria-controls="dc-unlock-close-pane" aria-selected="false">
                                                    Close Unlock
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="dc-unlock-report-tab" data-bs-toggle="tab"
                                                    data-bs-target="#dc-unlock-report-pane" type="button" role="tab"
                                                    aria-controls="dc-unlock-report-pane" aria-selected="false">
                                                    Unlock Download Report
                                                </button>
                                            </li>
                                        </ul>
                                        <div class="tab-content mt-2" id="dcUnlockSubTabsContent">
                                            <!-- Mentor Remark Unlock Table -->
                                            <div class="tab-pane fade show active" id="dc-unlock-remark-pane"
                                                role="tabpanel" aria-labelledby="dc-unlock-remark-tab">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered w-100 text-center"
                                                        id="dcUnlockRemarkTable">
                                                        <thead class="gradient-header text-white bg-dark">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Register No</th>
                                                                <th>Student Name</th>
                                                                <th>Year</th>
                                                                <th>Dept</th>
                                                                <th>Mentor</th>
                                                                <th>Occurrence</th>
                                                                <th>Entry Date</th>
                                                                <th>Entry Time</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="dcUnlockRemarkBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Department Close Unlock Table -->
                                            <div class="tab-pane fade" id="dc-unlock-close-pane" role="tabpanel"
                                                aria-labelledby="dc-unlock-close-tab">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered w-100 text-center"
                                                        id="dcUnlockCloseTable">
                                                        <thead class="gradient-header text-white bg-dark">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Register No</th>
                                                                <th>Student Name</th>
                                                                <th>Year</th>
                                                                <th>Dept</th>
                                                                <th>Mentor</th>
                                                                <th>Occurrence</th>
                                                                <th>Entry Date</th>
                                                                <th>Entry Time</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="dcUnlockCloseBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Download Report Table -->
                                            <div class="tab-pane fade" id="dc-unlock-report-pane" role="tabpanel"
                                                aria-labelledby="dc-unlock-report-tab">
                                                <div class="mb-3 text-end">
                                                    <button class="btn btn-outline-primary"
                                                        onclick="window.unlockDownloadType='mentor'; $('#unlockDownloadModal').modal('show');">
                                                        <i class="fas fa-download me-2"></i> Download Report
                                                    </button>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-bordered w-100 text-center"
                                                        id="dcUnlockReportTable">
                                                        <thead class="gradient-header text-white bg-dark">
                                                            <tr>
                                                                <th>S.No</th>
                                                                <th>Mentor</th>
                                                                <th>Department</th>
                                                                <th>Requested At</th>
                                                                <th>Feedback</th>
                                                                <th>Unlock At</th>
                                                                <th>View</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="dcUnlockReportBody"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="tab-pane fade show active" id="DC-dashboard" role="tabpanel"
                    aria-labelledby="dashboard-tab"> include 'DC_dashboard.php'; -->



                        <!-- </div> -->
                        <!-- -----------------------------
    || Discipline Management ||
    ----------------------------- -->
                        <div class="tab-pane fade show active" id="discipline-management" role="tabpanel"
                            aria-labelledby="discipline-management-tab">

                            <div class="container-fluid">
                                <ul class="nav nav-tabs d-flex justify-content-center" role="tablist">
                                    <!-- issue tab-->
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" data-bs-toggle="tab" id="issue-main-tab"
                                            href="#issue" role="tab" aria-selected="true">
                                            <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                                    class="bi-flag"></i>
                                                Issue</span>
                                        </a>
                                    </li>
                                    <!--staff tab-->
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" id="staff-main-tab" href="#staff"
                                            role="tab" aria-selected="true">
                                            <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                                    class="fas fa-user-tie tab-icon"></i>
                                                Staff</span>
                                        </a>
                                    </li>
                                    <!-- timing tab-->
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" id="timing-main-tab" href="#timing"
                                            role="tab" aria-selected="true">
                                            <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                                    class="fas fa-clock tab-icon"></i>
                                                Timing</span>
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content" style="border:0; box-shadow:none; background-color:inherit;">

                                    <!-- issue tab content -->
                                    <div class="tab-pane fade show active" id="issue" role="tabpanel"
                                        aria-labelledby="issue-tab">
                                        <!--issues table-->
                                        <div class="card">
                                            <div class="card-body">
                                                <h5><i class="bi-flag"></i> Discipline Issues
                                                    <button type="button" class="btn btn-success btn-sm float-end"
                                                        data-bs-toggle="modal" data-bs-target="#addIssueModal">
                                                        Add Issue
                                                    </button>
                                                </h5>
                                                <br>
                                                <div class="table-responsive">
                                                    <table id="issuesTable"
                                                        class="table table-hover table-bordered table-striped w-100 text-center">
                                                        <thead class="gradient-header">
                                                            <tr>
                                                                <th class="text-center">ID</th>
                                                                <th class="text-center">Issue</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="issueTableBody">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- staff tab content -->
                                    <div class="tab-pane" id="staff" role="tabpanel" aria-labelledby="staff-tab">
                                        <!-- staff table-->
                                        <div class="card">
                                            <div class="card-body">
                                                <h5><i class="fas fa-user-tie text"></i> Discipline Staffs
                                                    <button type="button" class="btn btn-success btn-sm float-end"
                                                        data-bs-toggle="modal" data-bs-target="#addStaffModal">
                                                        Add Staff
                                                    </button>
                                                </h5>
                                                <br>
                                                <div class="table-responsive">
                                                    <table id="staffTable"
                                                        class="table table-hover table-bordered table-striped w-100">
                                                        <thead class="gradient-header">
                                                            <tr>
                                                                <th class="text-center">S.No</th>
                                                                <th class="text-center">Staff ID</th>
                                                                <th class="text-center">Name</th>
                                                                <th class="text-center">Department</th>
                                                                <th class="text-center">Role</th>
                                                                <th class="text-center">Contact</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="assignedStaffTableBody">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- timing tab content -->
                                    <div class="tab-pane" id="timing" role="tabpanel" aria-labelledby="timing-tab">
                                        <!--timing table-->
                                        <!--timing table-->
                                        <div class="card">
                                            <div class="card-body">
                                                <h5><i class="fas fa-clock tab-icon"></i>Timings
                                                    <button type="button" class="btn btn-success btn-sm float-end"
                                                        data-bs-toggle="modal" data-bs-target="#addTimingModal">
                                                        Add Timing
                                                    </button>
                                                </h5>
                                                <br>
                                                <div class="table-responsive">
                                                    <table id="timingTable"
                                                        class="table table-hover table-bordered table-striped w-100 text-center">
                                                        <thead class="gradient-header">
                                                            <tr>
                                                                <th class="text-center">ID</th>
                                                                <th class="text-center">Timing</th>
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="timingTableBody">
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                        </div>



                        <!-- ------------------------------
    || Discipline High Alert ||
    ----------------------------- -->
                        <div class="tab-pane fade" id="high-alert" role="tabpanel" aria-labelledby="high-alert-tab">

                            <!-- High Alert table -->
                            <div class="card">
                                <div class="card-body">
                                    <h5><i class="fas fa-exclamation-triangle text-warning"></i> High Alert Issues
                                        <button type="button" class="btn btn-success btn-sm float-end"
                                            data-bs-toggle="modal" data-bs-target="#addDetailsModal">
                                            Add Details
                                        </button>
                                    </h5>
                                    <br>
                                    <div class="table-responsive">
                                        <table id="detailsTable11"
                                            class="table table-hover table-bordered table-striped w-100 text-center">
                                            <thead class="gradient-header">
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Register No</th>
                                                    <th>Entry Date</th>
                                                    <th>Reason</th>
                                                    <th>Enquiry Date</th>
                                                    <th>Suspension Start Date</th>
                                                    <th>Suspension End Date</th>
                                                    <th>Action Taken</th>
                                                    <th>File</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="ha_table_body">
                                                <!-- rows loaded dynamically via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- ------------------------------
    || Search Discipline Records ||
    ----------------------------- -->
                        <div class="tab-pane fade" id="search" role="tabpanel" aria-labelledby="search-tab">
                            <!-- Filter Card -->
                            <div class="container-fluid mb-4 ">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">Filter Records</h5>
                                        <form id="filterForm" class="row g-3" onsubmit="return false;">
                                            <div class="col-auto">
                                                <input type="text" class="form-control" id="sregInput"
                                                    placeholder="Enter Registration Number (sreg_no)" />
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" id="filterBtn"
                                                    class="btn btn-primary">Filter</button>
                                                <button type="button" id="resetBtn"
                                                    class="btn btn-secondary">Reset</button>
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
                                                            <th>Student Name</th>
                                                            <th>Entry Date</th>
                                                            <th>Entry Time</th>
                                                            <th>Issue</th>
                                                            <th>Status</th>
                                                            <th>Close Date</th>
                                                            <th>Action Taken</th>
                                                            <th>Mentor</th>
                                                            <th>Occurrence</th>
                                                            <th>File</th>
                                                            <th>Validate</th>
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

                        <!-- ------------------------------
    || Discipline Report ||
    ------------------------------ -->
                        <div class="tab-pane fade" id="report" role="tabpanel" aria-labelledby="report-tab">
                            <!-- chartjs-plugin-datalabels is included in index.php after Chart.js; no need to include here -->

                            <!--  <div class="card">
        <div class="card-body"> -->
                            <div class="card">
                                <div class="card-header  bg-secondary text-white ">
                                    <i class="bi bi-check2-circle "></i> Select Report requirements
                                </div>
                                <div class="card-body">
                                    <div class="container mt-4">
                                        <div class="filter-box">
                                            <div class="row g-4 ">
                                                <!-- <div class="col-md-4">
                                <label for="academicYear" class="form-label">Academic Year</label>
                                <select id="academicYear_dropdown" class="form-select">
                                    <option value="">-- Select Academic Year --</option>
                                </select>
                            </div>  -->

                                                <div class="col-md-3">
                                                    <label for="department" class="form-label">Department</label>
                                                    <select id="department_dropdown" class="form-select">
                                                        <option value="">-- Select Department --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Year" class="form-label">Year</label>
                                                    <select id="year_dropdown" class="form-select">
                                                        <option value="">-- Select Year --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Issue" class="form-label">Issue</label>
                                                    <select id="issue_name_dropdown" class="form-select ">
                                                        <option value="">-- Select Issue --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Occurrence" class="form-label">Occurrence</label>
                                                    <select id="occurrence_dropdown" class="form-select">
                                                        <option value="">-- Select Occurrence --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select id="status_dropdown" class="form-select">
                                                        <option value="">-- Select Status --</option>
                                                        <option value="Pending">Pending</option>
                                                        <option value="Closed">Closed</option>
                                                        <option value="locked">Locked</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="mentor" class="form-label">Mentor</label>
                                                    <select id="mentor_dropdown" class="form-select" disabled>
                                                        <option value="">-- Select Department First --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="academicYear" class="form-label">Academic Year</label>
                                                    <select id="academicYear_dropdown" class="form-select">
                                                        <option value="">-- Select Academic Year --</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="semester" class="form-label">Semester</label>
                                                    <select id="semester_dropdown" class="form-select">
                                                        <option value="">-- Select Semester --</option>
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                        <option value="6">6</option>
                                                        <option value="7">7</option>
                                                        <option value="8">8</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label for="from_date" class="form-label">From Date</label>
                                                    <input type="date" class="form-control" id="from_date">

                                                </div>
                                                <div class="col-md-2">
                                                    <label for="to_date" class="form-label">To Date</label>
                                                    <input type="date" class="form-control" id="to_date">
                                                </div>


                                            </div>
                                        </div>
                                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                                            <button class="btn btn-primary me-md-2" id="report_filter"
                                                type="button">Filter</button>
                                            <button class="btn btn-secondary" id="report_filter_clear"
                                                type="button">Clear</button>
                                        </div>



                                    </div>
                                </div>
                            </div>

                            <!--  <div class="card mt-4">
                <div class="row mt-4 mb-2">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <canvas id="deptCountChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <canvas id="deptPercentageChart"></canvas>
                        </div>
                    </div>
                </div>
            </div> -->



                            <div class="card mb-4 mt-2 pt-3" id="reportChartsCard" style="display:none;">
                                <div class="card-body">
                                    <!-- Charts Section -->
                                    <div class="row mb-4">
                                        <div class="col-12 col-md-6 col-lg-6 mb-4">
                                            <div class="card shadow-sm p-0">
                                                <div class="card-body chart-container">
                                                    <canvas id="deptCountChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6 col-lg-6 mb-4">
                                            <div class="card shadow-sm p-0">
                                                <div class="card-body chart-container">
                                                    <canvas id="deptPercentageChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--change - added line 1202-1203-->
                                    <!-- End Charts Section -->
                                </div>
                            </div>
                            <!--change - line 1206-1207-->
                            <!-- Table Card - Displayed by Default -->
                            <div class="card mb-4 mt-2 pt-3" id="table_card" style="display: block;">
                                <div class="card-header  bg-secondary text-white">
                                    <i class="bi bi-table "></i> Report Details

                                    <div class="float-end" id="export_buttons_container" style="display: none;">
                                        <button class="btn btn-danger btn-sm me-2" id="export_pdf">
                                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                                        </button>
                                        <button class="btn btn-success btn-sm" id="export_excel">
                                            <i class="bi bi-file-earmark-excel"></i> Download Excel
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="report_detailsTable" class="table table-hover  table-bordered  w-100"
                                            style="white-space: nowrap;">
                                            <thead class="gradient-header">
                                                <tr>
                                                    <th>S.No</th>
                                                    <th>Register No</th>
                                                    <th>Name</th>
                                                    <th>Department</th>
                                                    <th>Year</th>
                                                    <th>Entry Date</th>
                                                    <th>Entry Time</th>
                                                    <th>Reason</th>
                                                    <th>Occurrence</th>
                                                    <th>Action Taken</th>
                                                    <th>Mentor</th>
                                                    <th>Status</th>
                                                    <th>Close Date</th>
                                                    <th>Entered By</th>
                                                </tr>
                                            </thead>
                                            <tbody id="report_detailsTable_body">
                                            </tbody>
                                        </table>
                                        <!-- change commented lines 1247-1248-->
                                        <!-- </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>

                </div>

            </div>
        </div>
    </div>
    </div>
    <!-- Footer -->
    <?php include 'footer.php'; ?>
    </div>

    <!-- Discipline-Modals -->
    <!-- Add Issue Modal -->

    <div class="modal fade" id="addIssueModal" tabindex="-1" aria-labelledby="addIssueModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addRuleModalLabel"><i class="fas fa-gavel"></i> Add Discipline Rule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addIssueForm">
                        <div class="mb-3">
                            <label for="issueText" class="form-label">Issue Description</label>
                            <input type="text" class="form-control" id="issueText" name="issue_name"
                                placeholder="Enter issue">
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Add Issue</button>
                </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Add Staff Assignment Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addStaffModalLabel"><i class="fas fa-user-tie"></i> Assign Staff to
                        Discipline</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addStaffForm">
                        <div class="mb-3">
                            <label for="add_staff_fac_id" class="form-label">Faculty ID</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="add_staff_fac_id"
                                    placeholder="Enter Faculty ID" list="staffList">
                                <button class="btn btn-outline-secondary" type="button" id="add_staff_fetch_btn"
                                    title="Fetch details"><i class="fas fa-check"></i></button>
                            </div>
                        </div>
                        <datalist id="staffList"></datalist>

                        <div class="mb-3">
                            <label for="add_staff_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="add_staff_name" placeholder="Name" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="add_staff_dept" class="form-label">Department</label>
                            <input type="text" class="form-control" id="add_staff_dept" placeholder="Department"
                                disabled>
                        </div>

                        <div class="mb-3">
                            <label for="add_staff_phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="add_staff_phone" name="phone"
                                placeholder="Enter phone number">
                        </div>

                        <div class="mb-3">
                            <label for="add_staff_email" class="form-label">Email ID</label>
                            <input type="email" class="form-control" id="add_staff_email" name="email"
                                placeholder="Enter email">
                        </div>

                        <div class="mb-3">
                            <label for="add_staff_role" class="form-label">Role</label>
                            <select class="form-select" id="add_staff_role" required>
                                <option value="">Select Role</option>
                                <option value="Yearly Incharge">Yearly Incharge</option>
                                <option value="Department Incharge">Department Incharge</option>
                            </select>
                        </div>
                        <div id="addStaffError" class="text-danger mb-2"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="addStaffBtn">Assign Staff</button>
                </div>
            </div>
        </div>
    </div>

    <!--Edit Staff Assignment Modal -->
    <div class="modal fade" id="editStaffModal" tabindex="-1" aria-labelledby="editStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editStaffModalLabel"><i class="fas fa-pen"></i> Edit Staff Assignment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editStaffForm">
                        <input type="hidden" id="editAssignId" name="assign_id">

                        <div class="mb-3">
                            <label for="edit_staff_fac_id" class="form-label">Faculty ID</label>
                            <input type="text" class="form-control" id="edit_staff_fac_id" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="edit_staff_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="edit_staff_name" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="edit_staff_dept" class="form-label">Department</label>
                            <input type="text" class="form-control" id="edit_staff_dept" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="edit_staff_phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="edit_staff_phone" name="phone"
                                placeholder="Enter phone number">
                        </div>

                        <div class="mb-3">
                            <label for="edit_staff_email" class="form-label">Email ID</label>
                            <input type="email" class="form-control" id="edit_staff_email" name="email"
                                placeholder="Enter email">
                        </div>

                        <div class="mb-3">
                            <label for="edit_staff_role" class="form-label">Role</label>
                            <select class="form-select" id="edit_staff_role" required>
                                <option value="">Select Role</option>
                                <option value="Yearly Incharge">Yearly Incharge</option>
                                <option value="Department Incharge">Department Incharge</option>
                            </select>
                        </div>
                        <div id="editStaffError" class="text-danger mb-2"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="editStaffBtn">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Edit Issue Modal -->
    <div class="modal fade" id="editIssueModal" tabindex="-1" aria-labelledby="editIssueModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="editIssueModalLabel"><i class="fas fa-edit"></i> Edit Issue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editIssueForm">
                        <div id="editIssueError" class="text-danger mb-2 d-none"></div>
                        <div class="mb-3">
                            <label for="editIssueText" class="form-label">Issue Description</label>
                            <input type="text" class="form-control" id="editIssueText" name="edit_issue_name"
                                placeholder="Enter issue">
                            <input type="hidden" id="editIssueId" name="issue_id">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success" form="editIssueForm">Save Changes</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Delete Issue Modal -->
    <div class="modal fade" id="deleteIssueModal" tabindex="-1" aria-labelledby="deleteIssueModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteIssueModalLabel"><i class="fas fa-trash-alt"></i> Delete Issue
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this issue?</p>
                    <input type="hidden" id="deleteIssueId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteIssueBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Timings: Add Timing Modal -->
    <div class="modal fade" id="addTimingModal" tabindex="-1" aria-labelledby="addTimingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addTimingModalLabel"><i class="fas fa-clock"></i> Add Timing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addTimingForm">
                        <div class="row g-2">
                            <div class="col-md-6 mb-3">
                                <label for="timingStart" class="form-label">Start Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="timingStart" name="timing_start"
                                        placeholder="eg. 09:00" pattern="(0?[1-9]|1[0-2]):[0-5][0-9]"
                                        title="Enter time in HH:MM format (12-hour)">
                                    <select class="form-select" id="timingStartAmPm" style="width: auto">
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="timingEnd" class="form-label">End Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="timingEnd" name="timing_end"
                                        placeholder="eg. 05:00" pattern="(0?[1-9]|1[0-2]):[0-5][0-9]"
                                        title="Enter time in HH:MM format (12-hour)">
                                    <select class="form-select" id="timingEndAmPm" style="width: auto">
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success" form="addTimingForm">Add Timing</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Timings: Edit Timing Modal -->
    <div class="modal fade" id="editTimingModal" tabindex="-1" aria-labelledby="editTimingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title" id="editTimingModalLabel"><i class="fas fa-edit"></i> Edit Timing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editTimingForm">
                        <div id="editTimingError" class="text-danger mb-2 d-none"></div>
                        <input type="hidden" id="editTimingId" name="timing_id">
                        <div class="row g-2">
                            <div class="col-md-6 mb-3">
                                <label for="editTimingStart" class="form-label">Start Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="editTimingStart"
                                        name="edit_timing_start" placeholder="eg. 09:00"
                                        pattern="(0?[1-9]|1[0-2]):[0-5][0-9]"
                                        title="Enter time in HH:MM format (12-hour)">
                                    <select class="form-select" id="editTimingStartAmPm" style="width: auto">
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editTimingEnd" class="form-label">End Time</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="editTimingEnd" name="edit_timing_end"
                                        placeholder="eg. 05:00" pattern="(0?[1-9]|1[0-2]):[0-5][0-9]"
                                        title="Enter time in HH:MM format (12-hour)">
                                    <select class="form-select" id="editTimingEndAmPm" style="width: auto">
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success" form="editTimingForm">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Timings: Delete Timing Modal -->
    <div class="modal fade" id="deleteTimingModal" tabindex="-1" aria-labelledby="deleteTimingModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteTimingModalLabel"><i class="fas fa-trash-alt"></i> Delete Timing
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this timing?</p>
                    <input type="hidden" id="deleteTimingId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteTimingBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>



    <!-- File View Modal -->
    <div class="modal fade" id="fileViewModal" tabindex="-1" aria-labelledby="fileViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="fileViewModalLabel">File View</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="width: 100%; height: 500px; overflow: auto;">
                        <iframe id="fileViewFrame" style="width: 100%; height: 100%; border: none;"></iframe>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!--highalert issuemodal-->
    <div class="modal fade" id="addDetailsModal" tabindex="-1" aria-labelledby="addDetailsModalLabel" aria-hidden="true"
        data-bs-backdrop="false" data-bs-keyboard="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addDetailsModalLabel">Add Student Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="haForm" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Register Number</label>
                                <div class="input-group">
                                    <input type="text" id="ha_register" name="sreg_no" class="form-control"
                                        placeholder="Enter Register Number">
                                    <button class="btn btn-outline-secondary" type="button" id="ha_fetch_btn"
                                        title="Fetch details"><i class="fas fa-check"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" id="ha_name" name="s_name" class="form-control"
                                    placeholder="Enter Name" disabled>
                            </div>
                            <!-- Hidden fields populated by lookup -->
                            <input type="hidden" id="ha_sid" name="sid">
                            <input type="hidden" id="ha_section" name="section">
                            <input type="hidden" id="ha_status" name="status">
                            <!-- Hidden ids for edit/delete -->
                            <input type="hidden" id="ha_row_id" name="s_id">
                            <input type="hidden" id="ha_h_id" name="h_id">
                            <div class="col-md-6">
                                <label class="form-label">Batch</label>
                                <input type="text" id="ha_batch" name="batch" class="form-control"
                                    placeholder="Enter Batch" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" id="ha_dept" name="dept" class="form-control"
                                    placeholder="Enter Department" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Entry Date</label>
                                <input type="date" id="ha_entry_date" name="entry_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Reason</label>
                                <input type="text" id="ha_reason" name="reason" class="form-control"
                                    placeholder="Enter Reason">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Enquiry Date</label>
                                <input type="date" id="ha_enquiry_date" name="enquiry_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Suspension Start Date</label>
                                <input type="date" id="ha_susp_start" name="suspension_sdate" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Suspension End Date</label>
                                <input type="date" id="ha_susp_end" name="suspension_edate" class="form-control">
                            </div>
                            <!-- Inline validation message for suspension dates -->
                            <div class="col-md-6">
                                <div id="ha_date_error" class="text-danger small mt-1 d-none"></div>
                            </div>
                            <!-- Inline submit status area -->
                            <div class="col-12">
                                <div id="ha_submit_status" class="small mt-2"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mentor</label>
                                <input type="text" id="ha_mentor" name="mentor" class="form-control"
                                    placeholder="Enter Mentor Name" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Advisor</label>
                                <input type="text" id="ha_advisor" name="advisor" class="form-control"
                                    placeholder="Enter Advisor Name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Action Taken</label>
                                <input type="text" id="ha_action_taken" name="action_taken" class="form-control"
                                    placeholder="Enter Action Taken">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Upload File</label>
                                <div id="ha_existing_file_wrap" style="margin-bottom:6px; display:none;">
                                    <a id="haViewFileBtn" class="btn btn-sm btn-outline-primary" href="#" data-bs-toggle="modal" data-bs-target="#haFileModal">View File</a>
                                </div>
                                <input type="file" class="form-control" id="inputGroupFile04" name="file_upload"
                                    aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success" id="haSaveBtn">Save Details</button>
                </div>
            </div>
        </div>
    </div>

    <!-- student info modal (small) -->
    <div class="modal fade" id="studentInfoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Student Info</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <dl class="row mb-0">
                        <dt class="col-5">Register No</dt>
                        <dd class="col-7" id="si_reg"></dd>
                        <dt class="col-5">Name</dt>
                        <dd class="col-7" id="si_name"></dd>
                        <dt class="col-5">Batch</dt>
                        <dd class="col-7" id="si_batch"></dd>
                        <dt class="col-5">Department</dt>
                        <dd class="col-7" id="si_dept"></dd>
                        <dt class="col-5">Mentor</dt>
                        <dd class="col-7" id="si_mentor"></dd>
                        <dt class="col-5">Occurrence</dt>
                        <dd class="col-7" id="si_occurrence"></dd>
                        <dt class="col-5">Issue</dt>
                        <dd class="col-7" id="si_issue"></dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- File preview modal (compact) -->
    <div class="modal fade" id="haFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:720px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Attachment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="haFileModalBody" style="min-height:140px;">
                    <!-- preview injected here -->
                </div>
                <div class="modal-footer">
                    <a id="haFileDownload" href="#" class="btn btn-sm btn-success" download>Download</a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- DC Unlock  Reject  Modal -->

<div class="modal fade" id="dc_reject_unlock_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Rejection Feedback</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="dc_reject_record_id">
                
                <div class="mb-3">
                    <label for="dc_reject_feedback" class="form-label">Feedback</label>
                    <textarea class="form-control" id="dc_reject_feedback" rows="4"
                        placeholder="Enter rejection feedback..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger"
                    id="dc_reject_submit_btn">Submit</button>
            </div>

        </div>
    </div>
</div>

    <!-- Unlock Download Modal with Filters -->
    <div class="modal fade" id="unlockDownloadModal" tabindex="-1" aria-labelledby="unlockDownloadModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="unlockDownloadModalLabel">Generate Unlock Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="unlockDownloadForm">
                        <!-- Date Range -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="unlockFromDate" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="unlockFromDate" required>
                            </div>
                            <div class="col-md-6">
                                <label for="unlockToDate" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="unlockToDate" required>
                            </div>
                        </div>

                        <!-- Department Filter -->
                        <div class="mb-3">
                            <label for="unlockDepartmentFilter" class="form-label">Department</label>
                            <select class="form-select" id="unlockDepartmentFilter">
                                <option value="">All Departments</option>
                                <option value="AIDS">AIDS</option>
                                <option value="AIML">AIML</option>
                                <option value="CSE">CSE</option>
                                <option value="IT">IT</option>
                                <option value="ECE">ECE</option>
                                <option value="EEE">EEE</option>
                                <option value="MECH">MECH</option>
                                <option value="CIVIL">CIVIL</option>
                            </select>
                        </div>

                        <!-- Mentor Filter -->
                        <div class="mb-3">
                            <label for="unlockMentorFilter" class="form-label">Mentor</label>
                            <select class="form-select" id="unlockMentorFilter">
                                <option value="">All Mentors</option>
                            </select>
                        </div>

                        <div class="alert alert-warning" id="unlockDateWarning" style="display:none;">
                            To Date must be after From Date.
                        </div>

                        <!-- Download Buttons -->
                        <div class="d-flex justify-content-between gap-2 mt-3">
                            <button type="button" class="btn btn-outline-success" onclick="downloadUnlockReportAs('excel')">
                                <i class="fas fa-file-excel me-1"></i> Download as Excel
                            </button>
                            <button type="button" class="btn btn-outline-danger" onclick="downloadUnlockReportAs('pdf')">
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

    <!-- discipline-Modal Ends -->

</body>

</html>

<!-- ------------------------------
    || index Script ||
    ------------------------------ -->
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


    });

    // navigate to dashboard back
    $(document).on('click', '#Go-back-DC-Dashboard-anchortag', function(e) {
        e.preventDefault();

        $('#DC_dashboard_section').show();
        $('#DC_tabs_section').hide();
        console.log("Hiding tabs Section , showing Dashboard !! 📌📄");

    });
</script>



<!-- ------------------------------
    || Discipline Dashboard - Script ||
    ------------------------------ -->
<script>
    // Immediately Invoked Function Expression.
    //IIFE () TO HANDLE SCOPE ISSUE OF LOCAL VARAIBLES DURING MULTIPLE RELOADS OF THE Page
    (function() {
        let yearchartinstance = null;
        let deptchartinstance = null;
        let issuechartinstance = null;
        let formatted_date = null;
        let DateStringForTitle = null;

        //jquery
        $(document).ready(function() {
            console.log("dashboard ready📌✅✨");
            $('#DC_tabs_section').hide(); // initially hiding Tabs Sections
            // initial -date loading for title of table  and query selection
            // to get date in format for date - gives as Y-M-D (suitable for db)
            // returns Y-M-D date as D/Y/M (suitable for UI)           
            const todayString = getTodayFormatted();
            const today_date_table_title = change_date(todayString);
            //$('#entries-date').html("(<u>" + today_date_table_title + "</u>)");

            // initial value showing on calender 
            $('#entered_date_input').val(todayString);
            $('#entered_date_input').attr('max', todayString);
            $('#end_date_input').val(todayString);
            $('#end_date_input').attr('max', todayString);

            // gives current date in format Y-m-d , ISO format split on Time 'T' returns first element 
            // date is passed  for dbin correct formant(Y-m-d) to load intial data for the respective day
            let cdate = ''; // new Date().toISOString().split('T')[0]; // logic for displaying current day record at start
            let end_date = '';
            //console.log(cdate);
            load_data(cdate, end_date); // intially loads current day entries





            // handling submit event of date input on calender
            $('#date_submit').on('click', function(e) {
                e.preventDefault();
                let entered_date = $('#entered_date_input').val(); // date entered on calender
                let end_date_get = $('#end_date_input').val();
                let end_date = end_date_get ?? null;
                // changing format of date from - Y-m-d to - d/m/year
                let formatted_date = change_date(entered_date); // for title of table
                let formatted_end_date = change_date(end_date_get);



                load_data(entered_date, end_date);
            });



        });

        /*function create_datatable(tableid) {
            $(tableid).DataTable({
                searching: true,
                paging: true,
                ordering: true
            });
        }*/
        function DC_create_datatable(tableid) {
            $(tableid).DataTable({
                searching: true,
                paging: true,
                ordering: true,
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '📥 Download Excel',
                    title: `Entries_Report (${DateStringForTitle})`,
                    exportOptions: {
                        modifier: {
                            page: 'all', // Export all pages
                            search: 'applied' // Optional: export only filtered rows
                        }
                    }
                }]
            });
        }


        function destroy_datatable(tableid) {
            if ($.fn.DataTable.isDataTable(tableid)) {
                $(tableid).DataTable().destroy();
            } //  else { // used for check not needed now
            //     console.log("not a datatable");
            // }
        }

        function change_date(entered_date) {
            let splitted_date = entered_date.split(
                '-'); // splitted date by - and returned list is connected backwards with "/"
            let format =
                `${splitted_date[2]}/${splitted_date[1]}/${splitted_date[0]}`; // formatting date using string literal
            return format;
        }

        function getTodayFormatted() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }




        function pendingtoast(cards_data) {
            if (!cards_data) {
                return;
            }
            const pending_data = Array.isArray(cards_data) ? cards_data[0] : cards_data;
            const pc = Number(pending_data && pending_data.pending_count ? pending_data.pending_count : 0);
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
            //alter ends 
        }

        function load_data(given_date, end_date) {


            if (!given_date && !end_date) {
                DateStringForTitle = "All Records";
            } else {
                DateStringForTitle = `${formatDateToDDMMYYYY(given_date)} - ${formatDateToDDMMYYYY(end_date) || ''}`;
            }
            //create_datatable('#Currentday_dprec_table');

            // loading data for daily discipline record table on dashboard
            console.log("load_data function started");
            // console.log("Start Date (given_date):", given_date);
            // console.log("End Date (end_date):", end_date);

            $.ajax({
                url: "DC_discipline_api.php", // DC_dashboard_handler.php
                type: "POST",
                dataType: "json",
                data: {
                    action: "read-daywise-table",
                    date: given_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log(response.message);
                    let data = response.data;

                    //Logic for dissplaying the correct title of table respect to scenario
                    if (!given_date && !end_date) {
                        $('#entries-date').html("(<u>All Time Records</u>)");
                        $('#entries-end-date').empty();
                    } else {
                        // If only one date is picked or both
                        $('#entries-date').html("(<u>" + change_date(given_date) + "</u>)");
                        if (end_date && end_date !== given_date) {
                            $('#entries-end-date').html(" To (<u>" + change_date(end_date) + "</u>)");
                        } else {
                            $('#entries-end-date').empty();
                        }
                    }





                    DisplayDashboardTable(data);

                },
                error: function(xhr, error, status, response) {
                    console.log('error ❌');
                    console.log(error);
                    console.log(status);
                    console.log(xhr.responseText);
                    console.log(response.message);
                }

            });

            // fetch data for dept-wise count chart
            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                DataType: "json",
                data: {
                    action: "dept-chart-read",
                    date: given_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log(response.message);
                    //console.log(response.data);
                    let data_deptwise = response.data;


                    if (data_deptwise.length == 0) {
                        show_no_records_deptwise();
                    } else {
                        load_deptwise_graph(data_deptwise);
                    }



                },
                error: function(response, xhr, status, error) {
                    console.log("dept-wise fetch failed");
                    console.log(response.message);
                    console.log(response.data);

                }
            });
            //fetch data for year wise chart
            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                dataType: "json",
                data: {
                    action: "year-chart-read",
                    date: given_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log(response.message);
                    //console.log(response.data);
                    let data_yearwise = response.data;

                    if (data_yearwise.length == 0) {
                        show_no_records_yearwise();
                    } else {
                        load_yearwise_graph(data_yearwise);
                    }
                },
                error: function(response, error) {
                    console.log(response.message);
                    console.log(error)
                }
            });

            //fetch data for issue wise chart
            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                DataType: "json",
                data: {
                    action: "issue-chart-read",
                    date: given_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log(response.message);
                    // console.log(response.data);
                    let data_issuewise = response.data;

                    if (data_issuewise.length == 0) {
                        show_no_records_issuewise();
                    } else {
                        load_issuewise_graph(data_issuewise);
                    }
                },
                error: function(response, error) {
                    console.log(response.message);
                    console.log(error)
                }
            });

            //fetch data for cards
            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                DataType: "json",
                data: {
                    action: "cards-data-read",
                    date: given_date,
                    end_date: end_date
                },
                success: function(response) {
                    console.log(response.message);



                    let cards_data = response.data;





                    console.log(cards_data.total_count);
                    console.log(cards_data.today_count);
                    console.log(cards_data.pending_count);
                    console.log(cards_data.closed_count);

                    load_cards(cards_data);
                    pendingtoast(cards_data);
                },
                error: function(response, error) {

                    console.log("error : ", response);
                    console.log(error)
                }
            });
        }

        function formatDateToDDMMYYYY(dateString) {
            if (!dateString || dateString === 'not closed') return dateString;

            // Handle various date formats
            let date;
            if (dateString.includes('-')) {
                // Split the date part from time if exists
                let datePart = dateString.split(' ')[0];
                let parts = datePart.split('-');

                // Check if format is YYYY-MM-DD
                if (parts[0].length === 4) {
                    date = new Date(dateString);
                } else {
                    // Assume DD-MM-YYYY format
                    return dateString;
                }
            } else {
                date = new Date(dateString);
            }

            if (isNaN(date.getTime())) return dateString;

            let day = String(date.getDate()).padStart(2, '0');
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let year = date.getFullYear();

            return `${day}-${month}-${year}`;
        }

        function formatTimeToHHMM(timeValue) {
            if (timeValue === null || timeValue === undefined) return '----';
            const s = String(timeValue).trim();
            if (!s) return '----';
            const m = s.match(/^(\d{2}):(\d{2})/);
            if (m) return `${m[1]}:${m[2]}`;
            return s;
        }

        function DisplayDashboardTable(data) {


            let tableid = "#Currentday_dprec_table";
            let tablebodyid = "#Currentday_dprec_table_body";

            destroy_datatable(tableid); // to avoid no data available message after loading new data into table 
            // no data available  -> occurs beacause  data table search for it initialy creating time so if no data available  while it is created it shows even after data is available so destroy and create for loading data in data table.
            $(tablebodyid).empty();
            let sno = 1;
            let stu; // block scoped 

            //console.log(data);
            for (i = 0; i < data.length; i++) {
                stu = data[i];
                let Reason_cell = `${stu.issue_name}`;



                //check Time Based stu.t_id
                let isTimeBased = (stu.remarks != null && stu.t_id != null);
                if (isTimeBased) {
                    // console.log("Time Based  ✅");
                    Reason_cell += `<br><strong>Time:</strong> ${stu.timing_name} <br><strong>Place:</strong> ${stu.remarks}`;
                }

                //Occurrence highlight 
                let row_class;


                if (stu.occurrence > 6) {
                    row_class = 'table-danger';
                }
                /* else if (stu.occurrence > 3) {
                
                                row_class = 'table-warning';
                            } */



                let content = `
        <tr class="${row_class}"> 
        <td>${sno++} </td>
         <td style="text-align: left;">${stu.sreg_no} </td>
          <td style="text-align: left;">${stu.s_name} </td>
          <td style="text-align: center;">${stu.dept} </td>
            <td style="text-align: center;">${stu.year} </td>
            <td>${formatDateToDDMMYYYY(stu.entry_date)} </td>
            <td>${formatTimeToHHMM(stu.entry_time)} </td>
            <td>${Reason_cell} </td>
            <td style="text-align: center;">${stu.occurrence} </td>
            <td>${stu.status} </td>
           <td>${stu.status && stu.status.toLowerCase() === 'closed' && stu.close_date ? formatDateToDDMMYYYY(stu.close_date) : '-'} </td >
           <td>${stu.status && stu.status.toLowerCase() === 'closed' && stu.action_taken ? stu.action_taken : '-'} </td>
           <td>${stu.entered_by ? stu.entered_by : 'not implemented yet'} </td> 
            </tr>`;
                $(tablebodyid).append(content);
            }
            // stu.Entered_by  ? stu.Entered_by : 
            DC_create_datatable(tableid);


        }
        //load cards-data to cards through DOM 
        function load_cards(cards_data) {

            // $('#total_entries').html(cards_data.map(item => item.total_count));
            // $('#pending_entries').html(cards_data.map(item => item.pending_count));
            // $('#closed_entries').html(cards_data.map(item => item.closed_count));

            $('#total_entries').html(cards_data.total_count);
            $('#pending_entries').html(cards_data.pending_count);
            $('#closed_entries').html(cards_data.closed_count);
        }
        // dept-wise graph data assign to variable and calls create func() of graph 
        function load_deptwise_graph(data) {
            // Department-Wise Count chart
            let deptxValues = data.map(item => item.dept); // dept names
            let deptyValues = data.map(item => item.dept_count); //  dpt count unique
            let deptbarColors = [
                "#1F77B4",
                "#2CA02C",
                "#FF7F0E",
                "#D62728",
                "#9467BD",
                "#8C564B",
                "#17BECF",
                "#BCBD22",
                "#7F7F7F",
                "#E377C2",
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145"
            ];
            create_deptwise_chart(deptxValues, deptyValues, deptbarColors);

        }

        function create_deptwise_chart(deptxValues, deptyValues, deptbarColors) {
            $('#deptwise-chart').show();
            $('#dept-chart-no-record-div').empty().hide(); // updates canvas

            const deptchart_canvas = document.getElementById('deptwise-chart');
            if (deptchartinstance) {
                deptchartinstance.destroy();

            }
            deptchartinstance = new Chart(deptchart_canvas, {
                type: "pie",
                data: {
                    labels: deptxValues,
                    datasets: [{
                        backgroundColor: deptbarColors,
                        data: deptyValues
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 12, // Legend text size
                                },
                                boxWidth: 12, // Color box width
                                boxHeight: 12, // Color box height
                                padding: 10 // Space between labels
                            }
                        },
                        title: {
                            display: true,

                            text: "Department-Wise Count",
                            font: {
                                size: 14
                            }
                        }
                    }
                }
            });
        }

        // if no records
        function show_no_records_deptwise() {

            if (deptchartinstance) {
                deptchartinstance.destroy();
                deptchartinstance = null;
            }

            $('#deptwise-chart').hide();
            $('#dept-chart-no-record-div')
                .html("<h3>No records found!</h3>")
                .show();

            console.log("entered no record func");
        }


        // year-wise graph data assign to variable and calls create func() of graph 
        function load_yearwise_graph(data) {


            //Year-Wise Count chart
            const yearxValues = data.map(item => item.year);
            const yearyValues = data.map(item => item.year_count);
            const yearbarColors = [
                "#9467BD",
                "#1F77B4",
                "#8C564B",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#2CA02C",
                "#FF7F0E",
                "#D62728",
                "#1e7145",
                "#17BECF",
                "#BCBD22",
                "#7F7F7F",
                "#E377C2",
                "#b91d47",

            ];

            create_yearwise_chart(yearxValues, yearyValues, yearbarColors);
        }

        function create_yearwise_chart(yearxValues, yearyValues, yearbarColors) {
            $('#yearwise-chart').show();
            $('#year-chart-no-record-div').empty().hide(); // updates canvas
            const yearchart_canvas = document.getElementById('yearwise-chart');
            if (yearchartinstance) {
                yearchartinstance.destroy();
            }
            yearchartinstance = new Chart(yearchart_canvas, {
                type: "bar",
                data: {
                    labels: yearxValues,
                    datasets: [{
                        backgroundColor: yearbarColors,
                        data: yearyValues
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false,

                            labels: {
                                font: {
                                    size: 12, // Legend text size
                                },
                                boxWidth: 12, // Color box width
                                boxHeight: 12, // Color box height
                                padding: 10 // Space between labels
                            }
                        },
                        title: {
                            display: true,
                            text: "Year-Wise Count",
                            font: {
                                size: 14
                            }
                        }
                    }
                }
            });
        }
        // if no records
        function show_no_records_yearwise() {

            if (yearchartinstance) {
                yearchartinstance.destroy();
                yearchartinstance = null; // cleanup
            }

            $('#yearwise-chart').hide();
            $('#year-chart-no-record-div')
                .html("<h3>No records found!</h3>")
                .show();

            console.log("entered no record func");
        }



        //Issue-Wise Count chart
        function load_issuewise_graph(data_issuewise) {
            const issuexValues = data_issuewise.map(item => item.issue_name);
            const issueyValues = data_issuewise.map(item => item.issue_occurrence);
            const issuebarColors = [
                "#1F77B4",
                "#2CA02C",
                "#FF7F0E",
                "#D62728",
                "#9467BD",
                "#8C564B",
                "#17BECF",
                "#BCBD22",
                "#7F7F7F",
                "#E377C2",
                "#b91d47",
                "#00aba9",
                "#2b5797",
                "#e8c3b9",
                "#1e7145"
            ];
            create_issuewise_chart(issuexValues, issueyValues, issuebarColors);
        }

        function create_issuewise_chart(issuexValues, issueyValues, issuebarColors) {
            $('#issuewise-chart').show();
            $('#issue-chart-no-record-div').empty().hide();

            const issuechart_canvas = document.getElementById('issuewise-chart');
            if (issuechartinstance) {
                issuechartinstance.destroy();
            }
            issuechartinstance = new Chart(issuechart_canvas, {
                type: "bar",
                data: {
                    labels: issuexValues,
                    datasets: [{
                        backgroundColor: issuebarColors,
                        data: issueyValues
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: "Issue-Wise Count",
                            font: {
                                size: 14
                            }
                        },
                    },
                    scales: {
                        x: {
                            display: false, // This hides the entire X-axis, including labels and ticks
                        },
                        y: {
                            // You might want to keep the Y-axis (counts) visible
                            // You can optionally configure it here if needed
                        }
                    }
                }

            });
        }

        // if no records
        function show_no_records_issuewise() {

            $('#issuewise-chart').hide();

            if (issuechartinstance instanceof Chart) {
                issuechartinstance.destroy();
                issuechartinstance = null;
            }

            $('#issue-chart-no-record-div')
                .html("<h3>No records found!</h3>")
                .show();
        }


    }()); // IIFE ends here




    // once gain declaring and define these functions for GLOBAL Declaration and usage since the actual definition is inside IIFE()
    // without these other jquery in the code calling this function won't run -> guys
    function create_datatable(tableid) {
        $(tableid).DataTable({
            searching: true,
            paging: true,
            ordering: true
        });
    }

    function destroy_datatable(tableid) {
        if ($.fn.DataTable.isDataTable(tableid)) {
            $(tableid).DataTable().destroy();
        } //  else { // used for check not needed now
        //     console.log("not a datatable");
        // }
    }
</script>


<!-- -----------------------------
    || Discipline Management SCRIPT ||
    ----------------------------- -->

<script>
    $(document).ready(function() {

        // Function to fetch issues from the server
        function fetchIssues() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_read'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        issue(response.data);
                    } else {
                        alert('Failed to fetch issues: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    alert('An error occurred while fetching issues.');
                }
            });
        }

        //scucces on fetching issues
        function issue(issues) {

            var tbody = $('#issueTableBody');
            let tableid = '#issuesTable';
            destroy_datatable(tableid);
            tbody.empty(); // Clear existing rows

            // Populate table with fetched issues
            issues.forEach(function(issue, index) {
                var isUnauthorized = (issue.issue_name.toLowerCase() === "unauthorized roaming");

                var editDisabled = isUnauthorized ? "disabled" : "";
                var deleteDisabled = isUnauthorized ? "disabled" : "";

                var row = '<tr data-issue-id="' + issue.i_id + '">' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td class="text-center">' + issue.issue_name + '</td>' +
                    '<td class="text-center">' +
                    '<button class="btn btn-sm btn-warning edit-issue me-2 text-center" ' + editDisabled + '>' +
                    '<i class="bi-pencil"></i>' +
                    '</button>' +
                    '<button class="btn btn-sm btn-danger delete-issue" ' + deleteDisabled + '>' +
                    '<i class="bi bi-trash"></i>' +
                    '</button>' +
                    '</td>' +
                    '</tr>';

                tbody.append(row);
            });
            create_datatable(tableid);
        }
        // Initial fetch of issues when the page loads
        fetchIssues();

        //view staff table
        function fetchAssignedStaff() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_fetch_assigned_staff'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        populateAssignedStaffTable(response.data);
                    } else {
                        alert('Failed to fetch assigned staff: ' + response.message);
                    }
                }
            });
        }
        //success on fetching assigned staff
        function populateAssignedStaffTable(staff) {
            var tbody = $('#assignedStaffTableBody');
            let tableid = '#staffTable';
            destroy_datatable(tableid);
            tbody.empty(); // Clear existing rows
            staff.forEach(function(member, index) {
                var phone = member.d_phone_number || member.phone_number || member.phone || '';
                var email = member.d_email || member.email || member.staff_email || '';
                var contactHtml = '';
                if (phone) contactHtml += '<div><strong>Mobile:</strong> ' + phone + '</div>';
                if (email) contactHtml += '<div><strong>Email:</strong> ' + email + '</div>';
                if (!contactHtml) contactHtml = '';

                var row = '<tr>' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td class="text-center">' + (member.staff_id || '') + '</td>' +
                    '<td class="text-center">' + (member.staff_name || '') + '</td>' +
                    '<td class="text-center">' + (member.department || member.assigned_department || '') + '</td>' +
                    '<td class="text-center">' + (member.role || '') + '</td>' +
                    '<td class="text-center">' + contactHtml + '</td>' +
                    '<td class="text-center">' +
                    '<button class="btn btn-sm btn-warning edit-assigned-staff me-2" data-assign-id="' + (member.assign_id || '') + '"><i class="bi-pencil"></i></button>' +
                    '<button class="btn btn-sm btn-danger delete-assigned-staff" data-assign-id="' + (member.assign_id || '') + '"><i class="bi bi-trash"></i></button>' +
                    '</td>' +
                    '</tr>';
                tbody.append(row);
            });
            create_datatable(tableid);
        }
        fetchAssignedStaff();

        // Open edit-assigned-staff modal (use assign-id)
        $(document).on('click', '.edit-assigned-staff', function() {
            var assignId = $(this).data('assign-id');
            if (!assignId) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Assign id missing',
                    showConfirmButton: false,
                    timer: 1500
                });
                return;
            }
            $.post('DC_discipline_api.php', {
                action: 'dm_fetch_assigned_staff'
            }, function(res) {
                if (res.status === 'success') {
                    var found = res.data.find(function(item) {
                        return item.assign_id == assignId;
                    });
                    if (!found) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Assignment not found',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        return;
                    }
                    $('#editAssignId').val(found.assign_id);
                    $('#edit_staff_fac_id').val(found.staff_id || '');
                    $('#edit_staff_name').val(found.staff_name || '');
                    $('#edit_staff_dept').val(found.department || found.assigned_department || '');
                    $('#edit_staff_phone').val(found.phone_number || found.phone || found.contact || '');
                    $('#edit_staff_email').val(found.email || found.staff_email || '');
                    // Role is derived server-side; keep it disabled in edit modal
                    $('#edit_staff_role').val(found.role).prop('disabled', true);
                    $('#editStaffModal').modal('show');
                } else {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Failed to load assignment',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            }, 'json').fail(function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Failed to load assignment',
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        });

        // submit edit assignment
        $('#editStaffBtn').on('click', function() {
            var assign_id = $('#editAssignId').val();
            var role = $('#edit_staff_role').val();
            var phone = $('#edit_staff_phone').val().trim();
            var email = $('#edit_staff_email').val().trim();
            if (!assign_id || !role) {
                $('#editStaffError').text('Please fill all fields.');
                return;
            }
            $.post('DC_discipline_api.php', {
                action: 'dm_edit_assigned_staff',
                assign_id: assign_id,
                role: role,
                phone: phone,
                email: email
            }, function(resp) {
                if (resp.status === 'success') {
                    $('#editStaffModal').modal('hide');
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: resp.message || 'Updated',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    fetchAssignedStaff();
                } else {
                    $('#editStaffError').text(resp.message || 'Failed to update');
                }
            }, 'json');
        });

        // delete assignment (use assign-id)
        $(document).on('click', '.delete-assigned-staff', function() {
            var assignId = $(this).data('assign-id');
            if (!assignId) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Assign id missing',
                    showConfirmButton: false,
                    timer: 1500
                });
                return;
            }
            Swal.fire({
                title: 'Remove assignment?',
                text: 'This will unassign the staff.',
                icon: 'warning',
                showCancelButton: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.post('DC_discipline_api.php', {
                        action: 'dm_delete_assigned_staff',
                        assign_id: assignId
                    }, function(delRes) {
                        if (delRes.status === 'success') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: delRes.message || 'Removed',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            fetchAssignedStaff();
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'error',
                                title: delRes.message || 'Failed to remove',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    }, 'json');
                }
            });
        });










        // Add Issue AJAX submission
        $('#addIssueForm').on('submit', function(e) {
            e.preventDefault();
            var issueText = $('#issueText').val().trim();
            if (issueText === '') {
                alert('Please enter an issue description.');
                return;
            }
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_create',
                    issue_name: issueText
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success', // or 'error'
                            title: 'Issue added successfully!',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        $('#addIssueModal').modal('hide');
                        $('#issueText').val('');
                        fetchIssues();
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to add issue: ' + response.message,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                    }
                },
            });
        });

        // Edit button click
        $(document).on('click', '.btn-warning.edit-issue', function() {
            var row = $(this).closest('tr');
            var issueId = row.data('issue-id');
            var issueName = row.find('td:eq(1)').text();
            $('#editIssueId').val(issueId);
            $('#editIssueText').val(issueName);
            $('#editIssueError').addClass('d-none').text('');
            $('#editIssueModal').modal('show');
        });

        // Edit form submit
        $('#editIssueForm').on('submit', function(e) {
            e.preventDefault();
            var issueId = $('#editIssueId').val();
            var issueText = $('#editIssueText').val().trim();
            var $error = $('#editIssueError');
            $error.addClass('d-none').text('');
            if (issueText === '') {
                $error.removeClass('d-none').text('Please enter an issue description.');
                return;
            }
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_edit',
                    issue_id: issueId,
                    issue_name: issueText
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Issue updated successfully!',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        $('#editIssueModal').modal('hide');
                        fetchIssues();
                    } else {
                        $error.removeClass('d-none').text(response.message ||
                            'Failed to update issue.');
                    }
                },
                error: function() {
                    $error.removeClass('d-none').text(
                        'An error occurred while updating the issue.');
                }
            });
        });

        // Delete button click
        $(document).on('click', '.btn-danger.delete-issue', function() {
            var row = $(this).closest('tr');
            var issueId = row.data('issue-id');
            $('#deleteIssueId').val(issueId);
            $('#deleteIssueModal').modal('show');
        });

        // Confirm delete
        $('#confirmDeleteIssueBtn').on('click', function() {
            var issueId = $('#deleteIssueId').val();
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_delete',
                    issue_id: issueId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Issue deleted successfully!',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        $('#deleteIssueModal').modal('hide');
                        fetchIssues();
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to delete issue: ' + response
                                .message,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'An error occurred while deleting the issue.',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                }
            });
        });
        // Add Staff modal: clear fields on show
        $('#addStaffModal').on('show.bs.modal', function() {
            $('#add_staff_fac_id').val('');
            $('#add_staff_name').val('');
            $('#add_staff_dept').val('');
            $('#add_staff_phone').val('');
            $('#add_staff_email').val('');
            $('#add_staff_role').val('');
            $('#addStaffError').text('');

            // Populate staff datalist for quick selection
            $.post('DC_discipline_api.php', {
                action: 'dm_list_staff'
            }, function(res) {
                if (res && res.status === 'success' && Array.isArray(res.data)) {
                    var dl = $('#staffList');
                    dl.empty();
                    res.data.forEach(function(s) {
                        // show option value as fac_id but display name in label-like text
                        var opt = $('<option>').val(s.staff_id).text(s.staff_name + ' — ' + (s.department || ''));
                        dl.append(opt);
                    });
                }
            }, 'json').fail(function() {
                console.warn('Failed to load staff list');
            });
        });

        // Fetch staff details by faculty id
        $('#add_staff_fetch_btn').on('click', function() {
            var fid = $('#add_staff_fac_id').val().trim();
            if (!fid) return alert('Enter faculty id');
            $.post('DC_discipline_api.php', {
                action: 'dm_fetch_staff',
                fac_id: fid
            }, function(res) {
                if (res && res.status === 'success' && res.data) {
                    $('#add_staff_name').val(res.data.staff_name || '');
                    $('#add_staff_dept').val(res.data.department || '');
                    $('#add_staff_phone').val(res.data.phone_number || res.data.phone || '');
                    $('#add_staff_email').val(res.data.staff_email || res.data.email || '');
                    // auto-select role when department fetched
                    var dept = (res.data.department || '').toLowerCase();
                    if (dept === 'dd') {
                        $('#add_staff_role').val('Yearly Incharge').prop('disabled', true);
                    } else if (dept) {
                        $('#add_staff_role').val('Department Incharge').prop('disabled', true);
                    } else {
                        $('#add_staff_role').prop('disabled', false);
                    }
                } else {
                    alert(res && res.message ? res.message : 'Staff not found');
                }
            }, 'json').fail(function(xhr, status, error) {
                console.error('Lookup failed', status, error, xhr.responseText);
                var msg = 'Lookup failed';
                try {
                    var json = JSON.parse(xhr.responseText);
                    if (json && json.message) msg = json.message;
                } catch (e) {
                    if (xhr.responseText) msg = xhr.responseText;
                }
                alert(msg);
            });
        });

        // Assign staff to discipline
        $('#addStaffBtn').on('click', function() {
            var fac_id = $('#add_staff_fac_id').val().trim();
            var role = $('#add_staff_role').val();
            var phone = $('#add_staff_phone').val().trim();
            var email = $('#add_staff_email').val().trim();
            if (!fac_id || !role) {
                $('#addStaffError').text('Please fill faculty id and role.');
                return;
            }
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'dm_assign_staff',
                    staff_id: fac_id,
                    role: role,
                    phone: phone,
                    email: email
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#addStaffModal').modal('hide');
                        $('#addStaffForm')[0].reset();
                        $('#addStaffError').text('');
                        // show success toast
                        if (window.Swal) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: response.message || 'Staff assigned',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                        fetchAssignedStaff();
                    } else {
                        $('#addStaffError').text(response.message || 'Error assigning staff.');
                    }
                }
            });
        });
        // Function to fetch timings from the server
        function fetchTimings() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'read_timings'
                },
                dataType: 'json',
                success: function(response) {
                    // Support both {success: true, data: [...] } and {status: 'success', data: [...] }
                    if ((response.success && response.success === true) || (response.status &&
                            response
                            .status === 'success')) {
                        var data = response.data || response.data === 0 ? response.data : [];
                        populateTimingTable(data);
                    } else {
                        console.warn('Failed to fetch timings:', response.message || response);
                        // optional user feedback
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (fetchTimings):', status, error);
                }
            });
        }

        // Render timings into the table
        function populateTimingTable(timings) {
            var tbody = $('#timingTableBody');
            let tableid = '#timingTable';
            destroy_datatable(tableid);
            tbody.empty();
            timings.forEach(function(timing, index) {
                // timing_name is stored in DB (format: "HH:MM - HH:MM")
                var display = timing.timing_name || '';
                // escape display for attribute
                var escaped = $('<div/>').text(display).html();
                var row = '<tr data-timing-id="' + timing.t_id + '" data-timing-name="' + escaped +
                    '">' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td class="text-center">' + display + '</td>' +
                    '<td class="text-center">' +
                    '<button class="btn btn-sm btn-warning edit-timing me-2"><i class="bi-pencil"></i></button>' +
                    '<button class="btn btn-sm btn-danger delete-timing"><i class="bi bi-trash"></i></button>' +
                    '</td>' +
                    '</tr>';
                tbody.append(row);
            });
            create_datatable(tableid);
        }

        // Call on load
        fetchTimings();

        // Helper function to convert 12-hour to 24-hour format
        function convertTo24Hour(time12h, ampm) {
            if (!time12h) return '';
            var [hours, minutes] = time12h.split(':');
            hours = parseInt(hours);
            if (hours === 12) hours = 0;
            if (ampm === 'PM') hours += 12;
            return ('0' + hours).slice(-2) + ':' + minutes;
        }

        // Helper function to convert 24-hour to 12-hour format with AM/PM
        function convertTo12Hour(time24h) {
            if (!time24h) return {
                time: '',
                ampm: 'AM'
            };
            var [hours, minutes] = time24h.split(':');
            hours = parseInt(hours);
            var ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // convert 0 to 12
            return {
                time: ('0' + hours).slice(-2) + ':' + minutes,
                ampm: ampm
            };
        }

        // Add Timing submission
        $('#addTimingForm').on('submit', function(e) {
            e.preventDefault();
            var start = $('#timingStart').val();
            var startAmPm = $('#timingStartAmPm').val();
            var end = $('#timingEnd').val();
            var endAmPm = $('#timingEndAmPm').val();

            if (!start || !end) {
                alert('Please enter both start and end times.');
                return;
            }

            // client-side format validation (12-hour HH:MM)
            var time12Re = /^(0?[1-9]|1[0-2]):[0-5][0-9]$/;
            if (!time12Re.test(start) || !time12Re.test(end)) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Enter time in HH:MM format (12-hour)',
                    showConfirmButton: false,
                    timer: 2000
                });
                return;
            }

            // Convert to 24-hour format for comparison and storage
            var start24 = convertTo24Hour(start, startAmPm);
            var end24 = convertTo24Hour(end, endAmPm);

            if (start24 >= end24) {
                alert('End time must be after start time.');
                return;
            }

            // Format display as "HH:MM AM/PM - HH:MM AM/PM"
            var timingName = start + ' ' + startAmPm + ' - ' + end + ' ' + endAmPm;
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'create_timing',
                    timing_name: timingName
                },
                dataType: 'json',
                success: function(response) {
                    if ((response.success && response.success === true) || (response
                            .status &&
                            response.status === 'success')) {
                        $('#addTimingModal').modal('hide');
                        $('#timingStart').val('');
                        $('#timingEnd').val('');
                        fetchTimings();
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message || 'Timing added',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to add timing: ' + (response
                                .message || ''),
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                },
                error: function(xhr, status, err) {
                    // log server response for debugging
                    console.error('Add timing AJAX error:', status, err, xhr
                        .responseText);
                    var serverMsg = '';
                    try {
                        var json = JSON.parse(xhr.responseText);
                        serverMsg = json.message || '';
                    } catch (e) {
                        serverMsg = xhr.responseText || '';
                    }
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'An error occurred while adding timing. ' +
                            serverMsg,
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            });
        });

        // Edit timing button click
        $(document).on('click', '.edit-timing', function() {
            var row = $(this).closest('tr');
            var timingId = row.data('timing-id');
            var timingName = row.data('timing-name') || '';
            // parse timingName into start and end parts (now includes AM/PM)
            var parts = timingName.split('-');
            // Each part now has time and AM/PM
            var startParts = parts.length > 0 ? parts[0].trim().split(' ') : ['', ''];
            var endParts = parts.length > 1 ? parts[1].trim().split(' ') : ['', ''];

            $('#editTimingId').val(timingId);
            $('#editTimingStart').val(startParts[0] || '');
            $('#editTimingStartAmPm').val(startParts[1] || 'AM');
            $('#editTimingEnd').val(endParts[0] || '');
            $('#editTimingEndAmPm').val(endParts[1] || 'AM');

            $('#editTimingError').addClass('d-none').text('');
            $('#editTimingModal').modal('show');
        });

        // Edit timing form submit
        $('#editTimingForm').on('submit', function(e) {
            e.preventDefault();
            var timingId = $('#editTimingId').val();
            var start = $('#editTimingStart').val();
            var startAmPm = $('#editTimingStartAmPm').val();
            var end = $('#editTimingEnd').val();
            var endAmPm = $('#editTimingEndAmPm').val();
            var $error = $('#editTimingError');

            $error.addClass('d-none').text('');
            if (!start || !end) {
                $error.removeClass('d-none').text('Please enter both start and end times.');
                return;
            }

            // client-side format validation (12-hour)
            var time12Re = /^(0?[1-9]|1[0-2]):[0-5][0-9]$/;
            if (!time12Re.test(start) || !time12Re.test(end)) {
                $error.removeClass('d-none').text('Enter time in HH:MM format (12-hour).');
                return;
            }

            // Convert to 24-hour for comparison
            var start24 = convertTo24Hour(start, startAmPm);
            var end24 = convertTo24Hour(end, endAmPm);

            if (start24 >= end24) {
                $error.removeClass('d-none').text('End time must be after start time.');
                return;
            }

            // Use 12-hour format with AM/PM for display
            var timingName = start + ' ' + startAmPm + ' - ' + end + ' ' + endAmPm;
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'edit_timing',
                    timing_id: timingId,
                    timing_name: timingName
                },
                dataType: 'json',
                success: function(response) {
                    if ((response.success && response.success === true) || (response
                            .status &&
                            response.status === 'success')) {
                        $('#editTimingModal').modal('hide');
                        fetchTimings();
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message || 'Timing updated',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        $error.removeClass('d-none').text(response.message ||
                            'Failed to update timing.');
                    }
                },
                error: function(xhr, status, err) {
                    console.error('Edit timing AJAX error:', status, err, xhr
                        .responseText);
                    $error.removeClass('d-none').text(
                        'An error occurred while updating the timing. ' + (xhr
                            .responseText || ''));
                }
            });
        });

        // Delete timing: open modal
        $(document).on('click', '.delete-timing', function() {
            var row = $(this).closest('tr');
            var timingId = row.data('timing-id');
            $('#deleteTimingId').val(timingId);
            $('#deleteTimingModal').modal('show');
        });

        // Confirm delete timing
        $('#confirmDeleteTimingBtn').on('click', function() {
            var timingId = $('#deleteTimingId').val();
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'delete_timing',
                    timing_id: timingId
                },
                dataType: 'json',
                success: function(response) {
                    if ((response.success && response.success === true) || (response
                            .status &&
                            response.status === 'success')) {
                        $('#deleteTimingModal').modal('hide');
                        fetchTimings();
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: response.message || 'Timing deleted',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Failed to delete timing: ' + (response
                                .message ||
                                ''),
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'An error occurred while deleting the timing.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        });

        //script data table
        $('#issuesTable').DataTable({
            searching: true,
            paging: true,
            ordering: true
        });
        $('#staffTable').DataTable({
            searching: true,
            paging: true,
            ordering: true
        });
    });
</script>
<!-- ------------------------------
    || Discipline High Alert  Script ||
    ----------------------------- -->

<script>
    // (Removed) file icon inline styles — buttons will use default/bootstrap styles
    $(function() {
        const api = 'DC_discipline_api.php';
        const $tbody = $('#ha_table_body');
        const $saveBtn = $('#haSaveBtn');
        const $form = $('#haForm');

        function showToast(msg) {
            if (window.Swal)
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: msg,
                    showConfirmButton: false,
                    timer: 1500
                });
            else console.log(msg);
        }

        function esc(s) {
            return $('<div>').text(s || '').html();
        }

        function ymdToDmy(ymd) {
            if (!ymd) return '';
            var m = ymd.match(/^(\d{4})-(\d{2})-(\d{2})/);
            if (!m) return ymd;
            return m[3] + '-' + m[2] + '-' + m[1];
        }

        function dmyToYmd(dmy) {
            if (!dmy) return null;
            var m = dmy.match(/^(\d{2})-(\d{2})-(\d{4})$/);
            if (!m) return null;
            return m[3] + '-' + m[2] + '-' + m[1];
        }

        function getYmd(s) {
            if (!s) return '';
            s = s.toString().trim();
            var m = s.match(/(\d{4}-\d{2}-\d{2})/);
            if (m) return m[1];
            var m2 = s.match(/(\d{2}-\d{2}-\d{4})/);
            if (m2) {
                var p = m2[1].split('-');
                return p[2] + '-' + p[1] + '-' + p[0];
            }
            return s;
        }

        function getDmy(s) {
            if (!s) return '';
            s = s.toString().trim();
            var ymd = getYmd(s);
            if (!ymd) return '';
            return ymdToDmy(ymd);
        }

        // Render table using DataTables API ( destroy)
        function render(rows) {
            let table;
            if ($.fn.DataTable.isDataTable('#detailsTable11')) {
                table = $('#detailsTable11').DataTable();
                table.clear();
            }
            //destroy
            function destroyTable() {
                if ($.fn.DataTable.isDataTable('#detailsTable11')) {
                    $('#detailsTable11').DataTable().clear().destroy();
                    $('#detailsTable11 tbody').empty();
                }
            }


            $tbody.empty();
            let i = 0;
            if (rows && rows.length > 0) {
                rows.forEach(r => {
                    i++;
                    const fileHtml = r.file_upload ? (
                        '<span class="ha-file-actions">' +
                        '<a class="btn btn-sm ha-file-view" title="View" href="#" data-file-url="' +
                        esc(r.file_upload) + '" data-file="' + esc(r.file_upload) +
                        '" data-bs-toggle="modal" data-bs-target="#haFileModal" style="background:#14c4f0ff;border:2px solid #fff;color:black;padding:2px 6px;border-radius:6px;">' +
                        '<i class="fa fa-eye eye-icon" style=""></i></a>' +
                        '<a class="ha-file-icon download" title="Download" href="' + esc(r
                            .file_upload) + '" download><i class="fas fa-download"></i></a>' +
                        '</span>'
                    ) : '';
                    const actions =
                        '<button class="btn btn-sm btn-warning me-1 ha-edit" data-hid="' + esc(r
                            .h_id) + '" data-sid="' + esc(r.s_id) +
                        '"><i class="bi-pencil"></i></button>' +
                        '<button class="btn btn-sm btn-danger ha-delete" data-hid="' + esc(r.h_id) +
                        '" data-sid="' + esc(r.s_id) + '"><i class="bi bi-trash"></i></button>';
                    const infoBtn =
                        '<span style="display:inline-flex;align-items:center;gap:6px;white-space:nowrap;">' +
                        '<button class="btn btn-sm btn-outline-secondary ha-search p-0" title="Student details" ' +
                        'data-sreg="' + esc(r.sreg_no) + '" data-name="' + esc(r.s_name) +
                        '" data-batch="' + esc(r.batch) + '" data-dept="' + esc(r.dept) + '" ' +
                        'data-mentor="' + esc(r.mentor) + '" data-advisor="' + esc(r.advisor) +
                        '">' +
                        '<i class="fas fa-user" style="font-size:12px;padding:4px;vertical-align:middle;display:inline-block;"></i></button>' +
                        '</span>';

                    const row = '<tr>' +
                        '<td>' + esc(i) + '</td>' +
                        '<td><span style="white-space:nowrap;">' + esc(r.sreg_no || '') + ' ' +
                        infoBtn +
                        '</span></td>' +
                        '<td>' + esc(r.entry_date ? getDmy(r.entry_date) : '') + '</td>' +
                        '<td>' + esc(r.reason || '') + '</td>' +
                        '<td>' + esc(r.enquiry_date ? getDmy(r.enquiry_date) : '') + '</td>' +
                        '<td>' + esc(r.suspension_sdate ? getDmy(r.suspension_sdate) : '') +
                        '</td>' +
                        '<td>' + esc(r.suspension_edate ? getDmy(r.suspension_edate) : '') +
                        '</td>' +
                        '<td>' + esc(r.action_taken || '') + '</td>' +
                        '<td>' + fileHtml + '</td>' +
                        '<td class="text-center">' + actions + '</td>' +
                        '</tr>';
                    $tbody.append(row);
                });
            }

            if (!table) {
                $('#detailsTable11').DataTable({
                    searching: true,
                    paging: true,
                    ordering: true
                });
            } else {
                table.rows.add($('#detailsTable11 tbody tr')).draw();
            }
        }

        // Load records
        function load() {
            $.post(api, {
                action: 'ha_read_all'
            }, function(resp) {
                if (resp && resp.success) render(resp.data || []);
                else $tbody.html(
                    '<tr><td colspan="11" class="text-center">Error loading</td></tr>');
            }, 'json').fail(function() {
                $tbody.html('<tr><td colspan="11" class="text-center">Error loading</td></tr>');
            });
        }

        try {
            window.fetchHighAlert = load;
        } catch (e) {}
        window.addEventListener('highalert:changed', function() {
            try {
                load();
            } catch (e) {}
        });

        $(document).on('shown.bs.tab', function(e) {
            try {
                const $pane = $($(e.target).attr('data-bs-target') || $($(e.target).attr('href')));
                if ($pane && $pane.find && $pane.find('#detailsTable11').length) load();
            } catch (err) {}
        });

        // Reset form on Add button / modal close
        $('button[data-bs-target="#addDetailsModal"]').on('click', function() {
            const f = document.getElementById('haForm');
            if (f) try {
                f.reset();
            } catch (e) {}
            // Always clear ha_row_id so new record is added, not updated
            $('#ha_row_id').val('');
            $('#ha_sid, #ha_section').val('');
            $('#ha_date_error').addClass('d-none').text('');
            $('#ha_submit_status').text('');
            const fIn = document.getElementById('inputGroupFile04');
            if (fIn) fIn.value = '';
            $('#ha_existing_file_wrap').hide();
            $('#addDetailsModalLabel').text('Add Student Details');
            $('#ha_register').prop('disabled', false);
        });
        $('#addDetailsModal').on('hidden.bs.modal', function() {
            const f = document.getElementById('haForm');
            if (f) try {
                f.reset();
            } catch (e) {}
            $('#ha_row_id, #ha_sid, #ha_section').val('');
            $('#ha_date_error').addClass('d-none').text('');
            $('#ha_submit_status').text('');
            const fIn = document.getElementById('inputGroupFile04');
            if (fIn) fIn.value = '';
            $('#ha_existing_file_wrap').hide();
            $('#addDetailsModalLabel').text('Add Student Details');
            $('#ha_register').prop('disabled', false);
        });

        // Student info popup
        $(document).on('click', '.ha-search', function() {
            const $b = $(this);
            $('#si_reg').text($b.data('sreg') || '');
            $('#si_name').text($b.data('name') || '');
            $('#si_batch').text($b.data('batch') || '');
            $('#si_dept').text($b.data('dept') || '');
            $('#si_mentor').text($b.data('mentor') || '');
            $('#si_occurrence').text($b.data('occurrence') || '');
            $('#si_issue').text($b.data('issue') || '');
            $('#studentInfoModal').modal('show');
        });

        // Edit record
        $(document).on('click', '.ha-edit', function() {
            const h_id = $(this).data('hid');
            const s_id = $(this).data('sid');
            if (!h_id || !s_id) return;
            $.post(api, {
                action: 'ha_get',
                h_id: h_id,
                s_id: s_id
            }, function(resp) {
                if (resp && resp.success && resp.data) {
                    const d = resp.data;
                    $('#ha_register').val(d.sreg_no || '');
                    $('#ha_register').prop('disabled', true);
                    $('#addDetailsModalLabel').text('Edit Student Details');
                    $('#ha_name').val(d.s_name || '');
                    $('#ha_batch').val(d.batch || '');
                    $('#ha_dept').val(d.dept || '');
                    $('#ha_entry_date').val(d.entry_date ? getYmd(d.entry_date) : '');
                    $('#ha_enquiry_date').val(d.enquiry_date ? getYmd(d.enquiry_date) : '');
                    $('#ha_susp_start').val(d.suspension_sdate ? getYmd(d
                        .suspension_sdate) : '');
                    $('#ha_susp_end').val(d.suspension_edate ? getYmd(d.suspension_edate) :
                        '');
                    $('#ha_reason').val(d.reason || '');
                    $('#ha_mentor').val(d.mentor || '');
                    $('#ha_advisor').val(d.advisor || '');
                    $('#ha_action_taken').val(d.action_taken || '');
                    $('#ha_row_id').val(d.s_id || '');


                    // Show existing file button when editing if a file exists
                    if (d.file_upload) {
                        $('#ha_existing_file_wrap').show();
                        $('#haViewFileBtn').attr('data-file-url', d.file_upload).attr('data-file', d.file_upload);
                    } else {
                        $('#ha_existing_file_wrap').hide();
                        $('#haViewFileBtn').removeAttr('data-file-url').removeAttr('data-file');
                    }

                    $('#addDetailsModal').modal('show');
                } else showToast(resp && resp.message ? resp.message :
                    'Failed to fetch record');
            }, 'json').fail(function() {
                showToast('Request failed');
            });
        });

        // High Alert Delete record

        $(document).on('click', '.ha-delete', function() {
            const h_id = $(this).data('hid');
            const s_id = $(this).data('sid');
            if (!h_id || !s_id) return;
            Swal.fire({
                title: "Are you sure?",
                text: "This record will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {

                    $.post(api, {
                        action: 'ha_delete',
                        h_id: h_id,
                        s_id: s_id
                    }, function(resp) {
                        if (resp && resp.success) {

                            // ✅ Show your toast only (no SweetAlert success popup)
                            showToast("Deleted successfully");

                            load();
                            window.dispatchEvent(new CustomEvent('highalert:changed'));

                        } else {
                            showToast(resp && resp.message ? resp.message :
                                "Delete failed");
                        }
                    }, 'json').fail(function() {
                        showToast("Request failed");
                    });

                }
            });

        });

        // Fetch student data
        $('#ha_fetch_btn').on('click', function() {
            const reg = $('#ha_register').val().trim();
            if (!reg) return alert('Enter register number');
            $.post(api, {
                action: 'ha_validate',
                reg: reg
            }, function(res) {
                if (res && res.success) {
                    const d = res.data || {};
                    $('#ha_sid').val(d.sid || '');
                    $('#ha_name').val(d.sname || '');
                    $('#ha_batch').val(d.batch || '');
                    $('#ha_dept').val(d.dept || '');
                    $('#ha_section').val(d.section || '');
                    $('#ha_mentor').val(d.mentor || '');
                    $('#ha_status').val(d.status || '');
                    showToast('Details fetched');
                } else alert(res && res.message ? res.message : 'Not found');
            }, 'json').fail(function() {
                alert('Lookup failed');
            });
        });

        // Load file preview into #haFileModal when it's shown (supports data-file-url from trigger)
        $('#haFileModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const url = button.data('file-url') || button.data('file') || button.attr('href');
            if (!url) return;
            const $body = $('#haFileModalBody');
            $body.empty();
            $('#haFileDownload').attr('href', url);
            const ext = (url.split('.').pop() || '').toLowerCase();
            if (['png', 'jpg', 'jpeg', 'gif', 'webp', 'bmp', 'svg'].indexOf(ext) !== -1) {
                $body.html('<div class="p-2 text-center"><img src="' + url +
                    '" class="img-fluid" style="max-height:520px;" alt="attachment"></div>');
            } else if (ext === 'pdf') {
                $body.html('<div style="height:520px;"><iframe src="' + url +
                    '" style="width:100%;height:100%;border:0"></iframe></div>');
            } else {
                $body.html(
                    '<div class="p-3">Preview not available. Use Download to open file.</div>');
            }
        });

        $saveBtn.on('click', function() {

            const formEl = document.getElementById('haForm');
            if (!formEl) return;

            // ---------- Helper ----------
            function showError(msg) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validation Error',
                    text: msg
                });
            }

            // ---------- Basic fields ----------
            const sreg = $('#ha_register').val().trim();
            const name = $('#ha_name').val().trim();
            const dept = $('#ha_dept').val().trim();

            if (!sreg || !name || !dept) {
                showError('Register number, Name, and Department are required.');
                return;
            }

            // ---------- Dates ----------
            const entry = $('#ha_entry_date').val().trim();
            const enquiry = $('#ha_enquiry_date').val().trim();
            const suspStart = $('#ha_susp_start').val().trim();
            const suspEnd = $('#ha_susp_end').val().trim();

            const isUpdate = $('#ha_row_id').val().trim() !== '';

            let entryY = '',
                enquiryY = '',
                sY = null,
                eY = null;

            // Required dates for NEW record
            if (!isUpdate) {
                if (!entry) return showError('Entry Date is required');
                if (!enquiry) return showError('Enquiry Date is required');
                if (!suspStart) return showError('Suspension Start Date is required');
            }

            // Entry date format
            if (entry) {
                const dmy = /^\d{2}-\d{2}-\d{4}$/.test(entry);
                const ymd = /^\d{4}-\d{2}-\d{2}$/.test(entry);
                if (!dmy && !ymd) return showError('Entry date must be dd-mm-yyyy or yyyy-mm-dd');
                entryY = dmy ? dmyToYmd(entry) : entry;
            }

            // Enquiry date format
            if (enquiry) {
                const dmy = /^\d{2}-\d{2}-\d{4}$/.test(enquiry);
                const ymd = /^\d{4}-\d{2}-\d{2}$/.test(enquiry);
                if (!dmy && !ymd) return showError('Enquiry date must be dd-mm-yyyy or yyyy-mm-dd');
                enquiryY = dmy ? dmyToYmd(enquiry) : enquiry;
            }

            // Suspension logic
            if (!suspStart && suspEnd)
                return showError('Suspension Start Date is required if End Date is provided');

            if (suspStart) {
                const dmy = /^\d{2}-\d{2}-\d{4}$/.test(suspStart);
                const ymd = /^\d{4}-\d{2}-\d{2}$/.test(suspStart);
                if (!dmy && !ymd)
                    return showError('Suspension start date must be dd-mm-yyyy or yyyy-mm-dd');
                sY = dmy ? dmyToYmd(suspStart) : suspStart;
            }

            if (suspEnd) {
                const dmy = /^\d{2}-\d{2}-\d{4}$/.test(suspEnd);
                const ymd = /^\d{4}-\d{2}-\d{2}$/.test(suspEnd);
                if (!dmy && !ymd)
                    return showError('Suspension end date must be dd-mm-yyyy or yyyy-mm-dd');
                eY = dmy ? dmyToYmd(suspEnd) : suspEnd;
            }

            if (sY && eY && new Date(eY) < new Date(sY))
                return showError('Suspension end date cannot be earlier than start date');

            // ---------- File Validation ----------
            const fileInput = document.getElementById('inputGroupFile04');

            // File required only for NEW record
            if (!isUpdate && (!fileInput || fileInput.files.length === 0)) {
                showError('Please upload an image or PDF file.');
                fileInput.classList.add('is-invalid');
                return;
            }

            if (fileInput && fileInput.files.length > 0) {

                const file = fileInput.files[0];
                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'application/pdf'
                ];

                if (!allowedTypes.includes(file.type)) {
                    showError('Only images (JPG, PNG) and PDF files are allowed.');
                    fileInput.classList.add('is-invalid');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    showError('File size must be less than 2 MB.');
                    fileInput.classList.add('is-invalid');
                    return;
                }

                fileInput.classList.remove('is-invalid');
            }

            // ---------- FormData ----------
            const fd = new FormData();

            fd.append('action', isUpdate ? 'ha_update' : 'ha_submit');
            if (isUpdate) fd.append('s_id', $('#ha_row_id').val().trim());

            fd.append('sreg_no', sreg.toUpperCase());
            fd.append('s_name', name);
            fd.append('batch', $('#ha_batch').val().trim());
            fd.append('dept', dept);
            fd.append('sid', $('#ha_sid').val().trim());
            fd.append('section', $('#ha_section').val().trim());
            fd.append('status', $('#ha_status').val().trim());
            fd.append('entry_date', entryY);
            fd.append('enquiry_date', enquiryY);
            if (sY) fd.append('suspension_sdate', sY);
            if (eY) fd.append('suspension_edate', eY);
            fd.append('mentor', $('#ha_mentor').val().trim());
            fd.append('reason', $('#ha_reason').val().trim());
            fd.append('advisor', $('#ha_advisor').val().trim());
            fd.append('action_taken', $('#ha_action_taken').val().trim());

            if (fileInput && fileInput.files.length > 0)
                fd.append('file_upload', fileInput.files[0]);

            // ---------- Submit ----------
            fetch(api, {
                    method: 'POST',
                    body: fd
                })
                .then(r => r.json())
                .then(res => {
                    if (res && res.success) {
                        showToast(res.message || (isUpdate ? 'Updated successfully' : 'Saved successfully'));
                        $('#addDetailsModal').modal('hide');
                        formEl.reset();
                        if (fileInput) fileInput.value = '';
                        load();
                    } else {
                        Swal.fire('Error', res.message || 'Save failed', 'error');
                    }
                })
                .catch(() => Swal.fire('Error', 'Request failed', 'error'));
        });


        // Initial load
        load();
    });
</script>

<!-- ------------------------------
    || Search Discipline Records - Script ||
    ----------------------------- -->
<style>
    /* Increase issue column width */
    #detailsTable th:nth-child(5),
    #detailsTable td:nth-child(5) {
        min-width: 220px;
        width: 220px;
    }
</style>
<script>
    $(document).ready(function() {
        create_report_datatable('#detailsTable');

        // Prevent Enter key from triggering submit or filter
        $('#sregInput').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                return false;
            }
        });

        // Filter button
        $('#filterBtn').click(function() {
            let sreg_no = $('#sregInput').val().trim();
            if (!sreg_no) {
                // Keep table empty until a reg no is provided
                DisplaySearchTable([]);
                // Optional: brief message
                alert('Please enter a Registration Number to filter.');
                return;
            }
            load_filtered_records(sreg_no);
        });

        // Reset button
        $('#resetBtn').click(function() {
            $('#sregInput').val('');
            // Clear the table and keep it empty after reset
            DisplaySearchTable([]);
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
            success: function(response) {
                DisplaySearchTable(response.data);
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
                action: 'dc_search_records',
                operation: 'filter',
                sreg_no: sreg_no
            },
            success: function(response) {
                DisplaySearchTable(response.data);
            },
            error: function(xhr) {
                console.log('Error filtering records:', xhr.responseText);
            }
        });
    }

    // Display the table data
    function DisplaySearchTable(data) {
        let tableid = "#detailsTable";
        let bodyid = "#student_table_body";
        destroy_report_datatable(tableid);
        $(bodyid).empty();

        if (!data || data.length === 0) {
            // Leave table empty until user provides a filter
            create_report_datatable(tableid);
            return;
        }

        let sno = 1;
        data.forEach(item => {
            // Build issue cell with reason and time details if available
            let issueCell = item.issue_name || '';
            if (item.timing_name) {
                issueCell += `<br><strong>Time: </strong>${item.timing_name}`;
            }
            if (item.remarks) {
                issueCell += `<br><strong>Place: </strong>${item.remarks}`;
            }

            $(bodyid).append(`
        <tr>
          <td>${sno++}</td>
          <td>${item.s_name || '-'}</td>
                    <td>${item.entry_date ? formatDateToDDMMYYYY(item.entry_date) : '-'}</td>
                    <td>${formatTimeToHHMM(item.entry_time)}</td>
          <td>${issueCell}</td>
          <td>${item.status}</td>
          <td>${item.status && item.status.toLowerCase() === 'closed' && item.close_date ? formatDateToDDMMYYYY(item.close_date) : '-'}</td>
          <td>${item.action_taken}</td>
          <td>${item.mentor}</td>
          <td>${item.occurrence}</td>
          <td style="text-align: center;">
            <button class="btn btn-primary btn-sm" onclick="viewFile('${item.file || ''}')" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-eye"></i>
            </button>
          </td>
          <td style="text-align: center;">
            <button class="btn btn-success btn-sm rounded-circle" onclick="deleteSearchRecord(${item.s_id})" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
              <i class="fas fa-check"></i>
            </button>
          </td>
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

    // View file function
    function viewFile(filePath) {
        if (!filePath) {
            Swal.fire({
                icon: 'warning',
                title: 'No File',
                text: 'No file attached to this record'
            });
            return;
        }

        // Set iframe src and show Bootstrap modal
        $('#fileViewFrame').attr('src', filePath);
        $('#fileViewModal').modal('show');
    }

    // Delete search record
    function deleteSearchRecord(s_id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'dc_search_records',
                        operation: 'delete',
                        s_id: s_id
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire(
                                'Deleted!',
                                'Record deleted successfully',
                                'success'
                            );
                            // Refresh the table with current filter
                            let sreg_no = $('#sregInput').val().trim();
                            if (sreg_no) {
                                load_filtered_records(sreg_no);
                            } else {
                                DisplaySearchTable([]);
                            }
                        } else {
                            Swal.fire(
                                'Error!',
                                'Failed to delete record: ' + (response.message || 'Unknown error'),
                                'error'
                            );
                        }
                    },
                    error: function(xhr) {
                        console.log('Error deleting record:', xhr.responseText);
                        Swal.fire(
                            'Error!',
                            'Error occurred while deleting record',
                            'error'
                        );
                    }
                });
            }
        });
    }
</script>

<!-- ------------------------------
    || Discipline Report - Script ||
    ------------------------------ -->
<script>
    //jquery
    (function() {
        // Provide shared helpers for this module scope; fallback to global if already defined
        if (typeof window.formatTimeToHHMM !== 'function') {
            window.formatTimeToHHMM = function(timeValue) {
                if (timeValue === null || timeValue === undefined) return '----';
                const s = String(timeValue).trim();
                if (!s) return '----';
                const m = s.match(/^(\d{2}):(\d{2})/);
                if (m) return `${m[1]}:${m[2]}`;
                return s;
            };
        }

        // Helper function to convert image to Base64
        if (typeof window.getBase64Image !== 'function') {
            window.getBase64Image = function(imageSrc) {
                return new Promise((resolve, reject) => {
                    const img = new Image();
                    img.crossOrigin = 'Anonymous';
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        canvas.width = img.width;
                        canvas.height = img.height;
                        ctx.drawImage(img, 0, 0);
                        const dataURL = canvas.toDataURL('image/jpeg');
                        resolve(dataURL);
                    };
                    img.onerror = function() {
                        reject(new Error('Failed to load image: ' + imageSrc));
                    };
                    img.src = imageSrc;
                });
            };
        }

        $(document).ready(function() {
            //change - commented line 4194
            // create_report_datatable('#report_detailsTable');
            load_all_dropdowns();
            // load_current_day_report();

            // Default date-range: leave empty (do not pre-fill with today's date)
            $('#from_date').val('');
            $('#to_date').val('');

            filter_date();
            //change - line 4204-4208
            // Hide charts card by default - only show when filter is applied
            $('#reportChartsCard').hide();
            // Hide export buttons by default - only show when filter is applied
            $('#export_buttons_container').hide();

            // Load all data by default
            load_all_report_data();
            // Load filtered report using default date range (today) so table and charts render
            load_report_data(false);
        });

        function hasAnyReportFilter() {
            const dept = $('#department_dropdown').val();
            const year = $('#year_dropdown').val();
            const issue = $('#issue_name_dropdown').val();
            const occurrence = $('#occurrence_dropdown').val();
            const status = $('#status_dropdown').val();
            const mentor = $('#mentor_dropdown').val();
            const academicYear = $('#academicYear_dropdown').val();
            const semester = $('#semester_dropdown').val();
            const fromDate = $('#from_date').val();
            const toDate = $('#to_date').val();
            return !!(dept || year || issue || occurrence || status || mentor || academicYear || semester || fromDate || toDate);
        }

        function setReportChartsVisible(visible) {
            const $card = $('#reportChartsCard');
            if (!$card.length) return;
            if (visible) {
                $card.show();
            } else {
                $card.hide();
            }
        }

        //on click filter button - only apply filter when at least one filter is chosen
        $('#report_filter').click(function() {
            // collect current filter values
            const dept = $('#department_dropdown').val();
            const year = $('#year_dropdown').val();
            const issue = $('#issue_name_dropdown').val();
            const occurrence = $('#occurrence_dropdown').val();
            const status = $('#status_dropdown').val();
            const mentor = $('#mentor_dropdown').val();
            const academicYear = $('#academicYear_dropdown').val();
            const semester = $('#semester_dropdown').val();
            let fromDate = $('#from_date').val();
            let toDate = $('#to_date').val();

            // Normalize date inputs so a single date works as a range
            if (fromDate && !toDate) {
                toDate = fromDate;
                $('#to_date').val(toDate);
            }
            if (toDate && !fromDate) {
                fromDate = toDate;
                $('#from_date').val(fromDate);
            }

            if (fromDate && toDate && fromDate > toDate) {
                alert('From Date cannot be later than To Date.');
                return;
            }

            const hasFilter = hasAnyReportFilter();
            if (!hasFilter) {
                alert('Please select at least one filter to apply.');
                return;
            }
            // at least one filter selected — proceed
            load_report_data(hasFilter);
        });

        //on click filter clear button
        $('#report_filter_clear').click(function() {
            // Reset all dropdowns to default (initial stage)
            $('#department_dropdown').val('').trigger('change'); // also disables mentor and resets its placeholder
            $('#year_dropdown').val('');
            $('#issue_name_dropdown').val('');
            $('#occurrence_dropdown').val('');
            $('#status_dropdown').val('');
            $('#mentor_dropdown').val('');
            $('#academicYear_dropdown').val('');
            $('#semester_dropdown').val('');

            // Reset date range -> clear dates (no default current-day report)
            $('#from_date').val('');
            $('#to_date').val('');

            // Repopulate dropdown options to initial state
            load_all_dropdowns();
            //change -line 4257-4261
            // Hide the charts card
            $('#reportChartsCard').hide();

            // Load all data (return to default state without charts)
            load_all_report_data();
            // Return data view to initial state without charts
            load_report_data(false);
        });

        //on click export as pdf button
        $('#export_pdf').click(function() {
            try {
                exportReport('pdf');
            } catch (error) {
                console.error('PDF Export Error:', error);
                alert('Error generating PDF: ' + error.message);
            }
        });

        //on click export as excel button
        $('#export_excel').click(function() {
            exportReport('excel');
        });
        // Load all dropdowns
        function load_all_dropdowns() {

            load_dropdown('get_department_dropdown_options', '#department_dropdown');
            load_dropdown('get_year_dropdown_options', '#year_dropdown');
            load_dropdown('get_issue_dropdown_options', '#issue_name_dropdown');
            load_dropdown('get_occurrence_dropdown_options', '#occurrence_dropdown');
            load_dropdown('get_status_dropdown_options', '#status_dropdown');
            load_dropdown('get_academicYear_dropdown_options', '#academicYear_dropdown');
            // Populate semester defaults 1..8 on initial load
            populateSemesterDefaults();
        }

        function populateSemesterDefaults() {
            let $sem = $('#semester_dropdown');
            let defaultText = $sem.find('option:first').text() || '-- Select Semester --';
            $sem.empty().append('<option value="">' + defaultText + '</option>');
            for (let s = 1; s <= 8; s++) {
                $sem.append('<option value="' + s + '">' + s + '</option>');
            }
        }

        function load_dropdown(action, selector) {
            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                dataType: "json",
                data: {
                    action: action
                },
                success: function(response) {
                    let $sel = $(selector);
                    let defaultOptionText = $sel.find('option:first').text();

                    $sel.empty().append('<option value="">' + defaultOptionText + '</option>');

                    if (response.success) {
                        response.data.forEach(function(item) {
                            $sel.append('<option value="' + item.value + '">' + item.text +
                                '</option>');
                        });
                    }
                }
            });
        }


        // When department changes, fetch mentors for that department
        $('#department_dropdown').on('change', function() {
            let department = $(this).val();
            let $sel = $('#mentor_dropdown');

            if (department) {
                // Enable mentor dropdown and clear options
                $sel.prop('disabled', false);
                $sel.empty().append('<option value="">-- Select Mentor --</option>');

                $.ajax({
                    url: "DC_discipline_api.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        action: 'get_mentor_dropdown_options',
                        department: department
                    },
                    success: function(response) {
                        if (response.success) {
                            response.data.forEach(function(item) {

                                $sel.append('<option value="' + item.value + '">' +
                                    item
                                    .text + '</option>');
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log("Error fetching mentors:", xhr.responseText);
                    }
                });
            } else {
                // Disable mentor dropdown if no department selected
                $sel.prop('disabled', true);
                $sel.empty().append('<option value="">-- Select Department First --</option>');
            }
        });

        /*   // When semester is changed by the user, immediately fetch rows for that semester
            $('#semester_dropdown').on('change', function(e) {
                let sem = $(this).val();
                // If a semester was selected by the user (non-empty), fetch data
                if (sem) {
                    load_report_data();
                }
            });
         */


        function filter_date() {
            let today = new Date().toISOString().split('T')[0];

            $('#to_date').attr('max', today);

            $('#from_date, #to_date').on('change', function() {
                let fromDate = $('#from_date').val();
                let toDate = $('#to_date').val();

                // If From Date is selected but To Date is empty, set To Date to today
                if (fromDate && !toDate) {
                    $('#to_date').val(today);
                    toDate = today;
                }

                // Check if From Date is later than To Date
                if (fromDate && toDate && fromDate > toDate) {
                    alert('From Date cannot be later than To Date.');
                    $(this).val('');
                }
            });
        }
        //change - line 4398-4420 
        //datatable
        function create_report_datatable(tableid, options = {}) {

            const defaults = {
                searching: true,
                paging: true,
                ordering: true,
                language: {
                    emptyTable: 'No details available in table'
                }
            };

            const config = Object.assign({}, defaults, options);
            $(tableid).DataTable(config);
        }
        //destroy datatable
        function destroy_report_datatable(tableid) {
            if ($.fn.DataTable.isDataTable(tableid)) {
                $(tableid).DataTable().destroy();
            } else {
                console.log("not a datatable");
            }
        }

        // Function to format date to DD-MM-YYYY
        function formatDateToDDMMYYYY(dateString) {
            if (!dateString || dateString === 'not closed') return dateString;

            // Handle various date formats
            let date;
            if (dateString.includes('-')) {
                // Split the date part from time if exists
                let datePart = dateString.split(' ')[0];
                let parts = datePart.split('-');

                // Check if format is YYYY-MM-DD
                if (parts[0].length === 4) {
                    date = new Date(dateString);
                } else {
                    // DD-MM-YYYY format
                    return dateString;
                }
            } else {
                date = new Date(dateString);
            }

            if (isNaN(date.getTime())) return dateString;

            let day = String(date.getDate()).padStart(2, '0');
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let year = date.getFullYear();

            return `${day}-${month}-${year}`;
        }
        // Custom Sorting Function
        function sortDisciplineData(data) {
            data.sort((a, b) => {
                // Step 1: Define Status Priority (Lower number = Higher priority/Comes first)
                const statusPriority = (status) => {
                    if (status === 'Pending') return 1;
                    if (status === 'Closed') return 2;
                    return 3; // Any other status
                };

                const priorityA = statusPriority(a.status);
                const priorityB = statusPriority(b.status);

                // A. Primary Sort: Sort by Status Priority (ASCENDING)
                if (priorityA !== priorityB) {
                    return priorityA - priorityB;
                }

                // B. Secondary Sort: If same Status, sort by Occurrence (DESCENDING)
                return b.occurrence - a.occurrence;
            });
            return data;
        }

        // // Load Current Day Report
        // function load_current_day_report() {
        //     let data = {
        //         action: 'current_read'
        //     };

        //     $.ajax({
        //         url: "DC_discipline_api.php",
        //         type: "POST",
        //         dataType: "json",
        //         data: data,
        //         success: function(response) {
        //             let data = response.data || [];
        //             //  Apply sorting before displaying
        //             let sortedData = sortDisciplineData(data);
        //             DisplayReportTable(sortedData);
        //         },
        //         error: function(xhr, error, status, response) {
        //             console.error('❌ Error in current day report load');
        //             console.log(xhr.responseText);
        //         }
        //     });
        // }
        //change - line 4500-4532
        // 🔹 Load All Report Data (Default - No Filters)
        function load_all_report_data() {
            let data = {
                action: 'filter_read',
                department: '',
                year: '',
                issue: '',
                occurrence: '',
                status: '',
                mentor: '',
                academicYear: '',
                semester: '',
                from_date: '',
                to_date: ''
            };

            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                dataType: "json",
                data: data,
                success: function(response) {
                    let data = response.data || [];
                    // ✅ Apply sorting before displaying
                    let sortedData = sortDisciplineData(data);
                    DisplayReportTableWithoutCharts(sortedData);
                },
                error: function(xhr, error, status, response) {
                    console.log('❌ Error in loading all report data');
                    console.log(xhr.responseText);
                }
            });
        }

        // 🔹 Load Filtered Report Data
        function load_report_data(showCharts) {
            let data = {
                action: 'filter_read',
                department: $('#department_dropdown').val() || '',
                year: $('#year_dropdown').val() || '',
                issue: $('#issue_name_dropdown').val() || '',
                occurrence: $('#occurrence_dropdown').val() || '',
                status: $('#status_dropdown').val() || '',
                mentor: $('#mentor_dropdown').val() || '',
                academicYear: $('#academicYear_dropdown').val() || '',
                semester: $('#semester_dropdown').val() || '',
                from_date: $('#from_date').val() || '',
                to_date: $('#to_date').val() || ''
            };

            $.ajax({
                url: "DC_discipline_api.php",
                type: "POST",
                dataType: "json",
                data: data,
                success: function(response) {
                    let data = response.data || [];
                    // ✅ Apply sorting before displaying
                    let sortedData = sortDisciplineData(data);
                    DisplayReportTable(sortedData, !!showCharts);
                    if (!!showCharts && sortedData.length > 0) {
                        setReportChartsVisible(true);
                        renderDeptCharts(sortedData);
                    } else {
                        setReportChartsVisible(false);
                    }
                },
                error: function(xhr, error, status, response) {
                    console.log('❌ Error in filtered report load');
                    console.log(xhr.responseText);
                    setReportChartsVisible(false);
                }
            });
        }

        // //  Empty Report Table
        // function EmptyReportTable() {
        //     let tableid = "#report_detailsTable";
        //     let tablebodyid = "#report_detailsTable_body";

        //     destroy_report_datatable(tableid);
        //     $(tablebodyid).empty(); // Clear existing table rows
        //     // Don't hide the card here - let DisplayReportTable handle visibility
        // }

        // Display Report Table
        function DisplayReportTable(data, showCharts = false) {
            //change - line 4581-4591
            function formatTimeToHHMM(timeStr) {
                if (!timeStr) return '-';

                // If format is HH:MM:SS → convert to HH:MM
                if (timeStr.includes(':')) {
                    const parts = timeStr.split(':');
                    return `${parts[0]}:${parts[1]}`;
                }

                return timeStr; // fallback
            }
            let tableid = "#report_detailsTable";
            let tablebodyid = "#report_detailsTable_body";

            destroy_report_datatable(tableid);
            $(tablebodyid).empty(); // Clear existing table rows
            //change - line 4598-4608
            // Show/hide charts and buttons based on whether filters are applied
            if (showCharts) {
                $('#reportChartsCard').show();
                $('#export_buttons_container').show();
            } else {
                $('#reportChartsCard').hide();
                $('#export_buttons_container').hide();
            }

            // If no data, keep table empty and let DataTables show its empty message
            if (!data || data.length === 0) {
                create_report_datatable(tableid);
                if (showCharts) {
                    renderDeptCharts([]); // Render empty charts with "No records found" text
                }
                return;
            }

            let sno = 1;

            for (let i = 0; i < data.length; i++) {
                let user = data[i];
                let rowClass = '';

                // if (user.occurrence > 3 && user.occurrence <= 6) {
                //     rowClass = 'table-warning'; // yellow
                // } else 
                if (user.occurrence > 6) {
                    rowClass = 'table-danger'; // red
                }

                let Reason_cell = `${user.issue_name}`;
                //check Time Based user.t_id

                let isTimeBased = (user.remarks != null && user.t_id != null);
                if (isTimeBased) {
                    // console.log("Time Based  ✅");
                    Reason_cell += `<br><strong>Time:</strong> ${user.timing_name} <br><strong>Place:</strong> ${user.remarks}`;
                }
                // change - line 4632-4650
                let content = `
            <tr class="${rowClass}"> 
                <td>${sno++}</td>
                <td >${user.sreg_no}</td>
                <td >${user.s_name}</td>
                <td style="text-align: center;">${user.dept}</td>
                <td style="text-align: center;">${user.year}</td>
                <td style="text-align: center;">${formatDateToDDMMYYYY(user.entry_date)}</td>
                <td style="text-align: center;">${formatTimeToHHMM(user.entry_time)}</td>
                <td>${Reason_cell}</td>
                <td style="text-align: center;">${user.occurrence} </td>
                
                <td style="text-align: center;"> ${user.action_taken || '-'}</td>
                <td >${user.mentor_name || '-'}</td>
                <td>${user.status}</td>
                <td style="text-align: center;">${user.status && user.status.toLowerCase() === 'closed' && user.close_date ? formatDateToDDMMYYYY(user.close_date) : '-'}</td>
                <td >${user.entered_by || '-'}</td>
                
            </tr>
        `;
                $(tablebodyid).append(content);
            }
            create_report_datatable(tableid);
            if (showCharts) {
                renderDeptCharts(data); // Render charts dynamically
            }
        }
        //change - line 4658-4734
        // Display Report Table Without Charts (Default View)
        function DisplayReportTableWithoutCharts(data) {
            function formatTimeToHHMM(timeStr) {
                if (!timeStr) return '-';

                // If format is HH:MM:SS → convert to HH:MM
                if (timeStr.includes(':')) {
                    const parts = timeStr.split(':');
                    return `${parts[0]}:${parts[1]}`;
                }

                return timeStr; // fallback
            }
            let tableid = "#report_detailsTable";
            let tablebodyid = "#report_detailsTable_body";

            destroy_report_datatable(tableid);
            $(tablebodyid).empty(); // Clear existing table rows

            // Keep charts hidden - this is the default view
            $('#reportChartsCard').hide();
            // Hide download buttons in default view
            $('#export_buttons_container').hide();

            // If no data, keep table empty and let DataTables show its empty message
            if (!data || data.length === 0) {
                create_report_datatable(tableid);
                return;
            }

            let sno = 1;

            for (let i = 0; i < data.length; i++) {
                let user = data[i];
                let rowClass = '';

                // if (user.occurrence > 3 && user.occurrence <= 6) {
                //     rowClass = 'table-warning'; // yellow
                // } else 
                if (user.occurrence > 6) {
                    rowClass = 'table-danger'; // red
                }

                let Reason_cell = `${user.issue_name}`;
                //check Time Based user.t_id

                let isTimeBased = (user.remarks != null && user.t_id != null);
                if (isTimeBased) {
                    // console.log("Time Based  ✅");
                    Reason_cell += `<br><strong>Time:</strong> ${user.timing_name} <br><strong>Place:</strong> ${user.remarks}`;
                }

                let content = `
            <tr class="${rowClass}"> 
                <td>${sno++}</td>
                <td >${user.sreg_no}</td>
                <td >${user.s_name}</td>
                <td style="text-align: center;">${user.dept}</td>
                <td style="text-align: center;">${user.year}</td>
                <td style="text-align: center;">${formatDateToDDMMYYYY(user.entry_date)}</td>
                <td style="text-align: center;">${formatTimeToHHMM(user.entry_time)}</td>
                <td>${Reason_cell}</td>
                <td style="text-align: center;">${user.occurrence} </td>
                
                <td style="text-align: center;"> ${user.action_taken || '-'}</td>
                <td >${user.mentor_name || '-'}</td>
                <td>${user.status}</td>
                <td style="text-align: center;">${user.status && user.status.toLowerCase() === 'closed' && user.close_date ? formatDateToDDMMYYYY(user.close_date) : '-'}</td>
                <td >${user.entered_by || '-'}</td>
                
            </tr>
        `;
                $(tablebodyid).append(content);
            }
            create_report_datatable(tableid);
            // Don't render charts in default view
        }


        let deptCountChart, deptPercentageChart;
        // Default baseline counts for each department. Edit these values to match
        // the baseline or capacity against which you want to compute percentages.
        // Keys must match department names used in your data (case-sensitive).
        // const defaultDeptCounts = {
        //     // Example defaults - replace with real baseline numbers
        //     "CSE": 180,
        //     "IT": 120,
        //     "ECE": 150,
        //     "EEE": 90,
        //     "MECH": 120,
        //     "CIVIL": 90,
        //     "CS": 60,
        //     "AIML": 120,
        //     "AIDS": 120,
        //     "CSBS": 60,
        //     "VLSI": 60,
        //     "MBA": 60,
        //     "MCA": 60

        // };

        async function getDepartmentChartData(data) {
            const counts = {};
            data.forEach(item => {
                if (item.dept) counts[item.dept] = (counts[item.dept] || 0) + 1;
            });

            // Sort departments alphabetically
            const sortedDepts = Object.keys(counts).sort((a, b) => a.localeCompare(b));
            const labels = sortedDepts;
            const countData = sortedDepts.map(dept => counts[dept]);
            const totalCount = countData.reduce((a, b) => a + b, 0);

            // Try to fetch actual student totals from server; fallback to defaultDeptCounts
            let deptTotalsMap = {};
            try {
                const resp = await $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'get_student_counts_by_dept',
                        from_date: $('#from_date').val() || '',
                        to_date: $('#to_date').val() || ''
                    }
                });
                if (resp && resp.success && Array.isArray(resp.data)) {
                    resp.data.forEach(r => {
                        // Normalize department key to string
                        const key = r.dept || '';
                        deptTotalsMap[key] = parseInt(r.total_students || 0, 10);
                    });
                }
            } catch (e) {
                // network or server error — leave deptTotalsMap empty to fallback to defaults
                console.warn('Failed to fetch dept totals, using defaults', e);
            }

            // Sum of totals (server-provided or default baseline) for the departments present
            const defaultSumForLabels = sortedDepts.reduce((sum, d) => {
                return sum + (deptTotalsMap[d] || defaultDeptCounts[d] || 0);
            }, 0);

            // Percentage per department = (actual count / total students in that dept) * 100
            const percentageData = sortedDepts.map(dept => {
                const def = deptTotalsMap[dept] || defaultDeptCounts[dept] || 0;
                if (def > 0) return parseFloat(((counts[dept] / def) * 100).toFixed(2));
                return 0; // fallback when default not provided
            });

            // Total percentage = (sum of actual counts / sum of dept totals) * 100
            const totalPercent = defaultSumForLabels > 0 ? parseFloat(((totalCount / defaultSumForLabels) * 100).toFixed(2)) : 0;

            return {
                labels,
                countData,
                percentageData,
                totalCount,
                defaultSumForLabels,
                totalPercent
            };
        }

        async function renderDeptCharts(data) {
            // Destroy old charts if they exist
            if (deptCountChart) {
                try {
                    deptCountChart.destroy();
                } catch (e) {}
                deptCountChart = null;
            }
            if (deptPercentageChart) {
                try {
                    deptPercentageChart.destroy();
                } catch (e) {}
                deptPercentageChart = null;
            }

            // Check if data is empty or invalid - show "No records found" but keep charts visible
            if (!data || !Array.isArray(data) || data.length === 0) {
                const drawNoData = (canvasId, msg) => {
                    const canvas = document.getElementById(canvasId);
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    canvas.width = canvas.clientWidth;
                    canvas.height = canvas.clientHeight;
                    ctx.font = '16px Arial';
                    ctx.fillStyle = '#999';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(msg, canvas.width / 2, canvas.height / 2);
                };
                drawNoData('deptCountChart', 'No records found');
                drawNoData('deptPercentageChart', 'No records found');
                return;
            }

            const chartData = await getDepartmentChartData(data);

            // If there's no data after processing, show "No records found" message
            const noData = !chartData || !Array.isArray(chartData.labels) || chartData.totalCount === 0 || chartData.labels.length === 0;
            if (noData) {
                const drawNoData = (canvasId, msg) => {
                    const canvas = document.getElementById(canvasId);
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    canvas.width = canvas.clientWidth;
                    canvas.height = canvas.clientHeight;
                    ctx.font = '16px Arial';
                    ctx.fillStyle = '#999';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(msg, canvas.width / 2, canvas.height / 2);
                };
                drawNoData('deptCountChart', 'No records found');
                drawNoData('deptPercentageChart', 'No records found');
                return;
            }

            const backgroundColors = [
                '#1abc9c', '#2ecc71', '#3498db', '#f39c12', '#e74c3c',
                '#9b59b6', '#34495e', '#e67e22', '#16a085', '#7f8c8d',
                '#1F77B4', '#2CA02C', '#FF7F0E', '#D62728', '#9467BD',
                '#8C564B', '#17BECF', '#BCBD22', '#7F7F7F', '#E377C2', '#b91d47', '#00aba9', '#2b5797',
                '#e8c3b9',
                '#1e7145'
            ];

            // Count Chart
            deptCountChart = new Chart(document.getElementById('deptCountChart'), {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Count',
                        data: chartData.countData,
                        backgroundColor: backgroundColors,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                        maxBarThickness: 50
                    }]
                },
                options: {
                    elements: {
                        bar: {
                            borderRadius: 6
                        }
                    },
                    plugins: {
                        title: {
                            display: true,
                            text: 'Department-Wise Count',
                            font: {
                                size: 14
                            },
                            padding: {
                                top: 10,
                                bottom: 11
                            }
                        },
                        legend: {
                            display: false,
                            labels: {
                                font: {
                                    size: 11,

                                },
                                boxWidth: 12, // Color box width
                                boxHeight: 12, // Color box height
                                padding: 10 // Space between labels

                            }
                        },
                        tooltip: {
                            enabled: true
                        },
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            offset: 4,
                            color: '#090707ff',
                            font: {
                                weight: 'bold',
                                size: 11
                            },
                            formatter: function(value) {
                                return value;
                            },
                            clamp: false,
                            clip: false
                        }
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            display: false,
                            beginAtZero: true,
                            grace: '15%' //extends y-axis range by 15%
                        },
                        x: {
                            display: true,
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#333',

                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    },
                    layout: {
                        padding: {
                            top: 25
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });

            // Percentage Chart (calculated against default/baseline counts)
            deptPercentageChart = new Chart(document.getElementById('deptPercentageChart'), {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Percentage %',
                        data: chartData.percentageData,
                        backgroundColor: backgroundColors,
                        barPercentage: 0.6,
                        categoryPercentage: 0.6,
                        maxBarThickness: 50
                    }]
                },
                options: {
                    elements: {
                        bar: {
                            borderRadius: 6
                        }
                    },
                    plugins: {
                        title: {
                            display: true,
                            text: 'Department-Wise Count percentage',
                            font: {
                                size: 14
                            },
                            padding: {
                                top: 10,
                                bottom: 11
                            }
                        },
                        legend: {
                            display: false,
                            labels: {
                                font: {
                                    size: 11,
                                    // Legend text size
                                },


                            }
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(context) {
                                    let v = context.parsed.y;
                                    return (v !== null && v !== undefined) ? v + '%' : '';
                                }
                            }
                        },
                        datalabels: { //count display on bar
                            anchor: 'end',
                            align: 'top',
                            offset: 4,
                            color: '#141111ff',
                            font: {
                                weight: 'bold',
                                size: 11
                            },
                            formatter: function(value) {
                                return value + '%';
                            },
                            clamp: false, //clamp: false=> allows labels to appear outside axis range
                            clip: false // clip: false=> prevents labels from being cut off
                        }
                    },
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            display: false,
                            beginAtZero: true,
                            grace: '15%'

                        },
                        x: {
                            display: true,
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#333',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }

                    },
                    layout: {
                        padding: {
                            top: 25
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });

            // Force canvas size update after chart creation
            setTimeout(() => {
                if (deptCountChart) {
                    deptCountChart.resize();
                }
                if (deptPercentageChart) {
                    deptPercentageChart.resize();
                }
            }, 100);
        }
        async function exportReport(type) {
            try {
                const tableId = $('#report_detailsTable').DataTable();
                let allData = tableId.rows({
                    search: 'applied'
                }).data().toArray(); // get all filtered rows
                //change - line 5090-5094
                // Check if there's any data to export
                if (!allData || allData.length === 0) {
                    alert('No data available to export. Please apply filters to generate a report.');
                    return;
                }

                // Format date as dd-mm-yyyy
                const today = new Date();
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                const reportDate = `${day}-${month}-${year}`;
                const reportTitle = `Overall_Discipline_Report_${reportDate}`;

                // Determine the date range to display (dd/mm/yyyy). If filters present use them, otherwise use current date
                const fromDate = $('#from_date').val();
                const toDate = $('#to_date').val();
                const formatInputDateISO = (d) => {
                    if (!d) return '';
                    const parts = d.split('-'); // yyyy-mm-dd
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                };
                let displayFrom, displayTo;
                if (fromDate || toDate) {
                    displayFrom = fromDate ? formatInputDateISO(fromDate) : formatInputDateISO(toDate);
                    displayTo = toDate ? formatInputDateISO(toDate) : formatInputDateISO(fromDate);
                } else {
                    // use report generation date as fallback (convert to dd/mm/yyyy)
                    displayFrom = reportDate.replace(/-/g, '/');
                    displayTo = reportDate.replace(/-/g, '/');
                }
                // If both dates are identical (or both empty fallback produced same date), show single date
                let dateRangeText;
                if (displayFrom && displayTo && displayFrom === displayTo) {
                    dateRangeText = `(${displayFrom})`;
                } else {
                    dateRangeText = `(${displayFrom} - ${displayTo})`;
                }

                //get headers

                const headers = [];
                $('#report_detailsTable thead th').each(function() {
                    headers.push($(this).text().trim());
                });

                // Fallback if no thead exists
                if (headers.length === 0 && allData.length > 0) {
                    headers = allData[0].map((_, i) => `Column ${i + 1}`);
                }


                if (type === 'pdf') {
                    if (!window.jspdf) {
                        alert('jsPDF library not loaded. Please refresh the page.');
                        return;
                    }
                    if (!window.jspdf.jsPDF.API.autoTable) {
                        alert('jsPDF AutoTable plugin not loaded. Please refresh the page.');
                        return;
                    }
                    const {
                        jsPDF
                    } = window.jspdf;
                    const doc = new jsPDF('P', 'mm', 'a4');
                    const pageWidth = doc.internal.pageSize.getWidth();
                    const pageHeight = doc.internal.pageSize.getHeight();
                    const marginX = 15; // page margin size
                    let y = 10;

                    // === LOAD LOGO ===
                    let logoData = null;
                    try {
                        logoData = await getBase64Image('image/mkce_logo2.jpg');
                    } catch (err) {
                        console.warn("Logo not loaded:", err);
                    }

                    // === HEADER LOGOS ===
                    if (logoData) {
                        doc.addImage(logoData, 'JPEG', marginX, y, 25, 18);
                    }

                    // === TITLE SECTION ===
                    y += 5;
                    doc.setFontSize(12);
                    doc.setFont("helvetica", 'bold');
                    doc.setTextColor(0);
                    doc.text("M.Kumarasamy College Of Engineering, Karur-639 113", pageWidth / 2, y, {
                        align: 'center'
                    });

                    doc.setTextColor(0, 0, 0); // Reset to black for remaining text
                    y += 6;
                    doc.setFontSize(9);
                    doc.setFont("helvetica", 'normal');
                    doc.setTextColor(0);
                    doc.text("(An Autonomous Institution Affiliated to Anna University, Chennai)",
                        pageWidth / 2,
                        y, {
                            align: 'center'
                        });

                    y += 6;
                    doc.setFont("helvetica", 'bold');
                    doc.setFontSize(10);
                    doc.setTextColor(0);
                    doc.text("CONSOLIDATED DISCIPLINE REPORT", pageWidth / 2, y, {
                        align: 'center'
                    });

                    /*  y += 5;
                     doc.setFont(undefined, 'bold');
                     doc.text(`Action Taken Report - ${reportDate}`, pageWidth / 2, y, {
                         align: 'center'
                     }); */

                    // show the selected date range below the title (in dd/mm/yyyy)
                    // y += 6;
                    // doc.setFont("helvetica", 'bold');
                    // doc.setFontSize(9);
                    // doc.text(dateRangeText, pageWidth / 2, y, {
                    //     align: 'center'
                    // });

                    // === FILTER SUMMARY ROW (DEPT LEFT, DATE RIGHT) ===
                    y += 6;
                    doc.setFont("helvetica", 'bold');
                    doc.setFontSize(9);
                    doc.setTextColor(0);
                    const deptSelectedText = ($('#department_dropdown option:selected').text() || '').trim();
                    const deptLabel = deptSelectedText && deptSelectedText !== '-- Select Department --' ? deptSelectedText : 'All';

                    // Build display date label using existing displayFrom/displayTo (dd/mm/yyyy) but render as dd-mm-yyyy
                    const normalizeDash = (val) => (val || '').replace(/\//g, '-');
                    let dateLabel;
                    if (displayFrom && displayTo) {
                        dateLabel = (displayFrom === displayTo) ?
                            normalizeDash(displayFrom) :
                            `${normalizeDash(displayFrom)} - ${normalizeDash(displayTo)}`;
                    } else {
                        dateLabel = reportDate; // fallback to generated date
                    }

                    doc.text(`Department: ${deptLabel}`, marginX, y);
                    doc.text(`Date: ${dateLabel}`, pageWidth - marginX, y, {
                        align: 'right'
                    });

                    // === HEADER SEPARATOR LINE ===
                    const headerBottomY = y + 4;
                    doc.setDrawColor(0);
                    doc.setLineWidth(0.3);
                    doc.line(15, headerBottomY, pageWidth - 15, headerBottomY);

                    y = headerBottomY + 7;

                    // === FETCH ALL DEPARTMENTS ===
                    let allDepartments = [];
                    await $.ajax({
                        url: 'DC_discipline_api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'get_department_dropdown_options'
                        },
                        success: function(response) {
                            if (response.success) {
                                allDepartments = response.data.map(d => d.text);
                            }
                        }
                    });

                    // === BUILD SUMMARY DATA ===
                    // Use the same data source as the charts to ensure accuracy
                    // Check if charts have data
                    if (!deptCountChart || !deptCountChart.data || !deptCountChart.data.labels ||
                        !deptPercentageChart || !deptPercentageChart.data || !deptPercentageChart.data.datasets) {
                        alert('Chart data is not available. Please ensure filters are applied and data is loaded.');
                        return;
                    }

                    const chartLabels = deptCountChart.data.labels;
                    const chartCounts = deptCountChart.data.datasets[0].data;
                    const chartPercentages = deptPercentageChart.data.datasets[0].data;

                    let totalCount = 0;
                    let summaryData = [];

                    // Build summary data with departments and their counts
                    const deptDataArray = [];
                    chartLabels.forEach((dept, index) => {
                        const count = chartCounts[index];
                        const percent = chartPercentages[index];
                        totalCount += count;
                        deptDataArray.push({
                            dept,
                            count,
                            percent
                        });
                    });

                    // Sort alphabetically by department name
                    deptDataArray.sort((a, b) => a.dept.localeCompare(b.dept));

                    // Build the summary data array
                    deptDataArray.forEach(item => {
                        summaryData.push([item.dept, item.count, item.percent + '%']);
                    });

                    // Compute total percentage using server-provided dept totals when available, otherwise fallback
                    let sumDefaultForLabels = 0;
                    try {
                        const respTotals = await $.ajax({
                            url: 'DC_discipline_api.php',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                action: 'get_student_counts_by_dept',
                                from_date: fromDate || '',
                                to_date: toDate || ''
                            }
                        });
                        if (respTotals && respTotals.success && Array.isArray(respTotals.data)) {
                            const totalsMap = {};
                            respTotals.data.forEach(r => {
                                totalsMap[r.dept || ''] = parseInt(r.total_students || 0, 10);
                            });
                            sumDefaultForLabels = chartLabels.reduce((s, d) => s + (totalsMap[d] || defaultDeptCounts[d] || 0), 0);
                        } else {
                            sumDefaultForLabels = chartLabels.reduce((s, d) => s + (defaultDeptCounts[d] || 0), 0);
                        }
                    } catch (e) {
                        sumDefaultForLabels = chartLabels.reduce((s, d) => s + (defaultDeptCounts[d] || 0), 0);
                    }

                    const totalPercentVal = sumDefaultForLabels > 0 ? parseFloat(((totalCount / sumDefaultForLabels) * 100).toFixed(2)) : 0;
                    summaryData.push(['Total', totalCount, totalPercentVal + '%']);

                    // === LAYOUT CALCULATIONS ===
                    const summaryStartY = y;
                    const summaryWidth = 80; // width for summary table
                    const gapBetween = 9; // Space between table and charts
                    const chartX = marginX + summaryWidth + gapBetween;
                    const chartWidth = pageWidth - chartX - marginX; // Use remaining space
                    const singleChartHeight = 45; // Adequate height for clarity
                    const chartGap = 5; // Professional spacing between charts

                    // === SUMMARY TABLE LEFT ===
                    // Reserve bottom space so table doesn't overlap footer
                    // const footerReserve = 18; // mm
                    // Reserve bottom space so table doesn't overlap footer/signatures
                    const footerReserve = 30; // mm
                    // Shorten some header labels for DC PDF export only
                    try {
                        const occIdx = headers.findIndex(h => String(h).toLowerCase().includes('occurrence'));
                        if (occIdx !== -1) headers[occIdx] = 'Occur';

                        // Replace 'Department' with 'Dept' in the exported PDF header
                        const deptIdx = headers.findIndex(h => String(h).toLowerCase().trim() === 'department');
                        if (deptIdx !== -1) headers[deptIdx] = 'Dept';
                    } catch (e) {
                        // safe-fail: leave headers as-is
                    }

                    doc.autoTable({
                        startY: summaryStartY,
                        head: [
                            ['Department', 'Count', 'Percentage']
                        ],
                        body: summaryData,
                        theme: 'grid',
                        headStyles: {
                            fontSize: 9,
                            fillColor: [9, 53, 82]
                        },
                        bodyStyles: {
                            fontSize: 9,
                            textColor: [0, 0, 0]

                        },
                        margin: {
                            left: marginX
                        },
                        tableWidth: summaryWidth
                    });

                    // === ADD CHARTS ON RIGHT ===
                    const countImg = deptCountChart.toBase64Image();
                    const percentImg = deptPercentageChart.toBase64Image();

                    const chartStartY = summaryStartY;
                    const cardPad = 2;
                    const cardHeight = singleChartHeight + (cardPad * 2);

                    // Top Chart with professional border
                    doc.setDrawColor(180);
                    doc.setLineWidth(0.3);
                    doc.roundedRect(chartX, chartStartY, chartWidth, cardHeight, 2, 2);
                    doc.addImage(countImg, 'PNG', chartX + cardPad, chartStartY + cardPad, chartWidth - (
                        cardPad *
                        2), singleChartHeight);

                    // Bottom Chart with professional border
                    const chart2Y = chartStartY + cardHeight + chartGap;
                    doc.setDrawColor(180);
                    doc.setLineWidth(0.3);
                    doc.roundedRect(chartX, chart2Y, chartWidth, cardHeight, 2, 2);
                    doc.addImage(percentImg, 'PNG', chartX + cardPad, chart2Y + cardPad, chartWidth - (
                            cardPad * 2),
                        singleChartHeight);

                    // === FINAL TABLE ===
                    const endSummaryY = doc.lastAutoTable.finalY;
                    const endChartsY = chart2Y + cardHeight;
                    y = Math.max(endSummaryY, endChartsY) + 10;

                    // Determine Occurrence column index from the HTML table header
                    // const tableEl = document.querySelector(tableId);
                    //const headCells = Array.from(tableEl.querySelectorAll('thead th')).map(th => th.textContent.trim().toLowerCase());
                    //const occurrenceColIndex = headCells.indexOf('occurrence');
                    // Get headers


                    // Build body
                    // Convert <br> to newline and strip <strong> tags so PDF shows same text/line breaks
                    allData = allData.map(row => {
                        return row.map(col => {
                            if (typeof col === 'string') {
                                return col
                                    .replace(/<br\s*\/?\>/gi, "\n")
                                    .replace(/<strong>/gi, "")
                                    .replace(/<\/strong>/gi, "");
                            }
                            return col;
                        });
                    });

                    const body = allData.map(row => {
                        return Array.from(row); // assuming each row is an array of columns
                    });
                    doc.autoTable({
                        // Ensure the table fits the printable page width and columns wrap
                        tableWidth: pageWidth - (marginX * 2),
                        // Column widths tuned so their sum does not exceed available width
                        //change - line 5402-5445
                        columnStyles: {
                            0: {
                                cellWidth: 7
                            },
                            // S.No
                            1: {
                                cellWidth: 18
                            }, // Reg No
                            2: {
                                cellWidth: 18
                            }, // Name
                            3: {
                                cellWidth: 9
                            }, // Dept
                            4: {
                                cellWidth: 7
                            }, // Year
                            5: {
                                cellWidth: 14
                            }, // Entry Date
                            6: {
                                cellWidth: 8
                            }, // Entry Time
                            7: {
                                cellWidth: 28
                            }, // Reason / Remarks (wraps)
                            8: {
                                cellWidth: 8
                            }, // Occurrence
                            9: {
                                cellWidth: 11.5
                            }, // Action Taken
                            10: {
                                cellWidth: 17
                            }, // Mentor
                            11: {
                                cellWidth: 11
                            }, // Status
                            12: {
                                cellWidth: 14
                            }, // Close Date
                            13: {
                                cellWidth: 22
                            } // Entered By
                        }, // Adjusted column widths to fit A4 printable area
                        // html: tableId,
                        head: [headers],
                        body: body,
                        startY: y,
                        theme: 'striped',
                        headStyles: {

                            fillColor: [9, 53, 82],
                            textColor: [255, 255, 255], // White text for header
                            fontStyle: 'bold',
                            halign: 'center'
                        },


                        //table styles
                        styles: {
                            fontSize: 6.5,
                            cellPadding: 1,
                            overflow: 'linebreak',
                            //cellWidth: 'wrap'


                            textColor: [0, 0, 0], // Black text color

                            lineWidth: 0.1,
                            fontStyle: 'normal'
                        },
                        /*   alternateRowStyles: {
                              fillColor: [245, 245, 245]
                          }, */
                        margin: {
                            left: marginX,
                            right: marginX,
                            bottom: footerReserve
                        },
                        showHead: 'everyPage', // Show header on every page
                        didParseCell: function(data) {
                            // Determine occurrence column index once
                            const occurrenceColIndex = headers.findIndex(h => h
                                .toLowerCase() ===
                                'occurrence');

                            // Only apply row-level styling for body rows when occurrence column exists
                            if (data.section === 'body' && occurrenceColIndex !== -1) {
                                // Extract occurrence value from the occurrence cell of the current row
                                const occCell = data.row.cells[occurrenceColIndex];
                                const rawText = occCell ? (Array.isArray(occCell.text) ? occCell
                                    .text
                                    .join(' ') : (occCell.text || '')) : '';
                                const occVal = parseInt(String(rawText).replace(/[^0-9]/g, ''),
                                    10);

                                if (!isNaN(occVal)) {
                                    // Decide fill color based on thresholds
                                    let fillColor = null;
                                    // if (occVal > 3 && occVal <= 6) {
                                    //     fillColor = [255, 230, 153]; // warning (yellow)
                                    // } else 
                                    if (occVal > 6) {
                                        fillColor = [255, 153, 153]; // danger (red)
                                    }

                                    if (fillColor) {
                                        // Apply chosen fill color and ensure text is readable
                                        Object.values(data.row.cells).forEach(cell => {
                                            cell.styles.fillColor = fillColor;
                                            cell.styles.textColor = [0, 0, 0];
                                        });
                                    }
                                }
                            }
                        },
                        didDrawPage: function(data) {
                            // keep didDrawPage available for row header drawing hooks if needed
                        }
                    });

                    // // After table is rendered, stamp footer on every page: timestamp (left) and "Page X of Y" (right)
                    // try {
                    //     var computedPageWidth = (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getWidth ? doc.internal.pageSize.getWidth() : doc.internal.pageSize.width)) || 210;
                    //     var computedPageHeight = (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getHeight ? doc.internal.pageSize.getHeight() : doc.internal.pageSize.height)) || 297;

                    //     // Determine total pages
                    //     var totalPages = 1;
                    //     if (typeof doc.getNumberOfPages === 'function') {
                    //         totalPages = doc.getNumberOfPages();
                    //     } else if (doc.internal && typeof doc.internal.getNumberOfPages === 'function') {
                    //         totalPages = doc.internal.getNumberOfPages();
                    //     } else if (doc.internal && doc.internal.pages) {
                    //         totalPages = Object.keys(doc.internal.pages).length;
                    //     }
                    // Add centered page numbers and last-page signature lines
                    try {
                        const totalPages = (typeof doc.getNumberOfPages === 'function') ?
                            doc.getNumberOfPages() :
                            (doc.internal && typeof doc.internal.getNumberOfPages === 'function') ?
                            doc.internal.getNumberOfPages() :
                            (doc.internal && doc.internal.pages ? Object.keys(doc.internal.pages).length : 1);

                        //     var footerY = computedPageHeight - 10;
                        //     doc.setFont('helvetica', 'italic', 'bold');
                        //     doc.setFontSize(7);
                        //     doc.setTextColor(0);

                        //     // Compute single timestamp in DD-MM-YYYY hh:mm:ss AM/PM format
                        //     try {
                        //         var now = new Date();
                        //         var dd = String(now.getDate()).padStart(2, '0');
                        //         var mm = String(now.getMonth() + 1).padStart(2, '0');
                        //         var yyyy = now.getFullYear();
                        //         var hr = now.getHours();
                        //         var ampm = hr >= 12 ? 'PM' : 'AM';
                        //         hr = hr % 12;
                        //         hr = hr ? hr : 12;
                        //         var hh = String(hr).padStart(2, '0');
                        //         var min = String(now.getMinutes()).padStart(2, '0');
                        //         var sec = String(now.getSeconds()).padStart(2, '0');
                        //         var ts = dd + '-' + mm + '-' + yyyy + ' ' + hh + ':' + min + ':' + sec + ' ' + ampm;

                        //         for (var p = 1; p <= totalPages; p++) {
                        //             try {
                        //                 doc.setPage(p);
                        //             } catch (e) {}
                        //             // doc.text('Generated By KR Connect on: ' + ts, marginX, footerY);
                        //             // doc.text('Page ' + p + ' of ' + totalPages, computedPageWidth - marginX, footerY, {
                        //             //     align: 'right'
                        //             // });
                        //         }
                        //     } catch (e) {
                        //         // fallback: simple locale string
                        //         for (var p = 1; p <= totalPages; p++) {
                        //             try {
                        //                 doc.setPage(p);
                        //             } catch (e) {}
                        //             // doc.text('Generated By KR Connect on: ' + new Date().toLocaleString(), marginX, footerY);
                        //             // doc.text('Page ' + p + ' of ' + totalPages, computedPageWidth - marginX, footerY, {
                        //             //     align: 'right'
                        //             // });
                        //         }
                        //     }
                        // } catch (e) {
                        //     // safe fail: still save PDF
                        // }
                        const footerY = pageHeight - 10;
                        doc.setFont('helvetica', 'normal');
                        doc.setFontSize(8);
                        doc.setTextColor(0);
                        for (let p = 1; p <= totalPages; p++) {
                            try {
                                doc.setPage(p);
                            } catch (e) {}
                            doc.text('Page ' + p, pageWidth / 2, footerY, {
                                align: 'center'
                            });
                        }

                        // HOD & Principal signatures on the last page only
                        const sigY = pageHeight - 25;
                        try {
                            doc.setPage(totalPages);
                        } catch (e) {}
                        doc.setDrawColor(0);
                        doc.setLineWidth(0.5);
                        // HOD (increase center gap further)
                        // doc.line(25, sigY, 75, sigY);
                        // doc.text('HOD Signature', 50, sigY + 7, { align: 'center' });
                        // Principal (increase center gap further)
                        doc.line(pageWidth - 75, sigY, pageWidth - 25, sigY);
                        doc.text('Principal Signature', pageWidth - 50, sigY + 7, {
                            align: 'center'
                        });
                    } catch (e) {
                        // safe fail: still save PDF
                    }

                    doc.save(reportTitle + ".pdf");

                    // Sweet alert for successful PDF generation
                    Swal.fire({
                        icon: 'success',
                        title: 'PDF Generated!',
                        text: 'Discipline report downloaded successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                } else if (type === 'excel') {

                    // Build rows from visible table DOM so export exactly matches displayed/filtered rows.
                    let rowNodes;
                    try {
                        const nodes = tableId.rows({
                            search: 'applied'
                        }).nodes();
                        rowNodes = (typeof nodes.toArray === 'function') ? nodes.toArray() : Array.from(nodes);
                    } catch (e) {
                        // Fallback to querying visible TRs in tbody
                        rowNodes = Array.from(document.querySelectorAll('#report_detailsTable tbody tr')).filter(tr => tr.offsetParent !== null);
                    }

                    const sanitizedRows = rowNodes.map(tr => {
                        const cols = tr.querySelectorAll('td');
                        const rowData = Array.from(cols).map((td, i) => {
                            let text = td.innerText
                                .replace(/<br>/gi, " ") // remove HTML line breaks
                                .replace(/\n/g, " ") // remove newline characters
                                .trim()
                                .replace(/"/g, '""'); // escape double quotes
                            return text;
                        });
                        return rowData;
                    });

                    // const wsData = [
                    //     ["Report Generated On: " + reportDate],
                    //     [dateRangeText],
                    //     headers,
                    //     ...sanitizedRows
                    // ];

                    const wb = XLSX.utils.book_new();
                    const ws = XLSX.utils.aoa_to_sheet(wsData);

                    // Compute reasonable column widths based on the longest cell in each column
                    try {
                        const colCount = Math.max(...wsData.map(r => (r || []).length));
                        const maxLens = new Array(colCount).fill(10);
                        wsData.forEach(row => {
                            for (let c = 0; c < colCount; c++) {
                                const cell = (row && row[c]) ? String(row[c]) : '';
                                // For multi-line cells, consider the longest line
                                const longest = cell.split('\n').reduce((m, s) => Math.max(m, s.length), 0);
                                maxLens[c] = Math.max(maxLens[c], longest);
                            }
                        });
                        // Map lengths to SheetJS 'wch' widths with sensible min/max and padding
                        ws['!cols'] = maxLens.map(len => ({
                            wch: Math.min(Math.max(len + 2, 10), 60)
                        }));
                        // Reduce width for serial number (first column) so S.No appears compact
                        if (ws['!cols'] && ws['!cols'].length > 0) {
                            // Force a smaller width for first column (e.g., 6 characters)
                            ws['!cols'][0] = {
                                wch: 6
                            };

                        }
                    } catch (e) {
                        // ignore and let SheetJS decide default widths
                    }

                    XLSX.utils.book_append_sheet(wb, ws, "Report");
                    XLSX.writeFile(wb, reportTitle + ".xlsx");
                }
            } catch (error) {
                console.error('Export Error:', error);
                alert('Error exporting report: ' + error.message);
            }
        }
    }());
</script>

<!-- Validated Records: load and render -->
<script>
    (function() {
        $(document).ready(function() {
            // When validated tab is shown, load the validated (deleted) records
            $('a[data-bs-toggle="tab"][href="#validated"]').on('shown.bs.tab', function(e) {
                load_validated_records();
            });

            // Optionally, if the tab should load on page load when active, trigger if active
            if ($('a[data-bs-toggle="tab"][href="#validated"]').parent().hasClass('active')) {
                load_validated_records();
            }
        });

        function load_validated_records() {
            let tableid = '#validatedTable';
            let bodyid = '#validated_table_body';

            destroy_report_datatable(tableid);
            $(bodyid).empty();

            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'read_validated'
                },
                success: function(response) {
                    if (!response.success) {
                        console.log('Failed to load validated records:', response.message);
                        create_report_datatable(tableid);
                        return;
                    }

                    let data = response.data || [];
                    let sno = 1;
                    data.forEach(function(item) {
                        // Build Reason cell — if Unauthorized roaming, include time/place/remarks
                        // Build Reason cell — if Unauthorized roaming, include time/place/remarks
                        let reasonCell = item.issue_name || '';

                        if (item.issue_name && item.issue_name.toLowerCase().includes('unauthorized roaming')) {

                            if (item.timing_name) {
                                // Remove unwanted characters & make bold
                                let cleanTime = item.timing_name.replace(/>/g, '').trim();
                                reasonCell += `<br><strong>Time:</strong> ${cleanTime}`;
                            }

                            if (item.remarks) {
                                // Remove unwanted characters & make bold
                                let cleanPlace = item.remarks.replace(/>/g, '').trim();
                                reasonCell += `<br><strong>Place:</strong> ${cleanPlace}`;
                            }
                        }


                        // Ensure empty values display a visible placeholder '-'
                        const sreg = item.sreg_no !== null && item.sreg_no !== undefined && item.sreg_no !== '' ? item.sreg_no : '-';
                        const sname = item.s_name !== null && item.s_name !== undefined && item.s_name !== '' ? item.s_name : '-';
                        const dept = item.dept !== null && item.dept !== undefined && item.dept !== '' ? item.dept : '-';
                        const year = item.year !== null && item.year !== undefined && item.year !== '' ? item.year : '-';
                        const entry = item.entry_date ? formatDateToDDMMYYYY(item.entry_date) : '-';
                        const mentor = item.mentor !== null && item.mentor !== undefined && item.mentor !== '' ? item.mentor : '-';
                        const occurrence = item.occurrence !== null && item.occurrence !== undefined && item.occurrence !== '' ? item.occurrence : '-';
                        const status = item.status !== null && item.status !== undefined && item.status !== '' ? item.status : '-';
                        const action_taken = item.action_taken !== null && item.action_taken !== undefined && item.action_taken !== '' ? item.action_taken : '-';
                        const entered_by = item.entered_by !== null && item.entered_by !== undefined && item.entered_by !== '' ? item.entered_by : '-';

                        $(bodyid).append(`
                            <tr>
                                <td>${sno++}</td>
                                <td style="text-align: left;">${sreg}</td>
                                <td style="text-align: left;">${sname}</td>
                                <td style="text-align: center;">${dept}</td>
                                <td style="text-align: center;">${year}</td>
                                <td>${entry}</td>
                                <td>${reasonCell}</td>
                                <td style="text-align: left;">${mentor}</td>
                                <td style="text-align: center;">${occurrence}</td>
                                <td>${status}</td>
                                <td>${action_taken}</td>
                                <td>${entered_by}</td>
                            </tr>
                        `);
                    });

                    create_report_datatable(tableid);
                },
                error: function(xhr) {
                    console.log('Error loading validated records:', xhr.responseText);
                    create_report_datatable(tableid);
                }
            });
        }
        // Bind export buttons for validated records
        $(document).ready(function() {
            // Show date-range modal before exporting PDF
            $('#validated_export_pdf').on('click', function() {
                // Reset modal inputs (optional)
                $('#validated_from_date').val('');
                $('#validated_to_date').val('');
                $('#validatedExportModal').modal('show');
            });

            $('#validated_export_excel').on('click', function() {
                try {
                    export_validated_report('excel');
                } catch (e) {
                    console.error('Validated Excel export error', e);
                    alert('Error generating Excel: ' + (e.message || e));
                }
            });

            // Confirm export from modal
            $('#validated_export_confirm_btn').on('click', function() {
                const fromDate = $('#validated_from_date').val() || null;
                const toDate = $('#validated_to_date').val() || null;
                $('#validatedExportModal').modal('hide');
                try {
                    export_validated_report('pdf', fromDate, toDate);
                } catch (e) {
                    console.error('Validated PDF export error', e);
                    alert('Error generating PDF: ' + (e.message || e));
                }
            });
        });

        // Export function for validated records (pdf / excel)
        async function export_validated_report(type, fromDate, toDate) {
            // Try to get DataTable and its visible (filtered) rows
            let dtInstance = null;
            try {
                if ($.fn.DataTable.isDataTable('#validatedTable')) {
                    dtInstance = $('#validatedTable').DataTable();
                }
            } catch (e) {
                dtInstance = null;
            }

            // If a date range is provided, fetch the filtered validated records from server
            let rows = [];
            if (fromDate || toDate) {
                try {
                    const resp = await $.ajax({
                        url: 'DC_discipline_api.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'read_validated',
                            from_date: fromDate || '',
                            to_date: toDate || ''
                        }
                    });
                    if (resp && resp.success && Array.isArray(resp.data)) {
                        // Map server objects to arrays in table column order
                        resp.data.forEach((item, idx) => {
                            rows.push([
                                String(idx + 1),
                                item.sreg_no || '-',
                                item.s_name || '-',
                                item.dept || '-',
                                item.year || '-',
                                (function() {
                                    try {
                                        return formatDateToDDMMYYYY(item.entry_date) || '-';
                                    } catch (e) {
                                        return item.entry_date || '-';
                                    }
                                })(),
                                // Reason: issue_name with time/place appended if present
                                (function() {
                                    let r = item.issue_name || '';
                                    if (r && String(r).toLowerCase().includes('unauthorized roaming')) {
                                        if (item.timing_name) r += '\nTime: ' + (item.timing_name || '');
                                        if (item.remarks) r += '\nPlace: ' + (item.remarks || '');
                                    }
                                    return r || '-';
                                })(),
                                item.mentor || '-',
                                item.occurrence !== undefined && item.occurrence !== null ? String(item.occurrence) : '-',
                                item.status || '-',
                                item.action_taken || '-',
                                item.entered_by || '-'
                            ]);
                        });
                    } else {
                        rows = [];
                    }
                } catch (e) {
                    console.error('Failed to fetch filtered validated records', e);
                    rows = [];
                }
            } else {
                if (dtInstance) {
                    // Read visible (filtered) rows from DataTable DOM nodes to preserve column order and placeholders
                    try {
                        $(dtInstance.rows({
                            search: 'applied'
                        }).nodes()).each(function() {
                            const cols = $(this).find('td').toArray().map(td => $(td).html());
                            if (cols.length) rows.push(cols);
                        });
                    } catch (e) {
                        rows = [];
                    }
                }

                // Fallback: read visible DOM rows (if dtInstance empty or failed)
                if (!rows || rows.length === 0) {
                    rows = [];
                    $('#validatedTable tbody tr').each(function() {
                        const cols = $(this).find('td').toArray().map(td => $(td).html());
                        if (cols.length) rows.push(cols);
                    });
                }
            }

            // Headers
            let headers = [];
            $('#validatedTable thead th').each(function() {
                headers.push($(this).text().trim());
            });

            // Helper: decode HTML entities, convert <br> to newlines, and strip leading '>' from lines
            function decodeHtmlAndStrip(html) {
                try {
                    html = html === null || html === undefined ? '' : String(html);
                    // Convert <br> to newline so text() preserves line breaks
                    var withNewlines = html.replace(/<br\s*\/?/gi, '\n');
                    var tmp = $('<div>').html(withNewlines);
                    var text = tmp.text();
                    // Remove leading ">" characters at start of lines (common when HTML was encoded)
                    text = text.replace(/^\s*>+\s*/gm, '');
                    return text;
                } catch (e) {
                    return String(html).replace(/<br\s*\/?/gi, '\n').replace(/<strong>/gi, '').replace(/<\/strong>/gi, '').replace(/^\s*>+\s*/gm, '');
                }
            }

            // Build a 2D array for export. We expect rows to be arrays of HTML strings (td innerHTML)
            let body = [];
            rows.forEach(r => {
                const cols = Array.isArray(r) ? r : r;
                const cleaned = cols.map(c => (typeof c === 'string' ? decodeHtmlAndStrip(c) : c));
                body.push(cleaned);
            });

            // Normalize header fallback
            if (headers.length === 0 && body.length > 0) {
                headers = body[0].map((_, i) => `Column ${i + 1}`);
            }

            // File/Name for saving
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            const dateStr = `${dd}-${mm}-${yyyy}`;
            // Prepare base filename; if user provided a range include it
            function fmtFilenameDate(d) {
                if (!d) return '';
                return String(d).replace(/-/g, '');
            }

            const baseName = (fromDate || toDate) ? `Validated_Records_${fmtFilenameDate(fromDate || '')}_${fmtFilenameDate(toDate || '')}` : `Validated_Records_Report_${dateStr}`;

            if (type === 'pdf') {
                if (!window.jspdf) {
                    alert('jsPDF not loaded');
                    return;
                }
                if (!window.jspdf.jsPDF.API.autoTable) {
                    alert('jsPDF AutoTable not loaded');
                    return;
                }
                const {
                    jsPDF
                } = window.jspdf;
                const doc = new jsPDF('P', 'mm', 'a4');
                const pageWidth = doc.internal.pageSize.getWidth();
                const marginX = 7; // left/right margin
                let y = 11;

                // === HEADER LOGO & TITLE ===
                const logoLeft = new Image();
                logoLeft.src = 'image/mkce_logo2.jpg';
                try {
                    await new Promise(res => {
                        logoLeft.onload = res;
                        logoLeft.onerror = res;
                    });
                    doc.addImage(logoLeft, 'JPEG', marginX, y - 4, 28, 25);
                } catch (e) {
                    // continue even if image fails to load
                }

                y += 5;
                doc.setFontSize(11);
                doc.setFont('helvetica', 'bold');
                doc.setTextColor(40, 116, 166);
                doc.text("M.Kumarasamy College Of Engineering, Karur-639 113", pageWidth / 2, y, {
                    align: 'center'
                });

                doc.setTextColor(0, 0, 0);
                y += 5;
                doc.setFontSize(9);
                doc.setFont('helvetica', 'normal');
                doc.text("(An Autonomous Institution Affiliated to Anna University, Chennai)", pageWidth / 2, y, {
                    align: 'center'
                });

                y += 6;
                doc.setFont(undefined, 'bold');
                doc.text("Validated Records Report", pageWidth / 2, y, {
                    align: 'center'
                });

                // Timestamp on right
                // If a date range was supplied, include it in the header
                function formatDateForHeader(d) {
                    if (!d) return '';
                    const parts = String(d).split('-');
                    if (parts.length === 3) {
                        // If format is YYYY-MM-DD, convert to DD-MM-YYYY
                        if (parts[0].length === 4) return `${parts[2]}-${parts[1]}-${parts[0]}`;
                        return d;
                    }
                    return d;
                }

                let reportRangeFormatted = '';
                if (fromDate && toDate) reportRangeFormatted = `${formatDateForHeader(fromDate)} to ${formatDateForHeader(toDate)}`;
                else if (fromDate) reportRangeFormatted = `From ${formatDateForHeader(fromDate)}`;
                else if (toDate) reportRangeFormatted = `Up to ${formatDateForHeader(toDate)}`;

                if (reportRangeFormatted) {
                    y += 6;
                    doc.setFontSize(9);
                    doc.setFont(undefined, 'normal');
                    doc.text(`Report Date: ${reportRangeFormatted}`, pageWidth / 2, y, {
                        align: 'center'
                    });
                }

                y += 6;
                doc.setFontSize(9);
                doc.setFont(undefined, 'normal');
                doc.text(`Generated: ${dateStr}`, pageWidth - marginX, y, {
                    align: 'right'
                });

                y += 9;

                // === TABLE ===
                doc.autoTable({
                    startY: y,
                    head: [headers],
                    body: body,
                    theme: 'striped',
                    headStyles: {
                        fontSize: 8,
                        fillColor: [40, 116, 166],
                        textColor: [255, 255, 255]
                    },
                    styles: {
                        fontSize: 7,
                        cellPadding: 1,
                        overflow: 'linebreak'
                    },
                    margin: {
                        left: marginX,
                        right: marginX,
                        bottom: 18
                    },
                    didParseCell: function(data) {
                        const occIndex = headers.findIndex(h => h.toLowerCase().includes('occurrence'));
                        if (data.section === 'body' && occIndex !== -1) {
                            const occCell = data.row.cells[occIndex];
                            const rawText = occCell ? (Array.isArray(occCell.text) ? occCell.text.join(' ') : (occCell.text || '')) : '';
                            const occVal = parseInt(String(rawText).replace(/[^0-9]/g, ''), 10);
                            if (!isNaN(occVal) && occVal > 6) {
                                Object.values(data.row.cells).forEach(cell => {
                                    cell.styles.fillColor = [255, 153, 153];
                                    cell.styles.textColor = [0, 0, 0];
                                });
                            }
                        }
                    },
                    didDrawPage: function(data) {
                        // footer handled after table generation
                    }
                });

                // Footer: timestamp and page numbers
                try {
                    var computedPageWidth = (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getWidth ? doc.internal.pageSize.getWidth() : doc.internal.pageSize.width)) || 210;
                    var computedPageHeight = (doc.internal && doc.internal.pageSize && (doc.internal.pageSize.getHeight ? doc.internal.pageSize.getHeight() : doc.internal.pageSize.height)) || 297;

                    var totalPages = 1;
                    if (typeof doc.getNumberOfPages === 'function') {
                        totalPages = doc.getNumberOfPages();
                    } else if (doc.internal && typeof doc.internal.getNumberOfPages === 'function') {
                        totalPages = doc.internal.getNumberOfPages();
                    } else if (doc.internal && doc.internal.pages) {
                        totalPages = Object.keys(doc.internal.pages).length;
                    }

                    var footerY = computedPageHeight - 10;
                    doc.setFont('helvetica', 'italic');
                    doc.setFontSize(7);
                    doc.setTextColor(0);

                    var now = new Date();
                    var ddn = String(now.getDate()).padStart(2, '0');
                    var mmn = String(now.getMonth() + 1).padStart(2, '0');
                    var yyn = now.getFullYear();
                    var hr = now.getHours();
                    var ampm = hr >= 12 ? 'PM' : 'AM';
                    hr = hr % 12;
                    hr = hr ? hr : 12;
                    var hh = String(hr).padStart(2, '0');
                    var min = String(now.getMinutes()).padStart(2, '0');
                    var sec = String(now.getSeconds()).padStart(2, '0');
                    var ts = ddn + '-' + mmn + '-' + yyn + ' ' + hh + ':' + min + ':' + sec + ' ' + ampm;

                    for (var p = 1; p <= totalPages; p++) {
                        try {
                            doc.setPage(p);
                        } catch (e) {}
                        doc.text('Generated By KR Connect on: ' + ts, marginX, footerY);
                        doc.text('Page ' + p + ' of ' + totalPages, computedPageWidth - marginX, footerY, {
                            align: 'right'
                        });
                    }
                } catch (e) {
                    // safe fail
                }

                doc.save(baseName + '.pdf');
            } else if (type === 'excel') {
                // Build worksheet data: headers + body
                const wsData = [headers, ...body];
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.aoa_to_sheet(wsData);

                // Compute adaptive column widths based on content
                try {
                    const colCount = Math.max(...wsData.map(r => (r || []).length));
                    const maxLens = new Array(colCount).fill(10);
                    wsData.forEach(row => {
                        for (let c = 0; c < colCount; c++) {
                            const cell = (row && row[c]) ? String(row[c]) : '';
                            const longest = cell.split('\n').reduce((m, s) => Math.max(m, s.length), 0);
                            maxLens[c] = Math.max(maxLens[c], longest);
                        }
                    });
                    ws['!cols'] = maxLens.map((len, i) => ({
                        wch: Math.min(Math.max(len + 2, 8), 60)
                    }));
                    if (ws['!cols'] && ws['!cols'].length > 0) ws['!cols'][0] = {
                        wch: 6
                    };
                } catch (e) {
                    /* ignore */
                }

                XLSX.utils.book_append_sheet(wb, ws, 'Validated');
                XLSX.writeFile(wb, baseName + '.xlsx');
            }
        }
    })();
</script>

<script>
    // Unlock Windows (moved from IQAC.php)
    (function() {
        function dcEscapeHtml(value) {
            return String(value || '').replace(/[&<>"']/g, function(m) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [m];
            });
        }

        function dcEscapeAttr(value) {
            return dcEscapeHtml(value);
        }

        function dcFormatDateToDDMMYYYY(dateString) {
            if (!dateString) return '-';
            const raw = String(dateString).trim();
            if (!raw) return '-';
            const datePart = raw.split(' ')[0];

            // Already formatted
            if (/^\d{2}-\d{2}-\d{4}$/.test(datePart)) return datePart;

            // Common DB format
            if (/^\d{4}-\d{2}-\d{2}$/.test(datePart)) {
                const parts = datePart.split('-');
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            const d = new Date(raw);
            if (isNaN(d.getTime())) return datePart;

            const dd = String(d.getDate()).padStart(2, '0');
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const yyyy = d.getFullYear();
            return `${dd}-${mm}-${yyyy}`;
        }

        function dcFormatTimeToHHMM(timeValue) {
            if (timeValue === null || timeValue === undefined) return '----';
            const s = String(timeValue).trim();
            if (!s) return '----';
            const m = s.match(/^(\d{2}):(\d{2})/);
            if (m) return `${m[1]}:${m[2]}`;
            return s;
        }

        function destroyDtSafe(selector, instanceKey) {
            try {
                if (window[instanceKey] && $.fn.DataTable.isDataTable(selector)) {
                    window[instanceKey].clear().destroy();
                }
            } catch (e) {
                try {
                    if ($.fn.DataTable.isDataTable(selector)) {
                        $(selector).DataTable().destroy();
                    }
                } catch (er) {}
            }
            window[instanceKey] = null;
        }

        function populateDcUnlockTables(data, unlockReasonMap) {
            const rows = Array.isArray(data) ? data : [];
            const lockedRows = rows.filter(r => String(r.status || '').toLowerCase() === 'locked' && r.requested_at);
            const remarkLocked = lockedRows.filter(r => !String(r.action_taken || '').trim());
            const closeLocked = lockedRows.filter(r => !!String(r.action_taken || '').trim());

            const remarkBody = $('#dcUnlockRemarkBody');
            const closeBody = $('#dcUnlockCloseBody');
            // Destroy DataTables before touching DOM to avoid blank/hidden tables
            destroyDtSafe('#dcUnlockRemarkTable', 'dcUnlockRemarkTable');
            destroyDtSafe('#dcUnlockCloseTable', 'dcUnlockCloseTable');
            remarkBody.empty();
            closeBody.empty();

            remarkLocked.forEach((row, idx) => {
                const reasonKey = `remark:${row.s_id}`;
                const unlockReason = (unlockReasonMap && unlockReasonMap[reasonKey]) ?
                    unlockReasonMap[reasonKey] :
                    (row.remark_unlock_reason || '');
                const entryDate = dcFormatDateToDDMMYYYY(row.entry_date || row.entry_date_raw || '');
                const entryTime = dcFormatTimeToHHMM(row.entry_time || row.entry_time_raw || '');
                remarkBody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${row.sreg_no || ''}</td>
                        <td>${row.s_name || ''}</td>
                        <td>${row.year || ''}</td>
                        <td>${row.dept || ''}</td>
                        <td>${row.mentor || ''}</td>
                        <td>${row.occurrence || ''}</td>
                        <td>${entryDate}</td>
                        <td>${entryTime}</td>
                        
                        <td>
                           <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success btn-sm rounded-circle btn-unlock-window"
                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"
                                data-scope="remark" data-id="${row.s_id}" data-reg="${row.sreg_no || ''}"
                                data-name="${dcEscapeAttr(row.s_name || '')}" data-reason="${dcEscapeAttr(unlockReason || '')}">
                                <i class="fas fa-check me-1"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm rounded-circle dc_rejected_unlock_btn"
                                style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"
                                data-scope="reject_remark" data-id="${row.s_id}" data-reg="${row.sreg_no || ''}"
                                data-name="${dcEscapeAttr(row.s_name || '')}" data-reason="${dcEscapeAttr(unlockReason || '')}">
                                <i class="fas fa-x me-1"></i>
                            </button>
                        </div>
                        </td>
                    </tr>
                `);
            });

            closeLocked.forEach((row, idx) => {
                const reasonKey = `close:${row.s_id}`;
                const unlockReason = (unlockReasonMap && unlockReasonMap[reasonKey]) ?
                    unlockReasonMap[reasonKey] :
                    (row.close_unlock_reason || '');
                const entryDate = dcFormatDateToDDMMYYYY(row.entry_date || row.entry_date_raw || '');
                const entryTime = dcFormatTimeToHHMM(row.entry_time || row.entry_time_raw || '');
                closeBody.append(`
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${row.sreg_no || ''}</td>
                        <td>${row.s_name || ''}</td>
                        <td>${row.year || ''}</td>
                        <td>${row.dept || ''}</td>
                        <td>${row.mentor || ''}</td>
                        <td>${row.occurrence || ''}</td>
                        <td>${entryDate}</td>
                        <td>${entryTime}</td>
                        
                        <td>
                            <button type="button" class="btn btn-sm btn-danger btn-unlock-window"
                                data-scope="close" data-id="${row.s_id}" data-reg="${row.sreg_no || ''}"
                                data-name="${dcEscapeAttr(row.s_name || '')}" data-reason="${dcEscapeAttr(unlockReason || '')}">
                                <i class="fas fa-unlock me-1"></i>Unlock Close
                            </button>
                        </td>
                    </tr>
                `);
            });

            window.dcUnlockRemarkTable = $('#dcUnlockRemarkTable').DataTable({
                searching: true,
                paging: true,
                ordering: true,
                destroy: true,
                responsive: false,
                scrollX: true,
                scrollCollapse: true,
                autoWidth: true,
                pageLength: 10,
                language: {
                    emptyTable: 'No remark-locked records currently.'
                }
            });

            window.dcUnlockCloseTable = $('#dcUnlockCloseTable').DataTable({
                searching: true,
                paging: true,
                ordering: true,
                destroy: true,
                responsive: false,
                scrollX: true,
                scrollCollapse: true,
                autoWidth: true,
                pageLength: 10,
                language: {
                    emptyTable: 'No close-locked records currently.'
                }
            });

            setTimeout(() => {
                try {
                    if (window.dcUnlockRemarkTable) window.dcUnlockRemarkTable.columns.adjust();
                } catch (e) {}
                try {
                    if (window.dcUnlockCloseTable) window.dcUnlockCloseTable.columns.adjust();
                } catch (e) {}
            }, 50);
        }

        function loadDcUnlockData() {
            function loadLockedData() {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'fetch_unlock_data'
                    }
                }).done(function(resp) {
                    if (resp && resp.success) {
                        const rows = (resp.data && resp.data.disciplineData) ? resp.data.disciplineData : [];
                        populateDcUnlockTables(rows, {});
                        unlockDataReady = true;
                    } else {
                        if (!unlockDataReady) {
                            populateDcUnlockTables([], {});
                        }
                        const msg = (resp && (resp.message || resp.error)) ? (resp.message || resp.error) : 'Unable to load unlock records.';
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Load Failed',
                                text: msg
                            });
                        } else {
                            alert(msg);
                        }
                    }
                }).fail(function() {
                    if (!unlockDataReady) {
                        populateDcUnlockTables([], {});
                    }
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Error while loading unlock records.'
                        });
                    } else {
                        alert('Error while loading unlock records.');
                    }
                });
            }

            loadLockedData();
        }

        let unlockLoadedOnce = false;
        let unlockDataReady = false;

        $(document).on('shown.bs.tab', '#dc-unlock-tab', function() {
            if (!unlockLoadedOnce) {
                unlockLoadedOnce = true;
                loadDcUnlockData();
            } else {
                setTimeout(() => {
                    try {
                        if (window.dcUnlockRemarkTable) window.dcUnlockRemarkTable.columns.adjust();
                    } catch (e) {}
                    try {
                        if (window.dcUnlockCloseTable) window.dcUnlockCloseTable.columns.adjust();
                    } catch (e) {}
                }, 150);
            }
        });

        $(document).on('shown.bs.tab', '#dc-unlock-remark-tab', function() {
            setTimeout(() => {
                try {
                    if (window.dcUnlockRemarkTable) window.dcUnlockRemarkTable.columns.adjust();
                } catch (e) {}
            }, 150);
        });

        $(document).on('shown.bs.tab', '#dc-unlock-close-tab', function() {
            setTimeout(() => {
                try {
                    if (window.dcUnlockCloseTable) window.dcUnlockCloseTable.columns.adjust();
                } catch (e) {}
            }, 150);
        });

        let unlockReportLoadedOnce = false;
        $(document).on('shown.bs.tab', '#dc-unlock-report-tab', function() {
            if (!unlockReportLoadedOnce) {
                unlockReportLoadedOnce = true;
                loadUnlockReportTable();
            }
            setTimeout(() => {
                try {
                    if (window.dcUnlockReportTable) window.dcUnlockReportTable.columns.adjust();
                } catch (e) {}
            }, 150);
        });

        // Unlock handlers: reset weekly timer server-side (same API used by IQAC)
        $(document).on('click', '#dc-unlock .btn-unlock-window', function() {
            const $btn = $(this);
            const recordId = $btn.data('id');
            const scope = ($btn.data('scope') === 'close') ? 'close' : 'remark';
            const regNo = $btn.data('reg') || '';
            const sName = $btn.data('name') || '';
            const reason = $btn.data('reason') || '';

            if (!recordId) return;

            const unlockTypeLabel = scope === 'close' ? 'Close Window' : 'Remark Window';

            const title = scope === 'close' ? 'Unlock Close Window?' : 'Unlock Remark?';
            const html = `<div class="text-start">
                <p><strong>Register No:</strong> ${dcEscapeHtml(regNo || '-')}</p>
                <p><strong>Name:</strong> ${dcEscapeHtml(sName || '-')}</p>
                <p><strong>Reason:</strong> ${dcEscapeHtml(reason || '-')}</p>
            </div>`;

            const proceed = () => {
                $btn.prop('disabled', true);
                $.ajax({
                    url: 'DC_discipline_api.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'hod_unlock_timeout',
                        record_id: recordId,
                        scope: scope
                    },
                    success: function(resp) {
                        if (resp && resp.success) {
                            // Update UI immediately (no manual refresh needed)
                            try {
                                const $tr = $btn.closest('tr');
                                const $row = $tr.hasClass('child') ? $tr.prev() : $tr;
                                if (scope === 'close' && window.dcUnlockCloseTable) {
                                    window.dcUnlockCloseTable.row($row).remove().draw(false);
                                } else if (window.dcUnlockRemarkTable) {
                                    window.dcUnlockRemarkTable.row($row).remove().draw(false);
                                }
                            } catch (e) {}

                            if (window.Swal) {
                                let alertMessage = resp.message || 'Window unlocked successfully.';
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Unlocked Successfully',
                                    html: `<p>${alertMessage}</p>`,
                                    confirmButtonColor: '#28a745',
                                    confirmButtonText: 'OK',
                                    width: '550px'
                                });
                            }
                            // Also re-fetch to keep both tables in sync (e.g., if the record appears in both lists)
                            setTimeout(loadDcUnlockData, 200);
                        } else {
                            const msg = (resp && resp.message) ? resp.message : 'Unable to unlock window.';
                            if (window.Swal) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Unlock Failed',
                                    text: msg
                                });
                            } else {
                                alert(msg);
                            }
                            $btn.prop('disabled', false);
                        }
                    },
                    error: function() {
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Error while unlocking window from server.'
                            });
                        } else {
                            alert('Error while unlocking window from server.');
                        }
                        $btn.prop('disabled', false);
                    }
                });
            };

            if (window.Swal) {
                Swal.fire({
                    icon: 'question',
                    title: title,
                    html: html,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, unlock',
                    cancelButtonText: 'Cancel'
                }).then(r => {
                    if (r.isConfirmed) proceed();
                });
            } else {
                if (confirm(title + '\n' + 'Register No: ' + regNo + '\nName: ' + sName)) proceed();
            }
        });

        // dc unlock reject modal trigger
        // Open Reject Modal
$(document).on('click', '.dc_rejected_unlock_btn', function () {

    const recordId = $(this).data('id');

    // Store record ID inside hidden input
    $('#dc_reject_record_id').val(recordId);

    // Clear old feedback
    $('#dc_reject_feedback').val('');

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('dc_reject_unlock_modal'));
    modal.show();
});

// submit button unlock rejection modal
// Submit Reject Feedback
$(document).on('click', '#dc_reject_submit_btn', function () {

    const recordId = $('#dc_reject_record_id').val();
    const feedback = $('#dc_reject_feedback').val().trim();

    if (!feedback) {
        alert('Feedback is required.');
        return;
    }

    const $btn = $(this);
    $btn.prop('disabled', true);

    $.ajax({
        url: 'DC_discipline_api.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'dc_reject_unlock_request',
            record_id: recordId,
            feedback: feedback
        },
        success: function (resp) {
            if (resp && resp.success) {

                // Close modal
                bootstrap.Modal.getInstance(
                    document.getElementById('dc_reject_unlock_modal')
                ).hide();

                alert(resp.message || 'Rejected successfully.');

                // Optional: refresh table
                loadDcUnlockData();

            } else {
                alert(resp.message || 'Failed to reject.');
            }

            $btn.prop('disabled', false);
        },
        error: function () {
            alert('Server error while rejecting.');
            $btn.prop('disabled', false);
        }
    });
});



    })();
</script>
<!--change 2-->
<!-- Unlock Download Modal Script -->
<script>
(function() {
    // Load mentors when department is selected
    $('#unlockDepartmentFilter').on('change', function() {
        const selectedDept = $(this).val();
        loadMentorsByDepartment(selectedDept);
    });

    function loadMentorsByDepartment(department) {
        console.log('Loading mentors for department:', department);
        
        $.ajax({
            url: 'DC_discipline_api.php',
            type: 'POST',
            dataType: 'json',
            contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
            data: {
                action: 'get_mentors_by_departments',
                departments: JSON.stringify(department ? [department] : [])
            },
            success: function(response) {
                console.log('Mentors response:', response);
                const mentorSelect = $('#unlockMentorFilter');
                mentorSelect.empty();
                mentorSelect.append('<option value="">All staffs</option>');
                
                if (response.success && response.mentors && response.mentors.length > 0) {
                    response.mentors.forEach(mentor => {
                        mentorSelect.append(`<option value="${escapeHtml(mentor)}">${escapeHtml(mentor)}</option>`);
                    });
                } else {
                    mentorSelect.append('<option value="" disabled>No mentors found</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading mentors:', status, error, xhr.responseText);
                const mentorSelect = $('#unlockMentorFilter');
                mentorSelect.empty();
                mentorSelect.append('<option value="">All Mentors</option>');
                mentorSelect.append('<option value="" disabled>Error loading mentors</option>');
            }
        });
    }

    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Set default date values when modal opens
    $('#unlockDownloadModal').on('shown.bs.modal', function() {
        const today = new Date().toISOString().split('T')[0];
        const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
        
        if (!$('#unlockFromDate').val()) {
            $('#unlockFromDate').val(firstDayOfMonth);
        }
        if (!$('#unlockToDate').val()) {
            $('#unlockToDate').val(today);
        }
        
        // Reset filters
        $('#unlockDepartmentFilter').val('');
        $('#unlockMentorFilter').empty().append('<option value="">All Mentors</option>');
        
        // Load all mentors initially
        loadMentorsByDepartment('');
    });
})();

// Download function for unlock reports
function downloadUnlockReportAs(format) {
    const fromDate = $('#unlockFromDate').val();
    const toDate = $('#unlockToDate').val();
    const selectedDept = $('#unlockDepartmentFilter').val();
    const selectedMentor = $('#unlockMentorFilter').val();
    const downloadType = window.unlockDownloadType || 'mentor';

    // Validate dates
    if (!fromDate || !toDate) {
        alert('Please select both From and To dates.');
        return;
    }

    if (new Date(fromDate) > new Date(toDate)) {
        $('#unlockDateWarning').show();
        return;
    }
    $('#unlockDateWarning').hide();

    // Close modal
    $('#unlockDownloadModal').modal('hide');

    // Show loading message
    if (window.Swal) {
        Swal.fire({
            title: 'Generating Report...',
            html: 'Please wait while we prepare your report.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    // Prepare filter arrays
    const departments = selectedDept ? [selectedDept] : [];
    const mentors = selectedMentor ? [selectedMentor] : [];

    // Fetch data from API
    $.ajax({
        url: 'DC_discipline_api.php',
        type: 'POST',
        dataType: 'json',
        contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
        data: {
            action: 'get_unlock_locked_records',
            from_date: fromDate,
            to_date: toDate,
            departments: JSON.stringify(departments),
            mentors: JSON.stringify(mentors),
            unlock_type: downloadType
        },
        success: function(response) {
            if (window.Swal) Swal.close();

            console.log('Full API Response:', response);
            console.log('Success:', response.success);
            console.log('Data count:', response.data ? response.data.length : 0);
            console.log('Debug info:', response.debug);

            if (!response.success || !response.data || response.data.length === 0) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'info',
                        title: 'No Records Found',
                        html: 'No locked records found for the selected filters.<br><br><small>Debug: Check browser console (F12) for details</small>'
                    });
                } else {
                    alert('No locked records found for the selected filters.');
                }
                return;
            }

            renderUnlockReportTable(response.data);

            // Generate report based on format
            if (format === 'excel') {
                generateUnlockExcel(response.data, fromDate, toDate, downloadType);
            } else if (format === 'pdf') {
                generateUnlockPDF(response.data, fromDate, toDate, downloadType);
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.error('Response Status:', xhr.status);
            console.error('Response Text:', xhr.responseText);
            
            let errorMsg = 'Failed to fetch unlock records from server.';
            
            // Try to parse error response
            try {
                if (xhr.responseText) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMsg = response.message;
                    }
                }
            } catch (e) {
                // If not JSON, use response text
                if (xhr.responseText && xhr.responseText.length < 500) {
                    errorMsg = 'Server error: ' + xhr.responseText.substring(0, 200);
                }
            }
            
            if (window.Swal) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg
                });
            } else {
                alert(errorMsg);
            }
        }
    });
}
//change 1 
function loadUnlockReportTable() {
    const today = new Date().toISOString().split('T')[0];
    const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
    const fromDate = $('#unlockFromDate').val() || firstDayOfMonth;
    const toDate = $('#unlockToDate').val() || today;
    const selectedDept = $('#unlockDepartmentFilter').val();
    const selectedMentor = $('#unlockMentorFilter').val();
    const downloadType = window.unlockDownloadType || 'mentor';

    const departments = selectedDept ? [selectedDept] : [];
    const mentors = selectedMentor ? [selectedMentor] : [];

    $.ajax({
        url: 'DC_discipline_api.php',
        type: 'POST',
        dataType: 'json',
        contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
        data: {
            action: 'get_unlock_locked_records',
            from_date: fromDate,
            to_date: toDate,
            departments: JSON.stringify(departments),
            mentors: JSON.stringify(mentors),
            unlock_type: downloadType
        },
        success: function(response) {
            if (response && response.success && Array.isArray(response.data)) {
                renderUnlockReportTable(response.data);
            } else {
                renderUnlockReportTable([]);
            }
        },
        error: function(xhr, status, error) {
            console.error('Unlock report load failed:', status, error, xhr.responseText);
            renderUnlockReportTable([]);
        }
    });
}

//end change 1

function renderUnlockReportTable(rows) {
    const data = Array.isArray(rows) ? rows : [];
    const $body = $('#dcUnlockReportBody');
    try {
        if (window.dcUnlockReportTable && $.fn.DataTable.isDataTable('#dcUnlockReportTable')) {
            window.dcUnlockReportTable.clear().destroy();
        }
    } catch (e) {
        if ($.fn.DataTable.isDataTable('#dcUnlockReportTable')) {
            $('#dcUnlockReportTable').DataTable().destroy();
        }
    }
    window.dcUnlockReportTable = null;
    $body.empty();

    data.forEach((row, index) => {
        const sreg = unlockEscapeHtml(row.sreg_no || '');
        const sname = unlockEscapeHtml(row.sname || row.s_name || '');
        const batch = unlockEscapeHtml(row.batch || '');
        const dept = unlockEscapeHtml(row.dept || '');
        const mentor = unlockEscapeHtml(row.mentor_name || row.mentor || '');
        const occurrence = unlockEscapeHtml(row.occurrence || '');
        const issueName = unlockEscapeHtml(row.issue_name || row.issue || '');
        const requestedAt = unlockEscapeHtml(getRequestedDateTime(row));
        const feedback = unlockEscapeHtml(row.feedback_text || row.remarks || '-');
        const unlockAt = unlockEscapeHtml(getUnlockDateTime(row));

        const viewBtn =
            '<button class="btn btn-sm btn-primary ha-search p-0" title="Student details" ' +
            'data-sreg="' + sreg + '" data-name="' + sname + '" data-batch="' + batch + '" ' +
            'data-dept="' + dept + '" data-mentor="' + mentor + '" ' +
            'data-occurrence="' + occurrence + '" data-issue="' + issueName + '">' +
            '<i class="fa fa-eye eye-icon"></i></button>';

        $body.append(
            '<tr>' +
            '<td>' + (index + 1) + '</td>' +
            '<td>' + mentor + '</td>' +
            '<td>' + dept + '</td>' +
            '<td>' + requestedAt + '</td>' +
            '<td>' + feedback + '</td>' +
            '<td>' + unlockAt + '</td>' +
            '<td>' + viewBtn + '</td>' +
            '</tr>'
        );
    });

    window.dcUnlockReportTable = $('#dcUnlockReportTable').DataTable({
        searching: true,
        paging: true,
        ordering: true,
        destroy: true,
        responsive: false,
        scrollX: true,
        scrollCollapse: true,
        autoWidth: true,
        pageLength: 10,
        language: {
            emptyTable: 'No report records available for the selected filters.'
        }
    });
}

function unlockEscapeHtml(value) {
    return String(value || '').replace(/[&<>"']/g, function(m) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[m];
    });
}

// Generate Excel for unlock records
function generateUnlockExcel(data, fromDate, toDate, downloadType) {
    try {
        const wb = XLSX.utils.book_new();

        const nameLabel = downloadType === 'mentor' ? 'Mentor Name' : 'Staff Name';

        // Prepare data for Excel
        const excelData = data.map((row, index) => ({
            'S.No': index + 1,
            'Department': row.dept || '-',
            [nameLabel]: row.mentor_name || '-',
            'Requested Date & Time': getRequestedDateTime(row),
            'Feedback': row.feedback_text || row.remarks || '-',
            'Unlock Date & Time': getUnlockDateTime(row)
        }));

        const ws = XLSX.utils.json_to_sheet(excelData);
        
        // Set column widths
        ws['!cols'] = [
            {wch: 6},  // S.No
            {wch: 14}, // Department
            {wch: 28}, // Mentor/Staff Name
            {wch: 24}, // Requested Date & Time
            {wch: 40}, // Feedback
            {wch: 24}  // Unlock Date & Time
        ];

        XLSX.utils.book_append_sheet(wb, ws, 'Unlock Records');
        
        const typeLabel = downloadType === 'mentor' ? 'Mentor_Remark' : 'Department_Close';
        const filename = `Unlock_${typeLabel}_Report_${fromDate}_to_${toDate}.xlsx`;
        XLSX.writeFile(wb, filename);

        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: 'Download Complete',
                text: 'Excel file has been downloaded successfully.'
            });
        }
    } catch (error) {
        console.error('Error generating Excel:', error);
        if (window.Swal) {
            Swal.fire({
                icon: 'error',
                title: 'Excel Generation Failed',
                text: error.message || 'An error occurred while generating the Excel file.'
            });
        }
    }
}

// Generate PDF for unlock records
async function generateUnlockPDF(data, fromDate, toDate, downloadType) {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4'); // Landscape orientation

        const pageWidth = doc.internal.pageSize.getWidth();
        const marginX = 10;
        let y = 10;

        const typeLabel = downloadType === 'mentor' ? 'Mentor Remark Unlock' : 'Department Close Unlock';
        const nameLabel = downloadType === 'mentor' ? 'Mentor Name' : 'Staff Name';

        let logoData = null;
        try {
            logoData = await getBase64Image('image/mkce_logo2.jpg');
        } catch (err) {
            console.warn('Logo not loaded:', err);
        }

        if (logoData) {
            doc.addImage(logoData, 'JPEG', marginX, y, 32, 30);
        }

        doc.setFontSize(14);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(0);
        doc.text('M.Kumarasamy College Of Engineering, Karur-639 113', pageWidth / 2, y + 8, {
            align: 'center'
        });

        doc.setFontSize(12);
        doc.text(`${typeLabel} Report`, pageWidth / 2, y + 16, { align: 'center' });

        doc.setFontSize(10);
        doc.setFont('helvetica', 'normal');
        doc.text(`Period: ${formatDate(fromDate)} to ${formatDate(toDate)}`, pageWidth / 2, y + 22, {
            align: 'center'
        });

        const tableData = data.map((row, index) => [
            index + 1,
            row.dept || '-',
            row.mentor_name || '-',
            getRequestedDateTime(row),
            row.feedback_text || row.remarks || '-',
            getUnlockDateTime(row)
        ]);

        doc.autoTable({
            startY: y + 36,
            head: [[
                'S.No',
                'Department',
                nameLabel,
                'Requested Date & Time',
                'Feedback',
                'Unlock Date & Time'
            ]],
            body: tableData,
            theme: 'grid',
            styles: {
                fontSize: 8,
                cellPadding: 2,
                overflow: 'linebreak',
                valign: 'middle'
            },
            headStyles: {
                fillColor: [13, 45, 99],
                textColor: 255,
                fontStyle: 'bold',
                halign: 'center'
            },
            bodyStyles: {
                textColor: [0, 0, 0]
            },
            alternateRowStyles: {
                fillColor: [248, 248, 248]
            },
            columnStyles: {
                0: { cellWidth: 10, halign: 'center' },
                1: { cellWidth: 22 },
                2: { cellWidth: 38 },
                3: { cellWidth: 36 },
                4: { cellWidth: 120 },
                5: { cellWidth: 36 }
            },
            margin: { left: marginX, right: marginX }
        });

        // Add footer with page numbers
        const pageCount = doc.internal.getNumberOfPages();
        for (let i = 1; i <= pageCount; i++) {
            doc.setPage(i);
            doc.setFontSize(8);
            doc.text(`Page ${i} of ${pageCount}`, doc.internal.pageSize.getWidth() / 2, doc.internal.pageSize.getHeight() - 10, { align: 'center' });
        }

        const filename = `Unlock_${downloadType}_Report_${fromDate}_to_${toDate}.pdf`;
        doc.save(filename);

        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: 'Download Complete',
                text: 'PDF file has been downloaded successfully.'
            });
        }
    } catch (error) {
        console.error('Error generating PDF:', error);
        if (window.Swal) {
            Swal.fire({
                icon: 'error',
                title: 'PDF Generation Failed',
                text: error.message || 'An error occurred while generating the PDF file.'
            });
        }
    }
}

// Format date helper function
function formatDate(dateString) {
    if (!dateString) return '-';
    if (dateString === '0000-00-00' || dateString === '0000-00-00 00:00:00') return '-';
    
    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return '-';
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}-${month}-${year}`;
    } catch (error) {
        console.error('Error formatting date:', dateString, error);
        return '-';
    }
}

function formatDateTime(dateString, timeString) {
    const timePart = timeString ? String(timeString).trim() : '';

    if (!dateString && !timePart) return '-';

    if (dateString) {
        const parsed = new Date(dateString);
        if (!isNaN(parsed.getTime())) {
            const day = String(parsed.getDate()).padStart(2, '0');
            const month = String(parsed.getMonth() + 1).padStart(2, '0');
            const year = parsed.getFullYear();
            const hours = String(parsed.getHours()).padStart(2, '0');
            const minutes = String(parsed.getMinutes()).padStart(2, '0');
            const datePart = `${day}-${month}-${year}`;
            const timeFromDate = `${hours}:${minutes}`;

            if (timePart) {
                return `${datePart} ${timePart}`;
            }
            return `${datePart} ${timeFromDate}`;
        }
    }

    const datePart = formatDate(dateString);
    if (datePart === '-' && !timePart) return '-';
    if (datePart === '-') return timePart || '-';
    return timePart ? `${datePart} ${timePart}` : datePart;
}

function getRequestedDateTime(row) {
    const requestedAt = row.requested_at || row.requestedAt || '';
    if (requestedAt) {
        return formatDateTime(requestedAt, '');
    }
    return formatDateTime(row.entry_date, row.entry_time || row.timing_name || '');
}

function getUnlockDateTime(row) {
    const status = (row.status || '').toString();
    const previousStatus = (row.previous_status || '').toString();
    const isLocked = /locked/i.test(status);
    const wasLocked = /locked/i.test(previousStatus);
    const unlockDateTime = row.unlocked_at || row.unlockedAt || row.close_date || row.closed_date || '';

    if (isLocked && !wasLocked) {
        return '-';
    }
    if (!isLocked && wasLocked) {
        return formatDateTime(unlockDateTime, '');
    }
    return unlockDateTime ? formatDateTime(unlockDateTime, '') : '-';
}
</script>
<!--end change 2-->