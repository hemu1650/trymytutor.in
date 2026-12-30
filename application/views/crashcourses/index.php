<!DOCTYPE HTML>
<html>
<head>
<title>TryMyTutor</title>
<link href="css/style-crashcourse.css" rel="stylesheet" type="text/css" media="all" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href='http://fonts.googleapis.com/css?family=Montserrat+Alternates' rel='stylesheet' type='text/css'>
<script src="js/jquery.min.js"></script> 	
<script>
$(document).ready(function(){
  $("#dropmenu").click(function(){
    $("#dropmenudown").toggle();
  });
});
</script>
</head>
<body>
 
		<div class="total-box">
				<div class="total">
					<div class="header_top">
					<img id="dropmenu" class="mob_menu" src="images/menu.png" width="35" height="35"/>
					<ul class="follow_icon">
							<li><a href="#" style="opacity: 1;"><img src="images/fb.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/tw.png" alt=""></a></li>
							<li><a href="#" style="opacity: 1;"><img src="images/rss.png" alt=""></a></li>
						</ul>
				     	<div id="dropmenudown" class="menu">
				     		<ul>
						    	<li class="active"><a href="http://trymytutor.com/crashcourse">Home</a></li>
						    	<li><a href="http://trymytutor.com/info/aboutus">About</a></li>
						    	<li><a href="http://blog.trymytutor.com">blog</a></li>
						    	<li><a href="http://trymytutor.com/search">Search Tutor</a></li>
						    	<li><a href="http://trymytutor.com/tutor/login">Are You Tutor?</a></li>
						    	<li><a href="http://trymytutor.com/info/faq">FAQ's</a></li>
						    	<li><a href="http://trymytutor.com/info/contactus">Contact</a></li>
						    	<div class="clear"></div>
			     			</ul>
				     	</div>
				     	
		     			<div class="clear"></div>
		     	</div>
			     <div class="header-bottom">
					 <div class="logo">
						<h1><a href="http://trymytutor.com"><img src="images/companylogo.png"/></a></h1>
					 </div>
					<div class="search">
						   <h2><table>
						   <tr>
						   <td>
						   <img src="images/phone.png" width="35" height="35"/>
						   </td>
						   <td style="font-size:26px"><span>&nbsp;8447768866</span></td></tr>
						   </table></h2>
					</div>
					<div class="clear"></div> 
				</div>
			</div>	
		</div>

		
		<!--header end-->

	<div class="header-bottom" style="background: rgb(111, 196, 255);"><h3>IMPROVE YOUR GRADES, LEARN NEW SKILLS</h3></div>
	<div class="banner-box">
		<div class="wrap">
			<div class="main-top">
				<div class="main">
					<div id="form1" class="banner">
						<div class="form">
						<h5>Register Now!</h5>
						<form method="post" id="frm_search_send_inquiry" name="frm_search_send_inquiry" action="crashcourse/SubmitInquiry" >  
						<ul>
						<li><input type="text" name="txt_enquirybox_name" placeholder="Enter Your Name" id="txt_enquirybox_name" class="textbox4"></li>
						<li><input type="text" name="txt_enquirybox_mobile" placeholder="Enter Your Mobile" id="txt_enquirybox_mobile" class="textbox4"></li>
						<li><input type="text" name="txt_enquirybox_location" placeholder="Location" id="txt_enquirybox_location" class="textbox4"></li>
						<li><input name="txt_enquirybox_class"  placeholder="Class" type="text"/></li>
						<li><input type="text" value="" placeholder="Enter Your Subject" name="txt_enquirybox_subjects" id="txt_enquirybox_subjects" class="textbox4"></li>
						<li><input class="submit" onclick="validateForm();" type="button" name="btnsubmit" value="Submit"></li>
						</ul>
						</form>
						</div>
					</div>
					<div class="section-top">
						<div class="col_1_of_3 span_1_of_3">
							<div class="title-img">
								<div class="title"></div>
									<div class="title-desc"><p>Get a Crash Course Revise your Syllabus.</p></div>
									<div class="clear"></div> 
							</div>
							<img src="images/1.jpg" width="100%" height="150">
							<p class="desc1">Accounts, Economics, Statistics
										    <br>Physics, Chemistry, Maths, Biology
											<br>Maths, Science, Social Studies
											<br>Business Studies, Entrepreneurship
											<br>English, French, German & Spanish</p>
							</div>
						<div class="col_1_of_3 span_1_of_3">
							<div class="title-img1">
								<div class="title"></div>
									<div class="title-desc"><p>Find The Best Home Tutor in the National Capital Region.</p></div>
									<div class="clear"></div> 
							</div>
							<img src="images/3.jpg" width="100%" height="150">
							<p class="desc1">CBSE, ICSE, IB, IGCSE, AP Level
								<br>Dance, Music, Insturments & Sports Tutors 
								<br>Delhi, Gurgaon, Faridabad, Noida, Ghaziabad.
								<br>Certified, Verified & Result Oriented Tutors</p>
						</div>
						<div class="col_1_of_3 span_1_of_3">
							<div class="title-img2">
								<div class="title"></div>
								<div class="title-desc"><p>Discuss and clear your Doubts Individually.</p></div>
									<div class="clear"></div> 
							</div>
							<img src="images/4.jpg" width="100%" height="150">
							<p class="desc1">We help Students to Score 100% Marks in their Exams. Personal & Private teacher provide one-on-one attention. With important Exam Tips & Doubt Clearing Session.</p>
						</div>
						<div class="clear"></div> 
					</div>
					<script>			
					function validateForm() {
						var x = document.forms["frm_search_send_inquiry"]["txt_enquirybox_name"].value;
						if (x==null || x=="") {
							alert("Name must be filled out");
							return false;
						}						
						var c = document.forms["frm_search_send_inquiry"]["txt_enquirybox_mobile"].value;
						if (c==null || c=="") {
							alert("Mobile Number must be filled out");
							return false;
						}

						if(/^\d+$/.test(c)) {
						 //proceed with rest of code
						}
						else {
						 alert("Please enter digits only.");
						 return false;
						}

						if (c!='' && c.length!=10) {
							alert("Mobile Number must of 10 digit.");
							return false;
						}

						var d = document.forms["frm_search_send_inquiry"]["txt_enquirybox_location"].value;
						if (d==null || d=="") {
							alert("Location must be filled out");
							return false;
						}
						var e = document.forms["frm_search_send_inquiry"]["txt_enquirybox_class"].value;
						if (e==null || e=="") {
							alert("Class must be filled out");
							return false;
						}
						var f = document.forms["frm_search_send_inquiry"]["txt_enquirybox_subjects"].value;
						if (f==null || f=="") {
							alert("Subject must be filled out");
							return false;
						}
						document.getElementById("frm_search_send_inquiry").submit();
						
					}
	
					</script>
				</div>
			</div>
			<div style="height:20px"></div>
		</div>
	    
	</div>
	<div class="wrap">
		   <div class="copy-right">
			<p><a href="#">
</a></p>
			</div>
		</div>
</body>
</html>

    	
    	
            