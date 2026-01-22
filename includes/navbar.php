<?php
// Get current page for active navigation
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Determine base path based on current directory
$base_path = '';
if ($current_dir === 'pages') {
    $base_path = '../';
} elseif ($current_dir === 'auth') {
    $base_path = '../';
} elseif ($current_dir === 'admin') {
    $base_path = '../';
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800;900&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e7eb 100%);
        min-height: 100vh;
        margin: 0;
        padding: 0;
    }

    .navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        padding: 0;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .navbar-container {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 40px;
        height: 80px;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .navbar-brand:hover {
        transform: translateY(-2px);
    }

    .logo {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 24px rgba(74, 85, 104, 0.4);
        position: relative;
        overflow: hidden;
    }

    .logo::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transform: rotate(45deg);
        animation: shine 3s infinite;
    }

    @keyframes shine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    .brand-text {
        font-family: 'Poppins', sans-serif;
        color: #2d3748;
        font-size: 26px;
        font-weight: 900;
        letter-spacing: -1px;
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-transform: lowercase;
    }

    .brand-subtitle {
        color: #718096;
        font-size: 11px;
        font-weight: 500;
        display: block;
        margin-top: -2px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .navbar-menu {
        display: flex;
        list-style: none;
        gap: 8px;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    .navbar-menu li a {
        color: #4a5568;
        text-decoration: none;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-radius: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 500;
        font-size: 14px;
        position: relative;
    }

    .navbar-menu li a::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 3px;
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .navbar-menu li a:hover {
        background: linear-gradient(135deg, rgba(74, 85, 104, 0.1) 0%, rgba(45, 55, 72, 0.1) 100%);
        color: #4a5568;
        transform: translateY(-2px);
    }

    .navbar-menu li a:hover::before {
        width: 60%;
    }

    .navbar-menu li a.active {
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        color: white;
        box-shadow: 0 4px 16px rgba(74, 85, 104, 0.4);
    }

    .navbar-menu li a.active::before {
        display: none;
    }

    .icon {
        font-size: 16px;
    }

    .auth-buttons {
        display: flex;
        gap: 12px;
        margin-left: 30px;
    }

    .btn {
        padding: 12px 28px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn span {
        position: relative;
        z-index: 1;
    }

    .btn-login {
        color: #4a5568;
        border-color: #4a5568;
        background-color: transparent;
    }

    .btn-login:hover {
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(74, 85, 104, 0.4);
    }

    .btn-register {
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 16px rgba(74, 85, 104, 0.3);
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 32px rgba(74, 85, 104, 0.5);
    }

    /* Mobile Menu Toggle */
    .menu-toggle {
        display: none;
        flex-direction: column;
        cursor: pointer;
        gap: 5px;
        padding: 10px;
    }

    .menu-toggle span {
        width: 28px;
        height: 3px;
        background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
        border-radius: 3px;
        transition: all 0.3s ease;
    }

    .menu-toggle.active span:nth-child(1) {
        transform: rotate(45deg) translate(8px, 8px);
    }

    .menu-toggle.active span:nth-child(2) {
        opacity: 0;
    }

    .menu-toggle.active span:nth-child(3) {
        transform: rotate(-45deg) translate(7px, -7px);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .navbar-container {
            padding: 0 30px;
        }

        .menu-toggle {
            display: flex;
        }

        .navbar-menu {
            position: absolute;
            top: 80px;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            flex-direction: column;
            gap: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .navbar-menu.active {
            max-height: 600px;
            padding: 20px 0;
        }

        .navbar-menu li {
            width: 100%;
        }

        .navbar-menu li a {
            width: calc(100% - 60px);
            margin: 5px 30px;
            padding: 16px 24px;
            border-radius: 12px;
        }

        .auth-buttons {
            flex-direction: column;
            width: 100%;
            margin: 15px 0 5px 0;
            padding: 0 30px;
        }

        .btn {
            width: 100%;
            justify-content: center;
            padding: 14px 28px;
        }
    }

    @media (max-width: 480px) {
        .navbar-container {
            padding: 0 20px;
        }

        .brand-text {
            font-size: 20px;
        }

        .logo {
            width: 45px;
            height: 45px;
        }
    }

    /* Logout Animation */
    .logout-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s ease;
    }

    .logout-overlay.active {
        display: flex;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .logout-content {
        text-align: center;
        color: white;
    }

    .spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-top: 4px solid #fff;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .logout-text {
        font-size: 18px;
        font-weight: 600;
        margin-top: 10px;
    }
</style>

<nav class="navbar">
    <div class="navbar-container">
        <a href="<?php echo $base_path; ?>index.php" class="navbar-brand">
            <div class="logo">
                <i class="fas fa-heartbeat" style="color: white;"></i>
            </div>
            <div>
                <span class="brand-text">Ngobat.in</span>
                <span class="brand-subtitle">Imun naik, stres turun, hidup aman!</span>
            </div>
        </a>

        <div class="menu-toggle" onclick="toggleMenu()" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <ul class="navbar-menu" id="navbarMenu">
            <li><a href="<?php echo $base_path; ?>index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                <i class="fas fa-home icon"></i>
                <span>Beranda</span>
            </a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="<?php echo $base_path; ?>pages/dokter.php" class="nav-link <?php echo ($current_page == 'dokter.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-md icon"></i>
                <span>Dokter</span>
            </a></li>
            <li><a href="<?php echo $base_path; ?>pages/pasien.php" class="nav-link <?php echo ($current_page == 'pasien.php') ? 'active' : ''; ?>">
                <i class="fas fa-hospital-user icon"></i>
                <span>Pasien</span>
            </a></li>
            <li><a href="<?php echo $base_path; ?>pages/kunjungan.php" class="nav-link <?php echo ($current_page == 'kunjungan.php') ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list icon"></i>
                <span>Kunjungan</span>
            </a></li>
            
                <!-- Admin Dropdown (Only for Admin) -->
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li class="nav-item dropdown" style="position: relative;">
                    <a href="#" class="nav-link" onclick="toggleAdminDropdown(event)" id="adminDropdown" style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-user-shield icon" style="font-size: 20px;"></i>
                        <span>Admin</span>
                        <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
                    </a>
                    <div class="dropdown-menu" id="adminDropdownMenu" style="display: none; position: absolute; top: 100%; right: 0; background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); min-width: 220px; margin-top: 10px; z-index: 1000;">
                        <a href="<?php echo $base_path; ?>pages/manage-account.php" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #4a5568; text-decoration: none; transition: background 0.2s;">
                            <i class="fas fa-users-cog"></i>
                            <span>Manage Account</span>
                        </a>
                        <a href="<?php echo $base_path; ?>pages/manage-dokter.php" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #4a5568; text-decoration: none; transition: background 0.2s;">
                            <i class="fas fa-user-md"></i>
                            <span>Manage Dokter</span>
                        </a>
                    </div>
                </li>
                <?php endif; ?>
                
                <!-- User Profile Dropdown -->
                <li class="nav-item dropdown" style="position: relative;">
                    <a href="#" class="nav-link" onclick="toggleProfileDropdown(event)" id="profileDropdown" style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-user-circle icon" style="font-size: 24px;"></i>
                        <span style="color: #4a5568; font-weight: 600;"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
                        <i class="fas fa-chevron-down" style="font-size: 12px; color: #4a5568;"></i>
                    </a>
                    <div class="dropdown-menu" id="profileDropdownMenu" style="display: none; position: absolute; top: 100%; right: 0; background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); min-width: 220px; margin-top: 10px; z-index: 1000;">
                        <div style="padding: 16px; border-bottom: 1px solid #e5e7eb;">
                            <div style="font-weight: 700; color: #1f2937;"><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'); ?></div>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px;"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></div>
                            <div style="margin-top: 8px;">
                                <?php 
                                $role = $_SESSION['role'] ?? 'user';
                                $bgColor = ($role === 'admin') ? '#dbeafe' : '#fef3c7';
                                $textColor = ($role === 'admin') ? '#1e40af' : '#92400e';
                                ?>
                                <span style="display: inline-block; padding: 4px 12px; background: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?php echo strtoupper(htmlspecialchars($role)); ?>
                                </span>
                            </div>
                        </div>
                        <a href="<?php echo $base_path; ?>pages/settings.php" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #4a5568; text-decoration: none; transition: background 0.2s;">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan</span>
                        </a>
                        <div style="border-top: 1px solid #e5e7eb; margin: 8px 0;"></div>
                        <a href="<?php echo $base_path; ?>auth/logout.php" onclick="showLogoutAnimation(event)" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #ef4444; text-decoration: none; transition: background 0.2s;">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </li>
            <?php else: ?>
                <!-- Login/Register Buttons -->
                <div class="auth-buttons">
                    <a href="<?php echo $base_path; ?>auth/login.php" class="btn btn-login">
                        <span><i class="fas fa-sign-in-alt"></i></span>
                        <span>Login</span>
                    </a>
                    <a href="<?php echo $base_path; ?>auth/register.php" class="btn btn-register">
                        <span><i class="fas fa-user-plus"></i></span>
                        <span>Register</span>
                    </a>
                </div>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- Logout Animation Overlay -->
<div class="logout-overlay" id="logoutOverlay">
    <div class="logout-content">
        <div class="spinner"></div>
        <div class="logout-text">Logging out...</div>
    </div>
</div>

<script>
    function toggleMenu() {
        const menu = document.getElementById('navbarMenu');
        const toggle = document.getElementById('menuToggle');
        menu.classList.toggle('active');
        toggle.classList.toggle('active');
    }

    function toggleProfileDropdown(event) {
        event.preventDefault();
        event.stopPropagation();
        const dropdown = document.getElementById('profileDropdownMenu');
        const adminDropdown = document.getElementById('adminDropdownMenu');
        
        // Close admin dropdown if open
        if (adminDropdown) {
            adminDropdown.style.display = 'none';
        }
        
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }

    function toggleAdminDropdown(event) {
        event.preventDefault();
        event.stopPropagation();
        const dropdown = document.getElementById('adminDropdownMenu');
        const profileDropdown = document.getElementById('profileDropdownMenu');
        
        // Close profile dropdown if open
        if (profileDropdown) {
            profileDropdown.style.display = 'none';
        }
        
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        const navbar = document.querySelector('.navbar');
        const menu = document.getElementById('navbarMenu');
        const toggle = document.getElementById('menuToggle');
        const profileDropdown = document.getElementById('profileDropdownMenu');
        const adminDropdown = document.getElementById('adminDropdownMenu');
        
        if (!navbar.contains(event.target)) {
            menu.classList.remove('active');
            toggle.classList.remove('active');
        }
        
        // Close profile dropdown when clicking outside
        const profileBtn = document.getElementById('profileDropdown');
        if (profileDropdown && profileBtn && !profileBtn.contains(event.target) && !profileDropdown.contains(event.target)) {
            profileDropdown.style.display = 'none';
        }
        
        // Close admin dropdown when clicking outside
        const adminBtn = document.getElementById('adminDropdown');
        if (adminDropdown && adminBtn && !adminBtn.contains(event.target) && !adminDropdown.contains(event.target)) {
            adminDropdown.style.display = 'none';
        }
    });

    // Close menu when clicking on a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            const menu = document.getElementById('navbarMenu');
            const toggle = document.getElementById('menuToggle');
            menu.classList.remove('active');
            toggle.classList.remove('active');
        });
    });

    // Add hover effect to dropdown items
    document.addEventListener('DOMContentLoaded', function() {
        const dropdownItems = document.querySelectorAll('.dropdown-menu a');
        dropdownItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.background = '#f3f4f6';
            });
            item.addEventListener('mouseleave', function() {
                this.style.background = 'transparent';
            });
        });
    });

    // Show logout animation
    function showLogoutAnimation(event) {
        event.preventDefault();
        const logoutUrl = event.currentTarget.href;
        const overlay = document.getElementById('logoutOverlay');
        
        // Show overlay with animation
        overlay.classList.add('active');
        
        // Redirect after 1 second
        setTimeout(function() {
            window.location.href = logoutUrl;
        }, 1000);
    }
</script>
