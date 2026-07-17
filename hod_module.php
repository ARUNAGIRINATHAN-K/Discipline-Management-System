<?php
include 'db_helpers.php';
// Start session before any output so API role checks work
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
if (empty($_SESSION['role'])) {
    $_SESSION['role'] = 'hod';
}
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
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <script>
    if (window.Chart && window.ChartDataLabels) {
        Chart.register(window.ChartDataLabels);
    }
    </script>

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

    /* Equal height for dashboard stat cards */
    .stat-card {
        min-height: 120px;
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

    #discipline-tab {
        color: #175f05ff;
        font-weight: 600;
    }

    #discipline-tab.active {
        background: linear-gradient(135deg, #95f160ff, #175f05ff);
        color: white;
        border-color: #175f05ff;
    }

    #suspension-tab {
        color: #ba2f2fff;
        font-weight: 600;
    }

    #suspension-tab.active {
        background: linear-gradient(135deg, #be3434bb, #ba2f2fff);
        color: white;
        border-color: #ba2f2fff;
    }

    #search-tab {
        color: #4e73df;
        font-weight: 600;
    }

    #search-tab.active {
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
        @media (max-width: 576px) {

            table.dataTable>thead>tr>th,
            table.dataTable>tbody>tr>td {
                white-space: normal !important;
            }

            .table-responsive {
                overflow-x: auto !important;
            }
        }

        /* Allow Action Taken to wrap on mobile for readability */
        #dishod td:nth-child(7),
        #suspensionTable td:nth-child(6) {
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
        #dishod thead th,
        #suspensionTable thead th {
            font-size: 11px !important;
        }

        /* Badges scale down */
        .badge {
            font-size: 10px;
            padding: 0.3em 0.45em;
        }

        /* Discipline column widths */
        #dishod {
            width: max-content;
        }

        #dishod th:nth-child(1),
        #dishod td:nth-child(1) {
            min-width: 50px;
        }

        #dishod th:nth-child(2),
        #dishod td:nth-child(2) {
            min-width: 140px;
        }

        #dishod th:nth-child(3),
        #dishod td:nth-child(3) {
            min-width: 160px;
        }

        #dishod th:nth-child(4),
        #dishod td:nth-child(4) {
            min-width: 80px;
        }

        #dishod th:nth-child(5),
        #dishod td:nth-child(5) {
            min-width: 200px;
        }

        #dishod th:nth-child(6),
        #dishod td:nth-child(6) {
            min-width: 80px;
        }

        #dishod th:nth-child(7),
        #dishod td:nth-child(7) {
            min-width: 260px;
        }

        #dishod th:nth-child(8),
        #dishod td:nth-child(8) {
            min-width: 80px;
        }

        #dishod th:nth-child(9),
        #dishod td:nth-child(9) {
            min-width: 140px;
        }

        #dishod th:nth-child(10),
        #dishod td:nth-child(10) {
            min-width: 120px;
        }

        #dishod th:nth-child(11),
        #dishod td:nth-child(11) {
            min-width: 120px;
        }

        #dishod th:nth-child(12),
        #dishod td:nth-child(12) {
            min-width: 100px;
        }
    }

    /* Laptop/Desktop: keep key columns in a single line with ellipsis */
    @media (min-width: 992px) {

        /* Discipline table */
        #dishod th:nth-child(3),
        #dishod td:nth-child(3) {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 200px;
        }

        #dishod th:nth-child(5),
        #dishod td:nth-child(5) {
            /* Reason */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 240px;
        }

        /* Action Taken: header stays single-line; cell content can wrap */
        #dishod th:nth-child(7) {
            white-space: nowrap;
        }

        #dishod td:nth-child(7) {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: 360px;
            /* confines width so longer text wraps neatly */
        }

        #dishod th:nth-child(9),
        #dishod td:nth-child(9) {
            /* Mentor */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 140px;
        }

        /* Suspension table */
        #suspensionTable th:nth-child(4),
        #suspensionTable td:nth-child(4) {
            /* File */
            white-space: nowrap;
            width: 50px;
        }

        #suspensionTable th:nth-child(3),
        #suspensionTable td:nth-child(3) {
            /* Name */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 220px;
        }

        #suspensionTable th:nth-child(9),
        #suspensionTable td:nth-child(9) {
            /* Reason */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 260px;
        }

        #suspensionTable th:nth-child(10),
        #suspensionTable td:nth-child(10) {
            /* File */
            white-space: nowrap;
            width: 110px;
        }
    }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>
    <?php include 'topbar.php'; ?>
    <!-- Main Content -->
    <div class="content">

        <div class="loader-container" id="loaderContainer">
            <div class="loader"></div>
        </div>

        <div class="breadcrumb-area custom-gradient d-flex justify-content-between align-items-center px-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" style="color:grey;">WELCOME</a></li>
                    <li class="breadcrumb-item active" aria-current="page">HOD Corner</li>
                </ol>
            </nav>

            <button id="openDashboard" class="btn btn-success"
                style="background: linear-gradient(135deg, #95f160ff, #175f05ff); border:none;">
                <i class="fas fa-chart-line me-2"></i> Dashboard
            </button>

        </div>

        <div class="container-fluid mt-3" id="content" style="display: none;">
            <div class="row mb-4 align-items-stretch">
                <div class="col-md-3 d-flex">
                    <div class="card shadow text-center p-3 h-100 stat-card w-100"
                        style="border-left: 20px solid #175f05ff;">
                        <h6 class="fw-bold text-secondary">Total Department Strength</h6>
                        <h3 class="fw-bold text-dark" id="totalStrength"></h3>
                    </div>
                </div>
                <div class="col-md-3 d-flex">
                    <div class="card shadow text-center p-3 h-100 stat-card w-100"
                        style="border-left: 20px solid #ba2f2fff;">
                        <h6 class="fw-bold text-secondary">Today's Count</h6>
                        <h3 class="fw-bold text-dark" id="todayCount"></h3>
                    </div>
                </div>
                <div class="col-md-3 d-flex">
                    <div class="card shadow text-center p-3 h-100 stat-card w-100"
                        style="border-left: 20px solid #f7b731;">
                        <h6 class="fw-bold text-secondary">Today's Percentage</h6>
                        <h3 class="fw-bold text-dark" id="percentage"></h3>
                    </div>
                </div>
                <div class="col-md-3 d-flex">
                    <div class="card shadow text-center p-3 h-100 stat-card w-100"
                        style="border-left: 20px solid #100ce9ff;">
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

            <!--hod dashboard-->

            <!-- CSE Department Dynamic Table (Inserted below Reason-wise Count) -->
            <!-- CSE Department Dynamic Table -->
<div class="row mt-3">
  <div class="col-12">
    <div class="card shadow-sm p-3">
      <div class="d-flex align-items-center gap-3 mb-2 flex-wrap">
        <div class="text-muted fw-bold">Search by date ✅</div>

        <div class="d-flex align-items-center ms-3">
          <label class="me-2 mb-0">From</label>
          <input type="date" id="cseFrom" class="form-control" style="width:160px">
        </div>

        <div class="d-flex align-items-center ms-2">
          <label class="me-2 mb-0">To</label>
          <input type="date" id="cseTo" class="form-control" style="width:160px">
        </div>

        <button class="btn btn-success ms-2" id="cseSearchBtn">
          <i class="fas fa-search me-1"></i> Search by date
        </button>

        <button class="btn btn-outline-success ms-auto" id="cseDownloadBtn">
          <i class="fas fa-file-excel me-1"></i> 📥 Download Excel
        </button>
      </div>

      <div class="card-title table-title">
        <span id="cse-entries-date"></span>
        <span id="cse-entries-end-date"></span>
        Entries:
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-bordered" id="cse_table">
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
              <th>Occurrence</th>
              <th>Status</th>
              <th>Closing Date</th>
              <th>Action Taken</th>
              <th>Entered By</th>
            </tr>
          </thead>
          <tbody id="cse_body"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</div>


        <!-- Tabs Section (Discipline / Suspension) -->
        <div class="container-fluid">
            <!-- Styles consolidated into head section; moved earlier -->
            <div id="contentToPrint">
                <div class="custom-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" id="discipline-tab"
                                href="#discipline-activities" role="tab" aria-selected="true">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="fas fa-user-shield tab-icon"></i> Discipline Activities</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="suspension-tab" href="#suspension" role="tab"
                                aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="bi bi-exclamation-triangle-fill tab-icon"></i> Suspension</span>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" id="search-tab" href="#searchStudent" role="tab"
                                aria-selected="false">
                                <span class="hidden-xs-down" style="font-size: 0.9em;"><i
                                        class="fa-brands fa-searchengin"></i>Search Student</span>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Discipline Activities Tab -->
                        <div class="tab-pane fade show active" id="discipline-activities" role="tabpanel">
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
                                    onclick="window.exportTarget='discipline'; $('#exportTargetLabel').text('Discipline Activities'); $('#dateRangeModal').modal('show');">
                                    <i class="fas fa-download me-2"></i> Download Report
                                </button>

                            </div>

                            <div class="table-responsive mt-3">
                                <table class="table table-bordered align-middle" id="dishod" style="width:100%">
                                    <thead class="gradient-header text-white bg-dark">


                                        <tr>
                                            <th>S.No</th>
                                            <th>Register Number</th>
                                            <th>Name</th>
                                            <th>Year</th>
                                            <th>Reason</th>
                                            <th>Occurrence</th>
                                            <th>Action Taken</th>
                                            <th>Proof</th>
                                            <th>Mentor</th>
                                            <th>Entry Date</th>
                                            <th>Entry Time</th>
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
                        <div class="tab-pane fade" id="suspension" role="tabpanel">
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered align-middle" id="suspensionTable">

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
                                    <tbody id="suspensionBody">
                                        <!-- Suspension rows will be appended here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="searchStudent" role="tabpanel" aria-labelledby="search-tab">
                            <!-- Filter Card -->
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
            </div>

            <!-- Date Range Modal for Downloads -->
            <div class="modal fade" id="dateRangeModal" tabindex="-1" aria-labelledby="dateRangeModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="dateRangeModalLabel">Generate Report</h5>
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

            <!-- Action Modal -->
            <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form id="actionForm">
                            <div class="modal-header"
                                style="background: linear-gradient(135deg, #4e73df, #1cc88a); color: white;">
                                <h5 class="modal-title"><i class="fas fa-clipboard-check me-2"></i>Action Taken</h5>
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
                                        <textarea id="actionTakenText" class="form-control" required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>
                                    Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Unlock Remark Modal -->
            <div class="modal fade" id="unlockModal" tabindex="-1" aria-labelledby="unlockModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="unlockForm">
                            <div class="modal-header"
                                style="background: linear-gradient(135deg, #4e73df, #1cc88a); color: white;">
                                <h5 class="modal-title" id="unlockModalLabel"><i
                                        class="fas fa-unlock me-2"></i>Re-enable Remark</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="unlockRecordId">
                                <input type="hidden" id="unlockScope" value="remark">

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-2">
                                        <div class="card shadow-sm border-info">
                                            <div class="card-body py-2">
                                                <small class="text-muted d-block">Register Number</small>
                                                <span id="unlockRegNo" class="fw-bold fs-6">-</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="card shadow-sm border-primary">
                                            <div class="card-body py-2">
                                                <small class="text-muted d-block">Student Name</small>
                                                <span id="unlockStudentName" class="fw-bold fs-6">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <label for="unlockDatetime" class="form-label">Unlock Date &amp; Time</label>
                                <input type="datetime-local" class="form-control" id="unlockDatetime" required>
                                <div class="form-text" id="unlockHelperText">Remark/close deadline is this week&apos;s Saturday based on the selected time.</div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary"><i
                                        class="fas fa-clock-rotate-left me-1"></i>Restart 1-day timer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Unlock Request Modal (HOD) -->
            <div class="modal fade" id="unlockRequestModal" tabindex="-1" aria-labelledby="unlockRequestModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header"
                            style="background: linear-gradient(135deg, #4e73df, #1cc88a); color: white;">
                            <h5 class="modal-title" id="unlockRequestModalLabel"><i
                                    class="fas fa-unlock me-2"></i>Request Remark Unlock</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="unlockRequestRecordId">
                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <div class="card shadow-sm border-info">
                                        <div class="card-body py-2">
                                            <small class="text-muted d-block">Register Number</small>
                                            <span id="unlockRequestRegNo" class="fw-bold fs-6">-</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="card shadow-sm border-primary">
                                        <div class="card-body py-2">
                                            <small class="text-muted d-block">Student Name</small>
                                            <span id="unlockRequestStudentName" class="fw-bold fs-6">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <label for="unlockRequestReason" class="form-label">Reason for unlock</label>
                            <textarea id="unlockRequestReason" name="reason" class="form-control" rows="4"
                                placeholder="Explain why you need the record unlocked" required></textarea>
                            <div class="form-text">Saved in feedback.</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" id="submitUnlockRequest">Submit Request</button>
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
                            <img src="" id="proofImage" class="img-fluid rounded shadow" alt="File Preview"
                                style="max-height:70vh; display:none;">
                            <div id="altText" class="w-100"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <!-- DataTables core must already be included above this -->

<!-- Buttons extension -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

<!-- JSZip required for excelHtml5 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<!-- Excel export -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

   <script>
    let disciplineDataCache = [];
    let userRole = 'hod';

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
        return d.toLocaleDateString('en-GB');
    }

    function formatDateToDDMMYYYY(dateString) {
        if (!dateString) return '-';
        const s = String(dateString).trim();
        if (s === '---' || s === '0000-00-00' || s === '0000-00-00 00:00:00') return '-';
        if (/^\d{2}-\d{2}-\d{4}$/.test(s)) return s;
        const d = new Date(s);
        if (isNaN(d)) return '-';
        const dd = String(d.getDate()).padStart(2, '0');
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const yyyy = d.getFullYear();
        return `${dd}-${mm}-${yyyy}`;
    }

    function formatTimeToHHMM(timeString) {
        if (!timeString) return '----';
        const t = String(timeString).trim();
        if (!t || t === '-' || t === '---') return '----';
        return t.length >= 5 ? t.substring(0, 5) : t;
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
        $.getJSON('DC_discipline_api.php', {
            action: 'get_dashboard_stats'
        }, function(response) {
            if (response.success) {
                $('#totalStrength').text(response.data.totalStrength);
                $('#todayCount').text(response.data.todayCount);
                $('#percentage').text(response.data.percentage + '%');
                $('#pendingCount').text(response.data.pendingCount || '0');
                const pc = Number(response.data.pendingCount || 0);
                if (pc > 0) {
                    if (window.Swal) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'warning',
                            title: pc + ' Pending Case' + (pc > 1 ? 's' : ''),
                            showConfirmButton: false,
                            timer: 4000,
                            timerProgressBar: true
                        });
                    } else {
                        alert(pc + ' pending case' + (pc > 1 ? 's' : ''));
                    }
                }
            } else {
                console.error('Dashboard data load failed:', response.error);
            }
        });
    }
    fetchDashboardStats();
    //added unlock stack in dashboard
    // Global helper to check unlock status for a record (ensures available before any table rendering)
    window.fetchUnlockStatus = function(recordId){
        if (!recordId) return;
        $.ajax({
            url: 'DC_discipline_api.php',
            method: 'POST',
            dataType: 'json',
            data: {
                action: 'check_unlock_status',
                s_id: recordId
            }
        }).done(function (resp) {
            if (resp && resp.success && resp.pending) {
                const cell = document.getElementById('action-cell-' + recordId);
                if (cell) {
                    cell.innerHTML = '<button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Unlock requested and pending approval."><i class="fas fa-hourglass-half me-1"></i>Requested</button>';
                }
            }
        }).fail(function (xhr) {
            console.warn('Unlock status check failed', xhr && (xhr.responseText || xhr.statusText));
        });
    };

    //hod dashboard

    let CSE_DateStringForTitle = "All Records";

$(document).ready(function () {

  // ✅ Load ALL records by default
  load_cse_table('', '');

  $('#cseSearchBtn').on('click', function (e) {
    e.preventDefault();

    const from = $('#cseFrom').val();
    const to   = $('#cseTo').val();

    load_cse_table(from, to);
  });

 $('#cseDownloadBtn').on('click', function () {

  // DataTable must exist
  if (!$.fn.DataTable.isDataTable('#cse_table')) {
    alert("Table not ready yet!");
    return;
  }

  const dt = $('#cse_table').DataTable();

  // ✅ Correct Buttons API
  if (dt.buttons && dt.buttons('.buttons-excel').any()) {
    dt.buttons('.buttons-excel').trigger();
  } else {
    alert("Excel Buttons not loaded. Please include DataTables Buttons + JSZip files.");
  }
});


});

function CSE_create_datatable(tableid) {
  $(tableid).DataTable({
  destroy: true,   
  searching: true,
    paging: true,
    ordering: true,
    
  });
}

function destroy_datatable(tableid) {
  if ($.fn.DataTable.isDataTable(tableid)) {
    $(tableid).DataTable().destroy();
  }
}

function change_date(entered_date) {
  if (!entered_date) return '';
  const s = entered_date.split('-');
  return `${s[2]}/${s[1]}/${s[0]}`;
}

function formatDateToDDMMYYYY(dateString) {
  if (!dateString || dateString === 'not closed') return dateString;

  let date;
  if (String(dateString).includes('-')) {
    const datePart = String(dateString).split(' ')[0];
    const parts = datePart.split('-');

    if (parts[0].length === 4) date = new Date(dateString);
    else return dateString; // already DD-MM-YYYY
  } else {
    date = new Date(dateString);
  }

  if (isNaN(date.getTime())) return dateString;

  const day = String(date.getDate()).padStart(2, '0');
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const year = date.getFullYear();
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

// ✅ MAIN loader for CSE table
function load_cse_table(from_date, to_date) {

  const hasFrom = !!from_date;
const hasTo   = !!to_date;

if (!hasFrom && !hasTo) {
    CSE_DateStringForTitle = "All Records";
    $('#cse-entries-date').html("(<u>All Time Records</u>)");
    $('#cse-entries-end-date').empty();
} else {
    CSE_DateStringForTitle = `${formatDateToDDMMYYYY(from_date)} - ${formatDateToDDMMYYYY(to_date) || ''}`;
    $('#cse-entries-date').html("(<u>" + change_date(from_date) + "</u>)");

    if (hasTo && to_date !== from_date) {
        $('#cse-entries-end-date').html(" To (<u>" + change_date(to_date) + "</u>)");
    } else {
        $('#cse-entries-end-date').empty();
    }
}


  // ✅ Destroy old DT + clear body
  destroy_datatable('#cse_table');
  $('#cse_body').empty();

  $.ajax({
    url: "DC_discipline_api.php",
    type: "POST",
    dataType: "json",
    data: {
      action: "read-daywise-table",   // or create a new action if you want ONLY CSE from backend
      date: from_date,
      end_date: to_date,
      dept: "CSE"                     // ✅ IMPORTANT: backend should filter by dept using this
    },
    success: function (response) {
      const data = response.data || [];

      let sno = 1;
      for (let i = 0; i < data.length; i++) {
        const stu = data[i];

        let reasonCell = `${stu.issue_name || ''}`;

        // Time-based details
        const isTimeBased = (stu.remarks != null && stu.t_id != null);
        if (isTimeBased) {
          reasonCell += `<br><strong>Time:</strong> ${stu.timing_name || ''} <br><strong>Place:</strong> ${stu.remarks || ''}`;
        }

        // Occurrence highlight
        let row_class = '';
        if (Number(stu.occurrence) > 6) row_class = 'table-danger';

        const row = `
          <tr class="${row_class}">
            <td>${sno++}</td>
            <td style="text-align:left;">${stu.sreg_no || ''}</td>
            <td style="text-align:left;">${stu.s_name || ''}</td>
            <td style="text-align:center;">${stu.dept || ''}</td>
            <td style="text-align:center;">${stu.year || ''}</td>
            <td>${formatDateToDDMMYYYY(stu.entry_date)}</td>
            <td>${formatTimeToHHMM(stu.entry_time)}</td>
            <td>${reasonCell}</td>
            <td style="text-align:center;">${stu.occurrence || 0}</td>
            <td>${stu.status || ''}</td>
            <td>${stu.status && String(stu.status).toLowerCase() === 'closed' && stu.close_date ? formatDateToDDMMYYYY(stu.close_date) : '-'}</td>
            <td>${stu.status && String(stu.status).toLowerCase() === 'closed' && stu.action_taken ? stu.action_taken : '-'}</td>
            <td>${stu.entered_by ? stu.entered_by : 'not implemented yet'}</td>
          </tr>
        `;
        $('#cse_body').append(row);
      }

      // ✅ Create DataTable again
      CSE_create_datatable('#cse_table');
    },
    error: function (xhr, status, error) {
      console.log("CSE table error ❌", status, error);
      console.log(xhr.responseText);
    }
  });
}

//hod dashboard backend ends here

    function loadSuspensionData() {
        $.ajax({
            url: 'DC_discipline_api.php',
            type: 'GET',
            data: {
                action: 'get_suspension_data'
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const tbody = $('#suspensionTable tbody');
                    tbody.empty();
                    response.data.forEach((row, index) => {
                        // Normalize file URL similar to discipline tab
                        let fileUrl = '';
                        const raw = (row.file_upload || row.file || '').toString().trim();
                        if (raw) {
                            if (raw.startsWith('http') || raw.startsWith('/') || raw
                                .startsWith('discipline/high_alerts/')) {
                                fileUrl = raw;
                            } else {
                                fileUrl = 'discipline/high_alerts/' + raw;
                            }
                        }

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
                        <td>
                            ${fileUrl && fileUrl !== 'null' && fileUrl !== 'undefined' && fileUrl !== 'N/A' ?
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
                                </span>`
                                    : '<span class="text-muted">-</span>'}
                        </td>
                    </tr>`);
                    });
                    window.suspensionTable = $('#suspensionTable').DataTable({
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

                    // Recompute and show sequential Sl.no when table is searched/ordered/paged
                    window.suspensionTable.on('order.dt search.dt draw.dt', function() {
                        window.suspensionTable.column(0, {
                            search: 'applied',
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }).draw();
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
    function generateExcel(disciplineTable) {
        try {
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

            const tableNode = (disciplineTable && typeof disciplineTable.table === 'function') ?
                disciplineTable.table().node() : document.getElementById('dishod');

            const headerRow = Array.from(tableNode.querySelectorAll('thead th')).map(th => th.innerText.trim());

            const dataRows = [];
            let serialNo = 0;

            disciplineTable.rows({
                search: 'applied'
            }).every(function(rowIdx) {
                serialNo++;
                const rowData = [serialNo]; // S.No as number

                $(this.node()).find('td').each(function(index) {
                    if (index === 0) return; // Skip original S.No column

                    const $cell = $(this);
                    let cellText = '';

                    if ($cell.find('a').length) {
                        cellText = 'Yes';
                    } else {
                        cellText = $cell.text().trim();
                    }

                    rowData.push(cellText);
                });

                dataRows.push(rowData);
            });

            if (dataRows.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Data Found',
                    text: '⚠ No records available for export.'
                });
                return;
            }

            const formatDate = (dateStr) => {
                if (!dateStr) return '';
                const d = new Date(dateStr);
                return `${String(d.getDate()).padStart(2, '0')}-${String(d.getMonth() + 1).padStart(2, '0')}-${d.getFullYear()}`;
            };

            // Create workbook and worksheet using SheetJS (XLSX)
            const wb = XLSX.utils.book_new();

            // Prepare data with title and headers
            const exportData = [
                [`Discipline Report (${formatDate(fromDate)} - ${formatDate(toDate)})`],
                [], // Empty row
                headerRow,
                ...dataRows
            ];

            const ws = XLSX.utils.aoa_to_sheet(exportData);

            // Set column widths
            const occurrenceIdx = headerRow.findIndex(h => h.toLowerCase() === 'occurrence');
            const reasonIdx = headerRow.findIndex(h => h.toLowerCase().includes('reason'));
            const actionIdx = headerRow.findIndex(h => h.toLowerCase().includes('action'));

            const colWidths = headerRow.map((header, idx) => {
                if (idx === 0) return {
                    wch: 8
                }; // S.No
                if (idx === reasonIdx && reasonIdx !== -1) return {
                    wch: 50
                }; // Reason - widest
                if (idx === actionIdx && actionIdx !== -1) return {
                    wch: 40
                }; // Action Taken
                if (header.toLowerCase().includes('dept')) return {
                    wch: 8
                }; // Dept
                if (header.toLowerCase().includes('year')) return {
                    wch: 8
                }; // Year
                if (header.toLowerCase().includes('register')) return {
                    wch: 15
                }; // Register No
                if (header.toLowerCase().includes('name')) return {
                    wch: 20
                }; // Name
                if (header.toLowerCase().includes('date')) return {
                    wch: 12
                }; // Dates
                if (header.toLowerCase().includes('occurrence')) return {
                    wch: 12
                }; // Occurrence
                if (header.toLowerCase().includes('status')) return {
                    wch: 10
                }; // Status
                if (header.toLowerCase().includes('mentor') || header.toLowerCase().includes('entered'))
                    return {
                        wch: 18
                    }; // Mentor/Entered By
                return {
                    wch: 15
                }; // Default
            });

            ws['!cols'] = colWidths;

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

            // Apply styles
            const range = XLSX.utils.decode_range(ws['!ref']);

            for (let R = range.s.r; R <= range.e.r; ++R) {
                for (let C = range.s.c; C <= range.e.c; ++C) {
                    const cellAddress = XLSX.utils.encode_cell({
                        r: R,
                        c: C
                    });
                    if (!ws[cellAddress]) continue;

                    if (!ws[cellAddress].s) ws[cellAddress].s = {};

                    // Title row (row 0)
                    if (R === 0) {
                        ws[cellAddress].s = {
                            font: {
                                bold: true,
                                sz: 14,
                                name: 'Calibri'
                            },
                            alignment: {
                                horizontal: 'center',
                                vertical: 'center'
                            },
                            fill: {
                                fgColor: {
                                    rgb: "FFFFFF"
                                }
                            }
                        };
                    }
                    // Header row (row 2)
                    else if (R === 2) {
                        ws[cellAddress].s = {
                            font: {
                                bold: true,
                                color: {
                                    rgb: "FFFFFF"
                                },
                                sz: 11,
                                name: 'Calibri'
                            },
                            fill: {
                                fgColor: {
                                    rgb: "2874A6"
                                }
                            },
                            alignment: {
                                horizontal: 'center',
                                vertical: 'center',
                                wrapText: true
                            },
                            border: {
                                top: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                bottom: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                left: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                right: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                }
                            }
                        };
                    }
                    // Data rows (row 3 onwards)
                    else if (R > 2) {
                        const rowData = dataRows[R - 3];
                        const occurrence = occurrenceIdx !== -1 ? parseInt(rowData[occurrenceIdx], 10) : 0;
                        const isHighOccurrence = !isNaN(occurrence) && occurrence > 3;

                        ws[cellAddress].s = {
                            font: {
                                name: 'Calibri'
                            },
                            alignment: {
                                vertical: 'top',
                                wrapText: true
                            },
                            border: {
                                top: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                bottom: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                left: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                },
                                right: {
                                    style: 'thin',
                                    color: {
                                        rgb: "000000"
                                    }
                                }
                            }
                        };

                        // Highlight row if occurrence > 6
                        if (isHighOccurrence) {
                            ws[cellAddress].s.fill = {
                                fgColor: {
                                    rgb: "FFCCCC"
                                }
                            };
                        }
                    }
                }
            }

            // Set row heights
            ws['!rows'] = [];
            ws['!rows'][0] = {
                hpt: 25
            }; // Title row
            ws['!rows'][2] = {
                hpt: 30
            }; // Header row

            XLSX.utils.book_append_sheet(wb, ws, "Discipline Report");

            // Generate timestamp for filename
            const tsForFile = () => {
                const now = new Date();
                return `${now.getFullYear()}${String(now.getMonth() + 1).padStart(2, '0')}${String(now.getDate()).padStart(2, '0')}_${String(now.getHours()).padStart(2, '0')}${String(now.getMinutes()).padStart(2, '0')}${String(now.getSeconds()).padStart(2, '0')}`;
            };

            const fileName = `discipline_report_${tsForFile()}.xlsx`;
            XLSX.writeFile(wb, fileName);

            Swal.fire({
                icon: 'success',
                title: 'Report Downloaded',
                text: `✅ ${dataRows.length} Records saved as:\n${fileName}`,
                timer: 2500,
                showConfirmButton: false
            });

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Export Failed',
                text: 'Error generating Excel file. Check console for details.'
            });
            console.error('Excel Export Error:', error);
        }
    }

    // GENERATE PDF FUNCTION
    async function generatePdf(disciplineTable, summaryData) {
        try {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'a4');
            const pageWidth = doc.internal.pageSize.getWidth();
            const margin = 7;
            let y = 11; // Increased initial spacing

            // === Header: left logo, centered text ===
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
            ]);
            // Left logo (MKCE) - larger size
            const leftLogoW = 28; // width in mm
            const leftLogoH = 25; // height in mm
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
            doc.setTextColor(0, 0, 0); // Set color to black
            doc.text("M.Kumarasamy College Of Engineering, Karur-639 113", pageWidth / 2, y + 4, {
                align: "center"
            }); // Increased spacing after logos
            doc.setTextColor(0, 0, 0); // Keep black
            doc.setFont("helvetica", "bold");
            doc.setFontSize(9);
            doc.text("(An Autonomous Institution Affiliated to Anna University, Chennai)",
                pageWidth / 2,
                y + 9, {
                    align: 'center'
                });
            doc.setTextColor(0); // Reset back to black
            doc.setFontSize(9);
            doc.setFont(undefined, 'bold')
            doc.text("Department Discipline Activities", pageWidth / 2, y + 15, {
                align: "center"
            });
            // More spacing between lines
            doc.setFontSize(9);
            doc.setFont(undefined, 'bold');
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            doc.text(
                `Date : ${formatDate(fromDate)} to ${formatDate(toDate)}`,
                pageWidth - 7,
                y + 20, {
                    align: "right"
                }
            );
            // More spacing before date range

            y += 40;

            // === Summary & Bar Chart ===
            var totalStrength = 0;
            try {
                $.ajax({
                    url: 'DC_discipline_api.php',
                    method: 'GET',
                    data: {
                        action: 'get_dashboard_stats'
                    },
                    dataType: 'json',
                    async: false,
                    success: function(resp) {
                        if (resp && resp.success && resp.data) {
                            totalStrength = parseInt(resp.data.totalStrength || 0, 10);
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
                const node = this.node();
                const $cells = $(node).find('td');
                const issueCell = $cells.eq(4);
                let issueText = issueCell.text() || '';
                issueText = issueText.replace(/\n\s+/g, '\n').trim();

                // If a Time range exists in the text, extract it to use as the label
                const timeMatch = issueText.match(
                    /([0-9]{1,2}:[0-9]{2}\s*(?:AM|PM)\s*-\s*[0-9]{1,2}:[0-9]{2}\s*(?:AM|PM))/i);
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
                        backgroundColor: ['#1abc9c', '#2ecc71', '#3498db', '#f39c12', '#e74c3c']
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
            doc.text("Total Department Strength:", margin + 5, textY);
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
                document.body.removeChild(tempCanvas);
            }

            y = boxY + boxHeight + 20;

            // === Table Data ===
            const tableNode = (disciplineTable && typeof disciplineTable.table === 'function') ?
                disciplineTable.table().node() : document.getElementById('dishighauth');

            // Get all headers
            const allHeaders = Array.from(tableNode.querySelectorAll('thead th')).map(th => th.innerText.trim());
            const headers = [allHeaders.map((h, idx) => idx === 0 ? 'S.No' : h)];

            // Find column indices
            const occIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'occurrence');
            const reasonIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'reason');
            const proofIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'proof');
            const statusIdx = headers[0].findIndex(h => h && h.toLowerCase() === 'status');
            const actionTakenIdx = headers[0].findIndex(h => h && (h.toLowerCase() === 'action taken' || h
                .toLowerCase() === 'actiontaken'));

            const body = [];
            let recordCount = 0;

            disciplineTable.rows({
                search: 'applied'
            }).every(function(rowIdx) {
                const $rowNode = $(this.node());
                const $allCells = $rowNode.find('td');
                const rowData = [];
                recordCount++;

                rowData.push(recordCount);

                let statusValue = '';
                if (statusIdx >= 0) {
                    const statusCell = $allCells.eq(statusIdx);
                    statusValue = statusCell.text().trim().toLowerCase();
                }

                $allCells.each(function(index) {
                    if (index === 0) return; // skip original S.No

                    const $cell = $(this);
                    const headerName = allHeaders[index] ? allHeaders[index].toLowerCase() : '';

                    if (headerName === 'action taken' || headerName === 'actiontaken') {
                        const $cellClone = $cell.clone();
                        $cellClone.find('button').remove();
                        $cellClone.find('.btn').remove();
                        $cellClone.find('a.btn').remove();

                        let actionText = $cellClone.text().trim();

                        rowData.push(actionText || '-');
                        return;
                    }

                    if (headerName === 'proof') {
                        if (statusValue === 'closed') {
                            rowData.push('Yes');
                        } else if (statusValue === 'pending') {
                            rowData.push('No');
                        } else {
                            rowData.push($cell.find('a').length ? 'Yes' : 'No');
                        }
                        return;
                    }

                    if (headerName === 'status') {
                        rowData.push($cell.text().trim());
                        return;
                    }

                    if ($cell.find('a').length && headerName !== 'proof') {
                        rowData.push('Yes');
                        return;
                    }

                    // Handle Reason column with proper formatting
                    let cellHtml = $cell.html() || '';
                    let cellText = cellHtml
                        .replace(/<br\s*\/?>/gi, '\n')
                        .replace(/<\/?strong>/gi, '')
                        .replace(/<\/?[^>]+>/g, '')
                        .replace(/&nbsp;/g, ' ');

                    if (headerName === 'reason') {
                        cellText = cellText.replace(/\n{3,}/g, '\n\n');
                    }

                    rowData.push(cellText);
                });

                body.push(rowData);
            });

            // === Render Table ===
            let finalY = y;
            if (!body.length) {
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(12);
                doc.text("No records found for the selected date range.", pageWidth / 2, y, {
                    align: "center"
                });
                finalY = y + 10;
            } else {
                const footerReserve = 18;
                const table = doc.autoTable({
                    startY: y,
                    head: headers,
                    body: body,
                    theme: 'striped',
                    styles: {
                        fontSize: 7,
                        cellPadding: 1,
                        halign: 'center',
                        overflow: 'linebreak',
                        textColor: [0, 0, 0],
                        lineWidth: 0.1,
                        fontStyle: 'bold'
                    },
                    headStyles: {
                        fillColor: [10, 54, 81],
                        textColor: [255, 255, 255],
                        fontStyle: 'bold',
                        halign: 'center'
                    },
                    bodyStyles: {
                        textColor: [0, 0, 0],
                        fontStyle: 'normal'
                    },
                    didParseCell: function(data) {
                        if (data.section === 'body') {
                            // Highlight high occurrence rows
                            if (occIdx >= 0 && data.row && Array.isArray(data.row.raw)) {
                                const val = parseInt(String(data.row.raw[occIdx]).trim(), 10);
                                if (!isNaN(val) && val > 3) {
                                    data.cell.styles.fillColor = [255, 204, 204];
                                }
                            }

                            // Left-align Reason and Action Taken columns
                            if ((reasonIdx >= 0 && data.column && data.column.index === reasonIdx) ||
                                (actionTakenIdx >= 0 && data.column && data.column.index ===
                                    actionTakenIdx)) {
                                data.cell.styles.halign = 'left';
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
            }
            // === Footer: timestamp left + page numbers right on every page ===
            doc.setFont('helvetica', 'italic', 'bold');
            doc.setFontSize(7);
            doc.setTextColor(0); // black color

            // Determine page size helpers
            var computedPageWidth = (typeof pageWidth !== 'undefined') ? pageWidth : (doc.internal && doc.internal
                .pageSize && (doc.internal.pageSize.getWidth ? doc.internal.pageSize.getWidth() : doc.internal
                    .pageSize.width)) || 210;
            var computedPageHeight = (typeof pageHeight !== 'undefined') ? pageHeight : (doc.internal && doc
                .internal.pageSize && (doc.internal.pageSize.getHeight ? doc.internal.pageSize.getHeight() : doc
                    .internal.pageSize.height)) || 297;

            // Get total pages 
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

            var footerY = computedPageHeight - 10;

            //  single timestamp in DD-MM-YYYY hh:mm:ss AM/PM 
            (function() {
                var now = new Date();
                var dd = String(now.getDate()).padStart(2, '0');
                var mm = String(now.getMonth() + 1).padStart(2, '0');
                var yyyy = now.getFullYear();
                var hr = now.getHours();
                var ampm = hr >= 12 ? 'PM' : 'AM';
                hr = hr % 12;
                hr = hr ? hr : 12;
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
                    // Add timestamp on the left for all pages
                    try {
                        doc.setFont('helvetica', 'italic');
                        doc.setFontSize(7);
                        doc.setTextColor(0);
                        // doc.text('Generated on: ' + ts, margin, footerY);
                    } catch (e) {
                        /* ignore */
                    }

                    // Add page numbers in the center for all pages
                    try {
                        doc.setFont('helvetica', 'bold');
                        doc.setFontSize(8);
                        var pageText = 'Page ' + p;
                        doc.text(pageText, computedPageWidth / 2, footerY, {
                            align: 'center'
                        });
                    } catch (e) {
                        /* ignore */
                    }

                    // Add signature lines only on the last page
                    if (p === totalPages) {
                        try {
                            const sigY = computedPageHeight - 20; // Adjusted position for signatures
                            const sigLineY = sigY - 6; // Line above the text with more space
                            const sigMargin = 25;
                            const sigWidth = 55;

                            doc.setFont('helvetica', 'bold');
                            doc.setFontSize(11);

                            // Left: HOD Signature
                            doc.line(sigMargin, sigLineY, sigMargin + sigWidth, sigLineY); // Line above text
                            doc.text("HOD Signature", sigMargin, sigY);

                            // Right: Principal Signature
                            const rightX = computedPageWidth - sigMargin - sigWidth;
                            doc.line(rightX, sigLineY, rightX + sigWidth,
                            sigLineY); // Line above text with more space
                            doc.text("Principal Signature", rightX, sigY);
                        } catch (e) {
                            /* ignore */ }
                    }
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
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        enabled: true,
                        callbacks: {
                            label: function(ctx) {
                                const label = ctx.label || '';
                                const val = ctx.raw;
                                return label ? `${label}: ${val}` : `${val}`;
                            }
                        }
                    },
                    datalabels: {
                        display: false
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
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        callbacks: {
                            label: function(ctx) {
                                const dsLabel = ctx.dataset && ctx.dataset.label ? ctx.dataset.label +
                                    ': ' : '';
                                const val = (ctx.parsed && typeof ctx.parsed.y !== 'undefined') ? ctx.parsed
                                    .y : ctx.formattedValue;
                                return dsLabel + val;
                            }
                        }
                    },
                    datalabels: {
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
        const tbody = $('#dishod tbody');
        tbody.empty();
        let index = 1;
        const pendingCheckIds = [];

        data.forEach(row => {
            // No automatic deadline-based locking; HOD sees plain action/remark text
            let actionCellHtml = '';

            if (parseInt(row.occurrence) > 3 && (!row.action_taken || row.action_taken.trim() === '')) {
                if (row.is_remark_timeout) {
                    actionCellHtml =
                        `<button type='button' class='btn btn-sm btn-outline-primary btn-request-unlock-hod' data-id='${row.s_id}' data-reg-no='${row.sreg_no}' data-s-name='${row.s_name}' title='Request to unlock for remark entry.'><i class='fas fa-unlock me-1'></i>Request Unlock</button>`;
                    pendingCheckIds.push(row.s_id);
                } else {
                    actionCellHtml =
                        `<button type='button' class='btn btn-sm btn-primary open-action-modal' data-id='${row.s_id}' data-reg-no='${row.sreg_no}' data-s-name='${row.s_name}'><i class='fas fa-edit'></i> Remark</button>`;
                }
            } else {
                actionCellHtml = (row.action_taken || '');
            }

            let fileUrl = '';
            if (row.proof) {
                fileUrl = row.proof;
            } else if (row.file_upload) {
                if (typeof row.file_upload === 'string' && (row.file_upload.startsWith(
                            'discipline/normal_records/') ||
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
            const entryTime = formatTimeToHHMM(row.entry_time);
            const rawClose = row.close_date || row.closed_date || row.closeDate || row.closedDate || '';
            let closeDate = (status === 'Closed') ? formatDate(rawClose) : '-';
            if (status === 'Closed' && closeDate === '-') {
                const fallback = row.updated_at || row.modified_at || row.entry_date || '';
                closeDate = formatDate(fallback);
            }

            const occ = parseInt(row.occurrence, 10) || 0;
            const rowClass = occ > 3 ? 'table-danger' : '';
            let reasonCell = row.issue_name || '';
            if (row.reason) {
                reasonCell += `<br><strong>Reason: </strong>${row.reason}`;
            }
            if (row && row.remarks != null && row.timing_name != null) {
                reasonCell += `
        <br><strong>Time: </strong>${row.timing_name}
        <br><strong>Remarks: </strong>${row.remarks}`;
            }
            const tr = `
            <tr class='${rowClass}'>
                <td>${index++}</td>
                <td>${row.sreg_no}</td>
                <td>${row.s_name}</td>
                <td>${row.year}</td>
                <td>${reasonCell}</td>
                <td>${row.occurrence}</td>
                <td id='action-cell-${row.s_id}'>${actionCellHtml}</td>
                <td>${proofLink}</td>
                <td>${row.mentor || '-'}</td>
                <td>${entryDate}</td>
                <td>${entryTime}</td>
                <td>${closeDate}</td>
                <td><span class='badge ${badgeClass}'>${row.status}</span></td>
            </tr>`;

            tbody.append(tr);
        });

        if (window.disciplineTable) disciplineTable.destroy();
        window.disciplineTable = $('#dishod').DataTable({
            pageLength: 10,
            responsive: true
        });
        // Recompute and show sequential Sl.no when table is searched/ordered/paged
        window.disciplineTable.on('order.dt search.dt draw.dt', function() {
            window.disciplineTable.column(0, {
                search: 'applied',
                order: 'applied'
            }).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        if (pendingCheckIds.length) {
            pendingCheckIds.forEach(fetchUnlockStatus);
        }
    }

    $(document).ready(function() {
        loadSuspensionData();

        let exportType = '';
        let dateRangeSearch = null;
        // Format: { from: 'YYYY-MM-DD', to: 'YYYY-MM-DD' }
        let currentDisciplineFilter = null;

        function getNowForDatetimeLocal() {
            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            const hh = String(now.getHours()).padStart(2, '0');
            const mi = String(now.getMinutes()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
        }

        function openUnlockModal(recordId, regNo, sName, scope = 'remark') {
            const normalizedScope = (scope === 'close') ? 'close' : 'remark';
            $('#unlockRecordId').val(recordId || '');
            $('#unlockScope').val(normalizedScope);
            $('#unlockRegNo').text(regNo || '-');
            $('#unlockStudentName').text(sName || '-');
            $('#unlockDatetime').val(getNowForDatetimeLocal());

            const isCloseScope = normalizedScope === 'close';
            const modalTitle = isCloseScope ? '<i class="fas fa-unlock me-2"></i>Re-open Close Window' :
                '<i class="fas fa-unlock me-2"></i>Re-enable Remark';
            $('#unlockModalLabel').html(modalTitle);
            $('#unlockHelperText').text(
                isCloseScope
                    ? 'Close window is now unlocked; department can close the case as needed.'
                    : 'Remark window is now unlocked; mentor can update the remark as needed.'
            );

            const modal = new bootstrap.Modal(document.getElementById('unlockModal'));
            modal.show();
        }

        function setUnlockPendingState(recordId, isPending) {
            if (!recordId) return;
            const cell = document.getElementById('action-cell-' + recordId);
            if (!cell) return;
            if (isPending) {
                cell.innerHTML =
                    '<button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Unlock requested and pending approval."><i class="fas fa-hourglass-half me-1"></i>Requested</button>';
            }
        }

        function fetchUnlockStatus(recordId) {
            if (!recordId) return;
            $.ajax({
                url: 'DC_discipline_api.php',
                method: 'POST',
                dataType: 'json',
                data: {
                    action: 'check_unlock_status',
                    s_id: recordId
                }
            }).done(function (resp) {
                if (resp && resp.success && resp.pending) {
                    setUnlockPendingState(recordId, true);
                }
            }).fail(function (xhr) {
                console.warn('Unlock status check failed', xhr.responseText || xhr.statusText);
            });
        }

        function openUnlockRequestModal(recordId, regNo, sName) {
            $('#unlockRequestRecordId').val(recordId || '');
            $('#unlockRequestRegNo').text(regNo || '-');
            $('#unlockRequestStudentName').text(sName || '-');
            $('#unlockRequestReason').val('');

            const modal = new bootstrap.Modal(document.getElementById('unlockRequestModal'));
            modal.show();
        }

        function refreshUnlockTable() {
            const tbody = $('#unlockTableBody');
            tbody.empty();

            // Deadline-based locking removed: nothing to show in unlock table
            const combined = [];

            if (combined.length === 0) {
                tbody.append(
                    `<tr><td colspan="9" class="text-center text-muted">No locked windows right now.</td></tr>`
                );
                return;
            }

            let idx = 1;
            combined.forEach(item => {
                const entryDate = formatDate(item.entry_date || item.entry_date_raw || '');
                const entryTime = formatTimeToHHMM(item.entry_time || item.entry_time_raw || '');
                const isClose = item.lockScope === 'close';
                const statusBadge = isClose ?
                    `<span class="badge bg-danger">Close Locked</span>` :
                    `<span class="badge bg-warning text-dark">Remark Locked</span>`;
                const actionBtn =
                    `<button type='button' class='btn btn-sm ${isClose ? 'btn-danger' : 'btn-warning'} unlock-timeout-btn' data-scope='${item.lockScope}' data-id='${item.s_id}' data-reg-no='${item.sreg_no}' data-s-name='${item.s_name}'><i class='fas fa-unlock me-1'></i>Unlock</button>`;

                tbody.append(`
                    <tr>
                        <td>${idx++}</td>
                        <td>${item.sreg_no || '-'}</td>
                        <td>${item.s_name || '-'}</td>
                        <td>${item.mentor || '-'}</td>
                        <td>${item.occurrence || '-'}</td>
                        <td>${entryDate}</td>
                        <td>${entryTime}</td>
                        <td>${statusBadge}</td>
                        <td>${actionBtn}</td>
                    </tr>`);
            });
        }

        function loadInitialData() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'GET',
                data: {
                    action: 'get_initial_data'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Store user role from response
                        userRole = response.data.userRole || 'hod';
                        disciplineDataCache = response.data.disciplineData || [];

                        // Count pending cases
                        const pendingCount = disciplineDataCache.filter(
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
                        populateDisciplineTable(disciplineDataCache);
                        refreshUnlockTable();

                        // Charts: only today's entries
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
                            const reason = item.issue_name || 'Unknown';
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
                        if (window.disciplineTable) {
                            window.disciplineTable.summaryData = {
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
            // Show all records by default on page load (don't auto-apply today's filter)
            currentDisciplineFilter = {
                from: '',
                to: ''
            };
            // Hide any active filter info since no date-range is applied
            try { $('#filterInfo').hide(); } catch (e) { /* ignore if element missing */ }
        })();

        function initializeDateRangeFilter() {
            const today = new Date().toISOString().split('T')[0];
            $('#filterFromDate').val(today);
            $('#filterToDate').val(today);
            $('#filterFromDate').attr('max', today);
            $('#filterToDate').attr('max', today);
        }

        initializeDateRangeFilter();

        // Apply filter 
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
                if (settings.nTable.id !== 'dishod') return true;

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

            if (window.disciplineTable) {
                window.disciplineTable.draw();
            }

            const fromStr = formatDate(fromDate);
            const toStr = formatDate(toDate);
            $('#filterInfoText').text(`Showing records from ${fromStr} to ${toStr}`);
            $('#filterInfo').show();
        }

        // Search by Register Number 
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

        function create_report_datatable(tableid) {
            $(tableid).DataTable({
                searching: true,
                paging: true,
                ordering: true,
                destroy: true
            });
        }

        function destroy_report_datatable(tableid) {
            if ($.fn.DataTable.isDataTable(tableid)) {
                $(tableid).DataTable().destroy();
            }
        }

        // Load records after unlock to refresh is_remark_timeout flags
        function loadRecords() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                data: {
                    action: 'get_initial_data'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        console.log(
                            'Records reloaded successfully, is_remark_timeout flags recalculated'
                        );
                        disciplineDataCache = response.data.disciplineData || [];
                        populateDisciplineTable(disciplineDataCache);
                        refreshUnlockTable();
                    } else {
                        console.log('Error in response:', response);
                    }
                },
                error: function(xhr) {
                    console.log('Error reloading records:', xhr.responseText);
                }
            });
        }

        function load_all_records() {
            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'read_all_records'
                },
                success: function(response) {
                    DisplayTable(response.data);
                },
                error: function(xhr) {
                    console.log('Error loading all records:', xhr.responseText);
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
                    DisplayTable(response.data);
                },
                error: function(xhr) {
                    console.log('Error filtering records:', xhr.responseText);
                }
            });
        }

        function DisplayTable(data) {
            let tableid = "#detailsTable";
            let bodyid = "#student_table_body";
            destroy_report_datatable(tableid);
            $(bodyid).empty();

            if (!data || data.length === 0) {
                create_report_datatable(tableid);
                return;
            }

            let sno = 1;
            data.forEach(item => {

                // STATUS COLOR
                let statusRaw = (item.status || '').trim().toLowerCase();
                let statusText = item.status || '-';

                if (statusRaw === 'pending') {
                    statusText = "<span style='color:red; font-weight:700;'>Pending</span>";
                } else if (statusRaw === 'closed') {
                    statusText = "<span style='color:green; font-weight:700;'>Closed</span>";
                }

                // ISSUE + TIME + REMARKS
                let issueDetails = item.issue_name || '-';

                if (item.timing_name || item.remarks) {
                    issueDetails += "<br>";

                    if (item.timing_name) {
                        issueDetails += `<strong>Time:</strong> ${item.timing_name}<br>`;
                    }
                    if (item.remarks) {
                        issueDetails += `<strong>Remarks:</strong> ${item.remarks}`;
                    }
                }

                $(bodyid).append(`
            <tr>
                <td>${sno++}</td>
                <td>${item.s_name || '-'}</td>
                <td>${formatDateToDDMMYYYY(item.entry_date)}</td>
                <td>${formatTimeToHHMM(item.entry_time)}</td>
                <td>${issueDetails}</td>
                 <td>${item.occurrence || '-'}</td>
                <td>${(item.status || '').toLowerCase() === 'closed' && item.close_date ? formatDateToDDMMYYYY(item.close_date) : '-'}</td>
                <td>${item.action_taken || '-'}</td>
                <td>${item.mentor || '-'}</td>
                 <td>${statusText}</td>
            </tr>
        `);
            });

            create_report_datatable(tableid);
        }

        function formatDateToDDMMYYYY(dateString) {
            if (!dateString || dateString === '-') return '-';
            let date = new Date(dateString);
            if (isNaN(date)) return dateString;
            return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
        }
        $(document).on('click', '.open-action-modal', function() {
            const button = $(this);
            const id = button.data('id');
            const regNo = button.data('reg-no');
            const sName = button.data('s-name');

            const occurrence = button.closest('tr').find('td:nth-child(6)').text().trim();

            // Fill modal fields
            $('#recordIdInput').val(id);
            $('#studentId').text(regNo);
            $('#studentName').text(sName);
            $('#occurrenceCount').text(occurrence);
            $('#actionTakenText').val('');

            $('#actionModal').modal('show');
        });

        $(document).on('click', '.btn-request-unlock-hod', function () {
            const button = $(this);
            const recordId = button.data('id');
            const regNo = button.data('reg-no');
            const sName = button.data('s-name');
            if (!recordId) return;
            openUnlockRequestModal(recordId, regNo, sName);
        });

        // === Unlock Timeout Handler (opens modal to set unlock time) ===
        $(document).on('click', '.unlock-timeout-btn', function() {
            const button = $(this);
            const recordId = button.data('id');
            const regNo = button.data('reg-no');
            const sName = button.data('s-name');
            const scope = button.data('scope') || 'remark';
            openUnlockModal(recordId, regNo, sName, scope);
        });

        $('#unlock-tab').on('shown.bs.tab', function() {
            refreshUnlockTable();
        });

        $('#unlockForm').on('submit', function(e) {
            e.preventDefault();
            const recordId = $('#unlockRecordId').val();
            const unlockDatetime = $('#unlockDatetime').val();
            const unlockScope = $('#unlockScope').val() || 'remark';

            if (!recordId || !unlockDatetime) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing details',
                    text: 'Select a date & time to restart the 1-day window.'
                });
                return;
            }

            Swal.fire({
                title: 'Resetting timer...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: 'DC_discipline_api.php',
                method: 'POST',
                data: {
                    action: 'hod_unlock_timeout',
                    record_id: recordId,
                    unlock_date: unlockDatetime,
                    scope: unlockScope
                },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        const modalEl = document.getElementById('unlockModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) {
                            modalInstance.hide();
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Unlocked',
                            text: response.message || 'Timer restarted until this week\'s Saturday.',
                            timer: 2200,
                            showConfirmButton: false
                        });
                        loadInitialData();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Unable to unlock',
                            text: response.message || 'Please try again.'
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Server error',
                        text: 'Error communicating with server'
                    });
                }
            });
        });

        $('#submitUnlockRequest').on('click', function () {
            const recordId = ($('#unlockRequestRecordId').val() || '').trim();
            const reason = ($('#unlockRequestReason').val() || '').trim();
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
                    const reasonEl = document.getElementById('unlockRequestReason');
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
                    action: 'request_unlock_hod',
                    s_id: recordId,
                    scope: 'remark',
                    reason: reason,
                    requested_by: 'hod'
                },
                success: function (resp) {
                    if (resp && resp.success) {
                        setUnlockPendingState(recordId, true);
                        Swal.fire({
                            icon: 'success',
                            title: 'Request sent',
                            text: resp.message || 'Unlock request submitted.'
                        });
                        const modalEl = document.getElementById('unlockRequestModal');
                        const modalInstance = modalEl ? bootstrap.Modal.getInstance(modalEl) : null;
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

                        // Update button to show the action taken text without reload
                        $('#action-cell-' + id).html(actionTaken);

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

        window.downloadRangeAs = function(format) {
            exportType = format;
            $('#downloadBtn').trigger('click');
        };

        $('#dateRangeModal').on('shown.bs.modal', function() {
            $('#dateWarning').hide();
            const todayStr = new Date().toISOString().split('T')[0];
            if (currentDisciplineFilter && currentDisciplineFilter.from) {
                $('#fromDate').val(currentDisciplineFilter.from);
            } else {
                $('#fromDate').val(todayStr);
            }

            if (currentDisciplineFilter && currentDisciplineFilter.to) {
                $('#toDate').val(currentDisciplineFilter.to);
            } else {
                $('#toDate').val(todayStr);
            }
            $('#fromDate').focus();
        });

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

            $('#dateRangeModal').modal('hide');
            $('#dateWarning').hide();

            if (dateRangeSearch) {
                $.fn.dataTable.ext.search.pop();
                dateRangeSearch = null;
            }

            const target = window.exportTarget || 'discipline';
            const dateColumnIndex = (target === 'discipline') ? 9 : 5;

            dateRangeSearch = function(settings, data) {
                const dateStr = data[dateColumnIndex];
                if (!dateStr || dateStr.trim() === '' || dateStr === '-') return false;

                const parts = dateStr.split('/');
                if (parts.length !== 3) return false;

                const d = new Date(parts[2], parts[1] - 1, parts[0]);
                return d >= fromDate && d <= toDate;
            };
            const __existingFilters = $.fn.dataTable.ext.search.slice();
            $.fn.dataTable.ext.search = [];

            $.fn.dataTable.ext.search.push(dateRangeSearch);

            const tableRef = (target === 'suspension') ? window.suspensionTable : window
                .disciplineTable;
            if (tableRef) {
                tableRef.one('draw.dt', function() {

                    setTimeout(() => {

                        let filteredCount = tableRef.rows({
                            search: 'applied'
                        }).count();

                        if (filteredCount === 0) {
                            alert(
                                'No records in selected date range. Download skipped.'
                            );
                        } else {
                            if (exportType === 'excel') {
                                generateExcel(tableRef);
                            } else if (exportType === 'pdf') {
                                generatePdf(tableRef, tableRef.summaryData);
                            }
                        }

                        // Restore original filters
                        if (dateRangeSearch) {
                            $.fn.dataTable.ext.search.pop();
                            dateRangeSearch = null;
                        }

                        $.fn.dataTable.ext.search = __existingFilters;
                        setTimeout(() => tableRef.draw(), 50);

                    }, 150);
                });
                tableRef.draw();
            }
        });

        function showAltText() {
            $('#proofImage').hide();
            $('#altText').show();
        }

        $('#proofModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const fileUrl = button.attr('data-file-url') || '';
            const ext = fileUrl ? fileUrl.split('.').pop().toLowerCase() : '';

            const $modal = $(this);
            const $img = $modal.find('#proofImage');
            const $altText = $modal.find('#altText');
            const $downloadBtn = $modal.find('#haFileDownload');

            $img.hide().off('error');
            $altText.hide().empty();
            $img.attr('src', '');

            $downloadBtn.attr('href', fileUrl);

            if (!fileUrl) {
                $altText.text('No file available.').show();
                $downloadBtn.hide();
                return;
            }

            $downloadBtn.show();

            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'].includes(ext)) {
                $img.attr('src', fileUrl)
                    .on('load', function() {
                        $img.show();
                    })
                    .on('error', function() {
                        $img.hide();
                        $altText.html('Error loading image preview.').show();
                    });
            } else if (ext === 'pdf') {
                $altText.html(`
                                <div class="ratio ratio-16x9">
                                    <iframe src="${fileUrl}" style="width: 100%; height: 70vh;" frameborder="0"></iframe>
                                </div>
                            `).show();
            } else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(ext)) {
                $altText.html(`
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://docs.google.com/viewer?url=${encodeURIComponent(fileUrl)}&embedded=true" 
                                            style="width: 100%; height: 70vh;" frameborder="0"></iframe>
                                </div>
                            `).show();
            } else {
                $altText.html(
                    'Preview not available for this file type.<br>Click the download button to view the file.'
                ).show();
            }
        });

        $('#proofModal').on('hidden.bs.modal', function() {
            $('#proofImage').attr('src', '');
        });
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
    <script>
    async function generateHODPDF(from, to, fileName) {
        const {
            jsPDF
        } = window.jspdf;

        const doc = new jsPDF({
            orientation: "landscape",
            unit: "mm",
            format: "a4"
        });

        const table = document.getElementById("dishod");
        if (!table) return;

        const rows = table.querySelectorAll("tr");

        let data = [];
        let header = [];
        let serialNo = 0;

        const formatDate = d =>
            isNaN(d.getTime()) ? '-' : d.toLocaleDateString('en-GB');

        rows.forEach((row, index) => {
            const cols = row.querySelectorAll("th, td");

            const filteredCols = Array.from(cols).map(td => td.innerText.trim());

            if (index === 0) {
                header = filteredCols;
                return;
            }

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

        const leftLogo = await loadImage("image/mkce_logo2.jpg").catch(() => null);
        if (leftLogo) doc.addImage(leftLogo, "JPEG", 10, 10, 36, 36);

        const pageWidth = doc.internal.pageSize.getWidth();

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(16);
        doc.text(
            'M.Kumarasamy College of Engineering, Karur - 639 113',
            pageWidth / 2,
            20, {
                align: 'center'
            }
        );

        doc.setFontSize(11);
        doc.setFont('helvetica', 'normal');
        doc.text(
            '(An Autonomous Institution Affiliated to Anna University, Chennai)',
            pageWidth / 2,
            28, {
                align: 'center'
            }
        );

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13);
        doc.text(
            'HOD - Discipline Report',
            pageWidth / 2,
            35, {
                align: 'center'
            }
        );

        doc.setFontSize(11);
        doc.text(`Date Range: ${formatDate(from)} - ${formatDate(to)}`, 15, 50);

        doc.line(15, 55, pageWidth - 15, 55);

        doc.autoTable({
            head: [header],
            body: data,
            startY: 60,
            margin: {
                bottom: 20
            },

            styles: {
                fontSize: 9,
                cellPadding: 2,
                halign: 'center',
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
            }
        });

        const totalPages = doc.internal.getNumberOfPages();
        doc.setPage(totalPages);

        const pageHeight = doc.internal.pageSize.getHeight();
        const sigY = pageHeight - 20;
        const sigLineY = sigY - 6; // Line above the text with more space
        const sigMargin = 25;
        const sigWidth = 55;

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(11);

        // Left: HOD Signature
        doc.line(sigMargin, sigLineY, sigMargin + sigWidth, sigLineY); // Line above text
        doc.text("HOD Signature", sigMargin, sigY);

        // Right: Principal Signature
        const rightX = pageWidth - sigMargin - sigWidth;
        doc.line(rightX, sigLineY, rightX + sigWidth, sigLineY); // Line above text with more space
        doc.text('Principal Signature', rightX + sigWidth / 2, sigY + 5, {
            align: 'center'
        });
        doc.save(fileName);

        Swal.fire({
            icon: 'success',
            title: 'PDF Downloaded',
            text: `✅ ${data.length} records saved as:\n${fileName}`,
            timer: 2500,
            showConfirmButton: false
        });
    }

    async function loadImage(src) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = src;
        });
    }
    </script>
    <script>
    // Toggle Sidebar (safe guards to avoid errors when elements are missing)
    (function() {
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('sidebar');
        const body = document.body;
        const mobileOverlay = document.getElementById('mobileOverlay');

        function toggleSidebar() {
            if (window.innerWidth <= 768) {
                if (sidebar) sidebar.classList.toggle('mobile-show');
                if (mobileOverlay) mobileOverlay.classList.toggle('show');
                body.classList.toggle('sidebar-open');
            } else {
                if (sidebar) sidebar.classList.toggle('collapsed');
                body.classList.toggle('sidebar-collapsed');
            }
        }

        if (hamburger) hamburger.addEventListener('click', toggleSidebar);
        if (mobileOverlay) mobileOverlay.addEventListener('click', toggleSidebar);

        // Responsive cleanup on resize
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 768) {
                if (sidebar) sidebar.classList.remove('collapsed');
                if (sidebar) sidebar.classList.remove('mobile-show');
                if (mobileOverlay) mobileOverlay.classList.remove('show');
                body.classList.remove('sidebar-open');
                body.classList.remove('sidebar-collapsed');
            } else {
                if (sidebar) sidebar.style.transform = '';
                if (mobileOverlay) mobileOverlay.classList.remove('show');
                body.classList.remove('sidebar-open');
                // keep body.sidebar-collapsed if user previously set it on desktop
            }
        });
    })();
    </script>
</body>

</html>