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
				$.ajax({
					type: "POST",
					url: base_url+"leads/saveLead",
					data: lead_data,
					success: function(data){
						var data = $.parseJSON(data);
						if(data.action == "save"){
							$(".autoclose").click();
							$('#frm_add_leads')[0].reset();
							reset_search();
							$(".alert-success").show();
							setTimeout(function() {
									$(".alert-success").hide();
							}, 3000); 	
						} else if(data.action == "save_and_search"){
							$.ajax({
								type: "POST",
								url: base_url+"tutors/leadSaveAndSearchTutor",
								data:{pincode:data.pincode,subject:data.subject},
								success: function(data){
									$("#contentholder").html(data);
								}
							});
						}
					}
				});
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
												$.ajax({
													type: "POST",
													url: base_url+"tutors/leadSaveAndSearchTutor",
													data:{pincode:data.pincode,subject:data.subject},
													success: function(data){
														$("#contentholder").html(data);
													}
												});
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
		tmt_autocomplete("#lead_pincodes,#lead_pincodes_edit","tutors/pincodes_autocomplete");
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
}


function edit_lead(lead_id){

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
						$("#student_gender_female").prop('checked', true);
					} else if(data.student_gender == 'M'){
						$("#student_gender_male").prop('checked', true);
					}
					student_gender_female
					$(".hd_lead_id").val(data.lead_id);
					$("#lead_from").val(data.lead_from);
					$("#landline").val(data.landline);
					$("#mobile_number").val(data.mobile);
					$("#alternate_name").val(data.alternate_name);
					$("#alternate_mobile").val(data.alternate_mobile);
					$("#lead_remarks").text(data.remarks);
					$("#address").text($.trim(data.address));
					$("#lead_subject_edit").val(data.subject);
					$("#class").val(data.lead_class);
					$("#lead_school_edit").val(data.school);
					$("#rate").val(data.rate);
					$("#lead_pincodes_edit").val(data.pincodes);
					$("#lead_source").val(data.source_id);
					$("#demo_time").val(lead_demo_time.demotime);
					$("#regular_class_time").val(lead_regular_class_time.classtime);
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
					$("#frm_leads input,#frm_leads textarea,#frm_leads select").attr("readonly","readonly");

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
	var sms_text = $("#txt_send_sms_box_"+lead_id).val();
	var template = $("#txt_sms_template_"+lead_id).val();
	var sms_data = template +' '+sms_text;
	var mobile = $("#hd_mobile_number_for_sms_"+lead_id).val();
	$.post(getBaseUrl()+"tutors/send_lead_inquiry_message",{message:sms_data,mobile_number: mobile},function(response){
		if(response){
			alert("SMS Sent Successfully!!");
		}
	});
	return false;
}
