<tr>
	<td class="dn">
		<input type="hidden" class="form-control small" name="total_payment_collection[]" value="1">
	</td>
	<td>
		<input type="text" name="txt_payment_lead_id" class="form-control small">
	</td>
	<td>
		<input type="text" name="sel_payment_mode" class="form-control small">
	</td>
	<td><input type="text" class="form-control small" name="txt_payment_amount" ></td>
	<td>
	<div class="input-group date date_time_picker">
		<input type="text" size="16" name="txt_payment_date" id="txt_payment_date" readonly="" class="form-control">
		<div class="input-group-btn">
			<button class="btn btn-info date-set" type="button"><i class="icon-calendar"></i></button>
		</div>
	</div>
	</td>
	<td><input type="text" class="form-control small" name="txt_payment_hours" ></td>
	<td><input type="text" class="form-control small" name="txt_payment_remarks" ></td>
	<td>
	<button id="btn_exp_save" class="btn btn-success btn-xs" type="submit"><i class="icon-save"></i></button>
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
