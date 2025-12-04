<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-download-alt"></i>
            <?php echo ('Backup & Restore');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <li class="active">
                <a href="#backup" data-toggle="tab" class="nav-tab active">
                    <i class="icon-download-alt"></i> <?php echo ('Backup');?>
                </a>
            </li>
            <li>
                <a href="#restore" data-toggle="tab" class="nav-tab">
                    <i class="icon-upload-alt"></i> <?php echo ('Restore');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane active" id="backup">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table">
                        <thead>
                            <tr>
                                <th><div><?php echo ('Table Name');?></div></th>
                                <th><div><?php echo ('Options');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $types = array(
                                'doctor', 'patient', 'nurse', 'pharmacist', 'laboratorist', 
                                'accountant', 'appointment', 'payment', 'blood_bank', 
                                'medicine', 'report', 'noticeboard', 'language', 'all'
                            );
                            foreach($types as $type):
                            ?>
                            <tr>
                                <td><?php echo ucfirst(str_replace('_', ' ', $type));?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/backup_restore/create/<?php echo $type;?>" 
                                        class="action-btn btn-edit" rel="tooltip" data-original-title="download backup">
                                        <i class="icon-download-alt"></i> Download
                                    </a>
                                    <a href="<?php echo base_url();?>index.php?admin/backup_restore/delete/<?php echo $type;?>" 
                                        class="action-btn btn-delete" rel="tooltip" data-original-title="delete data" onclick="return confirm('delete confirm?');">
                                        <i class="icon-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!----TABLE LISTING ENDS--->

            <!----RESTORE--->
            <div class="tab-pane" id="restore">
                <div class="glass-form-wrapper" style="text-align: center; padding: 40px;">
                    <?php echo form_open('admin/backup_restore/restore' , array('enctype' => 'multipart/form-data', 'class' => 'glass-form'));?>
                        <div class="form-group">
                            <label class="form-label"><?php echo ('Select Backup File');?></label>
                            <input name="userfile" type="file" class="glass-input" style="height: auto; padding: 10px;"/>
                        </div>
                        <div class="form-actions" style="margin-top: 20px;">
                            <button type="submit" class="glass-button btn-primary">
                                <i class="icon-upload"></i> <?php echo ('Upload & Restore from Backup');?>
                            </button>
                        </div>
                    <?php echo form_close();?>
                </div>
            </div>
            <!----RESTORE ENDS--->
        </div>
    </div>
</div>
</div>