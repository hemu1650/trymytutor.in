<tr>
  <td class="dn"><input type="hidden" value="<?php echo $assignment_id; ?>" name="assignment_id"></td>
  <td class="col-lg-3">
    <?php // echo $reply_from; ?>
  	<input type="text" class="form-control small " name="reply_from" id="edit_reply_from" value="<?php echo $reply_from; ?>">
    <input type="hidden" class="form-control small dn" name="reply_from_tutor_id" id="edit_reply_from_tutor_id" >
  </td>
  <td colspan="2">
  	<input type="text" class="form-control small" name="report" id="report" value="<?php echo $report; ?>">
  </td>
  <td class="col-lg-2">
    <select name="status" id="status" class="form-control small valid">
      <option value="1" <?php if($status == 1) echo "selected"; ?>>Not Assigned</option>
      <option value="2" <?php if($status == 2) echo "selected"; ?>>Assigned</option>
      <option value="3" <?php if($status == 3) echo "selected"; ?>>Confirmed</option>
      <option value="4" <?php if($status == 4) echo "selected"; ?>>Not Confirmed</option>
      <option value="5" <?php if($status == 5) echo "selected"; ?>>Demo Given</option>
      <option value="6" <?php if($status == 6) echo "selected"; ?>>Followup of tutor</option>
      <option value="7" <?php if($status == 7) echo "selected"; ?>>Followup of Client</option>
      <option value="8" <?php if($status == 8) echo "selected"; ?>>Tutor No Busy/Not reachable/switched off</option>
      <option value="9" <?php if($status == 9) echo "selected"; ?>>Client Number No Busy/Not reachable/switched off</option>
      <option value="10" <?php if($status == 10) echo "selected"; ?>>Client Dont want tutor/hired another tutor</option>
      <option value="11" <?php if($status == 11) echo "selected"; ?>>Junk Lead</option>
      <option value="12" <?php if($status == 12) echo "selected"; ?>>Tutor</option>
      <option value="13" <?php if($status == 13) echo "selected"; ?>>Duplicate</option>
      <option value="14" <?php if($status == 14) echo "selected"; ?>>Low Budget</option>
      <option value="15" <?php if($status == 15) echo "selected"; ?>>Payment Received</option>
      <option value="16" <?php if($status == 16) echo "selected"; ?>>WhatsApp Sent</option>
      <option value="17" <?php if($status == 17) echo "selected"; ?>>Not on whatsApp</option>
      <option value="18" <?php if($status == 18) echo "selected"; ?>>Call Waiting</option>
      <option value="19" <?php if($status == 19) echo "selected"; ?>>Call Not Pick</option>
      <option value="20" <?php if($status == 20) echo "selected"; ?>>Call Disconnecting</option>
      <option value="21" <?php if($status == 21) echo "selected"; ?>>Hired Tutor from</option>
      <option value="22" <?php if($status == 22) echo "selected"; ?> style="background:#d4edda;color:#155724;font-weight:bold;">WhatsApp Interested</option>
      <option value="23" <?php if($status == 23) echo "selected"; ?>>Profile Shared with Student</option>
      <option value="24" <?php if($status == 24) echo "selected"; ?>>Demo Requested (Tutor Notified)</option>
      <option value="25" <?php if($status == 25) echo "selected"; ?>>Demo Confirmed by Tutor</option>
    </select>
  </td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" onclick="save_lead_assignment(<?php echo $lead_id; ?>)"><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
</tr>
<script type="text/javascript">
  $(document).ready(function(){
    tmt_tutor_autocomplete("#edit_reply_from","tutors/tutor_autocomplete","#edit_reply_from_tutor_id");
    lead_init();
  });
</script>
