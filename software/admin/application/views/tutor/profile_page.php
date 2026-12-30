                                     <script>  
                                         
                                         //$(document).ready(function(){
                                            //var a = document.getElementById("reg_amounts").value;
                                            // if(a == '')
                                            //     {
                                               //      $('#reg_amounts').focus();
                                               //      $('#save-tutor-general-info').prop('disabled', true);
                                                     
                                                // }
                                       //  });                                         
                                        
                                         
                                         $(document).ready(function(){
								         //$('#reg_amounts').attr('readonly', 'true');
												$('#mem_status').click(function() {
                                                 //$("#txtAge").toggle(this.checked);
												 if(document.getElementById('mem_status').checked) {
                                                // alert('Please Enter the Registration Fee Of this Tutor');
												 $("#reg_amounts").css("border-color","red");
												 $('#reg_amounts').focus();
												 $('#reg_amounts').removeAttr("readonly");
                                                 $('#save-tutor-general-info').prop('disabled', true);
												 }
												 else{
													$('#reg_amounts').attr('readonly', 'true');
													$('#reg_amounts').val('');
                                                     $("#reg_amounts").css("border-color","#0099cc");
                                                     $('#save-tutor-general-info').prop('disabled', false);
													alert('Sorry!!! You Marked this Tutor as Un-paid');
												 }
                                                 }); 
												});
                                               
                                               $(document).ready(function() {
                                                 //$('#save-tutor-general-info').attr('disabled','disabled');
                                                 $('#reg_amounts').keyup(function() {
                                                    if($(this).val() != '') {
                                                        $("#reg_amounts").css("border-color","#0099cc");
                                                       $('#save-tutor-general-info').removeAttr('disabled');
                                                    }
                                                 });
                                                 });

												$(document).ready(function(){
												$("#reg_amounts").blur(function(){
												var amt =	$('#reg_amounts').val();
												if(amt != null||amt != '' && document.getElementById('mem_status').checked)
												{
													//$('#save-tutor-general-info').prop('disabled', false);
													$("#reg_amounts").css("border-color","#0099cc");
													
												}
												else{
													$('#reg_amounts').focus();
													$('#save-tutor-general-info').prop('disabled', true);
													
												}
												});
												});

                                      </script>
											
<?php 
	if(empty($general_info->mobile) && empty($general_info->name)){
		?>
		<div id="contentholder" style="border: 1px solid red;color: red;font-size: 37px;padding: 100px;text-align: center;">
				<?php
				echo "Profile Not Available.";
				?>
		</div>
		<?php
		exit();
	}
?>
<style type="text/css">
	#tutor-general-info .col-lg-4 ,#tutor-general-info .col-lg-2 {
		font-weight: bold;
		color: #FF766C;
	}
</style>
<div id="contentholder">
<section id="main-content">
	<section class="wrapper">
		<!-- page start-->
		<div class="row">
			<aside class="profile-nav col-lg-2">
				<section class="panel">
					<div class="user-heading round">
						<a href="#">
								<img src="<?php echo base_url();?>avatar/<?php echo $general_info->profile_pic_name; ?>" alt="">
						</a>
					</div>
					<div style="margin:10px;text-align:center;">
						<a href="http://trymytutor.com/tutor/detail/<?php echo $general_info->tutor_id; ?>" target="_blank" class="btn btn-sm btn-danger" >Web Link</a>
					</div>
					<div class="user-heading round">
						<h1><?php echo $general_info->name; ?></h1>
						<p><?php echo $general_info->mobile; ?></p> <a target="_blank" href="https://wa.me/91<?php if($general_info->mobile) echo $general_info->mobile; ?>"><img src="/assets/images/whatsapp1.png"  style="height:15px;margin:0px 0px 0px 0px;width:auto" /></a>
					</div>
									<div style="padding : 10px 30px 30px 30px;border :1px solid #ff766c;">
						<?php echo form_open_multipart('tutors/cropTutorPhoto');?>
						    <br clear="all">
							<input type="file" name="tutor_profile_pic" size="20">
							<br clear="all">
							<input type="hidden" name="hd_img_tutor_id"  id="hd_img_tutor_id" value="<?php echo $general_info->tutor_id; ?>">							
							<input type="submit" class="btn btn-primary" value="Crop"><br clear="all">
							<span> <?php echo $profile_pic_error_msg; ?></span>
						</form>
					</div>
					<div style="text-align:center;margin-top :10px;border : 1px solid #ff766c;">
						
						
						<?php $address_proof_file = dirname($_SERVER["SCRIPT_FILENAME"])."/address_proof/".$general_info->address_proof_doc_name;
							if(file_exists($address_proof_file) && !empty($general_info->address_proof_doc_name)){
						 ?>
						 <h4> Address Proof 
						<a target="_blank" href="<?php echo base_url().'tutors/addressProofView?id='.$general_info->tutor_id; ?>" style="font-size:14px !important;">Large</a>
						</h4>
						<img src="<?php echo base_url()."address_proof/".$general_info->address_proof_doc_name; ?>" height="100%" width="100%">	
						<?php } else { ?>
							<h4> Address Proof </h4>
							<span>Address Proof Not Available</span>
							<?php } ?>
					</div>
					<div style="padding : 10px 30px 30px 30px;border :1px solid #ff766c;">
						<?php echo form_open_multipart('tutors/cropAddressProof');?>
						    <br clear="all">
							<input type="file" name="tutor_address_proof" size="20">
							<br clear="all">
							<input type="hidden" name="hd_img_tutor_id"  id="hd_img_tutor_id" value="<?php echo $general_info->tutor_id; ?>">	
							<input type="submit" class="btn btn-primary" value="Crop"><br clear="all">
							<span> <?php // echo $tutor_address_proof_error_msg; ?></span>	
						</form>
					</div>
					
					<div style="margin:10px;text-align:center;">
						<a href="generateShortLinkOfTutor?id=<?php echo $general_info->tutor_id; ?>"  class="btn btn-sm btn-warning" >Generate Short Link</a>
					</div>
					<div style="text-align:center;margin-top :10px;border : 1px solid #ff766c;">
						<h4>SMS Notification</h4>
						<div style="margin:10px;text-align:center;">
							<button class="btn btn-sm btn-info" type="button" onclick="send_common_sms_tutor(8,'<?php echo $general_info->mobile; ?>')" >Office Address</button>
						</div>
						<div style="margin:10px;text-align:center;">
							<button class="btn btn-sm btn-primary" type="button"  onclick="send_common_sms_tutor(9,'<?php echo $general_info->mobile; ?>')" >Memebership Request</button>
						</div>
						<div style="margin:10px;text-align:center;">
							<button class="btn btn-sm btn-danger" type="button"  onclick="send_common_sms_tutor(10,'<?php echo $general_info->mobile; ?>')" >Payment Request</button>
						</div>
					</div>
				</section>
			</aside>
			<aside class="profile-info col-lg-10">
				<section class="panel">
					<!-- Tutor General info -->
					<div class="panel-body bio-graph-info" id="div_tutor_general_info">
						<h1>General Information
							<button id="update-tutor-general-info" class="btn btn-info pull-right margin5" type="button" onclick="tmt_toggle('#tutor-general-info','#tutor-general-edit',this,'#edit-button-set');"><i class="icon-edit"></i> Edit</button>
						</h1>
						<!-- Display Info -->
						<div class="row" id="tutor-general-info">
							<div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 1 </div>: <?php if($general_info->alternate_mobile) echo $general_info->alternate_mobile; ?><a target="_blank" href="https://wa.me/91<?php if($general_info->alternate_mobile) echo $general_info->alternate_mobile; ?>"> <img src="/assets/images/whatsapp1.png"  style="height:15px;margin:0px 0px 0px 0px;" /> </a>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Email </div>: <?php if($general_info->email) echo $general_info->email; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 2 </div>: <?php if($general_info->alternate_mobile_2) echo $general_info->alternate_mobile_2; ?> <a  target="_blank" href="https://wa.me/91<?php if($general_info->alternate_mobile_2) echo $general_info->alternate_mobile_2; ?>"><img src="/assets/images/whatsapp1.png"  style="height:15px;margin:0px 0px 0px 0px;" /></a>
							</div>
                            <div class="bio-row">
									<div class="col-lg-4">Marital Status </div>: <?php if($general_info->marital_status) echo $general_info->marital_status; ?>
							</div>
                            <div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 3 </div>: <?php if($general_info->alternate_mobile_3) echo $general_info->alternate_mobile_3; ?>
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
									<div class="col-lg-4">English Fluency </div>: <?php if($general_info->english_fluency) echo $general_info->english_fluency; ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Membership Status </div>:<?php if($general_info->paid_member){     
                                        echo '<span class="label label-success">Paid</span>'; echo "  ".$general_info->reg_fee; ?>
                                <span style="font-size:14px;color:#ef5734;font-weight:bold;">Date :</span> <?php echo date('m-d-Y',strtotime($general_info->payment_date));   }
                                else{
                                    echo '<span class="label label-danger">Not Paid</span>';?>&nbsp;&nbsp;&nbsp; <?php echo $general_info->reg_fee; ?>&nbsp;&nbsp;&nbsp; <?php echo $general_info->payment_date; } ?>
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
									<div class="col-lg-4">Full Address </div>: <?php if($general_info->physical_address) echo $general_info->physical_address;   ?>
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
									<div class="col-lg-4">Interview Result </div>: <?php if($general_info->interview_reason) echo $general_info->interview_reason;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Reference </div>: <?php if($general_info->reffered_by_name) echo $general_info->reffered_by_name;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Referee's Number </div>: <?php if($general_info->reffered_by_number) echo $general_info->reffered_by_number;   ?>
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
									<div class="col-lg-4">Accent </div>: <?php if($general_info->accent) echo $general_info->accent;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Available Time Slots </div>: <?php if($general_info->available_slots) echo $general_info->available_slots;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Remark(Office Use) </div>: <?php if($general_info->profile_status_reason) echo $general_info->profile_status_reason;   ?>
							</div>
							<div class="bio-row">
									<div class="col-lg-4">Personality </div>: <?php if($general_info->personality) echo $general_info->personality;   ?>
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
							<div class="bio-row">
								<div class="col-lg-4">Website Tutor Id </div>: <?php if($general_info->website_tutor_id) echo $general_info->website_tutor_id;   ?>
							</div>
							<div style="margin-left: 10px;">
								<div class="col-lg-2 fl">About Tutor </div>: <?php if($general_info->about_tutor) {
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
							<h4 style="margin-left: 10px;">  Banking Detail</h4>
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
								<div class="col-lg-4">Relationship Executive </div>: <?php if($general_info->relationship_manager) echo $general_info->relationship_manager;   ?>
							</div>
						</div>
						<div>
							
						
						<!-- Edit Info -->
						<div class="row dn" id="tutor-general-edit">
							<form role="form" name="frm_tutor_general_info" id="frm_tutor_general_info" method="post" action="save">
									<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="name"><i class="icon-star star-color"></i> Name</label>
											<div class="col-lg-7">
													<input type="text" id="tutor_name" name="tutor_name" class="form-control" value="<?php echo $general_info->name; ?>">
											</div>
									</div>
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="Mobile"><i class="icon-star star-color"></i> Mobile Number</label>
											<div class="col-lg-7">
													<input type="text" id="mobile" name="mobile" class="form-control" value="<?php echo $general_info->mobile; ?>">
											</div>
									</div>
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="Mobile Number">Alternate Mobile 1</label>
											<div class="col-lg-7">
													<input type="text" placeholder="Alternate Mobile Number 1" id="alternate_mobile1" name="alternate_mobile" class="form-control" value="<?php echo $general_info->alternate_mobile; ?>">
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
											<input type="text" placeholder="Alternate Mobile Number 2" id="alternate_mobile_2" name="alternate_mobile_2" class="form-control" value="<?php echo $general_info->alternate_mobile_2; ?>" >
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
                                <div class="bio-row">
										<label class="col-lg-4 col-sm-2 control-label" >Alternate Mobile 3</label>
										<div class="col-lg-7">
											<input type="text" placeholder="Alternate Mobile Number 3" id="alternate_mobile_3" name="alternate_mobile_3" class="form-control" value="<?php echo $general_info->alternate_mobile_3; ?>" >
										</div>
									  </div>
									<br clear="all">
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="Gender"><i class="icon-star star-color"></i> Gender</label>
											<div class="col-lg-7" style="margin-top:5px;">
													<input type="radio" name="gender" value="M" <?php if($general_info->gender =="M") echo "checked";  ?>> Male &nbsp;<input type="radio" name="gender" value="F" <?php if($general_info->gender =="F") echo "checked";  ?>> Female &nbsp;
											</div>
									</div>
									<div class="bio-row">
											<label  class="col-lg-4 col-sm-2 control-label" for="total studenttaught">Student Taught</label>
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
											<label class="col-lg-4 col-sm-2 control-label" for="hourly rate"><i class="icon-star star-color"></i> Hourly Rate</label>
											<div class="col-lg-7">
													<input type="text" placeholder="Hourly Rate" id="hourly_rate" name="hourly_rate" class="form-control" value="<?php echo $general_info->hourly_rate; ?>">
											</div>
									</div>
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="Date of birth">Date Of Birth</label>
											<div class="input-append date dpYears col-lg-6" data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" data-date-viewmode="years">
												<input type="text" class="form-control" size="16" name="date_of_birth" readonly="" value="<?php if($general_info->dob) echo date('d-M-Y',$general_info->dob);  ?>">
												<span class="input-group-btn add-on">
													<button type="button" class="btn btn-danger"><i class="icon-calendar"></i></button>
												</span>
											</div>
											<!-- <div data-date-viewmode="years" data-date-format="dd-mm-yyyy" data-date=""  class="input-append date birth-date-picker col-lg-6">
													<input type="text" readonly="" value="" name="date_of_birth" size="16" class="form-control">
													<span class="input-group-btn add-on">
															<button class="btn btn-danger" type="button"><i class="icon-calendar"></i></button>
													</span>                                          
											</div> -->
									</div>
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" for="total studenttaught"><i class="icon-star star-color"></i> Teaching Since</label>
											<div class="col-lg-7">
													<div class="input-append date dpMonths" data-date="102/2012" data-date-format="mm/yyyy" data-date-viewmode="years" data-date-minviewmode="months">
															<select class="form-control" name="teaching_since" id="teaching_since" >
															<?php //$teaching = $tutor[0]['teaching_since'];
																	for($ctr=date('Y');$ctr>=1960;$ctr--) {?>
																		<option value="<?php echo $ctr; ?>" <?php if($general_info->teaching_since == $ctr){ echo "selected"; } ?> ><?php echo $ctr; ?></option>
															<?php  } ?>
															</select>
													</div>
											</div>
									</div>
									<br clear="all">
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label"  for="english fluency"><i class="icon-star star-color"></i> English Fluency</label>
											<div class="col-lg-7">
													<select id="english_fluency" name="english_fluency" class="form-control">
														<option value="0">Select</option>
														<option value="Good" <?php if($general_info->english_fluency == "Good") echo "selected"; ?>>Good</option>
														<option value="Average" <?php if($general_info->english_fluency == "Average") echo "selected"; ?>>Average</option>
														<option value="Poor" <?php if($general_info->english_fluency == "Poor") echo "selected"; ?>>Poor</option>
													</select>
											</div>
									</div>
									        <div class="bio-row" >
											<label class="col-lg-4 col-sm-2 control-label">Memebrship Status</label>
											<div class="col-lg-2" style="margin-top:8px;"><?php $reg_amount = $general_info->reg_fee;?>
											<input type="checkbox" name="membership_status" id="mem_status" onclick="check_member_status(this.value)" value="<?php echo $reg_amount; ?>" class="label_check" <?php if($general_info->paid_member) echo "checked"; ?> > <input type="hidden" name="pdate" value="<?php echo $general_info->payment_date; ?>">
											</div> 
											
											<label class="col-lg-2 col-sm-2 control-label" id="amount_ban" for="reg_amount">Amount</label>
											<div class="col-lg-3">
												<input type="text" class="form-control" value="<?php echo $general_info->reg_fee;?>" name="reg_amount" id="reg_amounts" placeholder="Reg Fee" >
											</div>
											<label class="col-lg-4 col-sm-2 control-label" for="priority" style="margin-top:15px;">Priority</label>
											<div class="col-lg-7">
												<select class="form-control" name="priority" id="priority" style="margin-top:10px;">
													<option value="">Select</option>
													<option value="1" <?php if($general_info->priority == 1){ echo "selected"; } ?> >1</option>
													<option value="2" <?php if($general_info->priority == 2){ echo "selected"; } ?> >2</option>
													<option value="3" <?php if($general_info->priority == 3){ echo "selected"; } ?> >3</option>
													<option value="4" <?php if($general_info->priority == 4){ echo "selected"; } ?> >4</option>
												</select>
											</div>
									</div>
									<br clear="all">
									<div class="bio-row" >
											<label class="col-lg-4 col-sm-2 control-label"  for="english fluency">Commuting Method</label>
											<div class="col-lg-7" style="margin-top:8px;">
													<input type="checkbox" name="commutation[]" value="PR" <?php if(in_array("PR",explode("|",$general_info->commuting_method))) echo "checked"; ?> > Private Vehicle <input type="checkbox" name="commutation[]" value="PB" <?php if(in_array("PB",explode("|",$general_info->commuting_method))) echo "checked"; ?> > Public Transport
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
											<!-- <label class="col-lg-4 col-sm-2 control-label"  for="Pincode">Pincode</label>
											<div class="col-lg-7" style="margin-top:8px;">
													<input type="text" class="form-control" name="address_pincode" id="address_pincode" value="<?php echo $general_info->address_pincode; ?>"><br />
											</div> -->
											<label class="col-lg-4 col-sm-2 control-label"  for="area name"><i class="icon-star star-color"></i>Residential Area</label>
											<div class="col-lg-7" style="margin-top:8px;">
													<input type="text" class="form-control" name="area_name" id="area_name" value="<?php echo $resi_area_detail[0]['area_name'].' ('.$resi_area_detail[0]['pincode'].')'; ?>">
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
													<textarea name="physical_address" class="form-control" id="physical_address" rows="2" cols="40"><?php echo $general_info->physical_address; ?></textarea>
											</div>
									</div>
									<br clear="all">
									<div class="bio-row">
											<label class="col-lg-4 col-sm-2 control-label" >Interviewed?</label>
											<div class="col-lg-7" style="margin-top:8px;">
												<select name="interviewed_flag" id="interviewed_flag" class="form-control" >
													<option value="No">No</option>	
													<option value="Yes" <?php if($general_info->interviewed_flg == "Yes") echo "selected";  ?> >Yes</option>													
												</select>
											</div>
									</div>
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
											<label class="col-lg-4 col-sm-2 control-label" >Interview Result</label>
											<div class="col-lg-7" style="margin-top:8px;">
												<input type="text" name="interview_reason" class="form-control"  id="interview_reason" value="<?php echo $general_info->interview_reason;  ?>">
											</div>
									</div>
									<div class="bio-row">
										  <label class="col-lg-4 col-sm-2 control-label" >Reference</label>
										  <div class="col-lg-4">
											<input type="text" class="form-control" name="reffered_by_name" placeholder="Name" value="<?php echo $general_info->reffered_by_name; ?>">
										  </div>
										  <div class="col-lg-3">
											<input type="text" placeholder="Mobile Number" class="form-control" name="reffered_by_number" value="<?php echo $general_info->reffered_by_number; ?>">
										  </div>
									</div>
									<br clear="all">
									<div class="bio-row">
										  <label class="col-lg-2  control-label" >Accent</label>
										  <div class="col-lg-3">
											<input type="text" placeholder="Accent" class="form-control" name="tutor_accent" value="<?php echo $general_info->accent; ?>">
										  </div>
									</div>
									<div class="bio-row">
										<label class="col-lg-4 col-sm-2 control-label" >Available Time Slots</label>
										<div class="col-lg-7" style="margin-top:8px;">
											<input type="text" name="available_time_Slotes" class="form-control"  id="available_time_Slotes" value="<?php echo $general_info->available_slots; ?>">
										</div>
									</div>
									<br clear="all">
									<div class="bio-row">
									  <label class="col-lg-4 col-sm-2 control-label" >Remark(Office Use)</label>
									  <div class="col-lg-7" >
									  	<textarea name="profile_status_reason" class="form-control"><?php echo $general_info->profile_status_reason; ?></textarea>
									  </div>
									</div>
									<div class="bio-row">
									  <label class="col-lg-4 col-sm-2 control-label" >Personality</label>
									  <div class="col-lg-7" >
									  	<input class="form-control" type="text" name="personality" value="<?php echo $general_info->personality; ?>"></input>
									  </div>
									</div>
									<div class="bio-row">
									  <label class="col-lg-4 col-sm-2 control-label" >Source</label>
									  <div class="col-lg-7" >
									  	<input class="form-control" type="text" name="source" value="<?php echo $general_info->source; ?>"></input>
									  </div>
									</div>
									<div class="bio-row">
									  <label class="col-lg-4 col-sm-2 control-label" >Short Link</label>
									  <div class="col-lg-7" >
									  	<input class="form-control" type="text" name="short_link" value="<?php echo $general_info->short_link; ?>"></input>
									  </div>
									</div>
									<div class="bio-row">
									  <label class="col-lg-4 col-sm-2 control-label" ><i class="icon-star star-color"></i> About Tutor</label>
									  <div class="col-lg-7" >
									  	<textarea class="form-control" name="txt_about_tutor" ><?php echo preg_replace('/<br(\s+)?\/?>/i', ' ', $general_info->about_tutor); ?></textarea>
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
									<div class="bio-row">
										<label class="col-lg-4 col-sm-2 control-label" >Relationship Manager</label>
										<div class="col-lg-7" >
											<input class="form-control" type="text" name="relationship_manager" value="<?php echo $general_info->relationship_manager; ?>" <?php if($general_info->relationship_manager != ''){  echo 'style="pointer-events:none;"'; } ?> ></input>
										</div>
									</div>
									<div class="form-group">
											<div class="col-lg-offset-2 col-lg-10">
												<button id="save-tutor-general-info" class="btn btn-success margin5" type="submit" ><i class="icon-save"></i> Save</button>
												<button id="cancel-tutor-general-info" class="btn btn-danger  margin5" type="button" onclick="tmt_toggle('#tutor-general-edit','#tutor-general-info','#edit-button-set','#update-tutor-general-info');"><i class="icon-danger"></i> Cancel</button>                                        
											</div>
									</div>
							</form>
						</div>
					</div>
				</section>
				<section>
			<div class="row col-lg-12" id="div_tutor_skills">

				<!-- ******************* Education Detail Start ************************************-->
				<section>
					<div class="row col-lg-12" id="tutor_education_detail">
						<section class="panel">
							<header class="panel-heading" >
								<i class="icon-star star-color"></i> Education Qualification
								<div class="btn-group clearfix pull-right dn">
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
													<th>Passout Year</th>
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
													<td><span class="disp_passout_year"><?php echo $detail['passout_year']; ?></span></td>
													<td >
														<button class="btn btn-info btn-xs edit_education_detail_button" value="<?php echo $detail['education_id']; ?>"><i class="icon-edit"></i></button>
														<button class="btn btn-danger btn-xs" type="button" onClick="delete_education_detail(this,<?php echo $detail['education_id']; ?>);"><i class="icon-trash"></i></button>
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


						<section class="panel">
							<header class="panel-heading" style="border-bottom:1px solid #808080;"><i class="icon-star star-color"></i> 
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
					<div class="row col-lg-12" id="div_tutor_areas">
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
					<div class="row col-lg-12" id="tutor_personal_teaching_experience">
						<section class="panel">
							<header class="panel-heading">
								Tutoring Experience
								<div class="btn-group clearfix pull-right dn">
										<button id="btn_add_experience" class="btn green btn-success ">
												Add New <i class="icon-plus"></i>
										</button>
								</div>
							</header>
							<div class="panel-body">
								<form name"add_tutoring_experience" id="add_tutoring_experience" action="" method="post">
									<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
									<table class="table  table-hover table-bordered" id="table_teaching_experience">
										<thead>
											<tr>
												<th>Subject and class</th>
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
											<?php 
											$exp_ctr = 0;
											foreach($tutoring_experience as $texperience){ 
											?>
											<tr>
												<td class="dn"><span class="teaching_experince_id"><?php echo $texperience['teaching_experience_id']; ?></span></td>
												<td class="dn"><span class="disp_exp_index"><?php echo $exp_ctr; ?></span></td>
												<td><span class="disp_subject_class"><?php echo $texperience['subject_class']; ?></span></td>
												<td><span class="disp_school"><?php echo $texperience['school']; ?></span></td>
												<td><span class="disp_location"><?php echo $texperience['location']; ?></span></td>
												<td><span class="disp_remarks"><?php echo $texperience['remarks']; ?></span></td>
												<td >
													<button class="btn btn-info btn-xs edit_exp_button" value="<?php echo $texperience['teaching_experience_id']; ?>"><i class="icon-edit"></i></button>
													<button class="btn btn-danger btn-xs" type="button" onClick="delete_tutoring_experience(this,<?php echo $texperience['teaching_experience_id']; ?>);"><i class="icon-trash"></i></button>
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
					<div class="row col-lg-12" id="tutor_organization_experience">
						<section class="panel">
							<header class="panel-heading">
								Organization Experience
								<div class="btn-group clearfix pull-right dn">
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
												<button class="btn btn-danger btn-xs" type="button" onClick="delete_orgn_experience(this,<?php echo $oexperience['organization_experience_id']; ?>);" ><i class="icon-trash"></i></button>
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

<!--  ****************** Payment Detail **********************************-->
				<section>
					<div class="row col-lg-12" id="tutor_payment_collection">
						<section class="panel">
							<header class="panel-heading">
								Payments
								<div class="btn-group clearfix pull-right dn">
									<button id="btn_add_payment_collection" class="btn green btn-success ">
											Add New <i class="icon-plus"></i>
									</button>
								</div>
							</header>
							<div class="panel-body">
								<form name"frm_add_payment_collection" id="frm_add_payment_collection" action="" method="post">
									<input type="hidden" name="hd_tutor_id" id="hd_tutor_id" value="<?php echo $general_info->tutor_id; ?>">
									<table class="table  table-hover table-bordered" id="table_payment_collection">
										<thead>
											<tr>
												<th class="col-lg-1">Lead Id</th>
												<th class="col-lg-1">Payment Mode</th>
												<th class="col-lg-2">Payment Amount</th>
												<th class="col-lg-2">Payment Date</th>
												<th class="col-lg-2">hours</th>
												<th class="col-lg-2">Remarks</th>
												<th class="col-lg-1">Actions</th>
											</tr>
										</thead>
										<tbody>
											<tr class="dn">
												<td></td>
											</tr>
											<?php 
											$exp_ctr = 0;
											foreach($payment_collection as $collection){ 
											?>
											<tr>
													<td class="dn"><span class="payment_collection_id"><?php echo $collection['payment_id']; ?></span></td>
													<td class="dn"><span class="disp_payment_index"><?php echo $exp_ctr; ?></span></td>
													<td>
														<a href="#addLead" onclick="edit_lead(<?php echo $collection['payment_lead_id']; ?>,1)" class="btn btn-xs btn-info " id="btn_add_lead" data-toggle="modal">
															<span class="disp_payment_lead_id"><?php echo $collection['payment_lead_id']; ?></span>
														</a>
													</td>
													<td><span class="disp_payment_mode dn"><?php echo $collection['payment_mode']; ?></span>
													</td>
													<td><span class="disp_payment_amount"><?php echo $collection['payment_amount']; ?></span></td>
													<td><span class="disp_payment_date"><?php if(!empty($collection['payment_date'])) echo date("d F y h:i A",$collection['payment_date']); ?></span></td>
													<td><span class="disp_payment_hour"><?php echo $collection['payment_hours']; ?></span></td>
													<td><span class="disp_payment_remarks"><?php echo $collection['payment_remarks']; ?></span></td>
													<td>
														<button class="btn btn-info btn-xs edit_payment_collection_button" value="<?php echo $collection['payment_id']; ?>"><i class="icon-edit"></i></button>
														<button class="btn btn-danger btn-xs" type="button" onClick="delete_payment_collection(this,<?php echo $collection['payment_id']; ?>);"><i class="icon-trash"></i></button>
													</td>
											</tr>
											<?php 
											$exp_ctr++; } ?>							

											<!-- <tr>
												<td class="dn">
													<input type="hidden" class="form-control small" name="total_tutoring_experience[]" value="1">
												</td>
												<td>
													<select class="form-control small" name="sel_payment_mode">
														<option value="1">Cash</option>
														<option value="2">Delhivery</option>
														<option value="3">Cheque</option>
													</select>
												</td>
												<td><input type="text" class="form-control small" name="txt_payment_amount" ></td>
												<td>
												<div class="input-group date tmt_date_time_picker">
													<input type="text" size="16" name="txt_payment_date" id="txt_payment_date" readonly="" class="form-control">
													<div class="input-group-btn">
														<button class="btn btn-info date-set" type="button"><i class="icon-calendar"></i></button>
													</div>
												</div>
												</td>
												<td><input type="text" class="form-control small" name="txt_payment_remarks" ></td>
												<td>
												<button id="btn_exp_save" class="btn btn-success btn-xs" type="submit"><i class="icon-save"></i></button>
												</td>
											</tr>    -->                          
										</tbody> 
									</table>
								</form>
								<div>
									<table class="table  table-hover table-bordered" >
										<thead>
											<th>Lead Id</th>
											<th>Payment</th>
											<th>Payment Date</th>
										</thead>
										<?php foreach($lead_payments as $payment){  ?>
										<tr>
											<td><?php echo $payment['lead_id'];  ?></td>
											<td><?php echo $payment['report'];  ?></td>
											<td><?php echo date("d-M-Y",$payment['assignment_dt']);  ?></td>
										</tr>
										<?php } ?>
									</table>
								</div>
							</div>
						</section>
					</div>
				</section>
<!--  ****************** Lead Statistics **********************************-->
				<section>
					<div class="row col-lg-12" >
						<section class="panel">
							<header class="panel-heading" style="border-bottom:1px solid #808080;">
								Lead Statistics
								<button class="btn-group  pull-right icon-expand" onClick="$('.panel-body-lead-statistics').toggle();">
								</button>
							</header>
							<div class="panel-body">
									<?php 
										$ctr = 0;
										if(!empty($lead_assignment_statistics_year_wise)) {
												
											foreach ($lead_assignment_statistics_year_wise as $year => $lead_assignment_statistics) {

												$ctr++;
											?>
												<span  class="btn btn-warning  <?php if($ctr != count($lead_assignment_statistics_year_wise)) { echo "panel-body-lead-statistics dn"; }?>"  > <b>Year -- <?php echo $year; ?></b></span> 	
												<table class="table  table-hover table-bordered <?php if($ctr != count($lead_assignment_statistics_year_wise)) { echo "panel-body-lead-statistics dn"; }?>" style="margin-top: 10px !important;" >
													<tbody>
														<tr>
															<td>Not Assigned</td>
															<td><b><?php if(isset($lead_assignment_statistics[1])){ echo $lead_assignment_statistics[1];  } else { echo "0"; } ?></b></td>
															<td>Assigned</td>
															<td>
																<span class="badge bg-primary"><b>
																<?php if(isset($lead_assignment_statistics[2])){ echo $lead_assignment_statistics[2];  }else { echo "0"; } ?></b></span></td>
														</tr>	
														<tr>
															<td>Confirmed</td>
															<td>
																<span class="badge bg-success"><b>
																<?php if(isset($lead_assignment_statistics[3])){ echo $lead_assignment_statistics[3];  }else { echo "0"; } ?></b>
																</span>
																</td>
															<td>Not Confirmed</td>
															<td><b><?php if(isset($lead_assignment_statistics[4])){ echo $lead_assignment_statistics[4];  }else { echo "0"; } ?></b></td>
														</tr>	
														<tr>
															<td>Demo Given</td>
															<td><b><?php if(isset($lead_assignment_statistics[5])){ echo $lead_assignment_statistics[5];  }else { echo "0"; } ?></b></td>
															<td>Followup of tutor</td>
															<td><b><?php if(isset($lead_assignment_statistics[6])){ echo $lead_assignment_statistics[6];  }else { echo "0"; } ?></b></td>
														</tr>
														<tr>
															<td>Low Budget</td>
															<td><b><?php if(isset($lead_assignment_statistics[14])){ echo $lead_assignment_statistics[14];  }else { echo "0"; } ?></b></td>
															<td>Followup of Client</td>
															<td><b><?php if(isset($lead_assignment_statistics[7])){ echo $lead_assignment_statistics[7];  }else { echo "0"; } ?></b></td>
														</tr>
														<tr>
															<td>Tutor No Busy/Not reachable/switched off</td>
															<td><b><?php if(isset($lead_assignment_statistics[8])){ echo $lead_assignment_statistics[8];  }else { echo "0"; } ?></b></td>
															<td>Client Number No Busy/Not reachable/switched off</td>
															<td><b><?php if(isset($lead_assignment_statistics[9])){ echo $lead_assignment_statistics[9];  }else { echo "0"; } ?></b></td>
														</tr>
														<tr>
															<td>Client Dont want tutor/hired another tutor</td>
															<td><b><?php if(isset($lead_assignment_statistics[10])){ echo $lead_assignment_statistics[10];  }else { echo "0"; } ?></b></td>
															<td>Junk Lead</td>
															<td><b><?php if(isset($lead_assignment_statistics[11])){ echo $lead_assignment_statistics[11];  }else { echo "0"; } ?></b></td>
														</tr>
														<tr>
															<td>Tutor</td>
															<td><b><?php if(isset($lead_assignment_statistics[12])){ echo $lead_assignment_statistics[12];  }else { echo "0"; } ?></td></b></td>
															<td>Duplicate Lead</td>
															<td><b><?php if(isset($lead_assignment_statistics[13])){ echo $lead_assignment_statistics[13];  }else { echo "0"; } ?></b></td>
														</tr>						                        
													</tbody> 
												</table>
											<?php

											}
										}
									?>
							</div>
						</section>
					</div>
				</section>
<!-- ************************* Lead Detail ************************************ -->
				<section>
					<div class="alert alert-success dn" >                
							<button type="button" class="close close-sm" data-dismiss="alert">
									<i class="icon-remove"></i>
							</button>
							<strong>Well done!</strong> Lead Saved Successfully.
							<br />
					</div> 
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
								    <th>Lead Id</th>
								    <th id="head_lead_date" class="col-lg-1 sorting">Date <input type="hidden" name="lead_date_sorting_order" id="lead_date_sorting_order" value="asc"></th>
								    <th>Lead From</th>
								    <th>Mobile</th>
								    <th>Subject</th>
								    <th>Class</th>
								    <th class="col-lg-2" >Pincodes</th>
								    <th>Rate</th>
								  <!-- id="head_demo_time" -->  
								    <th class="sorting col-lg-2">Demo Time <input type="hidden" name="demo_time_order" id="demo_time_order" value="asc"></th>
								    <th>Assign To</th>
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
									  <td><?php echo $lead['lead_id']; ?></td>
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
									  <td><?php echo $lead['assign_user_id'] ?></td>
									  <td>
									    <a data-toggle="modal" id="btn_add_lead" class="btn btn-xs btn-info " onclick="edit_lead(<?php echo $lead['lead_id']; ?>)" href="#addLead"> <b>View</b> </a>
									    <a title="Lead history" href="<?php echo base_url().'leads/index?search_mobile='.$lead['mobile']; ?>"  onClick="show_similar_leads(<?php echo $lead['mobile']; ?>);"><i class="icon-search"></i></a>
									  </td>
									  </tr>
									  
									  <tr id="lead_extra_detail_<?php echo $lead['lead_id']; ?>" class="dn assignment_detail details" style="background:#EEEEEE !important;">
									    <td colspan="3" style="width:200px;">
									        <?php if($lead['remarks']) { ?>
									          <span><b>Remarks</b>   : <?php echo $lead['remarks']; ?></span><br />
									        <?php } ?>
									        <?php if($lead['regular_class_time']) { ?>
									          <span><b>Preffered Class Time</b>   : <?php echo $lead['regular_class_time']; ?></span><br />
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
									        <br/>
							       			<input type="text" name="hd_mobile_number_for_sms_<?php echo $lead['lead_id']; ?>" id="hd_mobile_number_for_sms_<?php echo $lead['lead_id']; ?>" value="<?php echo $lead['mobile']; ?>" data-mobile-number="<?php echo $lead['mobile']; ?>">									
											<select name="txt_sms_template_<?php echo $lead['lead_id']; ?>" id="txt_sms_template_<?php echo $lead['lead_id']; ?>" onClick="javascript:showHideSMSOption(jQuery(this).val(),<?php echo $lead['lead_id']; ?>);">
												<option value="Dear Parent ">Parent</option>
												<option value="DearTeacher ">Teacher</option>
												<option value="DearStudent, ">Student</option>
												<option value="Call back">Call back</option>
												<!-- <option value="Parent Link">Parent Link</option>
												<option value="Teacher Link">Teacher Link</option> -->
											</select>
											<div id="send_sms_to_teacher_<?php echo $lead['lead_id']; ?>" class="dn">
												<textarea name="txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#teacher_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" >Call Now <?php echo $lead['lead_from']." ".$lead['mobile']." ".$lead['address']; ?> </textarea><br clear="all"><br />
												<span id="teacher_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
												<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_teacher(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
												<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_sms_box_teacher_<?php echo $lead['lead_id']; ?>','#teacher_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
											</div>
											<div id="send_sms_to_parents_<?php echo $lead['lead_id']; ?>">
												<textarea name="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" id="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#parent_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_send_sms_box_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" >I've assigned these tutors for <?php echo $lead['subject']; ?></textarea><br clear="all"><br />
												<span id="parent_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
												<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
												<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_sms_box_<?php echo $lead['lead_id']; ?>','#parent_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
											</div>
											<div id="send_sms_to_parents_callback_<?php echo $lead['lead_id']; ?>" class="dn">
												<textarea name="txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>" 
													onkeyup="countSMSCharacter(this,'#callback_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>" 
													class="col-lg-12" rows="5" ><?php echo $callback_sms_template; ?></textarea><br clear="all"><br />
												<span id="callback_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters 
												<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_callback_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
												<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_send_callback_sms_box_<?php echo $lead['lead_id']; ?>','#callback_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
											</div>
											<div id="send_parent_link_<?php echo $lead['lead_id']; ?>" class="dn">
												<textarea name="txt_parent_link_<?php echo $lead['lead_id']; ?>" id="txt_parent_link_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_parent_link_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" >Please register on below link to get a tutor.
												https://trymytutor.com/inquiry/register</textarea><br clear="all"><br />
												<span id="parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
												<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_parent(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
												<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_parent_link_<?php echo $lead['lead_id']; ?>','#parent_link_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
											</div>
											<div id="send_teacher_link_<?php echo $lead['lead_id']; ?>" class="dn">
												<textarea name="txt_teacher_link_<?php echo $lead['lead_id']; ?>" id="txt_teacher_link_<?php echo $lead['lead_id']; ?>" onkeyup="countSMSCharacter(this,'#teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>',12)" id="txt_teacher_link_<?php echo $lead['lead_id']; ?>" class="col-lg-12" rows="5" >Please get Register with us on below link.
												https://trymytutor.com/inquiry/tutor</textarea><br clear="all"><br />
												<span id="teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>"></span> Characters	
												<button value="1" type="button" name="save" class="btn btn-success btn-xs pull-right" style="margin-left:5px;" onclick="send_inquiry_sms_to_teacher(<?php echo $lead['lead_id']; ?>);"><i class="icon-location-arrow"></i> Send</button>
												<button type="button" class="btn btn-primary btn-xs pull-right" onclick="countSMSCharacter('#txt_teacher_link_<?php echo $lead['lead_id']; ?>','#teacher_link_sms_char_count_<?php echo $lead['lead_id']; ?>',12)"><i class="icon-keyboard"></i> Calculate</button>
											</div>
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
			</aside>
		</div>
			<!-- page end-->
	</section>
</section>
</div>
<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="addLead" class="modal fade">
  <div class="modal-dialog" style="width:80%;">
      <div class="modal-content" style="height:600px;overflow:auto;">
          <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <button type="button" class="autoclose dn" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title">Edit Lead</h4>
          </div>
          <div class="modal-body">

            <!-- <div class="" >
              <div class="btn-group clearfix " style="margin-bottom:10px;">
                    <button id="btn_add_lead_assignment" class="btn green btn-success" type="button">
                        Add New <i class="icon-plus"></i>
                    </button>
              </div>
              <br clear="all" >
              <form name="frm_lead_assignment" id="frm_lead_assignment" action="" method="post">
                <input type="hidden" name="hd_lead_id" id="hd_lead_id" class="hd_lead_id" value="">
                <table class="table  table-hover table-bordered" id="table_lead_assignments">
                  <tr>
                      <th>Reply From</th>
                      <th>Report</th>
                      <th>Status</th>
                      <th>Action</th>
                  </tr>
                </table>
              </form>
            </div>
            <br clear="all"><br /> -->
            <form name="frm_leads" id="frm_leads" method="post" action="">
            <input type="hidden" name="hd_lead_id" id="hd_lead_id" value="" class="hd_lead_id">
            <div class="col-lg-6 fl">
                <label class="col-lg-3 col-sm-2 control-label" for="name">Name</label>
                <div class="col-lg-9">
                    <div class="col-lg-7"><input type="text"  name="lead_from" id="lead_from" class="form-control" value=""></div>
                    <div class="col-lg-5"><input type="text"  name="mobile_number" id="mobile_number" class="form-control" value="" placeholder="mobile number"></div>
                </div>
                <br clear="all"><br/>
                <label class="control-label col-lg-3">Pincode</label>
                <div class="col-lg-9"><input type="text" name="lead_pincodes" id="lead_pincodes_edit"  class="form-control"></div>
                <br clear="all"><br/>
                <label class="col-lg-3 col-sm-2 control-label" for="address">Address</label>
                <div class="col-lg-9">
                    <textarea name="address" id="address" rows="1" class="form-control"></textarea>
                </div>
                <br clear="all"><br/>
                <label class="col-lg-3 col-sm-2 control-label" for="time">Time</label>                       
                <div class="col-lg-9">
                    <div class="input-group date tmt_date_time_picker">
                        <input type="text" class="form-control" readonly="" id="demo_time" name ="demo_time" size="16">
                        <div class="input-group-btn">
                            <button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
                        </div>
                    </div>
                </div>   
                <br clear="all"><br/>
                <label class="col-lg-3 col-sm-2 control-label" for="time">Preffered Class Time</label>                       
                <div class="col-lg-9">
                    <div  class="input-group date tmt_date_time_picker">
                        <input type="text" class="form-control" readonly="" id="regular_class_time" name="regular_class_time" size="16">
                        <div class="input-group-btn">
                            <button type="button" class="btn btn-info date-set"><i class="icon-calendar"></i></button>
                        </div>
                    </div>
                </div>   
                <div class="">
                  <br clear="all"><br/>
                  <label class="col-lg-3 col-sm-2 control-label" for="Landline">Land Line</label>
                  <div class="col-lg-9">
                      <input type="text"  name="landline" id="landline" class="form-control" value="">
                  </div>        
                </div>       
                <div class="">
                  <br clear="all"><br/>   
                  <div>
                      <label class="col-lg-3 col-sm-2 control-label" for="Landline">Alternate</label>
                      <div class="col-lg-5"><input type="text" name="alternate_name" id="alternate_name" class="form-control" value="" placeholder="Alternate Name"></div>
                      <div class="col-lg-4"><input type="text" name="alternate_mobile" id="alternate_mobile" class="form-control" value="" placeholder="Alternate Number"></div>
                  </div>
                </div>
                <br clear="all">
            </div>
            <div class="col-lg-6 fl">
              <label class="col-lg-3 col-sm-2 control-label" for="">Class</label>
              <div>
                <div class="col-lg-6">
                    <input type="text"  name="class" id="class" class="form-control" value="" autocomplete="off">
                </div>
                <div class="col-lg-3"><input type="radio" name="student_gender" id="student_gender_male" value="M" > Boy <input type="radio" name="student_gender" id="student_gender_female" value="F"> Girl &nbsp;</div> 
              </div> 
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label " for="Subject">Subject</label>
              <div class="col-lg-9">
                  <input type="text"  name="subject" id="lead_subject_edit" class="form-control" value="">
              </div>
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label" for="School">School</label>
              <div class="col-lg-9">
                  <input type="text"  name="school" id="lead_school_edit" class="form-control" value="">
              </div>
              <br clear="all"><br/>
              <label class="col-lg-3 col-sm-2 control-label" for="rate">Rate</label>
              <div>
                  <div class="col-lg-3"><input type="text" name="rate" id="rate" class="form-control" value=""></div>
                  <div class="col-lg-4"><input type="radio" name="preffered_gender" value="M" id="gender1" > Male &nbsp;<input type="radio" name="preffered_gender" value="F" id="gender2"> Female &nbsp;</div>
                  <!-- <div class="col-lg-3">
                  <label><input type="checkbox" onclick="$('.optional_lead_fields_edit').toggle();">Optional</label> 
                  </div> -->
              </div>
              <br clear="all"><br/>
                <label class="control-label col-lg-3">Source</label>
                <div class="col-lg-5">
                  <select name="lead_source" id="lead_source"   class="form-control">
                    <option value="0">Select</option>
                    <option value="1">Trymytutor Website</option>
                    <option value="2">Just Dial</option>
                    <option value="3">Google Ads</option>
                    <option value="4">Facebook</option>
                    <option value="5">Refer By Friend</option>
                    <option value="6">Refer By Tutor</option>
                    <option value="1001">Other</option>
                  </select>
                </div>
                <div class="col-lg-4">
                  <input type="text" name="other_refrence" id="other_refrence" value="" class="dn form-control">
                </div>     
              <br clear="all"><br/>
              <div class=" ">
                <label class="col-lg-3 col-sm-2 control-label" for="remarks">Remarks</label>
                <div>
                    <div class="col-lg-9">
                      <textarea name="remarks" id="lead_remarks" maxlength="500"  rows="1" class="form-control"></textarea>
                    </div>
                </div>
              </div>
             </div>
             <br clear="all">
             <div style="margin-top:15px;" class="col-lg-12">
                <button data-dismiss="modal" class="btn btn-danger btn-cancel pull-right" style="margin-left:10px;" type="button"><i class="icon-remove"></i>  Cancel</button>
                <button class="btn btn-success pull-right" style="margin-left:10px;" type="submit" onclick="update_lead(<?= $general_info->tutor_id ?>)"><i class="icon-save"></i> Submit</button>
                <button class="btn btn-info pull-right" type="button" onclick='$("#frm_leads input,#frm_leads textarea,#frm_leads select").removeAttr("readonly");'><i class="icon-edit"></i> Edit</button>
             </div>
             </form>
             <div style="margin-top:15px;" class="col-lg-12">
              <div class="col-lg-3">
                <textarea class="form-control" rows="1" cols="10" id="mobile_number_list_to_send_leads"></textarea>
              </div>
              <div class="col-lg-5">
                <div class="col-lg-9">
                  <textarea class="form-control" rows="1"cols="10" id="lead_message" ></textarea>
                </div>
                <div class="col-lg-3">
                  <button class="btn btn-success pull-right" type="submit"><i class="icon-location-arrow"></i>Send</button>
                </div>                
              </div>              
            </div>
            
          </div>        
      </div>
  </div>
</div>
<script type="text/javascript">
initTutor();
$(document).ready(function(){
	$("#btn_add_orgn_experience").click();
	$("#btn_add_experience").click();
	$("#btn_add_education_qualification").click();
	$("#btn_add_payment_collection").click();

	 $('input:file').change(
        function(){
            if ($(this).val()) {
                $('input:submit').attr('disabled',false);
                // or, as has been pointed out elsewhere:
                // $('input:submit').removeAttr('disabled'); 
            } 
        }
        );
});

function send_common_sms_tutor(template_id,mobile){
	$.post(getBaseUrl()+"tutors/send_common_sms_tutor",{template_id:template_id,mobile_number: mobile},function(response){
		if(response == 1){
			alert("SMS Sent Successfully!!");
		} else {
			alert("Some error occured! SMS can not be send");
		}
	});
	return false;
}
</script>