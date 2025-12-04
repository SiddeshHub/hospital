<link rel="stylesheet" href="<?php echo base_url(); ?>template/css/patient-form.css">
<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-user"></i>
            <?php echo ('Manage Patient');?>
        </h3>
        <?php if(!isset($edit_profile)):?>
        <a href="javascript:;" onclick="toggle_add_patient()" class="glass-button btn-primary" style="height: 35px;" id="add-patient-btn">
            <i class="icon-plus"></i> <?php echo ('Add Patient');?>
        </a>
        <?php endif;?>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Patient');?>
                </a>
            </li>
            <li>
                <a href="<?php echo base_url();?>index.php?admin/manage_patient" class="nav-tab">
                    <i class="icon-arrow-left"></i> <?php echo ('Back to List');?>
                </a>
            </li>
            <?php else:?>
            <li class="active">
                <a href="#list" data-toggle="tab" class="nav-tab active">
                    <i class="icon-align-justify"></i> <?php echo ('Patient List');?>
                </a>
            </li>
            <?php endif;?>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_patient/edit/do_update/'.$row['patient_id'] , array('class' => 'glass-form'));?>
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
                        <label class="form-label"><?php echo ('Sex');?></label>
                        <select name="sex" class="glass-select">
                            <option value="male" <?php if($row['sex']=='male')echo 'selected';?>><?php echo ('Male');?></option>
                            <option value="female" <?php if($row['sex']=='female')echo 'selected';?>><?php echo ('Female');?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Birth Date');?></label>
                        <input type="text" class="glass-input datepicker" name="birth_date" value="<?php echo $row['birth_date'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Age');?></label>
                        <input type="number" class="glass-input" name="age" value="<?php echo $row['age'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Blood Group');?></label>
                        <select name="blood_group" class="glass-select">
                            <option value="A+" <?php if($row['blood_group']=='A+')echo 'selected';?>>A+</option>
                            <option value="A-" <?php if($row['blood_group']=='A-')echo 'selected';?>>A-</option>
                            <option value="B+" <?php if($row['blood_group']=='B+')echo 'selected';?>>B+</option>
                            <option value="B-" <?php if($row['blood_group']=='B-')echo 'selected';?>>B-</option>
                            <option value="AB+" <?php if($row['blood_group']=='AB+')echo 'selected';?>>AB+</option>
                            <option value="AB-" <?php if($row['blood_group']=='AB-')echo 'selected';?>>AB-</option>
                            <option value="O+" <?php if($row['blood_group']=='O+')echo 'selected';?>>O+</option>
                            <option value="O-" <?php if($row['blood_group']=='O-')echo 'selected';?>>O-</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Patient');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <?php if(!isset($edit_profile)):?>
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper" id="patient_list_view">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="patientsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Patient Name');?></div></th>
                                <th><div><?php echo ('Age');?></div></th>
                                <th><div><?php echo ('Sex');?></div></th>
                                <th><div><?php echo ('Blood Group');?></div></th>
                                <th><div><?php echo ('Birth Date');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($patients as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['age'];?></td>
                                <td><?php echo $row['sex'];?></td>
                                <td><?php echo $row['blood_group'];?></td>
                                <td><?php echo $row['birth_date'];?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_patient/edit/<?php echo $row['patient_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_patient/delete/<?php echo $row['patient_id'];?>" onclick="return confirm('delete?')"
                                        class="action-btn btn-delete" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>">
                                        <i class="icon-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
                
                <!----ADD PATIENT FORM STARTS--->
                <div id="add_patient_form" style="display:none;">
                    <div class="form-header">
                        <h4><i class="icon-user-plus"></i> <?php echo ('Add New Patient');?></h4>
                        <p class="form-description">Please fill in the patient details below. All fields marked with * are required.</p>
                    </div>
                    
                    <?php echo form_open('admin/manage_patient/create/' , array('class' => 'glass-form', 'id' => 'patientForm'));?>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-user"></i> <?php echo ('Name');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-user input-icon"></i>
                                <input type="text" class="glass-input validate[required]" name="name" id="patientName" placeholder="Enter patient's full name"/>
                            </div>
                            <span class="field-error" id="nameError"></span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-envelope"></i> <?php echo ('Email');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-envelope input-icon"></i>
                                <input type="email" class="glass-input validate[required,custom[email]]" name="email" id="patientEmail" placeholder="patient@example.com"/>
                            </div>
                            <span class="field-error" id="emailError"></span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label class="form-label">
                                <i class="icon-home"></i> <?php echo ('Address');?>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-home input-icon"></i>
                                <textarea class="glass-input" name="address" id="patientAddress" placeholder="Enter complete address" rows="2"></textarea>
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
                                <input type="tel" class="glass-input validate[custom[phone]]" name="phone" id="patientPhone" placeholder="+1 (555) 123-4567"/>
                            </div>
                            <span class="field-error" id="phoneError"></span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-user"></i> <?php echo ('Sex');?> <span class="required">*</span>
                            </label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="sex" value="male" class="glass-radio" checked>
                                    <span class="radio-custom"></span>
                                    <i class="icon-male"></i> <?php echo ('Male');?>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="sex" value="female" class="glass-radio">
                                    <span class="radio-custom"></span>
                                    <i class="icon-female"></i> <?php echo ('Female');?>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-calendar"></i> <?php echo ('Birth Date');?>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-calendar input-icon"></i>
                                <input type="date" class="glass-input datepicker" name="birth_date" id="birthDate" onchange="calculateAge()"/>
                            </div>
                            <span class="field-hint">Age will be calculated automatically</span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-clock"></i> <?php echo ('Age');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-clock input-icon"></i>
                                <input type="number" class="glass-input validate[required,min[1],max[150]]" name="age" id="patientAge" placeholder="Age in years" min="1" max="150"/>
                            </div>
                            <span class="field-error" id="ageError"></span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-tint"></i> <?php echo ('Blood Group');?> <span class="required">*</span>
                            </label>
                            <div class="select-with-icon">
                                <i class="icon-tint select-icon"></i>
                                <select name="blood_group" class="glass-select" id="bloodGroup">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                </select>
                            </div>
                            <span class="field-error" id="bloodGroupError"></span>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-label">
                                <i class="icon-lock"></i> <?php echo ('Password');?> <span class="required">*</span>
                            </label>
                            <div class="input-with-icon">
                                <i class="icon-lock input-icon"></i>
                                <input type="password" class="glass-input validate[required,min[6]]" name="password" id="patientPassword" placeholder="Min 6 characters"/>
                                <button type="button" class="password-toggle" onclick="togglePassword('patientPassword')">
                                    <i class="icon-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary" id="submitBtn">
                            <i class="icon-save"></i> <?php echo ('Add Patient Details');?>
                        </button>
                        <button type="button" class="glass-button btn-secondary" onclick="resetForm()">
                            <i class="icon-refresh"></i> <?php echo ('Reset');?>
                        </button>
                        <button type="button" class="glass-button btn-cancel" onclick="toggle_add_patient()">
                            <i class="icon-cancel"></i> <?php echo ('Cancel');?>
                        </button>
                    </div>
                    
                    <?php echo form_close();?>
                </div>
                <!----ADD PATIENT FORM ENDS--->
            </div>
            <?php endif;?>
            <!----TABLE LISTING ENDS--->
        </div>
    </div>
</div>
</div>

<script>
$(document).ready(function() {
    $('#patientsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
    
    // Initialize form validation
    $('#patientForm').submit(function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }
    });
    
    // Real-time validation
    $('#patientName').on('input', function() {
        validateName();
    });
    
    $('#patientEmail').on('input', function() {
        validateEmail();
    });
    
    $('#patientPhone').on('input', function() {
        validatePhone();
    });
    
    $('#patientAge').on('input', function() {
        validateAge();
    });
    
    $('#bloodGroup').on('change', function() {
        validateBloodGroup();
    });
    
    $('#patientPassword').on('input', function() {
        checkPasswordStrength();
    });
});

function toggle_add_patient() {
    var list_view = document.getElementById('patient_list_view');
    var form_view = document.getElementById('add_patient_form');
    var btn = document.getElementById('add-patient-btn');
    
    if (list_view.style.display !== 'none') {
        list_view.style.display = 'none';
        form_view.style.display = 'block';
        btn.innerHTML = '<i class="icon-align-justify"></i> <?php echo ("Patient List");?>';
        // Animate form appearance
        $(form_view).hide().fadeIn(300);
    } else {
        list_view.style.display = 'block';
        form_view.style.display = 'none';
        btn.innerHTML = '<i class="icon-plus"></i> <?php echo ("Add Patient");?>';
        resetForm();
    }
}

function calculateAge() {
    var birthDate = document.getElementById('birthDate').value;
    if (birthDate) {
        var today = new Date();
        var birthDateObj = new Date(birthDate);
        var age = today.getFullYear() - birthDateObj.getFullYear();
        var monthDiff = today.getMonth() - birthDateObj.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDateObj.getDate())) {
            age--;
        }
        
        document.getElementById('patientAge').value = age;
    }
}

function togglePassword(fieldId) {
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

function checkPasswordStrength() {
    var password = document.getElementById('patientPassword').value;
    var strengthDiv = document.getElementById('passwordStrength');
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

function validateForm() {
    var isValid = true;
    
    if (!validateName()) isValid = false;
    if (!validateEmail()) isValid = false;
    if (!validatePhone()) isValid = false;
    if (!validateAge()) isValid = false;
    if (!validateBloodGroup()) isValid = false;
    
    return isValid;
}

function validateName() {
    var name = document.getElementById('patientName').value.trim();
    var errorDiv = document.getElementById('nameError');
    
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

function validateEmail() {
    var email = document.getElementById('patientEmail').value.trim();
    var errorDiv = document.getElementById('emailError');
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!emailRegex.test(email)) {
        errorDiv.textContent = 'Please enter a valid email address';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validatePhone() {
    var phone = document.getElementById('patientPhone').value.trim();
    var errorDiv = document.getElementById('phoneError');
    
    if (phone && !/^[+]?[\d\s\-\(\)]+$/.test(phone)) {
        errorDiv.textContent = 'Please enter a valid phone number';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validateAge() {
    var age = document.getElementById('patientAge').value;
    var errorDiv = document.getElementById('ageError');
    
    if (!age || age < 1 || age > 150) {
        errorDiv.textContent = 'Age must be between 1 and 150';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function validateBloodGroup() {
    var bloodGroup = document.getElementById('bloodGroup').value;
    var errorDiv = document.getElementById('bloodGroupError');
    
    if (!bloodGroup) {
        errorDiv.textContent = 'Please select a blood group';
        return false;
    }
    
    errorDiv.textContent = '';
    return true;
}

function resetForm() {
    document.getElementById('patientForm').reset();
    document.querySelectorAll('.field-error').forEach(function(el) {
        el.textContent = '';
    });
    document.getElementById('passwordStrength').textContent = '';
    document.getElementById('passwordStrength').className = 'password-strength';
}
</script>