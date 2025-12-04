<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-bullhorn"></i>
            <?php echo ('Manage Noticeboard');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Noticeboard');?>
                </a>
            </li>
            <?php endif;?>
            <li class="<?php if(!isset($edit_profile))echo 'active';?>">
                <a href="#list" data-toggle="tab" class="nav-tab <?php if(!isset($edit_profile))echo 'active';?>">
                    <i class="icon-align-justify"></i> <?php echo ('Noticeboard List');?>
                </a>
            </li>
            <li>
                <a href="#add" data-toggle="tab" class="nav-tab">
                    <i class="icon-plus"></i> <?php echo ('Add Noticeboard');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <?php if(isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <?php foreach($edit_profile as $row):?>
                <?php echo form_open('admin/manage_noticeboard/edit/do_update/'.$row['notice_id'] , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Title');?></label>
                        <input type="text" class="glass-input validate[required]" name="notice_title" value="<?php echo $row['notice_title'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Notice');?></label>
                        <input type="text" class="glass-input" name="notice" value="<?php echo $row['notice'];?>"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Date');?></label>
                        <input type="text" class="glass-input datepicker" name="create_timestamp" value="<?php echo date('m/d/Y',$row['create_timestamp']);?>"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Edit Noticeboard');?></button>
                    </div>
                <?php echo form_close();?>
                <?php endforeach;?>
            </div>
            <?php endif;?>
            <!----EDITING FORM ENDS--->

            <!----TABLE LISTING STARTS--->
            <div class="tab-pane <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="noticeboardTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Title');?></div></th>
                                <th><div><?php echo ('Notice');?></div></th>
                                <th><div><?php echo ('Date');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($notices as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['notice_title'];?></td>
                                <td><?php echo $row['notice'];?></td>
                                <td><?php 
                                    if ($row['create_timestamp'] && $row['create_timestamp'] !== '0000-00-00 00:00:00') {
                                        $timestamp = strtotime($row['create_timestamp']);
                                        if ($timestamp !== false) {
                                            echo date('d M,Y', $timestamp);
                                        } else {
                                            echo 'N/A';
                                        }
                                    } else {
                                        echo 'N/A';
                                    }
                                ?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_noticeboard/edit/<?php echo $row['notice_id'];?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit');?>">
                                        <i class="icon-wrench"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/manage_noticeboard/delete/<?php echo $row['notice_id'];?>" onclick="return confirm('delete?')"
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
                <?php echo form_open('admin/manage_noticeboard/create/' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Title');?></label>
                        <input type="text" class="glass-input validate[required]" name="notice_title"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Notice');?></label>
                        <input type="text" class="glass-input" name="notice"/>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Date');?></label>
                        <input type="text" class="glass-input datepicker" name="create_timestamp"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Add Noticeboard');?></button>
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
    $('#noticeboardTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>