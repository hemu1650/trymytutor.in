<tr>
  <td class="dn"><input type="hidden" name="hd_subcategory_id" id="hd_subcategory_id" value="<?php echo $subcategory_id; ?>"></td>
  <td></td>
  <td><input type="text" class="form-control small" name="subcategory_name" id="subcategory_name" value="<?php echo $subcategory_name; ?>"></td>
  <td>
  	<select class="form-control small" name="skill_category" id="skill_category">
  	<?php foreach($categories as $category ){ ?>
  		<option value="<?php echo $category['skill_category_id']; ?>" <?php if($category['skill_category_id'] == $category_id ) echo "selected"; ?>><?php echo $category['skill_category_name']; ?></option>
  	<?php } ?>
  	</select>
  </td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" id="btn_skill_save" ><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
</tr>
