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
					else {
						if($data['search_by_custom_field'] == "source_id"){
					  		$sql_cond .= " and ".$data['search_by_custom_field']." ='".$data['search_by_custom_field_parameter']."'  ";
					  	} else if($data['search_by_custom_field'] == "other_refrence") {
					  		$sql_cond .= " and (other_refrence like '%".$data['search_by_custom_field_parameter']."%' or came_to_know_aboutus like  '%".$data['search_by_custom_field_parameter']."%' ) ";
					  	} else {
					  		 $sql_cond .= " and ".$data['search_by_custom_field']." like '%".$data['search_by_custom_field_parameter']."%'  ";
					  	}
					}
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

    // function getLast7DaysLeads($username = ""){

    // 	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date,  COUNT(*) as lead_count FROM leads ";

    // 	if($username !="" && $username !="All")
    // 		$sql .=" where assign_user_id='".$username."'";

    // 	$sql .= " GROUP BY
  		// 	DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') order by lead_id DESC LIMIT 0,7";

    // 	$query = $this->db->query($sql);

    // 	return $result_leads =  $query ->result_array();
    // }

    function getLast7DaysLeads($username = ""){
    	$last7days_timestamp = time()-(7*24*60*60)+19800;
    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	$final_array = array();
    	foreach ($total_leads as $key => $info) {
    		$final_array['total_leads'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 15";
    	$sql .=" where assign_user_id !=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['payment_collected'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%e %b %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	return $final_array;
    }



    function getLast4WeeksLeads(){
    	$last7days_timestamp = time()-(28*24*60*60)+19800;
    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u %x'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	$final_array = array();
    	foreach ($total_leads as $key => $info) {
    		$final_array['total_leads'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u %x'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u %x'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 15";
    	$sql .=" where assign_user_id !=''  and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u %x'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['payment_collected'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !=''   and created_date >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%u %x'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}
    	return $final_array;
    }

    function getLast12MonthsLeads(){

    	$lastyeartimestamp = time()-31536000+19800;
    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and created_date >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	$final_array = array();
    	foreach ($total_leads as $key => $info) {
    		$final_array['total_leads'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!=''  and created_date >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !=''  and created_date >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 15";
    	$sql .=" where assign_user_id !=''   and created_date >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['payment_collected'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !='' and created_date >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(created_date+19800),'%M %Y'),assign_user_id order by created_date DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}
    	return $final_array;
    }

    public function sourcewiseLead(){
    	$sql = "SELECT source_id,COUNT(lead_id) as lead_cnt FROM leads GROUP by source_id";
    	$query = $this->db->query($sql);
    	$sourcewise =  $query ->result_array();
    	$source_name_arr = array("No Source","Trymytutor Website","Just Dial","Google Ads","Facebook","Refer By Friend","Refer By Tutor", "Other");
    	$final = array();
    	foreach ($sourcewise as $key => $leadinfo) {
    		if($leadinfo['source_id'] == 1001 )
    			$final["Other"] = $leadinfo['lead_cnt'];
    		else
    			$final[$source_name_arr[$leadinfo['source_id']]] = $leadinfo['lead_cnt'];
    	}
    	return $final;

    }

    public function otherSourcewiseLead(){
    	$sql = "SELECT other_refrence,COUNT(lead_id) as lead_cnt FROM leads where other_refrence !='' GROUP by other_refrence";
    	$query = $this->db->query($sql);
    	$sourcewise =  $query ->result_array();
    	return $sourcewise;
    }

    public function datewiseConfirmLead(){
    	$final_array = array('demo_sheduled' => array(), 'confirmed' => array(), 'demo_given' => array());
    	$next2days_timestamp = time()+(2*24*60*60)+19800;
    	$last7days_timestamp = time()-(7*24*60*60)+19800;

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!=''  and demo_time >=".$last7days_timestamp." and demo_time <=".$next2days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%e %b %Y'),assign_user_id order by demo_time DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}


    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !=''   and assignment_dt >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%e %b %Y'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%e %b %Y') as lead_date, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !=''  and assignment_dt >=".$last7days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%e %b %Y'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['lead_date']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	return $final_array;
    }

    function datewise4WeeksLeads(){
    	$final_array = array('demo_sheduled' => array(), 'confirmed' => array(), 'demo_given' => array());
    	$next_2days_timestamp = time()+(2*24*60*60)+19800;
    	$last28days_timestamp = time()-(28*24*60*60)+19800;

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!='' and demo_time <=".$next_2days_timestamp."  and demo_time >=".$last28days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%u %x'),assign_user_id order by demo_time DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !=''  and assignment_dt >=".$last28days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%u %x'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%u') as lead_week,DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%x') as lead_year, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !=''  and assignment_dt >=".$last28days_timestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%u %x'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['lead_week']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}
    	return $final_array;
    }

     function datewiseLast12MonthsLead(){
     	$final_array = array('demo_sheduled' => array(), 'confirmed' => array(), 'payment_collected' => array(), 'demo_given' => array());
     	$next2days_timestamp = time()+(2*24*60*60)+19800;
    	$lastyeartimestamp = time()-31536000+19800;

    	$sql = "SELECT DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  where assign_user_id !='' and demo_time!='' and demo_time <= ".$next2days_timestamp."  and demo_time >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(demo_time+19800),'%M %Y'),assign_user_id order by demo_time DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_sheduled'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 3";
    	$sql .=" where assign_user_id !='' and  assignment_dt >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M %Y'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['confirmed'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 15";
    	$sql .=" where assign_user_id !=''  and assignment_dt >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M %Y'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['payment_collected'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}

    	$sql = "SELECT  DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M-%Y') as month_name, COUNT(*) as lead_count,assign_user_id FROM leads  ";
    	$sql .=" join lead_assignments on leads.lead_id = lead_assignments.lead_id and lead_assignments.status = 5";
    	$sql .=" where assign_user_id !='' and assignment_dt >=".$lastyeartimestamp;
    	$sql .= " GROUP BY
  			DATE_FORMAT(FROM_UNIXTIME(assignment_dt+19800),'%M %Y'),assign_user_id order by assignment_dt DESC";
    	$query = $this->db->query($sql);
    	$total_leads =  $query ->result_array();

    	foreach ($total_leads as $key => $info) {
    		$final_array['demo_given'][$info['month_name']][strtolower($info['assign_user_id'])] = $info['lead_count'];
    	}
    	return $final_array;
    }
}
?>
