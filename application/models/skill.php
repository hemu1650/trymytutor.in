<?php 
class Skill extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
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
    function associate_skill_with_tutor($subject_string){
        if(!empty($subject_string))   {
            $query =  $this->db->query("Insert into tutor_skills (tutor_id,skill_id) VALUES ".$subject_string);   
            return    $result = $this->db->affected_rows();
        } else {
            return 1;
        }
    }

    function get_filtered_skill($search_term){
        $query =  $this->db->query("select skill_name,skill_id from skills where skill_name LIKE '%".$search_term."%' order by skill_name ASC LIMIT 50");   
        $results = $query->result_array();
        $skills = array();
        foreach($results as $result){
            $skills[] = array("value" => $result['skill_name'],
                        "skill_id" =>  $result['skill_id']
                        );
        }
        return $skills;
    }
	
	public function getskill_list($key_strokes)
	{
		//echo $key;
		$query = $this->db->query("SELECT skill_name FROM skills WHERE skill_name LIKE '%".$key_strokes."%' ORDER BY skill_name ASC");
		return $query->result();
					
		
	}
	
	
    
}
?>