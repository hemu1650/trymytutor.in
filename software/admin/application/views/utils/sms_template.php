<div id="contentholder">
  	<section id="main-content">
	    <section class="wrapper">
		<section>
		<div class="row col-lg-12">
			<section class="panel">
				<header class="panel-heading" style="border-bottom:1px solid #808080;">
				 	SMS Template
				</header>
				<div class="panel-body">
					<form action="save_sms_template" method="POST">
						<div class="col-lg-12">
							<div class="col-lg-3">
								<label>Message send to Teacher Via API</label>
								<p></p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum1')"  name="sms_teacher_via_api"><?php echo $sms_teacher_via_api; ?></textarea>
								<div ><span id="charNum1"><?php echo strlen($sms_teacher_via_api); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class="col-lg-12">
							<div class="col-lg-3">
								<label>Profile Created</label>
								<p>When we talk to them, get their data, their profile is created and they pay the registration amount</p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum2')"  name="sms_after_create_profile"><?php echo $sms_after_create_profile; ?></textarea>
								<div ><span id="charNum2"><?php echo strlen($sms_after_create_profile); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Message send to Parent via API</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum3')"  name="sms_via_lead_api"><?php echo  $sms_via_lead_api; ?></textarea>
								<div ><span id="charNum3"><?php echo strlen($sms_via_lead_api); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Call back to parent</label>
								<p>When we call after receiving the lead and they don't pick up</p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum4')"  name="sms_parent_callback"><?php echo  $sms_parent_callback; ?></textarea>
								<div ><span id="charNum4"><?php echo strlen($sms_parent_callback); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Link SMS to parent</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum5')"  name="sms_parent_link"><?php echo  $sms_parent_link; ?></textarea>
								<div ><span id="charNum5"><?php echo strlen($sms_parent_link); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Link SMS to Teacher</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum6')"  name="sms_teacher_link"><?php echo  $sms_teacher_link; ?></textarea>
								<div ><span id="charNum6"><?php echo strlen($sms_teacher_link); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Acknowledge parent</label>
								<p>After the first call, when we've taken the requirement-On first time adding demo time</p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum7')"  name="sms_acknowledge_parent"><?php echo  $sms_acknowledge_parent; ?></textarea>
								<div ><span id="charNum7"><?php echo strlen($sms_acknowledge_parent); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Class Set (Welcome) </label>
								<p>Once the teacher is approved after the demo - Lead Confirmation</p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum8')"  name="sms_lead_confirm_parent"><?php echo  $sms_lead_confirm_parent; ?></textarea>
								<div ><span id="charNum8"><?php echo strlen($sms_lead_confirm_parent); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Office Address </label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum9')"  name="sms_office_address"><?php echo  $sms_office_address; ?></textarea>
								<div ><span id="charNum9"><?php echo strlen($sms_office_address); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Tutor Membership Request</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum10')"  name="sms_membership_request"><?php echo  $sms_membership_request; ?></textarea>
								<div ><span id="charNum10"><?php echo strlen($sms_membership_request); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>Payment Request to Tutor </label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum11')"  name="sms_payment_request"><?php echo  $sms_payment_request; ?></textarea>
								<div ><span id="charNum11"><?php echo strlen($sms_payment_request); ?></span> Characters</div>
							</div>
						</div>

						<br clear="all">
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>SMS to Parent/Student</label>
								<p>Please fix Dear Parent before text for student it convert this in Dear Student itself when send message from leads section and do not write trymytutor.com in last as it is added in code.</p>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum12')"  name="sms_parent_for_tutotr_assigned"><?php echo  $sms_parent_for_tutotr_assigned; ?></textarea>
								<div ><span id="charNum12"><?php echo strlen($sms_parent_for_tutotr_assigned); ?></span> Characters</div>
							</div>
						</div>
            			<br clear="all">
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>SMS to Teacher For Call</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum13')"  name="sms_teacher_for_call"><?php echo  $sms_teacher_for_call; ?></textarea>
								<div ><span id="charNum13"><?php echo strlen($sms_teacher_for_call); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all">
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>SMS For Payment Options</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum14')"  name="payment_options_template"><?php echo  $payment_options_template; ?></textarea>
								<div ><span id="charNum14"><?php echo strlen($payment_options_template); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all">
						<br>
						<br>
						<div class=" col-lg-12 ">
							<div class="col-lg-3">
								<label>SMS To Tutor after SignUp</label>
							</div>
							<div class="col-lg-6">
								<textarea class="form-control" rows="6" onkeyup="countChar(this,'charNum15')"  name="sms_tutor_after_signup"><?php echo  $sms_tutor_after_signup; ?></textarea>
								<div ><span id="charNum15"><?php echo strlen($sms_tutor_after_signup); ?></span> Characters</div>
							</div>
						</div>
						<br clear="all"> 
						<br>
						<div class=" col-lg-12 ">
							<button type="submit" class="form-control btn btn-success">Save</button>
						</div>
					</form>
				</div>
			</section>
		</div>
	</section>
</section>
<script type="text/javascript">
	function countChar(val,id) {
	var len = val.value.length;
	
		$('#'+id).text(len);
	};

</script>