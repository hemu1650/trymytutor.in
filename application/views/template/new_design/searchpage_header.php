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
		    	<title>TryMyTutor | Private tutor in Delhi, Home tutoring | 9911-699-699</title>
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
    <meta name='keywords' content='Private Tutor in Delhi, Private Tutor Delhi, Delhi Private Tutor, list of Private Tutor in Delhi, Private Tutor list, Tutorial Private Class in Delhi, Private Tuition in Delhi, Private Tutors in Delhi, Personal Tutor in Delhi, Tuition At Home in Delhi' />

		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
		<link rel="icon" href="<?=base_url()?>/favicon.ico" type="image/x-icon">
		<link rel="apple-touch-icon" href="<?=base_url()?>/favicon.ico" />
		<meta charset="utf-8">
		<!-- <meta name="viewport" content="width=device-width, initial-scale=1">  -->
		<link href="<?php echo base_url(); ?>assets/new_design/css/font-awesome.css"  rel='stylesheet' type='text/css' />
		<link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/new_design/css/bootstrap.min.css">
		<link href="<?php echo base_url(); ?>assets/new_design/css/skin.css" rel='stylesheet' type='text/css' />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/new_design/css/styles.css" type="text/css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/new_design/css/responsive.css" type="text/css">
		<link href='https://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>
		<!--<link rel="stylesheet" type="text/css"  href="<?php echo base_url(); ?>assets/new_design/css/jquery.loader.css" /> -->

		<style>
		</style>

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
		</script>
		<header class="container-fluid header-layout-2">
			<div class="head-main clearfix">
				<!-- <div class="view_detail_btn" id="contactable">Quick Inquiry!</div> -->
				<div class="col-md-2 col-xs-4 head-middle">
					<a href="https://trymytutor.com" ><img src="<?php echo base_url(); ?>assets/images/logo-1.png" alt="" /></a>
				</div>
				<div class="col-md-2 col-xs-8 head-left">
					<h4><a href="https://wa.me/919911699699?text=Hi!%20I'am%20inquiring%20about%20tuition%20for" style="text-decoration: none;">9911-699-699 </a></h4>

				</div>

				<div class="col-md-8`col-xs-2">
					<div class="navbar-header">
						<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
							MENU
							<i class="fa fa-bars"></i>
						</button>
					</div>
					<div class="collapse navbar-collapse" id="myNavbar">
						<ul class="nav navbar-nav navbar-right">
							<li>
								<a href="<?php echo base_url(); ?>info/aboutus">About Us </a>

							</li>
							<li>
								<a href="http://blog.trymytutor.com">Blog </a> 
							</li>
							<li>
								<a href="<?php echo base_url(); ?>search">Search Tutor</a>

							</li>
							<li>
								<a href="<?php echo base_url(); ?>inquiry/register">Book A Tutor</a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/faq">FAQ </a>
							</li>
							<li>
								<a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			</div>
		</header>