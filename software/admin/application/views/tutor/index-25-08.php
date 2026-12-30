<div id="contentholder">
</div>
<section id="main-content" class="search_results">
	<section class="wrapper" >
		<div class="row" >
			<div class="col-lg-12">
				<section class="panel">
					<header class="panel-heading" style="border:1px solid #EFF2F7;">
							Tutor Search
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
										<div class="col-lg-10"><input type="text" name="txt_search_by_subject" placeholder="Enter Subject" id="txt_search_by_subject" class="form-control" value="<?php if($subjects) echo $subjects; ?>"></div>
								</div>
								<!-- <div class="bio-row">
										<div class="col-lg-2"><label class="control-label">City</label> </div>
										<div class="col-lg-10"><input type="text" name="txt_search_by_city" id="txt_search_by_city"  placeholder="Enter City" id="" class="form-control"></div>
								</div> --> 
								<div class="bio-row">
										<div class="col-lg-2"><label class="control-label">Address Pincode</label> </div>
										<div class="col-lg-10"><input type="text" name="txt_search_by_address_pincode" id="txt_search_by_address_pincode"  placeholder="Tutor from this pincode" id="" class="form-control"></div>
								</div> 
								<div class="bio-row">
										<div class="col-lg-2"><label class="control-label">Preffered Areas</label> </div>
										<div class="col-lg-10"><input type="text" name="txt_search_by_pincode" id="txt_search_by_pincode"  placeholder="Enter pincode" value="<?php if($pincodes) echo $pincodes; ?>" class="form-control"></div>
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
									<div class="col-lg-8">
										<div class="col-lg-4"><label class="control-label">Hourly Rate</label> </div>
										<div id="slider-range" class="slider col-lg-8"></div><br />
										<div class="slider-info col-lg-8">Range: <span id="slider-range-amount"></span> </div>
										<div class="dn">
											<input type="hidden" name="hd_search_rate_from" id="hd_search_rate_from">
											<input type="hidden" name="hd_search_rate_upto" id="hd_search_rate_upto">
										</div>
									</div>
									<div class="col-lg-4">
										<div class="col-lg-10"><label class="control-label">Private vehicle?</label> </div>
										<div class="col-lg-2"><input type="checkbox" name="checkbox_private_vehicle" ></div>
									</div>
								</div>
								<div class="bio-row">
										<label class="control-label col-lg-2">Gender</label>
										<div class="col-lg-3" style="margin-top:5px;"><input type="radio" name="search_by_gender" value="M" > Male &nbsp;<input type="radio" name="search_by_gender" value="F"> Female &nbsp;</div>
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
										<label class="col-lg-1 control-label" for="priority">Entries</label>
										<div class="col-lg-2">
											<input type="text" class="form-control" name="per_page_entries" id="per_page_entries" value="50"> 
										</div>
								</div>
								<br clear="all">
								<div class="bio-row">
									<label class="col-lg-1 control-label" for="area range">Range</label>
									<div class="col-lg-3">
										<input type="text" class="form-control" name="area_range" id="area_range"> 
									</div>
									<label class="col-lg-1 control-label" for="area range">latitude </label>
									<div class="col-lg-3">
										<input type="text" class="form-control" name="area_latitude" id="area_latitude"> 
									</div>
									<label class="col-lg-1 control-label" for="area range">longitude</label>
									<div class="col-lg-3">
										<input type="text" class="form-control" name="area_longitude" id="area_longitude"> 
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
						<div class="col-lg-8">
							<textarea class="form-control" name="sms_txtarea" rows="4" onkeyup="countChar(this)" cols="30"></textarea>
							<div ><span id="charNum">36</span> Characters  (includes predefined template)</div>
						</div>
						<div class="col-lg-4"><button class="btn btn-success" type="submit"><i class="icon-location-arrow"></i> Send</button></div>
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
	$("#frm_search_tutor").validate({
		submitHandler:function(form){
			blockUI();
			var search_data = $(form).serialize();
			$.ajax({
					type: "POST",
					url: getBaseUrl()+"tutors/search_tutor",
					data: search_data,
					success: function(data){
						// var selected_table = '#tutor-listing > tbody > tr';
						//var data = $.parseJSON(data);

						// data = data.tutors;
							$("#tutor_search_result").html(data);
						
						// $.each(data,function(i, item){
						// 			var experience=0;
						// 			if(data[i].teaching_since)
						// 					experience = (new Date).getFullYear()-(data[i].teaching_since*1);

						// 			var gender = 'Not Provided';
						// 			if(data[i].gender){
						// 					if(data[i].gender == 'M')
						// 							gender = "Male";
						// 					if(data[i].gender == 'F')
						// 							gender = "Female";
						// 			}
						// 			var membership_status = 'Not Paid';
						// 			if(data[i].english_fluency)
						// 					membership_status = 'Paid';
						// 	var row = "<tr><td><input type='checkbox' class='tutor_check' name='selected_tutor[]' value='"+data[i].mobile+"|"+data[i].tutor_id+"'></td><td>"+data[i].tutor_id+"</td><td> <a href='#' onclick='display_tutor_profile("+data[i].tutor_id+"); '>"+data[i].name+"</a></td><td>"+data[i].mobile+"</td><td>"+data[i].hourly_rate+"</td><td>"+gender+"</td><td>"+experience+"</td><td>"+membership_status+"</td><td>"+data[i].english_fluency+"</td></tr>";
						// 	add_row_in_table(selected_table,row)
						// });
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
			$(".tutor_check").prop('checked', this.checked);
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

	tmt_autocomplete("#txt_search_by_subject","tutors/skill_autocomplete");
	tmt_autocomplete("#txt_search_by_pincode","tutors/pincodes_autocomplete");
	tmt_area_lat_long_autocomplete("#txt_search_by_address_pincode","tutors/pincodes_autocomplete");    
	$("#frm_search_tutor").submit();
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