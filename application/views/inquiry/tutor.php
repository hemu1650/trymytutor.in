<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<title>Tutor Registration</title>
		<meta name="description" content="" />
		<meta name="author" content="Trymytutor" />
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<link href="<?php echo base_url(); ?>assets/inquiry/css/font-awesome.css" rel='stylesheet' type='text/css' />
		<link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/bootstrap.min.css">
		<link href="<?php echo base_url(); ?>assets/inquiry/css/skin.css" rel='stylesheet' type='text/css' />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/styles.css" type="text/css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/responsive.css" type="text/css">
		<link href='https://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>
		<link href='https://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/inquiry/css/tutor-form.css" />
		<style type="text/css">
			.ui-datepicker-year,.ui-datepicker-month{
				color:black !important;
			}
			.next1{
				font-size: 19px;
				background-color: #4C90FE;
				border: 1px solid gray;
				border-radius: 30px;
				float: right;
				/*margin: -37px 30px;*/
				padding: 7px 12px;
				cursor: pointer;
				color: white;
			}
			.rt-arrow-align{
				margin-right: 150px;
			}
			.lt-arrow-align{
				margin-left: 150px;
			}
			.link-div{
				margin-bottom: 250px;
				bottom:-240px
			}
			@media only screen and (max-width: 767px) {
			.next1 {

					margin: -22px 0px;
				}
			.rt-arrow-align{
				margin-right: 0px;
				background-color: #4C90FE;
				color: white;
				margin-bottom: 0px;
				}
			.lt-arrow-align{
				margin-left: 0px;
				background-color: #4C90FE;
				color: white;
				margin-bottom: 0px;
				}
			.link-div{
				margin-bottom: 5px;
				bottom: 0px;
				}
			}
		</style>
	</head>
	<body>

		<header class="container-fluid header-layout-2">
			<div class="head-main clearfix">

				<div class="col-md-2 col-xs-4 head-middle">
					<a href="https://trymytutor.com" ><img src="https://trymytutor.com/assets/new_design/images/logo-1.png" alt="" /></a>
				</div>
				<div class="col-md-2 col-xs-8 head-left">
					<h4><a href="https://wa.me/919911699699?text=Hi!%20I'am%20inquiring%20about%20tuition%20for" style="text-decoration: none;"> 9911-699-699 </a></h4>

				</div>

				<div class="col-md-8`col-xs-2">
					<div class="navbar-header">
						<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
							MENU
							<i class="fa fa-bars"></i>
						</button>
					</div>
					<div class="collapse navbar-collapse" id="myNavbar">
						<ul class="nav navbar-nav navbar-right">
							
							<li>
								<a href="https://trymytutor.com/inquiry/register"> Are you parent? </a>

							</li>
							
						</ul>
					</div>
				</div>
			</div>
			</div>
		</header>
		<div class="container ">
			<div class="row">

				<div class="col-sm-offset-2 col-sm-8 wrapper-form" >
					<div id="wrapper">
						<div class="progress">
							<div class="progBar">
								<div class="barWrap">
									<div id="bar" class="bar"style="width: 0%";></div>
								</div>
							</div>
						</div>
						<form id="msform" method="post" action="registerTutor" enctype="multipart/form-data">
							<!-- progressbar -->
							<!-- fieldsets -->
							<input type="hidden" name ="tutor_id" value="<?php echo $tutor_id; ?>">
							<fieldset>
								<div>
									<p style="color: #4C90FE;"><i>It is a step-by-step form. Please do not refresh the webpage. Please do not go back while filing the form. Fill it all in one go.</i><p>
								</div>

								<h3 class="fs-subtitle"> Step-1. Where do you stay?</h3>

								<input id="tutorPinCode" type="text" name="tutorPinCode" placeholder="Type Your Location then Select" />
								<input type="hidden" name="hd_resi_area_id" id="hd_resi_area_id">
								<input type="hidden" name="area_latitude" id="area_latitude">
								<input type="hidden" name="area_longitude" id="area_longitude">
								<p></p>

								<input id="Address" type="text" name="tutor_address" placeholder="Address" />
								<p>
									Type your locality and then select it from the dropdown. If you dont find your locality search for your City or else your District or lastly your Country. We need it to match you with students from near by your Area.
								</p>
								<div class="navbar-fixed-bottom link-div">
									<a class="next1 next sec-1 action-button rt-arrow-align">
									<i>Next </i><i class=" fa fa-arrow-right"></i></a>
								</div>
								
							</fieldset>
							<fieldset>
								<h3 class="fs-subtitle"></h3>

								<div class="gender-div">
									<label class="lebel-title"> Select your gender </label>
									<input type="radio" id="radio2" name="tutor_gender" class="css3radio" checked="checked" value="M"  />
									<label class="toggler_r" for="radio2" name="tutor_gender">Male</label>
									<input type="radio" id="radio3" value="F"  name="tutor_gender" class="css3radio" />
									<label class="toggler_r" for="radio3" name="tutor_gender">Female</label>
								</div>
								<div class="form-group lefttext">
									<label for="sel1">Which year did you start teaching?</label>
									<select class="form-control" id="year" name="teaching_since">
										<?php for($i = date('Y') ; $i >1960 ; $i--) { ?>
										<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
										<?php 
										} ?>
									</select>
								</div>
								<div class="navbar-fixed-bottom link-div">
									<a class="previous lt-arrow-align"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
									<a class="next1 next sec-2 action-button rt-arrow-align">
									<i>Next </i><i class=" fa fa-arrow-right"></i></a>
								</div>
							</fieldset>

							<fieldset class="select-subject-head">
								<h3 class="fs-title">Mark Your Skills & Subjects;</h3>
									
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
													<label  data-toggle="collapse" data-target="#<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$categories[$key]); ?>" style="cursor: pointer; display: block"><i class="fa fa-plus"></i> <?php echo $categories[$key]; ?></label>
													<div  class="lefttext select_subject collapse" id="<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$categories[$key]); ?>" aria-expanded="false" style="height: 0px;">
													<?php
													foreach ($result as $sc_id => $subcategory) {
															?>
															<label  data-toggle="collapse" data-target="#<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$subcategories[$sc_id]).$key; ?>" style="cursor: pointer; display: block"><i class="fa fa-plus"></i> <?php echo $subcategories[$sc_id]; ?></label>

															<div class="lefttext select_subject collapse" id="<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$subcategories[$sc_id]).$key; ?>"  aria-expanded="false" style="height: 0px;">
																	<input type="checkbox" id="Selectall<?php echo $key.'-'.$sc_id; ?>" name="checkbox_all" class="css3checkbox check_all" onclick='if( $(this).is(":checked") ){ $(".sc_<?php echo $sc_id; ?>").prop("checked",true); } else{ $(".sc_<?php echo $sc_id; ?>").prop("checked",false); }'>
																	<label class="toggler col-lg-4" for="Selectall<?php echo $key.'-'.$sc_id; ?>"> Select all</label><br clear="all">
																	<?php
																	foreach ($subcategory as $key => $skill) {
																	?>
																		<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="css3checkbox sc_<?php echo $sc_id; ?>" id="<?php echo $skill['skill_name']; ?>">
																		<label class="toggler col-lg-4" for="<?php echo $skill['skill_name']; ?>"><?php echo $skill['skill_name']; ?></label>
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
													$cat_id = $key;
													?>
													<label  data-toggle="collapse" data-target="#<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$categories[$key]); ?>" style="cursor: pointer; display: block"><i class="fa fa-plus"></i> <?php echo $categories[$key]; ?></label>
													<div class="lefttext select_subject collapse" id="<?php echo str_replace(array(" ","/",")","(",".","&"),"-",$categories[$key]); ?>"  aria-expanded="false" style="height: 0px;">
													<input type="checkbox" name="checkbox_all" class="css3checkbox check_all" id="Selectall<?php echo $key; ?>" onclick='if( $(this).is(":checked") ){ $(".cat_<?php echo $cat_id; ?>").prop("checked",true); } else{ $(".cat_<?php echo $cat_id; ?>").prop("checked",false); }'>
													<label class="toggler" for="Selectall<?php echo $key; ?>">Select all</label><br clear="all">
													<?php
													foreach($result[0] as $key => $skill){
															?>
															<label class="checkboxes col-lg-4">
																	<input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="css3checkbox cat_<?php echo $cat_id; ?>" id="<?php echo $skill['skill_name']; ?>" >
																	<label class="toggler" for="<?php echo $skill['skill_name']; ?>"><?php echo $skill['skill_name']; ?></label>
															</label>
															<?php
													} ?>
													<br clear="all">
													</div>
													<?php
											}
										}                                      
									?>
								<div class="navbar-fixed-bottom link-div">
									<a class="previous lt-arrow-align"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
									<a class="next1 next sec-3 action-button rt-arrow-align">
									<i>Next </i><i class=" fa fa-arrow-right"></i></a>
								</div>
							</fieldset>
							<fieldset id="subject_bg">
								<h3 class="fs-subtitle">Educational Background</h3>
								<div id="educational_bg">
									<div class="row lefttext">
										<div class="col-sm-2">
											<label for="sel1">Course You Did:</label>
											<input id="degree" type="text" name="tutor_degree[]" placeholder="Associate" />											
										</div>
										<div class="col-sm-4">
											<label for="sel1">Subjects You Studied:</label>
											<input id="speciality" type="text" name="tutor_specialization[]" placeholder="Ex. Economics, Biology, English" />
										</div>
										<div class="col-sm-3">
											<label for="sel1">University:</label>
											<input id="university" type="text" name="tutor_uni[]" placeholder="New York University" />
										</div>
										<div class="col-sm-2">
											<div class="form-group">
												<label for="sel1">Year of Passing:</label>
												<select class="form-control" name="tutor_year[]" id="year" style="width:95px; padding:0;">
												<option value="Pursuing">Pursuing</option>
													<?php for($i = date('Y') ; $i >1950 ; $i--) { ?>
													<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
													<?php } ?>								
												</select>
											</div>
										</div>
										<div class="col-sm-1">
											<label></label>
											<button onclick="$(this).parent().parent().remove();" class="btn btm-sm"><i class="fa fa-remove"></i></button>
										</div>
									</div>
								</div>
								<label id="add-nother-degree" class="btn-primary"><i class=" fa fa-plus"></i>Add another Qualification</label>
								<div class="navbar-fixed-bottom link-div">
									<a class="previous lt-arrow-align"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
									<a class="next1 next sec-4 action-button rt-arrow-align">
									<i>Next </i><i class=" fa fa-arrow-right"></i></a>
								</div>
							</fieldset>
							<fieldset>
								<h3 class="fs-subtitle2">Interested in ?</h3>
								<div class="lefttext session board">

									<input type="checkbox" id="hometutoring" value="HM" name="teaching_method[]" class="css3checkbox" />
									<label class="toggler" for="hometutoring">Home Tutoring</label>
									<input type="checkbox" id="onlinetutoring" value="OL" name="teaching_method[]" class="css3checkbox" />
									<label class="toggler" for="onlinetutoring">Online Tutoring</label>
									<input type="checkbox" id="schooljob" value="SL" name="teaching_method[]" class="css3checkbox" />
									<label class="toggler" for="schooljob" > School Jobs</label>
									<input type="checkbox" id="institutejob" value="IN" name="teaching_method[]" class="css3checkbox" />
									<label class="toggler" for="institutejob"> Institute Jobs</label>

								</div>
								<input type="text" class="currentproffessiton" name="current_profession" placeholder="Your current Profession;" />
								<input type="text" id="tutordob" class="tutordob" name="dob" placeholder="Your Date Of Birth" />
								<input id="wfykabout" type="text" class="wfykabout" name="source" placeholder="Where from you came to know about us?" />
								<div class="gender-div">
									<label class="lebel-title"> Your Marital Status </label>
									<input type="radio" id="married" name="marital_status" class="css3radio" checked="checked" value="Married" />
									<label class="toggler_r" for="married">Married</label>
									<input type="radio" id="unmarried" name="marital_status" class="css3radio" value="Unmarried" />
									<label class="toggler_r" for="unmarried">Unmarried</label>
								</div>
								<div class="navbar-fixed-bottom link-div">
									<a class="previous lt-arrow-align"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
									<a class="next1 next sec-5 action-button rt-arrow-align">
									<i>Next </i><i class=" fa fa-arrow-right"></i></a>
								</div>
							</fieldset>
							<fieldset>
								<!-- <a class="previous" ><i class=" fa fa-arrow-left"><i> Back</i></i></a> -->
								<h3 class="fs-subtitle"> Write About Yourself</h3>
								<p>
									This is the chance to tell your students about yourself.
									showcase your skills. Think of it as an introduction, resume, and personal marketing brochure rolled into one.
								</p>
								<textarea name="about_tutor" class="" placeholder="Write a Portfolio here"></textarea>
								<strong class="usequestion">Take help of this questionnaire.</strong>
								<ul>
									<li>
										Who are you? 3 words to describe you. (Dont include name).
									</li>
									<li>
										Show off your interests which gives you an opportunity to stand out from other people with similar job descriptions.
									</li>
									<li>
										Write a brief account of your achievements.
									</li>
									<li>
										If you have a passion, talk about it!
									</li>
									<li>
										A bio is interesting if it conveys something unique.
									</li>
									<li>
										Where, what and with whom have you studied?
									</li>
									<li>
										Where and what have you performed?
									</li>
									<li>
										Where and what have you taught?
									</li>
									<li>
										What do you think is distinct about your style of Teaching?
									</li>
									<li>
										What are your core subjects and for which levels?
									</li>
									<li>
										Share some experience about the students you have taught?
									</li>
									<li>
										Do you provide extra materials for studies, notes,
									</li>
									<li>
										How you're different from other tutors?
									</li>
									<li>
										Why the student should prefer you?
									</li>
									<li>
										Quality to be a good tutor.
									</li>
									<li>
										Scores and achievements of your students.
									</li>
									<li>
										Highlight Your Professional Skills, Write a Portfolio.
									</li>
									<li>
										Education and accomplishments
									</li>
									<li>
										TryMyTutor’s Tutoring Eligibility Test’s & Interview results
									</li>
									<li>
										One line for students to inspire them.
									</li>
									<li>
										The best profiles are complete, well-written, error-free, and feature a professional,

									</li>
								</ul>
								<div class="navbar-fixed-bottom link-div">
									<a class="previous lt-arrow-align"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
									<button type="submit" name="next" value="Save" class="next1 next sec-7 action-button rt-arrow-align">Save</button>
									<!-- <a class="next1 next sec-7 action-button rt-arrow-align" onclick="form.submit();">
									<i>Save</i></a> -->
								</div>
								<!-- <input type="Submit" name="next" id="final_btn_submit" class="next sec-7  action-button navbar-fixed-bottom" value="Save Deatils" /> -->
							</fieldset>

						</form>
					</div>
				</div>
			</div>
		</div>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/jquery.js"></script>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    	<link href="<?php echo base_url(); ?>assets/inquiry/css/jquery-ui-1.10.1.custom.min.css" rel="stylesheet"/>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/tutor-form.js"></script>
		
		<script type="text/javascript">
			 $(document).ready(function() {
			 	$('#final_btn_submit').prop('disabled',true);
			 	$('#filetutorpic').on('change', function(evt) {
			 		var file_size = this.files[0].size;
			 		var error_msg = '';
			 		if(file_size > 8192000)
			 			error_msg = 'Please upload profile picture having size less than 100kb';

			 		var ext = $('#filetutorpic').val().split('.').pop().toLowerCase();
			 		if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
			 			error_msg = 'Please upload file having extension gif,png,jpg,jpeg';
			 		} 
			 		var filename = $('input[type=file]').val().split('\\').pop();
			 		if(error_msg != '' && filename != ''){
			 			$('#file_upload_error').text(error_msg);
			 			$('#final_btn_submit').prop('disabled',true);
			 		} else {
			 			$('#final_btn_submit').prop('disabled',false);
						$('#file_upload_error').text('');
			 		}

			 	});				
			 });
		</script>
	</body>
</html>