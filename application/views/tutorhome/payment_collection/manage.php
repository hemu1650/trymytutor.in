<tr>
	<td class="dn">
		<input type="hidden" class="form-control small" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>">
		<input type="hidden" class="form-control small" name="payment_id" id="payment_id" value="<?php echo $payment_id; ?>">
	</td>
	<td>
		<input type="text" name="txt_payment_lead_id" class="form-control small" value="<?php echo $payment_lead_id; ?>">
	</td>
	<td>
		<input type="text" name="sel_payment_mode" class="form-control small" value="<?php echo $payment_mode; ?>">
	</td>
	<td><input type="text" class="form-control small" name="txt_payment_amount" value="<?php echo $payment_amount; ?>" ></td>
	<td>
	<div class="input-group date date_time_picker">
		<input type="text" size="16" name="txt_payment_date" id="txt_payment_date" value="<?php echo $payment_date; ?>" readonly="" class="form-control">
		<div class="input-group-btn">
			<button class="btn btn-info date-set" type="button"><i class="icon-calendar"></i></button>
		</div>
	</div>
	</td>
	<td><input type="text" class="form-control small" name="txt_payment_hours" value="<?php echo $payment_hours; ?>" ></td>
	<td><input type="text" class="form-control small" name="txt_payment_remarks" value="<?php echo $payment_remarks; ?>" ></td>
	<td>
	<button id="btn_exp_save" class="btn btn-success btn-xs" type="submit"><i class="icon-save"></i></button>
	<button onclick="delete_education_detail(this,5);" type="button" class="btn btn-danger btn-xs"><i class="icon-trash"></i></button>
	</td>
</tr>   
<script type="text/javascript">
$(".date_time_picker").datetimepicker({
			format: "dd MM yy HH:ii P",
			showMeridian: true,
			autoclose: true,
			minuteStep:30,
			todayBtn:true
		});
</script>