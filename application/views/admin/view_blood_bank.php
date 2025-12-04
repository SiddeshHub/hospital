<div class="main-content-wrapper">
<div class="glass-card">
	<div class="glass-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs glass-tabs">
			<li class="active">
            	<a href="#list" data-toggle="tab" class="nav-tab active"><i class="icon-align-justify"></i> 
					<?php echo ('Blood Donor List');?>
                </a></li>
			<li>
            	<a href="#list_blood_bank" data-toggle="tab" class="nav-tab"><i class="icon-align-justify"></i>
					<?php echo ('Blood Bank');?>
                </a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="glass-content">
		<div class="tab-content">
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="bloodDonorsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Name');?></div></th>
                                <th><div><?php echo ('Age');?></div></th>
                                <th><div><?php echo ('Sex');?></div></th>
                                <th><div><?php echo ('Blood Group');?></div></th>
                                <th><div><?php echo ('Last Donation Date');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($blood_donors as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['name'];?></td>
                                <td><?php echo $row['age'];?></td>
                                <td><?php echo $row['sex'];?></td>
                                <td><?php echo $row['blood_group'];?></td>
                                <td><?php echo date('d M,Y',$row['last_donation_timestamp']);?></td>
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
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="bloodBankTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Blood Group');?></div></th>
                                <th><div><?php echo ('Status');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1;foreach($blood_bank as $row):?>
                            <tr>
                                <td><?php echo $count++;?></td>
                                <td><?php echo $row['blood_group'];?></td>
                                <td><?php echo $row['status'];?></td>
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
    $('#bloodDonorsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
    $('#bloodBankTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>