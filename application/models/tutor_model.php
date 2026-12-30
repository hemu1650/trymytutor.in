<?php 
class Tutor_model extends CI_Model {

    var $full_name   = '';
    var $email = '';
    var $mobile    = '';

    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    
    function get_last_ten_entries()
    {
        $query = $this->db->get('entries', 10);
        return $query->result();
    }

    function add_tutor($data)
    {
    	
        $this->db->insert('tutors', $data);
        return $this->db->insert_id();
    }

    function update_tutor_profile($data,$tutor_id)
    {
    	
        $this->db->update('tutors', $data, array('tutor_id' => $tutor_id));
    }

    public function update_record($tutor_id=0, $data = array()){
        if($tutor_id){
            $this->db->update('tutors', $data, array('tutor_id' => $tutor_id));   
            return $tutor_id;
        }
        else 
            return 0;
       
    }
    public function get_detail($tutor_id=0,$fields=''){
        if($fields){
            $this->db->select($fields);
            $cond_array = array('tutor_id'=>$tutor_id);
        } else {
            $cond_array = array('tutor_id'=>$tutor_id);
        }

        $query =$this->db->get_where('tutors',$cond_array);
        return $query->row(1); 
    }
    
	function update_tutor_profile_pic($data, $tutor_id){
		// echo"<pre>";
		// print_r($data);
		// exit();
		 $this->db->update('tutors', $data, array('tutor_id' => $tutor_id));
	}

    function update_resent_verification_code($data,$id)
    {
        $this->db->update('tutor', $data, array('id' => $id));
    }
    
    function update_skill($data){
        
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));   
    }
    function update_areas($data){
        
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));   
    }
    function update_experiencesummary($data){
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));   
    }
    
    function update_introduction($data){
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));   
    }
    function get_skill(){
        $cond_array = array('id' => $_SESSION['tutor_id']);
        $this->db->select('sub_skill');
        $this->db->from('tutor');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->result_array(); 
    }

    function get_tutor_detail($id,$selection_parameter){
        $cond_array = array('tutor_id' => $id);
        $this->db->select($selection_parameter);
        $this->db->from('tutors');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->row(); 
    }
    function verify_login($data){
        $this->db->from('tutor');
        $this->db->select('id,password'); 
        $this->db->where($data);
        $query = $this->db->get();
        return $query->row(1);    
    }

    function search_tutor($data){

        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(DISTINCT skills.skill_name) as subject_string,GROUP_CONCAT(tutor_areas.area_id) as covering_areas,GROUP_CONCAT(DISTINCT tutoring_experiences.teaching_experience_id) as tutoring_exp_ids, COUNT(DISTINCT tutoring_experiences.teaching_experience_id) as student_taught_exp";
        $sql .=" FROM";
        $sql .=" (SELECT Tutor.tutor_id,Tutor.name as full_name,Tutor.profile_pic_name as avatar,about_tutor,teaching_since,student_taught,paid_member from tutors as Tutor where 1=1 and  Tutor.about_tutor <> '' order by avatar DESC,tutor_id DESC) as temp_tutor";
        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" INNER JOIN tutor_areas on tutor_areas.tutor_id = temp_tutor.tutor_id";
        $sql .=" LEFT JOIN tutoring_experiences on temp_tutor.tutor_id=tutoring_experiences.tutor_id";
        $sql .=" where temp_tutor.tutor_id>0";
        if($data['subjects']){
            $sql .=" and skills.skill_name LIKE '%".$data['subjects']."%'";
        }
        $sql .=" and temp_tutor.paid_member ='1'";
        $sql .=" group by temp_tutor.tutor_id order by student_taught_exp DESC, temp_tutor.avatar DESC,temp_tutor.tutor_id DESC  LIMIT ".$data['record_offset'].",12";

        $query = $this->db->query($sql);
        return $query->result_array(); 
    }
    function get_tutor_list($data){

        $sql = "SELECT temp_tutor.*,GROUP_CONCAT( DISTINCT skills.skill_name) as subject_string,GROUP_CONCAT(tutor_areas.area_id) as covering_areas,GROUP_CONCAT(DISTINCT tutoring_experiences.teaching_experience_id) as tutoring_exp_ids, COUNT(DISTINCT tutoring_experiences.teaching_experience_id) as student_taught_exp";
        $sql .=" FROM";
        // $sql .=" LEFT JOIN tutor_skills on skills.skill_id=tutor_skills.skill_id";
        // $sql .=" LEFT JOIN";
        //,1022,531,537,665,774,801,684,616,397,295,285,930,271,823,75,1102,1025,535,502,431
        $sql .=" (SELECT Tutor.tutor_id,Tutor.name as full_name,Tutor.profile_pic_name as avatar,about_tutor,teaching_since,student_taught,paid_member from tutors as Tutor where 1=1 and  Tutor.about_tutor <> '' order by avatar DESC,tutor_id DESC) as temp_tutor";

        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" LEFT JOIN tutor_areas on tutor_areas.tutor_id = temp_tutor.tutor_id";
        $sql .=" LEFT JOIN tutoring_experiences on temp_tutor.tutor_id=tutoring_experiences.tutor_id";
        $sql .=" where temp_tutor.tutor_id>0";
        $sql .=" group by temp_tutor.tutor_id order by student_taught_exp DESC, temp_tutor.avatar DESC,temp_tutor.tutor_id DESC LIMIT 0,25";

     $query = $this->db->query($sql); //LIMIT 0,".$data['limit']
        return $query->result_array();    
    }
    function get_all_tutor_list(){
        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(DISTINCT skills.skill_name) as subject_string";
        $sql .=" FROM";
        $sql .=" (SELECT Tutor.id as tutor_id,Tutor.* from tutor as Tutor where 1=1 and  Tutor.about_tutor <> ''  order by Tutor.avatar DESC,Tutor.id DESC) as temp_tutor";
        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" where temp_tutor.tutor_id>0";
        $sql .=" group by temp_tutor.tutor_id order by temp_tutor.avatar DESC,temp_tutor.tutor_id DESC LIMIT 0,25";
        $query = $this->db->query($sql); //LIMIT 0,".$data['limit']
        return $query->result_array(); 
    }

    function set_verification_flag($tutor_id){
     $data = array('verify_flg' => 1);  
     $this->db->update('tutor', $data, array('id' => $tutor_id));      
    }
    function ext_verification($data){
        $query = $this->db->query("SELECT id from tutor where sms_alert_no=".$data['sms_alert_no']." and sms_verification_code='".$data['verification_code']."' and verify_flg =1");
        $res = $query->result_array();
       if(empty($res)){
            $query = $this->db->query("SELECT id from tutor where sms_alert_no=".$data['sms_alert_no']." and sms_verification_code='".$data['verification_code']."' and verify_flg = 0");
            return $query->result_array(); 
       }  else {
            return "registered";
       }   
            
    }
function search_tutor_zonewise($data){
        $zone_name = $data['zone_name']; 
        $cond="";
        $central_delhi = explode(",","110001,110002,110004,110006,110011,110055");
        $east_delhi = explode(",","110031,110051,110091,110092,110096,110032,110053,110093,110094,110095");
        $north_delhi = explode(",", "110033,110036,110039,110040,110042,110056,110071,110007,110009,110052,110054,110084");
        $south_delhi = explode(",","110020,110025,110044,110047,110048,110065,110076,110003,110013,110014,110019,110024,110049,110016,110017,110021,110022,110023,110029,110030,110062,110068,110037,110038,110057,110061,110066,110067,110070,110074");
        $north_west_delhi = explode(",","110034,110035,110041,110081,110085,110086,110088,110089");
        $gurgaon = explode(",","121104,121101,121102,122003,122004,122006,122008,122009,122010,122011,122015,122016,122017,122018,122050,122051,122101,122102,122103,122104,122105,122106,122107,122108,122211,122508,123003,123413,123414,123502,123504,123505,123506");
        $faridabad = explode(",","121001,121002,121003,121004,121005,121006,121007,121008,121009,121010,121011,121101,121103,121106");
        $noida = explode(",","201008,201301,201302,201303,201304,201305,201307,201309,201310,203131,203135,203141,203155,203201,203202,203203,203207,203208,203209,201306,201308");
        $ghaziabad = explode(",","201001,201002,201003,201004,201005,201007,201009,201010,201011,201012,201013,201014,201016,201102,201201,201204,201206,245101,245201,245301,245304");
        if($zone_name == "CentralDelhi"){
            // foreach($central_delhi as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (110001,110002,110004,110006,110011,110055)";
        } else if($zone_name == "EastDelhi"){
            // foreach($east_delhi as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (110031,110051,110091,110092,110096,110032,110053,110093,110094,110095)";
        } else if($zone_name == "NorthDelhi"){
            // foreach($north_delhi as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (110033,110036,110039,110040,110042,110056,110071,110007,110009,110052,110054,110084)";
        } else if($zone_name == "SouthDelhi"){
            // foreach($south_delhi as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (110020,110025,110044,110047,110048,110065,110076,110003,110013,110014,110019,110024,110049,110016,110017,110021,110022,110023,110029,110030,110062,110068,110037,110038,110057,110061,110066,110067,110070,110074)";
        } else if($zone_name == "NorthWestDelhi"){
            // foreach($north_west_delhi as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (110034,110035,110041,110081,110085,110086,110088,110089)";
        } else if($zone_name == "Gurgaon"){
            // foreach($gurgaon as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (121104,121101,121102,122003,122004,122006,122008,122009,122010,122011,122015,122016,122017,122018,122050,122051,122101,122102,122103,122104,122105,122106,122107,122108,122211,122508,123003,123413,123414,123502,123504,123505,123506)";
        } else if($zone_name == "Faridabad"){
            // foreach($faridabad as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (121001,121002,121003,121004,121005,121006,121007,121008,121009,121010,121011,121101,121103,121106)";
        } else if($zone_name == "Noida"){
            // foreach($noida as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (201008,201301,201302,201303,201304,201305,201307,201309,201310,203131,203135,203141,203155,203201,203202,203203,203207,203208,203209,201306,201308)";
        }  else if($zone_name == "Ghaziabad"){
            // foreach($ghaziabad as $pincode){
            //     if(!empty($cond)) 
            //         $cond .= " or LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            //     else     
            //         $cond .= " LOCATE(".$pincode.",tutor_areas.area_id) >0";    
            // }
            $cond = "tutor_areas.area_id IN (201001,201002,201003,201004,201005,201007,201009,201010,201011,201012,201013,201014,201016,201102,201201,201204,201206,245101,245201,245301,245304)";
        } else {
            $cond = " 1=1 ";
        }

        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(DISTINCT skills.skill_name) as subject_string,GROUP_CONCAT(tutor_areas.area_id) as covering_areas,GROUP_CONCAT(DISTINCT tutoring_experiences.teaching_experience_id) as tutoring_exp_ids, COUNT(DISTINCT tutoring_experiences.teaching_experience_id) as student_taught_exp";
        $sql .=" FROM";
        $sql .=" (SELECT Tutor.tutor_id,Tutor.name as full_name,Tutor.profile_pic_name as avatar,about_tutor,teaching_since,student_taught,paid_member from tutors as Tutor where 1=1 and  Tutor.about_tutor <> '' order by avatar DESC,tutor_id DESC) as temp_tutor";
        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" INNER JOIN tutor_areas on tutor_areas.tutor_id = temp_tutor.tutor_id";
        $sql .=" LEFT JOIN tutoring_experiences on temp_tutor.tutor_id=tutoring_experiences.tutor_id";
        $sql .=" where temp_tutor.tutor_id>0";
        if(!empty($cond)){
            $sql .=" and ".$cond;
        }

        $sql .=" group by temp_tutor.tutor_id order by student_taught_exp DESC,temp_tutor.avatar DESC,temp_tutor.tutor_id DESC  LIMIT ".$data['record_offset'].",12";
        // echo $sql; die;
        $query = $this->db->query($sql); //LIMIT 0,".$data['limit']
        return $query->result_array(); 
    }

    function insert_additional_subject($data){
         $this->db->insert('new_subject', $data);
        return $this->db->insert_id();
    }

    function set_new_password($data){  
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));      
    }

    function get_tutor_selected_subject($tutor_id){
        $query = $this->db->query("SELECT TutorSkill.skill_id,Skill.skill_name from tutors as Tutor LEFT JOIN tutor_skills as TutorSkill on Tutor.tutor_id = TutorSkill.tutor_id LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id where 1=1 and Skill.skill_name!='' and Tutor.tutor_id=".$tutor_id);
        return $query->result_array();       
    }

    function get_tutor_selected_areas($tutor_id){
        $query = $this->db->query("SELECT Tutorarea.area_id,Areapincode.area_name from tutors as Tutor LEFT JOIN tutor_areas as Tutorarea on Tutor.tutor_id = Tutorarea.tutor_id LEFT JOIN area_pincode as Areapincode on Areapincode.pincode = Tutorarea.area_id where 1=1 and Areapincode.area_name!='' and Tutor.tutor_id=".$tutor_id ." group by Areapincode.pincode");
        return $query->result_array();       
    }


    /* THis function is for admin panel*/
    function add_pincode($data){
        $this->db->insert('area_pincode', $data);
        return $this->db->insert_id();
    }

      /* THis function is for admin panel*/
    function add_subject($data){
        $this->db->insert('skills', $data);
        return $this->db->insert_id();
    }

    function correct_skills(){
        $query =  $this->db->query("select * from skills");   
        $skill_array = $query->result_array();
        $ctr=0;
        $query = $this->db->query("SELECT sub_skill,id from tutor ");
        $tutors = $query -> result_array();
        
        foreach ($tutors as $key => $tutor) {
            $selected_subject = explode(",",$tutor['sub_skill']);    
            foreach($selected_subject as $key1 => $sel_sub){
                foreach ($skill_array as $key2 => $skill) {
                    if($skill['skill_name'] ==  $sel_sub){
                        $query =  $this->db->query("Insert into tutor_skills (tutor_id,skill_id) VALUES (".$tutor['id'].",".$skill['skill_id'].")");   
                        $ctr++;
                    }
                }
            }
        }

        echo $ctr;
    }

    function get_tutor_id_from_mobile_number($mobile_number){
        $cond_array = array('mobile' => $mobile_number);
        $this->db->select('tutor_id');
        $this->db->from('tutors');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->row(1); 
    }

    function get_tutor_id_from_email($email){
        $cond_array = array('email' => $email);
        $this->db->select('tutor_id');
        $this->db->from('tutors');
        $this->db->where($cond_array);
        $query = $this->db->get();
        return $query->row(1); 
    }

    function track_last_login($data)
    {
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));
    }

    static function formatTutorName($tutor_name){
        $tutor = explode(" ",$tutor_name);

        if(count($tutor) == 1){
            return $tutor_name;
        } else if (count($tutor) == 2) {
            $name = strtoupper(substr($tutor[0],0,1));
            $name = $name.". ".$tutor[1];
            return $name;  
        } else if (count($tutor) == 3) {
            $name = strtoupper(substr($tutor[0],0,1));
            $name1 = strtoupper(substr($tutor[1],0,1));
            $name = $name.". ".$name1.". ".$tutor[2];
            return $name;  
        }  else if (count($tutor) == 4) {
            $name = strtoupper(substr($tutor[0],0,1));
            $name1 = strtoupper(substr($tutor[1],0,1));
            $name2 = strtoupper(substr($tutor[2],0,1));
            $name = $name.". ".$name1.". ".$name2.". ".$tutor[3];
            return $name;  
        } else {
            return $tutor_name;
        }       
    }

    function deleteTutor($tutor_id){

        $this->db->trans_start();
        $this->db->query('delete from tutor where id='.$tutor_id);
        $this->db->query('delete from tutor_skills where tutor_id='.$tutor_id);
        $this->db->query('delete from exp_organization where tutor_id='.$tutor_id);
        $this->db->query('delete from tutor_achievements where tutor_id='.$tutor_id);
        $this->db->query('delete from tutor_educations where tutor_id='.$tutor_id);
        $this->db->query('delete from private_tutor_experiences where tutor_id='.$tutor_id);
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
            return false;
        }
        else
        {
            $this->db->trans_commit();
            return true;
        }
    }

    static function  getFormattedAboutTutor($abt_tutor){
        $string = ucfirst(strtolower($abt_tutor));     

        $string = preg_replace_callback('/[.!?].*?\w/', function($matches) { return strtoupper($matches[0]); }, $string);

        echo $string;
    }

    function getWebstatistics(){
        $statistics = array();
        $query = $this->db->query("select count(tutor_id) as total_tutors from tutors");
        $res = $query->result_array(); 
        $statistics['tutors'] = $res[0]['total_tutors'];
        $query = $this->db->query("select count(school_id) as total_schools from schools");
        $res = $query->result_array();
        $statistics['schools'] = $res[0]['total_schools'];
        $query = $this->db->query("SELECT count(distinct (case when mobile is not null then mobile else null end)) as total_leads from leads");
        $res = $query->result_array(); 
        $statistics['leads'] = $res[0]['total_leads'];

        $query = $this->db->query("select skill_name from skills");
        $res = $query->result_array(); 
        $xdata = array();
        foreach($res as $r){
            $xdata[] = $r['skill_name'];
        }

       $statistics['all_skill_list'] =  json_encode($xdata);

        return $statistics;
    }

    public function getTutorResiAreaDetail($tutor_id){
        $query = $this->db->query("SELECT Tutor.area_id,AreaPincode.area_name,AreaPincode.pincode from tutors as Tutor LEFT JOIN area_pincode as AreaPincode on AreaPincode.area_id=Tutor.area_id where Tutor.tutor_id=".$tutor_id);
        return $query->result_array();
    }
}
?>