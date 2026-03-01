<?php
// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Determine base path
$base_path = ($current_dir == 'staff') ? '../' : '';
?>

<nav id="sidebarMenu" class="dashboard-sidebar">
    <div class="pt-3 pb-5">
        <!-- User Profile Section -->
        <div class="text-center sidebar-profile mb-4">
            <div class="mb-3 position-relative d-inline-block">
                <?php
                $profile_picture = null;
                try {
                    $stmt = $pdo->prepare("SELECT profile_picture FROM users WHERE id = ?");
                    $stmt->execute([$_SESSION['user_id']]);
                    $user = $stmt->fetch();
                    $profile_picture = $user['profile_picture'] ?? null;
                } catch (PDOException $e) {
                    $profile_picture = $_SESSION['profile_picture'] ?? null;
                }

                $img_path = '../' . $profile_picture;
                if ($profile_picture && file_exists($img_path)): ?>
                    <img src="<?php echo htmlspecialchars($img_path); ?>" alt="Profile" class="rounded-circle shadow-sm">
                <?php else: ?>
                    <div class="no-img bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm">
                        <i class="fas fa-user fa-2x text-secondary"></i>
                    </div>
                <?php endif; ?>
            </div>
            <h6 class="text-dark fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h6>
            <small class="text-muted fw-medium badge bg-light text-secondary border badge-role">
                <?php echo getRoleDisplayName($_SESSION['user_role']); ?>
            </small>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column sidebar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>

            <!-- Tickets -->
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'tickets.php') ? 'active' : ''; ?>" href="tickets.php">
                    <i class="fas fa-ticket-alt me-2"></i>
                    Tickets
                    <?php
                    try {
                        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM tickets WHERE department_id = ? AND status = 'new'");
                        $stmt->execute([$_SESSION['department_id']]);
                        $new_count = (int)$stmt->fetch()['count'];
                        if ($new_count > 0) echo '<span class="badge bg-danger ms-auto rounded-pill">' . $new_count . '</span>';
                    } catch (PDOException $e) {
                        // optional: handle error
                    }
                    ?>
                </a>
            </li>

            <!-- Divider -->
            <li class="nav-item divider w-100 my-2"></li>

            <!-- Reports -->
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>" href="reports.php">
                    <i class="fas fa-chart-bar me-2"></i>
                    Reports
                </a>
            </li>

            <!-- Profile -->
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>" href="profile.php">
                    <i class="fas fa-user-cog me-2"></i>
                    Profile Settings
                </a>
            </li>

            <!-- Divider -->
            <li class="nav-item divider w-100 my-2"></li>

            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="<?php echo $base_path; ?>logout.php" onclick="return confirm('Are you sure you want to logout?')">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Staff Mobile Menu Toggle -->
<button class="navbar-toggler d-md-none bg-white border shadow-sm p-2 rounded" type="button" onclick="toggleSidebar()" style="position: fixed; top: 12px; left: 15px; z-index: 1050;">
    <i class="fas fa-bars text-secondary"></i>
</button>

<style>
    /* Shared: navbar height for all staff pages */
    .navbar {
        height: 70px;
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 1030;
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* Sidebar Profile */
    .dashboard-sidebar .sidebar-profile {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    }

    .dashboard-sidebar .sidebar-profile img,
    .dashboard-sidebar .sidebar-profile .no-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border: 3px solid #fff;
    }

    .dashboard-sidebar .sidebar-profile .badge-role {
        margin-top: 0.25rem;
        font-size: 0.75rem;
    }

    /* Sidebar Links */
    .sidebar-nav .nav-link {
        color: #6c757d;
        border-radius: 0.5rem;
        margin: 0.25rem 1rem;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
    }

    .sidebar-nav .nav-link i {
        width: 24px;
        text-align: center;
        font-size: 1.1rem;
    }

    .sidebar-nav .nav-link:hover {
        background-color: #f8f9fa;
        color: #5a4ad1;
    }

    .sidebar-nav .nav-link.active {
        background-color: rgba(90, 74, 209, 0.08);
        color: #5a4ad1;
        font-weight: 600;
    }

    .sidebar-nav .nav-link.text-danger:hover {
        background-color: rgba(220, 53, 69, 0.08);
        color: #dc3545 !important;
    }

    /* Divider */
    .sidebar-nav .nav-item.divider {
        height: 1px;
        background-color: rgba(0, 0, 0, 0.08);
        margin: 0 1rem;
    }

    /* Shared layout: main content area (single source for all staff pages) */
    .dashboard-content {
        margin-top: 70px;
        min-height: calc(100vh - 70px);
        background-color: #f4f7fa;
        transition: margin-left 0.3s ease;
    }

    /* Mobile Sidebar & layout */
    @media (max-width: 768px) {
        #sidebarMenu {
            position: fixed;
            top: 70px;
            left: 0;
            width: 280px;
            height: calc(100vh - 70px);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 1040;
            overflow-y: auto;
            display: block;
        }

        #sidebarMenu.show {
            transform: translateX(0);
        }

        .dashboard-content {
            margin-left: 0 !important;
            width: 100%;
            padding: 1rem !important;
        }
    }

    /* Desktop Sidebar & layout */
    @media (min-width: 769px) {
        #sidebarMenu {
            position: fixed;
            top: 70px;
            left: 0;
            width: 260px;
            height: calc(100vh - 70px);
            transform: translateX(0);
            z-index: 1040;
            overflow-y: auto;
            display: block;
        }

        .dashboard-content {
            margin-left: 260px !important;
            padding: 90px 30px 30px 30px !important;
        }
    }

    /* Scrollbar */
    #sidebarMenu::-webkit-scrollbar {
        width: 6px;
    }

    #sidebarMenu::-webkit-scrollbar-track {
        background: transparent;
    }

    #sidebarMenu::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    #sidebarMenu::-webkit-scrollbar-thumb:hover {
        background: rgba(0, 0, 0, 0.2);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebarMenu');
        if (!sidebar) return;

        let overlay = document.querySelector('.sidebar-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            document.body.appendChild(overlay);
        }

        window.toggleSidebar = function() {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        sidebar.addEventListener('scroll', function() {
            localStorage.setItem('sidebarScrollPosition', sidebar.scrollTop);
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });

        const savedScroll = localStorage.getItem('sidebarScrollPosition');
        if (savedScroll) sidebar.scrollTop = parseInt(savedScroll);
    });
</script>