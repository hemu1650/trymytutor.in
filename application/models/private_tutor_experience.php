<?php
class Private_tutor_experience extends CI_Model {
	
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }
    function add_update_privatetutor_experience($data){
    	$this->db->insert('private_tutor_experiences', $data);
		return $this->db->insert_id();
    }
    function get_private_tutoring_experience($data){
        if(!empty($data['private_experience_id'])) { 
             $cond_array = array(
                'tutor_id' =>$data['tutor_id'] ,
                'private_experience_id' => $data['private_experience_id']
                );
        } else {
            $cond_array = array(
                'tutor_id' =>$data['tutor_id'] 
                );
        }
        $this->db->select('*');
        $this->db->from('private_tutor_experiences');
        $this->db->where($cond_array);
        $this->db->order_by("private_experience_id","asc");
        $query = $this->db->get();
        return $query->result_array(); 
    }
    function del_private_tutor_exp($data){
        $id = $data['private_experience_id'];
        $this->db->where('private_experience_id', $id);
        $this->db->delete('private_tutor_experiences'); 
    }
    function profile_privateexp_detail($id){
        $cond_array = array(
            'tutor_id' =>$id
        );
        $this->db->select('*');
        $this->db->from('tutoring_experiences');
        $this->db->where($cond_array);
        $this->db->order_by("teaching_experience_id","desc");
        $query = $this->db->get();
        return $query->result_array(); 
    }
}
?>