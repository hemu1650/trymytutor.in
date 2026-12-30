<?php
class Tutor_education extends CI_Model {
	
	function __construct()
    {
        parent::__construct();
    }
    function add_education_detail($data){
    	$this->db->insert('tutor', $data);
		return $this->db->insert_id();
    }
}
?>