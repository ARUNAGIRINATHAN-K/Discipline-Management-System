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


        td {
            text-align: left;
            font-size: 0.9em;
            vertical-align: middle;
            /* For vertical alignment */
        }

        /* Increase Issue column width and allow wrapping for long content */
        #Currentday_dprec_table td:nth-child(7) {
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
        #report_detailsTable td:nth-child(7),
        #report_detailsTable th:nth-child(7) {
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



        /* Basic Admin Actions Container */
        .admin-actions {
            display: flex;
            gap: 20px;
            margin-top: 50px;
            justify-content: center;
        }

        /* Base Button Style */
        .action-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .action-btn i {
            margin-right: 8px;
        }

        /* Reset Button (often primary/danger action) */
        .reset-btn {
            background-color: #e74c3c;
            /* Red */
        }

        .reset-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        /* Revoke Button (often secondary/caution action) */
        .revoke-btn {
            background-color: #f39c12;
            /* Orange */
        }

        .revoke-btn:hover {
            background-color: #d35400;
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }

        /* Message Display */
        #message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: green;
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

        <!-- Breadcrumb -->
        <div class="breadcrumb-area custom-gradient">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#">admin</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Discipline-Management</li>
                </ol>
            </nav>

        </div>



        <div class="admin-actions">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8 col-md-10 mx-auto">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <form id="adminFilterForm" class="row g-3" onsubmit="return false;">
                                    <h5 class="card-title mb-1">Filter Records</h5>
                                    <p class="small text-muted mb-3">Choose one or more filters; actions apply only to selected filters.</p>

                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Department <span class="small text-muted ms-1" id="filterDepartmentHelp"></span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" id="filterDepartmentBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span id="filterDepartmentLabel">Select Department</span>
                                                <span class="badge bg-secondary float-end" id="countDepartment">0</span>
                                            </button>
                                            <div id="filterDepartmentMenu" class="dropdown-menu p-2" aria-labelledby="filterDepartmentBtn" style="max-height:260px;overflow:auto;min-width:220px;">
                                                <!-- department items inserted here -->
                                                <div class="dropdown-divider"></div>
                                                <div class="d-flex justify-content-between px-2">
                                                    <button type="button" class="btn btn-sm btn-link p-0 select-all" data-target="department">Select All</button>
                                                    <button type="button" class="btn btn-sm btn-link p-0 clear-list" data-target="department">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Batch <span class="small text-muted ms-1" id="filterBatchHelp"></span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" id="filterBatchBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span id="filterBatchLabel">Select Batch</span>
                                                <span class="badge bg-secondary float-end" id="countBatch">0</span>
                                            </button>
                                            <div id="filterBatchMenu" class="dropdown-menu p-2" aria-labelledby="filterBatchBtn" style="max-height:260px;overflow:auto;min-width:220px;">
                                                <!-- batch items inserted here -->
                                                <div class="dropdown-divider"></div>
                                                <div class="d-flex justify-content-between px-2">
                                                    <button type="button" class="btn btn-sm btn-link p-0 select-all" data-target="batch">Select All</button>
                                                    <button type="button" class="btn btn-sm btn-link p-0 clear-list" data-target="batch">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Academic Year <span class="small text-muted ms-1" id="filterAcademicYearHelp"></span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" id="filterAcademicYearBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span id="filterAcademicYearLabel">Select Academic Year</span>
                                                <span class="badge bg-secondary float-end" id="countAcademicYear">0</span>
                                            </button>
                                            <div id="filterAcademicYearMenu" class="dropdown-menu p-2" aria-labelledby="filterAcademicYearBtn" style="max-height:260px;overflow:auto;min-width:220px;">
                                                <!-- academic year items inserted here -->
                                                <div class="dropdown-divider"></div>
                                                <div class="d-flex justify-content-between px-2">
                                                    <button type="button" class="btn btn-sm btn-link p-0 select-all" data-target="academic_year">Select All</button>
                                                    <button type="button" class="btn btn-sm btn-link p-0 clear-list" data-target="academic_year">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-lg-6">
                                        <label class="form-label">Semester (Odd/Even) <span class="small text-muted ms-1" id="filterSemHelp"></span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" id="filterSemBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span id="filterSemLabel">Select Semester</span>
                                                <span class="badge bg-secondary float-end" id="countSem">0</span>
                                            </button>
                                            <div id="filterSemMenu" class="dropdown-menu p-2" aria-labelledby="filterSemBtn" style="max-height:180px;overflow:auto;min-width:180px;">
                                                <div class="form-check">
                                                    <input class="form-check-input filter-sem-item" type="checkbox" value="odd" id="sem_odd">
                                                    <label class="form-check-label">Odd</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input filter-sem-item" type="checkbox" value="even" id="sem_even">
                                                    <label class="form-check-label">Even</label>
                                                </div>
                                                <div class="dropdown-divider"></div>
                                                <div class="d-flex justify-content-between px-2">
                                                    <button type="button" class="btn btn-sm btn-link p-0 select-all" data-target="sem">Select All</button>
                                                    <button type="button" class="btn btn-sm btn-link p-0 clear-list" data-target="sem">Clear</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 text-center mt-3">
                                        <button id="resetButton" class="btn btn-danger me-2" type="button">
                                            <i class="fas fa-redo-alt"></i> Apply Reset
                                        </button>
                                        <button id="revokeButton" class="btn btn-warning me-2" type="button">
                                            <i class="fas fa-undo-alt"></i> Apply Revoke
                                        </button>
                                        <button id="clearAllFilters" class="btn btn-outline-primary" type="button" title="Clear all selected filters">
                                            <i class="fas fa-broom"></i> Clear All Filters
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div id="message" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>






    <!-- Footer -->
    <?php include 'footer.php'; ?>


</body>

</html>
<script>
    $(document).ready(function () {

        // Attach click handler to the Reset button
        $('#resetButton').on('click', function () {
            if (confirm("Are you sure you want to RESET statuses for selected filters?")) {
                performAjaxAction('reset-data');
            }
        });

        // Attach click handler to the Revoke button
        $('#revokeButton').on('click', function () {
            if (confirm("Are you sure you want to REVOKE/ROLLBACK for selected filters?")) {
                performAjaxAction('revoke-data');
            }
        });

        // Load dropdown options for the filters (menus)
        loadFilterOptions();

        // Clear all filters button
        $('#clearAllFilters').on('click', function () {
            $('#filterDepartmentMenu input.filter-department-item').prop('checked', false);
            $('#filterBatchMenu input.filter-batch-item').prop('checked', false);
            $('#filterAcademicYearMenu input.filter-academic-item').prop('checked', false);
            $('#filterSemMenu input.filter-sem-item').prop('checked', false);
            updateCounts();
            $('#message').html('All filters cleared');
        });

        /**
         * Performs the AJAX call to the backend.
         * @param {string} action The action to send (e.g., 'reset-data', 'revoke-data').
         */
        function performAjaxAction(action, targetFilter = null) {
            // Build filters payload from selects
            const filters = getSelectedFilters();

            // If a specific targetFilter is provided, narrow filters to that one
            let payloadFilters = {};
            if (targetFilter) {
                // Map sem alias
                const map = { 'sem': 'sem', 'department': 'department', 'batch': 'batch', 'academic_year': 'academic_year' };
                if (map[targetFilter]) {
                    payloadFilters[map[targetFilter]] = filters[map[targetFilter]] || [];
                }
            } else {
                payloadFilters = filters;
            }

            // Build simple validation: require at least one filter selected
            const hasAny = (payloadFilters.department && payloadFilters.department.length) || (payloadFilters.batch && payloadFilters.batch.length) || (payloadFilters.academic_year && payloadFilters.academic_year.length) || (payloadFilters.sem && payloadFilters.sem.length);
            if (!hasAny) {
                alert('Please select at least one filter before performing this action.');
                return;
            }

            // Simple visual feedback during process
            $('#message').html('Processing action: ' + action + '...');
            // disable buttons to prevent double submits
            $('#resetButton, #revokeButton').prop('disabled', true).addClass('disabled');
            console.log('Payload filters:', payloadFilters);

            $.ajax({
                url: 'DC_discipline_api.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: action,
                    filters: JSON.stringify(payloadFilters)
                },
                success: function (response) {
                    // prefer boolean success flag if present
                    if (response && typeof response === 'object') {
                        if (response.success === false) {
                            $('#message').html('<span style="color: red;">' + (response.message || 'Operation failed') + '</span>');
                        } else {
                            $('#message').html((response && response.message) ? response.message : 'Operation Successful');
                        }
                    } else {
                        $('#message').html((response && response.message) ? response.message : 'Operation Successful');
                    }
                },
                error: function (xhr, status, error) {
                    let msg = error || status || 'Unknown error';
                    try {
                        const json = JSON.parse(xhr.responseText || '{}');
                        if (json && json.message) msg = json.message;
                    } catch (e) {
                        // ignore
                    }
                    $('#message').html('<span style="color: red;">ERROR: ' + msg + '</span>');
                    console.error('AJAX Error: ', status, error, xhr.responseText);
                },
                complete: function () {
                    // re-enable buttons
                    $('#resetButton, #revokeButton').prop('disabled', false).removeClass('disabled');
                }
            });
        }

        function getSelectedFilters() {
            const departments = $('#filterDepartmentMenu input.filter-department-item:checked').map(function () { return $(this).val(); }).get();
            const batches = $('#filterBatchMenu input.filter-batch-item:checked').map(function () { return $(this).val(); }).get();
            const academicYears = $('#filterAcademicYearMenu input.filter-academic-item:checked').map(function () { return $(this).val(); }).get();
            const sems = $('#filterSemMenu input.filter-sem-item:checked').map(function () { return $(this).val(); }).get();
            return {
                department: departments,
                batch: batches,
                academic_year: academicYears,
                sem: sems
            };
        }

        function escapeHtml(unsafe) {
            return String(unsafe).replace(/[&<>"'`]/g, function (s) {
                return ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                    '`': '&#96;'
                })[s];
            });
        }

        function updateCounts() {
            $('#countDepartment').text($('#filterDepartmentMenu input.filter-department-item:checked').length);
            $('#countBatch').text($('#filterBatchMenu input.filter-batch-item:checked').length);
            $('#countAcademicYear').text($('#filterAcademicYearMenu input.filter-academic-item:checked').length);
            $('#countSem').text($('#filterSemMenu input.filter-sem-item:checked').length);
            updateLabels();
        }

        function updateLabels() {
            function labelFor(menuSelector, btnLabelSelector, defaultText) {
                const checked = $(menuSelector + ' input:checked');
                if (checked.length === 0) {
                    $(btnLabelSelector).text(defaultText);
                    return;
                }
                // gather up to two labels
                const arr = [];
                checked.each(function (i) {
                    if (i < 2) {
                        const txt = $(this).next('label').text() || $(this).parent().text() || $(this).val();
                        arr.push($.trim(txt));
                    }
                });
                const suffix = (checked.length > 2) ? ' +' + (checked.length - 2) : '';
                $(btnLabelSelector).text(arr.join(', ') + suffix);
            }

            labelFor('#filterDepartmentMenu', '#filterDepartmentLabel', 'Select Department');
            labelFor('#filterBatchMenu', '#filterBatchLabel', 'Select Batch');
            labelFor('#filterAcademicYearMenu', '#filterAcademicYearLabel', 'Select Academic Year');
            labelFor('#filterSemMenu', '#filterSemLabel', 'Select Semester');
        }

        // Delegated change handler for any filter checkbox
        $(document).on('change', '#filterDepartmentMenu input.filter-department-item, #filterBatchMenu input.filter-batch-item, #filterAcademicYearMenu input.filter-academic-item, #filterSemMenu input.filter-sem-item', function () {
            updateCounts();
        });

        // Select All / Clear controls
        $(document).on('click', '.select-all', function (e) {
            e.preventDefault();
            const target = $(this).data('target');
            if (target === 'department') $('#filterDepartmentMenu input.filter-department-item').prop('checked', true);
            if (target === 'batch') $('#filterBatchMenu input.filter-batch-item').prop('checked', true);
            if (target === 'academic_year') $('#filterAcademicYearMenu input.filter-academic-item').prop('checked', true);
            if (target === 'sem') $('#filterSemMenu input.filter-sem-item').prop('checked', true);
            updateCounts();
        });
        $(document).on('click', '.clear-list', function (e) {
            e.preventDefault();
            const target = $(this).data('target');
            if (target === 'department') $('#filterDepartmentMenu input.filter-department-item').prop('checked', false);
            if (target === 'batch') $('#filterBatchMenu input.filter-batch-item').prop('checked', false);
            if (target === 'academic_year') $('#filterAcademicYearMenu input.filter-academic-item').prop('checked', false);
            if (target === 'sem') $('#filterSemMenu input.filter-sem-item').prop('checked', false);
            updateCounts();
        });

        function loadFilterOptions() {
            // Departments
            $.post('DC_discipline_api.php', { action: 'get_department_dropdown_options' }, function (res) {
                if (res && res.success && res.data) {
                    const menu = $('#filterDepartmentMenu');
                    let itemsHtml = '';
                    res.data.forEach(function (d, i) {
                        const val = escapeHtml(d.value || d.dept || d.text || '');
                        const txt = escapeHtml(d.text || d.dept || d.value || '');
                        itemsHtml += '<div class="form-check"><input class="form-check-input filter-department-item" type="checkbox" value="' + val + '" id="dept_' + i + '"><label class="form-check-label" for="dept_' + i + '">' + txt + '</label></div>';
                    });
                    // insert items before the divider
                    menu.find('.dropdown-divider').first().before(itemsHtml);
                    updateCounts();
                }
            }, 'json');

            // Batch
            $.post('DC_discipline_api.php', { action: 'year_dropdown_admin' }, function (res) {
                if (res && res.success && res.data) {
                    const menu = $('#filterBatchMenu');
                    let itemsHtml = '';
                    res.data.forEach(function (d, i) {
                        const val = escapeHtml(d.value || d.year || d.text || '');
                        const txt = escapeHtml(d.text || d.year || d.value || '');
                        itemsHtml += '<div class="form-check"><input class="form-check-input filter-batch-item" type="checkbox" value="' + val + '" id="batch_' + i + '"><label class="form-check-label" for="batch_' + i + '">' + txt + '</label></div>';
                    });
                    menu.find('.dropdown-divider').first().before(itemsHtml);
                    updateCounts();
                }
            }, 'json');

            // Academic Year
            $.post('DC_discipline_api.php', { action: 'get_academicYear_dropdown_options' }, function (res) {
                if (res && res.success && res.data) {
                    const menu = $('#filterAcademicYearMenu');
                    let itemsHtml = '';
                    res.data.forEach(function (d, i) {
                        const val = escapeHtml(d.value || d.academic_year || d.text || '');
                        const txt = escapeHtml(d.text || d.academic_year || d.value || '');
                        itemsHtml += '<div class="form-check"><input class="form-check-input filter-academic-item" type="checkbox" value="' + val + '" id="ay_' + i + '"><label class="form-check-label" for="ay_' + i + '">' + txt + '</label></div>';
                    });
                    menu.find('.dropdown-divider').first().before(itemsHtml);
                    updateCounts();
                }
            }, 'json');

            // Sem is static (odd/even) -- counts will update via change handlers
        }
    });
</script>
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
</script>