<h1>General Information
							<button id="update-tutor-general-info" class="btn btn-info pull-right margin5" type="button" onclick="tmt_toggle('#tutor-general-info','#tutor-general-edit',this,'#edit-button-set');"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button>
						</h1>
						<!-- Display Info -->
						<div class="row" id="tutor-general-info">
							<div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 1 </div>: <?php if($general_info->alternate_mobile) echo $general_info->alternate_mobile; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Email </div>: <?php if($general_info->email) echo $general_info->email; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 2 </div>: <?php if($general_info->alternate_mobile_2) echo $general_info->alternate_mobile_2; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Marital Status </div>: <?php if($general_info->marital_status) echo $general_info->marital_status; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Gender </div>: <?php if($general_info->gender =="M") echo "Male"; else if($general_info->gender =="F") echo "Female"; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Total Student Taught</div>: <?php echo $general_info->student_taught; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Job Type </div>: <?php if($general_info->job_type == "P") echo "Part Time"; else if($general_info->job_type =="F") echo "Full Time"; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Hourly Rate </div>: <?php echo $general_info->hourly_rate; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Date Of Birth</div>: <?php if($general_info->dob) echo date("d-M-Y",$general_info->dob);  ?>
							</div>                          
							<div class="bio-row">
									<div class="col-lg-4">Teaching Since </div>: <?php if($general_info->teaching_since) echo $general_info->teaching_since; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Membership Status </div>: <?php if($general_info->paid_member) echo '<span class="label label-success">Paid</span>';  else echo '<span class="label label-danger">Not Paid</span>'; ?>
							</div>
							<div class="bio-row">
									 <?php $commuting = explode("|",$general_info->commuting_method); 
											$commuting_method =array();
											foreach($commuting as $method){
												if($method == "PB")
													$commuting_method[] ="Public Transport";
												if($method == "PR")
													$commuting_method[] ="Private Vehicle";
											}
									?>
									<div class="col-lg-4">Commuting Methods </div>: <?php if(!empty($commuting_method)) echo implode(",",$commuting_method); ?>
							</div>
							<div class="bio-row">
									<?php $teaching = explode("|",$general_info->teaching_method); 
											$teaching_method =array();
											foreach($teaching as $method){
												if($method == "OL")
													$teaching_method[] ="Online";
												if($method == "HM")
													$teaching_method[] ="Home Tution";
												if($method == "SL")
													$teaching_method[] ="School";
												if($method == "IN")
													$teaching_method[] ="Institute";
											}
									?>
									<div class="col-lg-4">Teaching Preference </div>: <?php if(!empty($teaching_method)) echo implode(",",$teaching_method); ?>
							</div>                          
							<div class="bio-row">
									<div class="col-lg-4">Residential Area </div>: <?php if($resi_area_detail[0]['area_name']) echo $resi_area_detail[0]['area_name'].' ('.$resi_area_detail[0]['pincode'].')';   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Address </div>: <?php if($general_info->physical_address) echo $general_info->physical_address;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Rating </div>: <?php if($general_info->priority) echo $general_info->priority;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Accomodation </div>: <?php if($general_info->accomodation) echo $general_info->accomodation;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Current Profession </div>: <?php if($general_info->current_profession) echo $general_info->current_profession;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Interviewed? </div>: <?php if($general_info->interviewed_flg) echo $general_info->interviewed_flg;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Reference </div>: <?php if($general_info->reffered_by_name) echo $general_info->reffered_by_name;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Reference By Number </div>: <?php if($general_info->reffered_by_number) echo $general_info->reffered_by_number;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Age </div>: 
									<?php if($general_info->dob) {
										$from = new DateTime(date('Y-m-d',$general_info->dob));
										$to   = new DateTime('today');
										echo $from->diff($to)->y;
									}
								    ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Available Time Slots </div>: <?php if($general_info->available_slots) echo $general_info->available_slots;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Source </div>: <?php if($general_info->source) echo $general_info->source;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Entry Date </div>: <?php if($general_info->reg_date) echo date('d-M-Y H:i:s',$general_info->reg_date);   ?>
							</div>
							<div class="bio-row">
								<div class="col-lg-4">Short Link </div>: <?php if($general_info->short_link) echo $general_info->short_link;   ?>
							</div>
							<br>
							<div class="bio-row">
							  &nbsp;
							</div>
							<div style="margin-left: 15px;">
								<div class="col-lg-2">About Tutor</div>: 
								<div style="margin-left: 200px;margin-right: 50px;">
								<?php if($general_info->about_tutor) {
				                        $tutor_sentence = explode("\n",$general_info->about_tutor);
				                        $tmp_sentence = array();
				                        foreach ($tutor_sentence as $key => $info) {
				                            $tmp_sentence[] = ucfirst(strtolower(trim($info)));  
				                        }
				                        $about_tutor = implode("\n",$tmp_sentence);
				                        $about_tutor = explode(".",$about_tutor);
				                        $tutor_sentence = array();
				                        foreach ($about_tutor as $key => $info) {
				                            $arr = explode(' ',trim($info));
				                            $temp  = ucfirst(strtolower(trim($arr[0])));  
				                            unset($arr[0]);
				                            $tutor_sentence[] = $temp." ".implode(" ",$arr);
				                        }
				                        echo $tutor_sentence =  implode(". ",$tutor_sentence); 
									} ?>
								</div>
							</div>
							<h1 style="margin-left: 10px;">  Banking Detail</h1>
							<div class="bio-row">
								<div class="col-lg-4">Bank Account No </div>: <?php if($general_info->bank_acc_no) echo $general_info->bank_acc_no;   ?>
							</div>
							<div class="bio-row">
								<div class="col-lg-4">Bank Account Name </div>: <?php if($general_info->bank_acc_name) echo $general_info->bank_acc_name;   ?>
							</div>
							<div class="bio-row">
								<div class="col-lg-4">Bank IFSC code </div>: <?php if($general_info->bank_ifsc_code) echo $general_info->bank_ifsc_code;   ?>
							</div>
							<div class="bio-row">
								<div class="col-lg-4">Relationship Manager </div>: <?php if($general_info->relationship_manager) echo $general_info->relationship_manager;   ?>
							</div>
						</div>
						<div>
							
						
		<!-- Edit Info -->
			<div class="row dn" id="tutor-general-edit">
				<form role="form" name="frm_tutor_general_info" id="frm_tutor_general_info" method="post" action="save">
					<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="name"><i class="fa fa-star" aria-hidden="true"></i></i> Name <i style="cursor:help" title="First And Last" class="fa fa-question-circle-o" aria-hidden="true"></i></label>
							<div class="col-lg-7">
							<?php if($general_info->paid_member==1 && $general_info->name) {?>
								<label><?= $general_info->name ?></label>
								<input type="hidden" id="tutor_name" name="tutor_name" value="<?php echo $general_info->name; ?>">

							<?php }else{?>

								<input type="text" id="tutor_name" name="tutor_name" class="form-control" placeholder="Your Name" value="<?php echo $general_info->name; ?>">
							<?php }?>
							</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="Mobile"><i class="fa fa-star" aria-hidden="true"></i></i> Mobile Number <i style="cursor:help" title="Primary number on which you wish recieve tuition's notifications" class="fa fa-question-circle-o" aria-hidden="true"></i></label>
							<div class="col-lg-7">
							<?php if($general_info->mobile) {?>
								<label><?= $general_info->mobile ?></label>
								<input type="hidden" id="mobile" name="mobile" value="<?php echo $general_info->mobile; ?>">
							<?php }else{?>
								<input type="text" id="mobile" name="mobile" class="form-control" value="<?php echo $general_info->mobile; ?>">
							<?php } ?>
							</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="Mobile Number">Alternate Mobile 1</label>
							<div class="col-lg-7">
							<?php if($general_info->paid_member==1 && $general_info->alternate_mobile) {?>
								<label><?= $general_info->alternate_mobile ?></label>
								<input type="hidden" id="alternate_mobile1" name="alternate_mobile" value="<?php echo $general_info->alternate_mobile; ?>">
							<?php }else{?>
								<input type="text" placeholder="Alternate Mobile Number 1" id="alternate_mobile1" name="alternate_mobile" class="form-control" value="<?php echo $general_info->alternate_mobile; ?>">
							<?php } ?>
							</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="Email">Email</label>
							<div class="col-lg-7">
								<input type="email" placeholder="Email" id="email" name="email" class="form-control" value="<?php echo $general_info->email; ?>">
							</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Alternate Mobile 2</label>
						<div class="col-lg-7">
						<?php if($general_info->paid_member==1 && $general_info->alternate_mobile_2) {?>
								<label><?= $general_info->alternate_mobile_2 ?></label>

							<?php }else{?>
							<input type="text" placeholder="Alternate Mobile Number 2" id="alternate_mobile_2" name="alternate_mobile_2" class="form-control" value="<?php echo $general_info->alternate_mobile_2; ?>" >
							<?php } ?>
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Marital Status</label>
						<div class="col-lg-7">
							<select class="form-control valid" name="marital_status" >
								<option value="">Select</option>
								<option value="Married" <?php if($general_info->marital_status  == "Married") { echo "selected"; } ?> >Married</option>
								<option value="Unmarried" <?php if($general_info->marital_status  == "Unmarried") { echo "selected"; } ?>>Unmarried</option>
								<option value="Divorced" <?php if($general_info->marital_status  == "Divorced") { echo "selected"; } ?>>Divorced</option>
								<option value="Complicated" <?php if($general_info->marital_status  == "Complicated") { echo "selected"; } ?>>Complicated</option>
							</select>
						</div>
					</div>
					<br clear="all">
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="Gender"><i class="fa fa-star" aria-hidden="true"></i> Gender</label>
						<div class="col-lg-7" style="margin-top:5px;">
							<input type="radio" name="gender" value="M" <?php if($general_info->gender =="M") echo "checked";  ?>> Male &nbsp;<input type="radio" name="gender" value="F" <?php if($general_info->gender =="F") echo "checked";  ?>> Female &nbsp;
						</div>
					</div>
					<div class="bio-row">
						<label  class="col-lg-4 col-sm-2 control-label" for="total studenttaught">Student Taught <i style="cursor:help" title="Total number of students you have taught so far." class="fa fa-question-circle-o" aria-hidden="true"></i></label>
						<div class="col-lg-7">
							<input type="text" placeholder="Enter total student till date" id="total_student_taught" name="total_student_taught" class="form-control" value="<?php echo $general_info->student_taught; ?>">
						</div>
					</div>
									
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="job type">Job Type</label>
						<div class="col-lg-7" style="margin-top:5px;">
							<input type="radio" name="job_type" value="P" <?php if($general_info->job_type == "P") echo "checked"; ?> > Part Time &nbsp;<input type="radio" name="job_type" value="F" <?php if($general_info->job_type == "F") echo "checked"; ?> > Full Time 
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="hourly rate"><i class="fa fa-star" aria-hidden="true"></i> Hourly Rate</label>
						<div class="col-lg-7">
							<input type="text" placeholder="Hourly Rate" id="hourly_rate" name="hourly_rate" class="form-control" value="<?php echo $general_info->hourly_rate; ?>">
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="Date of birth">Date Of Birth</label>
						<div class="input-append date dpYears col-lg-6" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" data-date-viewmode="years">
							<input type="text" class="form-control" size="16" name="date_of_birth" readonly="" value="<?php if($general_info->dob) echo date('d-M-Y',$general_info->dob);  ?>">
							<span class="input-group-btn add-on">
								<button type="button" class="btn btn-danger"><i class="fa fa-calendar"></i></button>
							</span>
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" for="total studenttaught"><i class="fa fa-star" aria-hidden="true"></i> Teaching Since <i style="cursor:help" title="Which year you started teaching? This will calculate your experience in years." class="fa fa-question-circle-o" aria-hidden="true"></i></label>
						<div class="col-lg-7">
							<div class="input-append date dpMonths" data-date="102/2012" data-date-format="mm/yyyy" data-date-viewmode="years" data-date-minviewmode="months">
								<select class="form-control" name="teaching_since" id="teaching_since" >
									<?php 
										for($ctr=date('Y');$ctr>=1960;$ctr--) {?>
											<option value="<?php echo $ctr; ?>" <?php if($general_info->teaching_since == $ctr){ echo "selected"; } ?> ><?php echo $ctr; ?></option>
									<?php  } ?>
								</select>
							</div>
						</div>
					</div>
					<br clear="all">
					<div class="bio-row" >
						<label class="col-lg-4 col-sm-2 control-label"  for="english fluency">Commuting Method</label>
						<div class="col-lg-7" style="margin-top:8px;">
							<input type="checkbox" name="commutation[]" value="PR" <?php if(in_array("PR",explode("|",$general_info->commuting_method))) echo "checked"; ?> > Private Vehicle 
							<input type="checkbox" name="commutation[]" value="PB" <?php if(in_array("PB",explode("|",$general_info->commuting_method))) echo "checked"; ?> > Public Transport
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label"  for="english fluency">Teaching Method</label>
						<div class="col-lg-7" style="margin-top:8px;">
							<input type="checkbox" name="teaching_method[]" value="OL" <?php if(in_array("OL",explode("|",$general_info->teaching_method))) echo "checked"; ?>> Online 
							<input type="checkbox" name="teaching_method[]" value="HM" <?php if(in_array("HM",explode("|",$general_info->teaching_method))) echo "checked"; ?>> Home Tutoring
							<input type="checkbox" name="teaching_method[]" value="SL" <?php if(in_array("SL",explode("|",$general_info->teaching_method))) echo "checked"; ?>> School
							<input type="checkbox" name="teaching_method[]" value="IN" <?php if(in_array("IN",explode("|",$general_info->teaching_method))) echo "checked"; ?>> Institute
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label"  for="area name"><i class="fa fa-star" aria-hidden="true"></i>Residential Area <i style="cursor:help" title="Enter your location or pincode to select it from the drop-down list. We need it to match you with the students from nearby. " class="fa fa-question-circle-o" aria-hidden="true"></i></label>
						<div class="col-lg-7" style="margin-top:8px;">
						<?php if($general_info->paid_member==1 && $resi_area_detail[0]['area_name']) {?>
							<label><?= $resi_area_detail[0]['area_name'].'('.$resi_area_detail[0]['pincode'].')' ?></label>
							<input type="hidden" name="area_name" id="area_name" value="<?php echo $resi_area_detail[0]['area_name'].' ('.$resi_area_detail[0]['pincode'].')'; ?>">
						<?php }else{ ?>
							<input type="text" class="form-control" name="area_name" id="area_name" value="<?php echo $resi_area_detail[0]['area_name'].' ('.$resi_area_detail[0]['pincode'].')'; ?>">
						<?php } ?>
							<input type="hidden" name="hd_resi_area_id" id="hd_resi_area_id" value="<?php echo $resi_area_detail[0]['area_id'] ?>" >
						</div>
						<label class="col-lg-4 col-sm-2 control-label"  for="area name">Current Profession</label>
						<div class="col-lg-7" style="margin-top:8px;">
							<input type="text" class="form-control" name="tutor_current_profession" id="tutor_current_profession" value="<?php echo $general_info->current_profession; ?>">
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label"  for="Address">Address</label>
						<div class="col-lg-7" style="margin-top:8px;">
						<?php if($general_info->paid_member==1 && $general_info->physical_address) {?>
							<label><?= $general_info->physical_address ?></label>
							<input type="hidden" name="physical_address" id="physical_address" value="<?php echo $general_info->physical_address; ?>">
						<?php }else{?>
							<textarea name="physical_address" class="form-control" id="physical_address" rows="2" cols="40"><?php echo $general_info->physical_address; ?></textarea>
						<?php } ?>
						</div>
					</div>
					<br clear="all">
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Accomodation</label>
		    			<div class="col-lg-7" >
							<select name="accomodation" class="form-control">
								<option value="">Select</option>
								<option value="Owned" <?php if($general_info->accomodation == "Owned") echo "selected";  ?>>Owned</option>
								<option value="Rented" <?php if($general_info->accomodation == "Rented") echo "selected";  ?>>Rented</option>
							</select>
						</div>
		 		    </div>
				    <br clear="all">
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Reference</label>
						<?php if($general_info->paid_member==1 && $general_info->reffered_by_name) {?>
						<div class="col-lg-4">
							<label><?= $general_info->reffered_by_name ?></label>
							<input type="hidden" name="reffered_by_name" placeholder="Name" value="<?php echo $general_info->reffered_by_name; ?>">
						</div>
						<div class="col-lg-3">
							<label><?= $general_info->reffered_by_number ?></label>
							<input type="hidden" placeholder="Mobile Number" name="reffered_by_number" value="<?php echo $general_info->reffered_by_number; ?>">
						</div>
						<?php }else{?>
						<div class="col-lg-4">
							<input type="text" class="form-control" name="reffered_by_name" placeholder="Name" value="<?php echo $general_info->reffered_by_name; ?>">
						</div>
						<div class="col-lg-3">
							<input type="text" placeholder="Mobile Number" class="form-control" name="reffered_by_number" value="<?php echo $general_info->reffered_by_number; ?>">
						</div>
						<?php } ?>
					</div>
					<br clear="all">
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Available Time Slots</label>
						<div class="col-lg-7" style="margin-top:8px;">
							<input type="text" name="available_time_Slotes" class="form-control"  id="available_time_Slotes" value="<?php echo $general_info->available_slots; ?>">
						</div>
					</div>
					<br clear="all">
									
					<div class="bio-row">
					    <label class="col-lg-4 col-sm-2 control-label" >Source <i style="cursor:help" title="Where from you came to know about us ? Where from you hear about us ? Who told you about us ?" class="fa fa-question-circle-o" aria-hidden="true"></i></label>
						<div class="col-lg-7" >
						<?php if($general_info->paid_member==1 && $general_info->source) {?>
							<label><?= $general_info->source ?></label>
							<input type="hidden" name="source" value="<?php echo $general_info->source; ?>"></input>
						<?php } else{?>
						 	<input class="form-control" type="text" name="source" value="<?php echo $general_info->source; ?>"></input>
						<?php } ?>
						</div>
					</div>
					<div class="bio-row">
					    <label class="col-lg-4 col-sm-2 control-label" ><i class="fa fa-star" aria-hidden="true"></i> About Tutor <i style="cursor:help" 
					    title="Write About Yourself
This is the chance to tell your students about yourself.
Showcase your skills. Think of it as an introduction, resume, and personal marketing brochure rolled into one.	

Take help of this questionnaire.

	Who are you? 3 words to describe you. (Dont include name).
	Show off your interests which gives you an opportunity to stand out from other people with similar job descriptions.
	Write a brief account of your achievements.
	If you have a passion, talk about it!
	A bio is interesting if it conveys something unique.
	Where, what and with whom have you studied?
	Where and what have you performed?
	Where and what have you taught?
	What do you think is distinct about your style of Teaching?
	What are your core subjects and for which levels?
	Share some experience about the students you have taught?
	Do you provide extra materials for studies, notes,
	How you're different from other tutors?
	Why the student should prefer you?
	Quality to be a good tutor.
	Scores and achievements of your students.
	Highlight Your Professional Skills, Write a Portfolio.
	Education and accomplishments
	TryMyTutor’s Tutoring Eligibility Test’s & Interview results
	One line for students to inspire them.
	The best profiles are complete, well-written, error-free, and feature a professional
" 
					    class="fa fa-question-circle-o" aria-hidden="true"></i></label>
					    <div class="col-lg-7" >
						  	<textarea class="form-control" name="txt_about_tutor" placeholder="Write a portfolio"><?php echo preg_replace('/<br(\s+)?\/?>/i', ' ', $general_info->about_tutor); ?></textarea>
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Bank Account No</label>
						<div class="col-lg-7" >
							<input class="form-control" type="text" name="txt_bank_account_no" value="<?php echo $general_info->bank_acc_no; ?>"></input>
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Bank Account Name</label>
						<div class="col-lg-7" >
							<input class="form-control" type="text" name="txt_bank_account_name" value="<?php echo $general_info->bank_acc_name; ?>"></input>
						</div>
					</div>
					<div class="bio-row">
						<label class="col-lg-4 col-sm-2 control-label" >Bank IFSC Code</label>
						<div class="col-lg-7" >
							<input class="form-control" type="text" name="txt_bank_ifsc_code" value="<?php echo $general_info->bank_ifsc_code; ?>"></input>
						</div>
					</div>
					<div class="form-group">
						<div class="col-lg-offset-2 col-lg-10">
							<button id="save-tutor-general-info" class="btn btn-success margin5" type="submit" ><i class="fa fa-save"></i> Save</button>
							<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#tutor-general-edit','#tutor-general-info','#edit-button-set','#update-tutor-general-info');"><i class="fa fa-times"></i> Cancel</button>    
					</div>
				</div>
			</form>
		</div>
<script type="text/javascript">
initTutor();
</script>