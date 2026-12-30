<tr>
  <td class="dn"><input type="hidden" name="hd_area_id" id="hd_area_id" value="<?php echo $area_id; ?>"></td>
  <td></td>
  <td><input type="text" class="form-control small" name="area_name" id="area_name" value="<?php echo $area_name; ?>"></td>
  <td><input type="text" class="form-control small" name="pincode" id="pincode" value="<?php echo $pincode; ?>"></td>
  <td><input type="text" class="form-control small" name="latitude" id="latitude" value="<?php echo $latitude; ?>"></td>
  <td><input type="text" class="form-control small" name="longitude" id="longitude" value="<?php echo $longitude; ?>"></td>
  <td>
  	<select class="form-control small" name="zone" id="zone">
  	<?php 
      foreach($zones as $zone ){ 
      ?>
  		<option value="<?php echo $zone['zone_id']; ?>" <?php if($zone['zone_id'] == $zone_id ) echo "selected"; ?>><?php echo $zone['zone_name']; ?></option>
  	<?php } ?>
  	</select>
  </td>
  <td>
  	<select class="form-control small" name="city" id="city">
  	<?php 	
  		foreach($cities as $city ){ ?>
  		<option value="<?php echo $city['city_id']; ?>" <?php if($city['city_id'] == $city_id ) echo "selected"; ?>><?php echo $city['city_name']; ?></option>
  	<?php } ?>
  	</select>
  </td>
  <td style="width:80px;">
    <button class="btn btn-success btn-xs" type="submit" id="btn_area_save" ><i class="icon-save"></i></button>&nbsp;
    <button class="btn btn-danger btn-xs" onclick="$(this).parent().parent().remove();"><i class="icon-trash"></i></button>
  </td>
  
</tr>
