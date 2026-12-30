<style type="text/css">



.error {

    border: 1px solid #f00;

    height: 21px;

}

.error_msg:{

    color:red;

    font-size: 14px;

};

</style>



<br clear="left">

<div id="wrapper">

    <section class="middle">

        <div class="innerbox">

            <aside class="innertop"></aside>

            <div class="innermid">

                <div clss="fl-left" style="margin-left: 10px;"><img src="../images/manage-profile.png" style="float: left; width: 40px;"><h3 style="font-weight: normal; font-size: 36px; float: left; color: green;">Welcome!</h3><a href="logout" style="font-size:16px;color:red;" class="fl-right"><img src="../images/logout.png" class="edit-icon">Logout</a><br clear="all">

                    <span style="color: green; font-size: 16px;">To promote your profile, You must fill up sections having (<img src="<?php echo base_url(); ?>/images/verified.png" class="srch_page_icon">) sign.</span><br clear="all"><br>

                </div>

                <div class="fl-left">

                <?php  $profile_pic = "./avatar/".$tutor[0]['avatar'];

                    if(!empty($tutor[0]['avatar'])) {  ?>

                    <div class="circular fl-left" style="margin:0px 10px 0px 10px;background:url('<?php echo base_url()."avatar/".$tutor[0]['avatar']; ?>?<?php echo time(); ?>');"></div>                    

            <?php   } else {?>

                    <div class="circular fl-left" style="margin:0px 10px 0px 10px;background:url('<?php echo base_url()."avatar/default3.png" ?>');"></div>

             <?php  } ?>       

                    <div style="margin-left:10px;padding:5px;" class="fl-left">

                        <h3 style="color:#000; font-size:26px; font-family:Arial; font-weight:normal;"><?php echo $tutor[0]['full_name']; ?></h3>

                        <div style="margin-bottom:5px;"><bdo style="font-size:16px;color:#000;">Email : <?php echo $tutor[0]['email']; ?></bdo><br></div>

                        <div style="margin-bottom:5px;"><bdo style="font-size:16px;color:#000;">Mobile : <?php echo $tutor[0]['sms_alert_no']; ?></bdo></div>

                        <div style="padding-top:5px;">

                            <?php if(!empty($profile_pic_error['error'])) { ?>

                            <span class="error"><div><?php echo strip_tags($profile_pic_error['error']);  ?></div><br></span>

                            <?php } ?>

                            <a href="javascript:void(0);" id="upload_profile_pic_btn" class="profile_picbutton" >Upload Profile Picture</a>

                <br clear="all"><br>

                            <a style="color: green; font-size: 14px;" href="#" 

                            title="<ul><li>Your profile photo is the first thing which people notice</li><li>Upload a Good, Clear & Smiling profile picture</li>

                            <li>Make sure students/parents can see your face clearly</li>" rel="tooltip"><img src="../images/profile-pic-info.png?<?php echo "v=".time(); ?>" style="width:25px;vertical-align:sub;"> Why should i upload photo?</a>

            </div>

                            <!-- <div id="upload_avatar" class="display_none" >

                            <?php echo form_open_multipart('tutor/dashboard'); ?>

                                <input type="file" name="avatar" style="width:300px;"><br>

                                <input type="submit" name="upload_avatar" style="padding:5px 15px;float:left;margin-top:5px;" class="profile_picbutton" value="Save" />

                            </form>
 
                        </div> -->

                    </div>

                </div>

                <div class="fl-left"><img src="../images/linebg.png" style="width:2px;height:150px;"></img></div>

                <div class="fl-right" style="margin-left:10px;">

                    <a class="btn s fl-right" id="premium_membership_btn">Become a Premium Tutor</a></span>

                </div>

                <div class="fl-right" style="margin-left:10px;">

                <span><!-- <h3 style="color:#000; font-size:26px; font-family:Arial; font-weight:normal;text-align:left; margin-top:16px;">To get tutions </h3> -->

                </div>

                <br clear="left">

                <br clear="all">

                <br clear="left">

                <aside class="hline"></aside>

                <div class="nav_top_box" style="margin-left:20px;">

                    <a href="javascript:void(0);" id="btn_teaching_skills" class="btn_tab_tutor active" >1. Teaching Skills</a>

                    <a href="javascript:void(0);" id="btn_experience" class="btn_tab_tutor" >2. Experiences</a>

                    <a href="javascript:void(0);" id="btn_education" class="btn_tab_tutor" >3. Education</a>

                    <a href="javascript:void(0);" id="btn_profile" class="btn_tab_tutor" >4. Personal Info</a>

                </div>



                <aside class="hline"></aside>

                <div id="dash_tutor_teaching_skills" class="tab_tutor" style="display:block;" >

                    <div class="formright" id="div1_tutor_skill">

	                    <h5><img src="<?php echo base_url(); ?>/images/verified.png" class="srch_page_icon"> 1.1 Skill/Subjects offered<a id="open_skill_popup" class="a_button" href="#edit_skill_popup" name="update_skill"><img class="edit-icon" src="../images/edit-pen.png">Edit</a>

                            <a id="close_skill_popup" class="a_button dn" href="#edit_skill_popup" name="update_skill"><img class="edit-icon" src="../images/cancel-1.png">Close</a></h5>

                        <br clear="all">

                        <div class="div_list" id="skill_list">

                        <?php if(empty($selected_skills)) {

                            ?>

                                <span class="">Please add the subjects you prefer to teach.<span>

                            <?php } 

                            else {

                                $skil_html ="";

                                foreach($selected_skills as $select_skill){

                                    $skill_id_list[] = $select_skill['skill_id'];

                                    $skil_html .="<label class='selected_items'><img src='../images/ok.png'>".$select_skill['skill_name']."</label>";

                                }

                                echo $skil_html; 

                            }

                            ?>

                        </div>                       

                        <div class="div_list dn" id="show_skill_subjects">

                            <form action="update_skill_subjects" name="frm_skill_subject" id="frm_skill_subject" method="post"> 

                                <br clear="all">

                                <p class="fl-left">Please click on the categories to get list of subjects</p>

                                <input type="submit" value="Save Skills" name="update_skill" class="profile_picbutton fl-left" style="margin-left:121px;">

                                <img src="../images/loader.gif" class="skill_save_loader fl-left dn" style="margin-top:10px;">

                                

                                <br clear="all">

                                <?php



                                   $categories = array();

                                    foreach ($category_list as $key => $value) {

                                        $categories[$value['skill_category_id']] = $value['skill_category_name'];

                                    }

                                    $subcategories = array();

                                    foreach ($subcategory_list as $key => $value) {

                                        $subcategories[$value['skill_subcategory_id']] = $value['skill_subcategory_name'];

                                    }



                                    $results = array();

                                    foreach($skills as $key => $skill){

                                        $results[$skill['skill_category_id']][$skill['skill_subcategory_id']][] = $skill;

                                    }

                                    foreach($results as $key =>  $result){

                                        if(count($result) >1) {

                                            ?>

                                            <div id="skill_category<?php echo $key; ?>" class="div_toggle skill_list_items" style="display:block;"> + <?php echo $categories[$key]; ?></div>

                                            <div class="skill_list_items">

                                            <?php

                                            foreach ($result as $key => $subcategory) {

                                                ?>

                                                <div id="skill_subcategory<?php echo $key; ?>" class="div_subtoggle skill_list_items" style="display:block;"><b>&nbsp;&nbsp;&nbsp;+ <?php echo $subcategories[$key]; ?></b></div>

                                                <div class="skill_list_items" style="margin-left:12px;">

                                                    <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                                    <?php

                                                    foreach ($subcategory as $key => $skill) {

                                                    ?>

                                                        <label class="checkboxes">

                                                            <input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox"  <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >

                                                            <input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" ><?php echo $skill['skill_name']; ?>

                                                        </label>

                                                    <?php

                                                    }

                                                    ?>

                                                </div>

                                                <br clear="all">

                                                <?php

                                            } ?>

                                            </div>

                                            <?php

                                        } else {

                                            ?>

                                            <div id="skill_category<?php echo $key; ?>" class="div_toggle skill_list_items" style="display:block;"> + <?php echo $categories[$key]; ?></div>

                                            <div class="skill_list_items">

                                            <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                            <?php

                                            foreach($result[0] as $key => $skill){

                                                ?>

                                                <label class="checkboxes">

                                                    <input type="checkbox" value="<?php echo $skill['skill_id']; ?>" name="skills[]" class="skill_checkbox" <?php if(!empty($selected_skills)) { if(in_array($skill['skill_id'],$skill_id_list)){ echo "checked"; } } ?> >

                                                    <input type="hidden" name="hd_skill_name[]" class="hd_skill_name" value="<?php echo $skill['skill_name']; ?>" >

                                                    <?php echo $skill['skill_name']; ?>

                                                </label>

                                                <?php

                                            } ?>

                                            <br clear="all">

                                            </div>

                                            <?php

                                        }

                                    }

                                   

                                ?>

                                <input type="submit" value="Save Skills" name="update_skill" class="profile_picbutton fl-left" style="margin-left:400px;" >                                

                                <img src="../images/loader.gif" class="skill_save_loader fl-left dn" style="margin-top:10px;">

                            </form>

                            <br clear="all"> 

                            <br>

                        </div>                             

                        <?php 

                        $areas_html ="";

                        $area_list = explode(",",$tutor[0]['covering_areas'],-1);

                        foreach($area_list as $pincode){

                            $areas_html .="<p class='selected_items' style='margin-bottom:3px;'><img src='../images/location-map.png'>".$pincode." - ".$areaname_from_pincode[$pincode]."</p>";

                        }

                        ?>

                        <h5><img src="<?php echo base_url(); ?>/images/verified.png" class="srch_page_icon">1.2 Area covered for teaching

                            <a name="open_areas_popup" href="#area_list" id="open_areas_popup_btn" class="a_button"><img src="../images/edit-pen.png" class="edit-icon">Edit</a>

                            <a name="open_areas_popup" href="#area_list" id="close_areas_popup_btn" class="a_button dn"><img src="../images/cancel-1.png" class="edit-icon">Close</a>

                        </h5>

                        <br clear="all">

                        <div class="div_list dn" id="show_areas_list">

                            <form action="update_teaching_areas" name="frm_teaching_areas" id="frm_teaching_areas" method="post">  

                            <br clear="all">

                            Please click on zone name to explore the areas

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone1"> + Central Delhi</div>

                            <div class="areas_list_items dn">        

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110001" name="areas[]" class="area_checkbox"> <b>110001</b> - Mandi House,Pragati Maidan,Connaught Place,Barakhamba Road,Gol Market,India Gate</div>

                                <div class="zone_text"><input type="checkbox" value="110002" name="areas[]" class="area_checkbox"> <b>110002</b> - Darya Ganj,Asaf Ali Road,ITO,Delhi Gate</div>

                                <div class="zone_text"><input type="checkbox" value="110004" name="areas[]" class="area_checkbox"> <b>110004</b> - Rashtrapati Bhavan</div>

                                <div class="zone_text"><input type="checkbox" value="110005" name="areas[]" class="area_checkbox"> <b>110005</b> - Anand Parbat,Karol Bagh</div>

                                <div class="zone_text"><input type="checkbox" value="110006" name="areas[]" class="area_checkbox"> <b>110006</b> - Chandni Chowk, Mori Gate,Kashmere Gate,Pul Bangash and nearby areas</div>

                                <div class="zone_text"><input type="checkbox" value="110011" name="areas[]" class="area_checkbox"> <b>110011</b> - Central Secretariat,NIRMAN BHAWAN</div>

                                <div class="zone_text"><input type="checkbox" value="110055" name="areas[]" class="area_checkbox"> <b>110055</b> - Pahar Ganj,Jhandewalan,Motia Khan</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + East Delhi</div>

                            <div class="areas_list_items dn">        

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110031" name="areas[]" class="area_checkbox"> <b>110031</b> - Shastri Nagar,Geeta Colony,Kailash Nagar,Rajgarh Colony</div>

                                <div class="zone_text"><input type="checkbox" value="110051" name="areas[]" class="area_checkbox"> <b>110051</b> - Anarkali Colony,Chandar Nagar,Krishna Nagar,Azad Nagar, Chander Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110091" name="areas[]" class="area_checkbox"> <b>110091</b> - Kalyan Puri,Trilok Puri,Mayur Vihar</div>

                                <div class="zone_text"><input type="checkbox" value="110092" name="areas[]" class="area_checkbox"> <b>110092</b> - Lakshmi Nagar,Karkardooma,Pandav Nagar,AnandVihar,Mandawali,Patparganj,Shakarpur,Preet Vihar,IP Extension</div>

                                <div class="zone_text"><input type="checkbox" value="110096" name="areas[]" class="area_checkbox"> <b>110096</b> - Ghazipur,New Ashok Nagar,Vasundhara Enclave</div>

                                <div class="zone_text"><input type="checkbox" value="110032" name="areas[]" class="area_checkbox"> <b>110032</b> - Shahdara</div>

                                <div class="zone_text"><input type="checkbox" value="110053" name="areas[]" class="area_checkbox"> <b>110053</b> - Bhajan Pura,Seelampur,Shastri Park</div>

                                <div class="zone_text"><input type="checkbox" value="110093" name="areas[]" class="area_checkbox"> <b>110093</b> - Chander Lok,GTB Enclave,Loni Road,Mandoli</div>

                                <div class="zone_text"><input type="checkbox" value="110094" name="areas[]" class="area_checkbox"> <b>110094</b> - Sonia Vihar,Gokal Puri,Karawal Nagar,Mustfabad</div>

                                <div class="zone_text"><input type="checkbox" value="110095" name="areas[]" class="area_checkbox"> <b>110095</b> - Seemapuri,Dilshad Garden,Jhilmil</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + North Delhi</div>

                            <div class="areas_list_items dn">        

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110033" name="areas[]" class="area_checkbox"> <b>110033</b> - Adarsh Nagar,Azadpur,Jahangir Puri</div>

                                <div class="zone_text"><input type="checkbox" value="110036" name="areas[]" class="area_checkbox"> <b>110036</b> - Alipur,Bakhtawarpur,Khushak No 2,Nangli Poona,Kadipur,Bakoli</div>

                                <div class="zone_text"><input type="checkbox" value="110039" name="areas[]" class="area_checkbox"> <b>110039</b> - Bawana,Pooth Khurd,Barwala</div>

                                <div class="zone_text"><input type="checkbox" value="110040" name="areas[]" class="area_checkbox"> <b>110040</b> - Narela,Narela Industrial Area,Singhu</div>

                                <div class="zone_text"><input type="checkbox" value="110042" name="areas[]" class="area_checkbox"> <b>110042</b> - Samaypur, Badli,Mukandpur,Bhalswa,Rohini Sector-26,27,28</div>

                                <div class="zone_text"><input type="checkbox" value="110056" name="areas[]" class="area_checkbox"> <b>110056</b> - Multan Nagar,Shakur Basti</div>

                                <div class="zone_text"><input type="checkbox" value="110071" name="areas[]" class="area_checkbox"> <b>110071</b> - Chhawla</div>

                                <div class="zone_text"><input type="checkbox" value="110007" name="areas[]" class="area_checkbox"> <b>110007</b> - Malka Ganj,Sarai Rohilla,Shakti Nagar,Kamla Nagar,Gulabi Bagh</div>

                                <div class="zone_text"><input type="checkbox" value="110009" name="areas[]" class="area_checkbox"> <b>110009</b> - Model Town,Mukherjee Nagar,GTB Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110052" name="areas[]" class="area_checkbox"> <b>110052</b> - Shastri Nagar,Ashok Vihar,Wazirpur</div>

                                <div class="zone_text"><input type="checkbox" value="110054" name="areas[]" class="area_checkbox"> <b>110054</b> - Wazirabad,Civil Lines,Timarpur</div>

                                <div class="zone_text"><input type="checkbox" value="110084" name="areas[]" class="area_checkbox"> <b>110084</b> - Burari,Jharoda Majraa,Sant Nagar</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + South Delhi</div>

                            <div class="areas_list_items dn">        

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110020" name="areas[]" class="area_checkbox"> <b>110020</b> - Okhla</div>

                                <div class="zone_text"><input type="checkbox" value="110025" name="areas[]" class="area_checkbox"> <b>110025</b> - Jasola Vihar,Jamia Nagar,New Friends Colony,Sukhdev Vihar</div>

                                <div class="zone_text"><input type="checkbox" value="110044" name="areas[]" class="area_checkbox"> <b>110044</b> - Tughlakabad,Badarpur</div>

                                <div class="zone_text"><input type="checkbox" value="110047" name="areas[]" class="area_checkbox"> <b>110047</b> - Arjun Garh,Jaunapur,Aya Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110048" name="areas[]" class="area_checkbox"> <b>110048</b> - Greater Kailash,Kailash Colony</div>

                                <div class="zone_text"><input type="checkbox" value="110065" name="areas[]" class="area_checkbox"> <b>110065</b> - Maharani Bagh, East Of Kailash,Sriniwas Puri</div>

                                <div class="zone_text"><input type="checkbox" value="110076" name="areas[]" class="area_checkbox"> <b>110076</b> - Sarita Vihar,Madanpur Khadar</div>

                                <div class="zone_text"><input type="checkbox" value="110003" name="areas[]" class="area_checkbox"> <b>110003</b> - Lodhi Colony,Jor Bagh, Khan Market, Kotla</div>

                                <div class="zone_text"><input type="checkbox" value="110013" name="areas[]" class="area_checkbox"> <b>110013</b> - Nizamuddin</div>

                                <div class="zone_text"><input type="checkbox" value="110014" name="areas[]" class="area_checkbox"> <b>110014</b> - Bhogal,Ashram,Jangpura</div>

                                <div class="zone_text"><input type="checkbox" value="110019" name="areas[]" class="area_checkbox"> <b>110019</b> - Alaknanda,Govindpuri,Kalkaji,Nehru Place,C R Park,Govindpuri</div>

                                <div class="zone_text"><input type="checkbox" value="110024" name="areas[]" class="area_checkbox"> <b>110024</b> - Lajpat Nagar,Defence Colony</div>

                                <div class="zone_text"><input type="checkbox" value="110049" name="areas[]" class="area_checkbox"> <b>110049</b> - Khel Gaon,Andrews Ganj,Sadiq Nagar,South Extension,Gautam Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110016" name="areas[]" class="area_checkbox"> <b>110016</b> - Katwaria Sarai,Green Park,Hauz Khas,IIT Delhi</div>

                                <div class="zone_text"><input type="checkbox" value="110017" name="areas[]" class="area_checkbox"> <b>110017</b> - Chirag Delhi,Malviya Nagar,Saket,Panchshila Park,Sheikh Sarai</div>

                                <div class="zone_text"><input type="checkbox" value="110021" name="areas[]" class="area_checkbox"> <b>110021</b> - Anand Niketan,Moti Bagh,Satya Niketan,Chanakya Puri</div>

                                <div class="zone_text"><input type="checkbox" value="110022" name="areas[]" class="area_checkbox"> <b>110022</b> - R K Puram</div>

                                <div class="zone_text"><input type="checkbox" value="110023" name="areas[]" class="area_checkbox"> <b>110023</b> - Sarojini Nagar,Kidwai Nagar,Laxmibai Nagar,I N A Colony</div>

                                <div class="zone_text"><input type="checkbox" value="110029" name="areas[]" class="area_checkbox"> <b>110029</b> - Safdarjung Enclave</div>

                                <div class="zone_text"><input type="checkbox" value="110030" name="areas[]" class="area_checkbox"> <b>110030</b> - Mehrauli,Chattarpur,Saiyad Ul Ajaib,Ghitorni,Lado Sarai,Sultanpur</div>

                                <div class="zone_text"><input type="checkbox" value="110062" name="areas[]" class="area_checkbox"> <b>110062</b> - Deoli,Sangam Vihar,Khanpur,Sainik Farms,Madangir, Dakshinpuri</div>

                                <div class="zone_text"><input type="checkbox" value="110068" name="areas[]" class="area_checkbox"> <b>110068</b> - Maidan Garhi,Neb Sarai,IGNOU</div>

                                <div class="zone_text"><input type="checkbox" value="110037" name="areas[]" class="area_checkbox"> <b>110037</b> - Rangpuri,Samalka,Kapashera,Mahipalpur,Rajokri</div>

                                <div class="zone_text"><input type="checkbox" value="110038" name="areas[]" class="area_checkbox"> <b>110038</b> - A F Rajokri</div>

                                <div class="zone_text"><input type="checkbox" value="110057" name="areas[]" class="area_checkbox"> <b>110057</b> - Vasant Vihar</div>

                                <div class="zone_text"><input type="checkbox" value="110061" name="areas[]" class="area_checkbox"> <b>110061</b> - Bijwasan,Pushpanjali Farms</div>

                                <div class="zone_text"><input type="checkbox" value="110066" name="areas[]" class="area_checkbox"> <b>110066</b> - Mohammadpur,Bhikaji Cama Place</div>

                                <div class="zone_text"><input type="checkbox" value="110067" name="areas[]" class="area_checkbox"> <b>110067</b> - Munirka,JNU</div>

                                <div class="zone_text"><input type="checkbox" value="110070" name="areas[]" class="area_checkbox"> <b>110070</b> - Vasant Kunj</div>

                                <div class="zone_text"><input type="checkbox" value="110074" name="areas[]" class="area_checkbox"> <b>110074</b> - Fatehpur Farms,Satbari,Dera</div>        

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + West Delhi</div>

                            <div class="areas_list_items dn">        

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110010" name="areas[]" class="area_checkbox"> <b>110010</b> - Dhaula Kuna,Delhi Cantt,Jharera</div>

                                <div class="zone_text"><input type="checkbox" value="110018" name="areas[]" class="area_checkbox"> <b>110018</b> - Vikashpuri,Vishanu Garden,Tilak Nagar,Ashok Nagar, fateh Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110026" name="areas[]" class="area_checkbox"> <b>110026</b> - Punjabi Bagh</div>

                                <div class="zone_text"><input type="checkbox" value="110027" name="areas[]" class="area_checkbox"> <b>110027</b> - Rajouri Garden,Subhash Nagar,Tagore Garden</div>

                                <div class="zone_text"><input type="checkbox" value="110043" name="areas[]" class="area_checkbox"> <b>110043</b> - Najafgarh,Baprola</div>

                                <div class="zone_text"><input type="checkbox" value="110045" name="areas[]" class="area_checkbox"> <b>110045</b> - Palam, Mahavir Enclave,Dabri,Manglapuri</div>

                                <div class="zone_text"><input type="checkbox" value="110046" name="areas[]" class="area_checkbox"> <b>110046</b> - Pankha Road,Nangal Raya,Sagarpur</div>

                                <div class="zone_text"><input type="checkbox" value="110058" name="areas[]" class="area_checkbox"> <b>110058</b> - Jail Road,Pankha Road,Janakpuri</div>

                                <div class="zone_text"><input type="checkbox" value="110059" name="areas[]" class="area_checkbox"> <b>110059</b> - Uttam Nagar,Nawada,Hastsal</div>

                                <div class="zone_text"><input type="checkbox" value="110063" name="areas[]" class="area_checkbox"> <b>110063</b> - Madipur,Paschim Vihar</div>

                                <div class="zone_text"><input type="checkbox" value="110064" name="areas[]" class="area_checkbox"> <b>110064</b> - Mayapuri, Hari Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110072" name="areas[]" class="area_checkbox"> <b>110072</b> - Jharoda Kalan CRPF Camp</div>

                                <div class="zone_text"><input type="checkbox" value="110073" name="areas[]" class="area_checkbox"> <b>110073</b> - Jaffarpur,Ujwa</div>

                                <div class="zone_text"><input type="checkbox" value="110075" name="areas[]" class="area_checkbox"> <b>110075</b> - Dwarka Sector-1,10,11,12,13,16D,19,2,20,24,5,6</div>

                                <div class="zone_text"><input type="checkbox" value="110077" name="areas[]" class="area_checkbox"> <b>110077</b> - Dwarka Sector-23,7,8,9</div>

                                <div class="zone_text"><input type="checkbox" value="110078" name="areas[]" class="area_checkbox"> <b>110078</b> - Dwarka Sector-14,16A,16C,17,18,18A,21,3,4,Kakrola</div>

                                <div class="zone_text"><input type="checkbox" value="110082" name="areas[]" class="area_checkbox"> <b>110082</b> - Holambi Kalan,Khera Kalan</div>

                                <div class="zone_text"><input type="checkbox" value="110083" name="areas[]" class="area_checkbox"> <b>110083</b> - Mangolpuri,</div>

                                <div class="zone_text"><input type="checkbox" value="110087" name="areas[]" class="area_checkbox"> <b>110087</b> - Peera Garhi,Paschim Vihar,Nangloi Saiyed,</div>

                                <div class="zone_text"><input type="checkbox" value="110008" name="areas[]" class="area_checkbox"> <b>110008</b> - Shadipur,Patel Nagar,Rajendra Place,Ranjit Nagar,</div>

                                <div class="zone_text"><input type="checkbox" value="110012" name="areas[]" class="area_checkbox"> <b>110012</b> - Iari,Inderpuri,National Physical Laboratory</div>

                                <div class="zone_text"><input type="checkbox" value="110015" name="areas[]" class="area_checkbox"> <b>110015</b> - Kirti Nagar,Karampura,Ramesh Nagar,Moti Nagar,Bali Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="110028" name="areas[]" class="area_checkbox"> <b>110028</b> - Naraina</div>

                                <div class="zone_text"><input type="checkbox" value="110060" name="areas[]" class="area_checkbox"> <b>110060</b> - New Rajender Nagar,Old Rajender Nagar</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + North West Delhi</div>

                            <div class="areas_list_items dn">

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="110034" name="areas[]" class="area_checkbox"> <b>110034</b> - Mangolpuri,Shakurpur,Pitampura,Netaji Subhash Place</div>

                                <div class="zone_text"><input type="checkbox" value="110035" name="areas[]" class="area_checkbox"> <b>110035</b> - Tri Nagar,Keshav Puram,Indralok</div>

                                <div class="zone_text"><input type="checkbox" value="110041" name="areas[]" class="area_checkbox"> <b>110041</b> - Nilothi,Nangloi,Sultanpuri,Mundka,</div>

                                <div class="zone_text"><input type="checkbox" value="110081" name="areas[]" class="area_checkbox"> <b>110081</b> - Kanjhawala,Karala,Rama Vihar,Jain Nagar,Ghevra,Chand Pur</div>

                                <div class="zone_text"><input type="checkbox" value="110085" name="areas[]" class="area_checkbox"> <b>110085</b> - Rithala,Prashant Vihar,Rohini sector-1, 10, 11, 12, 13, 14, 16, 17, 18, 2, 21, 22, 23, 24, 25, 3, 4, 5, 6, 7, 8, 9, 29, 30, 31, 32, 33, 34, 35,36, 37, 38 </div>

                                <div class="zone_text"><input type="checkbox" value="110086" name="areas[]" class="area_checkbox"> <b>110086</b> - Budh Vihar,Sultanpuri,Begum Pur</div>

                                <div class="zone_text"><input type="checkbox" value="110088" name="areas[]" class="area_checkbox"> <b>110088</b> - Shalimar Bagh,Guygu,Uttari Pitampura,</div>

                                <div class="zone_text"><input type="checkbox" value="110089" name="areas[]" class="area_checkbox"> <b>110089</b> - Rohini Sector-15,Rohini Sector-19</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + Gurgaon</div>

                            <div class="areas_list_items dn">

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="121104" name="areas[]" class="area_checkbox"> <b>121104</b> - Punhana Gurgaon,Baded,Badli,Bichhor,Bisru,Gulalta,Jamalgarh,Lohinga Kalan,Naheda,Nai,Rethath,Shahchokha,Sihri Singhalheri,Sikrawa,Singar</div>

                                <div class="zone_text"><input type="checkbox" value="122001" name="areas[]" class="area_checkbox"> <b>122001</b> - Gurgaon Sector-10, 10 A, 14, 17, 37, 39, 40, 49, 5, 9, 1, 12, 13, 15, 16, 2, 38, 4, 6, 8, 9A & 54. DLF City Phase I &V, IFFCO Chowk,Industrial Estate,Mini Sectt.,New Colony,Shivaji Nagar,Sohna Adda,South City-I,Urban Estate,Valley View Estate,Vatika City,Krishna Nagar,Ardee City,Basai Road,Bhim Nagar,Hira Nagar,Khandsa Road,Laxman Vihar,Old DLF Colony,Palam Vihar Road,Rajiv Nagar,Rampura,Sohna Road,Sukhrali,Udyog Vihar Phase 2,3,4,5,Sadar Bazar</div>

                                <div class="zone_text"><input type="checkbox" value="122002" name="areas[]" class="area_checkbox"> <b>122002</b> - DLF City Phase IV, Sushant Lok Phase 1 & 2, Gurgaon Sector- 27, 31, 43, 52, 54, 62, 7, 28, 29, 30, 32, 33, 34, 41 & 42.Chakkarpur,DLF Qutab Enclave,Heritage City,Nathupur,Islampur</div>

                                <div class="zone_text"><input type="checkbox" value="122003" name="areas[]" class="area_checkbox"> <b>122003</b> - Gurgaon Sector-44,45,46,47,53,55,Gwal Pahari,Jharsa,Samaspur,Wazirabad,Kanhai,Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122004" name="areas[]" class="area_checkbox"> <b>122004</b> - Khandsa,Kherki Daula,Lakhnaula,Narsinghpur,Sikandarpur,Sikohpur</div>

                                <div class="zone_text"><input type="checkbox" value="122006" name="areas[]" class="area_checkbox"> <b>122006</b> - Basai,Daultabad,Gurgaon Village</div>

                                <div class="zone_text"><input type="checkbox" value="122008" name="areas[]" class="area_checkbox"> <b>122008</b> - DLF City Phase Ii Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122009" name="areas[]" class="area_checkbox"> <b>122009</b> - Galleria DLF-Iv,Sushant Lok</div>

                                <div class="zone_text"><input type="checkbox" value="122010" name="areas[]" class="area_checkbox"> <b>122010</b> - DLF City Phase Iii Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122011" name="areas[]" class="area_checkbox"> <b>122011</b> - Gurgaon Sector-56 & 57,Nirvana Country</div>

                                <div class="zone_text"><input type="checkbox" value="122015" name="areas[]" class="area_checkbox"> <b>122015</b> - Gurgaon Sector-18, 19, 22 & 23,Sarhaul</div>

                                <div class="zone_text"><input type="checkbox" value="122016" name="areas[]" class="area_checkbox"> <b>122016</b> - Gurgaon Sector-21,Dundahera,Industrial Complex Dundahera,Udyog Vihar,Surya Vihar,Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122017" name="areas[]" class="area_checkbox"> <b>122017</b> - Carterpuri,Palam Vihar,Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122018" name="areas[]" class="area_checkbox"> <b>122018</b> - South City-Ii</div>

                                <div class="zone_text"><input type="checkbox" value="122050" name="areas[]" class="area_checkbox"> <b>122050</b> - Gurgaon Sector-3,IMT Manesar,Gurgaon Sector-3 A,Gurgaon</div>

                                <div class="zone_text"><input type="checkbox" value="122051" name="areas[]" class="area_checkbox"> <b>122051</b> - Manesar,Kasan,NSG Camp Manesar</div>

                                <div class="zone_text"><input type="checkbox" value="122101" name="areas[]" class="area_checkbox"> <b>122101</b> - Badshahpur,Fazilpur,Kadipur,Palra,Teekli</div>

                                <div class="zone_text"><input type="checkbox" value="122102" name="areas[]" class="area_checkbox"> <b>122102</b> - Bhondsi,Damdama,Ghamroj,Kherla,Maruti Kunj,Raisina,Rithoj</div>

                                <div class="zone_text"><input type="checkbox" value="122103" name="areas[]" class="area_checkbox"> <b>122103</b> - Sohna,Bhirauti,Chhapera,Daulah,Ghasera,Ghangola,Indri,Kiranj,Lala Kherli,Rewasan,Rozka Meo</div>

                                <div class="zone_text"><input type="checkbox" value="122104" name="areas[]" class="area_checkbox"> <b>122104</b> - Agon,Bewan,Doha,Ferozepur Jhirka,Hirwari,Raoli</div>

                                <div class="zone_text"><input type="checkbox" value="122105" name="areas[]" class="area_checkbox"> <b>122105</b> - Hasanpur Gurgaon,Air Force,Baghanki,Dhulawat,Jawasi,Jhamuwas,Kalwari,Mohamadpur Ahir,Rathiwas,Sundh,Tauru</div>

                                <div class="zone_text"><input type="checkbox" value="122106" name="areas[]" class="area_checkbox"> <b>122106</b> - Dungerwas,Dharuhera Rewar</div>

                                <div class="zone_text"><input type="checkbox" value="122107" name="areas[]" class="area_checkbox"> <b>122107</b> - Akhera,Ferozepur Namak,Kurthala,Malab,Nuh,Sudaka,Tain,Tapkan,Ujina</div>

                                <div class="zone_text"><input type="checkbox" value="122108" name="areas[]" class="area_checkbox"> <b>122108</b> - Bhadas,Badarpur,Mandikhera,Moolthan,Nagina,Sakras,Umra</div>

                                <div class="zone_text"><input type="checkbox" value="122211" name="areas[]" class="area_checkbox"> <b>122211</b> - Palmar</div>

                                <div class="zone_text"><input type="checkbox" value="122508" name="areas[]" class="area_checkbox"> <b>122508</b> - Pinangwan</div>

                                <div class="zone_text"><input type="checkbox" value="123003" name="areas[]" class="area_checkbox"> <b>123003</b> - Baslambi,Baspadamka,Jamalpur,Janaula,Narhera,Pataudi,Unchamajra</div>

                                <div class="zone_text"><input type="checkbox" value="123413" name="areas[]" class="area_checkbox"> <b>123413</b> - Bhorakalan,Bilaspur Khurd,Dhani Chitarsain,Moklawas,Pachgaon,Pathreri,Sidhrawali</div>

                                <div class="zone_text"><input type="checkbox" value="123414" name="areas[]" class="area_checkbox"> <b>123414</b> - Inchhapuri,Khatauli,Khor,Lokra,Nanukalan,Syed Shahpur</div>

                                <div class="zone_text"><input type="checkbox" value="123502" name="areas[]" class="area_checkbox"> <b>123502</b> - Cheelarh,Jagat,Jaitpur,Jant,Kakoria,Khalilpur,Mirpur,Pahari,Ramgarh,Sherpur,Tatarpur,Turkiawas</div>

                                <div class="zone_text"><input type="checkbox" value="123504" name="areas[]" class="area_checkbox"> <b>123504</b> - Hailly Mandi,Jataula,Jatauli,Karola,Khandewia,Mehchana,Noorgarh</div>

                                <div class="zone_text"><input type="checkbox" value="123505" name="areas[]" class="area_checkbox"> <b>123505</b> - Bhangrola,Budhera,Dhankot,Garhi Harsaru,Wazipur</div>

                                <div class="zone_text"><input type="checkbox" value="123506" name="areas[]" class="area_checkbox"> <b>123506</b> - Farrukh Nagar,Khera Khurampur,Patli Railway Station,Sewari,Sultanpur Gurgaon</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + Faridabad</div>

                            <div class="areas_list_items dn">

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="121001" name="areas[]" class="area_checkbox"> <b>121001</b> - Neighbourhood II,III & IV, Feroz Gandhi Nagar,Faridabad NIT,Press Colony,Faridabad Sector-5, 17,21B,21C,21D,30,36, 37, 43, 45, 49 & 59. New Industrial Township-Faridabad,NIT-New Industrial Township-1,</div>

                                <div class="zone_text"><input type="checkbox" value="121002" name="areas[]" class="area_checkbox"> <b>121002</b> - Faridabad Sector-16 A,16,18,19 & 55. Bhaskola,Faridabad City,Kheri Kalan,Indra Nagar,Old Faridabad</div>

                                <div class="zone_text"><input type="checkbox" value="121003" name="areas[]" class="area_checkbox"> <b>121003</b> - Amarnagar,Anagpur Dam,Tilpat,DLF Industrial Area,Faridabad Sector-27 B,27C,27A,31,33,34,35,38.Garima Garden,Green Fields Colony,</div>

                                <div class="zone_text"><input type="checkbox" value="121004" name="areas[]" class="area_checkbox"> <b>121004</b> - Ballabgarh,Jawan Faridabad,Neemka Faridabad,NTPC Faridabad,Pali Faridabad,Faridabad Sector-3,4&25, Amarpur,Atali,Chawla Colony Ballabgarh,Dayalpur,Dheeg,Dhauj,Fatehpur Billoch,Fatehpur Taga,Gadpuri,Guanchhi Gram,Machhgar,Mohna,Panhera Khurd,Sagarpur,Sikri,Baroli Ballabgarh,Chhainsa Ballabgarh</div>

                                <div class="zone_text"><input type="checkbox" value="121005" name="areas[]" class="area_checkbox"> <b>121005</b> - Faridabad Sector-22,Jawahar Colony</div>

                                <div class="zone_text"><input type="checkbox" value="121006" name="areas[]" class="area_checkbox"> <b>121006</b> - Faridabad Sector-7,8,9,10,11,14,6</div>

                                <div class="zone_text"><input type="checkbox" value="121007" name="areas[]" class="area_checkbox"> <b>121007</b> - Faridabad Sector-12,15&47, Escorts Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="121008" name="areas[]" class="area_checkbox"> <b>121008</b> - Faridabad Sector-28&29,Greater Faridabad</div>

                                <div class="zone_text"><input type="checkbox" value="121009" name="areas[]" class="area_checkbox"> <b>121009</b> - Surajkund,Sanjay Gandhi Memorial Nagar,Faridabad</div>

                                <div class="zone_text"><input type="checkbox" value="121010" name="areas[]" class="area_checkbox"> <b>121010</b> - NHPC Colony,Faridabad Sector-41&42</div>

                                <div class="zone_text"><input type="checkbox" value="121011" name="areas[]" class="area_checkbox"> <b>121011</b> - Gurukul Indraprashtha,Sanjay Colony,Faridabad</div>

                                <div class="zone_text"><input type="checkbox" value="121101" name="areas[]" class="area_checkbox"> <b>121101</b> - Alipur,Badarpur Syed,Bhainsrawali,Bhuapur Village,Chandpur Faridabad,Faridpur,Kurali,Manjhawali,Tigaon</div>

                                <div class="zone_text"><input type="checkbox" value="121103" name="areas[]" class="area_checkbox"> <b>121103</b> - Kot Faridabad,Gehlab,Gharrot,Hathin,Hurithal,Kondal,Madnaka,Malai,Mandkola,Rupraka,Uttawar,Chhainsa Hathin</div>

                                <div class="zone_text"><input type="checkbox" value="121106" name="areas[]" class="area_checkbox"> <b>121106</b> - Hodal</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + Noida</div>

                            <div class="areas_list_items dn">

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="201008" name="areas[]" class="area_checkbox"> <b>201008</b> - Bisara,Piyaoli,Salarpur Kalan,Noidaa</div>

                                <div class="zone_text"><input type="checkbox" value="201301" name="areas[]" class="area_checkbox"> <b>201301</b> - Noida Sector-1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 32, 35, 36, 38, 40, 42, 44, 47, 53, 56, 57, 58, 59, 60, 64, 65, 66, 67, 68, 70, 71, 72, 74, 83, 92, 93, 122, 130, 115, 121 & 127. Bisrakh,Bisrakh Edso,Gamma 2-Greater Noida,Maicha,Maicha Edso,Noida Complex,Noida HO,Noida Phase-Ii,Noida,Atta Market,Harola,Khora Colony,Mamura</div>

                                <div class="zone_text"><input type="checkbox" value="201302" name="areas[]" class="area_checkbox"> <b>201302</b> - Adhyatmic Nagar,Dasna,Galand,Hindan Nagar,Jindal Nagar,Kushlia,Nahal,Udai Rampur Nagla,Dasna R S,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="201303" name="areas[]" class="area_checkbox"> <b>201303</b> - Noida Sector-29, 30, 31, 33, 37, 39, 41, 45, 49, 99, 126,125,Estate,Jain Industrial,</div>

                                <div class="zone_text"><input type="checkbox" value="201304" name="areas[]" class="area_checkbox"> <b>201304</b> - Noida Sector-128 & 82,Baraula,Gejha,Maharishi Nagar,Parthala Khanjarpur,Sarfabad,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="201305" name="areas[]" class="area_checkbox"> <b>201305</b> - Noida Sector-110 & 80,Chhaprauli Bengar,Nagla Charandas,NEPZ,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="201307" name="areas[]" class="area_checkbox"> <b>201307</b> - Noida Sector-13,34,50,51,52,55,61,Chhajarsi,Khora Gaon,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="201309" name="areas[]" class="area_checkbox"> <b>201309</b> - Noida Sector-62</div>

                                <div class="zone_text"><input type="checkbox" value="201310" name="areas[]" class="area_checkbox"> <b>201310</b> - Knowledge Park I-Greater Noida,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203131" name="areas[]" class="area_checkbox"> <b>203131</b> - Khurja,Bilaspur,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203135" name="areas[]" class="area_checkbox"> <b>203135</b> - Dayanatpur,Faleda,Jewar,Kanigarhi,Kureb,Mangrouly,Sabouta Jafrabad,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203141" name="areas[]" class="area_checkbox"> <b>203141</b> - Jawan Noida,Bhunna Jatan,Chhapana,Chingrawly,Gothani,Jahangirpur,Laudana,Mansoor Pur Hasanpur,Narmohamadpur,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203155" name="areas[]" class="area_checkbox"> <b>203155</b> - Neemka,Ahamedpur Chauroli,Bankapur,Chanchali,Kishore Pur,Manchad,Ranhera,Thora,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203201" name="areas[]" class="area_checkbox"> <b>203201</b> - Dhanouri Kalan,Nawada Noida,Parsol,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203202" name="areas[]" class="area_checkbox"> <b>203202</b> - Astauli,Baroda,Chiti,Deota,Rasoolpur Rithauli,Salempur Gujar,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203203" name="areas[]" class="area_checkbox"> <b>203203</b> - Banchawali,Bichat Sujanpur,Biroundi Tajpur,Chola,Jhajhar,Kakore,Khabra Khanpur,Mahamdpur Jadon,Salempur Jat,Sunpera,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203207" name="areas[]" class="area_checkbox"> <b>203207</b> - Kot,Pali,Noida Sector-49,Achheja,Bambawar,Behhrampur,Chainsa,Chholas,Chithera,Dadri,Dujana,Jarcha,Kachera Versabad,Kalaunda,Khandera,Khatana,Kheri Bhanauta,Luharli,Sainthli,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203208" name="areas[]" class="area_checkbox"> <b>203208</b> - Dhoomedso,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="203209" name="areas[]" class="area_checkbox"> <b>203209</b> - Bhaipur Brahmanan,Karauli Banger,Rabupura,Ronija,Noida</div>

                                <div class="zone_text"><input type="checkbox" value="201306" name="areas[]" class="area_checkbox"> <b>201306</b> - Noida Sector-63,Ghori,Surajpur,Kulesra,Sakipur,Tilapta Karanwas,Kasna</div>

                                <div class="zone_text"><input type="checkbox" value="201308" name="areas[]" class="area_checkbox"> <b>201308</b> - Greater Noida</div>

                            </div>

                            <div class="div_toggle area_list_items" style="display:block;" id="areazone2"> + Ghaziabad</div>

                            <div class="areas_list_items dn">

                                <label class="checkboxes"><input type="checkbox" name="checkbox_all" class="check_all" >Select all</label><br clear="all">

                                <div class="zone_text"><input type="checkbox" value="201001" name="areas[]" class="area_checkbox"> <b>201001</b> - Ghaziabad,Chaudhary More,Lal Kuan,Ghanta Ghar,Gandhi Nagar Ghaziabad,Turab Nagar,Nehru Nagar,Ramte Ram Road,Lohia Nagar,Ambedkar Road,Ashok Nagar Ghaziabad,Dayanand Nagar,Hapur Road,Hindan Vihar,Kallupura</div>

                                <div class="zone_text"><input type="checkbox" value="201002" name="areas[]" class="area_checkbox"> <b>201002</b> - Ghaziabad,Raispur,Vivekanand Nagar,Shastri Nagar Ghaziabad,Kavi Nagar,Raj Nagar Ghaziabad,Chiranjeev Vihar,Sanjay Colony-Ghaziabad,Raj Nagar Extension</div>

                                <div class="zone_text"><input type="checkbox" value="201003" name="areas[]" class="area_checkbox"> <b>201003</b> - Nand Gram,Patel Nagar Ghaziabad,Meerut Road,Hindon Vihar,Morta</div>

                                <div class="zone_text"><input type="checkbox" value="201004" name="areas[]" class="area_checkbox"> <b>201004</b> - Hindon Air Field</div>

                                <div class="zone_text"><input type="checkbox" value="201005" name="areas[]" class="area_checkbox"> <b>201005</b> - Sahibabad,Ghaziabad,Pasaunda,Rajendra Nagar Sector-5,Shalimar Garden Extention 1,Shalimar Garden Extention 2</div>

                                <div class="zone_text"><input type="checkbox" value="201007" name="areas[]" class="area_checkbox"> <b>201007</b> - Mohan Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="201009" name="areas[]" class="area_checkbox"> <b>201009</b> - Mukund Nagar,Ram Nagar,Dasna Gate,Model Town Ghaziabad,Bulandshahr Road Industrial Area,Dundahera,Vijay Nagar Ghaziabad</div>

                                <div class="zone_text"><input type="checkbox" value="201010" name="areas[]" class="area_checkbox"> <b>201010</b> - Ghaziabad,Ghaziabad Sector-12,Ghaziabad Sector-18,Ghaziabad Sector-19,Ghaziabad Sector-20,Ghaziabad Sector-21,Ghaziabad Sector-22,Ghaziabad Sector-23,Ghaziabad Sector-3,Ghaziabad Sector-4,Ghaziabad Sector-5,Ghaziabad Sector-9,Kavi Nagar Industrial Area,Meerut Road Industrial Area,Sahibabad Industrial Area,Vaishali Sector-4,Vaishali Sector-5,Vasundhara Sector-12,Vasundhara Sector-17,Vasundhara Sector-5,Vasundhara Sector-9,Ved Vihar,Hasanpur Bhowapur</div>

                                <div class="zone_text"><input type="checkbox" value="201011" name="areas[]" class="area_checkbox"> <b>201011</b> - Ram Puri,Ghaziabad,Surya Nagar,Brij Vihar,Vasundhara Sector-10</div>

                                <div class="zone_text"><input type="checkbox" value="201012" name="areas[]" class="area_checkbox"> <b>201012</b> - Vaishali,Vasundhara,Ankur Colony,Ghaziabad Sector-11,Vaishali Sector 1,Vaishali Sector-2,Vaishali Sector-3,Vasundhara Sector-11,Vasundhara Sector-14,Vasundhara Sector-15,Vasundhara Sector-16,Kaushambi,Vasundhara Sector-3</div>

                                <div class="zone_text"><input type="checkbox" value="201013" name="areas[]" class="area_checkbox"> <b>201013</b> - Govindpuram</div>

                                <div class="zone_text"><input type="checkbox" value="201014" name="areas[]" class="area_checkbox"> <b>201014</b> - Indirapuram</div>

                                <div class="zone_text"><input type="checkbox" value="201016" name="areas[]" class="area_checkbox"> <b>201016</b> - Crossing Republik</div>

                                <div class="zone_text"><input type="checkbox" value="201102" name="areas[]" class="area_checkbox"> <b>201102</b> - Loni,DLF Ankur Vihar,Loni Bhopura Road,Tronica City</div>

                                <div class="zone_text"><input type="checkbox" value="201201" name="areas[]" class="area_checkbox"> <b>201201</b> - Govindpuri</div>

                                <div class="zone_text"><input type="checkbox" value="201204" name="areas[]" class="area_checkbox"> <b>201204</b> - Modinagar,Modi Nagar,Niwari</div>

                                <div class="zone_text"><input type="checkbox" value="201206" name="areas[]" class="area_checkbox"> <b>201206</b> - Duhai,Murad Nagar</div>

                                <div class="zone_text"><input type="checkbox" value="245101" name="areas[]" class="area_checkbox"> <b>245101</b> - Hapur HO,Hapur Mandi,Dadri,Bhatiyana,Asaura,HARSINGHPUR</div>

                                <div class="zone_text"><input type="checkbox" value="245201" name="areas[]" class="area_checkbox"> <b>245201</b> - Bankhanda</div>

                                <div class="zone_text"><input type="checkbox" value="245301" name="areas[]" class="area_checkbox"> <b>245301</b> - Dhaulana</div>

                                <div class="zone_text"><input type="checkbox" value="245304" name="areas[]" class="area_checkbox"> <b>245304</b> - Pilkhuwa</div>

                            </div>

                            <input type="submit" value="Save Areas" name="update_skill" class="profile_picbutton fl-right" style="margin-right:400px;">

                            <img src="../images/loader.gif" class="dn area_save_loader fl-left">

                            <br clear="all">

                            <br>

                        </form>    

                        </div>                     

                        <div class="div_list"><span id="area_list"><?php if(empty($tutor[0]['covering_areas'])) { ?>Please edit the area you prefer for private tutoring.<?php } ?><?php echo $areas_html; ?></span></div>

                        <br clear="all">

                        <h5><img src="<?php echo base_url(); ?>/images/verified.png" class="srch_page_icon">1.3 About me

                            <a name="open_introduction_note" href="#introduction_note" id="open_introduction_note" class="a_button" ><img src="../images/edit-pen.png" class="edit-icon">Edit</a>

                            <a name="close_introduction_note" href="#introduction_note" id="close_introduction_note" class="a_button dn" ><img src="../images/cancel-1.png" class="edit-icon">Close</a>                    
                            <a rel="tooltip" href="#introduction_note" style="color: green; font-size: 14px;" title="<ul><li>Write about your teaching methods.</li><li>You can also write about your interest and passion.</li></ul>"><img style="width:25px;vertical-align:sub;" src="../images/question-sign.png?<?php echo time(); ?>"></a>
                        </h5>

                        <br clear="all">

                        <div class="div_list">                          

                            <div id="open_intorduction_textarea" class="<?php if(!empty($tutor[0]['about_tutor'])) echo 'dn'; ?> ">

                                <form action="update_tutor_introduction" name="frm_about_tutor" id="frm_about_tutor" method="post">  

                                    <br clear="all">

                                    <textarea id="about_tutor" style="margin-top:5px;" name="about_tutor" rows="4" cols="100" class="textfield6"><?php echo strip_tags($tutor[0]['about_tutor']); ?></textarea><br clear="all"><br>                         

                                    <input type="submit" value="Save" name="update_about_me" class="profile_picbutton"  style="margin-left: 400px;">

                                    <img src="../images/loader.gif" class="dn intro_save_loader">                                

                                </form>

                            </div>

                            <span id="introduction_note">

                        <?php  echo $tutor[0]['about_tutor']; ?>

                            </span> 

                        <br>

                        </div>                       

                        <br>

                        <input type="button" value="Next >" name="page1_next" style="margin-right:24px;" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_experience','bt_tab_tutor','btn_experience');">

                    <!-- </form> -->

                    </div>

                </div>

                <div id="dash_tutor_experience" class="tab_tutor formright dn">        

                    <h5>2.1 Experience Summary

                        <a name="open_experience_summary_btn" href="#" class="a_button" id="open_experience_summary_btn"><img src="../images/edit-pen.png" class="edit-icon">Edit</a>

                        <a name="close_experience_summary_btn" href="#" class="a_button dn" id="close_experience_summary_btn"><img src="../images/cancel-1.png" class="edit-icon">Close</a>

                    </h5>

                    <br clear="all">

                    <div class="div_list" id="experience_summary_view">

                        <br clear="all">          

                        <br>

                        <label class="selected_items" id="disp_teaching_since" style="padding-left:20px;"><img src="../images/ok.png">Teaching Since <b><?php echo $tutor[0]['teaching_since']; ?></b></label>

                        <label class="selected_items" id="disp_student_taught" style="padding-left:20px;"><img src="../images/ok.png"><b><?php echo $tutor[0]['student_taught']; ?></b> Students taught</label>

                        <label class="selected_items" id="disp_hourly_rate" style="padding-left:20px;"><img src="../images/ok.png">Hourly rate is <b><?php echo $tutor[0]['hourly_rate']; ?></b></label>

                        <label class="selected_items" id="disp_english_speaking" style="padding-left:20px;"><img src="../images/ok.png"><b><?php echo $tutor[0]['english_speaking']; ?></b> fluency in english</label>                         

                        <br clear="all">

                        <br>

                        <br>

                    </div>

                    <div id="show_experience_summary_fields" class="div_list dn">

                        <form action="update_experience_summary" name="frm_experience_summary" id="frm_experience_summary" method="post">  

                            <br clear="all"><br>

                            <label style="margin-left:16px;">Teaching Since</label>

                            <select class="fl-left expr_summary_box" name="sel_teaching_since" id="sel_teaching_since" >

                                <?php $teaching = $tutor[0]['teaching_since'];

                                for($ctr=2013;$ctr>=1960;$ctr--) {?>

                                <option value="<?php echo $ctr; ?>" <?php if($teaching == $ctr){ echo "selected"; } ?> ><?php echo $ctr; ?></option>

                                <?php  } ?>

                            </select>

                            <label>&nbsp;&nbsp;&nbsp;&nbsp;Total students taught</label>

                            <input type="text" style="width:60px;" class="fl-left expr_summary_box" id="txt_student_taught" name="txt_student_taught" value="<?php echo $tutor[0]['student_taught']; ?>"  onfocus="if(this.value=='0')this.value='';" value="0" onblur="if(this.value=='')this.value='0';" />

                            <label>&nbsp;&nbsp;&nbsp;&nbsp;Hourly rate</label>

                            <input type="text" style="width:60px;" class="fl-left expr_summary_box" id="txt_hourly_rate" name="txt_hourly_rate" value="<?php echo $tutor[0]['hourly_rate']; ?>"  onfocus="if(this.value=='0')this.value='';" value="0" onblur="if(this.value=='')this.value='0';" />

                            <label>&nbsp;&nbsp;&nbsp;&nbsp;Fluency in English</label>

                            <select class="fl-left expr_summary_box" name="txt_english_speak" id="txt_english_speak">

                                <option value="Excellent">Excellent</option>

                                <option value="Good">Good</option>

                                <option value="Average">Average</option>

                                <option value="Poor">Poor</option>

                            </select>

                            <br clear="all"><br>

                            <input type="submit" value="Save" name="update_expsummary" class="profile_picbutton fl-right" style="margin-right:30px;" ><br clear="all"><br>

                            <img src="../images/loader.gif" class="dn save_exp_summary">

                        </form>

                    </div>



                    <h5>2.2 Experiences in Home Tutoring </h5>

                    <br clear="all">

                    <div class="div_list">

                        <span style="color:#4C90FE;width:35%;text-align:center;">Subject And Class Taught</span>

                        <span style="color:#4C90FE;width:33%;text-align:center;">Student's School/University </span>

                        <span style="color:#4C90FE;width:18%;text-align:center;" >Remarks/Performance</span>

                    </div>

                    <?php foreach($private_experience as $experience) {  ?>

                    <div class="div_list" id="private_exp_<?php echo $experience['private_experience_id']; ?>">

                        <span style="width:35%;text-align:center;"><?php echo $experience['subject_taught']; ?></span>

                        <span style="width:33%;text-align:center;"><?php echo $experience['school']; ?></span>

                        <span style="width:15%;text-align:center;" ><?php echo $experience['remarks']; ?></span>

                        </span><button class="icon_button" onclick="delete_private_tutoring_item(<?php echo $experience['private_experience_id']; ?>);"><img src="../images/cancel.png"></button>

                    </div>

                    <?php } ?> 

                    <div id="div_private_tutor_last_item"></div>



                    <div id="edit_private_tutor_popup" class="ExperiencesBox formright div_list">

                        <form action="update_private_tutor_experience" name="frm_private_tutor_experience" id="frm_private_tutor_experience" method="post">  

                            <br clear="all">

                            <input type="text" class="textbox5" id="txt_subjects_taught" name="txt_subjects_taught" style="width:316px;" />

                            <input type="text" class="textbox5" id="txt_private_tutor_school" name="txt_private_tutor_school" style="width:320px;" />

                            <input type="text" class="textbox5" id="txt_private_tutor_remarks" name="txt_private_tutor_remarks" style="width:125px;" onfocus="if(this.value=='(Optional)')this.value='';" value="(Optional)" onblur="if(this.value=='')this.value='(Optional)';"/>

                            <br clear="all">

                            <div style="width:340px;padding-left:18px;" class="fl-left">e.g. Maths for class VI.</div>

                            <div style="width:340px;padding-left:12px;" class="fl-left">e.g. G D Goenka school.</div>                             

                            <div class="fl-left" style="width:150px;padding-left:15px;">e.g. 95%.</div><br clear="all"><br>

                            <input type="submit" value="Save Experience" name="update_private_tutor" class="profile_picbutton fl-right" style="margin-right:27px;">

                            <img src="../images/loader.gif" class="dn save_exp_private"><br clear="all"><br>

                        </form>

                    </div>



                    <h5>2.3 Experiences in Educational Organization</h5>

                    <br clear="all">

                    <div class="div_list"><span style="color:#4C90FE;width:356px;text-align:center;">Educational Organization Name</span><span style="color:#4C90FE;width:400px;text-align:center;" >Designation</span><!-- <span style="color:#4C90FE;width:8%;text-align:center;">Start Year</span><span style="color:#4C90FE;width:8%;text-align:center;">End Year</span> --></div>

                    <?php foreach($organization_experience as $experience) {  ?>

                    <div class="div_list" id="orgn_exp_<?php echo $experience['experience_id']; ?>"><span style="width:390px;text-align:center;"><?php echo $experience['school_uni']; ?></span><span style="width:400px;text-align:center;" ><?php echo $experience['designation']; ?></span><span style="width:7%;text-align:center;"><?php echo $experience['start_year']; ?></span><span style="width:7%;text-align:center;"><?php echo $experience['end_year']; ?></span><button class="icon_button" onclick="delete_organization_experience_item(<?php echo $experience['experience_id']; ?>);"><img src="../images/cancel.png"></button></div>

                    <?php } ?> 

                    <div id="div_orgnexperience_last_item"></div>

                    <div id="edit_organization_popup" class="ExperiencesBox formright div_list">

                        <form action="update_organization_experience" name="frm_organization_experience" id="frm_organization_experience" method="post">  

                            <br clear="all">

                            <input type="text" class="textbox5" id="txt_school_university" name="txt_school_university" style="width:390px;" />

                            <input type="text" class="textbox5" id="txt_designation" name="txt_designation" style="width:400px;" />

                            <!-- <select class="selectbox2" name="sel_orgn_exp_start_year" id="sel_orgn_exp_start_year">

                                <option value="">Select</option>

                                <?php $year = "";

                                for($ctr=2013;$ctr>=1960;$ctr--) {?>

                                <option value="<?php echo $ctr; ?>" ><?php echo $ctr; ?></option>

                                <?php  } ?>

                            </select> -->

                            <!-- <select class="selectbox2" name="sel_orgn_exp_end_year" id="sel_orgn_exp_end_year">

                                <option value="">Select</option>

                                <option value="Present">Present</option>

                                <?php $year = "";

                                for($ctr=2013;$ctr>=1960;$ctr--) {?>

                                <option value="<?php echo $ctr; ?>" ><?php echo $ctr; ?></option>

                                <?php  } ?>

                            </select> -->

                            <div style="width:415px;padding-left:18px;" class="fl-left">e.g. Delhi Public School/Nirma University/Aakash Institute.</div>

                            <div style="width:440px;padding-left:12px;" class="fl-left">e.g. Chemistry teacher/ Computer trainer/ English Instructor/HOD of physics.</div>                             

                            <br clear="all"><br>

                            <input type="submit" value="Save Experience" name="update_organization_experience" class="profile_picbutton fl-right" style="margin-right:24px;">

                            <img src="../images/loader.gif" class="dn save_exp_orgn">

                            <br clear="all"><br>

                        </form>

                    </div>

                    <br clear="all"><br>

                    <input type="button" value="Next >" style="margin-right:24px;" name="page2_next" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_education','bt_tab_tutor','btn_education');">

                    <input type="button" value="< Prev" name="page2_prev" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_teaching_skills','bt_tab_tutor','btn_teaching_skills');">

                </div> <!-- Mandatory for end of the page-->   

                              

                <div id="dash_tutor_education" class="tab_tutor" style="display:none;">

                    <div class="formright">

                        <h5>3.1 Education Background</h5>

                        <br clear="all">

                      	<div class="div_list">

                            <span style="color:#4C90FE;width:150px;text-align:center;">Course</span>

                            <span style="color:#4C90FE;width:180px;text-align:center;" >Specialization</span>

                            <span style="color:#4C90FE;width:300px;text-align:center;">University/Institution</span>

                            <span style="color:#4C90FE;width:100px;text-align:center;">Passout Year</span>

                        </div>

                        <?php foreach($education_details as $education) {  ?>

                        <div class="div_list" id="education_detail_<?php echo $education['tutor_education_id']; ?>">

                            <span style="width:150px;text-align:center;"><?php echo $education['level']; ?></span>

                            <span style="width:180px;text-align:center;" ><?php echo $education['specialization']; ?></span>

                            <span style="width:290px;text-align:center;"><?php echo $education['completed_from']; ?></span>

                            <span style="width:100px;text-align:center;"><?php if($education['passout_year'] == 1){ echo "Persuing"; } else { echo $education['passout_year']; } ?></span>

                            <button class="icon_button" onclick="delete_education_detail_item(<?php echo $education['tutor_education_id']; ?>);"><img src="../images/cancel.png"></button>

                        </div>

                        <?php } ?> 

                        <div id="div_educationdetail_last_item"></div>

                        <div id="edit_educationdetail_popup" class="ExperiencesBox formright div_list">

                            <form action="add_education_background" name="frm_education_background" id="frm_education_background" method="post">  

                                <br clear="all"><br>

                                <select class="selectbox2" name="sel_degree" id="sel_degree" style="width:150px;">

                                    <!-- <option value="Bechalor">Bachelor</option> <!-- spelling deifference -->

                                    <!-- <option value="Master">Master</option>

                                    <option value="Doctorate">Doctorate</option>

                                    <option value="XII">XII</option>

                                    <option value="X">X</option> -->

                                    <option value="">Select</option>

                                    <option value="BTech">BTech</option>

                                    <option value="BSc">BSc</option>

                                    <option value="BE">BE</option>

                                    <option value="BCom">BCom</option>

                                    <option value="BBA">BBA</option>

                                    <option value="BCA">BCA</option>

                                    <option value="BA">BA</option>

                                    <option value="MSc">MSc</option>

                                    <option value="MTech">MTech</option>

                                    <option value="ME">ME</option>

                                    <option value="MCom">MCom</option>

                                    <option value="MA">MA</option>

                                    <option value="MCA">MCA</option>

                                    <option value="MBA">MBA</option>

                                    <option value="MS">MS</option>

                                    <option value="Diploma">Diploma</option>

                                    <option value="Teacher Training">Teacher Training</option>

                                    <option value="PgD">PgD</option>

                                    <option value="PhD">PhD</option>

                                    <option value="Professional Course">Professional Course</option>

                                    <option value="Bachelor Degree">Bachelor Degree</option>

                                    <option value="Master Degree">Master Degree</option>

                                </select>

                                <input type="text" class="textbox5" id="txt_specialization" name="txt_specialization" />

                                <input type="text" class="textbox5" id="txt_completed_from" name="txt_completed_from" style="width:300px;" />

                                <select class="selectbox2" name="sel_passout_year" id="sel_passout_year">

                                    <option value="">Select</option>

                                    <option value="1">Pursuing</option>

                                    <?php $year = "";

                                    for($ctr=2013;$ctr>=1960;$ctr--) {?>

                                    <option value="<?php echo $ctr; ?>" ><?php echo $ctr; ?></option>

                                    <?php  } ?>

                                </select>

                                <div style="width:240px;margin-left:15px;" class="fl-left">e.g. Chemistry, Finance </div>

                                <div style="width:240px;margin-left:180px;" class="fl-left">e.g. Delhi University</div>

                                <br clear="all"><br>

                                

                                <input type="submit" value="Save Education Detail" name="update_education_background" class="profile_picbutton fl-right" style="margin-right:25px;">

                                <img src="../images/loader.gif" class="dn edu_back_loader">

                                <br clear="all"><br>

                            </form>

                        </div>



                        <!-- Achievement section --> 

                        <div class="formright">

                            <h5>3.2 Achievements/Certifications/Competitive exams</h5>

                            <br clear="all">

                            <div class="div_list">

                                <span style="color:#4C90FE;width:490px;text-align:center;">Achievements/Certifications/Competitive exams</span>

                                <span style="color:#4C90FE;width:240px;text-align:center;" >Score/Percentage/Rank</span>

                            </div>

                            <?php foreach($achievements as $achievement) {  ?>

                                <div class="div_list" id="achievement_detail_<?php echo $achievement['achievement_id']; ?>">

                                    <span style="width:500px;text-align:center;"><?php echo $achievement['achievement_name']; ?></span>

                                    <span style="width:130px;text-align:center;" ><?php echo $achievement['achievement_measure']; ?></span>

                                    <span style="width:120px;text-align:center;" ><?php echo $achievement['achievement_score']; ?></span>

                                    <button class="icon_button" onclick="delete_achievement_item(<?php echo $achievement['achievement_id']; ?>);"><img src="../images/cancel.png"></button>

                                </div>

                            <?php } ?> 

                        <div id="div_achievements_last_item"></div>



                        <div id="edit_achievements_popup" class="ExperiencesBox formright div_list">

                            <form action="add_tutor_achievements" name="frm_achievements" id="frm_achievements" method="post">  

                                <br clear="all"><br>

                                <input type="text" class="textbox5" id="txt_achievement_name" name="txt_achievement_name" style="width:490px;"/>

                                <select class="selectbox2" name="sel_achievement_measure" id="sel_achievement_measure" style="width:130px;">

                                    <option value="Score" >Score</option>

                                    <option value="Rank" >Rank</option>

                                    <option value="Percentage" >Percentage</option>

                                    <option value="Percentile" >Percentile</option>

                                    <option value="Band" >Band</option>

                                </select>

                                <input type="text" class="textbox5" id="txt_achievement_score" name="txt_achievement_score" style="width:155px;" />

                                <!-- <select class="selectbox2" name="sel_achievement_year" id="sel_achievement_year">

                                    <option value="">Select</option>

                                    <?php $year = "";

                                    for($ctr=2013;$ctr>=1960;$ctr--) {?>

                                    <option value="<?php echo $ctr; ?>" ><?php echo $ctr; ?></option>

                                    <?php  } ?>

                                </select> -->

                                <div style="padding-left:18px;width:654px;" class="fl-left" >e.g. TOEFL/ Gate/ NET /Gold Medalist from Delhi University.</div>

                                <div style="padding-left:18px;" class="fl-left" >e.g. 97.</div>

                                <br clear="all"><br>

                                <input type="submit" value="Save Detail" name="save_achievement_detail" class="profile_picbutton fl-right" style="margin-right:25px;">

                                <img src="../images/loader.gif" class="dn edu_back_loader">

                                <br clear="all"><br>

                            </form>

                        </div>

                    </div>

                    <br clear="all"><br>

                    <input type="button" value="Next >" style="margin-right:24px;" name="page3_next" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_profile','bt_tab_tutor','btn_profile');">

                    <input type="button" value="< Prev" name="page3_prev" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_experience','bt_tab_tutor','btn_experience');">

                </div> <!-- Mandatory for end of the page-->   

                </div> <!-- Mandatory for end of the page-->   

                <div id="dash_tutor_profile" class="tab_tutor" style="display:none;">

                    <div class="formright">

                    <form name="frm_update_profile" id="frm_update_profile" action="update_tutor_profile" method="post"><br clear="all">

                    <h5>4.0 Personal Info</h5>                    

                    <div class="div_list">

                        <span class="pp_span" style="float:right;"><a href="reset_password" >Reset Password</a></span>

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Full Name </span><input type="text" class="text-personal-info " name="full_name" id="full_name" value="<?php echo $tutor[0]['full_name']; ?>" />

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Email </span><input type="text" class="text-personal-info " name="email" id="email" value="<?php echo $tutor[0]['email']; ?>" />                            

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Mobile No. for SMS Alert</span><input type="text" class="text-personal-info " name="sms_alert_no" id="sms_alert_no" value="<?php echo $tutor[0]['sms_alert_no']; ?>" readonly=""/>

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Alternate Mobile No.</span><input type="text" class="text-personal-info " name="alternate_mobile_no" id="alternate_mobile_no" value="<?php echo $tutor[0]['alternate_mobile']; ?>" />

                    </div>
                    <?php $commutation = explode(",",$tutor[0]['mode_of_commutation']); ?>
                    <div class="div_list">

                        <span class="pp_span">Mode of commutation</span>
                        <input type="checkbox" style="float:left;margin:10px;" name="commutation[]" value="PRIVATE" <?php if(in_array("PRIVATE",$commutation)){ echo "checked"; } ?> />
                        <span>Private Vehicle</span>&nbsp;&nbsp;
                        <input type="checkbox" name="commutation[]" value="PUBLIC" style="float:left;margin:10px;" <?php if(in_array("PUBLIC",$commutation)){ echo "checked"; } ?> />
                        <span>Public Transport</span>

                    </div>
                    <?php $preffered_methods = explode(",",$tutor[0]['preferred_teaching_methods']); ?>
                    <div class="div_list">

                        <span class="pp_span">Interested In</span>
                        <input type="checkbox" style="float:left;margin:10px;" name="preferred_teaching_methods[]" value="school-teaching" <?php if(in_array("school-teaching",$preffered_methods)){ echo "checked"; } ?> />
                        <span>School Teaching</span>
                        &nbsp;<input type="checkbox" name="preferred_teaching_methods[]" value="private-tution" style="float:left;margin:10px;" <?php if(in_array("private-tution",$preffered_methods)){ echo "checked"; } ?> />
                        <span>Private Tutions</span>
                        &nbsp;<input type="checkbox" name="preferred_teaching_methods[]" value="institute" style="float:left;margin:10px;"<?php if(in_array("institute",$preffered_methods)){ echo "checked"; } ?> />
                        <span>Institutes</span>
                        &nbsp;<input type="checkbox" name="preferred_teaching_methods[]" value="online-tutoring" style="float:left;margin:10px;" <?php if(in_array("online-tutoring",$preffered_methods)){ echo "checked"; } ?> />
                        <span>Online Tutoring</span>

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Date of birth</span><input type="text" class="text-personal-info " name="birthdate" id="birthdate" value="<?php echo date('d-m-Y',strtotime($tutor[0]['birthdate'])); ?>" readonly >

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Gender</span><input type="radio" <?php if($tutor[0]['gender'] ==1){ echo "checked"; } ?> class="" name="gender" value="1" style="float:left;margin:10px;" ><span>Male</span><input type="radio" <?php  if($tutor[0]['gender'] == 2){ echo "checked"; } ?> value="2" style="float:left;margin:10px;" name="gender"><span>Female</span>

                    </div>                                      

                    <div class="div_list">

                        <span class="pp_span">Address Line 1</span><input type="text" class="text-personal-info " name = "address_line1" id="address_line1" value="<?php echo $tutor[0]['address_line1']; ?>"  />

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Address Line 2</span><input type="text" class="text-personal-info " name = "address_line2" id="address_line2" value="<?php echo $tutor[0]['address_line2']; ?>" />

                    </div>

                    <div class="div_list">

                        <span class="pp_span">City</span>

                        <select class="text-personal-info" name ="city" id="city" style="width:320px;">

                            <?php $city = $tutor[0]['city']; ?>

                            <option value="1" <?php if($city == 1) echo "selected"; ?> >New Delhi</option>

                            <option value="2" <?php if($city == 2) echo "selected"; ?> >Gurgaon</option>

                            <option value="3" <?php if($city == 3) echo "selected"; ?> >Faridabad</option>

                            <option value="4" <?php if($city == 4) echo "selected"; ?> >Noida</option>
                            <option value="5" <?php if($city == 5) echo "selected"; ?> >Ghaziabad</option>

                        </select> 

                    </div>

                    <div class="div_list">

                        <span class="pp_span">Pin Code</span><input type="text" class="text-personal-info " name ="zip_code" value="<?php if(!empty($tutor[0]['zip_code'])) echo $tutor[0]['zip_code']; ?>" required />

                    </div>

                    <div class="div_list">

                    <input type="submit" value="Finish" name="update_profile" class="profile_picbutton" style="margin-left:310px;margin-top:3px;">

                    </div>

                    </form>

                    <br>

                    <input type="button" value="< Prev" name="page4_prev" style="margin-right:24px;" class="popup_button fl-right" onclick="tab_working('tab_tutor','dash_tutor_education','bt_tab_tutor','btn_education');">

                    </div>

                </div>

        	</div>

            <aside class="innerbottom"></aside>

		</div>

    </section>

</div>

<div id="premium_membership_popup" class="ExperiencesBox formright" style="display:none;">

    <h5 style="width:808px;margin-top:0px;">Become a premium tutor <a href="javascript:void(0);" onclick="$('#premium_membership_popup').dialog('close');" id="close_premium_membership_popup">X Close</a></h5><br clear="all">

    <div id="tabs" class="div_list" style="width:815px;">

        <ul style="width:808px;">

            <li><a href="#tabs-1" style="color:black;font-size:16px;">Benefits</a></li>

            <li><a href="#tabs-2" style="color:black;font-size:16px;">Packages</a></li>

            <li><a href="#tabs-3" style="color:black;font-size:16px;">Undertaking</a></li>

            <li><a href="#tabs-4" style="color:black;font-size:16px;">Payment Options</a></li>

        </ul>

        <div id="tabs-1" class="faq_border premium_membership_tab" style="height:500px;">

            <br clear="all">

            <ul>

                <li>As soon as you become a premium tutor, we start contacting you with details of prospective students in your area with good rates, as and when they arise. We work hard to match your strengths with the need of children to make it a positive experience for you.</li><br clear="all"><br />

                <li>We send leads directly on your registered mobile number through sms, as and when they arise, so that you can immediately call the parent/student and get your class fixed.</li><br clear="all"><br />

                <li>Trymytutor gives three features to their premium members, these are <b>‘Guaranteed’</b>, <b>‘Verified’</b> & <b>‘Right’</b> to attract more parents and students. These features are introduced for the mark of guarantee, genuine & verified for your contact informations, subjects & class you teach and area mentioned in your profile, to the parents or students searching for that particular service.</li><br clear="all"><br />

                <li>We offer personally and friendly attention to all our tutors. We try to accommodate individual needs and preferences.</li><br clear="all"><br />

                <li>Once you are registered with Trymytutor, you get so many assignments that you never need to pay any other agencies. You can take as many tuition you want.</li><br clear="all"><br />

            </ul>

        </div>

        <div id="tabs-2" class="faq_border" style="height:500px;">

            <br clear="all">

            <table style="margin-left:60px;">

                <tr>

                    <th>Features</th>

                    <th>Free</th>

                    <th>Commission Plan</th>

                    <th>One-shot Plan</th>

                </tr>

                <tr>

                    <td>Membership Validity</td>

                    <td> X </td>

                    <td>Lifetime*</td>

                    <td>6 months</td>

                </tr>

                <tr>

                    <td>Number of Leads</td>

                    <td> X </td>

                    <td>Unlimited*</td>

                    <td>25</td>

                </tr>

                <tr>

                    <td>Promotion through SMS</td>

                    <td> X </td>

                    <td>Valid for Lifetime*</td>

                    <td>Valid for 6 months</td>

                </tr>

                <tr>

                    <td>Promotion through Website</td>

                    <td> Free for 3 Months </td>

                    <td>Valid for Lifetime*</td>

                    <td>Valid for 6 months</td>

                </tr>

                <tr>

                    <td>TMT Verified</td>

                    <td> X </td>

                    <td>Valid for Lifetime*</td>

                    <td>Valid for 6 months</td>

                </tr>

                <tr>

                    <td>TMT Guarantee</td>

                    <td> X </td>

                    <td>Valid for Lifetime*</td>

                    <td>Valid for 6 months</td>

                </tr>

                <tr>

                    <td>Our Commission Fee</td>

                    <td> X </td>

                    <td>50% from the First Month Fee of every tuition</td>

                    <td>No Commission Charged</td>

                </tr>

                <tr>

                    <td>Charges</td>

                    <td> Free </td>

                    <td>1100/-</td>

                    <td>2500/-</td>                    

                </tr>

            </table>

            <div>

                <br clear="all">

                <label><b>*Depending on your performance.<br /><br /> Your Performance is measured on the basis of these points : </b></label><br clear="all">

                <ul style="margin-left:15px;">

                    <li>How many tuitions you are confirming/maturing/materialising.</li>

                    <li>How much return(commission fee) you are paying to the agency.</li>

                    <li>How punctual and active you are in updating us time to time about the progress of the student referred to you.</li>

                    <li>What feedback parents are giving us about you.</li>

                    <li>What is the performance of the student you have been teaching.</li>

                    <li>How well-dressed and well-mannered you are.</li>

                </ul>

            </div>

            <br clear="all"><br clear="all">

        </div>

        <div id="tabs-3" class="faq_border premium_membership_tab" style="height:500px;">

            <br clear="all">

            <ul>

                <li>I shall clearly understand that this is amount charged for the service and maintenance of institute's office because it has already invested a huge amount in advertisements, Transport, offices, legal works, staffs, communication and finalization of the tuition/assignment.</li><br clear="all"><br />

                <li>I shall always conduct my service with good code of ethics beneficial to the parent/student/party in relation to continued existence of quality and reliability of the tutoring offered by me.</li><br clear="all"><br />

                <li>It is my sole responsibility to verify the correctness and accurateness of my contact informations(including but not limited to name, phone numbers, email ids, residential and permanent address etc.) and also undertake to update/modify the said available contact information, classes & subjects I teach, whenever needed.</li><br clear="all"><br />

                <li>I shall indemnify and hold harmless to Trymytutor.com, its affiliates, officers, agents and employees from any claim, loss or damage including attorney’s fees, asserted by any third party including any student, parents or user of my service, due to display of my profile including the given features ‘Guaranteed’, ‘Verified’ & ‘Right’ or arising out of any action(including but not limited to provision or non-provision of any service) or inaction by me.</li><br clear="all"><br />

                <li>I also understood that if I commit a breach of duty(including all duties mentioned above) owed to the parents/students. Trymytutor may call upon me to rectify the breach failing which Trymytutor may remove the above mentioned features without any notice and without any obligation to pay me refund of fee paid by me for the same.</li><br clear="all"><br />

            </ul>

        </div>

        <div id="tabs-4" class="faq_border premium_membership_tab">

            <div id="tabsv">

                <ul>

                    <li><a class="vertical_payment_option" href="#tabsv-1">Cheque Deposit</a></li>

                    <li><a class="vertical_payment_option"  href="#tabsv-2">Cash/NEFT Transfer</a></li>

                    <li><a class="vertical_payment_option"  href="#tabsv-3">Collection from Home</a></li>

                </ul>

                 <div id="tabsv-1" style="width:550px;">

                    <ul>

                        <li>Please write a cheque in favour of <b>'The Education Academy’</b> with account number <b>90311010010378</b>.</li><br clear="all">

                        <li>Send SMS to 9911-699-699 once cheque is submited in bank account.</li><br clear="all">

                        <li>Once your payment received, we will start contacting you with details of prospective students in your area.</li><br clear="all"><br />

                    </ul>

                </div>

                <div id="tabsv-2" style="width:550px;">

                    <ul>

                        <li>Deposit a premium membership fees via Cash/NEFT transfer in any of the following bank branches</li><br clear="all">

                        <li>Send SMS to 9911-699-699 once fees is deposited in bank account.</li><br clear="all">

                        <li>Once your payment received. we will start contacting you with details of prospective students in your area.</li><br clear="all"><br />

                        <li><b>ICICI Bank</b><br clear="all">

                            Vasant Vihar Branch<br clear="all">

                            Current Account<br clear="all"> 

                            A/c No : 006505500662<br clear="all">

                            A/c Name : The Education Academy <br clear="all">

                            IFSC Code :ICIC0000065 <br clear="all"><br />

                        </li>
                        <li><b>Yes Bank </b><br clear="all">

                            Vasant Vihar Branch<br clear="all">

                            Current Account<br clear="all"> 

                            A/c No : 026483800000800<br clear="all">

                            A/c Name : The Education Academy <br clear="all">

                            IFSC Code :YESB0000264 <br clear="all"><br />

                        </li>
                        <li>

                            <b>Syndicate Bank</b><br clear="all">

                            C-Block, Vasant Vihar Branch,New Delhi<br clear="all">

                            Current Account<br clear="all"> 

                            A/c No : 90311010010378<br clear="all"> 

                            A/c Name : The Education Academy<br clear="all"> 

                            IFSC Code : SYNB0009031 <br clear="all"><br />

                        </li>
                        
                        <li><b>Panjab National Bank</b><br clear="all">

                            Motibagh Branch<br clear="all">

                            Saving Account<br clear="all"> 

                            A/c No : 0994001500003553<br clear="all">

                            A/c Name : Sundeep Kumar Singh <br clear="all">

                            IFSC Code :PUNB0099400 <br clear="all"><br />

                        </li>                      

                        <li>

                            <b>IDBI Bank</b><br clear="all">

                            Janakpuri Branch,New Delhi<br clear="all">

                            Saving Account<br clear="all">

                            A/c No : 0192104000120791<br clear="all">

                            A/c Name : Sundeep Kumar Singh <br clear="all">

                            IFSC Code :IBKL0000192<br clear="all"><br />

                        </li>

                        <br />

                        <li>

                            <b>Union Bank of India</b><br clear="all">

                            Anand Niketan Branch,New Delhi<br clear="all">

                            Saving Account<br clear="all">

                            A/c No : 403502010012926<br clear="all">

                            A/c Name : Sundeep Kumar Singh <br clear="all">

                            IFSC Code :UBIN0540358<br clear="all"><br />

                        </li>

                    </ul>

                </div>

                <div id="tabsv-3" style="width:550px;">

                    <ul>

                        <li>We are collecting payment from your home.</li><br clear="all">

                        <li>Send SMS to 9911-699-699 with Full Name, Registered Mobile Number,<br> Full Address with pincode, date for collection and premium membership<br> package name.</li><br clear="all">

                        <li>Once your payment received, we will start contacting you with details of prospective students in your area.</li><br clear="all"><br />

                    </ul>

                </div>

            </div>

            <br clear="all">

        </div>

    </div>

</div>
<script type="text/javascript">
$(document).ready(function(){
    /* To upload a profile picture */
    $('#input_upload_image').on('change', function() 
     {

        $('#profile_pic_upload_form').ajaxForm({
            beforeSend: function() {
                jQuery("#image-loader").show();
            },
            uploadProgress: function() {
                jQuery("#image-loader").show();
                jQuery("#profile_pic_upload_form").hide();
            },
            success: function() {
                jQuery("#profile_pic_upload_form").hide();
            },
            complete: function(xhr) {
                jQuery("#image-loader").hide();
                jQuery("#profile_pic_upload_form").hide();
                jQuery("#status").append(xhr.responseText);
                
            }
        }).submit();
    }); 
    /* Next and Previous button for tab start */ 
    $(".ui-tabs-panel").each(function (i) {
        var totalSize = $(".ui-tabs-panel").size() - 1;
        if (i != totalSize) {
            next = i + 1;
            $(this).append("<a href='#' class='next-tab mover profile_picbutton fl-right' style='margin-bottom:5px;color:#fff;' rel='" + next + "'>Next Page &#187;</a>");
        }
        if (i != 0) {
            prev = i-1;
            $(this).append("<a href='#' class='prev-tab mover profile_picbutton fl-right' style='margin-bottom:5px;color:#fff;'  rel='" + prev + "'>&#171; Prev Page</a>");
        }
    });
    $('.next-tab, .prev-tab').click(function () {
        var cc = $(this).attr("rel");
        $('#tabs').tabs({ active: parseInt(cc) });
        return false;
    });
    /* Next and Previous button for tab end */ 
});
</script>

<div id="upload_profile_picture" style="border:4px Dashed gray;">
    <a class="fl-right" onclick="jQuery('#upload_profile_picture').dialog('close');" href="javascript:void(0);">X Close</a>
    <div id="status"></div>
    <img src="../images/image-loader.gif" id="image-loader" class="dn" style="font-size: 22px; padding: 120px 250px 20px 260px;" >
    <form name="profile_pic_upload_form" id="profile_pic_upload_form" enctype="multipart/form-data" action="upload_profile_picture" method="post" style="font-size: 22px; padding: 140px 100px 20px 100px;">
        <div id="image-info" style="color:gray;padding-bottom:10px;" >Please upload a picture with .jpeg, .png, .gif format. </div>
        <input type="file" name="image" id="input_upload_image" size="30" />
        <input type = 'reset' id = 'resetform' value = 'reset' class="dn" /><br /><br />
        <ul style="font-size:14px;margin-left:15px;color:gray;">
            <li>Your profile photo is the first thing which people notice</li>
            <li>Upload a Good, Clear & Smiling profile picture</li>
            <li>Make sure students/parents can see your face clearly</li>
        </ul>
        <!-- <input type="submit" class="profile_picbutton" name="upload" value="Upload" /> -->
    </form>
</div>
<script>
//(function() {
$(document).ready(function(){
    
});
//})();       
</script>