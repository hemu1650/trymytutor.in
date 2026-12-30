<?php
class Lead_assignment extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    function insert_assignment($data){
    	$this->db->insert("lead_assignments",$data);
    	return $this->db->insert_id();
    }
    public function update_assignment($assignment_id=0, $data = array()){
        if($assignment_id){
            if(isset($data['lead_id']) && $data['lead_id'] <= 60000)
                unset($data['assignment_dt']);
            
            $this->db->update('lead_assignments', $data, array('assignment_id' => $assignment_id));   
            return $assignment_id;
        }
        else 
            return 0;
    }
    function delete_assignment($data){
        $this->db->delete("lead_assignments",$data);
    }
    function getLeadAssignment($lead_id){
    	$condition = array("lead_id" => $lead_id);
        $this->db->order_by("assignment_id", "desc");
    	$query = $this->db->get_where("lead_assignments",$condition);
    	return $query->result_array();
    }
} 
?>