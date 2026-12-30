<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Mosaddek">
    <meta name="keyword" content="FlatLab, Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">
    <link rel="shortcut icon" href="img/favicon.png">
    <?php $method = $this->router->fetch_method(); 
      $class =  $this->router->fetch_class();

      if($class== "dashboard" && $method == "index")
        $title = "Dashboard ";
      if($class== "tutors" && $method == "index")
        $title = "Tutor Section ";
      else if($class== "leads" && $method == "index")
        $title = "All Lead";
      else if($class== "leads" && $method == "tutor_leads_index")
        $title = "Tutor Lead";
      else if($class== "leads" && $method == "seachNewLeadIndex")
        $title = "New Lead";
      else if($class== "skills" && $method == "skillList")
        $title = "Subject";
      else if($class== "skillcategories" && $method == "skillCategoryList")
        $title = "Subject Category";
      else if($class== "skillsubcategories" && $method == "subCategoryList")
        $title = "Subject SubCategory";
      else if($class== "areapincodes" && $method == "areaPincodeList")
        $title = "Area & Pincode";
      else if($class== "schools" && $method == "schoolList")
        $title = "School";
      else if($class== "utils" && $method == "importTutors")
        $title = "Tutor Settings";
      else if($class== "tutors" && $method == "display_profile")
        $title = "Tutor Profile Section";
      else 
        $title = "";
      ?>

    <title><?php echo $title; ?> - Trymytutor - A Tutor Management Software</title>

    <!-- Bootstrap core CSS -->
    <link href="<?php echo base_url(); ?>css/bootstrap-reset.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>css/bootstrap.min.css" rel="stylesheet">
    <!--external css-->
    <link href="<?php echo base_url(); ?>assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    
    <!-- Custom styles for this template -->
    <!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/bootstrap-datepicker/css/datepicker.css" /> -->
    <!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/nestable/jquery.nestable.css" /> -->
    
    <link href="<?php echo base_url(); ?>assets/advanced-datatable/media/css/demo_table.css" rel="stylesheet" />

	
    <script src="<?php echo base_url(); ?>js/jquery.js"></script>
    <script src="<?php echo base_url(); ?>js/jquery-1.8.3.min.js"></script>
    <script src="<?php echo base_url(); ?>js/bootstrap.min.js"></script>
    <script class="include" type="text/javascript" src="<?php echo base_url(); ?>js/jquery.dcjqaccordion.2.7.js"></script>
    <script src="<?php echo base_url(); ?>js/jquery.scrollTo.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.validate.min.js"></script>
    <script src="<?php echo base_url(); ?>js/respond.min.js" ></script>
    
    <script src="<?php echo base_url(); ?>assets/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <link href="<?php echo base_url(); ?>assets/jquery-ui/jquery-ui-1.10.1.custom.min.css" rel="stylesheet"/> 

    <script type="text/javascript" language="javascript" src="<?php echo base_url(); ?>assets/advanced-datatable/media/js/jquery.dataTables.js"></script>
    <script src="<?php echo base_url(); ?>js/respond.min.js" ></script>
    <script src="<?php echo base_url(); ?>js/bootstrap-pagination-api.js" ></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/bootstrap-datepicker/css/datepicker.css" />

    <!-- For Date time Picker CSS & JS -->
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/bootstrap-datetimepicker/css/datetimepicker.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>css/jquery.qtip.min.css" />
    
    
    <!-- designed by sandeep -->   
    <script src="<?php echo base_url(); ?>js/form-validation-script.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/bootstrap-inputmask/bootstrap-inputmask.min.js"></script>    
    <script type="text/javascript" src="<?php echo base_url(); ?>js/blockui.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/general_functions.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/tutor.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/search-tutor.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>js/lead.js"></script>
    
    <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.qtip.min.js"></script>
    

    <link href="<?php echo base_url(); ?>css/style.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>css/style-responsive.css" rel="stylesheet" />
    <!--common script for all pages-->
    <script src="<?php echo base_url(); ?>js/common-scripts.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD9eOlZNRp7RP4HPwVXci3XUidO67Isaiw&libraries=places&channel=GMPSB_addressselection_v1_cABC"></script>
    <style>
      .pac-container {
        z-index: 99999 !important;
      }
    </style>
  </head>
  <body>
  <section id="container" class="sidebar-closed">
      <!--header start-->
      <input type="hidden" name="base_url" id="base_url" value="<?php echo base_url(); ?>">
      <header class="header white-bg">
            <div class="sidebar-toggle-box">
                <div data-original-title="Toggle Navigation" data-placement="right" class="icon-reorder tooltips"></div>
            </div>
            <!--logo start-->
            <a href="<?php echo base_url(); ?>leads/index" class="logo"><img class="w150" src="<?php echo base_url(); ?>cimage/logo.png"></a>
            <!--logo end-->
            <div class="horizontal-menu navbar-collapse collapse ">
                  <ul class="nav navbar-nav">
                      <li style="<?php if($class == 'dashboatd') echo 'background-color:#EEEEEE'; ?>">
                          <a href="<?php echo base_url(); ?>dashboard">Dashboard</a>
                      </li>
                      <li class="dropdown">
                          <a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" href="#">Raw Contact <b class=" icon-angle-down"></b></a>
                          <ul class="dropdown-menu">
                              <li><a  href="<?php echo base_url(); ?>rawdatas">List</a></li>
                              <li><a  href="<?php echo base_url(); ?>rawdatas/add">Add Record</a></li>
                          </ul>
                      </li>
                      <li style="<?php if($class == 'tutors') echo 'background-color:#EEEEEE'; ?>">
                          <a href="<?php echo base_url(); ?>tutors">Tutors</a>
                      </li>
                      <?php if($_COOKIE['tmt_login_level'] == 1) { ?>
                      <li style="<?php if($method == 'index' && $class == 'leads') echo 'background-color:#EEEEEE'; ?>"><a  href="<?php echo base_url(); ?>leads/index">All Lead</a>
                      </li>
                      <li style="<?php if($method == 'tutor_leads_index' && $class == 'leads') echo 'background-color:#EEEEEE'; ?>"><a  href="<?php echo base_url(); ?>leads/tutor_leads_index" >Tutor Lead</a>
                      </li>
                      <li style="<?php if($method == 'seachNewLeadIndex' && $class == 'leads') echo 'background-color:#EEEEEE'; ?>"><a  href="<?php echo base_url(); ?>leads/seachNewLeadIndex" >New Lead</a>
                      </li>                      
                      <li class="dropdown" style="<?php if($class == 'skills' || $class == 'skillcategories' || $class == 'skillsubcategories' || $class == 'areapincodes' || $class == 'schools' || $class == 'utils') echo 'background-color:#EEEEEE'; ?>">
                          <a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" href="#">Settings <b class=" icon-angle-down"></b></a>
                          <ul class="dropdown-menu">
                          <li><a  href="<?php echo base_url(); ?>skills/skillList">Subjects</a></li>
                          <li><a  href="<?php echo base_url(); ?>skillcategories/skillCategoryList">Subject Category</a></li>
                          <li><a  href="<?php echo base_url(); ?>skillsubcategories/subCategoryList">Subject SubCategory</a></li>
                          <li><a  href="<?php echo base_url(); ?>areapincodes/areaPincodeList">Area & Pincode</a></li>
                          <li><a  href="<?php echo base_url(); ?>schools/schoolList">Schools</a></li>
                          <li><a  href="<?php echo base_url(); ?>utils/schoolsDataScrap">Schools Import</a></li>
                          <li><a  href="<?php echo base_url(); ?>utils/importTutors">Tutor Settings</a></li>
                          <li><a  href="<?php echo base_url(); ?>utils/sms_template_view">SMS Template</a></li>
                          </ul>
                      </li>                      
                      <li class="dropdown">
                          <a data-toggle="dropdown" data-hover="dropdown" class="dropdown-toggle" href="#">Reports <b class=" icon-angle-down"></b></a>
                          <ul class="dropdown-menu">
                          <li><a  href="<?php echo base_url(); ?>reports/paymentCollectionReport">Payment Collection Report</a></li>
                          </ul>
                      </li>
                      <?php } else{
                        ?>
                        <li style="<?php if($method == 'index' && $class == 'leads') echo 'background-color:#EEEEEE'; ?>"><a  href="<?php echo base_url(); ?>leads/index?normal=1" >My Lead</a>
                        </li>
                        <?php
                        } ?>
                      <li style=""><a  href="<?php echo base_url(); ?>Search">Search</a></li>
                  </ul>

              </div>
            <!-- Notifications here -->
            <div class="top-nav ">

                <!--search & user info start-->
                <ul class="nav pull-right top-menu">
                    <!-- user login dropdown start-->
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <!-- <img alt="" src="img/avatar1_small.jpg"> -->
                            <span class="username"><?php echo $_COOKIE['tmt_login_user']; ?></span>
                            <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu extended logout">
                            <div class="log-arrow-up"></div>
                            <?php if($_COOKIE['tmt_login_level'] == 1) { ?><li><a href="<?php echo base_url(); ?>users/change_password"><i class="icon-lock"></i> Change Password</a></li> <?php } ?>
                            <li><a href="<?php echo base_url(); ?>users/user_logout"><i class="icon-key"></i> Log Out</a></li>
                        </ul>
                    </li>
                    <!-- user login dropdown end -->
                </ul>
                <!--search & user info end-->
            </div>
        </header>
      <!--header end-->
      <!--sidebar start-->
      <?php /* $method = $this->router->fetch_method(); 
            $class =  $this->router->fetch_class(); */ ?>
      <!-- <aside>
          <div id="sidebar"  class="nav-collapse ">
              <ul class="sidebar-menu" id="nav-accordion">
                  <li>
                      <a class="" href="index.html">
                          <i class="icon-dashboard"></i>
                          <span>Dashboard</span>
                      </a>
                  </li>

                  <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="icon-laptop"></i>
                          <span>Raw Data</span>
                      </a>
                      <ul class="sub">
                          <li><a  href="<?php echo base_url(); ?>rawdatas">List</a></li>
                          <li><a  href="<?php echo base_url(); ?>rawdatas/add">Add Record</a></li>
                      </ul>
                  </li>

                  <li class="sub-menu">
                      <a href="javascript:;" class="<?php if($class == 'tutors') echo 'active'; ?>" >
                          <i class="icon-book"></i>
                          <span>Tutor</span>
                      </a>
                      <ul class="sub">
                          <li class="<?php if($method == 'index') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>tutors">List</a></li>
                          <li class="<?php if($method == 'add') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>tutors/add">Add Tutor</a></li>
                      </ul>
                  </li>
                  <li class="sub-menu">
                      <a href="javascript:;" class="<?php if($class == 'leads' ) echo 'active'; ?>" >
                          <i class="icon-stackexchange"></i>
                          <span>Leads</span>
                      </a>
                      <ul class="sub">
                          
                      </ul>
                      
                  </li>
                  <li class="sub-menu">
                      <?php $class_included = array("schools","areapincodes","skills","skillcategories","skillsubcategories"); ?>
                      <a href="javascript:;" class="<?php if(in_array($class,$class_included)) echo 'active'; ?>" >
                          <i class="icon-cogs"></i>
                          <span>Settings</span>
                      </a>
                      <ul class="sub">
                          <li class="<?php if($method == 'skillList') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>skills/skillList">Subjects</a></li>
                          <li class="<?php if($method == 'skillCategoryList') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>skillcategories/skillCategoryList">Subject Category</a></li>
                          <li class="<?php if($method == 'subCategoryList') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>skillsubcategories/subCategoryList">Subject SubCategory</a></li>
                          <li class="<?php if($method == 'areaPincodeList') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>areapincodes/areaPincodeList">Area & Pincode</a></li>
                          <li class="<?php if($method == 'schoolList') echo 'active'; ?>"><a  href="<?php echo base_url(); ?>schools/schoolList">Schools</a></li>
                      </ul>
                  </li>
              </ul>
          </div>
      </aside> -->
      // <script type="text/javascript">
      // $(document).ready(function(){
      //       if ($('#sidebar > ul').is(":visible") === true) {
      //           $('#main-content').css({
      //               'margin-left': '0px'
      //           });
      //           $('#sidebar').css({
      //               'margin-left': '-210px'
      //           });
      //           $('#sidebar > ul').hide();
      //           $("#container").addClass("sidebar-closed");
      //       } else {
      //           $('#main-content').css({
      //               'margin-left': '210px'
      //           });
      //           $('#sidebar > ul').show();
      //           $('#sidebar').css({
      //               'margin-left': '0'
      //           });
      //           $("#container").removeClass("sidebar-closed");
      //       }
      // });
      // </script>