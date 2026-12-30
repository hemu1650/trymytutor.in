<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-43688115-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

function validateForm()
{
var x=document.forms["frm_tutor_search"]["tutor_for"].value;
if (x==null || x=="" || x =="Type Subject & Standard")
  {
  alert("Oops! you forgot to enter text for search. Please enter subject and standard.");
  return false;
  }
}

// $.vegas('slideshow', {
  // delay:8000,
  // backgrounds:[
    // { src:'images/kids2.jpg', fade:1000 },
    // { src:'images/kids21.jpg', fade:1000 },
    // { src:'images/kids23.jpg', fade:1000 },  
    // { src:'images/kids33.jpg', fade:1000 },
    // { src:'images/kids24.jpg', fade:1000 },
    // { src:'images/kids31.jpg', fade:1000 },  
    // { src:'images/kids11.jpg', fade:1000 }      
//     
  // ]
// });

$(document).ready(function(){
  /* Code for inquiry form on homepage*/ 
  $("#frm_home_send_inquiry" ).validate({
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
      }
    },
    submitHandler: function () { 
        var inquiry_data = $("#frm_home_send_inquiry").serialize();
        $(".edu_back_loader").show();
        $.ajax({
          type: "POST",
          url: "profile/send_inquiry_mail",
          data: inquiry_data,
          success: function(data){
            $("#frm_home_send_inquiry").hide();
            $(".edu_back_loader").hide();
            $("#inquiry_form_part2").show();
          }
        });
        return false;
    }
  });
});
</script><!-- 
<br clear="left">
<div id="wrapper">
<!-- <img style="width:350px;position:absolute;z-index:-10;margin-left:20px;" src="images/.png"> -->
<!-- <section class="middle" style="float:right;"> -->
<!-- <h1><img src="images/text3.png" alt=""></h1> -->
<!-- <h1><img src="images/text3.png" alt="" ></h1>
<p style="font-size:24px;margin:0px 0px 10px 160px;">No.1 Platform to find high quality private tutors</p>
<div class="findbox">
<div class="findpart">
	<form name="frm_tutor_search" id="frm_tutor_search" action="search" method="get"  onsubmit="return validateForm();" >        
	    <input type="text" class="textbox wt" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="Type Subject & Standard" onFocus="if(this.value=='Type Subject & Standard')this.value='';" style="color:#666666;">  
	    <input type="submit" name="" value="Find A Tutor" class="subbox">
    </form>
</div>
</div>

<aside class="fourthbox findpart"> -->

<!-- <div id="send_inquiry_popup_home" title="Send us your requirement" class="inquiry_form">
  	<span class="home_requestform_text"> Does your child need specific help? Please submit a request to find the right tutor for you.</span>
  	<div id="inquiry_form_part2" class="dn">
  	<br clear="all"><br>
  	<br clear="all"><br>
  		<span style="color:green;font-size:16px;margin-top:30px;">Thank you for submitting a request to us. We will get back to you soon!</span>
  	</div>
    <form action="send_inquiry" name="frm_home_send_inquiry" id="frm_home_send_inquiry" method="post">  
        <br clear="all"><br>
        <div class="inquiery_form_div" style="width:480px;">
	        <label>Name<span class="required_star">*</span></label>
	        <input type="text" class="textbox4 border_1_white" id="txt_enquirybox_name" name="txt_enquirybox_name" />
        </div>
        <br clear="all"></br>
        <div class="inquiery_form_div" style="width:480px;">
	        <label>Mobile<span class="required_star">*</span> </label>
	        <input type="text" class="textbox4 border_1_white" id="txt_enquirybox_mobile" name="txt_enquirybox_mobile" />
        </div>
        <br clear="all"></br>
        <div style="width:480px !important;" class="inquiery_form_div">
	        <label>Subjects<span class="required_star">*</span></label>
	        <input type="text" name="txt_enquirybox_subjects" id="txt_enquirybox_subjects" class="textbox4 border_1_white error">
	        <input type="submit" style="background-color:#666666;border:1px solid white;" class="popup_button fl-right"  name="submit_request" value="Submit">
        </div>
    	</form>
</div> -->

<!-- <script type="text/javascript">
$(function() {
$( "#dialog" ).dialog({
    open: function() { $(".ui-dialog-titlebar-close").show(); $(".ui-dialog-titlebar").hide(); },
    autoOpen: false,
    modal:true,
    width: "auto",
    height:"auto",
    closeOnEscape: true,
      beforeclose: function (event, ui) { return false; },
      dialogClass: "noclose"
  }).dialog("widget")
      .next(".ui-widget-overlay")
      .css("background", "#000000");
});


$(document).ready(function(){
    $( "#opener" ).click(function(event) {
      event.preventDefault();
        $( "#dialog" ).dialog( "open" ); 
    });
});
</script>
<div class="fl-left" style="margin:12px 0px 0px 50px;" >
     <a id="opener" href="javascript:void(0);"><img src="images/play-circle.png" style="height: 35px; vertical-align: middle; margin-bottom: 7px;"><span style="font-size: 28px; color: rgb(0, 154, 255);"> Click to watch: How it works </span></a>
</div> -->
 <!--<a href="#"><img src="images/play-button.png" alt=""></a>
<a href="#"><img src="images/point2.png" alt=""></a>
<a href="#"><img src="images/point3.png" alt=""></a> -->
<!-- </aside>
<div id="dialog" style="display:none;" title="Introduction">
<a href="javascript:void(0);" onclick="$('#dialog').dialog('destroy');" class="fl-right">X Close</a> <br clear="all">
<iframe width="700" height="400" src="//www.youtube.com/embed/TnhcwPSaFW8" frameborder="0" allowfullscreen></iframe>
</div>

<div style="height:370px;"></div> 
</section>
</div>
</div> -->

	<div class="banner clearfix">
			<div class="container">
			<div class="row "><div class="col-sm-12">
			<div class="flexslider">
				<ul class="slides">
					<li>
						<h1>improve your grades. learn new skills</h1>
					</li>
					<li>
						<h1>The simplest way to hire Tutor</h1>
					</li>
					<li>
						<h1>Join our Network</h1>
					</li>
				</ul>
			</div>
			</div></div>
			</div>

			<div class="col-md-8 col-md-offset-2 col-xs-10 col-xs-offset-1 tmt-form">
				<form class="form-inline" name="frm_tutor_search" id="frm_tutor_search" action="search" method="get"  onsubmit="return validateForm();" >        
	    <!-- <input type="submit" name="" value="Find A Tutor" class="subbox">
    </form>
				<form > --> 
					<h2><span>I am looking for a</span><span class="input-text">
						 <input type="text" class="textbox wt form-control" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="Type Subject & Standard" onFocus="if(this.value=='Type Subject & Standard')this.value='';" style="color:#666666;">  
	   
						<!-- <input type="text" class="form-control" placeholder="What service you are looking for ?"> -->
					</span><span>in</span><span class="form-place">
						<select class="form-control">
							<option selected="selected">Delhi</option>
							<option>Faridabad</option>
							<option>Gurgaon</option>
							<option>Ghaziabad</option>
							<option>Noida</option>
							<option>Greater Noida</option>
						</select> </span></h2>

					<!-- <input type="submit" class="fa-input" value="&#xf002;"> -->
				</form>
			</div>
		</div>

		<div class=" trymytutor-subject-list hidden-xs">
			<div class="container">
				<div id='cssmenu' >
					<ul>
						<li class='has-sub'>
							<a href='#'><span>Test Pre Tutor</span></a>
							<ul>
								<li>
									<a href='#'><span>Sub Product</span></a>
								</li>
								<li class='last'>
									<a href='#'><span>Sub Product</span></a>
								</li>
							</ul>
						</li>
						<li class='has-sub'>
							<a href='#'><span>Science Tutor</span></a>
							<ul>
								<li>
									<a href='#'><span>Sub Product</span></a>
								</li>
								<li class='last'>
									<a href='#'><span>Sub Product</span></a>
								</li>
							</ul>
						</li>
						<li class='has-sub'>
							<a href='#'><span>Math Tutor</span></a>
							<ul>
								<li>
									<a href='#'><span>Sub ProductProductProduct</span></a>
								</li>
								<li class='last'>
									<a href='#'><span>Sub Product</span></a>
								</li>
							</ul>
						</li>
						<li class='has-sub'>
							<a href='#'><span>English Tutor</span></a>
							<ul>
								<li>
									<a href='#'><span>Sub Product</span></a>
								</li>
								<li class='last'>
									<a href='#'><span>Sub Product</span></a>
								</li>
							</ul>
						</li>
						<li class='active has-sub'>
							<a href='#'><span>Language Tutor</span></a>
							<ul>
								<li>
									<a href='#'><span>Product 1</span></a>
								</li>
								<li>
									<a href='#'><span>Product 1</span></a>
								</li>

								<li>
									<a href='#'><span>Product 1</span></a>
								</li>
							</ul>
						</li>

					</ul>
				</div>
			</div>
		</div>

		<div class="how-it-work">
			<div class="container">
				<div class="row">
					<h2  class="tmt-heading ">How it work</h2>
					<p>
						Hire a trusted professional in 3 simple steps
					</p>
				</div>
				<div class="row">
					<div class="col-sm-4 col-xs-12 tmt-step">
						<h3>Step<span>1</span></h3>
						<div class="hvr-float-shadow">
							<i class="fa fa-file-text-o "></i>
						</div>
						<h4>Place a Request</h4>
						<p>
							Book a services in your desirt
						</p>
					</div>

					<div class="col-sm-4 col-xs-12 tmt-step">
						<h3>Step<span>2</span></h3>
						<div class="hvr-float-shadow">
							<i class="fa fa-user"></i>
						</div>
						<h4>Get Quotes</h4>
						<p>
							Our service partners will reach out to you with prices that suit your budget
						</p>
					</div>

					<div class="col-sm-4 col-xs-12 tmt-step">
						<h3>Step<span>3</span></h3>
						<div class="hvr-float-shadow">
							<i class="fa fa-comments-o"></i>
						</div>
						<h4>Hire the best</h4>
						<p>
							Look through the work of verified professionals, chat with them & then hire
						</p>
					</div>
				</div>
			</div>
		</div>
		<div class="why-trymytutor">
			<div class="container">
				<div class="row">
					<h2>Why TryMyTutor?</h2>
					<p>
						Hire a trusted professional in 3 simple steps
					</p>
				</div>
				<div class="row">

					<div class="item  col-md-3 col-xs-12">
						<span class="icon "><i class="fa fa-users"></i></span><h4 class="title">We Match Your Needs</h4>
						<p class="desc">
							From the right professional to the right budget
						</p>
					</div>
					<div class="item col-md-3 col-xs-12">
						<span class="icon"><i class="fa fa-leaf"></i></span><h4 class="title">Trusted Professionals</h4>
						<p class="desc">
							We partner with trusted professionals who meet our high quality standard.
						</p>
					</div>
					<div class="item col-md-3 col-xs-12">
						<span class="icon"><i class="fa fa-laptop"></i></span><h4 class="title">Chat with Professionals</h4>
						<p class="desc">
							Real time messaging feature gets your queries answered promptly
						</p>
					</div>
					<div class="item col-md-3 col-xs-12">
						<span class="icon"><i class="fa fa-check-circle-o"></i></span><h4 class="title">Guaranteed Service</h4>
						<p class="desc">
							We ensure a hassle free process from booking to delivery of the service.
						</p>
					</div>

				</div>
			</div>
		</div>
		