<?php
class Lead extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

    public function insert_record($data){
		$this->db->insert('leads', $data);
        return $this->db->insert_id();	
	}   
    public function update_record($data,$lead_id){
        if($lead_id){
            return $this->db->update('leads', $data, array('lead_id' => $lead_id)); 
        }
        else 
            return 0;        
    }

    public function delete_record($lead_id){
        $data = array('lead_id' => $lead_id);
        return $this->db->delete('leads',$data);
    }

	public function leadsList($data){

        
        if(!empty($data['order_by'])){

            $this->db->order_by($data['order_by'], $data['set_order']);
        }            
        else 
            $this->db->order_by("created_date", "desc");

        if(!empty($data['search_start']) && !empty($data['search_end'])){
            $query =$this->db->get_where('leads','created_date >='.$data['search_start'].' and created_date <='.$data['search_end']);
        }
        else {
            $last_three_days = strtotime("-3 days");
            $query =$this->db->get_where('leads','created_date >='.$last_three_days);
        }

        return $query ->result_array();
	}
    public function searchWithParameter($data){
        $this->db->order_by("created_date", "desc");
        $this->db->from('leads');
        if($data['search_start']){   
            $this->db->where('created_date >=',$data['search_start']);
        }            
        if($data['search_end']){
            $this->db->where('created_date <=',$data['search_end']);
        }
        if($data['lead_status'])  {            
            $this->db->where('lead_status',$data['lead_status']);
        }                
        $query = $this->db->get();
        return $query ->result_array();
    }
    public function getDetail($lead_id){
        $cond_array = array("lead_id" => $lead_id);
        $query =$this->db->get_where('leads',$cond_array);
        return $query ->row(1);
    }

    public function getLeadStatus(){
        $sql = "select Lead.lead_id,group_concat(Assignment.status) as final_status from leads as Lead";
        $sql .=" left join lead_assignments as Assignment on Assignment.lead_id=Lead.lead_id where 1=1 group by Lead.lead_id"; 

       $query =  $this->db->query($sql);
       $result =  $query->result_array();
       $lead_status = array();
       foreach($result as $lead){
            $lead_status[$lead['lead_id']] =$lead['final_status']; 
       }
       return $lead_status;
    }

    public function bulkDelete($lead_ids){
        $lead_list = implode(",", $lead_ids);
        $sql = "delete from leads where lead_id in (".$lead_list.")";
        return $this->db->query($sql);
    }
} 
?>