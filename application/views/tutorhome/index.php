<div id="contentholder">
</div>
<section id="main-content" class="search_results">
	<section class="wrapper" >
		<div class="row" >
			<div class="col-lg-12">
				<section class="panel">
					<header class="panel-heading" style="border:1px solid #EFF2F7;">
						Tutor Search
						<a href="<?php echo base_url(); ?>tutors/add" class="pull-right btn btn-sm btn-primary">Add Tutor</a>
					</header>
					<div class="panel-body" >
						<form name="frm_search_tutor" id="frm_search_tutor" method="post" action="" > 
							<input type="hidden" id="tutor_search_page_no" name="tutor_search_page_no" value="1" >
							<input type="hidden" id="tutor_total_pages" name="tutor_total_pages" value="1">
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Name</label> </div>
								<div class="col-lg-7"><input type="text" name="txt_search_by_name" id="txt_search_by_name"  placeholder="Enter Name" id="" class="form-control"></div>
								<div class="col-lg-1"><label class="control-label">Id</label> </div>
								<div class="col-lg-2"><input type="text" name="txt_search_by_id" id="txt_search_by_id"  placeholder="Id" id="" class="form-control"></div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Mobile No.</label> </div>
								<div class="col-lg-10"><input type="text" name="txt_search_by_mobilenumber" id="txt_search_by_mobilenumber"  placeholder="Enter Mobile Number" id="" class="form-control"></div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Subject</label></div>
								<div class="col-lg-10">
									<div class="form-control" id="div_subject_list" style="background-color: #fff;background-image: none;border: 1px solid #ccc;border-radius: 4px;box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;color: #555;display: block;font-size: 14px;height: 60px;line-height: 1.42857;padding: 6px 12px;transition: border-color 0.15s ease-in-out 0s, box-shadow 0.15s ease-in-out 0s;vertical-align: middle;width: 100%;">
										<div id="div_search_subjects">
											<?php if(!empty($subjects)) {  ?>
											<span class="pull-left">
											<?php echo $subjects["skill_name"]; ?>
											<input type="hidden" value="<?php echo $subjects["skill_id"]; ?>" name="txt_search_subject_ids[]">
											<a onclick="$(this).parent().remove();" style="cursor:pointer;">X </a>
											</span>
											<?php } ?>
										</div>
										<input type="text" style="width:200px;border:none;" class="pull-left" name="txt_search_by_subject" placeholder="Enter Subject" id="txt_search_by_subject" class="form-control" value="">
									</div>	
								</div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Preffered Areas</label> </div>
								<div class="col-lg-10"><input type="text" name="txt_search_by_pincode" id="txt_search_by_pincode"  placeholder="Enter pincode" value="" class="form-control"></div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Residential Area</label> </div>
								<div class="col-lg-6"><input type="text" name="txt_search_by_address_pincode" id="txt_search_by_address_pincode"  placeholder="Tutor from this pincode" id="" class="form-control" value="<?php if($pincodes) echo $pincodes; ?>"></div>
								<label class="col-lg-1 control-label" for="area range">Range</label>
								<div class="col-lg-3">
									<input type="text" class="form-control" name="area_range" id="area_range" value="<?php if(!empty($range)){ echo $range; } else { echo "0"; } ?>"> 
								</div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Membership Status</label> </div>
								<div class="col-lg-3" style="margin-top:5px;">
									<select class="form-control m-bot15" name="search_by_memebership_status"> 
										<option value="0">Both</option>
										<option value="1" selected="">Paid</option>
										<option value="2">Not Paid</option>
									</select> 
								</div>
								<div class="col-lg-2"><label class="control-label">English Fluency</label></div>
								<div class="col-lg-5">
									<select class="form-control valid" name="search_by_english_fluency" id="search_by_english_fluency">
										<option value="0">Select</option>
										<option value="Good">Good</option>
										<option value="Average">Average</option>
										<option value="Poor">Poor</option>
									</select>
								</div>
							</div>
							<div class="bio-row">
								<div class="col-lg-2"><label class="control-label">Hourly Rate</label> </div>
								<div id="slider-range" class="slider col-lg-8"></div><br />
								<div class="slider-info col-lg-8">Range: <span id="slider-range-amount"></span> </div>
								<div class="dn">
									<input type="hidden" name="hd_search_rate_from" id="hd_search_rate_from">
									<input type="hidden" name="hd_search_rate_upto" id="hd_search_rate_upto">
								</div>							
							</div>
							<div class="bio-row">
								<label class="control-label col-lg-2">Gender</label>
								<div class="col-lg-2">
									<select class="form-control" name="search_by_gender" id="search_by_gender">
										<option value="">Both</option>
										<option value="M">Male</option>
										<option value="F">Female</option>
									</select>
								</div>
								<div class="col-lg-3"><label class="control-label">Private vehicle?</label> </div>
								<div class="col-lg-2"><input type="checkbox" name="checkbox_private_vehicle" ></div>
								<label class="col-lg-1 control-label" for="priority">Entries</label>
								<div class="col-lg-2">
									<!-- <input type="number" class="form-control" name="per_page_entries" id="per_page_entries" value="50" min="1" max="150"> -->
									<select class="form-control" name="per_page_entries" id="per_page_entries">
										<option value="50">50</option>
										<option value="150">150</option>
									</select> 
								</div>
							</div>
							<br clear="all">
							<div class="bio-row dn">
								<label class="col-lg-1 control-label" for="area range">latitude </label>
								<div class="col-lg-3">
									<input type="text" class="form-control" value="<?php if(!empty($latitude)) { echo $latitude; } ?>" name="area_latitude" id="area_latitude"> 
								</div>
								<label class="col-lg-1 control-label" for="area range">longitude</label>
								<div class="col-lg-3">
									<input type="text" class="form-control" value="<?php if(!empty($latitude)) { echo $longitude; } ?>" name="area_longitude" id="area_longitude"> 
								</div>
							</div> 
							<div class="bio-row">
								<div class="col-lg-3"><label class="control-label">Experience</label> </div>
								<div id="experience-range" class="slider col-lg-8"></div><br />
								<div class="slider-info col-lg-8">Experience: <span id="experience-range-value"></span> </div>
								<div class="dn">
									<input type="hidden" name="hd_search_experience_from" id="hd_search_experience_from">
									<input type="hidden" name="hd_search_experience_to" id="hd_search_experience_to">
								</div>							
							</div> 
							<div class="bio-row">
								<label class="col-lg-2 col-sm-2 control-label" for="priority">Priority</label>
								<div class="col-lg-2">
									<select class="form-control" name="priority" id="priority" >
										<option value="" >0</option>
										<option value="1" >1</option>
										<option value="2" >2</option>
										<option value="3" >3</option>
										<option value="4" >4</option>
									</select>
								</div>
							</div>
							<br clear="all"> 
							<div class="bio-row">
								<div class="col-lg-2" style="margin-right:10px;"></i><button class="btn btn-success"  type="submit" ><i class="icon-search"></i> Search</button></div>
								<div class="col-lg-2"><button type="reset" class="btn btn-primary" value="Reset" onClick="reset_tutor_search();"><i class="icon-undo"></i> Reset</button></div>
							</div>
						</form> 
					</div>      
				</section>
			</div>
		</div>
		<form name="frm_send_inquiry_sms" id="frm_send_inquiry_sms" action="tutors/send_inquiry" method="post">
		<div class="row" id="send_inquiry_sms" >
			<div class="col-lg-12">
				<section class="panel">
					<header class="panel-heading" style="border:1px solid #EFF2F7;">
								Shoot SMS
						</header>
					<div class="panel-body">
						<div class="col-lg-3">
							<textarea class="form-control" name="sms_txtarea" rows="4" onkeyup="countChar(this)" cols="30"></textarea>
							<div ><span id="charNum">36</span> Characters  (includes predefined template)</div>
						</div>
						<div class="col-lg-7">
							<textarea class="form-control" placeholder="mobile numbers" id="sms_mobile_numbers" name="sms_mobile_numbers" rows="4" cols="30"></textarea>
							<div ><span id="total_mobile_number">0</span> Mobile number added</div>
						</div>
						<div class="col-lg-2"><button class="btn btn-success" type="submit"><i class="icon-location-arrow"></i> Send</button></div>
					</div>
				</section>
			</div>
		</div>
		<div class="row search_results" >
			<div class="col-lg-12">
				<section class="panel">
					<div class="panel-body">
						<div class="col-lg-3">
							<h4>Tutor Listing</h4>
						</div>
						<div id="tutor_search_result">
					</div>
				</section>
			</div>
		</div>
		</form>
	</section>
</section>
<script type="text/javascript">
function countChar(val) {
	var len = val.value.length;
	if (len >= 500) {
		val.value = val.value.substring(0, 500);
	} else {
		$('#charNum').text(len+(36*1));
	}
};

$(document).ready(function(){
	$("#div_subject_list").click(function(){
		$("#txt_search_by_subject").focus();
	});
	$("#frm_search_tutor").validate({
		submitHandler:function(form){
			blockUI();
			var search_data = $(form).serialize();
			$.ajax({
				type: "POST",
				url: getBaseUrl()+"tutors/search_tutor",
				data: search_data,
				success: function(data){
					$("#tutor_search_result").html(data);
					unBlockUI();
				}
			});
			return false;
		}
	});
		
	$("#frm_send_inquiry_sms").validate({
		submitHandler:function(form){
			blockUI();
			var search_data = $(form).serialize();
			$.ajax({
					type: "POST",
					url: "tutors/send_inquiry",
					data: search_data,
					success: function(data){
						alert(data);
						unBlockUI();
					}
			});
			unBlockUI();
		}
	});
	
	$(".check_all").live("click", function( event ){
		if(jQuery(this).is(':checked')){
			$(".tutor_check").each(function() {
				$(this).prop('checked',true);
				addmobileformessage(this);
			});
		} else {
			$(".tutor_check").each(function() {
				$(this).prop('checked',false);
				addmobileformessage(this);
			});
		}
	});
	$(".chk_delete_all").live("click", function( event ){
  		$(".checkbox_bulktutor_delete").prop('checked', this.checked);
  	});
	
	// range slider
	$("#slider-range").slider({
		range: true,
		min: 0,
		max: 2000,
		step:50,
		values: [50, 2000],
		slide: function (event, ui) {
			$("#slider-range-amount").text("Rs. " + ui.values[0] + " - " + ui.values[1]);
			$("#hd_search_rate_from").val(ui.values[0]);
			$("#hd_search_rate_upto").val(ui.values[1]);
		}
	});
	$("#hd_search_rate_from").val($("#slider-range").slider("values", 0));
	$("#hd_search_rate_upto").val($("#slider-range").slider("values", 1));
	$("#slider-range-amount").text("Rs. " + $("#slider-range").slider("values", 0) + " - " + $("#slider-range").slider("values", 1));

	$("#experience-range").slider({
		range: true,
		min: 0,
		max: 40,
		step:1,
		values: [0, 40],
		slide: function (event, ui) {
			$("#experience-range-value").text("Year. " + ui.values[0] + " - " + ui.values[1]);
			$("#hd_search_experience_from").val(ui.values[0]);
			$("#hd_search_experience_to").val(ui.values[1]);
		}
	});
	$("#hd_search_experience_from").val($("#experience-range").slider("values", 0));
	$("#hd_search_experience_to").val($("#experience-range").slider("values", 1));
	$("#experience-range-value").text("Year. " + $("#experience-range").slider("values", 0) + " - " + $("#experience-range").slider("values", 1));

	tmt_multiple_subject_autocomplete("#txt_search_by_subject","tutors/skill_autocomplete");
	tmt_autocomplete("#txt_search_by_pincode","tutors/pincodes_autocomplete");
	tmt_area_lat_long_autocomplete("#txt_search_by_address_pincode","tutors/pincodes_autocomplete");    
	<?php if(!empty($subjects) || !empty($pincodes)) { ?>
	$("#frm_search_tutor").submit();
	<?php } ?>
	//$("#frm_search_tutor").submit();
});

function display_tutor_profile(tutor_id){
	blockUI();
	$.ajax({
		type: "POST",
		url: getBaseUrl()+"tutors/display_profile",
		data: {tutor_id:tutor_id},
		success: function(data){
			$(".search_results").hide();
			$("#contentholder").html(data); //$(data).find(".wrapper").html()        
			$("#back_to_search_from_profile").show();
			unBlockUI();
		}
	});
}
</script>