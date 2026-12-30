<script type="text/javascript">



  var _gaq = _gaq || [];

  _gaq.push(['_setAccount', 'UA-43688115-1']);

  _gaq.push(['_trackPageview']);



  (function() {

    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;

    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';

    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);

  })();



</script>

<?php $this->load->helper('form'); ?>

<div id="wrapper" >

    <section class="middle">

    <aside class="innertop"></aside>

    <div class="innermid">

        <input type="hidden" name="hd_height" id="hd_height" value="0" />

        <div class="inner_findpart">

            <form name="frm_tutor_search" id="frm_tutor_search" action="search" method="get">        

                <input type="text" class="textbox wt" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="<?php if(empty($_GET['tutor_for'])) echo "Type Subject & Standard"; else echo $_GET['tutor_for']; ?>" onFocus="if(this.value=='Type Subject & Standard')this.value='';">

                <input type="submit" name="" value="Find A Tutor" class="subbox">

            </form>

        </div>

        <br clear="all"><br>

    <?php

    ?>

<?php if(!empty($tutors)) { 

        $central_delhi = explode(",","110001,110002,110004,110006,110011,110055");

        $east_delhi = explode(",","110031,110051,110091,110092,110096,110032,110053,110093,110094,110095");

        $north_delhi = explode(",", "110033,110036,110039,110040,110042,110056,110071,110007,110009,110052,110054,110084");

        $south_delhi = explode(",","110020,110025,110044,110047,110048,110065,110076,110003,110013,110014,110019,110024,110049,110016,110017,110021,110022,110023,110029,110030,110062,110068,110037,110038,110057,110061,110066,110067,110070,110074");

        $west_delhi = explode(",","110074,110010,110018,110026,110027,110043,110045,110046,110058,110059,110063,110064,110072,110073,110075,110077,110078,110082,110083,110087,110008,110012,110015,110028,110060");

        $north_west_delhi = explode(",","110034,110035,110041,110081,110085,110086,110088,110089");

        $gurgaon = explode(",","121104,121101,121102,122003,122004,122006,122008,122009,122010,122011,122015,122016,122017,122018,122050,122051,122101,122102,122103,122104,122105,122106,122107,122108,122211,122508,123003,123413,123414,123502,123504,123505,123506");

        $faridabad = explode(",","121001,121002,121003,121004,121005,121006,121007,121008,121009,121010,121011,121101,121103,121106");

        $noida_areas_list = explode(",","201008,201301,201302,201303,201304,201305,201307,201309,201310,203131,203135,203141,203155,203201,203202,203203,203207,203208,203209,201306,201308");

        $ghaziabad = explode(",","201001,201002,201003,201004,201005,201007,201009,201010,201011,201012,201013,201014,201016,201102,201201,201204,201206,245101,245201,245301,245304");

    ?>

    <div id="masonry_div" style="margin-left:12px;width:1000px;">
        <input type="hidden" name="selection_start_from" id="selection_start_from" value="12">
        <input type="hidden" name="lazyload_request_status" id="lazyload_request_status" value="0">
        <input type="hidden" name="stop_further_lazyload" id="stop_further_lazyload" value="0">
        <div id="search_content"> 
            <?php  foreach($tutors as $tutor) { ?>
            <?php  $hidden= array("hd_tutor_id"=> $tutor['id']); 
                echo form_open('tutor/detail/'.$tutor['id'].'/'.Tutor_model::formatTutorName($tutor['full_name']),'',$hidden); 
            ?>  <div class="dolorbox" style="height:442px;margin-right:21px; margin-bottom:20px;border:solid #bfbfbf 1px;">

                    <div class="box1 fl-left">

                        <!-- For Profile Picture -->

                        <?php if(empty($tutor['avatar'])){

                            $profile_pic="default3.png";

                        } else {

                            $profile_pic=$tutor['avatar'];

                        } ?>

                        

                        <div class="circular fl-left" style="margin:15px 15px 15px 20px;background:url('<?php echo base_url()."avatar/".$profile_pic; ?>?<?php echo time(); ?>');"></div>                    

                        <!-- For Subjects display  -->    

                        <?php $skill = str_split($tutor['subject_string'],120);

                            if($_SESSION['search_text'] == "Search"){

                                $first_skill = "";

                            } else {

                                $first_skill = "<b>".$_SESSION['search_text']."</b> , ";

                            }

                            // Prepare Introduction profile text

                            if(!empty($tutor['about_tutor'])){

                                if(strlen($tutor['about_tutor']) > 200){

                                    //$tutor_intro = str_split($tutor['about_tutor'],200);    

                                    $tutor_intro = strip_tags($tutor['about_tutor']);

                                } else{

                                    $tutor_intro = strip_tags($tutor['about_tutor']);

                                }                        

                            } else {

                                $tutor_intro = "";

                            }

                            // Find the zones from pincodes

                            $cd = $ed = $nd = $sd = $wd = $nwd = $grgn = $frd = $noida =  $gz = 0;

                            $areas = explode(",",$tutor['covering_areas']);

                            $zone_list = "";

                            foreach($areas as $area){

                                if($cd == 0){

                                    $result = in_array($area, $central_delhi);    

                                    if(!empty($result)){

                                        $zone_list .= " Central Delhi, ";

                                        $cd =1;

                                    }                                

                                }

                                if($ed == 0){

                                    $result = in_array($area, $east_delhi);    

                                    if(!empty($result)){

                                        $zone_list .= " East Delhi, ";

                                        $ed =1;

                                    }                            

                                }

                                if($nd == 0){

                                    $result = in_array($area, $north_delhi); 

                                    if(!empty($result)){

                                        $zone_list .= " North Delhi, ";    

                                        $nd =1;

                                    }                            

                                }  

                                if($sd == 0){

                                    $result = in_array($area, $south_delhi);    

                                    if(!empty($result)){

                                        $zone_list .= " South Delhi, ";    

                                        $sd =1;

                                    }                            

                                }

                                if($wd == 0){

                                    $result = in_array($area, $west_delhi);    

                                    if(!empty($result)){

                                        $zone_list .= " West Delhi, ";    

                                        $wd =1;

                                    }                            

                                }

                                if($nwd == 0){

                                    $result = in_array($area, $north_west_delhi);    

                                    if(!empty($result)){

                                        $zone_list .= " North West Delhi, ";    

                                        $nwd = 1;

                                    }                            

                                }

                                if($grgn == 0){

                                    $result = in_array($area, $gurgaon);    

                                    if(!empty($result)){

                                        $zone_list .= " Gurgaon, ";    

                                        $grgn = 1;

                                    }                            

                                }

                                if($frd == 0){

                                    $result = in_array($area, $faridabad);    

                                    if(!empty($result)){

                                        $zone_list .= " Faridabad, ";    

                                        $frd = 1;

                                    }                            

                                }

                                if($noida == 0){

                                    $result = in_array($area, $noida_areas_list);    

                                    if(!empty($result)){

                                        $zone_list .= " Noida, ";    

                                        $noida = 1;

                                    }                            

                                }

                                if($gz == 0){

                                    $result = in_array($area, $ghaziabad);    

                                    if(!empty($result)){

                                        $zone_list .= " Ghaziabad, ";    

                                        $gz = 1;

                                    }                            

                                }

                            }

                        ?>

                        <div style="margin-left:5px;height:312px;">

                            <div><h1 style="text-align:left;"><?php echo Tutor_model::formatTutorName($tutor['full_name']); ?></h1></div> <!-- <?php echo ucwords(strtolower($tutor['full_name'])); ?> -->

                            <?php if($tutor['tmt_verified'] == 1) { ?>

                            <div class="ribbon-wrapper-green"><div class="ribbon-green">VERIFIED</div></div>

                            <!-- <div style="font-size:16px;color:green;"><img src="./images/verified.png" class="srch_page_icon">TMT Verified</div>  -->

                            <?php } 

                            if($tutor['student_taught'] > 0){

                            ?>

                            <div style="font-size:16px;color:#3c3c3c;"><img src="./images/statistic.png" class="srch_page_icon"><b><?php echo $tutor['student_taught']; ?>+</b> Students taught</div>

                       <?php } ?>

                       <?php if(is_numeric($tutor['teaching_since'])){ ?>
                       <div style="font-size:16px;color:#3c3c3c;"><img src="./images/experience.png" class="srch_page_icon"><b><?php echo date("Y")-$tutor['teaching_since']; ?>+</b> years of experience</div>
                       <?php } ?>
                       
                       <?php

                            if(!empty($zone_list)) {  ?>

                            <div style="font-size:16px;color:#3c3c3c;"><img src="./images/location-map.png" class="srch_page_icon"><?php echo substr($zone_list,0,-2); ?></div>

                            <?php } ?>

                            <?php 

                                $read_more_link = base_url()."tutor/detail/".$tutor['id']."/".Tutor_model::formatTutorName($tutor['full_name']);

                                if(strlen($tutor_intro) > 200){

                                    $tutor_intro_part = str_split($tutor_intro,200);

                                    $tutor_intro = ucfirst($tutor_intro_part[0])."<a class='more_link' href=".$read_more_link." >...read more</a>";

                                } else {

                                    $tutor_intro = ucfirst($tutor_intro );

                                }



                                    

                            ?>

                            <div class="fl-left" style="font-size:16px;color:#3c3c3c;width:260px;"><?php echo $tutor_intro; ?><br /><br /></div>

                        </div>

                        

                        <span style="height:61px;"><strong>Teaching</strong><?php echo $first_skill.$skill[0]."<a class='more_link' href=".$read_more_link." >...read more</a>"; ?> </span>

                        <!-- <span class="bg"><strong>Available in (pincodes) </strong><?php echo $tutor['covering_areas']; ?> </span> -->

                    </div>

                    

                   <!--  <div class="box2 "><?php echo ucfirst($tutor_intro); ?></div> -->

                    <div class="box3"><span><button type="submit" name="view_detail" class="view_detail_btn">View Detail</button>&nbsp;&nbsp;&nbsp;<button type="button" class="view_detail_btn send_us_inquiry_btn" value="<?php echo base_url()."tutor/detail/".$tutor['id']."/".Tutor_model::formatTutorName($tutor['full_name']); ?>" >Hire tutor</button></span></div>



                    </form>

                </div>
            <?php   } // Foreach loop ends  ?>
        </div>
        <br clear="all">
        <div id="img_lazy_load" class="dn">
            <div style="height:100px;margin-right: 21px; margin-bottom: 20px; border: 1px solid rgb(191, 191, 191);" class="dolorbox">    
                <img style="margin-left:110px;margin-top:40px;"  alt="Loading Profile" src="<?php echo base_url(); ?>images/lazyloader.GIF">             
            </div>
            <div style="height:100px;margin-right: 21px; margin-bottom: 20px; border: 1px solid rgb(191, 191, 191);" class="dolorbox">    
                <img  style="margin-left:110px;margin-top:40px;" class="" alt="Loading Profile" src="<?php echo base_url(); ?>images/lazyloader.GIF">             
            </div>
        </div>

    </div> <!-- masonary div --> 
    
    <div id="msg_search_limit" style="background:#fff;width:900px;border-radius:5px;margin-left:30px;text-align:center;" class="inquiry_form fl-left dn">
        <span style="width:800px;margin-top:5px;color:black;font-size:16px;color:gray;">All search results are shown</span>
    </div>        
    <br clear="all"><br />
    <div style="background:#fff;width:900px;border-radius:5px;margin-left:30px;text-align:center;" class="inquiry_form fl-left">
        <label style="width:800px;margin-top:10px;color:black;">If you still do not find perfect tutor.&nbsp;&nbsp;<button class="view_detail_btn send_us_inquiry_btn" type="button">Send us inquiry</button></label>
    </div>
<?php   } else { ?>

          

            <div id="search_tips" class="inquiry_form fl-left" style="background:#fff;width:440px;border-radius:5px;margin-left:50px;">

                <label style="width:400px;margin-top:10px;color:black;"><span style="color:black;font-size:30px;">Oops!</span> No tutor record found for "<?php echo $_SESSION['search_text']; ?>".Please follow search tips.</label><br clear="all">

                <ul style="margin:10px 0 0 40px;font-size:14px;">

                    <li>Please check spelling of the search keyword</li>

                    <li>Select the keyword from the dropdown which opens when you start typing subject</li>

                    <li>Provide standard name in roman letter(ex: V , III and etc..) </li>

                    <li>If you still could not find the result, send us the inquiry by filling the inquiry form, we will help you to find the perfect tutor for you.</li>

                </ul>

                <div id="inquiry_form_part2">

                    <br clear="all"><br>

                    <br clear="all"><br>

                    <br clear="all"><br>

                    <br clear="all"><br>

                </div>

            </div>

            <div style="width:50px;float:left;">&nbsp;&nbsp;&nbsp;

            </div>

          <div id="search_send_inquiry" class="inquiry_form fl-left" style="background:#fff;width:350px;border-radius:5px;">

            <h5 style="margin:10px 10px;width:317px;">Send us Inquiry</h5><br clear="all">

            <div id="inquiry_form_part2" style="display:none;">    

                <br clear="all"><br>

                <br clear="all"><br>

                <span style="color:green;font-size:16px;">Thank you for submitting a request to us.</span>

                <br clear="all"><br>

                <br clear="all"><br>

            </div>

            <form action="send_inquiry" name="frm_search_send_inquiry" id="frm_search_send_inquiry" method="post">  

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Name<span class="required_star">*</span></label>

                <input type="text" class="textbox4" id="txt_enquirybox_name" name="txt_enquirybox_name" />

                </div>

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Mobile<span class="required_star">*</span> </label>

                <input type="text" class="textbox4" id="txt_enquirybox_mobile" name="txt_enquirybox_mobile" />

                </div>

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Subjects<span class="required_star">*</span></label>

                <input type="text" class="textbox4" id="txt_enquirybox_subjects" name="txt_enquirybox_subjects" value="<?php if($_SESSION['search_text']!='Search' ) echo $_SESSION['search_text']; ?>" />

                </div>

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Email</label>

                <input type="text" class="textbox4" id="txt_enquirybox_email" name="txt_enquirybox_email" />

                </div>

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Location<span class="required_star">*</span></label>

                <input type="text" class="textbox4" id="txt_enquirybox_location" name="txt_enquirybox_location" />

                </div>

                <br clear="all"><br>

                <div class="inquiery_form_div">

                <label>Call me</label>

                <select class="selectbox3" name="sel_enquirybox_callme" id="sel_enquirybox_callme">

                    <option value="Urgently">Urgently</option>

                    <option value="Anytime">Anytime</option>

                    <option value="1">At specific time</option>

                </select><br clear="all"><br>

                <input type="text" readonly="readonly" class="textbox4 dn" style="float:right;margin-right:16px;" id="txt_enquirybox_calltime" name="txt_enquirybox_calltime" value="Select time" />

                <br clear="all"><br>

                </div>               

                <input type="submit" value="Submit" name="update_education_background" class="popup_button" style="margin-left:155px;">

                <img src="<?php echo base_url(); ?>images/loader.gif" class="dn edu_back_loader">

            </form>

            <br clear="all">

        </div>

    <?php } ?>       

    </div>

    <aside class="innerbottom"></aside>

    </section>

</div>

<div id="send_inquiry_popup" title="Send us your requirement" class="inquiry_form" style="display:none;">

    <h5>Send us Inquiry</h5><br clear="all"><br>

    <bdo>Our Consultant will contact you soon</bdo>

    <form action="send_inquiry" name="frm_send_inquiry_hire_tutor" id="frm_send_inquiry_hire_tutor" method="post">  

        <br clear="all"><br>

        <div class="inquiery_form_div">

        <input type="hidden" name="hd_tutorprofile_link" id="hd_tutorprofile_link" value="1" />

        <label>Name<span class="required_star">*</span></label>

        <input type="text" class="textbox4" id="txt_enquirybox_name" name="txt_enquirybox_name" />

        </div>

        <div class="inquiery_form_div">

        <label>Mobile<span class="required_star">*</span> </label>

        <input type="text" class="textbox4" id="txt_enquirybox_mobile" name="txt_enquirybox_mobile" />

        </div>

        <br clear="all"></br>

        <div class="inquiery_form_div">

        <label>Subjects<span class="required_star">*</span></label>

        <input type="text" class="textbox4" id="txt_enquirybox_subjects" name="txt_enquirybox_subjects" value="<?php if($_SESSION['search_text']!='Search' ) echo $_SESSION['search_text']; ?>" />

        </div>

        <div class="inquiery_form_div">

        <label>Email</label>

        <input type="text" class="textbox4" id="txt_enquirybox_email" name="txt_enquirybox_email" />

        </div>

        <br clear="all"></br>

        <div class="inquiery_form_div">

        <label>Location<span class="required_star">*</span></label>

        <input type="text" class="textbox4" id="txt_enquirybox_location" name="txt_enquirybox_location" />

        </div>

        <div class="inquiery_form_div">

        <label>Call me</label>

        <select class="selectbox3" name="sel_enquirybox_callme" id="sel_enquirybox_callme">

            <option value="Urgently">Urgently</option>

            <option value="Anytime">Anytime</option>

            <option value="1">At specific time</option>

        </select><br clear="all"><br>

        </div>

        <input type="text" readonly="readonly" class="textbox4 dn" style="float:right;margin-right:16px;" id="txt_enquirybox_calltime" name="txt_enquirybox_calltime" value="Select time" />

        <br clear="all">

        <br>

        <input type="submit" value="Send" name="update_education_background" class="popup_button" style="margin-left:300px;">

        <img src="<?php echo base_url(); ?>images/loader.gif" class="dn edu_back_loader">

        <a href="#" style="text-decoration:underline;" onclick="$('#send_inquiry_popup').dialog('close');">Cancel</a>

    </form>

</div>