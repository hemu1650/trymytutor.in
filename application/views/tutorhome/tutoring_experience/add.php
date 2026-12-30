<tr>
  <td class="dn"><input type="hidden" class="form-control small" name="total_tutoring_experience[]" value="1"></td>
  <td><input type="text" class="form-control small" name="tutoring_exp_subject_class[]" ></td>
  <td><input type="text" class="form-control small" id="tutoring_exp_school" name="tutoring_exp_school[]" ></td>
  <td><input type="text" class="form-control small" name="tutoring_exp_location[]" ></td>
  <td><input type="text" class="form-control small" name="tutoring_exp_remarks[]" ></td>
  <td>
    <button class="btn btn-danger btn-x" onclick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></button>
  </td>
</tr>
<script type="text/javascript">
	tmt_autocomplete("#tutoring_exp_school","schools/school_autocomplete");
</script>
