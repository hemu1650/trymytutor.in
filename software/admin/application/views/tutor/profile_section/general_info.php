                                            
 <script>  
                                                    $(document).ready(function(){
													$('#reg_amounts').attr('readonly', 'true');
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
												if(amt != null|amt != ''&& document.getElementById('mem_status').checked)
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


<h1>General Information
	<button id="update-tutor-general-info" class="btn btn-info pull-right margin5" type="button" onclick="tmt_toggle('#tutor-general-info','#tutor-general-edit',this,'#edit-button-set');"><i class="icon-edit"></i> Edit</button>
</h1>
<!-- Display Info -->
<div class="row" id="tutor-general-info">
	<div class="bio-row">
			<div class="col-lg-4">Alternate Mobile No </div>: <?php if($general_info->alternate_mobile) echo $general_info->alternate_mobile;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Email </div>: <?php if($general_info->email) echo $general_info->email; else echo "Not Entered"; ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Alternate Mobile 2 </div>: <?php if($general_info->alternate_mobile_2) echo $general_info->alternate_mobile_2;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Gender </div>: <?php if($general_info->gender =="M") echo "Male"; else if($general_info->gender =="F") echo "Female";  ?>
	</div>
    <div class="bio-row">
									<div class="col-lg-4">Alternate Mobile 3 </div>: <?php if($general_info->alternate_mobile_3) echo $general_info->alternate_mobile_3; ?>
							</div>
	<div class="bio-row">
			<div class="col-lg-4">Total Student Taught</div>: <?php echo $general_info->student_taught; ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Job Type </div>: <?php if($general_info->job_type == "P") echo "Part Time"; else if($general_info->job_type =="F") echo "Full Time";  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Hourly Rate </div>: <?php echo $general_info->hourly_rate; ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Date Of Birth</div>: <?php if($general_info->dob) echo date("d-M-Y",$general_info->dob);  ?>
	</div>                          
	<div class="bio-row">
			<div class="col-lg-4">Teaching Since </div>: <?php if($general_info->teaching_since) echo $general_info->teaching_since;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">English Fluency </div>: <?php if($general_info->english_fluency) echo $general_info->english_fluency;   ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Membership Status </div>:<?php if($general_info->paid_member){ 
     echo '<span class="label label-success">Paid</span>'; echo "  ".$general_info->reg_fee; ?>
        <span style="font-size:14px;color:#ef5734;font-weight:bold;"> Date : </span><?php echo date('m-d-Y',strtotime($general_info->payment_date));  } else { echo '<span class="label label-danger">Not Paid</span>'; } ?>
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
			<div class="col-lg-4">Commuting Methods </div>: <?php if(!empty($commuting_method)) echo implode(",",$commuting_method);  ?>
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
			<div class="col-lg-4">Teaching Preference </div>: <?php if(!empty($teaching_method)) echo implode(",",$teaching_method);  ?>
	</div>                          
	<div class="bio-row">
			<div class="col-lg-4">Residential Area </div>: <?php if($resi_area_detail[0]['area_name']) echo $resi_area_detail[0]['area_name'].' ('.$resi_area_detail[0]['pincode'].')';  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Address </div>: <?php if($general_info->physical_address) echo $general_info->physical_address;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Rating </div>: <?php if($general_info->priority) echo $general_info->priority;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Accomodation </div>: <?php if($general_info->accomodation) echo $general_info->accomodation;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Current Profession </div>: <?php if($general_info->current_profession) echo $general_info->current_profession;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Interviewed? </div>: <?php if($general_info->interviewed_flg) echo $general_info->interviewed_flg;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Interview Reason </div>: <?php if($general_info->interview_reason) echo $general_info->interview_reason;  ?>
	</div>
	<div class="bio-row">
		<div class="col-lg-4">Reference </div>: <?php if($general_info->reffered_by_name) echo $general_info->reffered_by_name;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Reference Number </div>: <?php if($general_info->reffered_by_number) echo $general_info->reffered_by_number; ?>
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
			<div class="col-lg-4">Accent </div>: <?php if($general_info->accent) echo $general_info->accent;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Available Time Slots </div>: <?php if($general_info->available_slots) echo $general_info->available_slots;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Profile Status Reason </div>: <?php if($general_info->profile_status_reason) echo $general_info->profile_status_reason;   ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Personality </div>: <?php if($general_info->personality) echo $general_info->personality;  ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Source </div>: <?php if($general_info->source) echo $general_info->source;   ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Entry Date </div>: <?php if($general_info->reg_date) echo date('d-M-Y H:i:s',$general_info->reg_date); ?>
	</div>
	<div class="bio-row">
			<div class="col-lg-4">Short Link </div>: <?php if($general_info->short_link) echo $general_info->short_link; ?>
	</div>
	<div class="bio-row">
		<div class="col-lg-4">Website Tutor Id </div>: <?php if($general_info->website_tutor_id) echo $general_info->website_tutor_id; ?>
	</div>
	<div>
		<div class="col-lg-2 fl">About Tutor </div>: <?php if($general_info->about_tutor){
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
			}  ?>
	</div>
	<h4 style="margin-left: 10px;">  Banking Detail</h4>
	<div class="bio-row">
		<div class="col-lg-4">Bank Account No </div>: <?php if($general_info->bank_acc_no) echo $general_info->bank_acc_no; ?>
	</div>
	<div class="bio-row">
		<div class="col-lg-4">Bank Account Name </div>: <?php if($general_info->bank_acc_name) echo $general_info->bank_acc_name; ?>
	</div>
	<div class="bio-row">
		<div class="col-lg-4">Bank IFSC Code </div>: <?php if($general_info->bank_ifsc_code) echo $general_info->bank_ifsc_code; ?>
	</div>	
	<div class="bio-row">
		<div class="col-lg-4">Relationship Manager </div>: <?php if($general_info->relationship_manager) echo $general_info->relationship_manager; ?>
	</div>
</div>

	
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
							<input type="text" placeholder="Alternate Mobile Number 1" id="alternate_mobile" name="alternate_mobile" class="form-control" value="<?php echo $general_info->alternate_mobile; ?>">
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
					<label class="col-lg-4 col-sm-2 control-label" for="hourly rate">Hourly Rate</label>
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
											<input type="checkbox" name="membership_status" id="mem_status" onclick="check_member_status(this.value)" value="<?php echo $reg_amount; ?>" class="label_check" <?php if($general_info->paid_member) echo "checked"; ?> ><input type="hidden" name="pdate" value="<?php echo $general_info->payment_date; ?>"> 
											</div> 
											
											<label class="col-lg-2 col-sm-2 control-label" id="amount_ban" for="reg_amount">Amount</label>
											<div class="col-lg-3">
												<input type="text" class="form-control" value="<?php echo $general_info->reg_fee;?>" name="reg_amount" id="reg_amounts" placeholder="Reg Fee" >
											</div>
					<label class="col-lg-2 col-sm-2 control-label" for="priority">Rating</label>
					<div class="col-lg-3">
						<select class="form-control" name="priority" id="priority" >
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
					<label class="col-lg-4 col-sm-2 control-label"  for="area name"><i class="icon-star star-color"></i> Residential Area</label>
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
							<textarea name="physical_address" id="physical_address" rows="2" cols="40" class="form-control"><?php echo $general_info->physical_address; ?></textarea>
					</div>
			</div>
			<br clear="all">
			<div class="bio-row">
					<label class="col-lg-4 col-sm-2 control-label" >Interviewed?</label>
					<div class="col-lg-7" style="margin-top:8px;">
						<select name="interviewed_flag" id="interviewed_flag" class="form-control">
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
					<label class="col-lg-4 col-sm-2 control-label" >Interview Conclusion</label>
					<div class="col-lg-7" style="margin-top:8px;">
						<input type="text" name="interview_reason" class="form-control" id="interview_reason" value="<?php echo $general_info->interview_reason;  ?>">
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
			  <label class="col-lg-4 col-sm-2 control-label" >Profile Status Reason</label>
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
			  <label class="col-lg-4 col-sm-2 control-label" >Bank IFSC code</label>
			  <div class="col-lg-7" >
			  	<input class="form-control" type="text" name="txt_bank_ifsc_code" value="<?php echo $general_info->bank_ifsc_code; ?>"></input>
			  </div>
			</div>	
			<div class="bio-row">
				<label class="col-lg-4 col-sm-2 control-label" >Relationship Manager</label>
				<div class="col-lg-7" >
					<input class="form-control" type="text" value="<?php echo $general_info->relationship_manager; ?>" name="relationship_manager" <?php if($general_info->relationship_manager != ''){  echo 'style="pointer-events:none;"'; } ?> ></input>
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
<script type="text/javascript">
initTutor();
</script>