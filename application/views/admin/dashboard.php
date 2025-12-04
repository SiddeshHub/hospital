<div class="main-content-wrapper">
    
    <!-- Dashboard Header -->
    <div class="dashboard-header animate-fade-in">
        <div class="header-left">
            <div class="welcome-section">
                <h2>Dashboard</h2>
                <p>Welcome back, <?php echo $this->session->userdata('name'); ?></p>
            </div>
        </div>
        <div class="header-right">
            <div class="header-icons">
                <div class="icon-button notification-btn">
                    <i class="icon-bell"></i>
                </div>
                <div class="icon-button user-btn">
                    <i class="icon-user"></i>
                </div>
            </div>
            <button class="btn-primary new-patient-btn">
                <i class="icon-plus"></i> New Patient
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid animate-fade-in delay-100">
        <!-- Doctors -->
        <div class="stat-card doctors-card">
            <div class="stat-icon">
                <i class="icon-user-md"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $this->db->count_all('doctor');?></div>
                <div class="stat-label">Doctors</div>
                <div class="stat-trend positive">+12%</div>
            </div>
        </div>

        <!-- Patients -->
        <div class="stat-card patients-card">
            <div class="stat-icon">
                <i class="icon-user"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $this->db->count_all('patient');?></div>
                <div class="stat-label">Patients</div>
                <div class="stat-trend positive">+10%</div>
            </div>
        </div>

        <!-- Nurses -->
        <div class="stat-card nurses-card">
            <div class="stat-icon">
                <i class="icon-plus-sign-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $this->db->count_all('nurse');?></div>
                <div class="stat-label">Nurses</div>
                <div class="stat-trend positive">+10%</div>
            </div>
        </div>

        <!-- Pharmacists -->
        <div class="stat-card pharmacists-card">
            <div class="stat-icon">
                <i class="icon-medkit"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number"><?php echo $this->db->count_all('pharmacist');?></div>
                <div class="stat-label">Pharmacists</div>
                <div class="stat-trend negative">-3%</div>
            </div>
        </div>
    </div>

    <div class="dashboard-layout">
        <!-- Left Column: Program / Modules -->
        <div class="layout-main animate-fade-in delay-200">
            <div class="section-header">
                <h3>Program</h3>
            </div>

            <div class="program-grid">
                <!-- Row 1 -->
                <a href="<?php echo base_url();?>index.php?admin/manage_doctor" class="program-btn">
                    <i class="icon-user-md"></i>
                    <span>Doctor</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_patient" class="program-btn">
                    <i class="icon-user"></i>
                    <span>Patient</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_nurse" class="program-btn">
                    <i class="icon-plus-sign-alt"></i>
                    <span>Nurse</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_pharmacist" class="program-btn">
                    <i class="icon-medkit"></i>
                    <span>Pharmacist</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_laboratorist" class="program-btn">
                    <i class="icon-beaker"></i>
                    <span>Laboratorist</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_accountant" class="program-btn">
                    <i class="icon-money"></i>
                    <span>Accountant</span>
                </a>

                <!-- Row 2 -->
                <a href="<?php echo base_url();?>index.php?admin/view_appointment" class="program-btn">
                    <i class="icon-exchange"></i>
                    <span>Appointment</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_payment" class="program-btn">
                    <i class="icon-credit-card"></i>
                    <span>Payment</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_blood_bank" class="program-btn">
                    <i class="icon-tint"></i>
                    <span>Blood Bank</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_medicine" class="program-btn">
                    <i class="icon-medkit"></i>
                    <span>Medicine</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_report/operation" class="program-btn">
                    <i class="icon-reorder"></i>
                    <span>Operation Report</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_report/birth" class="program-btn">
                    <i class="icon-github-alt"></i>
                    <span>Birth Report</span>
                </a>

                <!-- Row 3 -->
                <a href="<?php echo base_url();?>index.php?admin/view_report/death" class="program-btn">
                    <i class="icon-minus-sign"></i>
                    <span>Death Report</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/view_bed_status" class="program-btn">
                    <i class="icon-hdd"></i>
                    <span>Bed Allotment</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_noticeboard" class="program-btn">
                    <i class="icon-columns"></i>
                    <span>Noticeboard</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/system_settings" class="program-btn">
                    <i class="icon-h-sign"></i>
                    <span>Settings</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/manage_language" class="program-btn">
                    <i class="icon-globe"></i>
                    <span>Language</span>
                </a>
                <a href="<?php echo base_url();?>index.php?admin/backup_restore" class="program-btn">
                    <i class="icon-download-alt"></i>
                    <span>Backup</span>
                </a>
            </div>

            <!-- Patients List Table (Mockup Style) -->
            <div class="glass-card table-section" style="margin-top: 30px;">
                <div class="glass-header">
                    <h3>Patients List</h3>
                </div>
                <div class="glass-content" style="padding: 0;">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Age</th>
                                <th>Sex</th>
                                <th>Blood Group</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $patients = $this->db->get('patient', 5)->result_array();
                            foreach($patients as $row):
                            ?>
                            <tr>
                                <td>#<?php echo $row['patient_id'];?></td>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar-sm">
                                            <i class="icon-user"></i>
                                        </div>
                                        <span><?php echo $row['name'];?></span>
                                    </div>
                                </td>
                                <td><?php echo $row['age'];?></td>
                                <td><?php echo $row['sex'];?></td>
                                <td><?php echo $row['blood_group'];?></td>
                                <td>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_patient" class="btn-text">View</a>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Tasks / Calendar -->
        <div class="layout-sidebar animate-fade-in delay-300">
            <!-- Today's Tasks (Noticeboard) -->
            <div class="tasks-card">
                <div class="tasks-header">
                    <h3>Today's Tasks</h3>
                    <a href="#" class="view-all-link">View All</a>
                </div>
                <div class="tasks-list">
                    <?php 
                    $this->db->limit(5);
                    $this->db->order_by('create_timestamp' , 'desc');
                    $notices = $this->db->get('noticeboard')->result_array();
                    foreach($notices as $row):
                    ?>
                    <div class="task-item">
                        <div class="task-info">
                            <h4><?php echo $row['notice_title'];?></h4>
                            <p><?php echo substr($row['notice'], 0, 30) . '...';?></p>
                        </div>
                    </div>
                    <?php endforeach;?>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Dashboard Layout */
.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
    padding: 3px 0;
}

.header-left {
    display: flex;
    align-items: center;
}

.header-left .welcome-section {
    margin-bottom: 0;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-icons {
    display: flex;
    gap: 15px;
}

.icon-button {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.icon-button:hover {
    background: #e0e0e0;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4444;
    color: white;
    font-size: 10px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.new-patient-btn {
    background: #4caf50;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s ease;
}

.new-patient-btn:hover {
    background: #45a049;
}

/* Welcome Section */
.welcome-section {
    margin-bottom: 8px;
}

.welcome-section h2 {
    font-size: 28px;
    font-weight: 700;
    color: #333;
    margin: 0 0 4px 0;
}

.welcome-section p {
    color: #666;
    margin: 0;
    font-size: 16px;
    margin-bottom: 5px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

@media (max-width: 1200px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .stats-grid { grid-template-columns: 1fr; }
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.stat-card.doctors-card .stat-icon {
    background: #e3f2fd;
    color: #1976d2;
}

.stat-card.patients-card .stat-icon {
    background: #f3e5f5;
    color: #7b1fa2;
}

.stat-card.nurses-card .stat-icon {
    background: #e8f5e8;
    color: #388e3c;
}

.stat-card.pharmacists-card .stat-icon {
    background: #fff3e0;
    color: #f57c00;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #333;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 14px;
    color: #666;
    margin-bottom: 4px;
}

.stat-trend {
    font-size: 12px;
    font-weight: 600;
}

.stat-trend.positive {
    color: #4caf50;
}

.stat-trend.negative {
    color: #f44336;
}

/* Main Layout */
.dashboard-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

@media (max-width: 1024px) {
    .dashboard-layout { grid-template-columns: 1fr; }
}

/* Program Grid */
.section-header h3 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0 0 20px 0;
}

.program-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 15px;
    margin-bottom: 30px;
}

@media (max-width: 1200px) {
    .program-grid { grid-template-columns: repeat(4, 1fr); }
}

@media (max-width: 768px) {
    .program-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 480px) {
    .program-grid { grid-template-columns: repeat(2, 1fr); }
}

.program-btn {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    padding: 6px 4px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    transition: all 0.3s ease;
    min-height: 45px;
}

.program-btn:nth-child(1) { background: #e3f2fd; border-color: #1976d2; }
.program-btn:nth-child(1):hover { background: #bbdefb; }
.program-btn:nth-child(1) i { color: #1976d2; }

.program-btn:nth-child(2) { background: #f3e5f5; border-color: #7b1fa2; }
.program-btn:nth-child(2):hover { background: #e1bee7; }
.program-btn:nth-child(2) i { color: #7b1fa2; }

.program-btn:nth-child(3) { background: #e8f5e8; border-color: #388e3c; }
.program-btn:nth-child(3):hover { background: #c8e6c9; }
.program-btn:nth-child(3) i { color: #388e3c; }

.program-btn:nth-child(4) { background: #fff3e0; border-color: #f57c00; }
.program-btn:nth-child(4):hover { background: #ffe0b2; }
.program-btn:nth-child(4) i { color: #f57c00; }

.program-btn:nth-child(5) { background: #fce4ec; border-color: #c2185b; }
.program-btn:nth-child(5):hover { background: #f8bbd9; }
.program-btn:nth-child(5) i { color: #c2185b; }

.program-btn:nth-child(6) { background: #e0f2f1; border-color: #00796b; }
.program-btn:nth-child(6):hover { background: #b2dfdb; }
.program-btn:nth-child(6) i { color: #00796b; }

.program-btn:nth-child(7) { background: #fff8e1; border-color: #ffa000; }
.program-btn:nth-child(7):hover { background: #ffecb3; }
.program-btn:nth-child(7) i { color: #ffa000; }

.program-btn:nth-child(8) { background: #ffebee; border-color: #d32f2f; }
.program-btn:nth-child(8):hover { background: #ffcdd2; }
.program-btn:nth-child(8) i { color: #d32f2f; }

.program-btn:nth-child(9) { background: #f1f8e9; border-color: #689f38; }
.program-btn:nth-child(9):hover { background: #dcedc8; }
.program-btn:nth-child(9) i { color: #689f38; }

.program-btn:nth-child(10) { background: #e8eaf6; border-color: #3f51b5; }
.program-btn:nth-child(10):hover { background: #c5cae9; }
.program-btn:nth-child(10) i { color: #3f51b5; }

.program-btn:nth-child(11) { background: #f9fbe7; border-color: #827717; }
.program-btn:nth-child(11):hover { background: #f0f4c3; }
.program-btn:nth-child(11) i { color: #827717; }

.program-btn:nth-child(12) { background: #e0f7fa; border-color: #00acc1; }
.program-btn:nth-child(12):hover { background: #b2ebf2; }
.program-btn:nth-child(12) i { color: #00acc1; }

.program-btn:nth-child(13) { background: #f3e5f5; border-color: #8e24aa; }
.program-btn:nth-child(13):hover { background: #e1bee7; }
.program-btn:nth-child(13) i { color: #8e24aa; }

.program-btn:nth-child(14) { background: #e8eaf6; border-color: #5e35b1; }
.program-btn:nth-child(14):hover { background: #c5cae9; }
.program-btn:nth-child(14) i { color: #5e35b1; }

.program-btn:nth-child(15) { background: #fff8e1; border-color: #ffa000; }
.program-btn:nth-child(15):hover { background: #ffecb3; }
.program-btn:nth-child(15) i { color: #ffa000; }

.program-btn:nth-child(16) { background: #e0f2f1; border-color: #00897b; }
.program-btn:nth-child(16):hover { background: #b2dfdb; }
.program-btn:nth-child(16) i { color: #00897b; }

.program-btn:nth-child(17) { background: #fce4ec; border-color: #d81b60; }
.program-btn:nth-child(17):hover { background: #f8bbd9; }
.program-btn:nth-child(17) i { color: #d81b60; }

.program-btn:nth-child(18) { background: #f1f8e9; border-color: #689f38; }
.program-btn:nth-child(18):hover { background: #dcedc8; }
.program-btn:nth-child(18) i { color: #689f38; }

.program-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.program-btn i {
    font-size: 14px;
}

.program-btn span {
    font-size: 8px;
    color: #333;
    font-weight: 500;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

/* Tasks Card */
.tasks-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.tasks-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.tasks-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.view-all-link {
    color: #1a237e;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.view-all-link:hover {
    text-decoration: underline;
}

.tasks-list {
    padding: 0 20px 20px;
}

.task-item {
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.task-item:last-child {
    border-bottom: none;
}

.task-info h4 {
    margin: 0 0 4px;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

.task-info p {
    margin: 0;
    font-size: 12px;
    color: #666;
    line-height: 1.4;
}

/* Table */
.table-section {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.glass-header {
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.glass-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #333;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table th {
    text-align: left;
    padding: 12px 20px;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    border-bottom: 1px solid #f0f0f0;
    background: #fafafa;
}

.modern-table td {
    padding: 12px 20px;
    font-size: 13px;
    color: #333;
    border-bottom: 1px solid #f0f0f0;
}

.user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-avatar-sm {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e3f2fd;
    color: #1976d2;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.btn-text {
    color: #1a237e;
    font-weight: 500;
    text-decoration: none;
}

.btn-text:hover {
    text-decoration: underline;
}
</style>