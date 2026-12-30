/*
 * contactable 1.2.1 - jQuery Ajax contact form
 *
 * Copyright (c) 2009 Philip Beel (http://www.theodin.co.uk/)
 * Dual licensed under the MIT (http://www.opensource.org/licenses/mit-license.php) 
 * and GPL (http://www.opensource.org/licenses/gpl-license.php) licenses.
 *
 * Revision: $Id: jquery.contactable.js 2010-01-18 $
 *
 */
 
//extend the plugin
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
			$(this).html('<div id="contactable"></div><form id="contactForm" method="post" action="<?php echo base_url(); ?>send_inquiry"><div id="loading"></div><div id="callback"></div><div class="holder"><p><label for="name">Name <span class="red"> * </span></label><br /><input id="txt_enquirybox_name" class="contact" name="txt_enquirybox_name" /></p><p><label for="mobile">Mobile <span class="red"> * </span></label><br /><input id="txt_enquirybox_mobile" class="contact" name="txt_enquirybox_mobile" /></p><p><label for="subjects">Message<span class="red"> * </span></label><br /><textarea id="txt_enquirybox_subjects" name="txt_enquirybox_subjects" class="comment" rows="4" cols="30" ></textarea></p><p><input class="submit" type="submit" value="Send"/></p></form>');
			//show / hide function
			$('div#contactable').toggle(function() {
				$('#overlay').css({display: 'block'});
				$(this).animate({"marginRight": "-=5px"}, "fast"); 
				$('#contactForm').animate({"marginRight": "-=0px"}, "fast");
				$(this).animate({"marginRight": "+=391px"}, "slow"); 
				$('#contactForm').animate({"marginRight": "+=390px"}, "slow"); 
			}, 
			function() {
				$('#contactForm').animate({"marginRight": "-=390px"}, "slow");
				$(this).animate({"marginRight": "-=387px"}, "slow").animate({"marginRight": "+=5px"}, "fast"); 
				$('#overlay').css({display: 'none'});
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
					$.post('http://trymytutor.com/profile/send_inquiry_mail',{subject:defaults.subject, txt_enquirybox_name:$('#txt_enquirybox_name').val(), txt_enquirybox_mobile:$('#txt_enquirybox_mobile').val(), txt_enquirybox_subjects:$('#txt_enquirybox_subjects').val()},
					function(data){
						$('#loading').css({display:'none'}); 
        
						if( data == 'success') {
							$('#callback').show().append(defaults.recievedMsg);
							if(defaults.hideOnSubmit == true) {
								//hide the tab after successful submition if requested
								$('#contactForm').animate({dummy:1}, 2000).animate({"marginRight": "-=450px"}, "slow");
								$('div#contactable').animate({dummy:1}, 2000).animate({"marginRight": "-=447px"}, "slow").animate({"marginRight": "+=5px"}, "fast"); 
								$('#overlay').css({display: 'none'});	
							}
						} else {
							$('#callback').show().append(defaults.notRecievedMsg);
						}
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