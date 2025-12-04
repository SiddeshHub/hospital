<div class="main-content-wrapper">
<div class="glass-card">
	<div class="glass-header">
    	<!------CONTROL TABS START------->
		<ul class="nav nav-tabs glass-tabs">
			<li class="active">
            	<a href="#list" data-toggle="tab" class="nav-tab active"><i class="icon-align-justify"></i> 
					<?php echo ('View Payment');?>
                </a></li>
		</ul>
    	<!------CONTROL TABS END------->
	</div>
	<div class="glass-content">
		<div class="tab-content">            
            <!----TABLE LISTING STARTS--->
            <div class="tab-pane active" id="list">
                <div class="glass-table-wrapper">
                    <table cellpadding="0" cellspacing="0" border="0" class="glass-table" id="paymentsTable">
                        <thead>
                            <tr>
                                <th><div>#</div></th>
                                <th><div><?php echo ('Time');?></div></th>
                                <th><div><?php echo ('Amount');?></div></th>
                                <th><div><?php echo ('Payment Type');?></div></th>
                                <th><div><?php echo ('Transaction ID');?></div></th>
                                <th><div><?php echo ('Invoice ID');?></div></th>
                                <th><div><?php echo ('Patient');?></div></th>
                                <th><div><?php echo ('Method');?></div></th>
                                <th><div><?php echo ('Description');?></div></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            foreach($payments as $row):
                                ?>
                                <tr>
                                    <td><?php echo $count++;?></td>
                                    <td><?php echo date('d M,Y', $row['timestamp']);?></td>
                                    <td><?php echo '$'.$row['amount'];?></td>
                                    <td><?php echo $row['payment_type'];?></td>
                                    <td><?php echo $row['transaction_id'];?></td>
                                    <td><?php echo $row['invoice_id'];?></td>
                                    <td><?php echo $this->crud_model->get_type_name_by_id('patient',$row['patient_id'],'name');?></td>
                                    <td><?php echo $row['method'];?></td>
                                    <td><?php echo $row['description'];?></td>
                                </tr>
                                <?php 
                            endforeach;
                            ?>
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
    $('#paymentsTable').dataTable({
        "sPaginationType": "full_numbers",
        "sDom": "<'row'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6'p>>"
    });
});
</script>