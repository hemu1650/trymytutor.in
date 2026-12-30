(function($){
	//define the new for the plugin ans how to call it	
	$.fn.contactable = function(options) {
		//set default options  
		var defaults = {
			name: 'Name',
			email: 'Email',
			message : 'Message',
			subject : 'A contactable message',
			recievedMsg : "Thank you for submitting a request to us. We will get back to you soon!",
			notRecievedMsg : 'Sorry but your message could not be sent, try again later',
			disclaimer: 'Please feel free to get in touch, we value your feedback',
			hideOnSubmit: true
		};

		//call in the default otions
		var options = $.extend(defaults, options);
		//act upon the element that is passed into the design 
        
		return this.each(function(options) {
			//construct the form
			$(this).html('<div id="contactable" class="view_detail_btn">Quick Inquiry!</div><form id="contactForm" method="post" action="profile/send_inquiry"><div id="loading"></div><div id="callback"></div><div class="holder"><p><label style="font-size:16px;">Quick Inquiry!</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style=\'cursor:pointer;\' onclick=\'$("div#contactable").show();$("div#contactable").click();\'> X close </span></<p><br /><br /><input id="txt_enquirybox_name" placeholder="Your name" class="contact" name="txt_enquirybox_name" /></p><input id="txt_enquirybox_mobile" placeholder="Your mobile number" class="contact" name="txt_enquirybox_mobile" /></p><textarea id="txt_enquirybox_subjects" placeholder="Your learning Requirement" name="txt_enquirybox_subjects" class="comment" rows="2" cols="30" ></textarea></p><p><input type="text" class="contact" name="txt_enquirybox_location" id="txt_enquirybox_location" placeholder="Teaching location"></p><p><input class="submit" type="submit" value="Send"/></p></form>');
			//show / hide function
			$('div#contactable').toggle(function() {
				// $('#overlay').css({display: 'block'});
				// $(this).animate({"marginRight": "-=5px"}, "fast"); 
				// $('#contactForm').animate({"marginRight": "-=0px"}, "fast");
				$(this).animate({"marginRight": "+=255px"}, "slow"); 
				$('#contactForm').animate({"marginRight": "+=390px"}, "slow"); 
				
				$('div#contactable').hide();
			}, 
			function() {
				$('#contactForm').animate({"marginRight": "-=390px"}, "slow");
				$(this).animate({"marginRight": "0px"}, "slow").animate({"marginRight": "+=5px"}, "fast"); 
				// $('#overlay').css({display: 'block'});
				$('div#contactable').show();
			});
			
			//validate the form 
			$("#contactForm").validate({
				//set the rules for the fild names
				rules: {
					txt_enquirybox_name: {
						required: true
					},
					txt_enquirybox_mobile: {
						required: true,
						number: true,
        				minlength:10,
        				maxlength:10
					},
					txt_enquirybox_subjects: {
						required: true
					}
				},
				messages: {
					txt_enquirybox_name: {
						required: "Please enter your name",
					},
					txt_enquirybox_mobile: {
						required: "Please enter mobile number",
						number: "Please enter 10 digit mobile number",
        				minlength:"Please enter 10 digit mobile number",
        				maxlength:"Please enter 10 digit mobile number",
					},
					txt_enquirybox_subjects: {
						required: "Please enter subject name",
					}
				},
				submitHandler: function() {
					$('.holder').hide();
					$('#loading').show();
					$.post('http://trymytutor.com/profile/send_inquiry_mail',{subject:defaults.subject, 
																txt_enquirybox_name:$('#txt_enquirybox_name').val(), 
																txt_enquirybox_mobile:$('#txt_enquirybox_mobile').val(), 
																txt_enquirybox_subjects:$('#txt_enquirybox_subjects').val(),
																txt_enquirybox_location:$('#txt_enquirybox_location').val()},
					function(data){
						$('#loading').css({display:'none'}); 
        				
						//if( data == 'success') {
							$('#callback').show().append(defaults.recievedMsg);
							if(defaults.hideOnSubmit == true) {
								//hide the tab after successful submition if requested
								$('#contactForm').animate({dummy:1}, 2000).animate({"marginRight": "-=450px"}, "slow");
								$('div#contactable').animate({dummy:1}, 2000).animate({"marginRight": "-=447px"}, "slow").animate({"marginRight": "+=5px"}, "fast"); 
								$('#overlay').css({display: 'none'});	
							}
						/* } else {
							$('#callback').show().append(defaults.notRecievedMsg);
						} */
					});		
				}
			});
		});
	};
})(jQuery);

$(function(){
    $('#contact').contactable({
      subject: 'A Feeback Message'
    });
});