<div id="contentholder"></div>
<section id="main-content" class="add_tutor_form">
  <section class="wrapper">
	  <!-- page start-->
	  <div class="row">
		<aside class="profile-nav col-lg-2">
		  <section class="panel">
			<div class="user-heading round">
			  <a href="#">
				<img src="<?php echo base_url();?>css/img/default3.png" alt="">
			  </a>
			</div>
		  </section>
		</aside>
		<form role="form" name="frm_tutor_general_info" id="frm_tutor_general_info" method="post" action="save">
		<aside class="profile-info col-lg-10">
		  <section class="panel">
					<!-- Tutor General info -->
					<div class="panel-body bio-graph-info">
						<h1>General Information</h1>
						<div class="row" id="tutor-general-edit">
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="name"><i class="icon-star star-color"></i> Name</label>
								<div class="col-lg-7">
									<input type="text" id="tutor_name" name="tutor_name" class="form-control" >
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="Mobile"><i class="icon-star star-color"></i> Mobile Number</label>
								<div class="col-lg-7">
									<input type="text" id="mobile" name="mobile" class="form-control">
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="Mobile Number">Alternate Mobile 1</label>
								<div class="col-lg-7">
									<input type="text" placeholder="Alternate Mobile Number 1" id="alternate_mobile" name="alternate_mobile" class="form-control" >
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="Email">Email</label>
								<div class="col-lg-7">
									<input type="email" placeholder="Email" id="email" name="email" class="form-control" >
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" >Alternate Mobile 2</label>
								<div class="col-lg-7">
									<input type="text" placeholder="Alternate Mobile Number 2" id="alternate_mobile_2" name="alternate_mobile_2" class="form-control" >
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" >Marital Status</label>
								<div class="col-lg-7">
									<select class="form-control valid" name="marital_status" >
										<option value="">Select</option>
										<option value="Married">Married</option>
										<option value="Unmarried">Unmarried</option>
										<option value="Divorced">Divorced</option>
										<option value="Complicated">Complicated</option>
									</select>
								</div>
							  </div>
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" for="Gender"><i class="icon-star star-color"></i> Gender</label>
								  <div class="col-lg-7" style="margin-top:5px;">
									  <input type="radio" name="gender" value="M" > Male &nbsp;<input type="radio" name="gender" value="F" > Female &nbsp;
								  </div>
							  </div>
							  <div class="bio-row">
								  <label  class="col-lg-4 col-sm-2 control-label" for="total studenttaught">Student Taught</label>
								  <div class="col-lg-7">
									  <input type="text" placeholder="Enter total student till date" id="total_student_taught" name="total_student_taught" class="form-control">
								  </div>
							  </div>
							  
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" for="job type">Job Type</label>
								  <div class="col-lg-7" style="margin-top:5px;">
									  <input type="radio" name="job_type" value="P"  > Part Time &nbsp;<input type="radio" name="job_type" value="F"  > Full Time 
								  </div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="hourly rate"><i class="icon-star star-color"></i> Hourly Rate</label>
								<div class="col-lg-7">
									<input type="text" placeholder="Hourly Rate" id="hourly_rate" name="hourly_rate" class="form-control" >
								</div>
							  </div>
							  <div class="bio-row">
								<label class="col-lg-4 col-sm-2 control-label" for="Date of birth">Date Of Birth</label>
								<div class="input-append date dpYears col-lg-6" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" data-date-viewmode="years">
								  <input type="text" class="form-control" name="date_of_birth" size="16" value="" readonly="">
								  <span class="input-group-btn add-on">
									<button type="button" class="btn btn-danger"><i class="icon-calendar"></i></button>
								  </span>
								</div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" for="total studenttaught"><i class="icon-star star-color"></i> Teaching Since</label>
								  <div class="col-lg-7">
													<select class="form-control" name="teaching_since" id="teaching_since" >
													<?php 
													  for($ctr=date('Y');$ctr>=1960;$ctr--) {?>
														<option value="<?php echo $ctr; ?>" ><?php echo $ctr; ?></option>
													<?php  } ?>
													</select>
								  </div>
								</div>
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label"  for="english fluency"><i class="icon-star star-color"></i> English Fluency</label>
								  <div class="col-lg-7">
									  <select id="english_fluency" name="english_fluency" class="form-control">
										<option value="0">Select</option>
										<option value="Good">Good</option>
										<option value="Average">Average</option>
										<option value="Poor">Poor</option>
									  </select>
								  </div>
							  </div>
							  <div class="bio-row" >
								  <label class="col-lg-4 col-sm-2 control-label">Memebrship Status</label>
								  <?php echo "hello"; ?>
								  <div class="col-lg-2" style="margin-top:8px;">
									  <input type="checkbox" name="membership_status" value="1" clas="label_check" > 
								  </div>
								  <label class="col-lg-2 col-sm-2 control-label" for="priority">Rating</label>
								  <div class="col-lg-3">
									<select class="form-control" name="priority" id="priority" >
									  <option value="">Select</option>
									  <option value="1" >1</option>
									  <option value="2" >2</option>
									  <option value="3" >3</option>
									  <option value="4" >4</option>
									  <option value="5" >5</option>
									</select>
								  </div>
							  </div>
							  <br clear="all">
							  <div class="bio-row" >
								  <label class="col-lg-4 col-sm-2 control-label"  for="english fluency">Commuting Method</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									  <input type="checkbox" name="commutation[]" value="PR" > Private Vehicle <input type="checkbox" name="commutation[]" value="PB"> Public Transport
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label"  for="english fluency">Teaching Method</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									  <input type="checkbox" name="teaching_method[]" value="OL" > Online 
									  <input type="checkbox" name="teaching_method[]" value="HM" > Home Tutoring
									  <input type="checkbox" name="teaching_method[]" value="SL" > School
									  <input type="checkbox" name="teaching_method[]" value="IN" > Institute
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label"  for="area name"><i class="icon-star star-color"></i> Residential Area</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									  <input type="text" class="form-control" name="area_name" id="area_name" value="" autocomplete="off">
									  <input type="hidden" name="hd_resi_area_id" id="hd_resi_area_id" value="" >
								  </div>
								  <label class="col-lg-4 col-sm-2 control-label"  for="area name">Current Profession</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									<input type="text" class="form-control" name="tutor_current_profession" id="tutor_current_profession" value="">
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label"  for="Address">Address</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									  <textarea name="physical_address" class="form-control" id="physical_address" rows="2" cols="40"></textarea>
								  </div>
							  </div>
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Interviewed?</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									<select name="interviewed_flag" id="interviewed_flag" class="form-control" >
									  <option value="No">No</option>  
									  <option value="Yes">Yes</option>                          
									</select>
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Accomodation</label>
								  <div class="col-lg-7" >
								  	<select name="accomodation" class="form-control">
								  		<option value="">Select</option>
								  		<option value="Owned">Owned</option>
								  		<option value="Rented">Rented</option>
								  	</select>
								  </div>
							  </div>
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Interview Conclusion</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									<input type="text" name="interview_reason" class="form-control"  id="interview_reason" value="">
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Reference</label>
								  <div class="col-lg-4">
									<input type="text" class="form-control" name="reffered_by_name" placeholder="Name">
								  </div>
								  <div class="col-lg-3">
									<input type="text" placeholder="Mobile Number" class="form-control" name="reffered_by_number">
								  </div>
							  </div>
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Age</label>
								  <div class="col-lg-2">
									<input type="text" class="form-control" name="tutor_age" placeholder="Age">
								  </div>
								  <label class="col-lg-2  control-label" >Accent</label>
								  <div class="col-lg-3">
									<input type="text" placeholder="Accent" class="form-control" name="tutor_accent">
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Available Time Slots</label>
								  <div class="col-lg-7" style="margin-top:8px;">
									<input type="text" name="available_time_Slotes" class="form-control"  id="available_time_Slotes" value="">
								  </div>
							  </div>
							  
							  <br clear="all">
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Profile Status Reason</label>
								  <div class="col-lg-7" >
								  	<textarea name="profile_status_reason" class="form-control"></textarea>
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Personality</label>
								  <div class="col-lg-7" >
								  	<input class="form-control" type="text" name="personality"></input>
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Source</label>
								  <div class="col-lg-7" >
								  	<input class="form-control" type="text" name="source"></input>
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" >Relationship Manager</label>
								  <div class="col-lg-7" >
								  	<input class="form-control" type="text" name="relationship_manager"></input>
								  </div>
							  </div>
							  <div class="bio-row">
								  <label class="col-lg-4 col-sm-2 control-label" ><i class="icon-star star-color"></i> About Tutor</label>
								  <div class="col-lg-7" >
								  	<textarea class="form-control"  name="txt_about_tutor" ></textarea>
								  </div>
							  </div>
						</div>
					</div>
				</section>
				<section>
				  <div class="row col-lg-12">
					<section class="panel">
						<header class="panel-heading" style="border-bottom:1px solid #808080;"><i class="icon-star star-color"></i> 
							Subject
							<span class="tools pull-right">
							  <a class="icon-chevron-down" href="javascript:;" onclick=""></a>
						  </span>
						</header>
						<div class="panel-body" id="div_skill_checkbox">
						 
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
									  <div class=" skill_list_items skill_subcategory" style="display:block;"><b>&nbsp;&nbsp;&nbsp;+ <?php echo $subcategories[$key]; ?></b></div>
									  <div class="skill_list_items " style="margin-left:12px;">
										  <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" > Select all</label><br clear="all">
										  <?php
										  foreach ($subcategory as $key => $skill) {
										  ?>
											  <label class="checkboxes col-lg-4">
												  <input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox"  >
												  <input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" >
												  <?php echo $skill['skill_name']; ?>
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
										  <input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox"  >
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
					  <div class="panel-body" id="disp_checkbox_area_list">
								<?php $tmp_zone=0; 
									$city = 0;
								   echo "<div>";
								foreach($area_list as $area) { 
								if($city != $area['city_id']) {
								  $city = $area['city_id'];
								  echo '</div><div class="skill_category div_toggle skill_list_items horizontal-bar" style="display:block;"><b>'.$area['city_name'].'</div>';
								  echo '<div class=" skill_list_items ">';
						if($area['zone_id'] ==1){ 
						?>
								  <input type='checkbox' name="" class="check_all" value=""><span class=''><b>&nbsp;&nbsp;Select All</b></span>
								  <?php
						}
								}
								if($tmp_zone != $area['zone_id']){
								  $tmp_zone = $area['zone_id'];
								  
								  if($area['zone_id'] >1)
									echo "</div><div class='skill_list_items zone_category' style='display:block;'><li class='horizontal-bar col-lg-12'><div class='dd-handle'>".$area['zone_name']."</div></li></div><div class='skill_list_items dn'>";
								  ?>
								  <input type='checkbox' name="" class="check_all" value=""><span class=''><b>&nbsp;&nbsp;Select All</b></span>
								  <?php
								}
								?>
								<div class="col-lg-12" >
								  <input type="checkbox" name="area_ids[]"  class="area_checkbox" value="<?php echo $area['pincode']; ?>"><?php echo "&nbsp;&nbsp;&nbsp;&nbsp;<span class='badge bg-inverse'><b>".$area['pincode']."</b></span> -> ".$area['area_name_list']; ?> 
								</div>
								<?php } ?>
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
						<button id="btn_add_experience" class="btn green btn-success pull-right" type="button">
							Add New <i class="icon-plus"></i>
						</button>
					  </header>
					  <div class="panel-body">
						<table class="table  table-hover table-bordered" id="table_teaching_experience">
							<thead>
							  <tr>
								  <th>Subject & Class</th>
								  <th>School</th>
								  <th>Location</th>
								  <th>Remarks</th>
								  <th class="col-lg-1">Actions</th>
							  </tr>
							</thead>
							<tbody>
							  <tr class="dn">
								<td></td>
							  </tr>                                                   
							</tbody>
						</table>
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
							<button id="btn_add_orgn_experience" type="button" class="btn green btn-success ">
								Add New <i class="icon-plus"></i>
							</button>
						</div>
					  </header>
					  <div class="panel-body">                        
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
							</tbody>
						</table>
					  </div>
				  </section>
				  </div>
				</section>
<!-- ****************** Organization experience Detail End********************-->
<!-- ******************* Education Detail Start ************************************-->
				<section>
				  <div class="row col-lg-12">
					<section class="panel">
					  <header class="panel-heading">
						<i class="icon-star star-color"></i> Education Qualification
						 <div class="btn-group clearfix pull-right">
							<button id="btn_add_education_qualification" type="button" class="btn green btn-success ">
								Add New <i class="icon-plus"></i>
							</button>
						</div>
					  </header>
					  <div class="panel-body">
						<table class="table  table-hover table-bordered" id="table_education_detail">
							<thead>
							  <tr>
								  <th>Degree</th>
								  <th>Specialization/ Major</th>
								  <th>University</th>
								  <th>Passout Year</th>
								  <th class="col-lg-1">Actions</th>
							  </tr>
							</thead>
							<tbody>
							  <tr class="dn">
								<td></td>
							  </tr>
							</tbody>
						</table>
					  </div>
				  </section>
				  </div>
				</section>
<!-- ************************* Education Detail End **************************-->
				<section>
				  <div class="row col-lg-12">
						<div class="col-lg-6 panel-body">
						<button id="save-tutor-general-info" class="btn pull-right btn-success" type="submit" ><i class="icon-save"></i> Save</button>
					</div>
				  </div>
				</section>
				<section>
					<div class="row col-lg-12">
					  <section class="panel">
						<header class="panel-heading">
						  Recent Registered Tutor
						</header>
						<div class="panel-body" style="height:220px;overflow-y:scroll;">
						  <table class="table  table-hover table-bordered" id="table_recent_register_tutor">
							  <thead>
								<tr>
									<th>Name</th>
									<th>Mobile</th>
									<th>Hourly Rate</th>
								</tr>
							  </thead>
							  <tbody>
							  <?php foreach ($tutors as $tutor) {
								?>
								<tr>
								  <td><a href='<?php echo base_url()."tutors/display_profile?id=".$tutor["tutor_id"]; ?>' target="_blank"><?php echo $tutor['name']; ?></a></td>
								  <td><?php echo $tutor['mobile']; ?></td>
								  <td><?php echo $tutor['hourly_rate']; ?></td>
								</tr> 
								<?php
								} ?>                                
							  </tbody>
						  </table>
						</div>
					</section>
					</div>
				  </section>
			</form>

		  </aside>          
	  </div>
	  <!-- page end-->
  </section>
</section>
<script type="text/javascript">
$(document).ready(function(){
	tmt_area_lat_long_autocomplete("#area_name","tutors/pincodes_autocomplete");
	$('.dpYears').datepicker({
	  autoclose: true
	});
	$(".skill_category").click(function(){
	  toggle_skill_area(this);
	});    
	$(".skill_subcategory").click(function(){
	  toggle_subskill_area(this);
	});
	$(".zone_category").click(function(){
	  toggle_skill_area(this);
	});

	$("#frm_tutor_general_info").validate({
		rules:{
		  mobile:{
			required : true,
			remote: "checkUniqueTutor",
			minlength:10
		  },
		  area_name:{
		  	required : true
		  },
		  hourly_rate:{
		  	required : true
		  },
		  gender : {
		  	required : true
		  }

		},
		messages:{
		  mobile:{
			required : "Please Enter Mobile Number",
			remote: "Mobile Number Exist",
			minlength:"Please enter 10 digit"
		  },
		  area_name:{
		  	required : "Please enter area name"
		  },
		  hourly_rate:{
		  	required : "Please enter hourly rate"
		  },
		  gender : {
		  	required : "Please enter gender"
		  }
 
		},
		submitHandler:function(form){
		 //  if(1){
			// var tutor_data = $(form).serialize();
			// var flag = 1;
			// if(flag) {
			  blockUI();              
			  $("#save-tutor-general-info").prop('disable',true);
			  $.ajax({
				  type: "POST",
				  url: "<?php echo site_url('tutors/save'); ?>",
				  data: $(form).serialize(),
				  success: function(data){
					  $("#table_teaching_experience").html("<tr><th>Subject & Class</th><th>School</th><th>Remarks</th><th class='col-lg-1'>Actions</th></tr>");
					  $("#table_organization_experience").html("<tr><th>Organization Name</th><th>Designation</th><th class='col-lg-1'>Actions</th></tr>");
					  $("#table_education_detail").html("<tr><th>Degree</th><th>Specialization/ Major</th><th>University</th><th>Passout Year</th><th class='col-lg-1'>Actions</th></tr>");
					  $("#frm_tutor_general_info")[0].reset();
					  $("#table_recent_register_tutor").html(data);
					  $("#save-tutor-general-info").prop('disable',false);
					   unBlockUI();
			  		return false;
				  }
			  });			
		}
	});
	$('.birth-date-picker').datepicker().on('changeDate', function(e){
	  (e.viewMode=='days') ? $(this).datepicker('hide') : '';
	});

	/* For Subject */
	$(".check_all").live("click","chkAll", function( event ){
		$(this).parents('.skill_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);
	});
	$(".skill_checkbox").live('click',function(){
		$(".check_all").prop('checked',false);
	});
	// $(".check_all").on("click.chkAll", function( event ){
	//   $(this).parent('.areas_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);
	// });

	$(".area_checkbox").click(function(){
	  $(".check_all").prop('checked',false);
	});
	
	$("#back_to_search_from_profile").live("click",function(){
		$(".search_results").show();
		$("#contentholder").html("");
	});

	$("#btn_add_experience").click(function(e){
		var selected_table = '#table_teaching_experience > tbody > tr:last';
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('tutors/add_tutoring_experince'); ?>",
			data: {only_add_form:1},
			success: function(data){
				add_row_in_table(selected_table,data);
			}
		});
	});

	$("#btn_add_orgn_experience").click(function(){
		var selected_table = '#table_organization_experience > tbody > tr:last';       
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('tutors/add_organization_experince'); ?>",
			data: {only_add_form:1},
			success: function(data){
				add_row_in_table(selected_table,data);
			}
		});
	});

	$("#btn_add_education_qualification").click(function(){
		var selected_table = '#table_education_detail > tbody > tr:last';
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('tutors/add_education_detail'); ?>",
			data: {only_add_form:1},
			success: function(data){
				add_row_in_table(selected_table,data);
			}
		});
	});
	tmt_autocomplete("#address_pincode","tutors/pincodes_autocomplete");
});
function display_tutor_profile(tutor_id){
	  $.ajax({
		  type: "POST",
		  url: getBaseUrl()+"tutors/display_profile",
		  data: {tutor_id:tutor_id},
		  success: function(data){
			$(".add_tutor_form").hide();
			$("#contentholder").html(data); //$(data).find(".wrapper").html()        
			$("#back_to_search_from_profile").show();
		  }
	  });
	}
function chechUniqueMobileNumber(mobile_number){
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('tutors/checkUniqueTutor'); ?>",
				data: {mobile:mobile_number},
				success: function(data){
					if(data > 0){
					  return false;
					} else {
					  return true;
					}
				}
			});
}
</script>