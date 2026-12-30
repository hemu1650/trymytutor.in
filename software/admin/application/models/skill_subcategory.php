<?php 
class Skill_subcategory extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function get_skill_subcategories()
    {
        $query =  $this->db->get("skill_subcategories");   
        return    $result = $query->result_array();
    }
    public function insert_record($data){
        $this->db->insert('skill_subcategories', $data);
        return $this->db->insert_id();
    }
    public function update_record($skill_subcategory_id=0, $data = array()){
        if($skill_subcategory_id){
            $this->db->update('skill_subcategories', $data, array('skill_subcategory_id' => $skill_subcategory_id));   
            return $skill_subcategory_id;
        }
        else 
            return 0;
    }

    public function delete_record($data){
        $this->db->delete("skill_subcategories",$data);
    }
}