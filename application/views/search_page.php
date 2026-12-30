<script src="https://code.jquery.com/jquery-2.1.1.min.js" type="text/javascript"></script>
<style type="text/css">
    .ui-autocomplete {
        background-color: white;
        list-style-type: none;
        padding: 5px;
        width: 300px;
        z-index: 999;
    }
    .ui-helper-hidden-accessible {
        display: none;
    }
</style>
<style>
#country-list{float: left;
    list-style: none;
    margin-top: 3px;
	margin-right:100px;
    padding-top: 0px;
    margin-left: 80px;
    width: 523px;
    position: absolute;
	z-index:999;
	height:auto;
	max-height:324px;
	overflow-y:auto;
	background: #f0f0f0;
	border-radius:0 0 6px 6px;
}
#country-list::-webkit-scrollbar-track
{
	-webkit-box-shadow: inset 0 0 6px #799eb2;
	border-radius: 10px;
	background-color: #CCCCCC;
}

#country-list::-webkit-scrollbar
{
	width: 12px;
	background-color: #dbc5b0;
}

#country-list::-webkit-scrollbar-thumb
{
	border-radius: 10px;
	background-color: #decba5;
	background-image: -webkit-linear-gradient(90deg,
											  transparent,
											   80%,
											  transparent,
											  transparent)
}
#country-list li{padding:6px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;color:#000;}
#country-list li:hover{background:#ece3d2;cursor: pointer;}
#search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}
@media only screen and (max-width: 500px) {
#country-list{
	float:left;
    margin-left: 0px;
    width: 270px;
	margin-top:-25px;
   }
#suggesstion-box{margin-left:0px; margin-right:200px; float:left; width:auto; margin-top:-34px;}   
#country-list li{padding: 5px; font-size:12px;}
	
}
</style>
<script>
$(document).ready(function(){
	$("#home_searchbox").keyup(function(){
		$.ajax({
		type: "POST",
		url: "https://trymytutor.com/home/skill_list",
		data:'keyword='+$(this).val(),
		beforeSend: function(){ $("#home_searchbox").css("background","#FFF url(LoaderIcon.gif) no-repeat 165px"); },
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data);
			$("#home_searchbox").css("background","#FFF");
		}
		});
	});
});

function selectCountry(val) {
$("#home_searchbox").val(val);
$("#suggesstion-box").hide();
}
</script>
<?php 
if(!empty($tutors)) { 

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
}

$this->load->helper('form'); 
?>
<div class="banner clearfix archive">
    <div class="container">
        <div class="row ">
            <div class="col-md-8 col-md-offset-2 tmt-form">
                <form name="frm_tutor_search" class="form-inline" id="frm_tutor_search" action="search" method="get"  onsubmit="return validateForm();" >
                <span class="input-text">
                        <input type="text" class="form-control" name="tutor_for" id="home_searchbox" onBlur="if(this.value=='')this.value='Type Subject & Standard';" value="<?php if(empty($_GET['tutor_for'])) echo "Type Subject & Standard"; else echo $_GET['tutor_for']; ?>" onFocus="if(this.value=='Type Subject & Standard')this.value='';" placeholder="What service you are looking for ?" autocomplete="false">
                    </span>
                    <input type="submit" name="" value="Find A Tutor" class="subbox btn btn-primary">
					<div id="suggesstion-box"></div>
				</form>
				
            </div>
        </div>
    </div>
</div>
<div class="tutorlist">
    <div class="container"  id="masonry_div">
        <input type="hidden" name="selection_start_from" id="selection_start_from" value="12">
        <input type="hidden" name="lazyload_request_status" id="lazyload_request_status" value="0">
        <input type="hidden" name="stop_further_lazyload" id="stop_further_lazyload" value="0">
        <div class="row" id="search_content">
            <?php  foreach($tutors as $tutor) { 
                $hidden= array("hd_tutor_id"=> $tutor['tutor_id']); 
                echo form_open('tutor/detail/'.$tutor['tutor_id'].'/'.Tutor_model::formatTutorName($tutor['full_name']),'',$hidden); 
                ?> 
                    <div class="col-md-6 col-xs-12">
                        <div class="tutor">
                            <div class="row">
                                <div class="col-md-3 col-xs-3">
                                    <?php 
                                   
                                        $profile_pic=(empty($tutor['avatar']))?"default3.png":$tutor['avatar'];
                                         // $profile_pic="default3.png";
                                         if($profile_pic=="hello")
                                          $profile_pic= "default3.png";
                                        
                                    ?>
                                    <img src="<?php echo base_url()."/software/admin/avatar/".$profile_pic; ?>" alt="user" />
                                </div>
                                <div class="col-md-9 col-xs-9">
                                    <h3> <?php echo Tutor_model::formatTutorName($tutor['full_name']); ?> </h3>
                                    <span><i class="fa fa-bar-chart"></i><strong><?php  $st_count = $tutor['student_taught_exp']; 
                                    echo !empty($st_count)?$st_count:1;
                                        ?>+</strong> Students taught</span>
                                    <span>
                                        <i class="fa fa-star"></i>
                                        <strong>
                                            <?php if(is_numeric($tutor['teaching_since']) && $tutor['teaching_since'] > 0){ 
                                                echo date("Y")-$tutor['teaching_since'];
                                            } else { 
                                                echo "0";
                                            } ?>+</strong> Years of experience</span>
                                        <?php
                                            $cd = $ed = $nd = $sd = $wd = $nwd = $grgn = $frd = $noida =  $gz = 0;
                                            if(isset($tutor['covering_areas']))
                                                $areas = explode(",",$tutor['covering_areas']); 
                                            else 
                                                $areas = array();
                                            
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
                                    <span><i class="fa fa-map-marker"></i><strong></strong><?php echo !empty($zone_list)?substr($zone_list,0,-2):''; ?></span>
                                    <?php 
                                        $tutor_intro = strip_tags($tutor['about_tutor']);
                                        $read_more_link = base_url()."tutor/detail/".$tutor['tutor_id']."/".Tutor_model::formatTutorName($tutor['full_name']);
                                        if(strlen($tutor_intro) > 200){
                                            
                                            $tutor_intro_part = str_split($tutor_intro,200);
                                            $tutor_intro = $tutor_intro_part[0]."<a class='more_link' href=".$read_more_link." >...read more</a>";
                                        } else {
                                            $tutor_intro = $tutor_intro;
                                        }
                                    ?>
                                    <p>
                                        <?php echo  Tutor_model::getFormattedAboutTutor($tutor_intro); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="tutor-subject">
                                <h5>Teaching </h5>
                                <span>
                                <?php 
                                    if(strlen($tutor['subject_string']) > 70 ){
                                        echo substr($tutor['subject_string'],0,70); 
                                    } else {
                                        echo $tutor['subject_string'];
                                    }
                                ?>
                                </span>
                                <a href="<?php echo $read_more_link; ?>" class="dtl-btn"> Detail</a>
                                <?php
                                $link = "";
                                if(!empty($_GET['tutor_for']))
                                    $link = "&tutor_for=".$_GET['tutor_for'];  
                                ?>
                                <a href="<?php echo base_url(); ?>inquiry/register?tutor=<?php echo base64_encode($tutor['tutor_id']); ?><?php echo $link; ?>" class="dtl-btn"> Hire tutor</a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</div>
<textarea style="display: none;" id="all_sub_list"><?php echo $statistics['all_skill_list']; ?></textarea>