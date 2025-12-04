<aside class="modern-sidebar">
    <div class="sidebar-container">
        <!-- Logo Area -->
        <div class="sidebar-logo-area">
            <a href="<?php echo base_url();?>" class="sidebar-logo-link" style="text-decoration: none; display: flex; align-items: center;">
                <i class="icon-hospital" style="font-size: 28px; color: white;"></i>
                <span style="font-size: 20px; font-weight: 700; color: white; margin-left: 10px;">eCare MD</span>
            </a>
        </div>

        <!-- Navigation Menu -->
        <nav class="sidebar-nav">
            <ul class="nav-list">
                <!-- Dashboard -->
                <li class="nav-item <?php if($page_name == 'dashboard')echo 'active';?>">
                    <a href="<?php echo base_url();?>index.php?admin/dashboard" class="nav-link" title="Dashboard">
                        <div class="nav-icon"><i class="icon-desktop"></i></div>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>

                <!-- Patients -->
                <li class="nav-item <?php if($page_name == 'manage_patient')echo 'active';?>">
                    <a href="<?php echo base_url();?>index.php?admin/manage_patient" class="nav-link" title="Patients">
                        <div class="nav-icon"><i class="icon-user"></i></div>
                        <span class="nav-text">Patients</span>
                    </a>
                </li>

                <!-- Doctors -->
                <li class="nav-item <?php if($page_name == 'manage_doctor')echo 'active';?>">
                    <a href="<?php echo base_url();?>index.php?admin/manage_doctor" class="nav-link" title="Doctors">
                        <div class="nav-icon"><i class="icon-user-md"></i></div>
                        <span class="nav-text">Doctors</span>
                    </a>
                </li>

                <!-- Department -->
                <li class="nav-item <?php if($page_name == 'manage_department')echo 'active';?>">
                    <a href="<?php echo base_url();?>index.php?admin/manage_department" class="nav-link" title="Departments">
                        <div class="nav-icon"><i class="icon-sitemap"></i></div>
                        <span class="nav-text">Departments</span>
                    </a>
                </li>

                <!-- Staff (Dropdown) -->
                <li class="nav-item <?php if($page_name == 'manage_nurse' || $page_name == 'manage_pharmacist' || $page_name == 'manage_laboratorist' || $page_name == 'manage_accountant')echo 'active';?>">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="collapse" data-target="#staff-submenu">
                        <div class="nav-icon"><i class="icon-group"></i></div>
                        <span class="nav-text">Staff</span>
                        <i class="icon-angle-down dropdown-arrow"></i>
                    </a>
                    <ul class="submenu collapse <?php if($page_name == 'manage_nurse' || $page_name == 'manage_pharmacist' || $page_name == 'manage_laboratorist' || $page_name == 'manage_accountant')echo 'in';?>" id="staff-submenu">
                        <li class="<?php if($page_name == 'manage_nurse')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_nurse" class="submenu-link">Nurse</a>
                        </li>
                        <li class="<?php if($page_name == 'manage_pharmacist')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_pharmacist" class="submenu-link">Pharmacist</a>
                        </li>
                        <li class="<?php if($page_name == 'manage_laboratorist')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_laboratorist" class="submenu-link">Laboratorist</a>
                        </li>
                        <li class="<?php if($page_name == 'manage_accountant')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_accountant" class="submenu-link">Accountant</a>
                        </li>
                    </ul>
                </li>

                <!-- Hospital Monitor (Dropdown) -->
                <li class="nav-item <?php if($page_name == 'view_appointment' || $page_name == 'view_payment' || $page_name == 'view_bed_status' || $page_name == 'view_blood_bank' || $page_name == 'view_medicine' || $page_name == 'view_report')echo 'active';?>">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="collapse" data-target="#hospital-submenu">
                        <div class="nav-icon"><i class="icon-hospital"></i></div>
                        <span class="nav-text">Hospital</span>
                        <i class="icon-angle-down dropdown-arrow"></i>
                    </a>
                    <ul class="submenu collapse <?php if($page_name == 'view_appointment' || $page_name == 'view_payment' || $page_name == 'view_bed_status' || $page_name == 'view_blood_bank' || $page_name == 'view_medicine' || $page_name == 'view_report')echo 'in';?>" id="hospital-submenu">
                        <li class="<?php if($page_name == 'view_appointment')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_appointment" class="submenu-link">Appointments</a>
                        </li>
                        <li class="<?php if($page_name == 'view_payment')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_payment" class="submenu-link">Payments</a>
                        </li>
                        <li class="<?php if($page_name == 'view_bed_status')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_bed_status" class="submenu-link">Bed Status</a>
                        </li>
                        <li class="<?php if($page_name == 'view_blood_bank')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_blood_bank" class="submenu-link">Blood Bank</a>
                        </li>
                        <li class="<?php if($page_name == 'view_medicine')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_medicine" class="submenu-link">Medicine</a>
                        </li>
                        <li class="<?php if($page_name == 'view_report')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/view_report/operation" class="submenu-link">Reports</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <!-- Bottom Navigation -->
        <div class="sidebar-bottom-nav">
            <ul class="nav-list">
                <!-- Settings -->
                <li class="nav-item <?php if($page_name == 'system_settings' || $page_name == 'manage_noticeboard' || $page_name == 'manage_language' || $page_name == 'backup_restore')echo 'active';?>">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="collapse" data-target="#settings-submenu">
                        <div class="nav-icon"><i class="icon-cog"></i></div>
                        <span class="nav-text">Settings</span>
                        <i class="icon-angle-down dropdown-arrow"></i>
                    </a>
                    <ul class="submenu collapse <?php if($page_name == 'system_settings' || $page_name == 'manage_noticeboard' || $page_name == 'manage_language' || $page_name == 'backup_restore')echo 'in';?>" id="settings-submenu">
                        <li class="<?php if($page_name == 'system_settings')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/system_settings" class="submenu-link">System</a>
                        </li>
                        <li class="<?php if($page_name == 'manage_noticeboard')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_noticeboard" class="submenu-link">Noticeboard</a>
                        </li>
                        <li class="<?php if($page_name == 'manage_language')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/manage_language" class="submenu-link">Language</a>
                        </li>
                        <li class="<?php if($page_name == 'backup_restore')echo 'active';?>">
                            <a href="<?php echo base_url();?>index.php?admin/backup_restore" class="submenu-link">Backup</a>
                        </li>
                    </ul>
                </li>

                <!-- Profile -->
                <li class="nav-item <?php if($page_name == 'manage_profile')echo 'active';?>">
                    <a href="<?php echo base_url();?>index.php?admin/manage_profile" class="nav-link" title="Profile">
                        <div class="nav-icon"><i class="icon-user"></i></div>
                        <span class="nav-text">Profile</span>
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="<?php echo base_url();?>index.php?login/logout" class="nav-link logout-link" title="Logout">
                        <div class="nav-icon"><i class="icon-signout"></i></div>
                        <span class="nav-text">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</aside>

<style>
/* Modern Sidebar Styles - Dark Blue Theme */
.modern-sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: var(--sidebar-width);
    background: #1a237e; /* Dark blue background */
    border-right: 1px solid rgba(255,255,255,0.1);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.sidebar-container {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.sidebar-logo-area {
    height: var(--header-height);
    display: flex;
    align-items: center;
    padding: 0 24px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 10px 12px;
}

.nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.nav-item {
    margin-bottom: 2px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: rgba(255,255,255,0.8); /* Light text for dark background */
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-radius: var(--radius-md);
    transition: var(--transition);
}

.nav-link:hover {
    color: white;
    background: rgba(255,255,255,0.1);
}

.nav-item.active .nav-link {
    background: #3949ab; /* Lighter blue for active */
    color: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.nav-icon {
    width: 24px;
    margin-right: 12px;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.nav-text {
    flex: 1;
}

.dropdown-arrow {
    font-size: 12px;
    transition: transform 0.3s;
}

.nav-item.active .dropdown-arrow {
    transform: rotate(180deg);
}

/* Submenu */
.submenu {
    list-style: none;
    padding: 4px 0 4px 36px;
    margin: 0;
    overflow: hidden;
    max-height: 0;
    transition: max-height 0.3s ease-out;
}

.submenu.in {
    max-height: 500px;
}

.submenu-link {
    display: block;
    padding: 8px 12px;
    color: rgba(255,255,255,0.8); /* Light text for dark background */
    font-size: 13px;
    text-decoration: none;
    border-radius: var(--radius-sm);
    transition: var(--transition);
}

.submenu-link:hover {
    color: white;
    background: rgba(255,255,255,0.1);
}

.submenu li.active .submenu-link {
    color: white;
    font-weight: 600;
    background: rgba(255,255,255,0.15);
}

/* Footer */
.sidebar-bottom-nav {
    margin-top: auto;
    padding: 10px 12px;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.logout-link:hover {
    color: #ff6b6b;
    background: rgba(255,107,107,0.1);
}

/* Collapsed State */
body.sidebar-collapsed .modern-sidebar {
    width: var(--sidebar-collapsed-width);
}

body.sidebar-collapsed .nav-text,
body.sidebar-collapsed .dropdown-arrow,
body.sidebar-collapsed .sidebar-logo-area {
    display: none; /* Hide logo in collapsed for now, or replace with icon */
}

body.sidebar-collapsed .nav-link {
    justify-content: center;
    padding: 12px;
}

body.sidebar-collapsed .nav-icon {
    margin: 0;
}

body.sidebar-collapsed .submenu {
    display: none; /* Hide submenus in collapsed mode for simplicity */
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(dd => {
        dd.addEventListener('click', function(e) {
            e.preventDefault();
            if(document.body.classList.contains('sidebar-collapsed')) return;
            
            const target = document.querySelector(this.dataset.target);
            const arrow = this.querySelector('.dropdown-arrow');
            
            if(target.classList.contains('in')) {
                target.classList.remove('in');
                arrow.style.transform = 'rotate(0deg)';
            } else {
                // Close others
                document.querySelectorAll('.submenu.in').forEach(s => {
                    s.classList.remove('in');
                    // Reset arrows
                });
                target.classList.add('in');
                arrow.style.transform = 'rotate(180deg)';
            }
        });
    });
});
</script>