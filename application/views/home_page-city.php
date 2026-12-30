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

$.vegas('slideshow', {
  delay:8000,
  backgrounds:[
    { src:'images/kids2.jpg', fade:1000 },
    { src:'images/kids21.jpg', fade:1000 },
    { src:'images/kids23.jpg', fade:1000 },  
    { src:'images/kids33.jpg', fade:1000 },
    { src:'images/kids24.jpg', fade:1000 },
    { src:'images/kids31.jpg', fade:1000 },  
    { src:'images/kids11.jpg', fade:1000 }      
    
  ]
});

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
</script>
<br clear="left">
<div id="wrapper">
<!-- <img style="width:350px;position:absolute;z-index:-10;margin-left:20px;" src="images/.png"> -->
<section class="middle" style="float:right;">
<!-- <h1><img src="images/text3.png" alt=""></h1> -->
<h1><img src="images/text3.png" alt="" ></h1>
<p style="font-size:24px;margin:0px 0px 10px 160px;">No.1 Platform to find high quality private tutors</p>
<div class="findbox">
<div class="findpart">
	<form name="frm_tutor_search" id="frm_tutor_search" action="search" method="get"  onsubmit="return validateForm();" >        
	    <input type="text" class="textbox wt" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="Type Subject & Standard" onFocus="if(this.value=='Type Subject & Standard')this.value='';" style="color:#666666;">  
	    <input type="submit" name="" value="Find A Tutor" class="subbox">
    </form>
</div>
</div>

<aside class="fourthbox findpart">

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

<script type="text/javascript">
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

$(function() {
$( "#select_city" ).dialog({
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
  $( "#select_city" ).dialog( "open" ); 

    $( "#opener" ).click(function(event) {
      event.preventDefault();
        $( "#dialog" ).dialog( "open" ); 
    });
});
</script>
<div class="fl-left" style="margin:12px 0px 0px 50px;" >
     <a id="opener" href="javascript:void(0);"><img src="images/play-circle.png" style="height: 35px; vertical-align: middle; margin-bottom: 7px;"><span style="font-size: 28px; color: rgb(0, 154, 255);"> Click to watch: How it works </span></a>
</div>
 <!--<a href="#"><img src="images/play-button.png" alt=""></a>
<a href="#"><img src="images/point2.png" alt=""></a>
<a href="#"><img src="images/point3.png" alt=""></a> -->
</aside>
<div id="dialog" style="display:none;" title="Introduction">
<a href="javascript:void(0);" onclick="$('#dialog').dialog('destroy');" class="fl-right">X Close</a> <br clear="all">
<iframe width="700" height="400" src="//www.youtube.com/embed/TnhcwPSaFW8" frameborder="0" allowfullscreen></iframe>
</div>

<div id="select_city" style="display:none;" class="findpart" title="Select City">
<h1><label>Select Your City</label></h1>
<br clear="all">
<select class="textbox">
    <option>Delhi</option>
    <option>Kanpur</option>
</select>
</div>

<div style="height:370px;"></div> 
</section>
</div>
</div>