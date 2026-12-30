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

    function get_total_lead_count(){
        return $this->db->count_all('leads');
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
        else if(!empty($data['page_no'])){
            $query =$this->db->get('leads',$data['per_page_record'],$data['page_no']);
        }
        else {
            $last_three_days = strtotime("-3 days");
            $query =$this->db->get_where('leads','created_date >='.$last_three_days);
        }

        return $query ->result_array();
	}
    public function searchWithParameter($data){

        $sql_cond = "";
        if(!empty($data['search_start'])){
            $_SESSION['search_start_date'] = $data['search_start'];
            $sql_cond .= " and leads.created_date >=".$data['search_start'];
        } else {
            if(!empty($_SESSION['search_start_date']))
                $sql_cond .= " and leads.created_date >=".$_SESSION['search_start_date'];
        }

        if(!empty($data['search_end'])){
            $_SESSION['search_end_date'] = $data['search_end'];
            $sql_cond .= " and leads.created_date <=".$data['search_end'];
        } else {
            if(!empty($_SESSION['search_end_date']))
                $sql_cond .= " and leads.created_date <=".$_SESSION['search_end_date'];
        }

        if(!empty($data['order_by'])){
            $_SESSION['order_by'] = $data['order_by'];
            $_SESSION['set_order'] = $data['set_order'];
            $sql_cond .= " order by ".$_SESSION['order_by']." ".$data['set_order'];
        } else {
            if(!empty($_SESSION['order_by']))
                $sql_cond .= " order by ".$_SESSION['order_by']." ".$_SESSION['set_order'];
        }    
        if(!empty($_SESSION)){
            if(empty($_SESSION['order_by']))
                $sql_cond .= " order by created_date DESC";
        }
        if(empty($_SESSION)){
            $last_three_days = strtotime("-3 days");
            $sql_cond .= " and  created_date >=".$last_three_days." order by created_date DESC";
        } 

        $sql  = "select LA.status_ids,leads.* from leads";
        $sql .= " left join (select lead_id,group_concat(status) as status_ids from lead_assignments group by lead_id) as LA on LA.lead_id = leads.lead_id ";
        $sql .= " where 1=1 ".$sql_cond;

        $query = $this->db->query($sql);
        $result =  $query ->result_array();
        return $result;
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