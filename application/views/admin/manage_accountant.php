<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-money"></i>
            <?php echo ('Manage Accountant');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Accountant');?>
                </a>
            </li>
            <?php endif;?>
            <li class="<?php if(!isset($edit_profile))echo 'active';?>">
                <a href="#list" data-toggle="tab" class="nav-tab <?php if(!isset($edit_profile))echo 'active';?>">
                    <i class="icon-align-justify"></i> <?php echo ('Accountant List');?>
                </a>
            </li>
            <li>
                <a href="#add" data-toggle="tab" class="nav-tab">
                    <i class="icon-plus"></i> <?php echo ('Add Accountant');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_accountant/edit/do_update/'.$row['accountant_id'] , array('class' => 'glass-form'));?>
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
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Accountant');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <div class="tab-pane <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="accountantsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Accountant Name');?></div></th>
                                <th><div><?php echo ('Email');?></div></th>
                                <th><div><?php echo ('Address');?></div></th>
                                <th><div><?php echo ('Phone');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($accountants as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['email'];?></td>
                                <td><?php echo $row['address'];?></td>
                                <td><?php echo $row['phone'];?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_accountant/edit/<?php echo $row['accountant_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_accountant/delete/<?php echo $row['accountant_id'];?>" onclick="return confirm('delete?')"
                                        class="action-btn btn-delete" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Delete');?>">
                                        <i class="icon-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!----TABLE LISTING ENDS--->

            <!----CREATION FORM STARTS---->
            <div class="tab-pane" id="add">
                <?php echo form_open('admin/manage_accountant/create/' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Name');?></label>
                        <input type="text" class="glass-input validate[required]" name="name"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Email');?></label>
                        <input type="text" class="glass-input validate[required]" name="email"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Password');?></label>
                        <input type="password" class="glass-input validate[required]" name="password"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Address');?></label>
                        <input type="text" class="glass-input" name="address"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Phone');?></label>
                        <input type="text" class="glass-input" name="phone"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Add Accountant');?></button>
                    </div>
                <?php echo form_close();?>                
            </div>
            <!----CREATION FORM ENDS--->
        </div>
    </div>
</div>
</div>

<script>
$(document).ready(function() {
    $('#accountantsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>