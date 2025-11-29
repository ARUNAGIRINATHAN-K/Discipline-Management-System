<style>
    /* Sidebar Styles */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: var(--dark-bg);
        transition: var(--transition);
        z-index: 1000;
        overflow-y: auto;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        background-image: url('image/pattern_h.png');
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    /* When body.sidebar-collapsed icons alone visible */
    body.sidebar-collapsed .sidebar {
        transform: none;
        width: var(--sidebar-collapsed-width) !important;
        visibility: visible;
        pointer-events: auto;
        transition: width 0.25s ease;
        overflow: hidden;
    }

    /* mobile-show class slides sidebar into view on small screens (CSS transition handled in your existing responsive rules) */
    .sidebar.mobile-show {
        transform: translateX(0);
        /* ensure your responsive CSS for .mobile-show is present in style.css */
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .sidebar .logo {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
        color: white;
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar .logo img {
        max-height: 90px;
        width: auto;
    }

    .sidebar .s_logo {
        display: none;
    }

    .sidebar.collapsed .logo img {
        display: none;
    }

    .sidebar.collapsed .logo .s_logo {
        display: flex;
        max-height: 50px;
        width: auto;
        align-items: center;
        justify-content: center;
    }

    .sidebar .menu {
        padding: 10px;
    }

    .menu-item {
        padding: 12px 15px;
        color: rgba(255, 255, 255, 0.7);
        display: flex;
        align-items: center;
        cursor: pointer;
        border-radius: 5px;
        margin: 4px 0;
        transition: all 0.3s ease;
        position: relative;
        text-decoration: none;
    }

    .menu-item:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .menu-item i {
        min-width: 30px;
        font-size: 18px;
    }

    .menu-item span {
        margin-left: 10px;
        transition: all 0.3s ease;
        flex-grow: 1;
    }

    .menu-item.active {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        font-weight: bold;
    }

    .menu-item.active i {
        color: white;
    }

    .has-submenu::after {
        content: '\f107';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-left: 10px;
        transition: transform 0.3s ease;
    }

    .has-submenu::after {
        content: '\f107';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-left: 10px;
        transition: transform 0.3s ease;
    }

    .has-submenu.active::after {
        transform: rotate(180deg);
    }

    .sidebar.collapsed .menu-item span,
    .sidebar.collapsed .has-submenu::after {
        display: none;
    }

    .submenu {
        margin-left: 30px;
        display: none;
        transition: all 0.3s ease;
    }

    .submenu.active {
        display: block;
    }


    /* Gradient Colors */
    .icon-basic {
        background: linear-gradient(45deg, #4facfe, #00f2fe);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .icon-academic {
        background: linear-gradient(45deg, rgb(66, 245, 221), #00d948);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .icon-exam {
        background: linear-gradient(45deg, rgb(255, 145, 0), rgb(245, 59, 2));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .icon-bus {

        background: #9C27B0;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .icon-feedback {
        background: #E91E63;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .icon-password {
        background: #607D8B;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }
</style>

<script>
    // Guarded loader container (may be missing on some pages)
    const loaderContainer = document.getElementById('loaderContainer') || null;

    function showLoader() {
        if (!loaderContainer) return;
        loaderContainer.classList.add('show');
    }

    function hideLoader() {
        if (!loaderContainer) return;
        loaderContainer.classList.remove('show');
    }

    //    automatic loader
    document.addEventListener('DOMContentLoaded', function () {
        const loaderContainer = document.getElementById('loaderContainer');
        const contentWrapper = document.getElementById('contentWrapper');
        let loadingTimeout;

        function hideLoader() {
            loaderContainer.classList.add('hide');
            contentWrapper.classList.add('show');
        }

        function showError() {
            console.error('Page load took too long or encountered an error');
            // You can add custom error handling here
        }

        // Set a maximum loading time (10 seconds)
        loadingTimeout = setTimeout(showError, 10000);

        // Hide loader when everything is loaded
        window.onload = function () {
            clearTimeout(loadingTimeout);

            // Add a small delay to ensure smooth transition
            setTimeout(hideLoader, 500);
        };

        // Error handling
        window.onerror = function (msg, url, lineNo, columnNo, error) {
            clearTimeout(loadingTimeout);
            showError();
            return false;
        };
    });

    document.addEventListener("DOMContentLoaded", function () {
        // Cache DOM elements

        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const menuItems = document.querySelectorAll('.menu-item');
        const submenuItems = document.querySelectorAll('.submenu-item'); // Add submenu items to cache


        // Set active menu item based on current path
        function setActiveMenuItem() {
            const currentPath = window.location.pathname.split('/').pop();

            // Clear all active states first
            menuItems.forEach(item => item.classList.remove('active'));
            submenuItems.forEach(item => item.classList.remove('active'));

            // Check main menu items
            menuItems.forEach(item => {
                const itemPath = item.getAttribute('href')?.replace('/', '');
                if (itemPath === currentPath) {
                    item.classList.add('active');
                    // If this item has a parent submenu, activate it too
                    const parentSubmenu = item.closest('.submenu');
                    const parentMenuItem = parentSubmenu?.previousElementSibling;
                    if (parentSubmenu && parentMenuItem) {
                        parentSubmenu.classList.add('active');
                        parentMenuItem.classList.add('active');
                    }
                }
            });

            // Check submenu items
            submenuItems.forEach(item => {
                const itemPath = item.getAttribute('href')?.replace('/', '');
                if (itemPath === currentPath) {
                    item.classList.add('active');
                    // Activate parent submenu and its trigger
                    const parentSubmenu = item.closest('.submenu');
                    const parentMenuItem = parentSubmenu?.previousElementSibling;
                    if (parentSubmenu && parentMenuItem) {
                        parentSubmenu.classList.add('active');
                        parentMenuItem.classList.add('active');
                    }
                }
            });
        }

        // Handle mobile sidebar toggle
        function handleSidebarToggle() {
            if (!sidebar) return;
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-show');
                if (mobileOverlay) mobileOverlay.classList.toggle('show');
                document.body.classList.toggle('sidebar-open');
                // ensure desktop full-hide isn't active on mobile
                document.body.classList.remove('sidebar-collapsed');
            } else {
                sidebar.classList.toggle('collapsed');
                // also toggle the body-level class so topbar/content/footer expand
                document.body.classList.toggle('sidebar-collapsed');
            }
        }

        // Close sidebar on mobile (call this after a menu selection)
        function closeSidebarForMobile() {
            if (!sidebar) return;
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('mobile-show');
                if (mobileOverlay) mobileOverlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }
        }
        // expose for jQuery handlers below
        window.closeSidebarForMobile = closeSidebarForMobile;

        // Handle window resize
        function handleResize() {
            if (!sidebar) return;
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.remove('mobile-show');
                if (mobileOverlay) mobileOverlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
                // remove desktop full-hide when switching to mobile
                document.body.classList.remove('sidebar-collapsed');
            } else {
                sidebar.style.transform = '';
                if (mobileOverlay) mobileOverlay.classList.remove('show');
                document.body.classList.remove('sidebar-open');
            }
        }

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

        // Enhanced Toggle Submenu with active state handling
        const submenuTriggers = document.querySelectorAll('.has-submenu');
        if (submenuTriggers && submenuTriggers.length) {
            submenuTriggers.forEach(item => {
                item.addEventListener('click', (e) => {
                    e.preventDefault(); // Prevent default if it's a link
                    const submenu = item.nextElementSibling;

                    // Toggle active state for the clicked menu item and its submenu
                    item.classList.toggle('active');
                    if (submenu) submenu.classList.toggle('active');

                    // Handle submenu item clicks
                    if (submenu) {
                        const submenuItemsInner = submenu.querySelectorAll('.submenu-item');
                        submenuItemsInner.forEach(submenuItem => {
                            submenuItem.addEventListener('click', (e) => {
                                // Remove active class from all submenu items
                                submenuItemsInner.forEach(si => si.classList.remove(
                                    'active'));
                                // Add active class to clicked submenu item
                                submenuItem.classList.add('active');
                                e
                                    .stopPropagation(); // Prevent event from bubbling up
                            });
                        });
                    }
                });
            });
        }

        // Initialize event listeners
        function initializeEventListeners() {
            // Sidebar toggle: mobileOverlay listener only if it exists.
            // The hamburger handler is attached centrally in index.php to avoid
            // duplicate bindings; here we only attach mobileOverlay and resize.
            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', handleSidebarToggle);
            }
            // Close mobile sidebar when clicking anywhere outside the sidebar or hamburger
            document.addEventListener('click', function (e) {
                try {
                    if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('mobile-show')) {
                        if (!e.target.closest('#sidebar') && !e.target.closest('#hamburger')) {
                            closeSidebarForMobile();
                        }
                    }
                } catch (err) {
                    // ignore
                }
            });

            // Also hide sidebar when user right-clicks (context menu) outside the sidebar
            document.addEventListener('contextmenu', function (e) {
                try {
                    if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('mobile-show')) {
                        if (!e.target.closest('#sidebar') && !e.target.closest('#hamburger')) {
                            // delay slightly so context menu can appear
                            setTimeout(closeSidebarForMobile, 10);
                        }
                    }
                } catch (err) {
                    // ignore
                }
            });
            // Close sidebar when a menu item is selected on small screens
            if (menuItems && menuItems.length) {
                menuItems.forEach(mi => {
                    mi.addEventListener('click', () => {
                        // small delay to allow click handlers (like ajax) to run
                        setTimeout(() => {
                            closeSidebarForMobile();
                        }, 50);
                    });
                });
            }
            // Window resize handler
            window.addEventListener('resize', handleResize);
        }

        // Initialize everything
        setActiveMenuItem();
        initializeEventListeners();
    });
</script>

<div class="mobile-overlay" id="mobileOverlay"></div>
<div class="sidebar" id="sidebar">
    <div class="logo">
        <img src="image/mkce.png" alt="College Logo">
        <img class='s_logo' src="image/mkce_s.png" alt="College Logo">
    </div>

    <div class="menu">
        <a href="DC_module.php" class="menu-item ">
            <i class="fa-solid fa-gavel" style="color: orangered;"></i>
            <span>Discipline Coordinator</span>
        </a>

        <a href="department_module.php" class="menu-item">
            <i class="fa-solid fa-warehouse" style="color: #63E6BE;"></i>
            <span>Department</span>
        </a>
        <a href="yearly_incharge_module.php" class="menu-item">
            <i class="fa-solid fa-user-secret style="color: #3200c7;"></i>
            <span>Yearly-Incharge</span>
        </a>
        <a href="mentor_module.php" class="menu-item">
            <i class="fa-solid fa-user-tie" style="color: #FFD43B;"></i>
            <span>Mentor</span>
        </a>

        <a href="advisor_module.php" class="menu-item">
            <i class="fa-solid fa-person-chalkboard" style="color: #03ff2dff;"></i>
            <span>Advisor</span>
        </a>
        <a href="hod_module.php" class="menu-item">
            <i class="fa-solid fa-user" style="color: #d38725ff;"></i>
            <span>HOD</span>
        </a>
        <a href="student_module.php" class="menu-item">
            <i class="fa-solid fa-graduation-cap" style="color: #ff6bdaff;"></i>
            <span>Student</span>
        </a>
        <a href="higher_authority_module.php" class="menu-item ">
            <i class="bi-shield-lock-fill" style="color: #4364ea;"></i>
            <span>Higher Authority</span>
        </a>
    </div>

</div>

<script>
    $(document).ready(function () {
        // Function to set active menu item
        function setActiveMenuItem(clickedItem) {
            // Remove active class from all menu items
            $('.menu-item').removeClass('active');
            // Add active class to clicked item
            $(clickedItem).addClass('active');
        }
        // Use delegated binding so the handler works on full pages and inside AJAX-loaded content.
        $(document).on('click', '#DC-dashboard-anchortag', function (e) {
            e.preventDefault();
            console.log("click sidebar -> DC dashboard");

            // If the AJAX container exists on the current page, load via AJAX.
            if ($('#content-area-main').length) {
                $('#content-area-main').load('DC_dashboard.php');
                console.log('Loaded DC_dashboard.php into #content-area-main');
                return;
            }

            // Fallback: redirect to index.php and request it to load the dashboard after navigation.
            // index.php will detect ?load=DC_dashboard and load the fragment automatically.
            var target = 'index.php?load=DC_dashboard';
            console.log('No #content-area-main found on page, redirecting to', target);
            window.location.href = target;
        });


        $(document).on('click', '#student-sidebar-anchortag', function (e) {
            e.preventDefault();

            // If the AJAX container exists on the current page, load via AJAX.
            if ($('#content-area-main').length) {
                $('#content-area-main').load('student_dc.php');
                console.log('Loaded Student_dc.php into #content-area-main');
                return;
            }

            // Fallback: redirect to index.php and request it to load the dashboard after navigation.
            // index.php will detect ? load = DC_dashboard and load the fragment automatically.
            // var target = 'index.php?load=student_dc';
            console.log('No #content-area-main found on page, redirecting to', target);
            // window.location.href = target;
        });
        $('#higher-authority-page-id').on('click', function (e) {
            e.preventDefault();
            setActiveMenuItem(this); // Set this item as active
            $.ajax({
                url: 'higher_authority.php',
                type: 'GET',
                success: function (response) {
                    $('#content-area-main').html(response);
                    console.log("higher authority page loaded.");
                },
                error: function (xhr, status, error) {
                    var msg = "AJAX Error: " + status + " - " + error;
                    $('#content-area-main').html('<div class="error-message">' + msg +
                        '</div>');
                    console.error(msg);
                }
            });
        });
    });
</script>