<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<title>Tutor Registration</title>
		<meta name="description" content="" />
		<meta name="author" content="Trymytutor" />
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<link href="<?php echo base_url(); ?>assets/inquiry/css/font-awesome.css" rel='stylesheet' type='text/css' />
		<link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/bootstrap.min.css">
		<link href="<?php echo base_url(); ?>assets/inquiry/css/skin.css" rel='stylesheet' type='text/css' />
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/styles.css" type="text/css">
		<link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/responsive.css" type="text/css">
		<link href='http://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>

		<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/inquiry/css/style.css" />
		<link href='http://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>
		<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/inquiry/css/tutor-form.css" />
		<style type="text/css">
			.ui-datepicker-year,.ui-datepicker-month{
				color:black !important;
			}
			.next1{
        font-size: 19px;
        background-color: #4C90FE;
        border: 1px solid gray;
        border-radius: 30px;
        float: right;
        /*margin: -37px 30px;*/
        padding: 7px 12px;
        cursor: pointer;
        color: white;
      }
      .rt-arrow-align{
        margin-right: 150px;
      }
      .lt-arrow-align{
        margin-left: 150px;
      }
      .link-div{
        margin-bottom: 250px;
      }
      .previous {
        font-size: 19px;
        /*background: transparent;*/
        border: 1px solid gray;
        border-radius: 30px;
        float: left;
        /*margin: -37px 30px;*/
        padding: 7px 12px;
        cursor: pointer;
        color: white;
        background-color: #4C90FE;
      }
      @media only screen and (max-width: 767px) {
      .next1 {

          margin: -22px 0px;
        }
      .rt-arrow-align{
        margin-right: 0px;
        background-color: #4C90FE;
        color: white;
        margin-bottom: 0px;
        }
      .lt-arrow-align{
        margin-left: 0px;
        background-color: #4C90FE;
        color: white;
        margin-bottom: 0px;
        }
      .link-div{
        margin-bottom: 5px;
        }
      .phn {
        float: right;
        margin-right: 0px;
      }
      .mob{
      	display: none;
      }
      }
		</style>
	</head>
	<body>

		<header class="container-fluid header-layout-2">
			<div class="head-main clearfix">

				<div class="col-md-2 col-xs-4 head-middle">
					<a href="index.html" ><img src="http://trymytutor.com/assets/new_design/images/logo-1.png" alt="" /></a>
				</div>
				<div class="col-md-2 col-xs-8 head-left">
					<h4><a href="https://wa.me/919911699699?text=Hi!%20I'am%20inquiring%20about%20tuitions%20for"> 9911-699-699 </a></h4>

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
								<a href="http://trymytutor.com/inquiry/register"> Are you parent? </a>

							</li>
							
						</ul>
					</div>
				</div>
			</div>
			</div>
		</header>
		<div class="container ">
			<div class="row">

				<div class="col-sm-offset-2 col-sm-8 wrapper-form" >
					<div id="wrapper">
						<form id="msform" method="post" action="saveImage" enctype="multipart/form-data">
							<!-- progressbar -->
							<!-- fieldsets -->
							<input type="hidden" name ="tutor_id" value="<?php echo $tutor_id; ?>">
							<fieldset>
								<h3 class="fs-subtitle2">Upload a Photograph</h3>
								<p>
									Pictures are the first things people notice, so having a good one helps your chances by double  to get hired.
								</p>
								<div class="custom-file-upload">
									<input type="file" id="filetutorpic" name="tutor_pic" />
								</div>

								<div>
									<span style="color: red;" id="file_upload_error"></span>
								</div>
								<br>
								<div style="text-align: center;">
									<ul class="upload-instruction" style="padding: 20px;">
										<li>
											It should be clear with good resolution,
										</li>
										<li>
											(File Size; Maximum 100kb. Format; JPG, JPEG, PNG).
										</li>
										<li>
											To minimize the size use photos sent on whatsapp, it automatically minimize your photos.
										</li>
										<li>
											Recent. It must not be older than 3months,
										</li>
										<li>
											Smiling & Front faced (Your Whatsapp Profile Pics are the best suitable),
										</li>
										<li>
											Natural and Raw (not morphed),
										</li>
										<li>
											A good photograph makes a profile look alive.
										</li>
										<li>
											Do Not upload scanned photos.
										</li>
									</ul>
								</div>
								<input type="Submit" name="next" id="final_btn_submit" class="next sec-7  action-button navbar-fixed-bottom" value="Crop Image" />
								<div class="navbar-fixed-bottom link-div">
                  					<a class="previous lt-arrow-align mob" onclick="goBack()"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
                				</div>
							</fieldset>

						</form>
					</div>
				</div>
			</div>
		</div>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/jquery.js"></script>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    	<link href="<?php echo base_url(); ?>assets/inquiry/css/jquery-ui-1.10.1.custom.min.css" rel="stylesheet"/>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/script.js"></script>
		<script src="<?php echo base_url(); ?>assets/inquiry/js/tutor-form.js" type="text/javascript"></script>
		<input type="hidden" id="refreshed" value="no">
		<script type="text/javascript">
		// onload=function(){
		// var e=document.getElementById("refreshed");
		// if(e.value=="no")e.value="yes";
		// else{e.value="no";
		// window.location = "<?=base_url()?>inquiry/tutor";
		}
		}
		</script>
		<script type="text/javascript">
			$(document).ready(function() {
				$('#final_btn_submit').prop('disabled',true);
				$('#filetutorpic').on('change', function(evt) {
					var file_size = this.files[0].size;
					var error_msg = '';
					if(file_size > 8192000)
						error_msg = 'Please upload profile picture having size less than 8 MB';

					var ext = $('#filetutorpic').val().split('.').pop().toLowerCase();
					if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
						error_msg = 'Please upload file having extension gif,png,jpg,jpeg';
					} 
					var filename = $('input[type=file]').val().split('\\').pop();
					if(error_msg != '' && filename != ''){
						$('#file_upload_error').text(error_msg);
						$('#final_btn_submit').prop('disabled',true);
					} else {
						$('#final_btn_submit').prop('disabled',false);
						$('#file_upload_error').text('');
					}

				});				
			});

			function goBack() {
      			window.history.back();
    		}
		</script>
	</body>
</html>