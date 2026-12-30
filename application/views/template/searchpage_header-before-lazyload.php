<!DOCTYPE html>
<html>
<head>
    <title>TryMyTutor | Private tutor in Delhi, Home tutoring | 9911-699-699</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name='Title' content='TryMyTutor | Find best private tutor in delhi and NCR, Home tutoring | Private Tutor in every area of delhi' />
    <meta property="og:title" content="TryMyTutor | Find best private tutor in delhi/NCR | Call 9911-699-699" />
    <meta name='og:description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
    <meta name='description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
    <meta name='keywords' content='Home Tutors in North West Delhi, Home Tutors in Dwarka, Home Tutors in Gurgaon, Home Tutors in Ghaziabad, Home Tutors in Noida, Home Tutors in Lajat Nagar, Home Tutors in Greater Noida, Home Tutors in Greater Kailash, Home Tutors in Vasant Kunj, Home Tutors in R K Puram, Home Tutors in Rohini, Home Tutors in Mayur Vihar, Home Tutors in Hauz Khas,  ib maths tutor in Delhi, IB math tutor in Gurgaon, ib physics tutor in Delhi, IB Physics tutor in Gurgaon, ib chemistry tutor in Delhi, IB chemistry tutor in  Gurgaon, ib home tutor in Delhi, ib home tutor in Gurgaon, ib home tuition.' />
    <meta name='keywords' content='Private Tutor in Delhi, Private Tutor Delhi, Delhi Private Tutor, list of Private Tutor in Delhi, Private Tutor list, Tutorial Private Class in Delhi, Private Tuition in Delhi, Private Tutors in Delhi, Personal Tutor in Delhi, Tuition At Home in Delhi' />
    <?php 
    	$this->load->helper('html');
    	$this->load->helper('url');		
    ?>
    <link rel="stylesheet" href="<?php echo base_url();?>css/contactable.css?v=<?php echo time(); ?>" /> 
    <link rel="stylesheet" type="text/css"  href="<?php echo base_url();?>css/style.css?v=<?php echo time('style.css'); ?>"/>
    <link rel="stylesheet" href="<?php echo base_url();?>css/1.10.2-jquery-ui.css?v=<?php echo time(); ?>" /> 
    <link rel="stylesheet" type="text/css"  href="<?php echo base_url();?>css/jquery.toastmessage.css?v=<?php echo time(); ?>"/>
    <script type="text/javascript" src="<?php echo base_url();?>js/html5.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/tutor.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/validate.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.toastmessage.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.contactable.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo base_url();?>js/1.10.2-jquery-ui.js?v=<?php echo time(); ?>"></script> 
    <script type="text/javascript" src="<?php echo base_url();?>js/timepicker.js?v=<?php echo time(); ?>"></script>
    <link rel="icon" href="<?=base_url()?>/favicon.ico?v=<?php echo time(); ?>" type="image/x-icon">
    <script src="<?php echo base_url();?>js/jquery.form.js?v=<?php echo time(); ?>"></script> <!-- to upload a from using ajax -->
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
</head>
<?php error_reporting(0); ?>
<?php if(empty($_SESSION['search_text'])){
    $_SESSION['search_text'] = "Search";
    } ?>
<body onload="setupBlocks();">
<style>
/*.header_addition a:hover{
    background: #37A954;
    border-radius: 3px;
    padding: 2px;
}*/
</style>

<header class="header2">
    <div class="footer">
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