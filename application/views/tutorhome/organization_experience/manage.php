<tr>
  <td class="dn"><input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>"></td>
  <td class="dn"><input type="hidden" name="organization_experience_id" class="organization_experience_id" id="hd_organization_experince_id" value="<?php echo $organization_experience_id; ?>"></td>
  <td><input type="text" class="form-control small" name="organization_name" value="<?php echo $organizaton_name; ?>" required></td>
  <td><input type="text" class="form-control small" name="designation" value="<?php echo $designation; ?>" required></td>
  <td>
    <button class="btn btn-success btn-xs" type="submit" id="btn_exp_save"><i class="fa fa-save"></i></button>&nbsp;&nbsp;
    <!-- <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></button> -->
  </td> 
</tr>
