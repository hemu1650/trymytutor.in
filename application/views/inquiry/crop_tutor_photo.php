  <?php
          $size=getimagesize($upload_data["full_path"]);
          $actualwidth=$size['0'];
          $actualheight=$size['1'];
          
          //$ratio=($actualwidth/$actualheight);
          
          $displaywidth  = $actualwidth;
          $displayheight = $actualheight;
          
          if($actualwidth>=600){           
            $displaywidth="600";
            $displayheight=($displaywidth*($actualheight/$actualwidth)); 
          }
          $width_ratio = $actualwidth/$displaywidth;
          $height_ratio = $actualheight/$displayheight;

          $data_img = array();
          $data_img[] = $displaywidth;
          $data_img[] = $displayheight;

          $pre_select = min($data_img)-40;
          
  ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Crop Image</title>
    <meta name="description" content="" />
    <meta name="author" content="Trymytutor" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <link rel='stylesheet' href='<?php echo base_url(); ?>css/style.css' type='text/css' /> -->
    <link rel='stylesheet' href='<?php echo base_url(); ?>css/crop/jquery.Jcrop.css' type='text/css' />
    <link href="<?php echo base_url(); ?>assets/inquiry/css/font-awesome.css" rel='stylesheet' type='text/css' />
    <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/bootstrap.min.css">
    <link href="<?php echo base_url(); ?>assets/inquiry/css/skin.css" rel='stylesheet' type='text/css' />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/styles.css" type="text/css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/inquiry/css/responsive.css" type="text/css">
    <link href='http://fonts.googleapis.com/css?family=Open+Sans+Condensed:700,300,300italic' rel='stylesheet' type='text/css'>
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

        <div class="col-sm-offset-3 col-sm-8 wrapper-form" style="overflow:scroll;margin:50px; height:<?php echo $displayheight+200; ?>px; width:<?php echo $displaywidth; ?>px;">
          
            <form action="doCropping" method="POST">
            <br clear="all">
                <br>
                <img style="width:<?php echo $displaywidth; ?>px;height:<?php echo $displayheight; ?>px;border:2px solid grey;border-radius:10px;" src='<?php echo base_url().'software/admin/avatar/'.$upload_data['orig_name']; ?>' id='cropbox'>
                <input type='hidden' id='x' name='x' />
                <input type='hidden' id='y' name='y' />
                <input type='hidden' id='w' name='w' />
                <input type='hidden' id='h' name='h' />
                <input type='hidden' id='wr' name='wr' value='<?=$width_ratio?>' />
                <input type='hidden' id='hr' name='hr' value='<?=$height_ratio?>' />
                <input type='hidden' id='source_image' name='source_image' value='<?php echo $upload_data["full_path"]; ?>' />
                <input type='hidden' id='source_path' name='source_path' value='<?php echo $upload_data["file_path"]; ?>' />
                <input type='hidden' id='hd_tutor_id' name='hd_tutor_id' value='<?php echo $tutor_id; ?>' />
                <input type='hidden' id='hd_profile_pic_name' name='hd_profile_pic_name' value='<?php echo $profile_pic_name; ?>' />
                <br clear="all">
                <br>
                <button class='btn btn-success phn' type='submit'>Crop & Save</button>
             	<br clear="all">
                <br>
            </form>
                <div class="navbar-fixed-bottom link-div">
                  <a class="previous lt-arrow-align mob" onclick="goBack()"><i class=" fa fa-arrow-left"></i><i> Back</i></a>
                </div>
        </div>
      </div>
      </div>

  <!-- <script src="<?php echo base_url(); ?>assets/inquiry/js/jquery.js"></script>
    <script src="<?php echo base_url(); ?>assets/inquiry/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/inquiry/js/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
      <link href="<?php echo base_url(); ?>assets/inquiry/css/jquery-ui-1.10.1.custom.min.css" rel="stylesheet"/>
    <script src="<?php echo base_url(); ?>assets/inquiry/js/script.js"></script>
    <script src="<?php echo base_url(); ?>assets/inquiry/js/tutor-form.js" type="text/javascript"></script> -->
    <script src='<?php echo base_url(); ?>js/crop/jquery.min.js'></script>
    <script src='<?php echo base_url(); ?>js/crop/jquery.Jcrop.js'></script>
  <script type='text/javascript'>
   
    $(function(){

      var pre_select = <?= $pre_select ?>;
      if ($(window).width() < 767){
          var actwidth  = <?= $actualwidth ?>;
          var actheight = <?= $actualheight ?>;
          var hei = ($(window).height()-150);
          var wid =  ((actwidth/actheight)*hei);
          if(wid<hei){
            pre_select = (wid-10);
          }else{
            pre_select = (hei-10);
          }
      }
   
      $('#cropbox').Jcrop({
        
        setSelect: [10, pre_select, pre_select, 10],
        aspectRatio: 1,
        minSize: [ 120, 120 ],
        onSelect: updateCoords
      });
   
    });
   
    function updateCoords(c)
    {
      $('#x').val(c.x);
      $('#y').val(c.y);
      $('#w').val(c.w);
      $('#h').val(c.h);
    };
   
    function checkCoords()
    {
      if (parseInt($('#w').val())) return true;
      alert('Please select a crop region then press submit.');
      return false;
    };

    $(document).ready(function(){
      if ($(window).height() < 600){
          var actualwidth  = <?= $actualwidth ?>;
          var actualheight = <?= $actualheight ?>;
          var height = ($(window).height()-150);
          var width =  ((actualwidth/actualheight)*height);
          $('#cropbox').css({
             'width' : width,
             'height' : height
          });

          $('#wr').val(actualwidth/width);
          $('#hr').val(actualheight/height);
      }
    });
    function goBack() {
      window.history.back();
    }

   
  </script>