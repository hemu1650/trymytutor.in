<input type="hidden" id="base_url" value="<?php echo base_url();?>">
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
		Remove this if you use the .htaccess -->
		<?php
		    $class = $this->uri->segment(1);
		    if($class == "tutor"){
		    	?>
		    	<meta property="og:locale" content="en_US" />
				<meta property="og:type" content="website" />
				<meta property="og:title" content="<?php echo Tutor_model::formatTutorName($profileinfo->name); ?> from Trymytutor" />
				<title><?php echo Tutor_model::formatTutorName($profileinfo->name); ?> from Trymytutor</title>
				<meta property="og:description" content="<?php echo strip_tags($profileinfo->about_tutor); ?>" />
				<meta property="og:url" content="https://trymytutor.com/tutor/detail/<?php echo $profileinfo->tutor_id?>" />
				<meta property="og:site_name" content="Trymytutor.com" />
			<?php
		    } else {
		    	?>
		    	<title>TryMyTutor | Private tutor, Online Offline Home tutoring | 9911-699-699</title>
		    	<meta property="og:title" content="TryMyTutor | Find best private tutor in delhi/NCR | Call 9911-699-699" />
    			<meta name='og:description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
		    	<?php
		    }
		    ?>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		    		    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name='Title' content='TryMyTutor | Find best private tutor in delhi and NCR, Home tutoring | Private Tutor in every area of delhi' />
    <meta name='description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
    <meta name='keywords' content='Home Tutors in North West Delhi, Home Tutors in Dwarka, Home Tutors in Gurgaon, Home Tutors in Ghaziabad, Home Tutors in Noida, Home Tutors in Lajat Nagar, Home Tutors in Greater Noida, Home Tutors in Greater Kailash, Home Tutors in Vasant Kunj, Home Tutors in R K Puram, Home Tutors in Rohini, Home Tutors in Mayur Vihar, Home Tutors in Hauz Khas,  ib maths tutor in Delhi, IB math tutor in Gurgaon, ib physics tutor in Delhi, IB Physics tutor in Gurgaon, ib chemistry tutor in Delhi, IB chemistry tutor in  Gurgaon, ib home tutor in Delhi, ib home tutor in Gurgaon, ib home tuition.' />
    <meta name='keywords' content='Private Tutor jobs in Delhi, Private Tutor vacancy Delhi, Delhi Private Tutor, list of Private Tutor in Delhi, Private Tutor list, Tutorial Private Class in Delhi, Private Tuition in Delhi, Private Tutors in Delhi, Personal Tutor in Delhi, Tuition At Home in Delhi' />

		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
		<link rel="icon" href="<?=base_url()?>/favicon.ico" type="image/x-icon">
		<link rel="apple-touch-icon" href="<?=base_url()?>/favicon.ico" />
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="<?php echo base_url(); ?>/assets/new_design/css/font-awesome.css"  rel='stylesheet' type='text/css' />
		<link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/new_design/css/bootstrap.min.css">
		<link href="<?php echo base_url(); ?>/assets/new_design/css/skin.css" rel='stylesheet' type='text/css' />
		<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/new_design/css/styles.css" type="text/css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>/assets/new_design/css/responsive.css" type="text/css">
		<link href='https://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>

		<style>
		</style>
        <script src="https://unpkg.com/libphonenumber-js@1.9.6/bundle/libphonenumber-max.js"></script>
	</head>
	<body>
		<script>
		window.fbAsyncInit = function() {
		    FB.init({
		      appId      : '616667178515620',
		      xfbml      : true,
		      version    : 'v2.7'
		    });
		};

		(function(d, s, id){
		     var js, fjs = d.getElementsByTagName(s)[0];
		     if (d.getElementById(id)) {return;}
		     js = d.createElement(s); js.id = id;
		     js.src = "//connect.facebook.net/en_US/sdk.js";
		     fjs.parentNode.insertBefore(js, fjs);
		}(document, 'script', 'facebook-jssdk'));
		
			function parseNo() {
				console.log('start')
				try {
					e = document.getElementById('tutor_mobile')
					console.log(e.value)
					let numberObjEvt = libphonenumber.parsePhoneNumber(e.value,'IN')
					console.log(numberObjEvt.isValid())
					if(numberObjEvt.isValid()){
						console.log('valid')
						document.getElementById('tutor_mobile').value=e.value.replaceAll(" ","")
					    console.log(e.value)
						document.getElementById('tutor_reg_frm').submit()
						return true
					}else{
						console.log('invalid')
						document.getElementById('lbl_error_msg').innerHTML = 'Please enter a valid phone number' 
						document.getElementById('lbl_error_msg').style.display = "block"
						return false
					}

				}
				catch (err) {
					console.log(err)
					console.log('invalid')
					document.getElementById('lbl_error_msg').innerHTML = 'Please enter a valid phone number' 
					document.getElementById('lbl_error_msg').style.display = "block"
					return false
				}
			}

		</script>

		<header class="container-fluid header-layout-2">
			<div class="head-main clearfix">
				<!-- <div class="view_detail_btn" id="contactable">Quick Inquiry!</div> -->
				<div class="col-md-2 col-xs-4 head-middle">
					<a href="<?php echo base_url(); ?>" ><img src="<?php echo base_url(); ?>assets/images/logo-1.png" alt="" /></a>
				</div>
				<div class="col-md-3 col-xs-8 head-left">
					<h4><a href="https://wa.me/919911699699?text=Hi!%20I'am%20inquiring%20about%20tuitions%20for"><img src="/assets/images/whatsapp1.png" class="whatsapp-icon"/>+919911699699</a></h4>
				</div>

				<div class="col-md-8`col-xs-2 "> <a href="<?php echo base_url(); ?>inquiry/register"> 
					<div class="navbar-header">
						
						<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
							 Need a Tutor?
							<i class="fa fa-bars"></i>
						</button>
							
					</div>
					<div class="collapse navbar-collapse" id="myNavbar">
						<ul class="nav navbar-nav navbar-right">
							<li>
								<a href="<?php echo base_url(); ?>inquiry/register">  <span class="glyphicon glyphicon-user">  </span> <span style="border-style: solid;padding:2px 4px; color:#4C90FE;"/>Request a Tutor</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			</div>
		</header>
<style>
	.tutorform {
		background-size: cover;
	}
	.tutorform {
		animation: 80s linear 0s normal none infinite running animatedBackground;
		background-attachment: fixed;
		padding: 56px 0 50px;
		text-align: center;
	}
	.tutorform {
		padding: 40px 0px 50px;
		animation: animatedBackground 100s linear infinite;
		-ms-animation: animatedBackground 100s linear infinite;
		-moz-animation: animatedBackground 100s linear infinite;
		-webkit-animation: animatedBackground 100s linear infinite;
		background-attachment: fixed;
	}
	.tutorform h1{
		color:#fff;
		text-transform: uppercase;
		font-size:20px;
		
	}
	.tutorform p {
		font-size: 18px;
		color: #fff;
	}
	.tutorform form {
		text-align: center;
		width: 100%;
	}
	.tutorform form input {
		margin: 30px auto;
		padding: 8px 10px;
		width: 50%;
		display: block;
		height: 50px;
	}
	.tutorform form input[type="submit"] {
		background: #4c90fe none repeat scroll 0 0;
		border: 2px solid #4c90fe;
		border-radius: 5px;
		color: white;
		font-size: 17px;
		margin: 10px auto;
		padding: 15px 20px;
		text-transform: uppercase;
		width: auto !important;
	}

	.tutor-faq {
		background: #F0F0F0;
		text-align: center;
		padding: 70px 0px;
	}
	.tutor-faq	.panel-group {
		text-align: left;
		margin: 20px auto;
	}
	.tutor-faq	.panel-group .panel {
		background: transparent;
	}
				.whatsapp-icon{
                 width: 14%;
                 margin-top: 3px;
            }

	.faq-heading a {
		display: block;
		border-top: 1px solid rgba(213,238,255, 0.5);
		padding: 15px 10px;
		text-decoration: none;
	}
	.panel-body {
		background: rgba(213,238,255, 0.5) none repeat scroll 0 0;
		font-size: 18px;
	}
	.tutor-faq	.panel-group .panel .panel-title {
		font-weight: bold;
		font-size: 20px;
		margin: 10px auto;
	}

	.faq-heading [data-toggle="collapse"]:after {
		content: "\f067";
		font-family: FontAwesome;
		float: right;
		color: #337AB7;
		font-size: 18px;
		line-height: 22px;
	}

	.faq-heading [aria-expanded="true"]:after {
		/* rotate "play" icon from > (right arrow) to ^ (up arrow) */
		-webkit-transform: rotate(45deg);
		-moz-transform: rotate(45deg);
		-ms-transform: rotate(45deg);
		-o-transform: rotate(45deg);
		transform: rotate(45deg);
		color: #454444;
	}

	@keyframes animatedBackground {
	from {
		background-position: 0 0;
	}
	to {
		background-position: 100% 0;
	}
	}
	@-webkit-keyframes
	animatedBackground {from {
		background-position: 0 0;
	}
	to {
		background-position: 100% 0;
	}
	}
	@-ms-keyframes
	animatedBackground {from {
		background-position: 0 0;
	}
	to {
		background-position: 100% 0;
	}
	}
	@-moz-keyframes
	animatedBackground {from {
		background-position: 0 0;
	}
	to {
		background-position: 100% 0;
	}
	}
	.panel-body ol, .panel-body ul{
		padding-left: 25px;
	}

	@media only screen and (max-width: 767px) {
		.tutorform p br{
			display:none;
		}
		.tutorform form input {
			width:100%;
		}
	}
</style>
<section style="background-image:url('../assets/images/team-bg.jpg')" class="tutorform">

<!-- Background overlay layer  -->
	<div class="container" style="margin-top: -60px;">
		<div class="row signupform">
			<div class="col-md-8 col-md-offset-2">
				<div class="tutorform" style="opacity: 1; display: block;">
					<p>
						If you have amazing talent, we have amazing jobs for you.
						<br />
						We’re always hiring experts who want to share knowledge. Find new students, set your
						<br />
						own rate, get paid fast, and make a difference.
					</p>
				</div><!-- .tutorform-caro-single -->
				<h1 style="margin-top: -25px;">Apply Now</h1>
				<form id="tutor_reg_frm" action="registration" method="post"  onsubmit="event.preventDefault(); parseNo();" >
					<input type="text" name="tutor_name"  class="form-control" placeholder="Enter Your Name" required="required" value="<?php if(isset($_GET['n'])) echo $_GET['n']; ?>" />
					<input id="tutor_mobile" onclick="$('#lbl_error_msg').hide();" type="text" name="tutor_mobile" maxlength="13" class="form-control" placeholder="Mobile Phone or WhatsApp Number" required="required" value="<?php if(isset($_GET['m'])) echo $_GET['m']; ?>" />
					<input id="tutor_email" onclick="$('#lbl_error_msg').hide();"  type="email" name="tutor_email"  class="form-control" placeholder="Enter Your Email" required="required" value="<?php if(isset($_GET['em'])) echo $_GET['em']; ?>" />
					<label style="color:red;font-size:16.5px;" class="fl" id="lbl_error_msg"><?php if(isset($_GET['e'])) echo $_GET['e']; ?></label>
					<div>
						<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
							<input type="checkbox" name="terms" required="required" checked style="margin: auto;padding: 0px;width: 13px;height: 13px;position: relative;top: -1px; *overflow: hidden;vertical-align: bottom;" />
						I accept all  <a href="" data-toggle="modal" data-target="#terms">Terms &amp; Conditions</a></label>
					</div>
					<input type="submit"  value="Submit & Get Started" />
					<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
						Already Registered? <a href="javascript:void(0);" id="login_link" 
											onclick='$(".signupform").hide(); 
													 $(".login_div").show(); 
													 $("#forgot").prop("checked", false); 
													 $("#password").show();
													 $("#t_login_btn").val("Sign In");
													 $("#login_heading").html("Login Now"); '>
													 Login</a>
					</label>
					</div>
				</form>
			</div>
		</div>
		<div class="row login_div" style="display: none;">
			<div class="col-md-8 col-md-offset-2">
				<div class="tutorform" style="opacity: 1; display: block;">
					<p>
						If you have amazing talent, we have amazing jobs for you.
						<br />
						We’re always hiring experts who want to share knowledge. Find new students, set your
						<br />
						own rate, get paid fast, and make a difference.
					</p>
				</div><!-- .tutorform-caro-single -->
				<div class="loginform col-md-offset-1 col-md-10">
				<h1 id="login_heading" style="margin-top: 0px;">Already Registered? Login Here</h1>
					<form id="tutor_login_frm" action="javascript:void(0);" method="post">
						<input id="mobile" onclick="$('#login_error_msg').hide();"  type="text" name="mobile"  class="form-control" placeholder="Enter Your Registered Mobile number" required="required" value="" />
						<input id="password" onclick="$('#password_error_msg').hide();"  type="password" name="password"  class="form-control" placeholder="Enter Password If Have. If Not Leave Blank." value="" />
						
						<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
							<input type="checkbox" name="forgot" id="forgot" style="margin: auto;padding: 0px;width: 13px;height: 13px;position: relative;top: -1px;overflow: hidden;vertical-align: bottom;"/>
							Forgot Password?
						</label>
						
						<label style="color: red;font-size: 14px;" class="fl" id="login_error_msg" ></label>
						<label style="color: red;font-size: 14px;" class="fl" id="password_error_msg" ></label>
						<div>
							<img src="<?php echo base_url(); ?>assets/images/loading.gif" alt="" id="login_loader" style="display: none;height: 30px;width: 30px;"/>
						</div>
						<input type="submit" name="submit" id="t_login_btn" value="Sign In" />
						
						<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
							Not Registered? <a href="javascript:void(0);" id="signup_link" onclick='$(".login_div").hide(); $(".signupform").show();'>SignUp Here</a>
						</label>
					
					</form>
				</div>
				<div class="otp_div col-md-offset-2 col-md-8" style="display: none;">
					<h1 style="margin-top: 0px;">Enter OTP</h1>
					<form id="tutor_login_otp" action="javascript:void(0);" method="post">
						<input id="otp" onclick="$('#otp_error_msg').hide();"  type="text" name="otp"  class="form-control" placeholder="Enter Your OTP" required="required" value="" />
						<label style="color: red;font-size: 14px;" class="fl" id="otp_error_msg"></label>
						<input type="hidden" name="tutor_id" id="tutor_id" value="" />
						<div>
							<img src="<?php echo base_url(); ?>assets/images/loading.gif" alt="" id="otp_loader" style="display: none;height: 30px;width: 30px;"/>
						</div>
						<input type="submit" name="submit" value="Submit" id="otp_submit_btn"/>
						
						<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
						<a href="javascript:void(0);" id="login_link2" onclick='$(".otp_div").hide(); $(".loginform").show();'>Login Here</a>
						</label>
						
					</form>
				</div>

				<div class="createPassword_div col-md-offset-2 col-md-8" style="display: none;">
					<h1 style="margin-top: 0px;">Create Password</h1>
					<form id="create_pass_form" action="javascript:void(0);" method="post">
						<input id="new_password" onclick="$('#password_match_error').hide();"  type="password" name="new_password"  class="form-control" placeholder="Create New Password" required="required" value="" />
						<input id="repeat_new_password" onclick="$('#password_match_error').hide();"  type="password" name="repeat_new_password"  class="form-control" placeholder="Repeat New Password" required="required" value="" />
						<label style="color: red;font-size: 14px;" class="fl" id="password_match_error"></label>
						<input type="hidden" name="cr_tutor_id" id="cr_tutor_id" value="" />
						<div>
							<img src="<?php echo base_url(); ?>assets/images/loading.gif" alt="" id="create_pass_loader" style="display: none;height: 30px;width: 30px;"/>
						</div>
						<input type="submit" name="submit" value="Submit" id="create_pass_submit_btn"/>
						
						<label style="color: white;display: block;padding-left: 15px;text-indent: -15px;">
						<a href="javascript:void(0);" id="login_link2" onclick='$(".createPassword_div").hide(); $(".loginform").show();'>Login Here</a>
						</label>
						
					</form>
				</div>

			</div>
		</div>
	</div>
</section>
<section class="tutor-faq">
	<div class="container">
		<h2 class="tmt-heading ">FAQ</h2>
		<div class="panel-group" id="accordion">
			<div class="panel">
				<div class="faq-heading">
					<h4 class="panel-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse1">1. What subjects can I tutor here? </a></h4>
				</div>
				<div id="collapse1" class="panel-collapse collapse">
					<div class="panel-body">
						<p>
							If you love your field and want to share your knowledge, you’ll love being a tutor with TryMyTutor.com. Our tutors are the best of the best and earn extra income while tutoring subjects they are passionate about.
						</p>
						<p>
							College students, teachers, adjuncts, professors and industry professionals all love this exciting part-time tutoring work. Help students of all ages—from K-12 to college to adult learners—gain a better understanding of your favorite subjects, while keeping your skills sharp.
						</p>
					</div>
				</div>
			</div>
			<div class="panel">
				<div class="faq-heading">
					<h4 class="panel-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse2">2. How do I get started?</a></h4>
				</div>
				<div id="collapse2" class="panel-collapse collapse">
					<div class="panel-body">
						<p>
							Creating an outstanding profile to showcase your skills. Think of it as an introduction, resume, and personal marketing brochure rolled into one, highlighting your:
						</p>
						<ul>
							<li>
								Professional skills, experience, and portfolio
							</li>
							<li>
								Education and accomplishments
							</li>
							<li>
								Tutoring Eligibility Test results

							</li>
						</ul>
						<p>
							The best profiles are complete, well-written, error-free, and feature a professional, friendly looking picture.
						</p>
					</div>
				</div>
			</div>
			<div class="panel">
				<div class="faq-heading">
					<h4 class="panel-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse3">3. How do I get hired by clients? </a></h4>
				</div>
				<div id="collapse3" class="panel-collapse collapse">
					<div class="panel-body">
						<ol>
							<li>

								Trymytutor works hard to match your strengths with the need of children to make it a positive experience for you.
							</li>
							<li>
								As soon as you are registered with us, we start contacting you with details of prospective students in your area with good rates, as and when they arise.
							</li>
							<li>
								We share your profile with prospective clients.
							</li>
							<li>
								Offering personally and friendly attention to all our tutors.We try to accommodate individual needs and preferences.
							</li>
						</ol>
					</div>
				</div>
			</div>
			<div class="panel">
				<div class="faq-heading">
					<h4 class="panel-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse4">4. How do i retain my clients? </a></h4>
				</div>
				<div id="collapse4" class="panel-collapse collapse">
					<div class="panel-body">
						<p>
							If your are selected for tutoring, you have to be efficient enough to continue with the student for longer period. Successful tutors are:
						</p>
					
					<ul>
						<li>
							Responsive to student’s needs
						</li>
						<li>
							Excellent at communicating with their students
						</li>
						<li>
							Upfront about their abilities and deadlines
						</li>
						<li>
							Able to deliver excellent result on time, every time.

						</li>
					</ul>
					</div>
				</div>
			</div>
			<div class="panel">
				<div class="faq-heading">
					<h4 class="panel-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapse5">5. How much can I earn? </a></h4>
				</div>
				<div id="collapse5" class="panel-collapse collapse">
					<div class="panel-body">
						<ul>
							<li>
								On TryMyTutor.com, Tutors always set and negotiate their own rates. As with any business, your earning power is often tied to your experience and the demand for your skills.
							</li>
							<li>
								Once you build your reputation through consistently high client satisfaction, you'll be able to command higher rates from clients who respect your proven skills. In fact, we have found that Tutors on TryMyTutor.com, on average, increase their hourly rate almost 60% in the first year and close to 190% over 3 years.
							</li>
							<li>
								And with access to good job opportunities, your earning potential is no longer limited by the rates within your locality—you can earn as much as your skills are worth to elite clientele.

							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

	<div class="modal fade" id="terms" role="dialog">
            <div class="modal-dialog modal-lg">
                
                  <!-- Modal content-->
                <div class="modal-content"  id="termsData">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                     <center> <h4 class="modal-title" >Terms and Conditions - Tutors</h4> </center>
                    </div>
                    <div class="modal-body">
                    	<h5><u><b>Parties:</b></u></h5>
                    	<p>
                    		1.&quotTryMyTutor.com&quot(The Education Academy) will act as the 1st party and will be entitled to provide &quottuitions&quot(part-time earning opportunity) to the &quottutor”.
						</p>
						<p>
							2.&quotTutor&quot(hereafter mentioned as individual, you, Job-Seeker, service-provider, who has paid a membership fee to the 1st party) will act as the 2nd party and will be entitled to provide teaching services to the 1st party and &quotstudents/parents&quot( herein as 3rd Party) on behalf of 1st party for the opportunity he/she seems fit.
						</p>
						<br>
						<h5><u><b>Terms</b></u></h5>
						<i>All parties will be binding by the following terms:</i><br><br>
						<p>
							1. The 2nd party, if he/she wants to get earning opportunities in teaching services will have to make a complete profile on 1st party’s website (trymytutor.com), then go through a recruiting process of interviews, tests and clear them (results to be decided by the 1st party). If he/she clears it, then they’ll have to pay a registration amount to become a premium service provider and start getting earning/teaching opportunities.
						</p>
						<p>
							2. The 2nd party is entitled to ask for a refund of the registration fee if the 1st party is not able to generate earning/teaching opportunities (leads) for the 2nd party within 45 working days from the day of paying of the registration fee.
						</p>
						<p>
							3. The 2nd party may also have to show the originals of their education documents, address proof and ID proof (which they’ve mentioned in their profile) if asked. In case the documents are found to be wrong or manipulated, the 1st party holds the right to cancel membership, ban from the website and display you for fraud and cheating with the community of all the tutoring agencies/bureaus.
						</p>
						<p>
							4. TryMyTutor.com will charge <b>Commission</b>, for every new student, from tutor’s salary in exchange of generating leads, providing the tuition jobs, negotiations and liaisoning, all including GST are as follows;<br>
							<b>50%</b> of the 1st month fee and <b>20% </b>of the 2nd month fee of the tuition,  minimum <b>8 hours</b> of fee in case of single subject and 6 hours for every additional subject for that particular student taken by a tutor. This has to be paid within the first two months of the tuition. This applies generally in all the long-term tuitions.
							 <center>OR</center><br>
							  Flat 30% of the entire tuition fee in case of tuitions which has tenure  of less than 30 hours in total.<br/>
							<b>Once the assignment/tuition is finalised/confirmed after the demo class we collect our part of payment i.e. the commission fee (50% or 8 hours of fee) directly from the parents/student/customer as a booking amount</b>
						The rest of the payment you may collect directly from the customer at the end of the month. Any commission fee(20% of second month fee) or amount pending at any side (i.e. either you/tutor or us/firm/trymytutor.com) will be adjusted in the 2nd installment or 2nd month fee.
`
						</p>
						<p>
							5.Performance, Grading & Ratings<br/>
							Your profile will be constantly monitored and your <b>performance</b> will be judged on basis of:</br>
							<li> <b>Your ability to convert tuition leads (opportunities) that are being sent to you into paying customers</b> which totally depends on your subject-knowledge, communication skills, convincing power and personality. </li>
							<li> Your communication, behaviour and <b>loyalty</b> with 1st party i.e. our organization.</li>
							<li> How <b>steady you are in paying the commission</b> to the 1st party.</li>
							<li> Your punctuality and feedback from the &quotparents/students&quot. </li> 
							<li> Your speed in replying to the opportunities/leads given to you on your phone via call/sms, no matter you get it or not. </li>
							<li> How well detailed and good looking profile you have on TryMyTutor.com. </li>
						</p>
						<p>
							6. Deactivate And Ban<br/>
							The 1st party reserves the right to &quotdeactivate and ban&quot 2nd party’s profile from their website/service-marketplace on the grounds of the things mentioned in the points below
							
							<li>
								In case of two consecutive unsuccessful demonstration-sessions or Trial-classes. 
							</li>
							<li>
								You should always maintain a Conversion Rate of above 70%,  i.e. (Demo Given to Tuitions Converted Rate or Demo satisfaction rate). For example ; You have to convert at least 2 demos (earning opportunities) out of 3 into paid classes and have to pay the commission for it to 1st party. If in case you’re inefficient or unable to do that, the 1st party holds the right to deactivate and ban your profile from further work opportunities. 
							</li>
							<li>
								In case the average commission paid per lead details shared goes lesser than ₹1000 INR per details shared <i>or</i>
							</li>
							<li>
								In case the average payment per demo arranged goes lesser than ₹2500 INR.
							</li>
						</p>
						<p>
							7.Legals <br/>
							<li> In case we find out that the 2nd party/tutor/job-seeker has gone behind our back by “confirming the tuition & not informing us, the 1st party” or “by confirming the tuition and not paying the commission charges us”, the job-seeker/tutor will have to face legal action, penalty upto 10 times of the amount cheated/looted, ban from several tutoring portals/agencies/bureaus, defamation & deactivation from trymytutor.com website.</li>
							<li> TryMyTutor.com also holds the right to sue the 2nd party in any Indian court on the grounds of any fraud, cheat, lie, double-dealing, duplicity, treachery or impersonating.</li>
							
						</p>
						<p>
							8. The 1st party holds the right to decide which individual will get an earning/teaching opportunity (tuitions) in case there are more than one individual (2nd party) interested in one particular opportunity (tuition). 
						</p>
						<p>
							9. Any personal data collected will be used by 1st party to contact you via phone, SMS or email for marketing and to deliver certain updates for services or information you have requested.
						</p>
						<h5><u><b>Disputes and Settlements:</b></u></h5>
						<p>
							Any dispute between the parties related to any point mentioned in the term section or any other issue will be settled in legal courts inside the boundaries of Delhi-NCR. If you do not pay immediately, it will lead further legal actions for the offense of dishonesty, fraud and cheating the company you work with. You'll be reported to "willful defaulter list". It will also report your identity and other credentials to credit rating agencies. This will hurt your CIBIL. Actions will be taken to recover the loss, with interests and penalty for spoiling brand name and breaching the agreement. It will also make you difficult to apply for any private or government jobs. This will happen under Indian Penal Code Section-420.						</p>
						<br>
						<h5><b>Fee & Payment</b></h5>
						
						  <li>	On TryMyTutor.com, Tutors always set their own rates. As with any business, your earning power and frequency of new leads is often tied to your experience, demand for your skills, number of subjects you’ve in your profile and distance you can travel.</li>
						  <li>  Once you build your reputation through consistently high client satisfaction, we'll be able to command higher rates from clients who respect your proven skills. In fact, we have found that, on average, we increase your hourly rate almost 40% in an year and close to 150% over 2 years.</li>
						  <li>  And with access to good job opportunities, your earning potential is no longer limited by the rates within your locality—you can earn as much as your skills are worth to elite clientele.</li>
						  <li>  We will inform you about the client’s budget. We suggest them the tutor’s rates on the basis of availability of the tutors in their location for their requirement (Supply & Demand Economics). The client’s budget is inclusive of the tuition fee, conveyance, our commission charge and any other taxes if applicable.
						  <li>  Once the assignment/tuition is finalised/confirmed we collect our part of payment i.e. the commission fee directly from the parents/student/customer as a booking amount. The rest of the payment you may collect directly from the customer at the end of the month.
						  <li>  Any commission fee or amount pending at any side (i.e. either you/tutor or us/firm/trymytutor.com) will be adjusted in the 2nd installment or 2nd month fee or in next tuition.</li>
						
						<h5><b>To Become our Tutoring-Partner.</b></h5>
						<p><i>Submit:</i></p>
						<p>
							1 Address Proof,<br>
							1 Photo &amp; 1500/-fee.<br><br>
							To Whatsapp & Paytm 9911699699<br>
							<br>
							For Card-Payment click www.goo.gl/mSt5H2<br>
							<br>
							For Cheque/Transfer/Deposit<br>
							The Education Academy<br>
							ICICI Vasant Vihar<br>
							A/c-006505500662<br>
							IFSC-ICIC0000065<br>
						</p>
                    </div>
                 </div>
                  
         	</div>
    </div>

    <footer>
			<div class="container">
				<div class="row">
					<div class="item col-md-4 col-xs-12">
						<a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo-1.png" alt="" /></a>
						<p>
							To provide the most transparent, honest and efficient services for prospective students and to represent a highly qualified teacher with a commitment to excellence.
						</p>
					</div>
					<div class="item col-md-4 col-xs-12">
						<h3>Area of work</h3>
						<ul>
							<input type="hidden" name="base_url" id="base_url" value="<?php echo base_url(); ?>"
					<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=CentralDelhi">Tutors in Singapore</a>
							</li>
						<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=CentralDelhi">Tutors in India</a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=Gurgaon">Tutors in United States</a>
							</li>

							<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=Faridabad">Tutors in Canada</a>
							</li>

							<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=Noida">Tutors in Middle East</a>
							</li>

							<li>
								<a href="<?php echo base_url(); ?>search?tutor_in=Ghaziabad">Tutors in Europe</a>
							</li>

						</ul>
					</div>
					<div class="item col-md-4 col-xs-12">
						<h3> Information</h3>
						<ul>
							<li>
								<a href="<?php echo base_url(); ?>info/aboutus">About Us </a>
							</li>
						
							<li>
								<a href="<?php echo base_url(); ?>info/faq">FAQ </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>search">Search Tutors</a>

							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/terms_and_conditions">Terms & Conditions </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/terms_and_conditions">Privacy Policy </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>procedure">Terms for Tutors </a>
							</li>
							
						</ul>
					</div>
				</div>
			</div>
			<div class="container-fluid">
				<div class="row footer-copyright">
					<p>
						&copy; 2011-2024 TRYMYTUTOR. ALL RIGHTS RESERVED. | Proudly Made in India
					</p>
				</div>
			</div>

		</footer>
		<script src="<?php echo base_url(); ?>/assets/new_design/js/jquery.js"></script>
		<script src="<?php echo base_url(); ?>/assets/new_design/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url(); ?>/assets/inquiry/js/script.js"></script>
		<script src="<?php echo base_url(); ?>/assets/new_design/js/jquery.form.js"></script>
		<script src="<?php echo base_url(); ?>/assets/new_design/js/validate.js"></script>
		<script src="<?php echo base_url(); ?>js/1.10.2-jquery-ui.js"></script>
		<!-- <script src="<?php echo base_url();?>/assets/new_design/js/home-page.js"></script> -->
		<!-- <script type="text/javascript" src="<?php echo base_url();?>assets/new_design/js/tutor.js?v=<?php echo time(); ?>"></script> -->
		
	<script type="text/javascript">
	var base_url = document.getElementById('base_url').value;
    $(document).ready(function(){

    	$("#forgot").click(function(){
    		if($("#forgot").is(':checked')){
				$("#password").hide();
				$("#t_login_btn").val('Submit');
				$("#login_heading").html('Forgot Password? Please Enter Registered Number And Submit');
			}
			else{
				$("#password").show();
				$("#t_login_btn").val('Sign In');
				$("#login_heading").html('Login Now');
			}

    	});
	
		
		   $("#t_login_btn").click(function(){
			var mobile 	 = 	$("#mobile").val();
			var password =   $("#password").val();
			var forgot 	 =   '';

			if($("#forgot").is(':checked')){
				forgot = "on";
			}

			var data="mobile="+mobile+"&password="+password+"&forgot="+forgot;
			
			if(mobile) {
				$("#login_loader").show();
			
				$.ajax({
					url: base_url+"login/sign_in",
					type: "post",
					data: data,
					success: function(result){
						if(result == "mobile_err"){
							$("#login_loader").hide();
							$("#login_error_msg").show();
							$("#login_error_msg").html("This Mobile Number Is Not Registered. Please SignUp First.");
						}else if(result=="net_err"){
							$("#login_loader").hide();
							$("#login_error_msg").show();
							$("#login_error_msg").html("Network error. Please Try Again.");
						}else if(result=="entPass"){
							$("#login_loader").hide();
							$("#login_error_msg").show();
							$("#login_error_msg").html("You Have a Password. Please Enter Password Login.");
						}else if(result=="wrongPass"){
							$("#login_loader").hide();
							$("#login_error_msg").show();
							$("#login_error_msg").html("Wrong Password. Please Enter Correct Password.");
						}else if(result=="login"){
							window.location = '../tutorhome';
						}else{
							$("#login_loader").hide();
							$(".loginform").hide();
							$(".otp_div").show();
							$("#tutor_id").val(result);
						}
					}
				
				
				});
			}		
		});

		$("#otp_submit_btn").click(function(){
			var otp 		= 	$("#otp").val();
			var tutor_id	=   $("#tutor_id").val();
			
			var data="otp="+otp+"&tutor_id="+tutor_id;
			
			if(otp && tutor_id) {
				$("#otp_loader").show();
			
				$.ajax({
					url: base_url+"login/sign_in",
					type: "post",
					data: data,
					success: function(result){
						if(result == "fail"){
							$("#otp_loader").hide();
							$("#otp_error_msg").show();
							$("#otp_error_msg").html("The OTP You Entered Is Incorrect. Please Enter Correct OTP.");
						}else{
							$("#otp_loader").hide();
							$(".otp_div").hide();
							$(".createPassword_div").show();
							$("#cr_tutor_id").val(result);
						}
					}
				
				
				});
			}		
		});


		$("#create_pass_submit_btn").click(function(){
			var new_password 		= 	$("#new_password").val();
			var repeat_new_password	=   $("#repeat_new_password").val();
			var tutor_id			=   $("#cr_tutor_id").val();
			
			var data="new_password="+new_password+"&tutor_id="+tutor_id;
			if(new_password === repeat_new_password){
				if(new_password && tutor_id) {
					$("#create_pass_loader").show();
				
					$.ajax({
						url: base_url+"login/createPassword",
						type: "post",
						data: data,
						success: function(result){
							if(result == "notCreated"){
								$("#create_pass_loader").hide();
								$("#password_match_error").show();
								$("#password_match_error").html("Password Not Created. Please Try Again");
							}else{
								$("#create_pass_loader").hide();
								$("#password_match_error").hide();
								$(".createPassword_div").hide();
								$(".loginform").show();
								$("#forgot").prop('checked', false);
								alert('Your Password is Created Successfully. Please Login Now Using Password.');
							}
						}
					});
				}
			}else{
				$("#password_match_error").show();
				$("#repeat_new_password").val('');
				$("#password_match_error").html("Password Not Matching. Please Enter Same Password");
			}		
		});
    });
    </script>

    <div id="fb-root"></div>
		<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
		</script>
		<noscript>
		<div style="display:inline;">
			<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/933683172/?value=0&amp;guid=ON&amp;script=0"/>
		</div>
		</noscript>
	</body>
</html>


