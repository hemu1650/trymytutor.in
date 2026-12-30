<?php 
class Inquiry extends CI_Model {

    function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    function insert_record($data){
    	$this->db->insert('inquiries', $data);
        return $this->db->insert_id();
    }

    function get_inquiries(){
    	$cond_array = array();
        $this->db->order_by('inquiry_id desc');
    	$query =$this->db->get('inquiries');
        return $query->result_array(); 
    }

    function deleteInquiries($inquiry_ids){
        
        $sql = "delete from inquiries where inquiry_id in (".$inquiry_ids.")";
        return $this->db->query($sql);
    }
}
?>