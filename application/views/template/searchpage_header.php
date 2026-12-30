<!DOCTYPE html>
<html>
<head>
    <title>TryMyTutor; Indian Tutors at Affordable Price, Online, At-Home tuition | 9911-699-699</title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name='Title' content='TryMyTutor | Find best private tutor in delhi and NCR, Home tutoring | Private Tutor in every area of delhi' />
    <meta property="og:title" content="TryMyTutor | Find best Indian Private Tutors, Online, Offline, 9911-699-699" />
    <meta name='og:description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
    <meta name='description' content="Trymytutor helps you to find best private tutor in delhi/NCR. Call 9911-699-699 for further assistance" />
    <meta name='keywords' content='Home Tutors in North West Delhi, Home Tutors in Dwarka, Home Tutors in Gurgaon, Home Tutors in Ghaziabad, Home Tutors in Noida, Home Tutors in Lajat Nagar, Home Tutors in Greater Noida, Home Tutors in Greater Kailash, Home Tutors in Vasant Kunj, Home Tutors in R K Puram, Home Tutors in Rohini, Home Tutors in Mayur Vihar, Home Tutors in Hauz Khas,  ib maths tutor in Delhi, IB math tutor in Gurgaon, ib physics tutor in Delhi, IB Physics tutor in Gurgaon, ib chemistry tutor in Delhi, IB chemistry tutor in  Gurgaon, ib home tutor in Delhi, ib home tutor in Gurgaon, ib home tuition.' />
    <meta name='keywords' content='Private Tutor in Delhi, Private Tutor Delhi, Delhi Private Tutor, list of Private Tutor in Delhi, Private Tutor list, Tutorial Private Class in Delhi, Private Tuition in Delhi, Private Tutors in Delhi, Personal Tutor in Delhi, Tuition At Home in Delhi' />
    <?php 
    	$this->load->helper('html');
    	$this->load->helper('url');		
    ?>
    <link rel="stylesheet" href="<?php echo base_url();?>css/contactable.css" /> 
    <link rel="stylesheet" type="text/css"  href="<?php echo base_url();?>css/style.css"/>
    <link rel="stylesheet" href="<?php echo base_url();?>css/1.10.2-jquery-ui.css" /> 
    <script type="text/javascript" src="<?php echo base_url();?>js/html5.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/tutor.js?v=<?php echo time(); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/validate.js"></script>
    <!-- <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.js"></script>
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.isotope.min.js"></script> -->
    <script type="text/javascript" src="<?php echo base_url();?>js/jquery.contactable.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo base_url();?>js/1.10.2-jquery-ui.js?v=<?php echo time(); ?>"></script> 
    <script type="text/javascript" src="<?php echo base_url();?>js/timepicker.js?v=<?php echo time(); ?>"></script>
    <link rel="icon" href="<?=base_url()?>/favicon.ico" type="image/x-icon">
    <script src="<?php echo base_url();?>js/jquery.form.js"></script> <!-- to upload a from using ajax -->
    <!-- To arrange profile boxes in search result -->
    <script type="text/javascript">
    $(document).ready(function(){
        $(window).scroll(function(){
            if ($(window).scrollTop() > 1200 ){
                if($("#stop_further_lazyload").val() == 0){
                    load_new_profiles();
                }  else {
                    $("#msg_search_limit").show();
                }              
            }
        });
    });
    function load_new_profiles(){
        var lazyload_request_status = parseInt($("#lazyload_request_status").val());
        if(lazyload_request_status == 0) {
            $("#lazyload_request_status").val(1);
            var record_start_from =parseInt($("#selection_start_from").val());
            $("#img_lazy_load").show();
            $.ajax({
                    type: "GET",
                    url: "search/getDataForLazyLoad",
                    data: {record_start_from:record_start_from},
                    success: function(data){
                        if(data == ""){
                            $("#stop_further_lazyload").val(1);
                        }
                        $("#selection_start_from").val(record_start_from+(12*1));
                        $("#search_content:last").append(data);
                        $("#img_lazy_load").hide();
                        $("#lazyload_request_status").val(0);
                    }
                });
        }
    }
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

    <!-- Google Code for inquiry page Conversion Page 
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
    <div style="display:none;">
    <img height="0" width="0" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/972462318/?label=7MasCMK9uggQ7rHazwM&amp;guid=ON&amp;script=0"/>
    </div>
    </noscript> -->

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
            <a href="<?php echo base_url(); ?>inquiry/tutor">Are you tutor? </a>  |   
            <a href="<?php echo base_url(); ?>info/faq">FAQ </a>  |      
            <a href="<?php echo base_url(); ?>info/contactus">Contact Us </a>
        </div>
    </div>
    <div id="contact"></div>  <!-- Quick Inquiry form -->
</header>