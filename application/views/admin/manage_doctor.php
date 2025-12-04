<link rel="stylesheet" href="<?php echo base_url(); ?>template/css/patient-form.css">
<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-user-md"></i>
            <?php echo ('Manage Doctor');?>
        </h3>
        <?php if(!isset($edit_profile)):?>
        <a href="javascript:;" onclick="toggle_add_doctor()" class="glass-button btn-primary" style="height: 35px;" id="add-doctor-btn">
            <i class="icon-plus"></i> <?php echo ('Add Doctor');?>
        </a>
        <?php endif;?>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START-------
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Doctor');?>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url();?>index.php?admin/manage_doctor" class="nav-tab">
                    <i class="icon-arrow-left"></i> <?php echo ('Back to List');?>
                </a>
            </li>
            <?php else:?>
            <li class="active">
                <a href="#list" data-toggle="tab" class="nav-tab active">
                    <i class="icon-align-justify"></i> <?php echo ('Doctor List');?>
                </a>
            </li>
            <?php endif;?>
        </ul>
        <!------CONTROL TABS END-------
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_doctor/edit/do_update/'.$row['doctor_id'] , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Name');?></label>
                        <input type="text" class="glass-input validate[required]" name="name" value="<?php echo $row['name'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Email');?></label>
                        <input type="text" class="glass-input validate[required]" name="email" value="<?php echo $row['email'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Password');?></label>
                        <input type="password" class="glass-input validate[required]" name="password" value="<?php echo $row['password'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Address');?></label>
                        <input type="text" class="glass-input" name="address" value="<?php echo $row['address'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Phone');?></label>
                        <input type="text" class="glass-input" name="phone" value="<?php echo $row['phone'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Department');?></label>
                        <select name="department_id" class="glass-select">
                            <?php 
                            $departments = $this->db->get('department')->result_array();
                            foreach($departments as $row2):
                            ?>
                                <option value="<?php echo $row2['department_id'];?>"
                                    <?php if($row['department_id'] == $row2['department_id'])echo 'selected';?>>
                                    <?php echo $row2['name'];?>
                                </option>
                            <?php
                            endforeach;
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Profile');?></label>
                        <input type="text" class="glass-input" name="profile" value="<?php echo $row['profile'];?>"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Doctor');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <?php if(!isset($edit_profile)):?>
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper" id="doctor_list_view">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="doctorsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Doctor Name');?></div></th>
                                <th><div><?php echo ('Department');?></div></th>
                                <th><div><?php echo ('Email');?></div></th>
                                <th><div><?php echo ('Phone');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($doctors as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $this->crud_model->get_type_name_by_id('department',$row['department_id']);?></td>
                                <td><?php echo $row['email'];?></td>
                                <td><?php echo $row['phone'];?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_doctor/edit/<?php echo $row['doctor_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_doctor/delete/<?php echo $row['doctor_id'];?>" onclick="return confirm('delete?')"
                                        class="action-btn btn-delete" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>">
                                        <i class="icon-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
                
                <!----ADD DOCTOR FORM STARTS--->
                <div id="add_doctor_form" style="display:none;">
                    <div class="form-header">
                        <h4><i class="icon-user-md"></i> <?php echo ('Add New Doctor');?></h4>
                        <p class="form-description">Please fill in the doctor details below. All fields marked with * are required.</p>
                    </div>
                    
                    <?php echo form_open('admin/manage_doctor/create/' , array('class' => 'glass-form', 'id' => 'doctorForm'));?>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-user-md"></i> <?php echo ('Name');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-user-md input-icon"></i>
                                <input type="text" class="glass-input validate[required]" name="name" id="doctorName" placeholder="Enter doctor's full name"/>
                            </div>
                            <span class="field-error" id="doctorNameError"></span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-envelope"></i> <?php echo ('Email');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-envelope input-icon"></i>
                                <input type="email" class="glass-input validate[required,custom[email]]" name="email" id="doctorEmail" placeholder="doctor@example.com"/>
                            </div>
                            <span class="field-error" id="doctorEmailError"></span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label class="form-label">
                                <i class="icon-home"></i> <?php echo ('Address');?>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-home input-icon"></i>
                                <textarea class="glass-input" name="address" id="doctorAddress" placeholder="Enter complete address" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-phone"></i> <?php echo ('Phone');?>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-phone input-icon"></i>
                                <input type="tel" class="glass-input validate[custom[phone]]" name="phone" id="doctorPhone" placeholder="+1 (555) 123-4567"/>
                            </div>
                            <span class="field-error" id="doctorPhoneError"></span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-hospital"></i> <?php echo ('Department');?> <span class="required">*</span>
                            </label>
                            <div class="select-with-icon">
                                <i class="icon-hospital select-icon"></i>
                                <select name="department_id" class="glass-select" id="department">
                                    <option value="">Select Department</option>
                                    <?php 
                                    $departments = $this->db->get('department')->result_array();
                                    foreach($departments as $row):
                                    ?>
                                        <option value="<?php echo $row['department_id'];?>"><?php echo $row['name'];?></option>
                                    <?php
                                    endforeach;
                                    ?>
                                </select>
                            </div>
                            <span class="field-error" id="departmentError"></span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-user"></i> <?php echo ('Profile');?>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-user input-icon"></i>
                                <input type="text" class="glass-input" name="profile" id="doctorProfile" placeholder="Professional profile/title"/>
                            </div>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-lock"></i> <?php echo ('Password');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-lock input-icon"></i>
                                <input type="password" class="glass-input validate[required,min[6]]" name="password" id="doctorPassword" placeholder="Min 6 characters"/>
                                <button type="button" class="password-toggle" onclick="toggleDoctorPassword('doctorPassword')">
                                    <i class="icon-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="doctorPasswordStrength"></div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary" id="submitDoctorBtn">
                            <i class="icon-save"></i> <?php echo ('Add Doctor Details');?>
                        </button>
                        <button type="button" class="glass-button btn-secondary" onclick="resetDoctorForm()">
                            <i class="icon-refresh"></i> <?php echo ('Reset');?>
                        </button>
                        <button type="button" class="glass-button btn-cancel" onclick="toggle_add_doctor()">
                            <i class="icon-cancel"></i> <?php echo ('Cancel');?>
                        </button>
                    </div>
                    
                    <?php echo form_close();?>
                </div>
                <!----ADD DOCTOR FORM ENDS--->
            </div>
            <?php endif;?>
            <!----TABLE LISTING ENDS--->
        </div>
    </div>
</div>
</div>

<script>
$(document).ready(function() {
    $('#doctorsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
    
    // Initialize form validation
    $('#doctorForm').submit(function(e) {
        if (!validateDoctorForm()) {
            e.preventDefault();
            return false;
        }
    });
    
    // Real-time validation
    $('#doctorName').on('input', function() {
        validateDoctorName();
    });
    
    $('#doctorEmail').on('input', function() {
        validateDoctorEmail();
    });
    
    $('#doctorPhone').on('input', function() {
        validateDoctorPhone();
    });
    
    $('#department').on('change', function() {
        validateDepartment();
    });
    
    $('#doctorPassword').on('input', function() {
        checkDoctorPasswordStrength();
    });
});

function toggle_add_doctor() {
    var list_view = document.getElementById('doctor_list_view');
    var form_view = document.getElementById('add_doctor_form');
    var btn = document.getElementById('add-doctor-btn');
    
    if (list_view.style.display !== 'none') {
        list_view.style.display = 'none';
        form_view.style.display = 'block';
        btn.innerHTML = '<i class="icon-align-justify"></i> <?php echo ("Doctor List");?>';
        // Animate form appearance
        $(form_view).hide().fadeIn(300);
    } else {
        list_view.style.display = 'block';
        form_view.style.display = 'none';
        btn.innerHTML = '<i class="icon-plus"></i> <?php echo ("Add Doctor");?>';
        resetDoctorForm();
    }
}

function toggleDoctorPassword(fieldId) {
    var field = document.getElementById(fieldId);
    var toggleBtn = field.nextElementSibling;
    
    if (field.type === 'password') {
        field.type = 'text';
        toggleBtn.innerHTML = '<i class="icon-eye-off"></i>';
    } else {
        field.type = 'password';
        toggleBtn.innerHTML = '<i class="icon-eye"></i>';
    }
}

function checkDoctorPasswordStrength() {
    var password = document.getElementById('doctorPassword').value;
    var strengthDiv = document.getElementById('doctorPasswordStrength');
    var strength = 0;
    
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^a-zA-Z0-9]/.test(password)) strength++;
    
    var strengthText = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'][strength];
    var strengthClass = ['strength-very-weak', 'strength-weak', 'strength-fair', 'strength-good', 'strength-strong'][strength];
    
    strengthDiv.className = 'password-strength ' + strengthClass;
    strengthDiv.textContent = strengthText;
}

function validateDoctorForm() {
    var isValid = true;
    
    if (!validateDoctorName()) isValid = false;
    if (!validateDoctorEmail()) isValid = false;
    if (!validateDoctorPhone()) isValid = false;
    if (!validateDepartment()) isValid = false;
    
    return isValid;
}

function validateDoctorName() {
    var name = document.getElementById('doctorName').value.trim();
    var errorDiv = document.getElementById('doctorNameError');
    
    if (name.length < 2) {
        errorDiv.textContent = 'Name must be at least 2 characters long';
        return false;
    }
    
    if (!/^[a-zA-Z\s]+$/.test(name)) {
        errorDiv.textContent = 'Name should only contain letters and spaces';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validateDoctorEmail() {
    var email = document.getElementById('doctorEmail').value.trim();
    var errorDiv = document.getElementById('doctorEmailError');
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!emailRegex.test(email)) {
        errorDiv.textContent = 'Please enter a valid email address';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validateDoctorPhone() {
    var phone = document.getElementById('doctorPhone').value.trim();
    var errorDiv = document.getElementById('doctorPhoneError');
    
    if (phone && !/^[+]?[\d\s\-\(\)]+$/.test(phone)) {
        errorDiv.textContent = 'Please enter a valid phone number';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validateDepartment() {
    var department = document.getElementById('department').value;
    var errorDiv = document.getElementById('departmentError');
    
    if (!department) {
        errorDiv.textContent = 'Please select a department';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function resetDoctorForm() {
    document.getElementById('doctorForm').reset();
    document.querySelectorAll('.field-error').forEach(function(el) {
        el.textContent = '';
    });
    document.getElementById('doctorPasswordStrength').textContent = '';
    document.getElementById('doctorPasswordStrength').className = 'password-strength';
}
</script>