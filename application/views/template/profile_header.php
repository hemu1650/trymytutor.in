<!DOCTYPE html>
<html>
<head>
    <title>TryMyTutor | Private tutor in Delhi, Home tutoring | 9911-699-699</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name='Title' content='TryMyTutor | Find best private tutor in delhi and NCR, Home tutoring | Private Tutor in every area of delhi' />
    <meta name='description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance." />
    <meta name='keywords' content='Home Tutors in North West Delhi, Home Tutors in Dwarka, Home Tutors in Gurgaon, Home Tutors in Ghaziabad, Home Tutors in Noida, Home Tutors in Lajat Nagar, Home Tutors in Greater Noida, Home Tutors in Greater Kailash, Home Tutors in Vasant Kunj, Home Tutors in R K Puram, Home Tutors in Rohini, Home Tutors in Mayur Vihar, Home Tutors in Hauz Khas,  ib maths tutor in Delhi, IB math tutor in Gurgaon, ib physics tutor in Delhi, IB Physics tutor in Gurgaon, ib chemistry tutor in Delhi, IB chemistry tutor in  Gurgaon, ib home tutor in Delhi, ib home tutor in Gurgaon, ib home tuition.' />
    <meta name='keywords' content='Private Tutor in Delhi, Private Tutor Delhi, Delhi Private Tutor, list of Private Tutor in Delhi, Private Tutor list, Tutorial Private Class in Delhi, Private Tuition in Delhi, Private Tutors in Delhi, Personal Tutor in Delhi, Tuition At Home in Delhi' />
    <meta property="og:title" content="<?php echo ucwords($profileinfo->full_name); ?>'s profile on Trymytutor.com | Find similar profiles on Trymytutor.com" />
    <?php 
    	$this->load->helper('html');
    	$this->load->helper('url');		
        
        if(!empty($profileinfo->avatar)) {?>
        <meta property="og:image" content="<?php echo base_url()."avatar/".$profileinfo->avatar; ?>?<?php echo time(); ?>"/>
    <?php } else {  ?>
        <meta property="og:image" content="<?php echo base_url()."avatar/tutor-uncle.png"; ?>?<?php echo time(); ?>"/>
    <?php } 
        if(!empty($profileinfo->about_tutor)) { ?>
            <meta property="og:description" content="<?php echo ucfirst($profileinfo->about_tutor); ?>" />
    <?php } ?>
    <link rel="stylesheet" href="<?php echo base_url();?>css/contactable.css" /> 
    <link rel="stylesheet" type="text/css"  href="<?php echo base_url();?>css/style.css"/>
    <link rel="stylesheet" href="<?php echo base_url();?>css/1.10.2-jquery-ui.css" /> 
    <script type="text/javascript" src="<?php echo base_url();?>js/html5.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/tutor.js"></script> 
    <script type="text/javascript" src="<?php echo base_url();?>js/validate.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.min.js"></script>
    <script src="<?php echo base_url();?>js/1.10.2-jquery-ui.js"></script> 
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.contactable.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/timepicker.js"></script>
    <link rel="icon" href="<?=base_url()?>/favicon.ico" type="image/x-icon">
    <!-- To arrange profile boxes in search result -->
    <script type="text/javascript">
    $(document).ready(function(){
        $('#masonry_div').isotope({
          itemSelector : '.dolorbox',
          layoutMode : 'masonry',
            masonry: {
                columnWidth: 240
            } 
        });
    });
    </script>
    
    <div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = "//connect.facebook.net/en_US/all.js#xfbml=1&appId=622197551140159";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
    </script>  

    <!-- Google Code for inquiry page Conversion Page -->
    <script type="text/javascript">
    /* <![CDATA[ */
    var google_conversion_id = 972462318;
    var google_conversion_language = "en";
    var google_conversion_format = "3";
    var google_conversion_color = "ffffff";
    var google_conversion_label = "7MasCMK9uggQ7rHazwM";
    var google_remarketing_only = false;
    /* ]]> */
    </script>
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
    </script>
    <noscript>
    <div style="display:inline;">
    <img height="1" width="1" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/972462318/?label=7MasCMK9uggQ7rHazwM&amp;guid=ON&amp;script=0"/>
    </div>
    </noscript>
  
</head>
<?php error_reporting(0); ?>
<?php if(empty($_SESSION['search_text'])){
    $_SESSION['search_text'] = "Search";
    } ?>
<body onload="setupBlocks();">
<header class="header2">
    <div class="footer" style="margin-left:220px;">
        <aside class="fl-left">
            <a href="<?php echo base_url(); ?>home"><img src="<?php echo base_url();?>images/logo-with-border.png" alt="trymytutor home" style="width:150px;margin-top:-5px;"></a>
        </aside>
        <div class="fl-left">
            <img src="<?php echo base_url(); ?>images/call.png" style="height:25px;margin:0px 10px 0px 30px;" /><span style="font-size: 24px; vertical-align: text-bottom;">9911-699-699</span>
        </div>
        <div class="fl-right" style="font-size:16px;margin-top:5px;">
            <a href="<?php echo base_url(); ?>info/aboutus">About Us </a>  |
            <a href="https://blog.trymytutor.com">Blog </a>  |
            <a href="<?php echo base_url(); ?>search">Search Tutor</a>  |   
            <a href="<?php echo base_url(); ?>tutor/login">Are you tutor? </a>  |   
            <a href="<?php echo base_url(); ?>info/faq">FAQ </a>  |      
            <a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
        </div>
    </div>
    <div id="contact"></div>  <!-- Quick Inquiry form -->
</header>
<!-- <header class="header2">
    <div class="footer">
        <aside class="fl-left">
            <a href="<?php echo base_url(); ?>home"><img src="<?php echo base_url();?>images/text2.png" alt="trymytutor home" style="width:150px;margin-top:-10px;"></a>
        </aside>
        <div class="fl-left">
            <img src="<?php echo base_url(); ?>images/call.png" style="height:25px;margin:0px 10px 0px 30px;" /><span style="font-size: 24px; vertical-align: text-bottom;">9911-699-699</span>
        </div>
        <div class="fl-right" style="font-size:16px;margin-top:5px;">
            <a href="<?php echo base_url(); ?>info/aboutus">About Us </a>  |   
            <a href="<?php echo base_url(); ?>search">Search Tutor</a>  |   
            <a href="<?php echo base_url(); ?>tutor/login">Are you tutor? </a>  |   
            <a href="<?php echo base_url(); ?>info/faq">FAQ </a>  |      
            <a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
        </div>
    </div>
    <div id="contact"></div>  <!-- Quick Inquiry form 
</header> -->