<link rel="stylesheet" href="<?php echo base_url();?>template/css/font-icons/entypo/css/entypo.css">
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Noto+Sans:400,700,400italic">
<link rel="stylesheet" href="<?php echo base_url();?>template/css/bootstrap.css">
<link rel="stylesheet" href="<?php echo base_url();?>template/css/neon-core.css">
<link rel="stylesheet" href="<?php echo base_url();?>template/css/neon-theme.css">
<link rel="stylesheet" href="<?php echo base_url();?>template/css/neon-forms.css">
<link rel="stylesheet" href="<?php echo base_url();?>template/css/custom.css">

<?php if (isset($text_align) && $text_align == 'right-to-left') : ?>
    <link rel="stylesheet" href="<?php echo base_url();?>template/css/neon-rtl.css">
<?php endif; ?>

<script src="<?php echo base_url();?>template/js/jquery-1.11.0.min.js"></script>

<!--[if lt IE 9]><script src="assets/js/ie8-responsive-file-warning.js"></script><![endif]-->

<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->

<link rel="shortcut icon" href="<?php echo base_url();?>uploads/favicon.png">
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/font-icons/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/js/vertical-timeline/css/component.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/js/datatables/responsive/css/datatables.responsive.css">

<!-- FullCalendar -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        /* Color Palette - eCare Teal */
        --primary: #009688; /* Teal */
        --primary-dark: #00796b;
        --primary-light: #b2dfdb;
        --secondary: #263238; /* Dark Slate */
        
        --bg-body: #f3f4f6;
        --bg-card: #ffffff;
        
        --text-main: #1f2937;
        --text-muted: #6b7280;
        --text-light: #9ca3af;
        
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #3b82f6;
        
        /* Dimensions */
        --header-height: 60px; /* Reduced from 70px */
        --sidebar-width: 260px;
        --sidebar-collapsed-width: 80px;
        
        /* Styles */
        --radius-xl: 16px;
        --radius-lg: 12px;
        --radius-md: 8px;
        --radius-sm: 4px;
        
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        
        --font-main: 'Poppins', sans-serif;
        --transition: all 0.2s ease-in-out;
    }

    body {
        font-family: var(--font-main);
        background-color: var(--bg-body);
        color: var(--text-main);
        margin: 0;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    /* Layout Utilities */
    .main-content-wrapper {
        margin-left: var(--sidebar-width);
        padding: 10px; /* Reduced from 15px */
        padding-top: var(--header-height); /* Exact height, no gap */
        transition: var(--transition);
        min-height: 100vh;
    }

    body.sidebar-collapsed .main-content-wrapper {
        margin-left: var(--sidebar-collapsed-width);
    }

    /* Modern Card Style (Replaces Glass) */
    .glass-card {
        background: var(--bg-card);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(0,0,0,0.03);
        margin-bottom: 20px; /* Reduced from 24px */
        transition: var(--transition);
        overflow: hidden;
    }

    .glass-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .glass-header {
        padding: 15px 20px; /* Reduced from 20px 24px */
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: white;
    }

    .glass-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--secondary);
    }

    .glass-content {
        padding: 20px; /* Reduced from 24px */
    }

    /* Glass Tabs */
    .glass-tabs {
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 20px;
        display: flex;
        gap: 20px;
        padding: 0 20px;
    }

    .glass-tabs li {
        list-style: none;
        margin-bottom: -1px;
    }

    .glass-tabs li a {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 4px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 500;
        border-bottom: 2px solid transparent;
        transition: var(--transition);
        font-size: 14px;
        background: transparent !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
    }

    .glass-tabs li.active a,
    .glass-tabs li a:hover {
        color: var(--primary);
        border-bottom-color: var(--primary);
    }
    
    .glass-tabs li a i {
        font-size: 16px;
    }

    /* Glass Table */
    .glass-table-wrapper {
        overflow-x: auto;
        border-radius: var(--radius-lg);
        border: 1px solid #e5e7eb;
    }

    .glass-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .glass-table thead th {
        background: #f9fafb;
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .glass-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f3f4f6;
        color: var(--text-main);
        vertical-align: middle;
    }

    .glass-table tbody tr:last-child td {
        border-bottom: none;
    }

    .glass-table tbody tr:hover {
        background-color: #f9fafb;
    }

    /* Action Buttons in Table */
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        color: var(--text-muted);
        transition: var(--transition);
        margin: 0 2px;
        text-decoration: none !important;
    }

    .action-btn:hover {
        background: #f3f4f6;
        color: var(--primary);
    }

    .btn-edit:hover {
        color: var(--info);
        background: #eff6ff;
    }

    .btn-delete:hover {
        color: var(--danger);
        background: #fef2f2;
    }

    .glass-input, .glass-select, .glass-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e5e7eb;
        border-radius: var(--radius-md);
        background: #f9fafb;
        font-family: var(--font-main);
        font-size: 14px;
        color: var(--text-main);
        transition: var(--transition);
        box-sizing: border-box;
    }

    .glass-input:focus, .glass-select:focus, .glass-textarea:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 3px var(--primary-light);
    }

    /* Buttons */
    .glass-button {
        padding: 10px 20px;
        border-radius: var(--radius-md);
        font-weight: 500;
        font-size: 14px;
        cursor: pointer;
        transition: var(--transition);
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: white;
        color: var(--text-main);
        border: 1px solid #e5e7eb;
    }

    .glass-button:hover {
        background: #f9fafb;
        border-color: #d1d5db;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        border: none;
        box-shadow: 0 2px 4px rgba(0, 150, 136, 0.2);
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0, 150, 136, 0.3);
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }

    /* Scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }
</style>

<script>
    function checkDelete()
    {
        var chk=confirm("Are You Sure To Delete This !");
        if(chk)
        {
          return true;  
        }
        else{
            return false;
        }
    }
</script>