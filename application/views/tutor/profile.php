<?php 
    $profile_pic=empty($profileinfo->profile_pic_name)?"default3.png":$profileinfo->profile_pic_name;
?>
<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-52135cfa052755f5"></script>
    
        <meta property="og:locale" content="en_US" />
<meta property="og:type" content="profile" />
<meta property="og:title" content="<?php echo Tutor_model::formatTutorName($profileinfo->name); ?> from Trymytutor" />
<meta property="og:description" content="<?php echo strip_tags($profileinfo->about_tutor); ?>" />
<meta property="og:url" content="http://trymytutor.com/tutor/detail/<?php echo $profileinfo->tutor_id?>" />
<meta property="og:image" content="<?php echo base_url()."software/admin/avatar/".$profile_pic; ?>" />

<meta property="og:site_name" content="Trymytutor.com" />


        <div id="header" style="background-image:url('<?php echo base_url(); ?>assets/new_design/images/banner-2.jpg') ">
            <div class="container">
            <figure class="profile-picture" style="background-image: url('<?php echo base_url()."software/admin/avatar/".$profile_pic; ?>')"></figure>
            <div class="profile-stats">
                <ul>
                    <li>
                        <?php if($profileinfo->teaching_since > 0 ) { echo date('Y')-$profileinfo->teaching_since; } else { echo "1"; } ?>+ <span>Years of experience</span>
                    </li> 

                    <li>
                        <strong><?php  $st_count = count($private_experience); echo !empty($st_count)?$st_count:1; ?>+ <span>Students Taught at TMT</span>
                    </li>
                </ul>
            </div>
                <h1><?php echo Tutor_model::formatTutorName($profileinfo->name); ?> 
                </h1>
            </div>
        </div>
        
        <div class="container profile-inormation-page ">
            <div class="row">
            	<div>
                    <div class="panel-group">
                      <div class="panel panel-default">
                        <div class="panel-heading" style="margin-right: 1030px;">
                          <h4 class="panel-title">
                            <a data-toggle="collapse" href="#collapse1">Share Profile</a>
                          </h4>
                        </div>
                        <div id="collapse1" class="panel-collapse collapse">
                          <ul class="list-group" style="padding: 5px;">
                            <!-- Go to www.addthis.com/dashboard to customize your tools -->
                            <div class="addthis_inline_share_toolbox"></div>
                          </ul>
                        </div>
                      </div>
                    </div>

		        	   
                    
		        </div>
                <div class="col-sm-4 card">
                    <div class="rating profile-info info">
                        <h3>
                            Rating <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                            <span class="fa fa-star"></span>
                        </h3>
                        <dl class="skillz">
                            <dt>Punctuality</dt>
                            <dd>98</dd>
                            <dt>Communication
                            </dt>
                            <dd>86</dd>
                            <dt>
                                Student's Satisfaction
                            </dt>
                            <dd>28</dd>
                            <dt>
                                English Fluency
                            </dt>
                            <dd>28</dd>
                            <dt>
                                Dressup
                            </dt>
                            <dd>28</dd>
                            <dt>
                                Confidence
                            </dt>
                            <dd>32</dd>
                        </dl>
                    </div>
                </div>
                <div class="col-sm-8">
                <div class="aboutus profile-info">
                    <h3> About me</h3>
                    <p>
                        <?php 
                        $tutor_sentence = explode("\n",$profileinfo->about_tutor);
                        $tmp_sentence = array();
                        foreach ($tutor_sentence as $key => $info) {
                            $tmp_sentence[] = ucfirst((trim($info)));  
                        }
                        $about_tutor = implode("\n",$tmp_sentence);
                        $about_tutor = explode(".",$about_tutor);
                        $tutor_sentence = array();
                        foreach ($about_tutor as $key => $info) {
                            $arr = explode(' ',trim($info));
                            $temp  = ucfirst((trim($arr[0])));  
                            unset($arr[0]);
                            $tutor_sentence[] = $temp." ".implode(" ",$arr);
                        }
                        echo $tutor_sentence =  implode(". ",$tutor_sentence); 
                        ?>
                    </p>
                    <?php
                    $link = "";
                    if(isset($search_text) &&  !empty($search_text))
                        $link = "&tutor_for=".$search_text;  
                    ?>
                    <a href="<?php echo base_url(); ?>inquiry/register?tutor=<?php echo base64_encode($profileinfo->tutor_id); ?><?php echo $link; ?>" class="request-demo-class">Request A Demo class</a>
                </div>
                </div>                
            </div>
        </div>
        <div class="container">
            
            <div class="row">
                <div class="col-md-6">
                    <div class="profile-info">
                    <h3> Tutor information</h3>
                    <?php 
                    if(!empty($profileinfo->current_profession)){ ?>
                    <strong>Current Profession</strong><span> - <?php echo $profileinfo->current_profession; ?></span></br>
                    <?php } ?>
                    <strong>Interested in</strong><span> - One On One Tutoring </span></br>
                    <strong>Teaching Since</strong><span> - <?php  echo $profileinfo->teaching_since; ?></span></br>
                    <?php if(!empty($residentail_area[0]['area_name'])){ ?>
                    <strong>Resident Area</strong><span> - <?php  echo $residentail_area[0]['area_name']; ?></span></br>
                    <?php } ?>
                    <?php if(!empty($profileinfo->age)){ ?>
                    <strong>Age</strong><span> - <?php  echo $profileinfo->age; ?></span>
                    <?php } ?>
                    </div>
                </div>
                <?php if(!empty($education)) { ?>
                <div class="col-md-6">
                    <div class="profile-info">
                        <h3> Educational Qualifications </h3>
                        <ul>
                            <?php foreach($education as $edu){ 
                                $edu_str = "";
                                if(!empty($edu['degree'])){
                                    $edu_str .= $edu['degree'];
                                    if(!empty($edu['specialization']))
                                        $edu_str .= " (".$edu['specialization'].")";
                                    if(!empty($edu['university']))
                                        $edu_str .= " from ".$edu['university'];

                                }
                                ?>
                                <li class="prf_detail_list"><?php echo $edu_str; ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="row">
                <?php if(!empty($preffered_skills)) { ?>
                <div class="col-md-6">
                    <div class="profile-info">
                        <h3> Teaching Subjects </h3>
                        <ul class="subject">
                            <?php foreach($preffered_skills as $preffered_skill){ ?>
                                <li><?php echo $preffered_skill['skill_name']; ?></li>
                            <?php }  ?>
                        </ul>
                    </div>
                </div>
                <?php } if(!empty($preffered_areas)) { ?>
                <div class="col-md-6">
                    <div class="profile-info">
                        <h3> Preffered Areas for Teaching </h3>
                        <ul class="area">
                            <?php foreach($preffered_areas as $area){ ?>
                                <li><?php echo $area['area_id'].'-'.$area['area_name']; ?></li>
                            <?php }  ?>                
                        </ul>
                    </div>
                </div>
                <?php } ?>
                <?php if(!empty($orgnization_experience)) { ?>
                <div class="col-md-6">
                    <div class="profile-info">
                        <h3> Organization Experience </h3>
                        <ul class="area">
                            <?php foreach($orgnization_experience as $experience){ 
                                $orgn_experience = "";
                                if(!empty($experience['designation'])){
                                    $orgn_experience .= "Worked as ".$experience['designation'];
                                    if(!empty($experience['organization_name']))
                                        $orgn_experience .=" at ".$experience['organization_name'];
                                }
                                ?>
                                <li class="prf_detail_list"> <?php echo $orgn_experience; ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php } if(!empty($private_experience)) { ?>
                <div class="col-md-6">
                    <div class="profile-info">
                        <h3> Personal Tutoring Experience </h3>
                        <ul class="area">
                            <?php foreach($private_experience as $experience) { 
                                $experience1 = "";
                                if(!empty($experience['subject_class'])){
                                    $experience1 .= "Taught ".$experience['subject_class'];
                                    if(!empty($experience['school']))
                                        $experience1 .= " student from ".$experience['school'];
                                }
                                ?>
                                <li class="prf_detail_list"><?php echo $experience1; ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <?php } ?>
                <div class="fb-comments" data-href="http://trymytutor.com/tutor/detail/<?php echo $profileinfo->tutor_id; ?>" data-numposts="5"></div>
            </div>
        </div>
        <!-- <div class="container comment-section">
            <div class="col-xs-2">
                <div class="userimage">
                    <img src="assets/images/user-image.jpg" alt="username">
                
            </div>
            </div>
                <div class="col-xs-10">
                <div class="usercomment">
                <form>
                    <textarea placeholder="Message"></textarea>
                </form>
            </div>
            </div>
        </div> -->

                        <script type="text/javascript">
                    $("document").ready(function(){
                        $("#footer").hide();
                    });
                </script>