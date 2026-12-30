<tr>
  <td class="dn"><input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>"></td>
  <td class="dn"><input type="hidden" name="education_detail_id" class="education_detail_id" id="education_detail_id" value="<?php echo $education_detail_id; ?>"></td>
  <td><input type="text" class="form-control small" name="degree" value="<?php echo $degree; ?>" required></td>
  <td><input type="text" class="form-control small" name="specialization" value="<?php echo $specialization; ?>" required></td>
  <td><input type="text" class="form-control small" name="university" value="<?php echo $university; ?>" required></td>
  <td>
    <select class="form-control small" name="passout_year" required>
      <option value="0">Select</option>
      <option value="Pursuing">Pursuing</option>
      <?php for($i=date('Y') ; $i>1980 ; $i--){ ?>
      		<?php 
      		if($passout_year == $i) {
      		?>
        		<option value="<?php echo $i; ?>" selected="selected"><?php echo $i; ?></option>
        	<?php 
        	} else { ?>
        		<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
      <?php }
      }  ?>
    </select>
  </td>
  <td>
    <button class="btn btn-success btn-xs" type="submit" id="btn_exp_save"><i class="fa fa-save"></i></button>&nbsp;&nbsp;
    <!-- <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="fa fa-trash"></i></button> -->
  </td>
  
</tr>
