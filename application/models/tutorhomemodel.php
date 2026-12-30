<?php
class Tutorhomemodel extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

//////////Personal Tutoring Experience////////////////////

	public function add_experience($data){
		$this->db->insert('tutoring_experiences', $data);
        return $this->db->insert_id();
	}
	public function update_experience($teaching_experience_id=0, $data = array()){
		if($teaching_experience_id){
			$this->db->update('tutoring_experiences', $data, array('teaching_experience_id' => $teaching_experience_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_experience($data){
		$this->db->delete("tutoring_experiences",$data);
	}

	public function get_tutoring_experince($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('tutoring_experiences',$cond_array);
        return $query->result_array();
	}

///////////Tutor Education //////////////////////////
	public function insert_tutor_edu($data){
		$this->db->insert('tutor_educations', $data);
        return $this->db->insert_id();
	}
	public function update_tutor_edu($education_detail_id=0, $data = array()){
		if($education_detail_id){
			$this->db->update('tutor_educations', $data, array('education_id' => $education_detail_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_tutor_edu($data){
		$this->db->delete("tutor_educations",$data);
	}

	public function get_tutor_edu_details($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('tutor_educations',$cond_array);
        return $query->result_array();
	}

///////////Tutor Details////////////////////
	function update_tutor_profile($data,$tutor_id)
    {
    	
        $this->db->update('tutors', $data, array('tutor_id' => $tutor_id));
    }
	public function get_tutor_detail($tutor_id,$fields=''){
        if($fields){
            $this->db->select($fields);
            $cond_array = array('tutor_id'=>$tutor_id);
        } else {
            $cond_array = array('tutor_id'=>$tutor_id);
        }

        $query =$this->db->get_where('tutors',$cond_array);
        return $query->row(1); 
    }


////////////////Skills////////////////////////
    function get_skill_list()
    {
        $query =  $this->db->query("select * from skills order by skill_category_id,skill_subcategory_id,skill_id ASC");   
        return    $result = $query->result_array();
    }
    function get_all_categories(){
        $query =  $this->db->query("select * from skill_categories");   
        return    $result = $query->result_array();
    }
    function get_all_subcategories(){
        $query =  $this->db->query("select * from skill_subcategories");   
        return    $result = $query->result_array();
    }
    function associate_skill_with_tutor($subject_string,$tutor_id){
        $this->db->query("Delete from tutor_skills where tutor_id=".$tutor_id);
        if(!empty($subject_string))   {
            $query =  $this->db->query("Insert into tutor_skills (tutor_id,skill_id) VALUES ".$subject_string);   
            return    $result = $this->db->affected_rows();
        } else {
            return false;
        }        
    }

    function get_auto_skill($search_term){
        $query =  $this->db->query("SELECT skill_name,
        							skill_id 
        							from skills 
        							where skill_name LIKE '%".$search_term."%' 
        							ORDER by skill_name ASC");   
        $results = $query->result_array();
        $skills = array();
        foreach($results as $result){
            $skills[] = array("value" => $result['skill_name'],
                        "skill_id" =>  $result['skill_id']
                        );
        }
        return $skills;
    }


/////////////////tutor Subjects////////////////////
    function get_tutor_selected_subject($tutor_id){
        $query = $this->db->query("SELECT 
        						TutorSkill.skill_id,
        						Skill.skill_name 
        						from tutors as Tutor 
        						LEFT JOIN tutor_skills as TutorSkill on Tutor.tutor_id = TutorSkill.tutor_id 
        						LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id 
        						where Skill.skill_name!='' and Tutor.tutor_id=".$tutor_id);
        return $query->result_array();       
    }

    function add_subject($data){
        $this->db->insert('skills', $data);
        return $this->db->insert_id();
    }


//////////////////Tutor Areas///////////////////////
    function get_pincode_zonewise(){
    	$query =  $this->db->query("SELECT 
    								group_concat(Area.area_name) as area_name_list,
    								group_concat(Area.area_id) as area_id__list,
    								Zone.zone_id,
    								Area.pincode,
    								Zone.zone_name,
    								Area.city_id,
    								Area.area_id,
    								City.city_name 
    								from zone as Zone 
    								LEFT JOIN area_pincode as Area on Area.zone_id=Zone.zone_id 
    								LEFT JOIN city as City on City.city_id = Area.city_id 
    								group by Area.pincode 
    								order by Area.city_id,Zone.zone_id ASC");   
        return  $result = $query->result_array();
    }

    function get_selected_areas($tutor_id){
    	$query = $this->db->query("SELECT Area.pincode,
    							   group_concat(Area.area_name) as area_name_list 
    							   from tutor_areas as TutorArea 
    							   LEFT JOIN area_pincode as Area on Area.pincode = TutorArea.area_id 
    							   WHERE TutorArea.tutor_id=".$tutor_id." 
    							   GROUP BY Area.pincode 
    							   ORDER by Area.city_id ASC");
    	return  $result = $query->result_array();
    }
    function update_tutor_areas($data){
        
        $this->db->insert_batch('tutor_areas', $data); 
    }
    
    function delete_tutor_areas($tutor_id){
    	$this->db->where('tutor_id',$tutor_id);
        $this->db->delete('tutor_areas'); 
    }

    function get_auto_area_pincode($search_term){
        $query =  $this->db->query("SELECT zone_id,
        							area_id,
        							area_name,
        							pincode,
        							latitude,
        							longitude 
        							from area_pincode 
        							where area_name 
        							LIKE '%".$search_term."%' or pincode LIKE '%".$search_term."%' 
        							order by area_name ASC");   
        $results = $query->result_array();

        $query =  $this->db->query("select * from zone");   
        $zones = $query->result_array();
        $zone_list = array();
        foreach ($zones as $key => $zone) {
            $zone_list[$zone['zone_id']] = $zone['zone_name'];
        }
        $zone_list[0] = "No Zone";

        $area = array();
        foreach($results as $result){
            $area[] = array('value' =>  $result['area_name']." ".$zone_list[$result['zone_id']],
                            'latitude' => $result['latitude'],
                            'longitude' => $result['longitude'],
                            'area_id' => $result['area_id']);
        }
        return $area;
    }

    function get_zone_list(){
        $query = $this->db->get("zone");
        return $query->result_array();
    }

    public function getTutorResiAreaDetail($tutor_id){
        $query = $this->db->query("SELECT 
        						   Tutor.area_id,
        						   AreaPincode.area_name,
        						   AreaPincode.pincode 
        						   from tutors as Tutor 
        						   LEFT JOIN area_pincode as AreaPincode on AreaPincode.area_id=Tutor.area_id
        						   where Tutor.tutor_id=".$tutor_id);
        return $query->result_array();
    }

///////////////Organization Experience/////////////////
    public function insert_org_record($data){
		$this->db->insert('organization_experiences', $data);
        return $this->db->insert_id();
	}
	public function update_org_record($organization_experience_id=0, $data = array()){
		if($organization_experience_id){
			$this->db->update('organization_experiences', $data, array('organization_experience_id' => $organization_experience_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_org_record($data){
		$this->db->delete("organization_experiences",$data);
	}

	public function get_organization_experince($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('organization_experiences',$cond_array);
        return $query->result_array();
	}

///////////////Leads /////////////////////////
	function getTutorLeadRefrence($tutor_id){
        $query = $this->db->query("SELECT group_concat(LA.status) as status_ids,
        						   leads.* 
        						   from leads
        						   left join lead_assignments as LA on LA.lead_id = leads.lead_id
        						   left join tutor_lead_refrences as LeadRefrence on LeadRefrence.lead_id = leads.lead_id
        						   where 1=1 and LA.tutor_id=".$tutor_id." 
        						   group by leads.lead_id");
        $result =  $query ->result_array();
        return $result;
    }

    public function getLeadAssignmentStaticsForTutor($tutor_id){
        $query = $this->db->query("SELECT GROUP_CONCAT(status) as status_list,
        						   YEAR(DATE_FORMAT(FROM_UNIXTIME(assignment_dt) , '%Y-%m-%d' ))  as year 
        						   from lead_assignments  
            					   where lead_assignments.tutor_id=".$tutor_id." 
            					   group by YEAR( DATE_FORMAT( FROM_UNIXTIME( assignment_dt) , '%Y-%m-%d' ) )");
        return $query->result_array();
    }



} 
?>