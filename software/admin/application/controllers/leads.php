<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Leads extends CI_Controller {
    function __construct() {

        session_start();
        parent::__construct();
        $method = $this->router->fetch_method();
        if(empty($_COOKIE['tmt_login_user'])){
            $test = array("saveJustDialLeads","testapi","displayJusdialLead","saveTutorJustDialLeads");
            if(in_array($method,$test)){
            } else {
                redirect("login");
            }
        }
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('User');
        $this->load->model('Lead');
        $this->load->model('Lead_assignment');
        $this->load->model('Tutor_lead_refrence');
    }

    public function refresh_leads(){
        $this->index(1);
    }

    public function refresh_lead_rows(){
        $data = array();
        if($this->input->post('order_by'))
            $data = array('order_by' => $this->input->post('order_by'),'set_order'=>$this->input->post('set_order'));

        $data['leads'] = $this->Lead->leadsList($data);
        $data['status'] =$this->Lead->getLeadStatus();
        echo $this->load->view('lead/listing_rows',$data);
    }

    public function index($ajax_request =0,$data=array()) {
        User::checkLogin();
        $data['order_by'] = "created_date";
        $data['order_type'] = "DESC";
        $data['search_by_custom_field'] = "all";
        $data['search_by_custom_field_parameter'] = $this->input->get_post('search_mobile', TRUE);
        if($this->input->get_post('normal', TRUE)){
            $data['lead_search_userwise'] = $_COOKIE['tmt_login_user'];
        } else{
            $data['lead_search_userwise'] = "";
        }
        $data['leads'] = $this->Lead->searchWithParameter($data);
        //data['status'] =$this->Lead->getLeadStatus();
        $data['total_leads'] = $this->Lead->get_total_lead_count();
        $data['per_page_entries'] = 50;

        $query  = $this->db->query("select * from settings where id IN (3,11,12,13,14,15)");
        $q_res = $query -> result_array();
        $data['callback_sms_template'] = $q_res[0]['value'];
        $data['parent_link_template'] = $q_res[1]['value'];
        $data['teacher_link_template'] = $q_res[2]['value'];
        $data['sms_parent_for_tutotr_assigned'] = $q_res[3]['value'];
        $data['sms_teacher_for_call'] = $q_res[4]['value'];
        $data['payment_options_template'] = $q_res[5]['value'];
        if($ajax_request)
            echo $this->load->view('lead/listing',$data);
        else {
            $data['search_with_mobile'] = $this->input->get_post('search_mobile', TRUE);
            $this->load->main_template('lead/listing',$data);
        }
    }
    public function tutor_leads_index($data=array()) {
        User::checkLogin();
        $data['order_by'] = "created_date";
        $data['order_type'] = "DESC";
        $data['search_by_custom_field'] = "all";
        $data['lead_search_status'] = "12";
        $data['leads'] = $this->Lead->searchWithParameter($data);
        //data['status'] =$this->Lead->getLeadStatus();
        $query  = $this->db->query("select * from settings where id IN (3,11,12,13,14,15)");
        $q_res = $query -> result_array();
        $data['callback_sms_template'] = $q_res[0]['value'];
        $data['parent_link_template'] = $q_res[1]['value'];
        $data['teacher_link_template'] = $q_res[2]['value'];
        $data['sms_parent_for_tutotr_assigned'] = $q_res[3]['value'];
        $data['sms_teacher_for_call'] = $q_res[4]['value'];
        $data['payment_options_template'] = $q_res[5]['value'];
        $data['total_leads'] = $this->Lead->get_total_lead_count();
        $data['per_page_entries'] = 50;
            $this->load->main_template('lead/tutor_lead_listing',$data);
    }
    function saveLead(){
        $lead_id = $this->input->post('hd_lead_id');
        $lead_from = $this->input->post('lead_from');
        $landline=$this->input->post('landline');
        $mobile_number=$this->input->post('mobile_number');
        $alternate_name = $this->input->post('alternate_name');
        $alternate_mobile=$this->input->post('alternate_mobile');
		$alternate_rel2 = $this->input->post('alternate_rel2');
		$alternate_name2 = $this->input->post('alternate_name2');
		$alternate_mobile2 = $this->input->post('alternate_mobile2');
		$alternate_rel3 = $this->input->post('alternate_rel3');
		$alternate_name3 = $this->input->post('alternate_name3');
		$alternate_mobile3 = $this->input->post('alternate_mobile3');
        $address=$this->input->post('address');
        $subject=$this->input->post('subject');
        $class=$this->input->post('class');
        $school=$this->input->post('school');
        $rate=$this->input->post('rate');
        $demo_time=strtotime($this->input->post('demo_time'));
        $regular_class_time=$this->input->post('regular_class_time');
        $preffered_gender=$this->input->post('preffered_gender');
        $pincodes =$this->input->post('lead_pincodes');
        $lead_source = $this->input->post('lead_source');
        $lead_remarks = $this->input->post('remarks');
        $student_gender = $this->input->post('student_gender');
        $lead_create_time = strtotime($this->input->post('lead_create_time'));
        $edu_borad = $this->input->post('edu_board');
        $latitude = $this->input->post('area_latitude');
        $longitude = $this->input->post('area_longitude');
        $lead_name_type = $this->input->post('lead_name_type');
        $lead_alternate_name_type = $this->input->post('lead_alternate_name_type');
        $email = $this->input->post('lead_email');
        $comission = $this->input->post('lead_comission');
        $last_performance = $this->input->post('last_performance');

        $fluency = $this->input->post('eng_fluency');
        $frequency = $this->input->post('add_frequency');
        $lead_days = $this->input->post('lead_days');
        $lead_duration = $this->input->post('lead_duration');

        $tutor_age_preference = $this->input->post('tutor_age_preference');
        $preffered_qualification = $this->input->post('qualification_preference');
        $came_to_know_aboutus = $this->input->post('came_to_know_aboutus');

        if(empty($lead_create_time)){
            $lead_create_time = time();
        }
        $total_same_party_lead_till_date = $this->Lead->getSimilarLeadCount($mobile_number);
        if($lead_id){
            $data =array("lead_from" => $lead_from,
                        "landline" => $landline,
                        "mobile" => $mobile_number,
                        "alternate_name" => $alternate_name,
                        "alternate_mobile" => $alternate_mobile,
						"alternate_rel2" => $alternate_rel2,
						"alternate_name2" => $alternate_name2,
						"alternate_mobile2" => $alternate_mobile2,
						"alternate_rel3" => $alternate_rel3,
						"alternate_name3" => $alternate_name3,
						"alternate_mobile3" => $alternate_mobile3,
                        "address" => $address,
                        "subject" =>$subject,
                        "lead_class" =>$class,
                        "school" => $school,
                        "rate" => $rate,
                        "preffered_gender" => $preffered_gender,
                        "demo_time" => $demo_time,
                        "pincodes" => $pincodes,
                        "source_id" => $lead_source,
                        "remarks" => $lead_remarks,
                        "other_refrence" => $this->input->post("other_refrence"),
                        "student_gender" => $student_gender,
                        "regular_class_time" => $regular_class_time,
                        "edu_board" => $edu_borad ,
                        "latitude" => $latitude,
                        "longitude" => $longitude,
                        "lead_name_type" => $lead_name_type,
                        "lead_alternate_name_type" => $lead_alternate_name_type,
                        "email" => $email,
                        "comission" => $comission,
                        "last_performance" => $last_performance,
                        "fluency" => $fluency,
                        "days" => $lead_days,
                        "duration" => $lead_duration,
                        "frequency" => $frequency,
                        "tutor_age_pref" => $tutor_age_preference,
                        "tutor_qualification_pref" => $preffered_qualification,
                        "came_to_know_aboutus" => $came_to_know_aboutus);

            $leadinfo = $this->Lead->getDetail($lead_id);

            $this->Lead->update_record($data,$lead_id);
            if($leadinfo->demo_time == 0 || empty($leadinfo->demo_time)){
                if(!empty($demo_time)){
                    $query  = $this->db->query("select * from settings where id=5");
                    $data = $query -> result_array();
                    $sms_template = $data[0]['value'];
                    $sms_template = str_replace("[first_name]",$lead_from,$sms_template);
                    $this->Lead->leadSendSms($mobile_number,$sms_template);
                }
            }

        }
        else {
            $lead_detail = $this->Lead->getLeadDetailByMobileNumber($mobile_number);
            $assign_user_id = '';
            if(!empty($lead_detail)){
                if(empty($address))
                    $address = $lead_detail->address;
                if(empty($pincodes))
                    $pincodes = $lead_detail->pincodes;
                if(empty($school))
                    $school = $lead_detail->school;
                if(empty($alternate_mobile))
                    $alternate_mobile = $lead_detail->alternate_mobile;
                if(empty($alternate_name))
                    $alternate_name = $lead_detail->alternate_name;
                if(empty($landline))
                    $landline = $lead_detail->landline;
                if(!empty($lead_detail->assign_user_id))
                    $assign_user_id = $lead_detail->assign_user_id;
            }

            $data =array("lead_from" => $lead_from,
                        "landline" => $landline,
                        "mobile" => $mobile_number,
                        "alternate_name" => $alternate_name,
                        "alternate_mobile" => $alternate_mobile,
                        "alternate_rel2" => $alternate_rel2,
						"alternate_name2" => $alternate_name2,
						"alternate_mobile2" => $alternate_mobile2,
						"alternate_rel3" => $alternate_rel3,
						"alternate_name3" => $alternate_name3,
						"alternate_mobile3" => $alternate_mobile3,
						"address" => $address,
                        "subject" =>$subject,
                        "lead_class" =>$class,
                        "school" => $school,
                        "rate" => $rate,
                        "preffered_gender" => $preffered_gender,
                        "demo_time" => $demo_time,
                        "created_date" => $lead_create_time,
                        "pincodes" => $pincodes,
                        "source_id" => $lead_source,
                        "remarks" => $lead_remarks,
                        "other_refrence" => $this->input->post("other_refrence"),
                        "student_gender" => $student_gender,
                        "regular_class_time" => $regular_class_time,
                        "total_similar_lead" => $total_same_party_lead_till_date+1,
                        "edu_board" => $edu_borad,
                        "latitude" => $latitude,
                        "longitude" => $longitude,
                        "lead_name_type" => $lead_name_type,
                        "lead_alternate_name_type" => $lead_alternate_name_type,
                        "email" => $email,
                        "comission" => $comission,
                        "last_performance" => $last_performance,
                        "assign_user_id" => $assign_user_id,
                        "fluency" => $fluency,
                        "days" => $lead_days,
                        "duration" => $lead_duration,
                        "frequency" => $frequency,
                        "tutor_age_pref" => $tutor_age_preference,
                        "tutor_qualification_pref" => $preffered_qualification,
                        "came_to_know_aboutus" => $came_to_know_aboutus);

            $lead_id = $this->Lead->insert_record($data);
            if(empty($lead_detail->assign_user_id))
                $this->assingLeadToEmployee($lead_id);

            // Auto-pilot: Auto-match filtered tutors and dispatch WhatsApp notification
            try {
                $this->load->library('whatsapp_auto_matcher');
                $this->whatsapp_auto_matcher->auto_match_and_notify_lead($lead_id, 5);
            } catch (Exception $e) {
                log_message('error', 'Auto match error for lead ' . $lead_id . ': ' . $e->getMessage());
            }

            if(!empty($demo_time)){
                $query  = $this->db->query("select * from settings where id=5");
                $data = $query -> result_array();
                $sms_template = $data[0]['value'];
                $sms_template = str_replace("[first_name]",$lead_from,$sms_template);
                $this->Lead->leadSendSms($mobile_number,$sms_template);
            }
        }

        if($this->input->post('btn_save_search')){
            $data = array("action" => "save_and_search",
                            "lead_id" => $lead_id,
                            "pincode" =>$pincodes,
                            "subject" => $subject,
                            "latitude" => $latitude,
                            "longitude" => $longitude );

            echo json_encode($data);
        }
        else {
            $data = array("action" => "save",
                            "pincode" =>$pincodes,
                            "subject" => $subject );
            echo json_encode($data);
        }
        exit;
    }

    function getLeadDetail(){
        $lead_id = $this->input->post('lead_id');
        //$lead_id = $_GET['id'];
        $detail['detail'] = $this->Lead->getDetail($lead_id);
        $detail['assignment'] = $this->Lead_assignment->getLeadAssignment($lead_id);
        if($detail['detail']->demo_time)
            $detail['lead_demo_time'] = array("demotime" => date("d F y h:i A",$detail['detail']->demo_time));
        else
            $detail['lead_demo_time'] = 0;
         //print_r($detail);
        echo json_encode($detail);
        exit;
    }

    function deleteLead(){
        $lead_id = $this->input->post("lead_id");
        $this->Lead->delete_record($lead_id);
        $this->index(1);
    }

    /* Lead Assignment */
    public function leadWiseAssignmentView($lead_id){
        $data['assignments'] = $this->Lead_assignment->getLeadAssignment($lead_id);
        $data['lead_id'] = $lead_id;
        return $this->load->view('lead/lead_assignment_view',$data);
    }

    public function manage_lead_assignment(){
        $data = array("reply_from"=>$this->input->post("reply_from"),
                    "report"=>$this->input->post("report"),
                    "status" => $this->input->post("status"),
                    "assignment_id" => $this->input->post("assignment_id"),
                    "lead_id" => $this->input->post("lead_id")
                    );
        $this->load->view('lead/lead_assignment_form',$data);
    }

    public function saveLeadAssignment(){
        $lead_id = $this->input->post("hd_lead_id");
        $data = array("reply_from" => $this->input->post("reply_from"),
                    "report" => $this->input->post("report"),
                    "status" => $this->input->post("status"),
                    "lead_id" => $lead_id ,
                    "assignment_dt" => time()
                    );
        if($this->input->post("reply_from_tutor_id") > 0)
                $data["tutor_id"] = $this->input->post("reply_from_tutor_id");
        $assignment_id = $this->input->post("assignment_id");

        $flg_confirm_sms_send = 1;
        if($assignment_id){
            //If assignment has already confirmed lead then dont send msg again
            $condition = array("assignment_id" => $assignment_id,"status" =>3);
            $query = $this->db->get_where("lead_assignments",$condition);
            $res =  $query->result_array();
            if(!empty($res))
                $flg_confirm_sms_send = 0;

            $this->Lead_assignment->update_assignment($assignment_id,$data);
        }
        else {
            $assignment_id = $this->Lead_assignment->insert_assignment($data);
            $data = array("tutor_id" => $this->input->post("reply_from_tutor_id"),
                    "lead_id" => $lead_id,
                    "assignment_id" =>  $assignment_id
                    );

            $this->Tutor_lead_refrence->insert_refrence($data);
        }

        // If lead is marked as confirmed
        $status = $this->input->post("status");
        if($status == 3){
            if($flg_confirm_sms_send){
                $tutor_name = $this->input->post("reply_from");
                $query  = $this->db->query("select * from settings where id=6");
                $data = $query -> result_array();
                $sms_template = $data[0]['value'];
                $sms_template = str_replace("[teacher_name]",$tutor_name ,$sms_template);
                $sms_template = $this->delete_all_between('(', ')', $sms_template);
                $sms_template = str_replace(array("(",")"),'',$sms_template);
                $leadinfo = $this->Lead->getDetail($lead_id);
                $this->Lead->leadSendSms($leadinfo->mobile,$sms_template);
            }
        }elseif($status == 12){
                $tutor_name = $this->input->post("reply_from");
                $query  = $this->db->query("select * from settings where id=12");
                $data = $query -> result_array();
                $sms_template = $data[0]['value'];
                $leadinfo = $this->Lead->getDetail($lead_id);
                $this->Lead->leadSendSms($leadinfo->mobile,$sms_template);
        }

        echo $this->leadWiseAssignmentView($lead_id);
    }
    function deleteLeadAssignment(){
        $assignment_id = $this->input->post("assignment_id");
        $lead_id = $this->input->post("lead_id");

        $data = array("assignment_id" => $assignment_id);
        $this->Lead_assignment->delete_assignment($data);
        echo $this->leadWiseAssignmentView($lead_id);
    }

    function bulkDelete(){
        $lead_ids = $this->input->post("lead_delete");
        $this->Lead->bulkDelete($lead_ids);
    }

    function getLeadAssignmentDetail(){
        $lead_id = $this->input->get('lead_id');
        echo $this->leadWiseAssignmentView($lead_id);
    }

    function searchLeads(){
        $data['lead_search_userwise'] = $this->input->post('lead_search_userwise');
        $data['total_leads'] = $this->Lead->get_total_lead_count();
        $data['page_no'] = $this->input->post('lead_search_page_no');
        $data['per_page_record'] = 50;
        $data['search_start']=strtotime($this->input->post('lead_search_start'));
        $data['search_end'] = strtotime($this->input->post('lead_search_end'));
        if($this->input->post("lead_search_status"))
            $data['lead_search_status'] = $this->input->post("lead_search_status");
        else
            $data['lead_search_status'] = "";

        $data['search_by_custom_field'] = $this->input->post('lead_search_custom_field');
        $data['search_by_custom_field_parameter'] = $this->input->post('lead_search_custom_value');
        $data['order_by'] = $this->input->post('lead_search_custom_order_by');
        $data['order_type'] = $this->input->post('lead_search_custom_order_type');
        $data['search_by_schoolname'] = $this->input->post('lead_search_school_name');
        $data['likewise'] = $this->input->post('lead_search_custom_likewise');
        $data['leads'] = $this->Lead->searchWithParameter($data);
        $query  = $this->db->query("select * from settings where id IN (3,11,12,13,14,15)");
        $q_res = $query -> result_array();
        $data['callback_sms_template'] = $q_res[0]['value'];
        $data['parent_link_template'] = $q_res[1]['value'];
        $data['teacher_link_template'] = $q_res[2]['value'];
        $data['sms_parent_for_tutotr_assigned'] = $q_res[3]['value'];
        $data['sms_teacher_for_call'] = $q_res[4]['value'];
        $data['payment_options_template'] = $q_res[5]['value'];
        echo $this->load->view('lead/listing_rows',$data);
    }

    function saveJustDialLeads(){

        if(!empty($_GET['scource_tmt']))
            $source = 1;
        else
            $source = 2;

        $total_same_party_lead_till_date = $this->Lead->getSimilarLeadCount($_GET['mobile']);

        $remarks="";
        if(isset($_GET['remarks']))
            $remarks = $_GET['remarks'];

        $data =array("lead_from" => $_GET['name'],
                    "landline" => $_GET['phone'],
                    "mobile" => $_GET['mobile'],
                    "subject" =>$_GET['category'],
                    "pincodes" => $_GET['area'],
                    "source_id" =>$source,
                    "created_date" => time(),
                    "justdial_id" => $_GET['leadid'],
                    "remarks" => $remarks,
                    "total_similar_lead" => $total_same_party_lead_till_date+1 );

        $mobile = trim($_GET['mobile']);
        $lead_detail = $this->Lead->getLeadDetailByMobileNumber($mobile);
        if(!empty($lead_detail)){
            $data['address'] = $lead_detail->address;
            $data['pincodes'] = $lead_detail->pincodes;
            $data['school'] = $lead_detail->school;
            $data['alternate_name'] = $lead_detail->alternate_name;
            $data['alternate_mobile'] = $lead_detail->alternate_mobile;
            $data['landline'] = $lead_detail->landline;
            $data['assign_user_id'] = $lead_detail->assign_user_id;

        }

        $lead_id = $this->Lead->insert_record($data);

        // Auto-pilot: Auto-match filtered tutors and dispatch WhatsApp notification
        try {
            $this->load->library('whatsapp_auto_matcher');
            $this->whatsapp_auto_matcher->auto_match_and_notify_lead($lead_id, 5);
        } catch (Exception $e) {
            log_message('error', 'Auto match error for justdial lead ' . $lead_id . ': ' . $e->getMessage());
        }

        // $query = $this->db->select('assign_user_id')->order_by('lead_id','desc')->get_where('leads', array('mobile' =>$_GET['mobile']),1,0);
        // $assignment_info = $query->result();

        // if(!empty($assignment_info))
        //     $user_id = $assignment_info[0]->assign_user_id;
        // else
        //     $user_id = '';

        if(empty($lead_detail->assign_user_id))
            $this->assingLeadToEmployee($lead_id);

 $query  = $this->db->query("select * from settings where id=4");
        $data = $query -> result_array();
        $sms_template = $data[0]['value'];
        $this->Lead->leadSendSms($_GET['mobile'],$sms_template);

        // $postdata = file_get_contents("php://input");
        // $data['get_data'] =  print_r($_GET,true);
        // $data['Raw_input'] = print_r($postdata,true);
        // $file_path = "./cimage/justdial.txt";
        // file_put_contents($file_path, $data,FILE_APPEND);
        echo "Received";
    }

    function displayJusdialLead(){
        $file_path = "./cimage/justdial.txt";
        $data = file_get_contents($file_path);
        echo $data;
    }

    function testapi(){
        $data = array();
        echo $this->load->view('lead/test_api_form',$data);
    }
    function updatLeadStatus(){
        $lead_id = $this->input->post("lead_id");
        $status_id = $this->input->post("status_id");
        $data = array("lead_status" => $status_id);
        $this->Lead->update_record($data,$lead_id);
    }

    function getLeadsPageWise(){
        $page = $this->input->post('page_no');
        $data = array("page_no"=> $page,"per_page_record" =>50);
        $data['leads'] = $this->Lead->leadsList($data);
        $data['status'] =$this->Lead->getLeadStatus();
        echo $this->load->view('lead/listing_rows',$data);
    }
    // Sarching for unassgined Leads
    function searchNewLeads(){
        $data['total_leads'] = 150;
        $data['page_no'] = $this->input->post('lead_search_page_no');
        $data['per_page_record'] = 50;
        $data['search_start']=strtotime($this->input->post('lead_search_start'));
        $data['search_end'] = strtotime($this->input->post('lead_search_end'));
        $data['search_by_custom_field'] = $this->input->post('lead_search_custom_field');
        $data['search_by_custom_field_parameter'] = $this->input->post('lead_search_custom_value');
        $data['order_by'] = $this->input->post('lead_search_custom_order_by');
        $data['order_type'] = $this->input->post('lead_search_custom_order_type');
        $data['likewise'] = $this->input->post('lead_search_custom_likewise');
        $result = $this->Lead->searchNewLeadsFromParamter($data);
        $data['leads']  = $result['result_leads'] ;
        $data['total_leads'] = $result['total_lead_count'];
        $query  = $this->db->query("select * from settings where id IN (3,11,12,13,14,15)");
        $q_res = $query -> result_array();
        $data['callback_sms_template'] = $q_res[0]['value'];
        $data['parent_link_template'] = $q_res[1]['value'];
        $data['teacher_link_template'] = $q_res[2]['value'];
        $data['sms_parent_for_tutotr_assigned'] = $q_res[3]['value'];
        $data['sms_teacher_for_call'] = $q_res[4]['value'];
        $data['payment_options_template'] = $q_res[5]['value'];
        echo $this->load->view('lead/new_lead_listing',$data);
    }

    function seachNewLeadIndex(){
        User::checkLogin();
        $data['page_no'] = $this->input->post('lead_search_page_no');
        $data['per_page_record'] = 50;
        $data['search_start']=strtotime($this->input->post('lead_search_start'));
        $data['search_end'] = strtotime($this->input->post('lead_search_end'));
        $data['search_by_custom_field'] = $this->input->post('lead_search_custom_field');
        $data['search_by_custom_field_parameter'] = $this->input->post('lead_search_custom_value');
        $data['order_by'] = "created_date";
        $data['order_type'] = "DESC";
        $data['likewise'] = $this->input->post('lead_search_custom_likewise');
        $result = $this->Lead->searchNewLeadsFromParamter($data);
        $data['leads']  = $result['result_leads'] ;
        $data['total_leads'] = $result['total_lead_count'];
        $query  = $this->db->query("select * from settings where id IN (3,11,12,13,14,15)");
        $q_res = $query -> result_array();
        $data['callback_sms_template'] = $q_res[0]['value'];
        $data['parent_link_template'] = $q_res[1]['value'];
        $data['teacher_link_template'] = $q_res[2]['value'];
        $data['sms_parent_for_tutotr_assigned'] = $q_res[3]['value'];
        $data['sms_teacher_for_call'] = $q_res[4]['value'];
        $data['payment_options_template'] = $q_res[5]['value'];
        echo $this->load->main_template('lead/new_lead_listing_index',$data);
    }
     function assingLeadToEmployee($lead_id){

        if(isset($_COOKIE['tmt_login_user']) && $_COOKIE['tmt_login_level'] != 1){
           $temp_user = $_COOKIE['tmt_login_user'];
        } else {
            $query = $this->db->get_where('settings', array('key' => 'div_between_user'));
            $result = $query->result();
            $assign_between_no_of_user = $result[0] -> value;

            $temp_user = $lead_id % $assign_between_no_of_user;
            $x = $temp_user+1;
            $temp_user = 'User'.$x;
       }

        $data_update = array("assign_user_id" => $temp_user);
        $this->Lead->update_record($data_update,$lead_id);
    }
    function exportAllLeadData(){
        if($_COOKIE['tmt_login_level'] != 1) {
            return false;
        }
        User::checkLogin();
        $this->db->order_by("lead_id", "asc");
        $query =$this->db->get_where('leads');
        $lead_details= $query ->result_array();
        require_once '../admin/application/libraries/PHPExcel/IOFactory.php';
        $this->load->library('PHPExcel');
        $objPHPExcel = new PHPExcel();
        // Set properties
        $objPHPExcel->getProperties()->setCreator("TryMyTutor");
        $objPHPExcel->getProperties()->setLastModifiedBy("TryMyTutor");
        $objPHPExcel->getProperties()->setTitle("TryMyTutorLead");
        $objPHPExcel->getProperties()->setSubject("TryMyTutorLead");
        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->getStyle("1")->getFont()->setBold(true);

        $cols = 0;
        foreach($lead_details[0] as $key => $leadinfo){
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cols,1,$key);
            $cols++;
        }
        $start_id = $this->input->post('txt_export_lead_start_id');
        $end_id = $this->input->post('txt_export_lead_end_id');

        $ctr =0;
        $row=2;
        foreach($lead_details as $lead_detail){
            $cols = 0;
            $ctr++;
            if(!($ctr >= $start_id && $ctr <= $end_id ))
                continue;
            foreach($lead_detail as $key => $leadinfo){
                if($key == "demo_time" || $key == "created_date" ){
                    if(!empty($leadinfo))
                        $dateinfo = date('d-M-Y h:i a',$leadinfo);
                    else
                        $dateinfo = 0;
                    $lead_data = $dateinfo;

                } else if($key == "lead_status" ){
                    if($leadinfo == 1)
                        $status = "Not Assigned";
                    if($leadinfo == 2)
                        $status = "Assigned";
                    if($leadinfo == 3)
                        $status = "Confirmed";
                    if($leadinfo == 4)
                        $status = "Not Confirmed";
                    if($leadinfo == 5)
                        $status = "Demo Given";
                    if($leadinfo == 6)
                        $status = "Followup of tutor";
                    if($leadinfo == 7)
                        $status = "Followup of Client";
                    if($leadinfo == 8)
                        $status = "Tutor No Busy/Not reachable/switched off";
                    if($leadinfo == 9)
                        $status = "Client Number No Busy/Not reachable/switched off";
                    if($leadinfo == 10)
                        $status = "Client Dont want tutor/hired another tutor";
                    if($leadinfo == 11)
                        $status = "Junk Lead";
                    if($leadinfo == 12)
                        $status = "Tutor";
                    if($leadinfo == 13)
                        $status = "Duplicate Lead";
                    if($leadinfo == 14)
                        $status = "Low Budget";

                    $lead_data = $status;
                }
                else
                    $lead_data = $leadinfo;

                   $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cols,$row,$lead_data);
                $cols++;
            }
            unset($lead_detail);
            $row++;
        }
        $objPHPExcel->getActiveSheet()->setTitle('Leads');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $file="../admin/uploads/TMT-leads.xlsx";
        $objWriter->save($file);

        if(file_exists($file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename='.basename($file));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            ob_clean();
            flush();
            readfile($file);
            exit;
        }
        echo "data exported successfully";
    }
    public function saveLeadDivideBetweenUser(){
        $number = $this->input->post('txt_divide_lead_users');
        $data = array('value' => $number);
        $this->db->update('settings', $data, array('key' => 'div_between_user'));
        redirect("utils/importTutors");
    }

    function saveTutorJustDialLeads(){

        if(!empty($_GET['scource_tmt']))
            $source = 1;
        else
            $source = 2;

        $total_same_party_lead_till_date = $this->Lead->getSimilarLeadCount($_GET['mobile']);

        $remarks="";
        if(isset($_GET['remarks']))
            $remarks = $_GET['remarks'];

        $data =array("lead_from" => $_GET['name'],
                    "landline" => $_GET['phone'],
                    "mobile" => $_GET['mobile'],
                    "subject" =>$_GET['category'],
                    "pincodes" => $_GET['area'],
                    "source_id" =>$source,
                    "created_date" => time(),
                    "justdial_id" => $_GET['leadid'],
                    "remarks" => $remarks,
                    "total_similar_lead" => $total_same_party_lead_till_date+1 );

        $mobile = trim($_GET['mobile']);
        $lead_detail = $this->Lead->getLeadDetailByMobileNumber($mobile);
        if(!empty($lead_detail)){
            $data['address'] = $lead_detail->address;
            $data['pincodes'] = $lead_detail->pincodes;
            $data['school'] = $lead_detail->school;
            $data['alternate_name'] = $lead_detail->alternate_name;
            $data['alternate_mobile'] = $lead_detail->alternate_mobile;
            $data['landline'] = $lead_detail->landline;
            $data['assign_user_id'] = $lead_detail->assign_user_id;

        }

        $lead_id = $this->Lead->insert_record($data);

        if(empty($lead_detail->assign_user_id))
            $this->assingLeadToEmployee($lead_id);

        $data = array("reply_from" => '',
                    "report" => 'Tutor lead from justdial',
                    "status" => 12,
                    "lead_id" => $lead_id ,
                    "assignment_dt" => time()
                    );

        $this->Lead_assignment->insert_assignment($data);

        $query  = $this->db->query("select * from settings where id=7");
        $data = $query -> result_array();
        $sms_template = $data[0]['value'];
        $this->Lead->leadSendSms($_GET['mobile'],$sms_template);

        echo "Received";
    }

    function send_lead_callback_msg(){
        $message = $this->input->post('message');
        $mobile_number = $this->input->post('mobile_number');
        $message= str_replace(array("&"),array("and"),$message);
        $ch = curl_init();
        $user="theeducationacademy.in@gmail.com:sms#gateway@";
        $receipientno=$mobile_number;
        $senderID="TUTION";
        $msgtxt = trim($message);
        curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");
        $buffer = curl_exec($ch);
        if(empty ($buffer)) {
            echo " buffer is empty ";
        } else {
          // echo  $buffer;
           echo "1";
        }
        curl_close($ch);
    }

    function delete_all_between($beginning, $end, $string) {
      $beginningPos = strpos($string, $beginning);
      $endPos = strpos($string, $end);
      if ($beginningPos === false || $endPos === false) {
        return $string;
      }

      $textToDelete = substr($string, $beginningPos, ($endPos + strlen($end)) - $beginningPos);

      return str_replace($textToDelete, '', $string);
    }

}
