		<section class="panel">
			<header class="panel-heading">
				Payment Collection
				<div class="btn-group clearfix pull-right dn">
					<button id="btn_add_payment_collection" class="btn green btn-success ">
							Add New <i class="icon-plus"></i>
					</button>
				</div>
			</header>
			<div class="panel-body">
				<form name="frm_add_payment_collection" id="frm_add_payment_collection" action="" method="post">
					<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>">
					<table class="table  table-hover table-bordered" id="table_payment_collection">
						<thead>
							<tr>
								<th class="col-lg-1">Lead Id</th>
								<th class="col-lg-1">Payment Mode</th>
								<th class="col-lg-2">Payment Amount</th>
								<th class="col-lg-2">Payment Date</th>
								<th class="col-lg-2">Hours</th>
								<th class="col-lg-2">Remarks</th>
								<th class="col-lg-1">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr class="dn">
								<td></td>
							</tr>
							<?php 
							$exp_ctr = 0;
							foreach($payment_collection as $collection){ 
							?>
							<tr>
									<td class="dn"><span class="payment_collection_id"><?php echo $collection['payment_id']; ?></span></td>
									<td class="dn"><span class="disp_payment_index"><?php echo $exp_ctr; ?></span></td>
									<td>
										<a href="#addLead" onclick="edit_lead(<?php echo $collection['payment_lead_id']; ?>,1)" class="btn btn-xs btn-info " id="btn_add_lead" data-toggle="modal">
											<span class="disp_payment_lead_id"><?php echo $collection['payment_lead_id']; ?></span>
										</a>
									</td>
									<td><span class="disp_payment_mode"><?php echo $collection['payment_mode']; ?></span>
									</td>
									<td><span class="disp_payment_amount"><?php echo $collection['payment_amount']; ?></span></td>
									<td><span class="disp_payment_date"><?php if(!empty($collection['payment_date'])) echo date("d F y h:i A",$collection['payment_date']); ?></span></td>
									<td><span class="disp_payment_hours"><?php echo $collection['payment_hours']; ?></span></td>
									<td><span class="disp_payment_remarks"><?php echo $collection['payment_remarks']; ?></span></td>
									<td >
										<button class="btn btn-info btn-xs edit_payment_collection_button" value="<?php echo $collection['payment_id']; ?>"><i class="icon-edit"></i></button>
										<button class="btn btn-danger btn-xs" type="button" onClick="delete_payment_collection(this,<?php echo $collection['payment_id']; ?>);"><i class="icon-trash"></i></button>
									</td>
							</tr>
							<?php 
							$exp_ctr++; } ?>							                             
						</tbody> 
					</table>
				</form>
			</div>
		</section>
<script type="text/javascript">
$(document).ready(function() {
	initTutor();
})
	
$(".date_time_picker").datetimepicker({
			format: "dd MM yy HH:ii P",
			showMeridian: true,
			autoclose: true,
			minuteStep:30,
			todayBtn:true
		});
</script>