<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-sitemap"></i>
            <?php echo ('Manage Department');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Department');?>
                </a>
            </li>
            <?php endif;?>
            <li class="<?php if(!isset($edit_profile))echo 'active';?>">
                <a href="#list" data-toggle="tab" class="nav-tab <?php if(!isset($edit_profile))echo 'active';?>">
                    <i class="icon-align-justify"></i> <?php echo ('Department List');?>
                </a>
            </li>
            <li>
                <a href="#add" data-toggle="tab" class="nav-tab">
                    <i class="icon-plus"></i> <?php echo ('Add Department');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_department/edit/do_update/'.$row['department_id'] , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Department Name');?></label>
                        <input type="text" class="glass-input validate[required]" name="name" value="<?php echo $row['name'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Department Description');?></label>
                        <input type="text" class="glass-input" name="description" value="<?php echo $row['description'];?>"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Department');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <div class="tab-pane <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="departmentsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Department Name');?></div></th>
                                <th><div><?php echo ('Description');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($departments as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['description'];?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_department/edit/<?php echo $row['department_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_department/delete/<?php echo $row['department_id'];?>" onclick="return confirm('delete?')"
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
                <?php echo form_open('admin/manage_department/create' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Department Name');?></label>
                        <input type="text" class="glass-input validate[required]" name="name"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Department Description');?></label>
                        <input type="text" class="glass-input" name="description"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Add Department');?></button>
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
    $('#departmentsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>