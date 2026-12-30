<?php
class Lead_association extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    function insert_association($data){
    	$this->db->insert_batch("lead_associations",$data);
    }
} 
?>