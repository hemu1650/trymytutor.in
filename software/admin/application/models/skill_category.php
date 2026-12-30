<?php 
class Skill_category extends CI_Model {


    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function get_skill_categories()
    {
        $query =  $this->db->get("skill_categories");   
        return    $result = $query->result_array();
    }

    public function insert_record($data){
        $this->db->insert('skill_categories', $data);
        return $this->db->insert_id();
    }
    public function update_record($skill_category_id=0, $data = array()){
        if($skill_category_id){
            $this->db->update('skill_categories', $data, array('skill_category_id' => $skill_category_id));   
            return $skill_category_id;
        }
        else 
            return 0;
    }

    public function delete_record($data){
        $this->db->delete("skill_categories",$data);
    }
}