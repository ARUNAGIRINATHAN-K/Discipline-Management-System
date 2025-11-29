<?php
/**
 * Student Discipline Records Display
 * 
 * This page displays discipline records for a specific student registration number.
 * 
 * How to use:
 * 1. Set the registration number in $default_sreg_no variable below
 * 2. The page will automatically fetch and display all discipline records for that student
 * 3. Records are displayed in a sortable, searchable DataTable
 * 
 * To change the student:
 * - Simply update the $default_sreg_no value with any valid registration number from your database
 * 
 * Example: $default_sreg_no = '927623BCS001';
 */

// Set default registration number here
// Change this to any registration number you want to display
$default_sreg_no = '927623BCS001'; // Example: Replace with actual registration number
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
        <div class="container-fluid" id="content-area-main">
            <div class="breadcrumb-area custom-gradient mb-4 p-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Discipline</li>
                    </ol>
                </nav>
            </div>

            <div class="container-fluid  mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="detailsTable2"
                                class="display table table-hover table-bordered table-striped w-100 text-center align-middle">
                                <thead class="gradient-header">
                                    <tr>
                                        <th>S.No</th>
                                        <th>Name</th>
                                        <th>Entry Date</th>
                                        <th>Issue</th>
                                        <th>Status</th>
                                        <th>Close Date</th>
                                        <th>Action Taken</th>
                                        <th>Mentor</th>
                                        <th>Occurrence</th>
                                    </tr>
                                </thead>
                                <tbody id="student_table_body2">
                                    <!-- Data loads dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
    </div>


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
    (function () {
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
    $(document).on('click', '#DC-tabs-anchortag', function (e) {
        e.preventDefault();

        $('#DC_dashboard_section').hide();
        $('#DC_tabs_section').show();

        console.log("Showing tabs Section , Hiding Dashboard !! 📌📜");
        // $('#content-area-main').load('DC_tabs.php');
        // console.log("Delegated: Loading Dashboard.");

    });
    // navigate to dashboard back

    $(document).on('click', '#Go-back-DC-Dashboard-anchortag', function (e) {
        e.preventDefault();

        $('#DC_dashboard_section').show();
        $('#DC_tabs_section').hide();
        console.log("Hiding tabs Section , showing Dashboard !! 📌📄");

        //  e.preventDefault();
        // $('#content-area-main').load('DC_dashboard.php');
        //console.log("Delegated: Loading Tabs Page.");

    });
</script>


<script>
    $(document).ready(function () {
        const sregNo = '<?php echo $default_sreg_no; ?>';
        fetchFilteredRecords(sregNo);
    });

    function fetchFilteredRecords(sregNo) {
        $.ajax({
            url: 'DC_discipline_api.php',
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'fetch_by_sreg',
                sreg_no: sregNo
            },
            success: function (response) {
                DisplayTable(response.data || []);
            },
            error: function (xhr) {
                console.error('Error loading data:', xhr.responseText);
                $('#student_table_body2').html(
                    '<tr><td colspan="9" class="text-danger">Error loading data</td></tr>'
                );
            }
        });
    }

    function DisplayTable(data) {
        const tableId = '#detailsTable2';
        const bodyId = '#student_table_body2';

        if ($.fn.DataTable.isDataTable(tableId)) {
            $(tableId).DataTable().destroy();
        }
        $(bodyId).empty();

        data.forEach((item, index) => {
            $(bodyId).append(`
        <tr>
          <td>${index + 1}</td>
          <td>${item.s_name || '-'}<\/td>
          <td>${formatDateToDDMMYYYY(item.entry_date)}<\/td>
          <td>${item.issue}<\/td>
          <td>${item.status}<\/td>
          <td>${formatDateToDDMMYYYY(item.close_date)}<\/td>
          <td>${item.action_taken}<\/td>
          <td>${item.mentor}<\/td>
          <td>${item.occurrence}<\/td>
        <\/tr>
            `);
        });

        // Explicitly define 9 columns to match the table <thead> so DataTables
        // doesn't complain about mismatched column counts (tn/18).
        $(tableId).DataTable({
            // Nine column definitions corresponding to the <th> entries above
            columns: [{
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            },
            {
                defaultContent: '-'
            }
            ],
            searching: true,
            paging: true,
            ordering: true,
            lengthChange: false,
            autoWidth: false,
            language: {
                emptyTable: "No records found."
            }
        });
    }

    // Format date as DD-MM-YYYY
    function formatDateToDDMMYYYY(dateString) {
        if (!dateString || dateString === '-') return '-';
        let date = new Date(dateString);
        if (isNaN(date)) return dateString;
        return `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${date.getFullYear()}`;
    }
</script>