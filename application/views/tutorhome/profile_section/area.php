<section class="panel">
	<header class="panel-heading" style="border-bottom:1px solid #808080;">
			Preferred Areas
			<span class="tools pull-right">
				<a class="fa fa-chevron-down" href="javascript:;" onclick=""></a>
		</span>
	</header>
	<div class="panel-body" id="disp_selected_area_list">
			<?php
			$selected_pincodes = array();
			foreach($selected_areas as $area){ 
				$selected_pincodes[] =  $area['pincode'];
				echo "<div class='col-lg-12'>&nbsp;&nbsp;&nbsp;&nbsp;<span class='badge bg-inverse'><b>".$area['pincode']."</b></span> -> ".$area['area_name_list']."</div>"; 
			} ?>
			<button id="update-tutor-area" class="btn btn-info pull-right" type="button" onclick="tmt_toggle('#disp_selected_area_list','#disp_checkbox_area_list');"><i class="fa fa-edit"></i> Edit</button>
	</div>
	<div class="panel-body dn" id="disp_checkbox_area_list">
		<form name="frm_select_areas" id="frm_select_areas" method="post">
				<div class=" form-group col-lg-offset-4 col-lg-12">
					<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="fa fa-save"></i> Save</button>
					<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#disp_checkbox_area_list','#disp_selected_area_list','','#update-tutor-area');"><i class="fa fa-danger"></i> Cancel</button>                                        
				</div>
				<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $tutor_id; ?>">
				<ol>
				<?php 	$tmp_zone=0; 
						$city = 0;
						echo "<div>";
				foreach($area_list as $area) { 
					if($city != $area['city_id']) {
						$city = $area['city_id'];
						echo "</div><div class='areas_list_items'><li style='background:#53BEE6;' class='horizontal-bar col-lg-12'><div class='dd-handle'><i class='fa fa-cog'></i> ".$area['city_name']."</div></li>";
						?>
						<input type='checkbox' name="" class="check_all" value=""><span class=''><b>&nbsp;&nbsp;Select All</b></span>
						<?php
					}
					if($tmp_zone != $area['zone_id']){
						$tmp_zone = $area['zone_id'];
						
						if($area['zone_id'] >1)
							echo "</div><div class='areas_list_items'><li class='horizontal-bar col-lg-12'><div class='dd-handle'>".$area['zone_name']."</div></li>";
						?>
						<input type='checkbox' name="" class="check_all" value=""><span class=''><b>&nbsp;&nbsp;Select All</b></span>
						<?php
							
					}
				?>
					<div class="col-lg-12" >
						<?php
							$check_selected = "";
							if(in_array($area['pincode'], $selected_pincodes))
								$check_selected = "checked";
						?>
						<input type="checkbox" name="area_ids[]" <?php echo $check_selected; ?> class="area_checkbox" value="<?php echo $area['pincode']; ?>"><?php echo "&nbsp;&nbsp;&nbsp;&nbsp;<span class='badge bg-inverse'><b>".$area['pincode']."</b></span> -> ".$area['area_name_list']; ?> 
					</div>
				<?php } ?>
				</ol>          
				<div class="form-group col-lg-offset-4 col-lg-12">
					<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="fa fa-save"></i> Save</button>
					<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#disp_checkbox_area_list','#disp_selected_area_list','','#update-tutor-area');"><i class="fa fa-danger"></i> Cancel</button>
				</div>
		</form>
	</div>
</section>
<script type="text/javascript">
initTutor();
</script>