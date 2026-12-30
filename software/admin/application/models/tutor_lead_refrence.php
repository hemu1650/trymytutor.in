<?php
class Tutor_lead_refrence extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    function insert_refrence($data){
    	$this->db->insert("tutor_lead_refrences",$data);
    	return $this->db->insert_id();
    }

    function getTutorLeadRefrence($tutor_id){
        $sql  = "select group_concat(LA.status) as status_ids,leads.* from leads";
        $sql .=" left join"; 
        $sql .= " lead_assignments as LA on LA.lead_id = leads.lead_id";
        $sql .= " left join";
        $sql .= " tutor_lead_refrences as LeadRefrence on LeadRefrence.lead_id = leads.lead_id";
        $sql .= " where 1=1 and LA.tutor_id=".$tutor_id;
        $sql .= " group by leads.lead_id";
        $query = $this->db->query($sql);
        $result =  $query ->result_array();
        return $result;
    }
} 
?>