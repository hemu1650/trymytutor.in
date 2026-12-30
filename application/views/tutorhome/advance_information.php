<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading" style="border-bottom:1px solid #808080;">
					Subject
					<span class="tools pull-right">
						<a class="icon-chevron-down" href="javascript:;" onclick=""></a>
				</span>
			</header>
			<form action="update_skills" name="frm_select_skill" id="frm_select_skill" method="post" role="form"> 
				<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
				<?php
					$skill_list_html = '';
					foreach($selected_skills as $select_skill){
							$skill_id_list[] = $select_skill['skill_id'];
							$skill_list_html .= '<div class="col-lg-4"><i class="icon-check-sign btn-xs btn-success btn "></i> '.$select_skill['skill_name'].'</div>';
					}
				?>
				<div class="panel-body" id="div_skill_list">
					<?php echo $skill_list_html; ?>
						<br clear="all">
						<button id="update-tutor-skill" class="btn btn-info pull-right" type="button" onclick="tmt_toggle('#div_skill_list','#div_skill_checkbox',this,'#edit-button-set');"><i class="icon-edit"></i> Edit</button>
				</div>
				<div class="panel-body dn" id="div_skill_checkbox">
				 
					<?php
						$categories = array();
						foreach ($category_list as $key => $value) {
								$categories[$value['skill_category_id']] = $value['skill_category_name'];
						}
						$subcategories = array();
						foreach ($subcategory_list as $key => $value) {
								$subcategories[$value['skill_subcategory_id']] = $value['skill_subcategory_name'];
						}
						$results = array();
						foreach($skills as $key => $skill){
								$results[$skill['skill_category_id']][$skill['skill_subcategory_id']][] = $skill;
						}

						foreach($results as $key =>  $result){
							if(count($result) > 2) {
									?>
									<div class="skill_category div_toggle skill_list_items horizontal-bar" style="display:block;"><b> + <?php echo $categories[$key]; ?></b></div>
									<div class="skill_list_items">
									<?php
									foreach ($result as $key => $subcategory) {
											?>
											<div class="skill_subcategory" class=" skill_list_items" style="display:block;"><b>&nbsp;&nbsp;&nbsp;+ <?php echo $subcategories[$key]; ?></b></div>
											<div class="skill_list_items " style="margin-left:12px;">
													<label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" > Select all</label><br clear="all">
													<?php
													foreach ($subcategory as $key => $skill) {
													?>
															<label class="checkboxes col-lg-4">
																	<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox"  <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >
																	<input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" ><?php echo $skill['skill_name']; ?>
															</label>
													<?php
													}
													?>
											</div>
											<br clear="all">
											<?php
									} ?>
									</div>
									<?php
							} else {
									?>
									<div class="skill_category div_toggle skill_list_items horizontal-bar" style="display:block;"><b> + <?php echo $categories[$key]; ?></b></div>
									<div class="skill_list_items">
									<label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" > Select all</label><br clear="all">
									<?php
									foreach($result[0] as $key => $skill){
											?>
											<label class="checkboxes col-lg-4">
													<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox" <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >
													<input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" >
													<?php echo $skill['skill_name']; ?>
											</label>
											<?php
									} ?>
									<br clear="all">
									</div>
									<?php
							}
						}                                      
					?>
				
				<div class="form-group">
					<div class="col-lg-offset-4 col-lg-12">
						<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="icon-save"></i> Save</button>
						<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#div_skill_checkbox','#div_skill_list','','#update-tutor-skill');"><i class="icon-danger"></i> Cancel</button>                                        
					</div>
				</div>
			</form>
			</div>
		</section>
	</div>
</section>
<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading" style="border-bottom:1px solid #808080;">
					Preferred Areas
					<span class="tools pull-right">
						<a class="icon-chevron-down" href="javascript:;" onclick=""></a>
				</span>
			</header>
			<div class="panel-body" id="disp_selected_area_list">
					<?php
					$selected_pincodes = array();
					foreach($selected_areas as $area){ 
						$selected_pincodes[] =  $area['pincode'];
						echo "<div class='col-lg-12'>&nbsp;&nbsp;&nbsp;&nbsp;<span class='badge bg-inverse'><b>".$area['pincode']."</b></span> -> ".$area['area_name_list']."</div>"; 
					} ?>
					<button id="update-tutor-area" class="btn btn-info pull-right" type="button" onclick="tmt_toggle('#disp_selected_area_list','#disp_checkbox_area_list');"><i class="icon-edit"></i> Edit</button>
			</div>
			<div class="panel-body dn" id="disp_checkbox_area_list">
				<form name="frm_select_areas" id="frm_select_areas" method="post">
					<div class=" form-group col-lg-offset-4 col-lg-12">
						<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="icon-save"></i> Save</button>
						<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#disp_checkbox_area_list','#disp_selected_area_list','','#update-tutor-area');"><i class="icon-danger"></i> Cancel</button>                                        
					</div>

					<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
					<ol>
					<?php $tmp_zone=0; 
								$city = 0;
							 echo "<div>";
					foreach($area_list as $area) { 
						if($city != $area['city_id']) {
							$city = $area['city_id'];
							echo "</div><div class='areas_list_items'><li style='background:#53BEE6;' class='horizontal-bar col-lg-12'><div class='dd-handle'><i class='icon-cog'></i> ".$area['city_name']."</div></li>";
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
						<button id="save-tutor-skill-info" class="btn btn-success margin5" type="submit" onclick="tmt_toggle('')"><i class="icon-save"></i> Save</button>
						<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#disp_checkbox_area_list','#disp_selected_area_list','','#update-tutor-area');"><i class="icon-danger"></i> Cancel</button>
					</div>
			</form>
		</div>
		</section>
	</div>
</section>
<!--  ****************** Experience Detail **********************************-->
<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading">
				Tutoring Experience
				<div class="btn-group clearfix pull-right">
						<button id="btn_add_experience" class="btn green btn-success ">
								Add New <i class="icon-plus"></i>
						</button>
				</div>
			</header>
			<div class="panel-body">
				
				<!-- <div class="space15"></div> -->
				<form name"add_tutoring_experience" id="add_tutoring_experience" action="" method="post">
				<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
				<table class="table  table-hover table-bordered" id="table_teaching_experience">
						<thead>
							<tr>
									<th>Subject and class</th>
									<th>School</th>
									<th>Remarks</th>
									<th class="col-lg-1">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr class="dn">
								<td></td>
							</tr>
							<?php 
							$exp_ctr = 0;
							foreach($tutoring_experience as $texperience){ 
							?>
							<tr>
									<td class="dn"><span class="teaching_experince_id"><?php echo $texperience['teaching_experience_id']; ?></span></td>
									<td class="dn"><span class="disp_exp_index"><?php echo $exp_ctr; ?></span></td>
									<td><span class="disp_subject_class"><?php echo $texperience['subject_class']; ?></span></td>
									<td><span class="disp_school"><?php echo $texperience['school']; ?></span></td>
									<td><span class="disp_remarks"><?php echo $texperience['remarks']; ?></span></td>
									<td >
										<button class="btn btn-info btn-xs edit_exp_button" value="<?php echo $texperience['teaching_experience_id']; ?>"><i class="icon-edit"></i></button>
										<button class="btn btn-danger btn-xs delete_exp_button" value="<?php echo $texperience['teaching_experience_id']; ?>"><i class="icon-trash"></i></button>
									</td>
							</tr>
							<?php $exp_ctr++; 
						} ?>                             
						</tbody>
				</table>
				 </form>
			</div>
	</section>
	</div>
</section>
<!-- ****************** Organization experience Detail Start********************-->
<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading">
				Organization Experience
				<div class="btn-group clearfix pull-right">
						<button id="btn_add_orgn_experience" class="btn green btn-success ">
								Add New <i class="icon-plus"></i>
						</button>
				</div>
			</header>
			<div class="panel-body">
				<form name"add_organization_experience" id="add_organization_experience" action="" method="post">
				<table class="table  table-hover table-bordered" id="table_organization_experience">
						<thead>
							<tr>
									<th>Organization Name</th>
									<th>Designation</th>
									<th class="col-lg-1">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr class="dn">
								<td></td>
							</tr>
							<?php 
							$exp_ctr = 0;
							foreach($organization_experience as $oexperience){ 
							?>
							<tr>
									<td class="dn"><span class="teaching_organization_id"><?php echo $oexperience['organization_experience_id']; ?></span></td>
									<td class="dn"><span class="disp_orgn_index"><?php echo $exp_ctr; ?></span></td>
									<td><span class="disp_organization_name"><?php echo $oexperience['organization_name']; ?></span></td>
									<td><span class="disp_designation"><?php echo $oexperience['designation']; ?></span></td>
									<td class="col-lg-1" >
										<button class="btn btn-info btn-xs edit_orgn_exp_button" value="<?php echo $oexperience['organization_experience_id']; ?>"><i class="icon-edit"></i></button>
										<button class="btn btn-danger btn-xs delete_exp_button" value="<?php echo $oexperience['organization_experience_id']; ?>"><i class="icon-trash"></i></button>
									</td>
							</tr>
							<?php 
								$exp_ctr++; } ?>
						</tbody>
				</table>
				 </form>
			</div>
	</section>
	</div>
</section>
<!-- ****************** Organization experience Detail End********************-->
<!-- ******************* Education Detail Start ************************************-->
<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading" >
				Education Qualification
				<div class="btn-group clearfix pull-right">
						<button id="btn_add_education_qualification" class="btn green btn-success ">
								Add New <i class="icon-plus"></i>
						</button>
				</div>
			</header>
			<div class="panel-body">
				<form name"add_education_detail" id="add_education_detail" action="" method="post">
				<table class="table  table-hover table-bordered" id="table_education_detail">
						<thead>
							<tr>
									<th>Degree</th>
									<th>Specialization/ Major</th>
									<th>University</th>
									<th class="col-lg-1">Actions</th>
							</tr>
						</thead>
						<tbody>
							<tr class="dn">
								<td></td>
							</tr>
							<?php 
							$exp_ctr = 0;
							foreach($education_details as $detail){ 
							?>
							<tr>
									<td class="dn"><span class="education_detail_id"><?php echo $detail['education_id']; ?></span></td>
									<td class="dn"><span class="disp_orgn_index"><?php echo $exp_ctr; ?></span></td>
									<td><span class="disp_degree"><?php echo $detail['degree']; ?></span></td>
									<td><span class="disp_specialization"><?php echo $detail['specialization']; ?></span></td>
									<td><span class="disp_university"><?php echo $detail['university']; ?></span></td>
									<td >
										<button class="btn btn-info btn-xs edit_education_detail_button" value="<?php echo $detail['education_id']; ?>"><i class="icon-edit"></i></button>
										<button class="btn btn-danger btn-xs delete_exp_button" value="<?php echo $detail['education_id']; ?>"><i class="icon-trash"></i></button>
									</td>
							</tr>
							<?php 
								$exp_ctr++; } ?>
						</tbody>
				</table>
				 </form>
			</div>
	</section>
	</div>
</section>
<!-- ************************* Education Detail End **************************-->
<section>
	<div class="row col-lg-12">
		<section class="panel">
			<header class="panel-heading" >
				Leads 
			</header>
			<div class="panel-body">
				<table class="display table table-bordered" id="table_lead_listing">
				<thead>
				  <tr>
				    <!-- <th style="width:3px !important;"></th> -->
				    <th id="head_lead_date" class="col-lg-1 sorting">Date <input type="hidden" name="lead_date_sorting_order" id="lead_date_sorting_order" value="asc"></th>
				    <th>Lead From</th>
				    <th>Mobile</th>
				    <th>Subject</th>
				    <th>Class</th>
				    <th class="col-lg-2" >Pincodes</th>
				    <th>Rate</th>
				  <!-- id="head_demo_time" -->  
				    <th class="sorting col-lg-2">Demo Time <input type="hidden" name="demo_time_order" id="demo_time_order" value="asc"></th>
				    <th class="col-lg-1">Action</th>
				  </tr>
				</thead>
				<tbody id="lead_listing_rows">
					<?php foreach($leads as $lead){ ?> 
					<?php 
					    $status_color = "#FFF";
					    if(!empty($lead_search_status)){
					      $res = explode(",",$lead['status_ids']);
					      if($lead_search_status == 1){
					          if(!empty($res)){
					             if(in_array(3, $res) || in_array(2, $res))
					                continue;
					          }
					      }
					      else if($lead_search_status ==2){
					        if(empty($lead['status_ids']))
					          continue;
					        else if(in_array($lead_search_status, $res)){
					          if(in_array(3, $res) || in_array(1, $res))
					            continue;
					        } else {
					          continue;
					        }
					      } 
					      else if($lead_search_status == 3){
					        if(!in_array($lead_search_status, $res))
					          continue;
					      } else {
					        if(!in_array($lead_search_status, $res))
					          continue;
					      } 
					    }
					    
					    if(!empty($lead['status_ids'])){
					      $res = explode(",",$lead['status_ids']);
					        if(in_array(3, $res)) {
					            $status_color = "#ADFC9F";
					        } else if(in_array(2, $res)){
					            $status_color = "#fdfc99";
					        } else if(in_array(10, $res)) { // hired another
					            $status_color = "#FCC7C7";
					        } else if(in_array(11, $res)) { // Junk Lead
					            $status_color = "#FCC7C7";
					        } else if(in_array(12, $res)) { // Tutor
					          $status_color = "#FCC7C7";
					        }  else if(in_array(13, $res)) { // Duplicate
					          $status_color = "#FCC7C7";
					        } else if(in_array(14, $res)) { // Low Budget
					          $status_color = "#FCC7C7";
					        }else {
					          if(in_array(4, $res) && in_array(1, $res)){
					            $occurances = array_count_values($res);
					            if($occurances[4]+$occurances[1] == count($res))
					              $status_color = "#FFF";
					            else 
					              $status_color = "#fdfc99";

					          } else if(in_array(4, $res)){
					            $occurances = array_count_values($res);
					            if($occurances[4] == count($res))
					              $status_color = "#FFF";
					            else 
					              $status_color = "#fdfc99";

					          } else if(in_array(1, $res)){
					            $occurances = array_count_values($res);
					            if($occurances[1] == count($res))
					              $status_color = "#FFF";
					            else 
					              $status_color = "#fdfc99";
					          }
					          else 
					            $status_color = "#fdfc99";
					        } 
					    } else {
					      $status_color = "#FFF";
					    }
					?>
					<tr>          
					  <tr style="cursor:pointer;background-color:<?php echo $status_color; ?>">
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php
					        if(date("d-M-Y",$lead['created_date']) == date("d-M-Y")) 
					          echo date("H:i",$lead['created_date']); 
					        else 
					          echo date("d-m-y H:i",$lead['created_date']); 
					      ?>
					      <?php if($lead['source_id'] ==2){ ?> <span class="badge bg-primary pull-right">J</span><?php } ?>
					      <?php if($lead['source_id'] ==1){ ?> <span class="badge bg-info pull-right">T</span><?php } ?>
					  </td>
					  <td  onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" style="">
					    <b>
					      <?php echo $lead['lead_from']; ?>
					    </b>
					    
					  </td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);" ><?php echo $lead['mobile']; ?></td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['subject']; ?></td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['lead_class']; ?></td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['pincodes']; ?></td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php echo $lead['rate']; ?></td>
					  <td onclick="get_lead_assingment_detail(<?php echo $lead['lead_id']; ?>);"><?php if($lead['demo_time']) echo  date("d F y h:i A",$lead['demo_time']); ?> </td>
					  <td>
					    <a data-toggle="modal" id="btn_add_lead" class="btn btn-xs btn-info " onclick="edit_lead(<?php echo $lead['lead_id']; ?>,1)" href="#addLead"> <b>View</b> </a>
					  </td>
					  </tr>
					  
					  <tr id="lead_extra_detail_<?php echo $lead['lead_id']; ?>" class="dn assignment_detail details" style="background:#EEEEEE !important;">
					    <td colspan="3" style="width:200px;">
					        <?php if($lead['remarks']) { ?>
					          <span><b>Remarks</b>   : <?php echo $lead['remarks']; ?></span><br />
					        <?php } ?>
					        <?php if($lead['regular_class_time']) { ?>
					          <span><b>Regular Class Time</b>   : <?php echo date("d F y h:i A",$lead['regular_class_time']); ?></span><br />
					        <?php } ?>
					        <?php if($lead['landline']){ ?>
					          <span><b>Landline No</b> : <?php echo $lead['landline']; ?></span><br />
					        <?php } ?>
					        <?php if($lead['preffered_gender']){ ?>
					          <span><b>Gender Preference</b> : <?php if($lead['preffered_gender'] == "M" ) echo "Male"; else if ($lead['preffered_gender'] == "F" )echo "Female"; else echo "None"; ?></span><br />
					        <?php } ?>
					        <?php if($lead['student_gender']){ ?>
					          <span><b>Student Gender</b> : <?php if($lead['student_gender'] == "M" ) echo "Boy"; else if ($lead['student_gender'] == "F" )echo "Girl"; else echo "None"; ?></span><br />
					        <?php } ?>
					        <?php if($lead['address']){ ?>
					          <span><b>Address</b>   : <?php echo $lead['address']; ?></span><br /> 
					        <?php } ?>
					        <?php if($lead['school']){ ?>
					          <span><b>School</b>   : <?php echo $lead['school']; ?></span><br /> 
					        <?php } ?>
					        <?php 
					              $aletrnate_detail = "";
					              if($lead['alternate_name']) 
					                $aletrnate_detail = $lead['alternate_name'];
					              if($lead['alternate_mobile']) 
					                $aletrnate_detail .=" ( ".$lead['alternate_mobile']." )";
					        ?>             
					        <?php if($aletrnate_detail) { ?>               
					        <span><b>Alternate detail </b>   : <?php echo $aletrnate_detail; ?></span>                              
					        <?php } ?>
					    </td>
					    <td colspan="8">
					        <div id="lead_assingment_detail_<?php echo $lead['lead_id']; ?>">
					        </div>
					    </td>
					  </tr>
					</tr> 
					<?php } ?>
				</tbody>
					</table>
			</div>
		</section>
	</div>
</section>