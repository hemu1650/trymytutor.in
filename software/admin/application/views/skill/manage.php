<tr>
  <td class="dn"><input type="hidden" name="hd_skill_id" id="hd_skill_id" value="<?php echo $skill_id; ?>"></td>
  <td><?php echo $skill_id; ?></td>
  <td><input type="text" class="form-control small" name="skill_name" id="skill_name" value="<?php echo $skill_name; ?>"></td>
  <td>
  	<select class="form-control small" name="skill_category" id="skill_category">
  	<?php foreach($categories as $category ){ ?>
  		<option value="<?php echo $category['skill_category_id']; ?>" <?php if($category['skill_category_id'] == $skill_category ) echo "selected"; ?>><?php echo $category['skill_category_name']; ?></option>
  	<?php } ?>
  	</select>
  </td>
  <td>
  	<select class="form-control small" name="skill_subcategory" id="skill_subcategory">
  	<?php 	$none_array = array(array("skill_subcategory_id"=> 0,"skill_subcategory_name" => "None")); 
  			$subcategories = array_merge($none_array,$subcategories);
  		foreach($subcategories as $subcategory ){ ?>
  		<option value="<?php echo $subcategory['skill_subcategory_id']; ?>" <?php if($subcategory['skill_subcategory_id'] == $skill_subcategory ) echo "selected"; ?>><?php echo $subcategory['skill_subcategory_name']; ?></option>
  	<?php } ?>
  	</select>
  </td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" id="btn_skill_save" ><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
  
</tr>
