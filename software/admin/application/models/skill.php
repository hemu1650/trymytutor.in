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
    function get_filtered_skill($search_term){
        $query =  $this->db->query("select skill_name,skill_id from skills where skill_name LIKE '%".$search_term."%' order by skill_name ASC");   
        $results = $query->result_array();
        $skills = array();
        foreach($results as $result){
            $skills[] = array("value" => $result['skill_name'],
                        "skill_id" =>  $result['skill_id']
                        );
        }
        return $skills;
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
    public function insert_record($data){
        $this->db->insert('skills', $data);
        return $this->db->insert_id();
    }
    public function update_record($skill_id=0, $data = array()){
        if($skill_id){
            $this->db->update('skills', $data, array('skill_id' => $skill_id));   
            return $skill_id;
        }
        else 
            return 0;
    }

    public function delete_record($data){
        $this->db->delete("skills",$data);
    }

    public function getSkillIdFromName($skill_name){
        $query =  $this->db->query("select * from skills where skill_name='".$skill_name."'");   
        return    $result = $query->result_array();
    }
    
}
?>