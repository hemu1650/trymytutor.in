<tr>
  <td class="dn"><input type="hidden" name="hd_category_id" id="hd_category_id" value="<?php echo $category_id; ?>"></td>
  <td></td>
  <td><input type="text" class="form-control small" name="category_name" id="category_name" value="<?php echo $category_name; ?>"></td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" id="btn_skill_save" ><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
</tr>
