<tr>
  <td class="dn"><input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>"></td>
  <td class="dn"><input type="hidden" name="hd_teaching_experince_id" class="teaching_experince_id" id="hd_teaching_experince_id" value="<?php echo $teaching_exp_id; ?>"></td>
  <td><input type="text" class="form-control small" name="subject_and_class" value="<?php echo $subject_class; ?>" required></td>
  <td><input type="text" class="form-control small " id="tutoring_exp_school" name="school" value="<?php echo $school; ?>" required></td>
  <td><input type="text" class="form-control small" name="location" value="<?php echo $location; ?>" required></td>
  <td><input type="text" class="form-control small" name="remarks" value="<?php echo $remarks; ?>" required></td>
  <td>
    <button class="btn btn-success btn-xs" type="submit" id="btn_exp_save"><i class="fa fa-save"></i></button>&nbsp;
    <!-- <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></button> -->
  </td>
  
</tr>
