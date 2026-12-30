<?php
class Tutor_education extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
    }
    function add_education_detail($data){
    	$this->db->insert('tutor_educations', $data);
		return $this->db->insert_id();
    }
     function get_education_detail($data){
        if(!empty($data['private_experience_id'])) { 
             $cond_array = array(
                'tutor_id' =>$data['tutor_id'] ,
                'private_experience_id' => $data['private_experience_id']
                );
        } else {
            $cond_array = array(
                'tutor_id' =>$_SESSION['tutor_id'] 
                );
        }
        $this->db->select('*');
        $this->db->from('tutor_educations');
        $this->db->where($cond_array);
        $this->db->order_by("tutor_education_id","asc");
        $query = $this->db->get();
        return $query->result_array(); 
    }
    function delete_education_detail($data){
        $id = $data['tutor_education_id'];
        $cond = array(
                'tutor_education_id' => $id,
                'tutor_id' => $_SESSION['tutor_id']
            );
        $this->db->where($cond);
        $this->db->delete('tutor_educations'); 
    }
    function profile_education_detail($id){
        $cond_array = array(
            'tutor_id' =>$id
        );
        $this->db->select('*');
        $this->db->from('tutor_educations');
        $this->db->where($cond_array);
        $this->db->order_by("education_id","desc");
        $query = $this->db->get();
        return $query->result_array(); 
    }
}
?>