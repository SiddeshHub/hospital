<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-user"></i>
            <?php echo ('Manage Profile');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <li class="active">
                <a href="#list" data-toggle="tab" class="nav-tab active">
                    <i class="icon-align-justify"></i> <?php echo ('Manage Profile');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <div class="tab-pane active" id="list">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_profile/update_profile_info/' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Name');?></label>
                        <input type="text" class="glass-input" name="name" value="<?php echo $row['name'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Email');?></label>
                        <input type="text" class="glass-input" name="email" value="<?php echo $row['email'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Address');?></label>
                        <input type="text" class="glass-input" name="address" value="<?php echo $row['address'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Phone');?></label>
                        <input type="text" class="glass-input" name="phone" value="<?php echo $row['phone'];?>"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Update Profile');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <!----EDITING FORM ENDS--->
        </div>
    </div>
</div>

<div class="glass-card" style="margin-top: 20px;">
    <div class="glass-header">
        <h3>
            <i class="icon-lock"></i>
            <?php echo ('Change Password');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <li class="active">
                <a href="#password" data-toggle="tab" class="nav-tab active">
                    <i class="icon-lock"></i> <?php echo ('Change Password');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <div class="tab-pane active" id="password">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_profile/change_password/' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Password');?></label>
                        <input type="password" class="glass-input" name="password" value=""/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('New Password');?></label>
                        <input type="password" class="glass-input" name="new_password" value=""/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Confirm new password');?></label>
                        <input type="password" class="glass-input" name="confirm_new_password" value=""/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Update password');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <!----EDITING FORM ENDS--->
        </div>
    </div>
</div>
</div>