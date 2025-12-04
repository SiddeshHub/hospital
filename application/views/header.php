<nav class="modern-navbar">
    <div class="navbar-container">
        <!-- Left Section: Hospital Name -->
        <div class="navbar-left">
            <div class="hospital-name">
                <span class="hospital-text">GM Hospital</span>
            </div>
        </div>

        <!-- Right Section: Notifications & User -->
        <div class="navbar-right">
            <!-- Notification Bell -->
            <div class="notification-bell">
                <i class="icon-bell-alt"></i>
                <span class="notification-badge">3</span>
            </div>

            <!-- User Dropdown -->
            <div class="user-dropdown">
                <button class="dropdown-trigger" id="userDropdown">
                    <div class="user-info">
                        <div class="user-avatar">
                            <?php if($this->session->userdata('user_image')): ?>
                                <img src="<?php echo base_url();?>uploads/<?php echo $this->session->userdata('user_image'); ?>" alt="User Avatar" class="user-avatar-img">
                            <?php else: ?>
                                <i class="icon-user avatar-icon"></i>
                            <?php endif; ?>
                        </div>
                        <div class="user-details">
                            <span class="user-name"><?php echo $this->session->userdata('name'); ?></span>
                            <span class="user-role"><?php echo ucfirst($this->session->userdata('login_type')); ?></span>
                        </div>
                    </div>
                    <i class="icon-angle-down dropdown-arrow"></i>
                </button>
                
                <div class="dropdown-menu" id="userDropdownMenu">
                    <a href="<?php echo base_url();?>index.php?admin/manage_profile" class="dropdown-item">
                        <i class="icon-user"></i> Profile
                    </a>
                    <a href="<?php echo base_url();?>index.php?login/logout" class="dropdown-item logout">
                        <i class="icon-signout"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
/* Modern Navbar - Clean White */
.modern-navbar {
    background: white;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    position: fixed;
    top: 0;
    left: var(--sidebar-width); /* Push header to right of sidebar */
    right: 0;
    z-index: 900;
    height: var(--header-height);
    transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

body.sidebar-collapsed .modern-navbar {
    left: var(--sidebar-collapsed-width);
}

.navbar-container {
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 100%;
}

/* Left Section */
.navbar-left {
    display: flex;
    align-items: center;
}

.hospital-name {
    display: flex;
    align-items: center;
}

.hospital-text {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary);
    text-decoration: none;
    letter-spacing: -0.5px;
}

.hospital-text:hover {
    color: var(--primary-dark);
}

/* Toggles */
.sidebar-toggle-btn, .mobile-toggle {
    background: transparent;
    border: none;
    color: var(--text-muted);
    font-size: 20px;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
}

.sidebar-toggle-btn:hover, .mobile-toggle:hover {
    background: #f3f4f6;
    color: var(--primary);
}

.mobile-toggle { display: none; }

/* Right Section */
.navbar-right {
    display: flex;
    align-items: center;
    gap: 16px;
}

.notification-bell {
    position: relative;
    color: var(--text-muted);
    font-size: 20px;
    cursor: pointer;
    transition: var(--transition);
    padding: 8px;
    border-radius: 50%;
}

.notification-bell:hover {
    color: var(--primary);
    background: #f3f4f6;
}

.notification-badge {
    position: absolute;
    top: 6px;
    right: 6px;
    background: var(--danger);
    color: white;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 5px;
    border-radius: 10px;
    min-width: 16px;
    text-align: center;
    border: 2px solid white;
}

/* User Dropdown */
.user-dropdown {
    position: relative;
}

.dropdown-trigger {
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 6px 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-radius: var(--radius-md);
    transition: var(--transition);
}

.dropdown-trigger:hover {
    background: #f3f4f6;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    overflow: hidden;
    border: 2px solid #f3f4f6;
}

.user-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.avatar-icon {
    font-size: 18px;
    color: white;
}

.user-details {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-main);
    line-height: 1.2;
}

.user-role {
    font-size: 12px;
    color: var(--text-muted);
    line-height: 1.2;
}

.dropdown-arrow {
    font-size: 12px;
    color: var(--text-muted);
}

/* Dropdown Menu */
.dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: white;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
    min-width: 180px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: var(--transition);
    border: 1px solid #f3f4f6;
    overflow: hidden;
    z-index: 1000;
}

.dropdown-menu.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: var(--text-main);
    text-decoration: none;
    font-size: 14px;
    gap: 10px;
    transition: var(--transition);
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: var(--primary);
}

.dropdown-item.logout {
    color: var(--danger);
    border-top: 1px solid #f3f4f6;
}

.dropdown-item.logout:hover {
    background: #fef2f2;
}

/* Mobile */
@media (max-width: 768px) {
    .modern-navbar {
        left: 0; /* Full width on mobile */
    }
    
    .hospital-text {
        font-size: 16px;
    }
    
    .user-details {
        display: none;
    }
    
    .navbar-container { padding: 0 16px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const body = document.body;
    
    // Restore state
    if(localStorage.getItem('sidebarCollapsed') === 'true') {
        body.classList.add('sidebar-collapsed');
    }

    if(sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed'));
        });
    }

    // Mobile Toggle
    const mobileToggle = document.getElementById('mobileToggle');
    if(mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            document.querySelector('.modern-sidebar').classList.toggle('show'); // Assuming sidebar has .show class for mobile
            // Note: You might need to add logic in navigation.php to handle the 'show' class for mobile
        });
    }

    // User Dropdown
    const userDropdown = document.getElementById('userDropdown');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    
    if(userDropdown && userDropdownMenu) {
        userDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdownMenu.classList.toggle('show');
        });
        
        document.addEventListener('click', function() {
            userDropdownMenu.classList.remove('show');
        });
    }
});
</script>