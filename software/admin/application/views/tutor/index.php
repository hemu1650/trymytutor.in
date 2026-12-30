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
										<option value="0" selected="">Both</option>
										<option value="1">Paid</option>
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
		
		<!-- WhatsApp Lead Notification Dispatcher Panel -->
		<div class="row" id="send_lead_whatsapp_panel" style="margin-bottom:15px;">
			<div class="col-lg-12">
				<section class="panel" style="border: 2px solid #25D366; border-radius: 6px; box-shadow: 0 2px 6px rgba(37,211,102,0.15);">
					<header class="panel-heading" style="background:#25D366; color:#fff; font-weight:bold; font-size:15px; border-radius: 4px 4px 0 0; padding:10px 15px;">
						<i class="icon-phone" style="font-size:18px; margin-right:6px;"></i> WhatsApp Lead Dispatcher - Notify Filtered Tutors
						<span class="pull-right" style="font-size:12px; font-weight:normal; background:rgba(0,0,0,0.18); padding:3px 10px; border-radius:3px;">
							<i class="icon-check"></i> Step 1: Notify Tutors &nbsp;|&nbsp; Step 2: Tutors reply <b>"INTERESTED"</b> &nbsp;|&nbsp; Step 3: Marked in CRM Lead Profile
						</span>
					</header>
					<div class="panel-body" style="background:#f9fdfa; padding:15px;">
						<div class="row">
							<div class="col-lg-3">
								<label style="font-weight:bold; color:#1b5e20;"><i class="icon-tag"></i> Student Lead ID:</label>
								<div class="input-group">
									<input type="text" class="form-control" name="wa_lead_id" id="wa_lead_id" value="<?php echo (!empty($lead_id) ? $lead_id : ''); ?>" placeholder="Lead ID (e.g. 150096)">
									<span class="input-group-btn">
										<button type="button" class="btn btn-default" onclick="loadLeadMinimalInfo($('#wa_lead_id').val())" title="Load Lead Info"><i class="icon-refresh"></i> Load</button>
									</span>
								</div>
								<div style="margin-top:8px; font-size:12px; color:#555;">
									<span id="wa_selected_counter" class="badge bg-success" style="background:#25D366; font-size:13px; padding:3px 7px;">0</span> tutors selected from list below.
								</div>
								<div style="margin-top:12px;">
									<button type="button" class="btn btn-success btn-block" id="btn_send_wa_api" onclick="sendSelectedWhatsAppApi()" style="background:#128C7E; border-color:#075E54; font-weight:bold; padding:8px 12px; font-size:13px;">
										<i class="icon-location-arrow"></i> Send via WhatsApp API
									</button>
									<button type="button" class="btn btn-default btn-block" onclick="openWhatsAppDispatcherModal()" style="margin-top:6px; font-size:12px; font-weight:bold; border-color:#25D366; color:#128C7E;">
										<i class="icon-list"></i> Open Dispatcher Modal
									</button>
									<button type="button" class="btn btn-warning btn-block" onclick="openSimulateModal()" style="margin-top:6px; font-size:12px; background:#f0ad4e; color:#fff;">
										<i class="icon-beaker"></i> Test Tutor Reply (Simulator)
									</button>
								</div>
							</div>
							<div class="col-lg-9">
								<label style="font-weight:bold; color:#1b5e20;"><i class="icon-file-text"></i> Lead's Minimal Info Message (Sent to Tutors on WhatsApp):</label>
								<textarea class="form-control" name="wa_message_box" id="wa_message_box" rows="7" style="font-family:monospace; font-size:13px; background:#fff; border:1px solid #c8e6c9;"><?php echo (!empty($lead_minimal_info) ? htmlspecialchars($lead_minimal_info) : "🎓 *NEW TUTOR REQUIREMENT*\n--------------------------------------\n👤 *Class/Course:* \n📚 *Subjects:* \n📍 *Location/Area:* \n⏰ *Frequency/Time:* \n💰 *Budget:* \n--------------------------------------\n👉 Reply *INTERESTED #<lead_id>* on WhatsApp to show your interest.\n- TryMyTutor Team"); ?></textarea>
								<div class="pull-left" style="font-size:11px; color:#666; margin-top:4px;">
									ℹ️ <em>Tutors reply <b>"INTERESTED #<?php echo (!empty($lead_id) ? $lead_id : '150096'); ?>"</b> or <b>"INTERESTED"</b> on WhatsApp to get marked automatically in CRM.</em>
								</div>
								<div class="pull-right" style="font-size:11px; color:#2e7d32; margin-top:4px; font-weight:bold;">
									Gateway: UltraMsg / TextMeBot (Auto Webhook Connected)
								</div>
							</div>
						</div>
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
	
<!-- WhatsApp Dispatcher Modal -->
<div class="modal fade" id="modal_whatsapp_dispatcher" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" style="width:85%; max-width:1050px;">
		<div class="modal-content">
			<div class="modal-header" style="background:#25D366; color:#fff;">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" style="font-weight:bold;"><i class="icon-phone"></i> WhatsApp Lead Dispatcher - Review & Send</h4>
			</div>
			<div class="modal-body" style="max-height:550px; overflow-y:auto;">
				<div class="alert alert-info" style="padding:10px 15px; margin-bottom:12px;">
					<strong>Lead ID:</strong> <span id="modal_lead_id_display" style="font-weight:bold;"></span> &nbsp;|&nbsp;
					<strong>Selected Tutors:</strong> <span id="modal_tutors_count_display" class="badge bg-success" style="background:#25D366;">0</span>
					<div class="pull-right">
						<button type="button" class="btn btn-xs btn-success" onclick="sendSelectedWhatsAppApi()" style="background:#128C7E; font-weight:bold;">
							<i class="icon-location-arrow"></i> Send All Selected via API
						</button>
					</div>
				</div>
				<div id="modal_dispatch_status_alert" style="display:none;" class="alert"></div>
				<table class="table table-bordered table-striped" id="tbl_wa_dispatcher_tutors">
					<thead>
						<tr style="background:#f5f5f5;">
							<th style="width:30px;"><input type="checkbox" id="modal_chk_all" checked onchange="toggleModalCheckAll(this)"></th>
							<th style="width:60px;">Tutor ID</th>
							<th>Tutor Name</th>
							<th>Mobile Number</th>
							<th>Residential Area</th>
							<th style="width:130px;">API Status</th>
							<th style="width:160px;">Actions</th>
						</tr>
					</thead>
					<tbody id="tbl_wa_dispatcher_body">
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-success" onclick="sendSelectedWhatsAppApi()" style="background:#25D366; border-color:#1ebe5d; font-weight:bold;">
					<i class="icon-location-arrow"></i> Send to Selected Tutors via WhatsApp API
				</button>
			</div>
		</div>
	</div>
</div>

<!-- WhatsApp Simulation Modal -->
<div class="modal fade" id="modal_whatsapp_simulate" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" style="width:550px;">
		<div class="modal-content">
			<div class="modal-header" style="background:#f0ad4e; color:#fff;">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h4 class="modal-title" style="font-weight:bold;"><i class="icon-beaker"></i> Test Tutor WhatsApp Reply (Simulator)</h4>
			</div>
			<div class="modal-body">
				<p style="font-size:13px; color:#555;">
					Simulate a tutor replying <strong>"INTERESTED #<lead_id>"</strong> on WhatsApp. This tests the live webhook endpoint and marks the tutor as <strong>"WhatsApp Interested" (Status 22)</strong> in the CRM student lead profile.
				</p>
				<div class="form-group">
					<label>Tutor Mobile Number:</label>
					<input type="text" class="form-control" id="sim_mobile" placeholder="e.g. 9811001035">
				</div>
				<div class="form-group">
					<label>Incoming WhatsApp Message:</label>
					<input type="text" class="form-control" id="sim_message" placeholder="e.g. INTERESTED #150096">
				</div>
				<button type="button" class="btn btn-warning btn-block" onclick="runSimulation()" style="font-weight:bold;">
					<i class="icon-play"></i> Simulate Incoming Message Now
				</button>
				<hr style="margin:12px 0;">
				<div id="sim_result_box" style="display:none; max-height:200px; overflow-y:auto; background:#f8f9fa; border:1px solid #ddd; padding:10px; font-family:monospace; font-size:12px;"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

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


// ==================== WhatsApp Lead Notification Functions ====================
function updateWhatsAppSelectedCount() {
	var count = $(".tutor_check:checked").length;
	$("#wa_selected_counter").text(count);
}

function loadLeadMinimalInfo(leadId) {
	leadId = parseInt(leadId);
	if (!leadId || leadId <= 0) {
		alert("Please enter a valid Lead ID.");
		return;
	}
	blockUI();
	$.ajax({
		type: "GET",
		url: getBaseUrl() + "tutors/get_lead_minimal_info",
		data: { lead_id: leadId },
		dataType: "json",
		success: function(resp) {
			unBlockUI();
			if (resp.status === "success") {
				$("#wa_message_box").val(resp.message);
				$("#wa_lead_id").val(leadId);
				alert("Lead #" + leadId + " minimal info loaded successfully!");
			} else {
				alert(resp.message || "Failed to load lead details.");
			}
		},
		error: function() {
			unBlockUI();
			alert("Error loading lead minimal info.");
		}
	});
}

function sendSelectedWhatsAppApi() {
	var leadId = parseInt($("#wa_lead_id").val()) || 0;
	var message = $.trim($("#wa_message_box").val());
	var tutorIds = [];

	$(".tutor_check:checked").each(function() {
		var val = $(this).val();
		if (val && tutorIds.indexOf(val) === -1) {
			tutorIds.push(val);
		}
	});

	if (tutorIds.length === 0) {
		alert("Please select at least one tutor from the list below.");
		return;
	}
	if (!message) {
		alert("Please enter or generate the WhatsApp message.");
		return;
	}

	if (!confirm("Are you sure you want to notify " + tutorIds.length + " selected tutor(s) via WhatsApp API?")) {
		return;
	}

	blockUI();
	$("#btn_send_wa_api").prop("disabled", true).html('<i class="icon-spinner icon-spin"></i> Sending WhatsApp...');

	$.ajax({
		type: "POST",
		url: getBaseUrl() + "tutors/send_whatsapp_api",
		data: {
			lead_id: leadId,
			tutor_ids: tutorIds,
			message: message
		},
		dataType: "json",
		success: function(resp) {
			unBlockUI();
			$("#btn_send_wa_api").prop("disabled", false).html('<i class="icon-location-arrow"></i> Send via WhatsApp API');

			if (resp.status === "success" || resp.status === "partial") {
				var msg = "WhatsApp Notification Sent!\n" +
						  "Total Attempted: " + resp.total + "\n" +
						  "Sent Successfully: " + resp.sent_count + "\n" +
						  "Failed: " + resp.failed_count + "\n\n" +
						  "Lead assignments have been updated with status 'WhatsApp Sent' (16).\n" +
						  "When tutors reply 'INTERESTED', they will be marked automatically as 'WhatsApp Interested' (22) in the CRM lead profile!";
				alert(msg);
				if ($("#modal_whatsapp_dispatcher").hasClass("in")) {
					$("#modal_dispatch_status_alert").removeClass().addClass("alert alert-success").html(msg.replace(/\n/g, "<br>")).show();
				}
			} else {
				alert("Error: " + (resp.message || "Failed to send WhatsApp messages."));
			}
		},
		error: function() {
			unBlockUI();
			$("#btn_send_wa_api").prop("disabled", false).html('<i class="icon-location-arrow"></i> Send via WhatsApp API');
			alert("Server error occurred while sending WhatsApp API messages.");
		}
	});
}

function openWhatsAppDispatcherModal() {
	var leadId = $("#wa_lead_id").val() || "";
	var message = $("#wa_message_box").val() || "";
	$("#modal_lead_id_display").text(leadId ? "#" + leadId : "None");

	var tbody = $("#tbl_wa_dispatcher_body");
	tbody.empty();

	var selected = $(".tutor_check:checked");
	$("#modal_tutors_count_display").text(selected.length);

	if (selected.length === 0) {
		tbody.append('<tr><td colspan="7" class="text-center" style="padding:20px; color:#888;">No tutors selected yet. Please check tutors from the search table below.</td></tr>');
	} else {
		selected.each(function() {
			var chk = $(this);
			var tid = chk.val();
			var name = chk.attr("data-name") || "Tutor #" + tid;
			var mobile = chk.attr("data-mobile") || "";
			var area = chk.attr("data-area") || "-";
			var cleanMobile = mobile.replace(/[^0-9]/g, "");
			if (cleanMobile.length === 10) cleanMobile = "91" + cleanMobile;

			var waMeUrl = "https://wa.me/" + cleanMobile + "?text=" + encodeURIComponent(message);

			var tr = '<tr id="modal_row_tutor_' + tid + '">' +
				'<td><input type="checkbox" class="modal_tutor_chk" value="' + tid + '" checked></td>' +
				'<td>' + tid + '</td>' +
				'<td><b>' + name + '</b></td>' +
				'<td>' + mobile + '</td>' +
				'<td>' + area + '</td>' +
				'<td id="status_tutor_' + tid + '"><span class="label label-default">Pending</span></td>' +
				'<td>' +
					'<button type="button" class="btn btn-xs btn-success" style="background:#128C7E; margin-right:4px;" onclick="sendSingleTutorApi(' + tid + ', this)"><i class="icon-location-arrow"></i> Send API</button>' +
					'<a href="' + waMeUrl + '" target="_blank" class="btn btn-xs btn-info" style="background:#25D366; border-color:#1ebe5d;" title="Open WhatsApp Web/App directly"><i class="icon-external-link"></i> wa.me</a>' +
				'</td>' +
			'</tr>';
			tbody.append(tr);
		});
	}

	$("#modal_whatsapp_dispatcher").modal("show");
}

function toggleModalCheckAll(master) {
	$(".modal_tutor_chk").prop("checked", master.checked);
}

function sendSingleTutorApi(tutorId, btn) {
	var leadId = parseInt($("#wa_lead_id").val()) || 0;
	var message = $.trim($("#wa_message_box").val());
	var origHtml = $(btn).html();
	$(btn).prop("disabled", true).html('<i class="icon-spinner icon-spin"></i>');

	$.ajax({
		type: "POST",
		url: getBaseUrl() + "tutors/send_whatsapp_api",
		data: {
			lead_id: leadId,
			tutor_ids: [tutorId],
			message: message
		},
		dataType: "json",
		success: function(resp) {
			$(btn).prop("disabled", false).html(origHtml);
			if (resp.status === "success" || resp.sent_count > 0) {
				$("#status_tutor_" + tutorId).html('<span class="label label-success" style="background:#25D366;"><i class="icon-check"></i> Sent</span>');
			} else {
				var err = (resp.results && resp.results[0] && resp.results[0].error) ? resp.results[0].error : "Failed";
				$("#status_tutor_" + tutorId).html('<span class="label label-danger" title="' + err + '">Failed</span>');
			}
		},
		error: function() {
			$(btn).prop("disabled", false).html(origHtml);
			$("#status_tutor_" + tutorId).html('<span class="label label-danger">Error</span>');
		}
	});
}

function openSingleTutorWhatsApp(mobile, name, tutorId) {
	var message = $("#wa_message_box").val() || "";
	var cleanMobile = mobile.replace(/[^0-9]/g, "");
	if (cleanMobile.length === 10) cleanMobile = "91" + cleanMobile;

	var choice = confirm("Send WhatsApp Notification to " + name + " (" + mobile + ")?\n\nClick OK to send via WhatsApp API,\nor Cancel to open WhatsApp Web/App (wa.me) directly.");
	if (choice) {
		var leadId = parseInt($("#wa_lead_id").val()) || 0;
		blockUI();
		$.ajax({
			type: "POST",
			url: getBaseUrl() + "tutors/send_whatsapp_api",
			data: {
				lead_id: leadId,
				tutor_ids: [tutorId],
				message: message
			},
			dataType: "json",
			success: function(resp) {
				unBlockUI();
				if (resp.sent_count > 0) {
					alert("Message sent successfully via WhatsApp API to " + name + "!");
				} else {
					var err = (resp.results && resp.results[0]) ? resp.results[0].error : "Unknown error";
					alert("API Dispatch Notice: " + err + "\nOpening WhatsApp directly via wa.me...");
					window.open("https://wa.me/" + cleanMobile + "?text=" + encodeURIComponent(message), "_blank");
				}
			},
			error: function() {
				unBlockUI();
				window.open("https://wa.me/" + cleanMobile + "?text=" + encodeURIComponent(message), "_blank");
			}
		});
	} else {
		window.open("https://wa.me/" + cleanMobile + "?text=" + encodeURIComponent(message), "_blank");
	}
}

function openSimulateModal() {
	var leadId = $("#wa_lead_id").val() || "150096";
	var firstCheckedMobile = $(".tutor_check:checked:first").attr("data-mobile") || "9811001035";
	$("#sim_mobile").val(firstCheckedMobile);
	$("#sim_message").val("INTERESTED #" + leadId);
	$("#sim_result_box").hide().empty();
	$("#modal_whatsapp_simulate").modal("show");
}

function runSimulation() {
	var mobile = $("#sim_mobile").val();
	var msg = $("#sim_message").val();
	if (!mobile || !msg) {
		alert("Please enter mobile and message.");
		return;
	}
	$("#sim_result_box").html("Simulating incoming WhatsApp webhook...").show();
	$.ajax({
		type: "GET",
		url: getBaseUrl() + "whatsapp_webhook/simulate_reply",
		data: { mobile: mobile, message: msg },
		dataType: "json",
		success: function(resp) {
			$("#sim_result_box").html(
				"<strong>Webhook Response:</strong><br>" +
				"Status: " + resp.status + "<br>" +
				"Message: " + resp.message + "<br>" +
				(resp.lead_id ? "Lead ID: #" + resp.lead_id + "<br>" : "") +
				(resp.tutor ? "Tutor: " + resp.tutor.name + " (ID: " + resp.tutor.tutor_id + ")<br>" : "") +
				(resp.crm_updated ? "<strong style='color:#25D366;'><i class='icon-check'></i> Successfully marked in CRM as 'WhatsApp Interested' (Status 22)!</strong><br>" : "") +
				(resp.auto_reply ? "Auto-reply sent to tutor: " + resp.auto_reply : "")
			);
		},
		error: function(xhr) {
			$("#sim_result_box").html("Error running simulation: " + xhr.responseText);
		}
	});
}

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
					url: getBaseUrl()+"tutors/send_inquiry",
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
			updateWhatsAppSelectedCount();
		} else {
			$(".tutor_check").each(function() {
				$(this).prop('checked',false);
				addmobileformessage(this);
			});
			updateWhatsAppSelectedCount();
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
	// Auto-load tutors on page load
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