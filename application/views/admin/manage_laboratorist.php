<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-beaker"></i>
            <?php echo ('Manage Laboratorist');?>
        </h3>
        <?php if(!isset($edit_profile)):?>
        <a href="javascript:;" onclick="jQuery('#modal-add').modal('show', {backdrop: 'static'});" class="glass-button btn-primary" style="height: 35px;">
            <i class="icon-plus"></i> <?php echo ('Add Laboratorist');?>
        </a>
        <?php endif;?>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Laboratorist');?>
                </a>
            </li>
            <?php endif;?>
            <li class="<?php if(!isset($edit_profile))echo 'active';?>">
                <a href="#list" data-toggle="tab" class="nav-tab <?php if(!isset($edit_profile))echo 'active';?>">
                    <i class="icon-align-justify"></i> <?php echo ('Laboratorist List');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_laboratorist/edit/do_update/'.$row['laboratorist_id'] , array('class' => 'glass-form'));?>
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
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Laboratorist');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <div class="tab-pane <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="laboratoristsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Laboratorist Name');?></div></th>
                                <th><div><?php echo ('Email');?></div></th>
                                <th><div><?php echo ('Address');?></div></th>
                                <th><div><?php echo ('Phone');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($laboratorists as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['email'];?></td>
                                <td><?php echo $row['address'];?></td>
                                <td><?php echo $row['phone'];?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_laboratorist/edit/<?php echo $row['laboratorist_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_laboratorist/delete/<?php echo $row['laboratorist_id'];?>" onclick="return confirm('delete?')"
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
        </div>
    </div>
</div>
</div>

<!----- ADD MODAL ----->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content glass-card">
            <div class="glass-header">
                <h3><i class="icon-plus"></i> <?php echo ('Add Laboratorist');?></h3>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="glass-content">
                <?php echo form_open('admin/manage_laboratorist/create/' , array('class' => 'glass-form'));?>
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
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Add Laboratorist');?></button>
                    </div>
                <?php echo form_close();?>                
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#laboratoristsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>