<div class="main-content-wrapper">
<div class="glass-card">
    <div class="glass-header">
        <h3>
            <i class="icon-globe"></i>
            <?php echo ('Manage Language');?>
        </h3>
    </div>
    
    <div class="glass-content">
        <!------CONTROL TABS START------->
        <ul class="nav nav-tabs glass-tabs">
            <?php if(isset($edit_profile)):?>
            <li class="active">
                <a href="#edit" data-toggle="tab" class="nav-tab active">
                    <i class="icon-wrench"></i> <?php echo ('Edit Phrase');?>
                </a>
            </li>
            <?php endif;?>
            <li class="<?php if(!isset($edit_profile))echo 'active';?>">
                <a href="#list" data-toggle="tab" class="nav-tab <?php if(!isset($edit_profile))echo 'active';?>">
                    <i class="icon-align-justify"></i> <?php echo ('English Language');?>
                </a>
            </li>
            <li>
                <a href="#add" data-toggle="tab" class="nav-tab">
                    <i class="icon-plus"></i> <?php echo ('Add Phrase');?>
                </a>
            </li>
        </ul>
        <!------CONTROL TABS END------->
        
        <div class="tab-content" style="padding-top: 20px;">
            <!----PHRASE EDITING TAB STARTS-->
            <?php if (isset($edit_profile)):?>
            <div class="tab-pane active" id="edit">
                <div class="glass-form-wrapper">
                    <?php 
                    $current_editing_language = $edit_profile;
                    echo form_open('admin/manage_language/update_phrase/'.$current_editing_language  , array('id' => 'phrase_form', 'class' => 'glass-form'));
                    $count = 1;
                    $language_phrases = $this->db->query("SELECT `phrase_id` , `phrase` , `$current_editing_language` FROM `language`")->result_array();
                    ?>
                    
                    <div class="row-fluid">
                        <?php foreach($language_phrases as $row):
                            $phrase_id = $row['phrase_id'];
                            $phrase = $row['phrase'];
                            $phrase_language = $row[$current_editing_language];
                        ?>
                        <div class="span3">
                            <div class="glass-card compact">
                                <div class="glass-header small">
                                    <span class="title"><i class="icon-th-list"></i> <?php echo $count++;?>. <?php echo $row['phrase'];?></span>
                                </div>
                                <div class="glass-content padded">
                                    <input type="text" name="phrase<?php echo $row['phrase_id'];?>" value="<?php echo $phrase_language;?>" class="glass-input full-width" />
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <input type="hidden" name="total_phrase" value="<?php echo $count;?>" />
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Update Phrase');?></button>
                    </div>
                    <?php echo form_close();?>
                </div>                
            </div>
            <?php endif;?>
            <!----PHRASE EDITING TAB ENDS-->

            <!----TABLE LISTING STARTS--->
            <div class="tab-pane <?php if(!isset($edit_profile))echo 'active';?>" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table">
                        <thead>
                            <tr>
                                <th><div><?php echo ('Language');?></div></th>
                                <th><div><?php echo ('Option');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $allowed_languages = array('english');
                            $fields = $this->db->list_fields('language');
                            foreach($fields as $field)
                            {
                                if($field == 'phrase_id' || $field == 'phrase')continue;
                                if(!in_array(strtolower($field), $allowed_languages))continue;
                            ?>
                            <tr>
                                <td><?php echo ucfirst($field);?></td>
                                <td align="center">
                                    <a href="<?php echo base_url();?>index.php?admin/manage_language/edit_phrase/<?php echo $field;?>"
                                        class="action-btn btn-edit" rel="tooltip" data-placement="top" data-original-title="<?php echo ('Edit Phrase');?>">
                                        <i class="icon-wrench"></i> Edit Phrase
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!----TABLE LISTING ENDS--->

            <!----PHRASE CREATION FORM STARTS---->
            <div class="tab-pane" id="add">
                <?php echo form_open('admin/manage_language/add_phrase/' , array('class' => 'glass-form'));?>
                    <div class="form-group">
                        <label class="form-label"><?php echo ('Phrase');?></label>
                        <input type="text" class="glass-input validate[required]" name="phrase"/>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="glass-button btn-primary"><?php echo ('Add Phrase');?></button>
                    </div>
                <?php echo form_close();?>                
            </div>
            <!----PHRASE CREATION FORM ENDS--->
        </div>
    </div>
</div>
</div>