<div class="main-content-wrapper">
<div class="glass-card">
	<div class="glass-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs glass-tabs">
			<li class="active">
            	<a href="#list" data-toggle="tab" class="nav-tab active"><i class="icon-align-justify"></i> 
					<?php echo ('Bed Allotment');?>
                </a></li>
			<li>
            	<a href="#list_blood_bank" data-toggle="tab" class="nav-tab"><i class="icon-align-justify"></i>
					<?php echo ('Bed List');?>
                </a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="glass-content">
		<div class="tab-content">
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="bedAllotmentTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <!-- <th><div><?php echo ('Bed Id');?></div></th> -->
                                <th><div><?php echo ('Bed Type');?></div></th>
                                <th><div><?php echo ('Patient');?></div></th>
                                <th><div><?php echo ('Allotment Date');?></div></th>
                                <th><div><?php echo ('Discharge Date');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($bed_allotments as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <!-- <td><?php echo $row['bed_id'];?></td> -->
                                <td><?php echo $this->crud_model->get_type_name_by_id('bed' , 		$row['bed_id'] , 'type');?></td>
                                <td><?php echo $this->crud_model->get_type_name_by_id('patient' , 	$row['patient_id'] , 'name');?></td>
                                <td><?php echo ($row['allotment_timestamp']);?></td>
                                <td><?php echo ($row['discharge_timestamp']);?></td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
			</div>
            <!----TABLE LISTING ENDS--->
            
			<!----CREATION FORM STARTS---->
			<div class="tab-pane" id="list_blood_bank" >
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="bedListTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Bed Number');?></div></th>
                                <th><div><?php echo ('Type');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($beds as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['bed_number'];?></td>
                                <td><?php echo $row['type'];?></td>
                            </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>  
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
		</div>
	</div>
</div>
</div>
<script>
$(document).ready(function() {
    $('#bedAllotmentTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
    $('#bedListTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>