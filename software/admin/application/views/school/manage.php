<tr>
  <td class="dn"><input type="hidden" name="school_id" id="school_id" value="<?php echo $school_id; ?>"></td>
  <td></td>
  <td>
  	<input type="text" class="form-control small" name="school_name" id="school_name" value="<?php echo $school_name; ?>">
  </td>
    <td>
    <input type="text" class="form-control small" name="branch_name" id="branch_name" value="<?php echo $branch; ?>">
  </td>
  <td>
    <input type="text" class="form-control small" name="principal_name" id="principal_name" value="<?php echo $principal_name; ?>">
  </td>
  <td>
    <input type="text" class="form-control small" name="pincode" id="pincode" value="<?php echo $pincode; ?>">
  </td>
  <td>
  	<input type="text" class="form-control small" name="postal_address" id="postal_address" value="<?php echo $postal_address; ?>">
  </td>
  <td>
    <input type="text" class="form-control small" name="phone_no" id="phone_no" value="<?php echo $phone_no; ?>">
  </td>
  <td>
    <input type="text" class="form-control small" name="email_id" id="email_id" value="<?php echo $email_id; ?>">
  </td>
   <td>
    <input type="text" class="form-control small" name="website" id="website" value="<?php echo $website; ?>">
  </td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" id="btn_skill_save" ><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
</tr>
