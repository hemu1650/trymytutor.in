// JavaScript Document
var base_url = "https://trymytutor.com";
function add_orgn_exprience() {

	

	dataString = $("#exp_orgn_tutor").serialize();

    var cur_tutor_id = $("#cur_tutor_id").val();



	$.ajax({

		type: "POST",

		url: base_url+"add_tutor_orgn_exp",

		data: dataString,

		success: function(data){

			if(parseInt(data) > 0) {

				$.ajax({

				type: "GET",

				url: "get_orgnexp_fromid",

				data: {tutor_id:cur_tutor_id,expr_id:parseInt(data)},

				success: function(data){

					$("#orgn_exp_list tr:last").after(data);

				}

			});

			

			}

		}

	});

    return false;  //stop the actual form post !important!

}



function delete_private_tutoring_item(id){

	if(confirm("Are you sure?")){

		$.ajax({

				type: "POST",

				url: base_url+"delete_privatutor_experience",

				data: {del_private_experience_id:id},

				success: function(data){

					$('#private_exp_'+id).remove();

					$().toastmessage('showSuccessToast', "Deleted successfully");

				}

			}); 

	} else {

		return false;

	}

}

	

function delete_organization_experience_item(del_id){

	if(confirm("Are you sure?")){

		$.ajax({

				type: "POST",

				url: base_url+"delete_tutor_orgnexp",

				data: {del_tutor_id:del_id},

				success: function(data){

					$('#orgn_exp_'+del_id).remove();

					$().toastmessage('showSuccessToast', "Deleted successfully");

				}

			});

	} else {

		return false;

	}

}



function delete_education_detail_item(id){

	if(confirm("Are you sure?")){

		$.ajax({

				type: "POST",

				url: base_url+"delete_education_detail",

				data: {del_id:id},

				success: function(data){

					$('#education_detail_'+id).remove();

					$().toastmessage('showSuccessToast', "Deleted successfully");

				}

			}); 

	} else {

		return false;

	}

}

function delete_achievement_item(id){

	if(confirm("Are you sure?")){

		$.ajax({

				type: "POST",

				url: base_url+"delete_achievement_detail",

				data: {del_id:id},

				success: function(data){

					$('#achievement_detail_'+id).remove();

					$().toastmessage('showSuccessToast', "Deleted successfully");

				}

			}); 

	} else {

		return false;

	}

}



function check_introduction_info(){

	var intro_string = $("#about_tutor").val();

	/* intro_string = intro_string.replace(/\d+/g, '');

	result_string = intro_string.replace(/\b(\w)+\@(\w)+\.(\w)+\b/g, "");

	$("#about_tutor").val(result_string);*/

	//if(result_string !=''){

	if(intro_string !=''){

		$("#frm_about_tutor").submit();

	} else if($("#frm_about_tutor").length > 1200){

		alert("");

	}

	else {

		alert("Please write introduction about yourself");

	}		

}

$(document).ready(function(){
	$("#home_searchbox").focus(function(){ $(this).css("color","#000"); }); // to make search box text color black
  	$("#home_searchbox").blur(function(){ if($(this).val() == "") $(this).css("color","#666666");  if($(this).val() == "Type Subject & Standard"){ $(this).css("color","#666666"); } });


	$(".dolorbox").hover(function()

	{

		$(this).children(".box2").css('height',170);

	});

	$("#by_email").on("click",function(){

		$("#forgot_email").show();

		$("#forgot_pass_mobile").hide();

	});

	$("#by_mobile").on("click",function(){

		$("#forgot_email").hide();

		$("#forgot_pass_mobile").show();

	});

	$(function() {

		$( "#tabs" ).tabs();

	});



	$(function() {

        $( "#tabsv" ).tabs().addClass( "ui-tabs-vertical ui-helper-clearfix vertical_payment_option");

        $( "#tabsv li" ).removeClass( "ui-corner-top" ).addClass( "ui-corner-left" );

    });



	$(".more_link").click(function(){

	 	$(this).closest('form').submit();

	});

	/* To get Inquiry box from call speecific time field*/ 

 	$("#sel_enquirybox_callme").change(function(){

        if($("#sel_enquirybox_callme").val() == 1){

            $("#txt_enquirybox_calltime").show();

        } else {

            $("#txt_enquirybox_calltime").hide();

        }

    });



    $("#frm_tutor_search").submit(function(){

    	if($("#home_searchbox").val() == "Type Subject Name & Standard"){

    		alert("Oops! you forgot to enter text for search. Please enter subject and standard name.");

    		return false;

    	}

    });

    

	$("#frm_update_profile" ).validate({

		rules: {

			full_name:{

				required: true

			},

			email:{

				required: true,

				email:true

			},

			sms_alert_no: {

				required: true,

				number: true,

				minlength:10,

				maxlength:10

			},

			alternate_mobile_no:{

				number: true,

				minlength:10

			},

			birthdate: {

				required:true

			},

			address_line1: {

				required:true	

			},

			city: {

				required:true

			},

			zip_code:{

				required:true,

				minlength:6,

				maxlength:6

			}

		},

		errorPlacement: function(){

            return false;

        },

        submitHandler: function () { 

			var profileinfo = $("#frm_update_profile").serialize();

			$.ajax({

				type: "POST",

				url: base_url+"update_tutor_profile",

				data: profileinfo,

				success: function(data){

					alert("You have successfully completed your profile!");

					$("#premium_membership_btn").click();

				}

			});

			return false;

		}

	});

	$("#external_sms_vefication" ).validate({

		rules: {

			ext_mobile_number:{

				required: true,

				number:true,

				minlength:10,

				maxlength:10

			},

			ext_verification_code:{

				required: true

			}

		}

	});



	$("#skill_category1,#skill_category2,#skill_category3,#skill_category4,#skill_category5,#skill_category6,#skill_category7,#skill_category8,#skill_category9,#skill_category10,#skill_category11,#skill_category12,#skill_category13,#skill_category14,#skill_category15,#skill_category16,#skill_category17,#skill_category18,#skill_category19,#skill_category20,#skill_category21,#skill_category22,#skill_category23,#skill_category24,#skill_category25,#skill_category26").click(function(){

		$('.div_toggle').next().hide("hide");

		$(this).next().toggle("blind");

	});

	$("#skill_subcategory1,#skill_subcategory2,#skill_subcategory3,#skill_subcategory4,#skill_subcategory5,#skill_subcategory6,#skill_subcategory7,#skill_subcategory8,#skill_subcategory9,#skill_subcategory10,#skill_subcategory11,#skill_subcategory12,#skill_subcategory13,#skill_subcategory14,#skill_subcategory15,#skill_subcategory16,#skill_subcategory17,#skill_subcategory18,#skill_subcategory19,#skill_subcategory20,#skill_subcategory21,#skill_subcategory22,#skill_subcategory23,#skill_subcategory24,#skill_subcategory25,#skill_subcategory26,#skill_subcategory27,#skill_subcategory28,#skill_subcategory29,#skill_subcategory30,#skill_subcategory31,#skill_subcategory32,#skill_subcategory33,#skill_subcategory34,#skill_subcategory35,#skill_subcategory36,#skill_subcategory37,#skill_subcategory38,#skill_subcategory39").click(function(){

		$('.div_subtoggle').next().hide("hide");

		$(this).next().toggle("blind");

	});

	$(".area_list_items").click(function(){

		$('.div_toggle').next().hide("hide");

		$(this).closest('div').next().toggle("blind");

	});



	/* To update skill of tutor */

	$( "#open_skill_popup" ).click(function(event) {

		 $( "#show_skill_subjects" ).show('blind');

		 $("#close_skill_popup").show();

		 $("#open_skill_popup").hide();

		 $("#skill_list").hide();

	});

	$( "#close_skill_popup" ).click(function(event) {

		 $("#show_skill_subjects" ).hide('blind');

		 $("#close_skill_popup").hide();

		 $("#open_skill_popup").show();

		 $("#skill_list").show();

	});



	$("#frm_skill_subject").submit(function(){

		$(".skill_save_loader").show();

		var skill_string = $("#frm_skill_subject").serialize();

		var val = [];

		var skill = ""

        $('.skill_checkbox:checked').each(function(i){

        	skill = $(this).next().val();

          val.push("<label class='selected_items'><img src='../images/ok.png'>"+skill+"</label>");

        });

		$.ajax({

			type: "POST",

			url: base_url+"update_skill_subjects",

			data: skill_string,

			success: function(data){

				$("#edit_skill_popup" ).dialog( "close" );

				if(val == ''){

					val = "<span>Please edit the subjects you prefer to teach.</span>";

				}

				$("#skill_list").html(val);

				$(".skill_save_loader").hide();

				$("#show_skill_subjects" ).hide('blind');

		 		$("#close_skill_popup").hide();

		 		$("#open_skill_popup").show();

		 		$("#skill_list").show();

		 		$("#additional_subject").val("");

		 		$().toastmessage('showSuccessToast', "Saved successfully");

			}

		});

		return false;

	});

	/* To update teaching areas of tutor */

	$( "#open_areas_popup_btn" ).click(function(event) {

		 $("#show_areas_list" ).show('blind');

		 $("#close_areas_popup_btn").show();

		 $("#open_areas_popup_btn").hide();

		 $("#area_list").parent("div").hide();

	});

	$( "#close_areas_popup_btn" ).click(function(event) {

		 $("#close_areas_popup_btn").hide();

		 $("#open_areas_popup_btn").show();

		 $("#show_areas_list" ).hide('blind');

		 $("#area_list").parent("div").show();

		 

	});



	$("#frm_teaching_areas").submit(function(){

		$(".area_save_loader").show();

		var area_string = $("#frm_teaching_areas").serialize();

		var val = [];

        $('.area_checkbox:checked').each(function(i){

         var area_detail = $(this).parent().text()+'<br>';

          val.push('<p style="margin-bottom:3px;" class="selected_items"><img src="../images/location-map.png">'+area_detail+'</p>');

        });

		$.ajax({

			type: "POST",

			url: base_url+"update_teaching_areas",

			data: area_string,

			success: function(data){

				if(val == ''){

					val = "<span>Please edit the area you prefer for private tutoring.</span>";

				}

				$("#area_list").html(val);

				$(".area_save_loader").hide();

				$("#show_areas_list" ).hide('blind');

				$("#area_list").parent("div").show();

				$("#close_areas_popup_btn").hide();

				$("#open_areas_popup_btn").show();

				$().toastmessage('showSuccessToast', "Saved successfully");

			}

		});

		return false;

	});



	/* To update introduction about tutor */

	//$("#introduction_note").html("Please let us know about your teaching Methods,Interest, Passion,Your Background.");

	$( "#open_introduction_note" ).click(function() {

	 	$("#open_intorduction_textarea" ).show("blind");

	 	$("#introduction_note").hide();

	 	$(this).hide();

	 	$( "#close_introduction_note").show();

	}); 

	$( "#close_introduction_note" ).click(function() {

	 	$("#open_intorduction_textarea" ).hide('blind');

	 	$(this).hide();

	 	$("#introduction_note").show();	 	

	 	$( "#open_introduction_note").show();

	});



	$("#frm_about_tutor").validate({

		errorElement: 'span',

		errorClass:'error_msg_abt_tutor',

		rules: {

			about_tutor:{

				required: true,

				maxlength:1200

			}

		},

		messages:{

			about_tutor:{

				required: "Please enter brief introduction about you.",

				maxlength:"Introduction note must not be more than 200 words"

			}

		},

		submitHandler: function () { 

			$(".intro_save_loader").show();

			var introduction = $("#frm_about_tutor").serialize();

			$.ajax({

				type: "POST",

				url: base_url+"update_tutor_introduction",

				data: introduction,

				success: function(data){

					var txtBox = $('#about_tutor').val();

					$("#introduction_note").html(txtBox);

					//$("#introduction_note").html(txtBox.replace(/\n/g,"<br />"));

					$(".intro_save_loader").hide();

					$("#introduction_note").show();

					$("#open_introduction_note").show();

					$("#open_intorduction_textarea").hide("blind");

					$("#close_introduction_note").hide();

					$().toastmessage('showSuccessToast', "Saved successfully");

				}

			});

			return false;

		}

	});



	/* To update experience summary about tutor*/ 

	$( "#open_experience_summary_btn" ).click(function(event) {

		$("#show_experience_summary_fields").show("blind");

		$("#close_experience_summary_btn").show();

		$("#open_experience_summary_btn").hide();

		$("#experience_summary_view").hide();

	});

	$( "#close_experience_summary_btn" ).click(function(event) {

		$("#show_experience_summary_fields").hide("blind");

		$("#close_experience_summary_btn").hide();

		$("#open_experience_summary_btn").show();

		$("#experience_summary_view").show("blind");

	});



	$("#frm_experience_summary" ).validate({

		rules: {

			sel_teaching_since:{

				required: true

			},

			txt_student_taught: {

				required: true,

				number:true,

				maxlength:5

			},

			txt_hourly_rate: {

				required:true,

				number:true,

				maxlength:5

			},

			txt_english_speak: {

				required:true	

			}

		},

		errorPlacement: function(){

            return false;

        },

		submitHandler: function () { 

				$(".save_exp_summary").show();

				var experience_summary = $("#frm_experience_summary").serialize();

				$.ajax({

					type: "POST",

					url: base_url+"update_experience_summary",

					data: experience_summary,

					success: function(data){

						$(".save_exp_summary").hide();

						$("#disp_teaching_since").html("<img src='../images/ok.png'>Teaching Since <b>"+$("#sel_teaching_since").val()+"</b>");

						$("#disp_student_taught").html("<img src='../images/ok.png'><b>"+$("#txt_student_taught").val()+"</b> Students taught");

						$("#disp_hourly_rate").html("<img src='../images/ok.png'>Hourly rate is <b>"+$("#txt_hourly_rate").val()+"</b>");

						$("#disp_english_speaking").html("<img src='../images/ok.png'><b>"+$("#txt_english_speak").val()+"</b> fluency in english");

						$("#show_experience_summary_fields").hide("blind");

						$("#close_experience_summary_btn").hide();

						$("#open_experience_summary_btn").show();

						$("#experience_summary_view").show();

						$().toastmessage('showSuccessToast', "Saved successfully");

					}

				});

				return false;

		}

	});



	/* To add/Update experience in private tutoring */ 

	$("#frm_private_tutor_experience" ).validate({

		rules: {

			txt_subjects_taught:{

				required: true

			},

			txt_private_tutor_school: {

				required:true

			}

		},

		errorPlacement: function(){

            return false;

        },

		submitHandler: function () { 

			var private_tutor_experience = $("#frm_private_tutor_experience").serialize();

			$(".save_exp_private").show();

			$.ajax({

				type: "POST",

				url: base_url+"add_update_private_tutor_experience",

				data: private_tutor_experience,

				success: function(data){

					$(".save_exp_private").hide();

					var subjects_taught = $('#txt_subjects_taught').val();

					var remarks = $('#txt_private_tutor_remarks').val();

					if(remarks == "(Optional)"){

						remarks = " ";

					}

					var school = $('#txt_private_tutor_school').val();

					$('<div class="div_list" id="private_exp_'+data+'"><span style="width:35%;text-align:center;">'+subjects_taught+'</span><span style="width:33%;text-align:center;">'+school+'</span><span style="width:15%;text-align:center;" >'+remarks+'</span><button class="icon_button" onclick="delete_private_tutoring_item('+data+');"><img src="../images/cancel.png"></button></div>').insertBefore('#div_private_tutor_last_item');

					$('#txt_subjects_taught').val('');

					$('#txt_private_tutor_remarks').val();

					$('#txt_private_tutor_school').val('');

					$().toastmessage('showSuccessToast', "Saved successfully");

				}

			});

			return false;

		}

	});

	

	/* Function to add organization experience */

	$("#frm_organization_experience" ).validate({

		rules: {

			txt_school_university:{

				required: true

			},

			txt_designation: {

				required: true

			}

		},

		errorPlacement: function(){

            return false;

        },

		submitHandler: function () { 

			var organization_experience = $("#frm_organization_experience").serialize();

			$(".save_exp_orgn").show();

			$.ajax({

				type: "POST",

				url: base_url+"add_tutor_orgn_exp",

				data: organization_experience,

				success: function(data){

					$(".save_exp_orgn").hide();

					var school_uni = $("#txt_school_university").val();

					var designation = $("#txt_designation").val();

					$('<div class="div_list" id="orgn_exp_'+data+'"><span style="width:390px;text-align:center;">'+school_uni+'</span><span style="width:400px;text-align:center;" >'+designation+'</span><button class="icon_button" onclick="delete_organization_experience_item('+data+');"><img src="../images/cancel.png"></button></div>').insertBefore('#div_orgnexperience_last_item');

					$("#txt_school_university").val('');

					$("#txt_designation").val('');

					$().toastmessage('showSuccessToast', "Saved successfully");

				}

			});

			return false;

		}

	});

	

	/* Function to add Education Detail */

	$("#frm_education_background" ).validate({

		rules: {

			sel_degree:{

				required: true

			},

			txt_specialization: {

				required: true

			},

			txt_completed_from: {

				required:true

			},

			sel_passout_year: {

				required:true

			}

		},

		errorPlacement: function(){

            return false;

        },

		submitHandler: function () { 

			var education_detail = $("#frm_education_background").serialize();

			$(".edu_back_loader").show();

			$.ajax({

				type: "POST",

				url: base_url+"add_education_background",

				data: education_detail,

				success: function(data){

					$(".edu_back_loader").hide();

					var degree = $("#sel_degree").val();

					var specialization = $("#txt_specialization").val();

					var completed_from = $("#txt_completed_from").val();

					var passout_year = $("#sel_passout_year").val();

					if(passout_year == 1){

						passout_year="Persuing";

					}

					$('<div class="div_list" id="education_detail_'+data+'"><span style="width:150px;text-align:center;">'+degree+'</span><span style="width:180px;text-align:center;" >'+specialization+'</span><span style="width:290px;text-align:center;">'+completed_from+'</span><span style="width:100px;text-align:center;">'+passout_year+'</span><button class="icon_button" onclick="delete_education_detail_item('+data+');"><img src="../images/cancel.png"></button></div>').insertBefore('#div_educationdetail_last_item');

					$("#sel_degree").val('');

					$("#txt_specialization").val('');

					$("#txt_completed_from").val('');

					$("#sel_passout_year").val('');

					$().toastmessage('showSuccessToast', "Saved successfully");

				}

			});

			return false;

		}

	});

	$("#frm_achievements" ).validate({

		rules: {

			txt_achievement_name:{

				required: true

			},

			txt_achievement_score: {

				required: true

			}

		},

		errorPlacement: function(){

            return false;

        },

		submitHandler: function () { 

			var achievement_detail = $("#frm_achievements").serialize();

			$(".edu_back_loader").show();

			$.ajax({

				type: "POST",

				url: base_url+"add_tutor_achievements",

				data: achievement_detail,

				success: function(data){

					$(".edu_back_loader").hide();

					var achievement_name = $("#txt_achievement_name").val();

					var achievement_score = $("#txt_achievement_score").val();

					var achievement_measure = $("#sel_achievement_measure").val();

					$('<div class="div_list" id="achievement_detail_'+data+'"><span style="width:500px;text-align:center;">'+achievement_name+'</span><span style="width:130px;text-align:center;">'+achievement_measure+'</span><span style="width:120px;text-align:center;" >'+achievement_score+'</span><button class="icon_button" onclick="delete_achievement_item('+data+');"><img src="../images/cancel.png"></button></div>').insertBefore('#div_achievements_last_item');

					$("#txt_achievement_name").val('');

					$("#txt_achievement_score").val('');

					$("#sel_achievement_measure").val('');

					$().toastmessage('showSuccessToast', "Saved successfully");

				}

			});

			return false;

		}

	});

	/* Function for premium membership Start*/

		$( "#premium_membership_popup" ).dialog({

		open: function() { $(".ui-dialog-titlebar-close").show(); },

		autoOpen: false,

		modal:true,

		width: 850,

		height:660,

		closeOnEscape: true,

    	beforeclose: function (event, ui) { return false; },

    	dialogClass: "noclose"

	}).dialog("widget")

      .next(".ui-widget-overlay")

      .css("background", "#000000");

	

	$( "#premium_membership_btn" ).click(function(event) {

		event.preventDefault();

		$( "#premium_membership_popup" ).dialog( "open" );

	});

	/* Function for premium membership end */ 

	/* function to upload an image */
	jQuery( "#upload_profile_picture" ).dialog({

		open: function() { $(".ui-dialog-titlebar-close").show(); },

		autoOpen: false,

		modal:true,

		width: 850,

		height:460,

		closeOnEscape: true,

    	beforeclose: function (event, ui) { return false; },

    	dialogClass: "noclose"

	}).dialog("widget")
      .next(".ui-widget-overlay")
      .css("background", "#000000");

	$( "#upload_profile_pic_btn" ).click(function(event) {
		event.preventDefault();
		$("#status").html("<div></div>");
		$("#profile_pic_upload_form").show();
		$('#resetform').click();
		jQuery( "#upload_profile_picture" ).dialog( "open" );
	});

	/* Send Enquiry form start*/

	$( "#send_inquiry_popup" ).dialog({

	    autoOpen: false,

	    modal:true,

	    width: 700,

	    maxHeight:500,

	    height:'auto',

	    closeOnEscape: false,

	    beforeclose: function (event, ui) { return false; },

	    dialogClass: "noclose"

	}).dialog("widget")

	  .next(".ui-widget-overlay")

	  .css("background","#fff");



	$(".ui-dialog-titlebar").hide();



	$( "#send_inquiry_btn" ).click(function(event) {

	    event.preventDefault();

	    $( "#send_inquiry_popup" ).dialog( "open" );

	});

	/* For hire tutor button on search page */ 

	$( ".send_us_inquiry_btn").live("click",function(event) {


        jQuery.tutor_profile = {

            link: $(this).attr("value")

        };

        event.preventDefault();

        $("#send_inquiry_popup").dialog( "open" );

    });

     $("#frm_send_inquiry_hire_tutor" ).validate({

        rules: {

            txt_enquirybox_name:{

                required: true

            },

            txt_enquirybox_mobile: {

                required: true,

                number: true,

                minlength:10,

                maxlength:10

            },

            txt_enquirybox_subjects: {

                required:true

            },

            txt_enquirybox_location: {

                required:true   

            },

            sel_enquirybox_callme: {

                required:true   

            }

        },

        submitHandler: function () { 

            if($("#hd_tutorprofile_link").val() != ''){

                $("#hd_tutorprofile_link").val($.tutor_profile.link);

            }

            var inquiry_data = $("#frm_send_inquiry_hire_tutor").serialize();

            $(".edu_back_loader").show();
            $(".popup_button").attr("disabled","disabled");
            $.ajax({

                type: "POST",

                url: base_url+"profile/send_inquiry_mail",

                data: inquiry_data,

                success: function(data){

                    $("#send_inquiry_popup" ).dialog( "close" );

                    $(".edu_back_loader").hide();

                    $("#txt_enquirybox_name").val("");

                    $("#txt_enquirybox_mobile").val("");

                    $("#txt_enquirybox_subjects").val("");

                    $("#txt_enquirybox_email").val("");

                    $("#txt_enquirybox_location").val("");
                    alert("We received your inquiry. we will get back to you soon.");

                }

            });

            return false;

        }

    });

    /* End */



	$("#frm_send_inquiry" ).validate({

        rules: {

            txt_enquirybox_name:{

                required: true

            },

            txt_enquirybox_mobile: {

                required: true,

                number: true,

                minlength:10,

                maxlength:10

            },

            txt_enquirybox_subjects: {

                required:true

            },

            txt_enquirybox_location: {

                required:true   

            },

            sel_enquirybox_callme: {

                required:true   

            }

        },

        submitHandler: function () { 

            var inquiry_data = $("#frm_send_inquiry").serialize();

            $(".edu_back_loader").show();

            $.ajax({

                type: "POST",

                url: "https://trymytutor.com/profile/send_inquiry_mail",

                data: inquiry_data,

                success: function(data){

                    $("#send_inquiry_popup" ).dialog( "close" );

                    $(".edu_back_loader").hide();

                    $("#txt_enquirybox_name").val("");

                    $("#txt_enquirybox_mobile").val("");

                    $("#txt_enquirybox_subjects").val("");

                    $("#txt_enquirybox_email").val("");

                    $("#txt_enquirybox_location").val("");

                }

            });

            return false;

        }

    });



	/* Code for inquiry form on search page*/

	$("#frm_search_send_inquiry" ).validate({

		rules: {

			txt_enquirybox_name:{

				required: true

			},

			txt_enquirybox_mobile: {

				required: true,

				number: true,

				minlength:10,

				maxlength:10

			},

			txt_enquirybox_subjects: {

				required:true

			},

			txt_enquirybox_location: {

				required:true	

			},

			sel_enquirybox_callme: {

				required:true	

			}

		},

		submitHandler: function () { 

				var inquiry_data = $("#frm_search_send_inquiry").serialize();

				$(".edu_back_loader").show();

				$.ajax({

					type: "POST",

					url: base_url+"profile/send_inquiry_mail",

					data: inquiry_data,

					success: function(data){

						$("#inquiry_form_part2").show();

						$("#frm_search_send_inquiry").hide();

						$(".edu_back_loader").hide();

						

					}

				});

				return false;

		}

	});

 

	/* Enquiry form end*/ 

	$('#btn_teaching_skills').click(function(){

		 tab_working('tab_tutor','dash_tutor_teaching_skills','bt_tab_tutor','btn_teaching_skills');

	});	

		

	$('#btn_experience').click(function(){

		 tab_working('tab_tutor','dash_tutor_experience','bt_tab_tutor','btn_experience');

	});	

	

	$('#btn_education').click(function(){

		 tab_working('tab_tutor','dash_tutor_education','bt_tab_tutor','btn_education');

	});	

	

	$('#btn_profile').click(function(){

		  tab_working('tab_tutor','dash_tutor_profile','bt_tab_tutor','btn_profile');

	});			



	/****** To Add experience with ajax ***/

	$("#exp_orgn_tutor").validate({

		rules: {

			orgn_school: "required", 

			orgn_desgination: "required",

			orgn_start_year: "required",

			orgn_end_year: "required"

		},

		messages: {

			orgn_school: "Please provide organization name",

			orgn_desgination: "Please provide your designation",

			orgn_start_year: "Please provide the start year of the organization",

			orgn_end_year: "Please provide ened year in the organization"

		},

		 submitHandler: function(form) {

                add_orgn_exprience();

        }

	});

	$(function() {

		$( "#txt_enquirybox_calltime" ).datetimepicker({ dateFormat: 'dd-mm-yy', timeFormat: 'hh:mm' });

	});

	$(function() {

		$( "#birthdate" ).datepicker({ dateFormat: 'dd-mm-yy', changeMonth: true,changeYear: true,yearRange: "-70:-16"});

	});



	var $tabs = $('#tabs').tabs();

	$(".zone_text").click(function(event){

		 $(this).toggleClass('selected');

	    if (event.target.type !== 'checkbox') {

	      $(':checkbox', this).trigger('click');

	    }

	});

	// $(function() {

	// 	var du = 3000;

	// 	$( document ).tooltip({

	//       position: {

	//       	my: "center bottom-5",

 //        	at: "center top",	     

 //        	},

 //        	track: true,

	//         open: function (event, ui) {

	//             setTimeout(function () {

	//                 $(ui.tooltip).hide();

	//             }, du);

	//         }

	//     }); 

 //    });

	

	$("#frm_reset_password").validate({

		rules:{

			txt_old_password : {

				required : true

			},

			txt_new_password : {

				required : true,

				minlength : 6	

			},

			txt_re_enter_new_password : {

				required :true,

				equalTo : "#txt_new_password"

			}

		},

		messages : {

			txt_old_password : {

				required : "Please enter current password"

			},

			txt_new_password : {

				required : "Please enter new password.",

				minlength : "Password must contain 6 character."	

			},

			txt_re_enter_new_password : {

				required :"Please re-enter new password",

				equalTo : "You must enter the same password twice in order to confirm it."

			}

		}

	});



    $(".check_all").on("click.chkAll", function( event ){

    	$(this).parents('.skill_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);

    });

    $(".skill_checkbox").click(function(){

    	$(".check_all").prop('checked',false);

    });



    $(".check_all").on("click.chkAll", function( event ){

    	$(this).parents('.areas_list_items:eq(0)').find(':checkbox').prop('checked', this.checked);

    });

    $(".area_checkbox").click(function(){

    	$(".check_all").prop('checked',false);

    });





    

});



/* For the tabs working in dashboard */ 

function tab_working(hide_all,show_selected,inactive_all,active_selected){

	$('.'+hide_all).hide();							 

	$('#'+show_selected).show();

	$('a').removeClass("active");

	$('#'+active_selected).addClass("active");

}



/********* Searchbox Autocomplete **********/

 $(function() {

var availableClass = ['All Subjects for Preparatory',

'All Subjects For KG (Kindergarten)',

'All Subjects For Class I',

'All Subjects For Class II',

'All Subjects For Class III',

'All Subjects For Class IV',

'All Subjects For Class V',

'All Subjects For Class VI',

'All Subjects For Class VII',

'All Subjects For Class VIII',

'All Subjects For Class IX',

'All Subjects For Class X',

'Science upto Class V',

'Science for Class VI',

'Science for Class VII',

'Science for Class VIII',

'Science for Class IX',

'Science for Class X',

'Social Studies upto Class V',

'Social Studies for Class VI',

'Social Studies for Class VII',

'Social Studies for Class VIII',

'Social Studies for Class IX',

'Social Studies for Class X',

'Maths Upto Class III',

'Maths for Class IV',

'Maths for Class V',

'Maths for Class VI',

'Maths for Class VII',

'Maths for Class VIII',

'Maths for Class IX',

'Maths for Class X',

'Maths for Class XI',

'Maths for Class XII',

'Maths for Graduation',

'Maths for Post Graduation',

'Quantitative Maths',

'Maths for CAT',

'Maths for Actuarial Science',

'Business Maths',

'Statistics',

'Reasoning',

'Maths for IIT',

'Maths for BBA Entrance Exam',

'Data Interpretation',

'Maths for Bank Exam',

'Maths for Actuarial Science',

'Maths for SSC',

'Maths for Engineering Entrance Exam',

'Mathematical Physics for BSc and Btech',

'Maths for Engineering Students',

'Biology Upto Class VIII',

'Biology for Class IX',

'Biology for Class X',

'Biology for Class XI',

'Biology for Class XII',

'Biology for  Medical Entrance Exam',

'Biology for PMT',

'Botany',

'Zoology',

'Ecology',

'Genetics',

'Informatics',

'Microbiology',

'Physiology',

'Life Science',

'Evolution',

'Molecular Biology',

'Biotechnology',

'Recombinant DNA Technology',

'Immunology',

'Animal Physiology',

'Plant Physiology',

'Cell Biology',

'Physics upto Class VIII',

'Physics For Class IX',

'Physics for Class X',

'Physics for Class XI',

'Physics For Class XII',

'Physics For Graduation',

'Physics For Post Graduation',

'Physics for IIT',

'Physics for PMT',

'Physics for Engineering Entrance Exam',

'Physics for Medical Entrance Exam',

'Chemistry Upto Class VIII',

'Chemistry for Class IX',

'Chemistry for Class X',

'Chemistry for Class XI',

'Chemistry for Class XII',

'Chemistry For Graduation',

'Chemistry For Post Graduation',

'Chemistry for IIT',

'Chemistry for PMT',

'Chemistry for Medical Entrance Exam',

'Chemistry for Engineering Entrance Exam',

'Organic Chemistry',

'Physical Chemistry',

'Inorganic Chemistry',

'Bio Chemistry',

'Environmental Science',

'English upto Class V',

'English for Class VI to VIII',

'English for Class IX & X',

'English Speaking',

'English for Science Students(Delhi University)',

'English for Graduation',

'English for Post Graduation',

'Creative writing',

'Cursive Writing',

'Hindi upto Class V',

'Hindi for Class VI to VIII',

'Hindi for Class IX & X',

'Hindi Speaking',

'Hindi for Graduation',

'Hindi for Post Graduation',

'Hindi for UPSC exams',

'Arabic(Urdu) Language',

'French Language',

'Italian Language',

'Portuguese Language',

'Greek Language',

'Chinese Language',

'German Language',

'Russian Language',

'Punjabi Language',

'Sanskrit Language',

'Bengali Language',

'Spanish Language',

'Korean Language',

'Japanese Language',

'Turkish Language',

'Chinese Language',

'Mechanics',

'Thermodynamics',

'Quantum Mechanics',

'Optics',

'Electronics',

'Solid State Physics',

'Electronic Devices',

'Analog Electronics',

'Digital Electronics',

'Signals and Systems',

'Electromagnetic Theory',

'Circuit Analysis',

'Analog and Digital Communication',

'Astrophysics',

'Nanotechnology',

'Environmental Engineering',

'Mechatronics',

'Draftsman',

'Animation',

'Aircraft Maintenance',

'Textile Engineering',

'Automotive',

'Electronic Measurements & Instrumentation',

'Network Theory',

'Power System',

'Fluid Mechanics',

'Solid mechanics',

'Control System',

'VLSI-Very Large Scale Integrated System Design',

'HVDC-High-voltage direct current',

'transmission',

'Robotics & Automation',

'AutoCad',

'Remote Sensing',

'Electrical Machines',

'SOM-Strength of Material',

'Production',

'Waves and Oscillation',

'Digital Signals and Processing',

'Computer Basic',

'Computer Networks',

'Computer Graphics',

'Information Practices for Class XI',

'Information Practices for Class XII',

'Multimedia for Class XI',

'Multimedia for Class XII',

'MS Office',

'Internet',

'Core Java',

'Advance Java',

'C++',

'MySQL',

'asp.Net',

'ado.Net',

'CSS',

'Oracle',

'Fortran',

'PHP',

'Html',

'Artificial Intelligence',

'Data Structure',

'AutoCAD',

'Digital Signal Analysis',

'Ubuntu',

'DBMS',

'Coral Draw',

'Parallel Computing',

'Networking',

'Microprocessor',

'Animation',

'Linux',

'Photoshop',

'Web Designing',

'Graphic Designing',

'Android Developing',

'iphone Programming',

'iphone App Development',

'Tally',

'Information Technology(IT)',

'Operating System',

'Data Mining',

'Internet Security',

'Software Engineering',

'Artificial Inteligence',

'OOP-Object Oriented Programming',

'Ecommerce',

'Automata theory and Compiler Design',

'CCNA(Cisco Certified Network Associate)',

'Environmental Studies(EVS) upto Class VIII',

'Environmental Studies(EVS) for Class IX & X',

'Environmental Studies(EVS) for Class XI & XII',

'Home Science upto VIII',

'Home Science For Class IX & X',

'Home Science for Class XI & XII',

'History for class XI & XII',

'Psychology for class XI & XII',

'Sociology for class XI & XII',

'Geography for class XI & XII',

'Philosophy for class XI & XII',

'Political Science for class XI & XII',

'Mass Communication for Class XI & XII',

'World History',

'Indian History',

'European History',

'History for Graduation',

'Psychology for Graduation',

'Sociology for Graduation',

'Geography for Graduation',

'Philosophy for Graduation',

'Mass Communication for Graduation',

'Political Science for Graduation',

'Anthropology',

'Physical Education',

'Education',

'Human Rights',

'Public Administration',

'GMAT(Graduate Management Admission Test)',

'GRE(Graduate Record Examinations)',

'SAT(Scholastic Assessment Test)',

'Service Selection Boards(SSB)',

'MBA Entrance',

'MCA Entrance',

'National Institute of Design(NID)',

'NET',

'CSAT',

'Current Affairs',

'IELTS(International English Language Testing System)',

'TOEFEL(Test Of English as a Foreign Language)',

'General Knowledge',

'Bank Exam',

'NDA(National Defence Exams)',

'Civil Services',

'CLAT',

'B.Ed',

'NIFT',

'SSC',

'Maths for NTSE',

'Maths for ASSET',

'NATA',

'CDS',

'Maths for Olympiad',

'Economics for IX CBSE or ICSE',

'Economics for X CBSE or ICSE',

'Economics for XI CBSE or ICSE',

'Economics for XII CBSE or ICSE',

'Economics for IX IB or IGCSE',

'Economics for X IB or IGCSE',

'Economics for XI IB or IGCSE',

'Economics for XII IB or IGCSE',

'Economics for Graduation',

'Economics for Post Graduation',

'Economics for B.Com(P)',

'Economics for B.Com(H)',

'Economics for BA(Economics Honors)',

'Economics for MA(Economics)',

'Construction Economics',

'Corporate Finance',

'Equity Investment',

'Managerial Accounting or Management Accounting',

'Financial Reporting and Analysis',

'International Finance',

'Accounts for IX',

'Accounts for X',

'Accounts for XI',

'Accounts for XII',

'Accounts for graduation',

'Accounts for B.Com(P)',

'Accounts for B.Com(H)',

'Accounts for post graduations',

'Managerial Accounting',

'Financial Accounting',

'Cost Accounting',

'Forensic Accounting',

'Fund Accounting',

'Tax Accounting',

'Corporate Accounting',

'Auditing',

'Balance Sheet',

'Financial Reporting and Analysis',

'Financial Management',

'Portfolio Management',

'Production & Operation Management',

'Principle of Management',

'Strategic Management',

'Principles of Banking',

'Principles of Finance',

'Business Studies for IX',

'Business Studies for X',

'Business Studies for XI',

'Business Studies for XII',

'Development Communication',

'Industrial Management',

'Operation Management',

'Technology Management',

'International Business ',

'Business administration',

'Corporate Training',

'Development Studies',

'Entrepreneurship',

'Taxation',

'Direct Tax',

'Indirect Tax',

'Income Tax',

'Corporate Law',

'Business Law',

'Company Law',

'Law',

'Law Tort',

'Legal Methods',

'Criminal Law ( CRPC )',

'CA(Chartered Accountants)',

'ICWAI(Institute of Cost and Works Accountants of India)',

'Chartered Institute of Management Accountants (CIMA)',

'CPC',

'CPT(Common Proficiency Test)',

'IPCC(Integrated Professional Competence Course Examination)',

'CS(Company Secretary)',

'CFA(Chartered Financial Analyst)',

'Consumer Behavior',

'Organizational Behaviour',

'Human Resource',

'Investment Banking',

'Human Resource',

'Security Analysis',

'Business Communication',

'Business Ethics',

'International Relation',

'Marketing',

'Service Marketing',

'Sales and Distribution',

'Guitar',

'Opera',

'Bharatanatyam',

'Drum',

'Saxophone',

'Kathak',

'Harmonium',

'Piano',

'Mohiniyattam',

'Veena',

'Flute',

'Bhangra',

'Violin',

'Tabla',

'Dandiya',

'Keyboard',

'Sitar',

'Ballroom Dance',

'Belly dance',

'Jazz',

'Salsa',

'Hip hop dance',

'Robot dance',

'Free Style Dance',

'Ramayan',

'Ved',

'Chanakya Niti',

'Mahabharat',

'Purana',

'Upnishad',

'Geeta',

'Astro',

'Kuran',

'Bible',

'Nanny For Kids',

'Art & Craft',

'Chess',

'Cards',

'Tycondo/Taekwondo',

'Gym Trainer',

'Marshal Art',

'Yoga',

'Drawing',

'Painting',

'Carom',

'Karate',

'Sketching',

'Journalism',

'Personality Development',

'Tourism',

'Cooking',

'Abacus',

'Mental Retardation',

'Film Production',

'Interior Designing',

'Fashion Designing',

'Mnemonics',
'Mathematical Studies SL for IB',
'Maths SL(Standard Level) for IB',
'Maths HL(Higher Level) for IB',
'Maths Core for IGCSE',
'Maths Extended for IGCSE',
'Maths for SAT',
'Maths for JEE Advance',
'Maths for JEE Mains',
'English for SAT',
'English for GMAT',
'Piping Engineering',
'Mac Operating',
'Design And Analysis of Algorithm',
'Civics',
'Home Science For Graduation',
'Environmental Studies(EVS)',
'Photography',
'Acting',
'Magic',
'English for Class XI & XII',
'English for Class IX & X ICSE',
'English for Class XI & XII ICSE',
'Aryabhatta',
'Groom Training',
'Bride Training',
'Fitness Trainer',
'Labour Law',
'Industrial Law',
'Organizational Development',
'Organisational Behavior',
'Payroll Training',
'Compensation & Benefits',
'Soft Skills',
'Negotiation',
'Body Language',
'Team Building',
'Leadership',
'Public Speaking',
'Written Communication',
'Interview Technique',
'Personality Development',
'Employee Relation',
'Ruby On Rail',
'Neural Networks',
'Word Art',
'2D Max',
'Scratch',
'Tux Paint',
'Managerial  Economics',
'Fundamental Of Investment',
'Finance for Class XI & XII',
'Topography',
'English for ACT',
'Calligraphy',
'Story Teller',
'Prep Talk'
];

	var $elem = $( "#home_searchbox" ).autocomplete({

		source: function(request, response) {

	        var results = $.ui.autocomplete.filter(availableClass, request.term);
	        if(results.length > 0){
	        var new_array =['<b>----- Select subject from below -----</b>'];
	        results = new_array.concat(results);
	    	}
	        response(results.slice(0, 15));

	    },

        minLength:1

	}),elemAutocomplete = $elem.data("ui-autocomplete") || $elem.data("autocomplete");

	$( "#txt_subjects_taught" ).autocomplete({

		source: function(request, response) {

	        var results = $.ui.autocomplete.filter(availableClass, request.term);

	        response(results.slice(0, 15));

	    },

        minLength:1

	});



	if (elemAutocomplete) {

	    elemAutocomplete._renderItem = function (ul, item) {

	        var newText = String(item.value).replace(

	                new RegExp(this.term, "gi"),

	                "<span class='ui-state-highlight'><b>$&</b></span>");



	        return $("<li></li>")

	            .data("item.autocomplete", item)

	            .append("<a>" + newText + "</a>")

	            .appendTo(ul);

	    };

	}



var availableschool = ['Adarsh Public School',

'Air Force Bal Bharati School',

'Air Force Golden Jubilee Institute',

'The Air Force School (Subroto Park)',

'American Embassy School',

'Amity International School',

'Amity International- Noida',

'Andhra Education Society Sr. Sec School',

'Anglo Arabic Senior Secondary School',

'The Frank Anthony Public School, New Delhi',

'Apeejay School, Pitampura, Delhi',

'Apeejay School, Saket',

'Apeejay School, Sheikh Sarai',

'Army Public School, Delhi Cantt',

'Army Public School, Dhaula Kuan',

'Army Public School, Shankar Vihar',

'Army School, Delhi Cantt',

'Bal Bharati Public School',

'Bal Bhavan International School',

'Balwant Rai Mehta Vidya Bhawan',

'The Banyan Tree School',

'Bharatiya Vidya Bhavan\'s Mehta Vidyalaya',

'Bharti Public School',

'Bhatnagar International School',

'Bluebells School',

'The British School, New Delhi',

'Bishop Cotton School,Shimla',

'Boarding School of Uttrakhand',

'Boarding School of Himachal',

'Blind School, RK Puram',

'Cambridge School Srinivaspuri',

'Columbia Foundation School',

'Convent of Jesus and Mary (Delhi)',

'Darbari Lal DAV Model School',

'Delhi Public School Rohini',

'Delhi Public School Society',

'Delhi Public School, Mathura Road',

'Delhi Public School, R. K. Puram',

'Delhi Public School, Vasant Kunj',

'Don Bosco School,Alaknanda'];

 	$("#txt_private_tutor_school").autocomplete({

		source: function(request, response) {

	        var results = $.ui.autocomplete.filter(availableschool, request.term);

	        response(results.slice(0, 15));

	    },

        minLength:1

	});



});


$( document ).ready( function()
{
	var inquiry_url = window.location;
	if(inquiry_url == "https://trymytutor.com/search?inquiry"){ 
		$(".send_us_inquiry_btn").click();	
	}
	
});


/* Tool tip JS */
$( document ).ready( function()

{


    var targets = $( '[rel~=tooltip]' ),

        target  = false,

        tooltip = false,

        title   = false;

 

    targets.bind( 'mouseenter', function()

    {

        target  = $( this );

        tip     = target.attr( 'title' );

        tooltip = $( '<div id="tooltip"></div>' );

 

        if( !tip || tip == '' )

            return false;

 

        target.removeAttr( 'title' );

        tooltip.css( 'opacity', 0 )

               .html( tip )

               .appendTo( 'body' );

 

        var init_tooltip = function()

        {

            if( $( window ).width() < tooltip.outerWidth() * 1.5 )

                tooltip.css( 'max-width', $( window ).width() / 2 );

            else

                tooltip.css( 'max-width', 340 );

 

            var pos_left = target.offset().left + ( target.outerWidth() / 2 ) - ( tooltip.outerWidth() / 2 ),

                pos_top  = target.offset().top - tooltip.outerHeight() - 20;

 

            if( pos_left < 0 )

            {

                pos_left = target.offset().left + target.outerWidth() / 2 - 20;

                tooltip.addClass( 'left' );

            }

            else

                tooltip.removeClass( 'left' );

 

            if( pos_left + tooltip.outerWidth() > $( window ).width() )

            {

                pos_left = target.offset().left - tooltip.outerWidth() + target.outerWidth() / 2 + 20;

                tooltip.addClass( 'right' );

            }

            else

                tooltip.removeClass( 'right' );

 

            if( pos_top < 0 )

            {

                var pos_top  = target.offset().top + target.outerHeight();

                tooltip.addClass( 'top' );

            }

            else

                tooltip.removeClass( 'top' );

 

            tooltip.css( { left: pos_left, top: pos_top } )

                   .animate( { top: '+=10', opacity: 1 }, 50 );

        };

 

        init_tooltip();

        $( window ).resize( init_tooltip );

 

        var remove_tooltip = function()

        {

            tooltip.animate( { top: '-=10', opacity: 0 }, 50, function()

            {

                $( this ).remove();

            });

 

            target.attr( 'title', tip );

        };

 

        target.bind( 'mouseleave', remove_tooltip );

        tooltip.bind( 'click', remove_tooltip );

    });

});


function resend_verification_code(identity){
	$.ajax({

		type: "POST",

		url: base_url+"resend_verification_code",

		data: {identity :identity},

		success: function(data){
			if(data=="success"){
				$("#resent_message").html('<span style="color:green;">&nbsp;Verification code sent successfully </span>');
			} else {
				$("#resent_message").html('<span style="color:red;">&nbsp;You have reached maximum limit to send verification code.</span>');
			}
				$("#resent_message").show();
				setTimeout(function() {
      				$("#resent_message").hide();
				}, 6000);
		}

	});
}


