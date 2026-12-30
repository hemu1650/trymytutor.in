<?php
class Tutor_Education_model extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function insert_record($data){
		$this->db->insert('tutor_educations', $data);
        return $this->db->insert_id();
	}
	public function update_record($education_detail_id=0, $data = array()){
		if($education_detail_id){
			$this->db->update('tutor_educations', $data, array('education_id' => $education_detail_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_record($data){
		$this->db->delete("tutor_educations",$data);
	}

	public function get_education_details($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('tutor_educations',$cond_array);
        return $query->result_array();
	}
}
?>