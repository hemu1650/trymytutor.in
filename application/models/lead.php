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
		$sql_cond .= " and leads.created_date >=".$data['search_start'];
		}
		if(!empty($data['search_end'])){
		  $sql_cond .= " and leads.created_date <=".$data['search_end'];
		}
		if(!empty($data['search_by_schoolname'])){
			$sql_cond .= " and leads.school like '%".$data['search_by_schoolname']."%'";
		}
		if($data['search_by_custom_field'] == "all"){
			if(!empty($data['search_by_custom_field_parameter'])){
				$param = $data['search_by_custom_field_parameter'];
				$sql_cond .= " and ( mobile like '%".$param."%' or alternate_mobile like '%".$param."%'  or lead_from like '%".$param."%' or lead_class like '%".$param."%' or subject like '%".$param."%' or pincodes like '%".$param."%' )";
			}
		} else {

			if(!empty($data['search_by_custom_field'])){
				if($data['search_by_custom_field'] == "mobile"){
					if($data['likewise'] == "start_with")
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."%'  or alternate_mobile like '".$data['search_by_custom_field_parameter']."%' )";
					else if($data['likewise'] == "ends_with")
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."'  or alternate_mobile like '%".$data['search_by_custom_field_parameter']."' )";
					else
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."%'  or alternate_mobile like '%".$data['search_by_custom_field_parameter']."%' )";
				}
				else {
					if($data['likewise'] == "start_with")
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '".$data['search_by_custom_field_parameter']."%'  ";
					else if($data['likewise'] == "ends_with")
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '%".$data['search_by_custom_field_parameter']."'  ";
					else
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '%".$data['search_by_custom_field_parameter']."%'  ";
				}
			}
		}
		if(!empty($data['lead_search_userwise'])){
			$sql_cond .=" and (assign_user_id='".$data['lead_search_userwise']."' or assign_user_id='' ) ";
		}
		if(!empty($data['order_by'])){
			$sql_cond .= " order by ".$data['order_by'];
		}
		if(!empty($data['order_type'])){
			$sql_cond .= " ".$data['order_type'];
		}

		if(empty($data['per_page_record']))
		  $data['per_page_record'] = 50;

		if(empty($data['page_no']))
		  $data['page_no'] = 1;
		if($data['page_no']){
		  $page_no = $data['page_no']-1;
		  $entry_start_with = $page_no * $data['per_page_record'];
		  $sql_cond .=" LIMIT ".$entry_start_with.",".$data['per_page_record'];
		}

		$sql  = "select LA.status_ids,leads.* from leads";
		if(!empty($data['lead_search_status'])) {
		  $sql .=" join";
		} else
		  $sql .=" left join";

		$sql .= " (select lead_id,group_concat(status) as status_ids from lead_assignments";
		if(!empty($data['lead_search_status'])) {
		  $sql .=" where status='".$data['lead_search_status']."'";
		}
		$sql .= " group by lead_id ) as LA on LA.lead_id = leads.lead_id ";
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
	public function getLeadDetailByMobileNumber($mobile_number){
		$cond_array = array("mobile" => $mobile_number);
		$this->db->order_by("lead_id", "desc");
		$query =$this->db->get_where('leads',$cond_array);
		return $query ->row();
	}
	public function getSimilarLeadCount($mobile_number){
		$cond_array = array("mobile" => $mobile_number);
		$query =$this->db->get_where('leads',$cond_array);
		return $query ->num_rows();
	}
	public function leadSendSms($mobile_number,$message) {
        $ch = curl_init();
        $user="theeducationacademy.in@gmail.com:sms#gateway@";
        $receipientno=$mobile_number;
        $senderID="TUTION";
        $msgtxt= $message;
        curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");
        $buffer = curl_exec($ch);
        if(empty ($buffer)) {
            echo " buffer is empty ";
        } else {
             $buffer;
           return true;
        }
        curl_close($ch);
    }
    public function searchNewLeadsFromParamter($data){
    	$sql_cond = "";
    	if($data['search_by_custom_field'] == "all"){
			if(!empty($data['search_by_custom_field_parameter'])){
				$param = $data['search_by_custom_field_parameter'];
				$sql_cond .= " and ( mobile like '%".$param."%' or alternate_mobile like '%".$param."%'  or lead_from like '%".$param."%' or lead_class like '%".$param."%' or subject like '%".$param."%' or pincodes like '%".$param."%' )";
			}
		} else {
			if(!empty($data['search_start'])){
			$sql_cond .= " and leads.created_date >=".$data['search_start'];
			}
			if(!empty($data['search_end'])){
			  $sql_cond .= " and leads.created_date <=".$data['search_end'];
			}

			if(!empty($data['search_by_custom_field'])){
				if($data['search_by_custom_field'] == "mobile"){
					if($data['likewise'] == "start_with")
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."%'  or alternate_mobile like '".$data['search_by_custom_field_parameter']."%' )";
					else if($data['likewise'] == "ends_with")
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."'  or alternate_mobile like '%".$data['search_by_custom_field_parameter']."' )";
					else
					  $sql_cond .= " and (mobile like '".$data['search_by_custom_field_parameter']."%'  or alternate_mobile like '%".$data['search_by_custom_field_parameter']."%' )";
				}
				else {
					if($data['likewise'] == "start_with")
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '".$data['search_by_custom_field_parameter']."%'  ";
					else if($data['likewise'] == "ends_with")
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '%".$data['search_by_custom_field_parameter']."'  ";
					else
					  $sql_cond .= " and ".$data['search_by_custom_field']." like '%".$data['search_by_custom_field_parameter']."%'  ";
				}
			}
		}

		$lead_having_assignment_cond = " select DISTINCT lead_id from lead_assignments";
		$query = $this->db->query($lead_having_assignment_cond);
		$lead_with_assignment_arr = $query->result_array();
		$lead_assign_arr = array();
		foreach($lead_with_assignment_arr as $lead){
			$lead_assign_arr[] = $lead['lead_id'];
		}
		$lead_ids_having_assignment = implode(",", $lead_assign_arr);
		if(!empty($lead_ids_having_assignment)){
			$sql_cond .=" and lead_id not in (".$lead_ids_having_assignment.")";
		}

		if(!empty($data['order_by'])){
			$sql_cond .= " order by ".$data['order_by'];
		}
		if(!empty($data['order_type'])){
			$sql_cond .= " ".$data['order_type'];
		}
		// To calculate total leads without paging
		$sql  = "select leads.* from leads";
		$sql .= " where 1=1 ".$sql_cond;
		$query = $this->db->query($sql);
		$total_lead_count = $query->num_rows();

		if(empty($data['per_page_record']))
		  $data['per_page_record'] = 50;

		if(empty($data['page_no']))
		  $data['page_no'] = 1;
		if($data['page_no']){
		  $page_no = $data['page_no']-1;
		  $entry_start_with = $page_no * $data['per_page_record'];
		  $sql_cond .=" LIMIT ".$entry_start_with.",".$data['per_page_record'];
		}

		$sql  = "select leads.* from leads";
		$sql .= " where 1=1 ".$sql_cond;

		$query = $this->db->query($sql);

		$result_leads =  $query ->result_array();

		$result = array("total_lead_count" => $total_lead_count,
						"result_leads" => $result_leads );

		return $result;
    }
}
?>
