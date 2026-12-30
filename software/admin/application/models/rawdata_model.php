<?php
class Rawdata_model extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function save_record($data){
		$this->db->insert('rawdatas', $data);
        return $this->db->insert_id();
	}
	public function list_rawdata($limit,$offset){
		$cond_array = array();
        $query =$this->db->get_where('rawdatas',$cond_array,$limit,$offset);
        return $query->result(); 
	}

} 
?>