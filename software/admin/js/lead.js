function lead_init(){
	
		$(".send_lead_detail").live("click",function(){

			var tutor_info =$(this).parent().parent().find(".reply_from").html();
			mobile_number = stripAlphabets(tutor_info);
			mobile_number = mobile_number+",";
			var base_text = $("#mobile_number_list_to_send_leads").text();
			if($(this).attr("checked")){  
				$("#mobile_number_list_to_send_leads").text(base_text+mobile_number);
			} else {
				var striped_text = base_text.replace(mobile_number,'');

				$("#mobile_number_list_to_send_leads").text(striped_text);
			}
		});

		$("#lead_source").change(function(){
			var sel = $(this).val();
			if(sel ==1001){
				$("#other_refrence").show();
			} else {
				$("#other_refrence").hide();
			}
		});

		$("#lead_source_add").change(function(){
			var sel = $(this).val();
			if(sel ==1001){
				$("#other_refrence_add").show();
			} else {
				$("#other_refrence_add").hide();
			}
		});

		$(".btn-cancel").click(function(){
			$('#frm_leads')[0].reset();
		});
		// Sorting with demo time
		$("#head_demo_time").click(function(){
			blockUI();
			$("#head_demo_time").removeClass("sorting");
			if($("#demo_time_order").val() == "asc")
			{
				$("#demo_time_order").val("desc");
				$("#head_demo_time").addClass("sorting_desc");
				$("#head_demo_time").removeClass("sorting_asc");
			} else if($("#demo_time_order").val() == "desc"){
				$("#demo_time_order").val("asc");
				$("#head_demo_time").removeClass("sorting_desc");
				$("#head_demo_time").addClass("sorting_asc");
			}
			var set_order = $("#demo_time_order").val();
			$.ajax({
								type: "POST",
								url: "searchLeads",
								data: {order_by:'demo_time',set_order:set_order},
								success: function(data){
									$("#lead_listing_rows").html(data);  
									
								}
						});
			unBlockUI();
		});
		// sorting with lead time
		$("#head_lead_date").click(function(){
			$("#head_lead_date").removeClass("sorting");
			if($("#lead_date_sorting_order").val() == "asc")
			{
				$("#lead_date_sorting_order").val("desc");
				$("#head_lead_date").addClass("sorting_desc");
				$("#head_lead_date").removeClass("sorting_asc");
			} else if($("#lead_date_sorting_order").val() == "desc"){
				$("#lead_date_sorting_order").val("asc");
				$("#head_lead_date").removeClass("sorting_desc");
				$("#head_lead_date").addClass("sorting_asc");
			}
			var set_order = $("#lead_date_sorting_order").val();
			$.ajax({
								type: "POST",
								url: "refresh_lead_rows",
								data: {order_by:'created_date',set_order:set_order},
								success: function(data){
									$("#lead_listing_rows").html(data);  
								}
						});
		});

	// TO add Leads
		$("#frm_add_leads").validate({
			submitHandler:function(form){
				blockUI();
				var base_url = getBaseUrl();
				var lead_data = $(form).serialize();
				$("#btn_save_lead").prop('disabled',true);
				$("#btn_save_search").prop('disabled',true);
				
				$.ajax({
					type: "POST",
					url: base_url+"leads/saveLead",
					data: lead_data,
					success: function(data){
						var data = $.parseJSON(data);
						if(data.action == "save"){
							$("#btn_save_lead").prop('disabled',false);
							$("#btn_save_search").prop('disabled',false);
							$(".autoclose").click();
							$('#frm_add_leads')[0].reset();
							$("#add_address").text('');
							if($("#hd_lead_from_new_lead_section").length > 0){
								$('#frm_new_lead_search').submit();
							} else {
								reset_search();
							}
							$(".alert-success").show();
							setTimeout(function() {
									$(".alert-success").hide();
							}, 3000); 	
						} else if(data.action == "save_and_search"){
							$("#btn_save_lead").prop('disabled',false);
							$("#btn_save_search").prop('disabled',false);
							$('#frm_add_leads')[0].reset();
							$("#add_address").text('');
							$("#frm_lead_search").submit();
							$(".alert-success").show();
							setTimeout(function() {
									$(".alert-success").hide();
							}, 3000); 	
							url = base_url+"tutors/?lead_id="+(data.lead_id || '')+"&area="+data.pincode+"&subject="+data.subject+"&latitude="+data.latitude+"&longitude="+data.longitude;
							window.open(url, '_blank');
							// $.ajax({
							// 	type: "POST",
							// 	url: base_url+"tutors/leadSaveAndSearchTutor",
							// 	data:{pincode:data.pincode,subject:data.subject},
							// 	success: function(data){
							// 		$("#contentholder").html(data);
							// 	}
							// });
						}
					}
				});
				$("#btn_save_lead").prop('disabled',false);
				$("#btn_save_search").prop('disabled',false);
				unBlockUI();
				return false;
			}
		});
	// To Update Leads
		var base_url = getBaseUrl();
		$("#frm_leads").validate({
				submitHandler:function(form){
						var lead_data = $(form).serialize();
						blockUI();
						$.ajax({
								type: "POST",
								url: base_url+"leads/saveLead",
								data: lead_data,
								success: function(data){
											unBlockUI(); 
											// $(".autoclose").click();
											// $('#frm_leads')[0].reset();
											// $('#frm_lead_search').submit();
											// $(".alert-success").show();
											// setTimeout(function() {
											// 		$(".alert-success").hide();
											// }, 3000);  

											var data = $.parseJSON(data);
											if(data.action == "save"){
												$(".autoclose").click();
												$('#frm_leads')[0].reset();
												$('#frm_lead_search').submit();
												$(".alert-success").show();
												setTimeout(function() {
														$(".alert-success").hide();
												}, 3000); 	
											} else if(data.action == "save_and_search"){
												$(".autoclose").click();
												$("#frm_lead_search").submit();
												$('#frm_leads')[0].reset();
												$(".alert-success").show();
												url = base_url+"tutors/?lead_id="+(data.lead_id || '')+"&area="+data.pincode+"&subject="+data.subject+"&latitude="+data.latitude+"&longitude="+data.longitude;
												window.open(url, '_blank');
												
												// $.ajax({
												// 	type: "POST",
												// 	url: base_url+"tutors/leadSaveAndSearchTutor",
												// 	data:{pincode:data.pincode,subject:data.subject},
												// 	success: function(data){
												// 		$("#contentholder").html(data);
												// 	}
												// });
											} 
								}
						});
						unBlockUI();
						$('.modal-backdrop').hide();
						return false;
				}
		});
		var base_url = getBaseUrl();
		$("#frm_update_new_leads").validate({
			submitHandler:function(form){
				var lead_data = $(form).serialize();
				blockUI();
				$.ajax({
					type: "POST",
					url: base_url+"leads/saveLead",
					data: lead_data,
					success: function(data){
						unBlockUI(); 
						var data = $.parseJSON(data);
						if(data.action == "save"){
							$(".autoclose").click();
							$('#frm_new_lead_search').submit();
							$(".alert-success").show();
							setTimeout(function() {
									$(".alert-success").hide();
							}, 3000); 	
						} 
					}
				});
				unBlockUI();
				$('.modal-backdrop').hide();
				return false;
			}
		});
		
		$("#lead_bulk_delete").validate({
				submitHandler:function(form){
					var total_delete = $('.checkbox_bulklead_delete:checked').size();
					if(total_delete >=1) {
						if(confirm('Are you sure?')) {
							var lead_ids = $(form).serialize();
							blockUI();
							$.ajax({
									type: "POST",
									url: "bulkDelete",
									data: lead_ids,
									success: function(data){
											$("#frm_lead_search").submit(); 
												unBlockUI();
									}
							});
						}
					} else {
						alert("Please select at least one lead to delete");
					}
					return false;
				}
		});
	 	
		tmt_autocomplete("#lead_subject,#lead_subject_edit","tutors/skill_autocomplete");
		tmt_area_lat_long_autocomplete("#lead_pincodes,#lead_pincodes_edit","tutors/pincodes_autocomplete");
		tmt_autocomplete("#lead_school,#lead_school_edit","schools/school_autocomplete");
		//tmt_autocomplete(".reply_from","tutors/tutor_autocomplete");
	 
		$(".tmt_date_time_picker").datetimepicker({
			format: "dd MM yy HH:ii P",
			showMeridian: true,
			autoclose: true,
			minuteStep:30,
			todayBtn:true
		});

		$("#frm_lead_search").validate({
				submitHandler:function(form){
					var search_data = $(form).serialize();
					blockUI();
					$.ajax({
							type: "POST",
							url: "searchLeads",
							data: search_data,
							success: function(data){
									$("#lead_listing_rows").html(data); 
										unBlockUI();
							}
					});
					return false;
				}
		});
		$("#frm_new_lead_search").validate({
				submitHandler:function(form){
					var search_data = $(form).serialize();
					blockUI();
					$.ajax({
							type: "POST",
							url: "searchNewLeads",
							data: search_data,
							success: function(data){
									$("#lead_listing_rows").html(data); 
										unBlockUI();
							}
					});
					return false;
				}
		});
}


function edit_lead(lead_id, edit=null){

	blockUI();
	var base_url = getBaseUrl();
	$.ajax({
			type: "POST",
			url: base_url+"leads/getLeadDetail",
			data: {lead_id:lead_id},
			success: function(data){
               
					var data = $.parseJSON(data);
					var assignment_detail = data.assignment;
					var lead_demo_time = data.lead_demo_time
					var lead_regular_class_time = data.lead_regular_class_time;
					data = data.detail;
					if(data.student_gender == 'F'){
						$("#student_gender_female").prop("checked", true)
					} else if(data.student_gender == 'M'){
						$("#student_gender_male").prop('checked', true);
					}
					$(".hd_lead_id").val(data.lead_id);
					$("#lead_from").val(data.lead_from);
					$("#landline").val(data.landline);
					$("#mobile_number").val(data.mobile);
					$("#alternate_name").val(data.alternate_name);
					$("#alternate_mobile").val(data.alternate_mobile);
                    
                    $("#alternate_rel2").val(data.alternate_rel2);
                    $("#alternate_name2").val(data.alternate_name2);
					$("#alternate_mobile2").val(data.alternate_mobile2);
                    $("#alternate_rel3").val(data.alternate_rel3);
                    $("#alternate_name3").val(data.alternate_name3);
					$("#alternate_mobile3").val(data.alternate_mobile3);
                
					$("#lead_remarks").text(data.remarks);
					$("#address").text($.trim(data.address));
					$("#lead_subject_edit").val(data.subject);
					$("#class").val(data.lead_class);
					$("#lead_school_edit").val(data.school);
					$("#rate").val(data.rate);
					$("#lead_pincodes_edit").val(data.pincodes);
					$("#lead_source").val(data.source_id);
					$(".edit_area_latitude").val(data.latitude);
					$(".edit_area_longitude").val(data.longitude);
					$("#edit_lead_email").val(data.email);
					$("#edit_lead_comission").val(data.comission);
					$("#edit_lead_name_type").val(data.lead_name_type);
					$("#edit_lead_alternate_name_type").val(data.lead_alternate_name_type);
					$("#demo_time").val(lead_demo_time.demotime);
					$("#edu_board").val(data.edu_board);
					$("#regular_class_time").val(data.regular_class_time);
					$("#last_performance").val(data.last_performance);
					$("#edit_lead_days").val(data.days);
					$("#edit_lead_duration").val(data.duration);
					$("#eng_fluency_edit").val(data.fluency);
					$("#frequency_edit").val(data.frequency);
					$("#edit_tutor_age_preference").val(data.tutor_age_pref);
					$("#edit_came_to_know_aboutus").val(data.came_to_know_aboutus);
					$("#edit_qualification_preference").val(data.tutor_qualification_pref);

					if(data.other_refrence){
						$("#other_refrence").show();
						$("#other_refrence").val(data.other_refrence);  
					}
					
					if(data.preffered_gender === 'M')
						$("#gender1").attr("checked",true);
					else 
						$("#gender1").attr("checked",false);

					if(data.preffered_gender === 'F')
						$("#gender2").attr("checked",true);
					else
						$("#gender2").attr("checked",false);

					
					var html ='';
					$.each(assignment_detail,function(i, item){
						var status="";
					if(assignment_detail[i].status ==1)
						status = "Not Assigned";
					else if(assignment_detail[i].status ==2)
						status = "Assigned";
					else if(assignment_detail[i].status ==3)
						status = "Confirmed";
					html += "<tr><td class='dn'><span class='lead_assignment_index'>"+i+"</span></td><td class='dn'><span class='lead_assignment_id'>"+assignment_detail[i].assignment_id+"</span></td><td class='col-lg-3'><span class='reply_from'>"+assignment_detail[i].reply_from+"</span></td><td><span class='report'>"+assignment_detail[i].report+"</span></td><td class='col-lg-2'><span class='status'>"+status+"</spapn></td><td class='col-lg-2'><button class='btn btn-info btn-xs btn_edit_lead_assignment' onclick='edit_lead_assignment(this,"+data.lead_id+")'><i class='icon-edit'></i></button>&nbsp;&nbsp;<button onclick='delete_lead_assignment("+assignment_detail[i].assignment_id+","+lead_id+")' class='btn btn-danger btn-xs' type='button'><i class='icon-trash'></i></button>&nbsp;&nbsp;<label class='btn-xs btn-success'><input type='checkbox' class='send_lead_detail'></label></td></td></tr>";
					});
					$("#table_lead_assignments").find("tr:gt(0)").remove();
					$("#table_lead_assignments > tbody > tr:first").after(html);
					if(edit != 'edit'){
						$("#frm_leads input,#frm_leads textarea,#frm_leads select").attr("readonly","readonly");
					}else{
						$("#frm_leads input,#frm_leads textarea,#frm_leads select").removeAttr("readonly");
						$('#btn_submit').show();
					}

					data = '';
			}
	});
	unBlockUI();
	return false;
}

function delete_lead(lead_id){
	blockUI();
	$.ajax({
			type: "POST",
			url: "deleteLead",
			data: {lead_id:lead_id},
			success: function(data){
				$("#contentholder").html(data);
				unBlockUI();
			}
	});
	unBlockUI();
	return false;
}

function delete_lead_assignment(assignment_id,lead_id){
	blockUI();
	var base_url = getBaseUrl();
	$.ajax({
			type: "POST",
			url: base_url+"leads/deleteLeadAssignment",
			data: {lead_id:lead_id,assignment_id:assignment_id},
			success: function(data){
				$("#lead_assingment_detail_"+lead_id).html(data);
				unBlockUI();
			}
	});
	unBlockUI();
	return false;
}

function leadAssignmentForm(lead_id){
		blockUI();
		var table_lead_assignments = '#table_lead_assignments_'+lead_id+' > tbody > tr:first';
		var reply_from ='';
		var report =''; 
		var status = '';     
		var assignment_id = '';
		var base_url = getBaseUrl();
		$.ajax({
				type: "POST",
				url: base_url+"leads/manage_lead_assignment",
				data: {reply_from:reply_from,report:report,status:status,assignment_id:assignment_id},
				success: function(data){
						add_row_in_table(table_lead_assignments,data);
				}
		});
		unBlockUI();
}

function edit_lead_assignment(selector,lead_id){
		$(selector).parent().parent().remove();
		var selected_table = '#table_lead_assignments_'+lead_id+' > tbody > tr';
		var index =parseInt($(selector).parent().parent().find(".lead_assignment_index").html())*1+1;
		var reply_from = $(selector).parent().parent().find(".reply_from").html();
		var report = $(selector).parent().parent().find(".report").html();
		var status =$(selector).parent().parent().find(".status").val();
		//var lead_id = $("#table_lead_assignments_"+lead_id).parent().find("#hd_lead_id").val();
		var assignment_id = $(selector).parent().parent().find(".lead_assignment_id").html();
		blockUI();
		var base_url = getBaseUrl();
		$.ajax({
				type: "POST",
				url: base_url+"leads/manage_lead_assignment",
				data: {reply_from:reply_from,report:report,status:status,lead_id:lead_id,assignment_id:assignment_id},
				success: function(data){
						add_row_in_table(selected_table,data,index);
						unBlockUI();
				}
		});
		return false;
}

function get_lead_assingment_detail(lead_id){
	blockUI();
	$(".assignment_detail").hide();
	$(".assignment_detail").next().html('');

	if($("#lead_extra_detail_"+lead_id).is(":visible")){
		$("#lead_extra_detail_"+lead_id).hide('easeOutExpo');  
	} else {
		var base_url = getBaseUrl();
		$.ajax({
				type: "GET",
				url: base_url+"leads/getLeadAssignmentDetail",
				data: {lead_id:lead_id},
				success: function(data){
						$("#lead_extra_detail_"+lead_id).show('easeOutExpo');
						 $("#lead_assingment_detail_"+lead_id).html(data);
						unBlockUI();
				}
		});

	}  
	unBlockUI();
}

function save_lead_assignment(lead_id){
		blockUI();
		var base_url = getBaseUrl();
		$("#frm_lead_assignment_"+lead_id).validate({
				submitHandler:function(form){
						var assignment_data = $(form).serialize();
						//var lead_id = $("#frm_lead_assignment").find("#hd_lead_id").val();
						blockUI();
						$.ajax({
								type: "POST",
								url: base_url+"leads/saveLeadAssignment",
								data: assignment_data,
								success: function(data){
											$("#lead_assingment_detail_"+lead_id).html(data);
											//$("#frm_lead_search").submit();
											//alert(lead_id);
											//get_lead_assingment_detail(lead_id);
											unBlockUI();
								}
						});
						return false;
				}
		});

		$("#frm_lead_assignment_"+lead_id).submit();
	}

function save_lead_status(lead_id,status){
		blockUI();
		status_id = $(status).val();
		$.ajax({
				type: "POST",
				url: "updatLeadStatus",
				data: {lead_id:lead_id,status_id:status_id},
				success: function(data){              
							unBlockUI();
				}
		});
}

function lead_pager(page_no){
	 page_no = parseInt(page_no);
	 $("#lead_search_page_no").val(page_no);
	 $("#frm_lead_search").submit();
	 $('.lead_page_block').removeClass("active");
	 $('.lead_page_block').hide();  
	 $('.lead_page_no_block_'+page_no).addClass("active");
	 var total_pages = $('#lead_total_pages').val();
	 var total_page_diff = total_pages-page_no;
		if(page_no<3){

			for (var i=1;i<=page_no;i++){
				$('.lead_page_no_block_'+i).show();
			}
			for(i = page_no+1 ; i<=page_no+4; i++){
				$('.lead_page_no_block_'+i).show();
			}
		}
		else if(total_page_diff<3){
			for (var i=page_no-4;i<=page_no;i++){
				$('.lead_page_no_block_'+i).show();
			}
			for(i = page_no+1 ; i<=total_pages; i++){
				$('.lead_page_no_block_'+i).show();
			}
		} else {
			for(i = page_no-3 ; i<=page_no+2; i++){
				$('.lead_page_no_block_'+i).show();
			}
		}
}

function new_leads_pager(page_no){
	 $("#lead_search_page_no").val(page_no);
	 $("#frm_new_lead_search").submit();
	 $('.lead_page_block').removeClass("active");
	 $('.lead_page_block').hide();  
	 $('.lead_page_no_block_'+page_no).addClass("active");
	 var total_pages = $('#lead_total_pages').val();
	 var total_page_diff = total_pages-page_no;
		if(page_no<3){
			for (var i=1;i<=page_no;i++){
				$('.lead_page_no_block_'+i).show();
			}
			for(i = page_no+1 ; i<=page_no+4; i++){
				$('.lead_page_no_block_'+i).show();
			}
		}
		else if(total_page_diff<3){
			for (var i=page_no-4;i<=page_no;i++){
				$('.lead_page_no_block_'+i).show();
			}
			for(i = page_no+1 ; i<=total_pages; i++){
				$('.lead_page_no_block_'+i).show();
			}
		} else {
			for(i = page_no-3 ; i<=page_no+2; i++){
				$('.lead_page_no_block_'+i).show();
			}
		}
}
function reset_search(){
	$('#lead_search_page_no').val(1);
	$('.lead_page_block').removeClass("active");
	$('.lead_page_no_block_1').addClass("active");
	$('#frm_lead_search')[0].reset();
	$('#frm_lead_search').submit();             
}

function shrinkAllLeadDetail(){
	$(".assignment_detail").hide();
	$(".assignment_detail").next().html('');    
}

function send_inquiry_sms_to_parent(lead_id){
	var footer = ". TryMyTutor.com";
	var sms_text = $("#txt_send_sms_box_"+lead_id).val()+ footer;
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}

function send_callback_sms_to_parent(lead_id){

	var sms_text = $("#txt_send_callback_sms_box_"+lead_id).val();
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"leads/send_lead_callback_msg",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}

function send_inquiry_sms_to_teacher(lead_id){
	var footer = ". TryMyTutor.com";
	var sms_text = $("#txt_send_sms_box_teacher_"+lead_id).val()+ footer;
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}

function send_link_sms_to_parent(lead_id){
	//var template = "Dear Parent,";
	var sms_text = $("#txt_parent_link_"+lead_id).val();
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}

function send_link_sms_to_teacher(lead_id){
	//var template = "Dear Teacher,";
	var sms_text = $("#txt_teacher_link_"+lead_id).val();
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}

function send_payment_options_sms(lead_id){
	var sms_text = $("#txt_payment_options_"+lead_id).val();
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_text,mobile_number: mobile},function(response){
		if(response){
			alert(response);
		}
	});
	return false;
}

function showHideSMSOption(type,lead_id)
{
	if(type == 'DearTeacher ')
	{
		$("#send_sms_to_teacher_"+lead_id).show();
		$("#send_sms_to_parents_"+lead_id).hide();
		$("#hd_mobile_number_for_sms_"+lead_id).val('');
		$("#send_sms_to_parents_callback_"+lead_id).hide();
		$("#send_parent_link_"+lead_id).hide();
		$("#send_teacher_link_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).hide();
	}

	if(type == 'Call back')
	{
		$("#send_sms_to_teacher_"+lead_id).hide();
		$("#send_sms_to_parents_"+lead_id).hide();
		$("#send_parent_link_"+lead_id).hide();
		$("#send_teacher_link_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).hide();
		$("#send_sms_to_parents_callback_"+lead_id).show();		
		$("#hd_mobile_number_for_sms_"+lead_id).val($("#hd_mobile_number_for_sms_"+lead_id).attr("data-mobile-number"));
	}

	if(type == 'Dear Parent ' || type == 'DearStudent, ')
	{
		$("#hd_mobile_number_for_sms_"+lead_id).val($("#hd_mobile_number_for_sms_"+lead_id).attr("data-mobile-number"));
		if(type == 'DearStudent, '){
			var sms_txt = $("#txt_send_sms_box_"+lead_id).val();
			var sms_stu = sms_txt.replace("Parent", "Student");
			$("#txt_send_sms_box_"+lead_id).val(sms_stu);
		}
		if(type == 'Dear Parent '){
			var sms_txt = $("#txt_send_sms_box_"+lead_id).val();
			var sms_stu = sms_txt.replace("Student", "Parent");
			$("#txt_send_sms_box_"+lead_id).val(sms_stu);
		}
		$("#send_sms_to_parents_"+lead_id).show();
		$("#send_sms_to_teacher_"+lead_id).hide();
		$("#send_parent_link_"+lead_id).hide();
		$("#send_teacher_link_"+lead_id).hide();
		$("#send_sms_to_parents_callback_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).hide();
	}
	if(type == 'Parent Link')
	{
		$("#hd_mobile_number_for_sms_"+lead_id).val($("#hd_mobile_number_for_sms_"+lead_id).attr("data-mobile-number"));
		$("#send_parent_link_"+lead_id).show();
		$("#send_sms_to_teacher_"+lead_id).hide();
		$("#send_sms_to_parents_"+lead_id).hide();
		$("#send_teacher_link_"+lead_id).hide();
		$("#send_sms_to_parents_callback_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).hide();
	}
	if(type == 'Teacher Link')
	{
		$("#hd_mobile_number_for_sms_"+lead_id).val('');
		$("#send_teacher_link_"+lead_id).show();
		$("#send_parent_link_"+lead_id).hide();
		$("#send_sms_to_teacher_"+lead_id).hide();
		$("#send_sms_to_parents_"+lead_id).hide();
		$("#send_sms_to_parents_callback_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).hide();
	}
	if(type == 'Payment Options')
	{
		$("#hd_mobile_number_for_sms_"+lead_id).val('');
		$("#send_teacher_link_"+lead_id).hide();
		$("#send_parent_link_"+lead_id).hide();
		$("#send_sms_to_teacher_"+lead_id).hide();
		$("#send_sms_to_parents_"+lead_id).hide();
		$("#send_sms_to_parents_callback_"+lead_id).hide();
		$("#send_payment_options_"+lead_id).show();
	}
}
function countSMSCharacter(obj,selector,predefined_char){
	var len = $(obj).val().length;
	$(selector).text(len+(predefined_char*1));
}
function show_similar_leads(mobile_number){
	$("#lead_search_custom_field").val("all");
	$("#lead_search_custom_value").val(mobile_number);
	//$("#frm_lead_search").submit();
	lead_pager(1);
}
function DuplicateLead(lead_id){

	blockUI();
	var base_url = getBaseUrl();
	$.ajax({
			type: "POST",
			url: base_url+"leads/getLeadDetail",
			data: {lead_id:lead_id},
			success: function(data){
					var data = $.parseJSON(data);
					var assignment_detail = data.assignment;
					var lead_demo_time = data.lead_demo_time
					var lead_regular_class_time = data.lead_regular_class_time;
					data = data.detail;
					if(data.student_gender == 'F'){
						$("#add_student_gender_girl").prop('checked', true);
					} else if(data.student_gender == 'M'){
						$("#add_student_gender_boy").prop('checked', true);
					}
					
					$(".hd_lead_id").val(data.lead_id);
					$("#add_lead_from").val(data.lead_from);
					$("#add_landline").val(data.landline);
					$("#add_mobile_number").val(data.mobile);
					$("#add_alternate_name").val(data.alternate_name);
					$("#add_alternate_mobile").val(data.alternate_mobile);
					$("#lead_alternate_name_type").val(data.lead_alternate_name_type);
					$("#add_remarks").text(data.remarks);
					$("#add_address").text($.trim(data.address));
					$("#lead_subject").val(data.subject);
					$("#add_lead_class").val(data.lead_class);
					$("#lead_school").val(data.school);
					$("#add_lead_hourly_rate").val(data.rate);
					$("#lead_pincodes").val(data.pincodes);
					$("#lead_source_add").val(data.source_id);
					$("#add_demo_time").val(lead_demo_time.demotime);
					$("#add_regular_class_time").val(lead_regular_class_time.classtime);
					if(data.other_refrence){
						$("#other_refrence").show();
						$("#other_refrence").val(data.other_refrence);  
					}
					
					if(data.preffered_gender === 'M')
						$("#add_preferred_gendr_male").attr("checked",true);
					else 
						$("#add_preferred_gendr_male").attr("checked",false);

					if(data.preffered_gender === 'F')
						$("#add_preferred_gendr_female").attr("checked",true);
					else
						$("#add_preferred_gendr_female").attr("checked",false);	
					data = '';
			}
	});
	unBlockUI();
	return false;
}


function update_lead(tutor_id){
	var base_url = getBaseUrl();
		$("#frm_leads").validate({
				submitHandler:function(form){
						var lead_data = $(form).serialize();
						blockUI();
						$.ajax({
								type: "POST",
								url: base_url+"leads/saveLead",
								data: lead_data,
								success: function(data){
											unBlockUI(); 
											// $(".autoclose").click();
											// $('#frm_leads')[0].reset();
											// $('#frm_lead_search').submit();
											// $(".alert-success").show();
											// setTimeout(function() {
											// 		$(".alert-success").hide();
											// }, 3000);  

											var data = $.parseJSON(data);
											if(data.action == "save"){

												$(".autoclose").click();
												$('#frm_leads')[0].reset();
												
												url = base_url+"tutors/display_profile?id="+tutor_id;
												// alert(url);
												window.location = url;	
											}
								}
						});
						unBlockUI();
						$('.modal-backdrop').hide();
						return false;
				}
		});
}