<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?php echo ('Login');?> | <?php echo $system_title;?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #008080;
            --secondary-color: #006666;
            --accent-color: #e74c3c;
            --text-color: #333333;
            --light-bg: #f5f7fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: var(--light-bg);
        }

        /* Main Container */
        .login-container {
            min-height: 100vh;
            display: flex;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            margin: 30px auto;
        }

        /* Left Column - Marketing/Branding */
        .login-left {
            flex: 1;
            background-color: var(--primary-color);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: rotate(45deg);
        }

        .login-left::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: rotate(-30deg);
        }

        .left-content {
            z-index: 1;
        }

        .left-content .download-text {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 10px;
        }

        .left-content h1 {
            font-size: 32px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .left-bottom-text {
            z-index: 1;
            font-size: 24px;
            font-weight: 600;
            line-height: 1.4;
            margin-top: 40px;
        }

        .hospital-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
            margin: 30px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.2);
        }

        /* Right Column - Login Form */
        .login-right {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        /* Login Card */
        .login-card {
            background: white;
            border-radius: 0;
            padding: 0;
            width: 100%;
            max-width: 450px;
            box-shadow: none;
            border: none;
        }

        .login-header {
            text-align: left;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: var(--text-color);
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #6c757d;
            font-size: 16px;
            margin: 0;
        }

        .system-logo {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 0 20px 0;
            color: white;
            font-size: 20px;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            height: 52px;
            background: #f8f9fa;
        }

        .form-select {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            height: 52px;
            background: #f8f9fa;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.1);
            background: white;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-size: 18px;
            transition: color 0.3s ease;
            z-index: 10;
            pointer-events: none;
        }

        .form-control:focus + .input-icon, .form-select:focus + .input-icon {
            color: var(--primary-color);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 128, 128, 0.3);
        }

        .btn-login:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 128, 128, 0.4);
        }

        .forgot-password {
            text-align: center;
            margin-top: 20px;
            display: none;
        }

        .forgot-password a {
            color: #6c757d;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: var(--primary-color);
        }

        /* Right Side Branding */
        .brand-content {
            text-align: center;
            padding: 40px;
        }

        .brand-circle {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 40px;
            position: relative;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .brand-icons {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .brand-icon {
            position: absolute;
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-size: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .brand-icon:nth-child(1) { top: 10%; left: 50%; transform: translateX(-50%); }
        .brand-icon:nth-child(2) { top: 25%; right: 15%; }
        .brand-icon:nth-child(3) { top: 50%; right: 10%; transform: translateY(-50%); }
        .brand-icon:nth-child(4) { bottom: 25%; right: 15%; }
        .brand-icon:nth-child(5) { bottom: 10%; left: 50%; transform: translateX(-50%); }
        .brand-icon:nth-child(6) { bottom: 25%; left: 15%; }
        .brand-icon:nth-child(7) { top: 50%; left: 10%; transform: translateY(-50%); }
        .brand-icon:nth-child(8) { top: 25%; left: 15%; }

        .brand-text h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .brand-text p {
            font-size: 18px;
            opacity: 0.9;
            margin: 0;
        }

        /* Language Selector */
        .lang-selector {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .lang-btn {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(0, 0, 0, 0.1);
            color: #333;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .lang-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                margin: 0;
                border-radius: 0;
                max-width: 100%;
            }
            
            .login-left {
                display: none;
            }
            
            .login-right {
                padding: 20px;
            }
            
            .login-card {
                padding: 0;
            }
            
            .lang-selector {
                position: fixed;
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Main Container -->
    <div class="login-container">
        
        <!-- Left Column - Marketing/Branding -->
        <div class="login-left">
            <div class="left-content">
                <div class="download-text">Download the App</div>
                <h1>Book Appointments with doctors at the comfort of your home</h1>
                
                <!-- Hospital Image -->
                <!-- Try multiple image sources with fallbacks -->
                <img src="<?php echo base_url();?>uploads/GM_Hospital.jpg" alt="GM Hospital" class="hospital-image" 
                     onerror="this.src='<?php echo base_url();?>system/images/GM_Hospital.jpg'; this.onerror=function(){this.src='../../system/images/GM_Hospital.jpg'; this.onerror=function(){this.src='<?php echo base_url();?>system/images/gm_hospital.jpeg'; this.onerror=function(){this.src='https://via.placeholder.com/400x250/008080/ffffff?text=GM+Hospital';};};};">
            </div>
            
            <div class="left-bottom-text">
                Health care and Health staff management
            </div>
        </div>

        <!-- Right Column - Login Form -->
        <div class="login-right">
            
            <!-- Language Selector -->
            <div class="lang-selector dropdown">
                <a href="#" class="lang-btn dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-globe"></i> Language
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php
                    $fields = $this->db->list_fields('language');
                    foreach ($fields as $field) {
                        if($field == 'phrase_id' || $field == 'phrase') continue;
                    ?>
                        <li>
                            <a href="<?php echo base_url();?>index.php?multilanguage/select_language/<?php echo $field;?>">
                                <?php echo $field;?>
                                <?php if($this->session->userdata('current_language') == $field):?>
                                    <i class="fas fa-check"></i>
                                <?php endif;?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>

            <div class="login-card">
                <div class="login-header">
                    <div class="system-logo">
                        <i class="fas fa-hospital-user"></i>
                    </div>
                    <h2><?php echo $system_name;?></h2>
                    <p><?php echo ('Login to your account');?></p>
                </div>

                <?php if($this->session->flashdata('flash_message') != ""):?>
                <div class="alert alert-danger text-center" style="margin-bottom: 20px; border-radius: 10px;">
                    <?php echo $this->session->flashdata('flash_message');?>
                </div>
                <?php endif;?>

                <?php if($this->session->flashdata('password_updated') != ""):?>
                <div class="alert alert-success alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index: 9999; min-width: 400px;">
                    <div class="d-flex align-items-center justify-content-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <div class="text-center">
                            <strong>Password updated successfully!</strong><br>
                            <small>You can now login with your new password.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif;?>

                <?php echo form_open('login' , array('class' => 'login-form', 'id' => 'loginForm'));?>
                    
                    <div class="form-group">
                        <select class="form-select" name="login_type" required>
                            <option value=""><?php echo ('Select Account Type');?></option>
                            <option value="admin"><?php echo ('Admin');?></option>
                            <option value="doctor"><?php echo ('Doctor');?></option>
                            <option value="patient"><?php echo ('Patient');?></option>
                            <option value="nurse"><?php echo ('Nurse');?></option>
                            <option value="pharmacist"><?php echo ('Pharmacist');?></option>
                            <option value="laboratorist"><?php echo ('Laboratorist');?></option>
                            <option value="accountant"><?php echo ('Accountant');?></option>
                        </select>
                        <i class="fas fa-user-tag input-icon"></i>
                    </div>

                    <div class="form-group">
                        <input type="text" name="email" class="form-control" placeholder="<?php echo ('Email');?>" required>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="<?php echo ('Password');?>" required>
                        <i class="fas fa-lock input-icon"></i>
                    </div>

                    <button type="submit" class="btn-login" id="loginBtn">
                        <?php echo ('Login');?> <i class="fas fa-arrow-right" style="margin-left: 5px;"></i>
                    </button>

                    <button type="button" class="btn btn-outline-secondary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modal-simple">
                        <i class="fas fa-key"></i> <?php echo ('Reset Password');?>
                    </button>

                    <div class="forgot-password" id="forgotPassword" style="<?php if($this->session->flashdata('flash_message') != "") echo 'display: block;'; ?>">
                        <a href="#modal-simple" data-bs-toggle="modal">
                            <?php echo ('Forgot Password?');?>
                        </a>
                    </div>

                <?php echo form_close();?>
            </div>
        </div>
        
    </div>

    <!-----------password reset form ------>
    <div class="modal fade" id="modal-simple" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo ('Reset Password');?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php echo form_open('login/reset_password', array('id' => 'resetPasswordForm'));?>
                        <div class="mb-3">
                            <label class="form-label"><?php echo ('Select Account Type');?></label>
                            <select class="form-select" name="account_type" required>
                                <option value=""><?php echo ('Select Account Type');?></option>
                                <option value="admin"><?php echo ('Admin');?></option>
                                <option value="doctor"><?php echo ('Doctor');?></option>
                                <option value="patient"><?php echo ('Patient');?></option>
                                <option value="nurse"><?php echo ('Nurse');?></option>
                                <option value="pharmacist"><?php echo ('Pharmacist');?></option>
                                <option value="laboratorist"><?php echo ('Laboratorist');?></option>
                                <option value="accountant"><?php echo ('Accountant');?></option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?php echo ('Email');?></label>
                            <input type="email" name="email" class="form-control" placeholder="<?php echo ('Email');?>" required/>
                        </div>
                        
                        <!-- New Password Fields -->
                        <div class="mb-3">
                            <label class="form-label"><?php echo ('New Password');?></label>
                            <input type="password" name="new_password" class="form-control" placeholder="<?php echo ('Enter New Password');?>" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?php echo ('Confirm Password');?></label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="<?php echo ('Confirm New Password');?>" />
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><?php echo ('Reset Password');?></button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo ('Cancel');?></button>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Handle image loading errors
            $('.hospital-image').on('error', function() {
                $(this).attr('src', 'https://via.placeholder.com/400x250/008080/ffffff?text=GM+Hospital');
            });
            
            // Auto-dismiss success popup after 3 seconds
            setTimeout(function() {
                $('.alert-success').alert('close');
            }, 3000);
            
            // Initialize Bootstrap dropdowns
            var dropdownTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'))
            var dropdownList = dropdownTriggerList.map(function (dropdownTriggerEl) {
                return new bootstrap.Dropdown(dropdownTriggerEl)
            });
            
            // Form validation
            $('#loginForm').on('submit', function(e) {
                var loginType = $('select[name="login_type"]').val();
                var email = $('input[name="email"]').val();
                var password = $('input[name="password"]').val();
                
                // Remove previous error states
                $('.form-control, .form-select').removeClass('is-invalid');
                
                // Validate fields
                var isValid = true;
                
                if (!loginType) {
                    $('select[name="login_type"]').addClass('is-invalid');
                    isValid = false;
                }
                
                if (!email) {
                    $('input[name="email"]').addClass('is-invalid');
                    isValid = false;
                }
                
                if (!password) {
                    $('input[name="password"]').addClass('is-invalid');
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
                
                // Show forgot password link after attempt
                $('#forgotPassword').show();
            });
            
            // Clear error states on input
            $('.form-control, .form-select').on('input change', function() {
                $(this).removeClass('is-invalid');
            });
            
            <?php if($this->session->flashdata('flash_message') != ""):?>
                // Show error notification
                $(document).ready(function() {
                    var alertHtml = '<div class="alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index: 9999;">' +
                                  '<?php echo $this->session->flashdata('flash_message');?>' +
                                  '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                                  '</div>';
                    $('body').prepend(alertHtml);
                    
                    // Auto-dismiss after 5 seconds
                    setTimeout(function() {
                        $('.alert').alert('close');
                    }, 5000);
                });
            <?php endif;?>
        });
    </script>

    <style>
        .is-invalid {
            border-color: #dc3545 !important;
        }
        
        .is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }
    </style>

</body>
</html>