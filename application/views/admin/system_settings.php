<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-cog"></i>
            <?php echo ('System Settings');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <li class="active">
                <a href="#list" data-toggle="tab" class="nav-tab active">
                    <i class="icon-align-justify"></i> <?php echo ('System Settings');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----EDITING FORM STARTS---->
            <div class="tab-pane active" id="edit">
                <div class="glass-form-wrapper">
                    <?php foreach($settings as $row):?>
                        <?php echo form_open('admin/system_settings/'.$row['type'].'/do_update/' , array('class' => 'glass-form-inline'));?>                            
                            <div class="form-group" style="display: flex; align-items: center; margin-bottom: 15px;">
                                <label class="form-label" style="width: 200px; margin-right: 15px; text-transform: capitalize;"><?php echo str_replace('_', ' ', $row['type']);?></label>
                                <div class="controls" style="flex-grow: 1; display: flex;">
                                    <input type="text" class="glass-input" name="description" value="<?php echo $row['description'];?>" style="border-top-right-radius: 0; border-bottom-right-radius: 0;"/>
                                    <button type="submit" class="glass-button btn-primary" style="border-top-left-radius: 0; border-bottom-left-radius: 0; margin-left: -1px;"><?php echo ('Save');?></button>
                                </div>
                            </div>
                        <?php echo form_close();?>
                    <?php endforeach;?>
                </div>
            </div>
            <!----EDITING FORM ENDS--->
        </div>
    </div>
</div>
</div>