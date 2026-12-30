<?php
class Tutoring_Experience_model extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function insert_record($data){
		$this->db->insert('tutoring_experiences', $data);
        return $this->db->insert_id();
	}
	public function update_record($teaching_experience_id=0, $data = array()){
		if($teaching_experience_id){
			$this->db->update('tutoring_experiences', $data, array('teaching_experience_id' => $teaching_experience_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_record($data){
		$this->db->delete("tutoring_experiences",$data);
	}

	public function get_tutoring_experince($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('tutoring_experiences',$cond_array);
        return $query->result_array();
	}

} 
?>