function initTutor(){
		$("#frm_delete_tutors").validate({
				submitHandler:function(form){
					var total_delete = $('.checkbox_bulktutor_delete:checked').size();
					if(total_delete >=1) {
						if(confirm('Are you sure?')) {
							var tutor_ids = $(form).serialize();
							blockUI();
							$.ajax({
									type: "POST",
									url: "tutors/bulkDeleteTutors",
									data: tutor_ids,
									success: function(data){
											$("#frm_search_tutor").submit(); 
												
									}
							});
							unBlockUI();
						}
					} else {
						alert("Please select at least one tutor to delete");
					}
					return false;
				}
		});

		$('.dpYears').datepicker({
			autoclose: true
		});

		$(".skill_category").click(function(){
			toggle_skill_area(this);
		});
		$(".skill_subcategory").click(function(){
			toggle_subskill_area(this);
		});

		$("#frm_tutor_general_info").validate({
				submitHandler:function(form){
						blockUI();
						var tutor_data = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/save",
								data: tutor_data,
								success: function(data){
									$("#div_tutor_general_info").html(data);
								}
						});
						unBlockUI();
						return false;
				}
		});
		$('.birth-date-picker').datepicker().on('changeDate', function(e){
			(e.viewMode=='days') ? $(this).datepicker('hide') : '';
		});

		/* For Subject */
		$(".check_all").live("click","chkAll", function( event ){
				$(this).parents('.skill_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);
		});
		$(".skill_checkbox").live('click',function(){
				$(".check_all").prop('checked',false);
		});
		$(".check_all").on("click.chkAll", function( event ){
			$(this).parent('.areas_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);
		});

		$(".area_checkbox").click(function(){
			$(".check_all").prop('checked',false);
		});

				/***** To Add Skills *******/
		$("#frm_select_skill").validate({
				submitHandler:function(form){
						blockUI();
						var tutor_data = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/update_skills",
								data: tutor_data,
								success: function(data){
										$("#div_tutor_skills").html(data);
								}
						});
						unBlockUI();
						return false;
				}
		});

		/***** To Add Areas *******/
		$("#frm_select_areas").validate({
				submitHandler:function(form){
						blockUI();
						var areadata = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/update_areas",
								data: areadata,
								success: function(data){
									$("#div_tutor_areas").html(data);
								}
						});
						unBlockUI();
						return false;
				}
		});

		/***** To Add Experience ******/
		$("#btn_add_experience").click(function(e){

				var selected_table = '#table_teaching_experience > tbody > tr:last';
				var teaching_experince_id ='';
				var subject_class = '';
				var school ='';
				var remarks = '';
				var tutor_id = $("#hd_tutor_id").val();
				
				$.ajax({
						type: "POST",
						url: getBaseUrl()+"tutors/add_tutoring_experince",
						data: {tutor_id:tutor_id,teaching_exp_id:teaching_experince_id,subject_and_class:subject_class,school:school,remarks:remarks},
						success: function(data){
								add_row_in_table(selected_table,data);
								tmt_autocomplete("#tutoring_exp_school","schools/school_autocomplete");
						}
				});
		});
		$("#add_tutoring_experience").validate({
				submitHandler:function(form){
						var experience_data = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/save_experience",
								data: experience_data,
								success: function(data){
										$("#tutor_personal_teaching_experience").html(data);
										$("#btn_add_experience").click();
								}
						});
						return false;
				}
		});
		$("#frm_add_payment_collection").validate({
				submitHandler:function(form){
						var payment_collection_data = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/save_payment_collection",
								data: payment_collection_data,
								success: function(data){
										$("#tutor_payment_collection").html(data);
										$("#btn_add_payment_collection").click();
								}
						});
						return false;
				}
		});
		$(".edit_exp_button").click(function(){
			$(this).parent().parent().remove();
			var selected_table = '#table_teaching_experience > tbody > tr';
			var index =$(this).parent().parent().find(".disp_exp_index").html();
			var teaching_experince_id = $(this).parent().parent().find(".teaching_experince_id").html();
			var subject_class =$(this).parent().parent().find(".disp_subject_class").html();
			var school_name = $(this).parent().parent().find(".disp_school").html();
			var location = $(this).parent().parent().find(".disp_location").html();
			var remarks = $(this).parent().parent().find(".disp_remarks").html();
			var tutor_id = $("#hd_tutor_id").val();
			$(selected_table+":last").remove();
			$.ajax({
					type: "POST",
					url: getBaseUrl()+"tutors/add_tutoring_experince",
					data: {tutor_id:tutor_id,teaching_exp_id:teaching_experince_id,subject_and_class:subject_class,school:school_name,remarks:remarks,location:location},
					success: function(data){
							add_row_in_table(selected_table,data,index);
							tmt_autocomplete("#tutoring_exp_school","schools/school_autocomplete");
					}
			});
			return false;
		});
/********************** Organization Experience Start ******************/
		$("#btn_add_orgn_experience").click(function(){
			var selected_table = '#table_organization_experience > tbody > tr:last';
			var organization_experience_id ='';
			var organizaton_name ='';
			var designation = '';
			var tutor_id = $("#hd_tutor_id").val();
			
			$.ajax({
					type: "POST",
					url: getBaseUrl()+"tutors/add_organization_experince",
					data: {tutor_id:tutor_id,organization_experience_id:organization_experience_id,organizaton_name:organizaton_name,designation:designation},
					success: function(data){
							add_row_in_table(selected_table,data);
					}
			});
		});
		$("#add_organization_experience").validate({
			submitHandler:function(form){
				var experience_data = $(form).serialize();
				$.ajax({
						type: "POST",
						url: getBaseUrl()+"tutors/save_orgn_experience",
						data: experience_data,
						success: function(data){
							$("#tutor_organization_experience").html(data);
							$("#btn_add_orgn_experience").click();
						}
				});
				return false;
			}
		});

		$(".edit_orgn_exp_button").click(function(){
			$(this).parent().parent().remove();
			var selected_table = '#table_organization_experience > tbody > tr';
			var index =$(this).parent().parent().find(".disp_orgn_index").html();
			var organization_experience_id = $(this).parent().parent().find(".teaching_organization_id").html();
			var organizaton_name =$(this).parent().parent().find(".disp_organization_name").html();
			var designation = $(this).parent().parent().find(".disp_designation").html();
			var teaching_year = $(this).parent().parent().find(".disp_teaching_year").html();
			var tutor_id = $("#hd_tutor_id").val();
			$(selected_table+":last").remove();
			$.ajax({
					type: "POST",
					url: getBaseUrl()+"tutors/add_organization_experince",
					data: {tutor_id:tutor_id,organization_experience_id:organization_experience_id,organizaton_name:organizaton_name,designation:designation,teaching_year:teaching_year},
					success: function(data){
							add_row_in_table(selected_table,data,index);
					}
			});
			return false;
		});
		
/******************** Education Detail *************************/
		$("#btn_add_education_qualification").click(function(){
				var selected_table = '#table_education_detail > tbody > tr:last';
				var education_detail_id ='';
				var degree ='';
				var specialization = '';
				var university ='';
				var tutor_id = $("#hd_tutor_id").val();
				
				$.ajax({
						type: "POST",
						url: getBaseUrl()+"tutors/add_education_detail",
						data: {tutor_id:tutor_id,education_detail_id:education_detail_id,degree:degree,specialization:specialization,university:university},
						success: function(data){
								add_row_in_table(selected_table,data);
						}
				});
		});
		$("#add_education_detail").validate({
				submitHandler:function(form){
						var experience_data = $(form).serialize();
						$.ajax({
								type: "POST",
								url: getBaseUrl()+"tutors/save_education_detail",
								data: experience_data,
								success: function(data){
										$("#tutor_education_detail").html(data);
										$("#btn_add_education_qualification").click();
								}
						});
						return false;
				}
		});

		$(".edit_education_detail_button").click(function(){
			$(this).parent().parent().remove();
			var selected_table = '#table_education_detail > tbody > tr';
			var index =$(this).parent().parent().find(".disp_orgn_index").html();
			var education_id = $(this).parent().parent().find(".education_detail_id").html();
			var degree =$(this).parent().parent().find(".disp_degree").html();
			var specialization = $(this).parent().parent().find(".disp_specialization").html();
			var university = $(this).parent().parent().find(".disp_university").html();
			var passout_year = $(this).parent().parent().find(".disp_passout_year").html();
			var tutor_id = $("#hd_tutor_id").val();
			$(selected_table+":last").remove();
			$.ajax({
					type: "POST",
					url:  getBaseUrl()+"tutors/add_education_detail",
					data: {tutor_id:tutor_id,education_detail_id:education_id,degree:degree,specialization:specialization,university:university,passout_year:passout_year},
					success: function(data){
							add_row_in_table(selected_table,data,index);
					}
			});
			return false;
		});

		$("#btn_add_payment_collection").click(function(){
				var selected_table = '#table_payment_collection > tbody > tr:last';
				var tutor_id = $("#hd_tutor_id").val();
				$.ajax({
						type: "POST",
						url: getBaseUrl()+"tutors/add_payment_collection",
						data: {tutor_id:tutor_id,only_add_form:1},
						success: function(data){
								add_row_in_table(selected_table,data);
						}
				});
		});

		$(".edit_payment_collection_button").click(function(){
			$(this).parent().parent().remove();
			var selected_table = '#table_payment_collection > tbody > tr';
			var index =$(this).parent().parent().find(".disp_payment_index").html();
			var payment_id = $(this).parent().parent().find(".payment_collection_id").html();
			var payment_lead_id =$(this).parent().parent().find(".disp_payment_lead_id").html();
			var payment_mode =$(this).parent().parent().find(".disp_payment_mode").html();
			var payment_amount = $(this).parent().parent().find(".disp_payment_amount").html();
			var payment_date = $(this).parent().parent().find(".disp_payment_date").html();
			var payment_remarks = $(this).parent().parent().find(".disp_payment_remarks").html();
			var payment_hours = $(this).parent().parent().find(".disp_payment_hours").html();
			var tutor_id = $("#hd_tutor_id").val();
			$(selected_table+":last").remove();
			$.ajax({
					type: "POST",
					url:  getBaseUrl()+"tutors/add_payment_collection",
					data: {tutor_id:tutor_id,payment_id:payment_id,payment_mode:payment_mode,payment_amount:payment_amount,payment_date:payment_date,payment_remarks:payment_remarks,payment_hours:payment_hours,payment_lead_id:payment_lead_id},
					success: function(data){
							add_row_in_table(selected_table,data,index);
					}
			});
			return false;
		});
		$("#frm_add_payment_collection").validate({
			submitHandler:function(form){
				var payment_data = $(form).serialize();
				$.ajax({
						type: "POST",
						url: getBaseUrl()+"tutors/save_payment_collection",
						data: payment_data,
						success: function(data){
								$("#tutor_payment_collection").html(data);
								$("#btn_add_payment_collection").click();
						}
				});
				return false;
			}
		});

		tmt_area_lat_long_autocomplete("#area_name","tutors/pincodes_autocomplete");
		
}
function delete_orgn_experience(obj,orgn_experience_id){
	$.ajax({
			type: "POST",
			url: getBaseUrl()+"tutors/delete_organization_experience",
			data: {hd_tutor_id:$("#hd_tutor_id").val(),organization_experience_id:orgn_experience_id},
			success: function(data){
					$("#tutor_organization_experience").html(data);
					$("#btn_add_orgn_experience").click();
			}
	});
	return false;
}
function delete_tutoring_experience(obj,tutoring_experience_id){
	blockUI();
	$.ajax({
			type: "POST",
			url: getBaseUrl()+"tutors/delete_tutoring_experience",
			data: {hd_tutor_id:$("#hd_tutor_id").val(),tutoring_experience_id:tutoring_experience_id},
			success: function(data){
					$("#tutor_personal_teaching_experience").html(data);
					$("#btn_add_experience").click();
			}
	});
	unBlockUI();
	return false;
}
function delete_education_detail(obj,education_detail_id){
	blockUI();
	$.ajax({
			type: "POST",
			url: getBaseUrl()+"tutors/delete_education_detail",
			data: {hd_tutor_id:$("#hd_tutor_id").val(),education_id:education_detail_id},
			success: function(data){
				$("#tutor_education_detail").html(data);
				$("#btn_add_education_qualification").click();
			}
	});
	unBlockUI();
	return false;
}
function delete_payment_collection(obj,payment_id){
	blockUI();
	$.ajax({
			type: "POST",
			url: getBaseUrl()+"tutors/delete_payment_detail",
			data: {hd_tutor_id:$("#hd_tutor_id").val(),payment_id:payment_id},
			success: function(data){
				$("#tutor_payment_collection").html(data);
				$("#btn_add_payment_collection").click();
			}
	});
	unBlockUI();
	return false;
}
function reset_tutor_search(){
	$('#tutor_search_page_no').val(1);
	$('.lead_page_block').removeClass("active");
	$('.lead_page_no_block_1').addClass("active");
	$('#frm_search_tutor')[0].reset();
	$('#frm_search_tutor').submit();             
}

function addmobileformessage(obj){
	if(jQuery(obj).is(':checked')){
		if(document.frm_send_inquiry_sms && document.frm_send_inquiry_sms.sms_mobile_numbers) {
			document.frm_send_inquiry_sms.sms_mobile_numbers.value += jQuery(obj).attr('mobile-no');
			jQuery("#total_mobile_number").text(jQuery("#sms_mobile_numbers").val().split(',').length-1);
		}
	}
	else {
		var truncate_no = jQuery(obj).attr('mobile-no');
		if(document.frm_send_inquiry_sms && document.frm_send_inquiry_sms.sms_mobile_numbers) {
			var mobile_numbers = jQuery("#sms_mobile_numbers").val();
			jQuery("#total_mobile_number").text(jQuery("#sms_mobile_numbers").val().split(',').length-1);
			jQuery("#sms_mobile_numbers").val(mobile_numbers.replace(truncate_no,""));
		}
	}
	if(typeof updateWhatsAppSelectedCount === 'function'){
		updateWhatsAppSelectedCount();
	}
}