<?php
class Organization_Experience_model extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function insert_record($data){
		$this->db->insert('organization_experiences', $data);
        return $this->db->insert_id();
	}
	public function update_record($organization_experience_id=0, $data = array()){
		if($organization_experience_id){
			$this->db->update('organization_experiences', $data, array('organization_experience_id' => $organization_experience_id));   
			return 1;
		}
		else 
			return 0; 
	}
	public function delete_record($data){
		$this->db->delete("organization_experiences",$data);
	}

	public function get_organization_experince($tutor_id){
		$cond_array = array('tutor_id'=>$tutor_id);
        $query =$this->db->get_where('organization_experiences',$cond_array);
        return $query->result_array();
	}

} 
?>