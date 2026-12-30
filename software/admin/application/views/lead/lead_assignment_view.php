<form name="frm_lead_assignment_<?php echo $lead_id; ?>" id="frm_lead_assignment_<?php echo $lead_id; ?>" action="" method="post">
	<input type="hidden" name="hd_lead_id" id="hd_lead_id" class="hd_lead_id" value="<?php echo $lead_id; ?>">
	<?php 
	$interested_count = 0;
	if(!empty($assignments)) {
		foreach($assignments as $a) {
			if(isset($a['status']) && $a['status'] == 22) $interested_count++;
		}
	}
	if($interested_count > 0) {
	?>
	<div class="alert alert-success" style="background:#d4edda;border-color:#c3e6cb;color:#155724;padding:8px 12px;margin-bottom:10px;border-radius:4px;">
		<strong style="color:#0f5132;"><i class="icon-thumbs-up" style="color:#25D366;font-size:15px;"></i> WhatsApp Notification:</strong> 
		<strong><?php echo $interested_count; ?> Tutor(s)</strong> have replied <strong>"INTERESTED"</strong> via WhatsApp for this student lead!
		<button type="button" class="btn btn-xs btn-primary pull-right" style="background:#128C7E;border-color:#075E54;font-weight:bold;" onclick="shareBestFitTutorWithStudent(<?php echo $lead_id; ?>, this)">
			<i class="icon-magic"></i> Find &amp; Share Best-Fit Tutor with Student
		</button>
	</div>
	<?php } ?>
	<table class="table  table-bordered" id="table_lead_assignments_<?php  echo $lead_id; ?>">
		<tr class="dn">
		  <th>Reply From</th>
		  <th>Report</th>
		  <th>Status</th>
		  <th>Action</th>
		</tr>                                  
		<tr>
		  <td class="dn"><input type="hidden" value="" name="assignment_id"></td>
		  <td class="col-lg-3">
		  	<input type="text" class="form-control small" name="reply_from" id="reply_from_<?php echo $lead_id; ?>" placeholder="Reply From">
		  	<input type="text" class=" dn form-control small" name="reply_from_tutor_id" id="reply_from_tutor_id_<?php echo $lead_id; ?>" >
		  </td>
		  <td colspan="2">
		  	<input type="text" class="form-control small" name="report" id="report" placeholder="Report">
		  </td>
		  <td class="col-lg-2">
		    <select name="status" id="status" class="form-control small valid">
				<option value="1">Not Assigned</option>
				<option value="2" selected >Assigned</option>
				<option value="3">Confirmed</option>
				<option value="4">Not Confirmed</option>
				<option value="5">Demo Given</option>
				<option value="6">Followup tutor</option>
				<option value="7">Followup Client</option>
				<option value="8">No. switched-off</option>
				<option value="9">No. not-reachable</option>
				<option value="10">Dont want tutor</option>
				<option value="11">Junk Lead</option>
				<option value="12">Tutor</option>
				<option value="13">Duplicate</option>
				<option value="14">Low Budget</option>
				<option value="15">Payment Received</option>
				<option value="16">WhatsApp Sent</option>
				<option value="17">Not on whatsApp</option>
				<option value="18">Call Waiting</option>
				<option value="19">Call Not Pick</option>
				<option value="20">Call Disconnecting</option>
				<option value="21">Hired Tutor from</option>
				<option value="22" style="background:#d4edda;color:#155724;font-weight:bold;">WhatsApp Interested</option>
				<option value="23">Profile Shared with Student</option>
				<option value="24">Demo Requested (Tutor Notified)</option>
				<option value="25">Demo Confirmed by Tutor</option>
		    </select>
		  </td>
		  <td style="width:80px;">
		    <button class="btn btn-success btn-xs" type="button" onclick="save_lead_assignment(<?php echo $lead_id; ?>)" ><i class="icon-save" ></i></button>&nbsp;
		    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
		  </td>
		</tr>
		<?php 
		$exp_ctr = 0;
		foreach($assignments as $assignment) { ?>
		<tr <?php if(isset($assignment['status']) && $assignment['status'] == 22) echo 'style="background-color:#e8f8f0 !important; border-left:4px solid #25D366;"'; ?>>
			<td class="dn"><span class="lead_assignment_index"><?php echo $exp_ctr; ?></span></td>
			<td class="dn"><span class="lead_assignment_id"><?php echo $assignment['assignment_id']; ?></span></td>
			<td class="col-lg-1"><input type="checkbox" onclick="fill_tutor_info_for_message('<?php echo $assignment['reply_from']; ?>','<?php echo $lead_id; ?>');"> <?php if(!empty($assignment['assignment_dt'])) echo date("d-m-y H:i",$assignment['assignment_dt']) ?></td>
			<td class="col-lg-3" ><span class="reply_from" ><?php echo $assignment['reply_from']; ?></span>
				<?php if($assignment['tutor_id'] >0) { ?>
					<a target="_blank" href="<?php echo base_url().'tutors/display_profile?id='.$assignment['tutor_id'].'' ?>" ><i class="icon-align-justify"></i></a>
				<?php } ?>
			</td>
			<td><span class="report"><?php echo $assignment['report']; ?></span></td>
			<td class="col-lg-2">
				<span>
					<input type="hidden" class="status" value="<?php echo $assignment['status']; ?>" class="hd_assignment_status" name="hd_assignment_status">
					<?php if($assignment['status'] == 1) { echo "Not Assigned"; } 
					else if($assignment['status'] == 2){  echo "Assigned"; } 
					else if($assignment['status'] == 3){ echo "Confirmed"; } 
					else if($assignment['status'] == 4){ echo "Not Confirmed"; } 
					else if($assignment['status'] == 5){ echo "Demo Given"; } 
					else if($assignment['status'] == 6){ echo "Followup of tutor"; } 
					else if($assignment['status'] == 7){ echo "Followup of Client"; } 
					else if($assignment['status'] == 8){ echo "No. switched-off"; } 
					else if($assignment['status'] == 9){ echo "No. not-reachable"; } 
					else if($assignment['status'] == 10){ echo "Dont want tutor"; }
					else if($assignment['status'] == 11){ echo "Junk Lead"; }
					else if($assignment['status'] == 12){ echo "Tutor"; }
					else if($assignment['status'] == 13){ echo "Duplicate"; }
					else if($assignment['status'] == 14){ echo "Low Budget"; }
					else if($assignment['status'] == 15){ echo "Payment Received"; }
					else if($assignment['status'] == 16){ echo "WhatsApp Sent"; }
					else if($assignment['status'] == 17){ echo "Not on whatsApp"; }
					else if($assignment['status'] == 18){ echo "Call Waiting"; }
					else if($assignment['status'] == 19){ echo "Call Not Pick"; }
					else if($assignment['status'] == 20){ echo "Call Disconnecting"; }
					else if($assignment['status'] == 21){ echo "Hired Tutor from"; }
					else if($assignment['status'] == 22){ echo '<span class="label label-success" style="background:#25D366;font-size:12px;font-weight:bold;padding:3px 8px;border-radius:3px;color:#fff;display:inline-block;"><i class="icon-thumbs-up"></i> WhatsApp Interested</span>'; }
					else if($assignment['status'] == 23){ echo '<span class="label label-info" style="background:#17a2b8;font-size:12px;font-weight:bold;padding:3px 8px;border-radius:3px;color:#fff;display:inline-block;"><i class="icon-share"></i> Profile Shared</span>'; }
					else if($assignment['status'] == 24){ echo '<span class="label label-warning" style="background:#f39c12;font-size:12px;font-weight:bold;padding:3px 8px;border-radius:3px;color:#fff;display:inline-block;"><i class="icon-time"></i> Demo Requested</span>'; }
					else if($assignment['status'] == 25){ echo '<span class="label label-primary" style="background:#007bff;font-size:12px;font-weight:bold;padding:3px 8px;border-radius:3px;color:#fff;display:inline-block;"><i class="icon-ok"></i> Demo Confirmed</span>'; }
					?>
				</span>
			</td>
			<td class="col-lg-1" style="padding:1px !important;">
				<button class="btn btn-info btn-xs btn_edit_lead_assignment" onclick="edit_lead_assignment(this,<?php echo $lead_id; ?>)"><i class="icon-edit"></i></button>
		        <button onclick="delete_lead_assignment(<?php echo $assignment['assignment_id']; ?>,<?php echo $lead_id; ?>)" class="btn btn-danger btn-xs" type="button" value="2"><i class="icon-trash"></i></button>
		        
		    </td>
		</tr>
		<?php  $exp_ctr++;
		} ?>
		</tr>
	</table>
</form>
<script type="text/javascript">
  $(document).ready(function(){
    tmt_tutor_autocomplete("#reply_from_<?php echo $lead_id; ?>","tutors/tutor_autocomplete","#reply_from_tutor_id_<?php echo $lead_id; ?>");
    lead_init();
  });
  function fill_tutor_info_for_message(tutor_info,lead_id){
  	
  	temp_value = $("#txt_send_sms_box_"+lead_id).val();
  	$("#txt_send_sms_box_"+lead_id).val(temp_value+"\n" +tutor_info);
}
  function shareBestFitTutorWithStudent(leadId, btn) {
    if (!confirm("Run Best-Fit Algorithm (Conversion Ratio, Distance, English Fluency) and share the best tutor profile, hourly rate, payment terms & demo slots with Student on WhatsApp?")) {
      return;
    }
    var orig = $(btn).html();
    $(btn).prop("disabled", true).html('<i class="icon-spinner icon-spin"></i> Matching...');
    $.ajax({
      type: "GET",
      url: getBaseUrl() + "whatsapp_auto/share_best/" + leadId,
      dataType: "json",
      success: function(resp) {
        $(btn).prop("disabled", false).html(orig);
        if (resp.status === "success") {
          var t = resp.tutor;
          alert("Best-Fit Tutor Selected & Shared with Student!\\n\\n" +
                "Tutor: " + t.name + " (Score: " + t.score + "/100)\\n" +
                "Conversion Ratio: " + t.conversion_ratio + "%\\n" +
                "English Fluency: " + t.english_fluency + "\\n" +
                "Hourly Rate: Rs. " + t.hourly_rate + "/hr\\n" +
                "Available Slots: " + t.available_slots + "\\n\\n" +
                "Student (" + resp.student_mobile + ") notified on WhatsApp!");
          if (typeof get_lead_assingment_detail === "function") {
            get_lead_assingment_detail(leadId);
          }
        } else {
          alert(resp.message || "Could not share best-fit tutor.");
        }
      },
      error: function() {
        $(btn).prop("disabled", false).html(orig);
        alert("Error running Best-Fit Tutor algorithm.");
      }
    });
  }
</script>