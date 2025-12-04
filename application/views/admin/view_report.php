<div class="main-content-wrapper">
<div class="glass-card">
	<div class="glass-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs glass-tabs">
			<li class="active">
            	<a href="#list" data-toggle="tab" class="nav-tab active"><i class="icon-align-justify"></i> 
					<?php echo ('View Report');?>
                </a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="glass-content">
		<div class="tab-content">            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="reportsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Description');?></div></th>
                                <th><div><?php echo ('Date');?></div></th>
                                <th><div><?php echo ('Patient');?></div></th>
                                <th><div><?php echo ('Doctor');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            foreach($reports as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['description'];?></td>
                                <td><?php echo date('d M,Y', $row['timestamp']);?></td>
                                <td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>
                                <td><?php echo $this->crud_model->get_type_name_by_id('doctor',$row['doctor_id'],'name');?></td>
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
<script>
$(document).ready(function() {
    $('#reportsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>