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
        $this->db->insert('tutor', $data);
        return $this->db->insert_id();
    }

    function update_tutor_profile($data)
    {
        $this->db->update('tutor', $data, array('id' => $_SESSION['tutor_id']));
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
        $cond_array = array('id' => $id);
        $this->db->select($selection_parameter);
        $this->db->from('tutor');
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
        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(skills.skill_name) as subject_string";
        $sql .=" FROM skills";
        $sql .=" LEFT JOIN tutor_skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" LEFT JOIN";
        $sql .=" (SELECT DISTINCT Tutor.id as tutor_id,Tutor.tmt_verified as verified,Tutor.* from tutor as Tutor";
        $sql .=" LEFT JOIN tutor_skills as TutorSkill on Tutor.id = TutorSkill.tutor_id";
        $sql .=" LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id";
        $sql .=" where Skill.skill_name LIKE '%".$data['subjects']."%' and  Tutor.about_tutor <> '' and Tutor.verify_flg = 1 and tutor_id>0";
        $sql .=" ) as temp_tutor";
        $sql .=" on tutor_skills.tutor_id=temp_tutor.tutor_id where temp_tutor.tutor_id>0";
        $sql .=" group by temp_tutor.tutor_id order by temp_tutor.verify_flg DESC,temp_tutor.avatar DESC,temp_tutor.verified DESC,temp_tutor.tutor_id DESC";
        $query = $this->db->query($sql);
        return $query->result_array(); 
    }
    function get_tutor_list($data){
        // $sql = "SELECT temp_tutor.*,GROUP_CONCAT(skills.skill_name) as subject_string";
        // $sql .=" FROM skills";
        // $sql .=" LEFT JOIN tutor_skills on skills.skill_id=tutor_skills.skill_id";
        // $sql .=" LEFT JOIN";
        // //$sql .=" (SELECT Tutor.id as tutor_id,Tutor.tmt_verified as verified,Tutor.* from tutor as Tutor where 1=1 and  Tutor.about_tutor <> '' and Tutor.verify_flg = 1) as temp_tutor";
        // $sql .=" (SELECT Tutor.id as tutor_id,Tutor.tmt_verified as verified,Tutor.* from tutor as Tutor where 1=1 and  Tutor.about_tutor <> '' and Tutor.verify_flg = 1 order by Tutor.avatar DESC,Tutor.verify_flg DESC,Tutor.id DESC LIMIT 0,25) as temp_tutor";
        // $sql .=" on tutor_skills.tutor_id=temp_tutor.tutor_id where temp_tutor.tutor_id>0";
        // $sql .=" group by temp_tutor.tutor_id order by temp_tutor.avatar DESC,temp_tutor.verify_flg DESC,temp_tutor.verified DESC,temp_tutor.tutor_id DESC LIMIT 0,25";

        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(skills.skill_name) as subject_string";
        $sql .=" FROM";
        // $sql .=" LEFT JOIN tutor_skills on skills.skill_id=tutor_skills.skill_id";
        // $sql .=" LEFT JOIN";
        $sql .=" (SELECT Tutor.id as tutor_id,Tutor.tmt_verified as verified,Tutor.* from tutor as Tutor where 1=1 and Tutor.id in (627,552,520,948,703,696,991,820,963,883,846,74,771,130,121,1094,1096,1022,531,537,665,774,801,684,616,397,150) and  Tutor.about_tutor <> '' and Tutor.verify_flg = 1 order by Tutor.avatar DESC,Tutor.verify_flg DESC,Tutor.id DESC LIMIT 0,25) as temp_tutor";
        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" where temp_tutor.tutor_id>0";
        $sql .=" group by temp_tutor.tutor_id order by temp_tutor.avatar DESC,temp_tutor.verify_flg DESC,temp_tutor.verified DESC,temp_tutor.tutor_id DESC LIMIT 0,25";


     $query = $this->db->query($sql); //LIMIT 0,".$data['limit']
        return $query->result_array();    
    }
    function get_all_tutor_list(){
        $sql = "SELECT temp_tutor.*,GROUP_CONCAT(skills.skill_name) as subject_string";
        $sql .=" FROM";
        $sql .=" (SELECT Tutor.id as tutor_id,Tutor.tmt_verified as verified,Tutor.* from tutor as Tutor where 1=1 and  Tutor.about_tutor <> '' and Tutor.verify_flg = 1 order by Tutor.avatar DESC,Tutor.verify_flg DESC,Tutor.id DESC) as temp_tutor";
        $sql .=" LEFT JOIN tutor_skills on tutor_skills.tutor_id=temp_tutor.tutor_id";
        $sql .=" LEFT JOIN skills on skills.skill_id=tutor_skills.skill_id";
        $sql .=" where temp_tutor.tutor_id>0";
        $sql .=" group by temp_tutor.tutor_id order by temp_tutor.avatar DESC,temp_tutor.verify_flg DESC,temp_tutor.verified DESC,temp_tutor.tutor_id DESC";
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
            foreach($central_delhi as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "EastDelhi"){
            foreach($east_delhi as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "NorthDelhi"){
            foreach($north_delhi as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "SouthDelhi"){
            foreach($south_delhi as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "NorthWestDelhi"){
            foreach($north_west_delhi as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "Gurgaon"){
            foreach($gurgaon as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "Faridabad"){
            foreach($faridabad as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else if($zone_name == "Noida"){
            foreach($noida as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        }  else if($zone_name == "Ghaziabad"){
            foreach($ghaziabad as $pincode){
                if(!empty($cond)) 
                    $cond .= " or LOCATE(".$pincode.",covering_areas) >0";    
                else     
                    $cond .= " LOCATE(".$pincode.",covering_areas) >0";    
            }
        } else {
            $cond = " 1=1 ";
        }
        $query = $this->db->query("SELECT * from tutor where 1=1 and (".$cond.") and sub_skill <> '' and about_tutor <> '' and verify_flg = 1 order by tmt_verified DESC,id DESC");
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
        $query = $this->db->query("SELECT TutorSkill.skill_id,Skill.skill_name from tutor as Tutor LEFT JOIN tutor_skills as TutorSkill on Tutor.id = TutorSkill.tutor_id LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id where 1=1 and Skill.skill_name!='' and Tutor.id=".$tutor_id);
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
        $cond_array = array('sms_alert_no' => $mobile_number);
        $this->db->select('id');
        $this->db->from('tutor');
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
        } else {
            return $tutor_name;
        }       
    }
}
?>