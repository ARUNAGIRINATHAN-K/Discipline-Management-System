<?php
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
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-5/bootstrap-5.css" rel="stylesheet">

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
            <div class="tab-content">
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
                                        <label class="form-label"><i class="fas fa-user me-1"></i> Student Roll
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
                                        <label class="form-label"><i class="fas fa-calendar me-1"></i> Date of
                                            Incident</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" id="entry_date" name="entry_date"
                                                required>
                                            <button type="button" class="btn btn-outline-secondary" id="todayDate Btn"
                                                title="Set today">Today</button>
                                        </div>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function () {
                                            const entryDate = document.getElementById('entry_date');
                                            const today = new Date().toISOString().split('T')[
                                                0]; // e.g., "2025-10-19"
                                            // Prevent selecting future dates
                                            entryDate.setAttribute('max', today);

                                            // Set the date input to today when the button is clicked
                                            const todayBtn = document.getElementById('todayDate Btn');
                                            if (todayBtn) {
                                                todayBtn.addEventListener('click', function () {
                                                    entryDate.value = today;
                                                    // trigger input event in case any listeners are attached
                                                    entryDate.dispatchEvent(new Event('input', {
                                                        bubbles: true
                                                    }));
                                                });
                                            }
                                        });
                                    </script>


                                    <!-- Type of Issue -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label mb-0"><i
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
                                            <label class="form-label"><i class="fas fa-clock me-1"></i> Select
                                                Timing</label>
                                            <select class="form-select" id="issue_time" name="issue_time" required>
                                                <option value="">Select timing</option>
                                            </select>
                                        </div>

                                        <!-- Reason Input -->
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-comment me-1"></i> Reason</label>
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

                    <script>
                        $(document).ready(function () {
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
                                }).done(function (resp) {
                                    if (!resp || resp.success === false || !Array.isArray(resp.data)) {
                                        console.error('Failed to load issues', resp);
                                        return;
                                    }
                                    console.log("✅ Issues loaded successfully");
                                    var options = [
                                        '<option value="">Select issue type</option>'
                                    ];
                                    resp.data.forEach(function (item) {
                                        console.log("✅ Issue:", item.issue_name);
                                        options.push('<option value="' + item.i_id + '">' + item.issue_name + '</option>');
                                    });
                                    $('#issue_id').html(options.join(''));
                                }).fail(function (jqxhr, textStatus, errorThrown) {
                                    console.error('Issue list request failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                    console.error('Response body:', jqxhr.responseText);
                                });
                            }

                            // Fetch student details
                            $('#checkStudent').click(function () {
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
                                    success: function (response) {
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
                                }).fail(function (jqxhr, textStatus, errorThrown) {
                                    console.error('Fetch student request failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                    console.error('Response body:', jqxhr.responseText);
                                    Swal.fire('Error', 'Failed to fetch student. See console for details.', 'error');
                                });
                            });

                            // Submit form + studentData together
                            $('#disciplineForm').submit(function (e) {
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
                                var formData = $(this).serializeArray().filter(function (item) {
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
                                    formData = formData.filter(function (item) {
                                        return item.name !== 'issue_time' && item.name !== 'remarks';
                                    });

                                    // DO NOT add any remarks for non-time-based issues
                                    // This will make remarks = null in PHP
                                }

                                // Add student data and action
                                $.each(studentData, function (key, value) {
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
                                    success: function (resp) {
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
                                    error: function (jqxhr, textStatus, errorThrown) {
                                        console.error('Submit form failed', jqxhr.status, jqxhr.statusText, textStatus, errorThrown);
                                        console.error('Response body:', jqxhr.responseText);
                                        Swal.fire('Error saving record', (jqxhr.responseText || 'Server error'), 'error');
                                    }
                                });
                            });

                            // Time-based issue functionality for "Timebased" option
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
                                    success: function (response) {
                                        console.log('Timings response:', response);

                                        if (response.success && response.data) {
                                            console.log('Timings data:', response.data);
                                            var options = '<option value="">Select timing</option>';
                                            response.data.forEach(function (timing) {
                                                // Using 't_id' as the value and 'timing_name' as the display text
                                                options += '<option value="' + timing.t_id + '">' + timing.timing_name + '</option>';
                                            });
                                            $('#issue_time').html(options);
                                        } else {
                                            console.error('Failed to load timings:', response.message);
                                            $('#issue_time').html('<option value="">No timings available</option>');
                                        }
                                    },
                                    error: function (jqxhr, textStatus, errorThrown) {
                                        console.error('Error loading timings:', errorThrown);
                                        console.error('Status:', textStatus);
                                        console.error('Response:', jqxhr.responseText);
                                        $('#issue_time').html('<option value="">Error loading timings</option>');
                                    }
                                });
                            }
                        });
                    </script>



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