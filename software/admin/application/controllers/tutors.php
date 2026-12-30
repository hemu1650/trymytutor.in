<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tutors extends CI_Controller {

	var $name;
	var $mobile;
	var $tutor_id;
	function __construct()
    {
        session_start();
        parent::__construct();
        //echo $_SESSION['user_id'];
        $method = $this->router->fetch_method();
        if(empty($_COOKIE['tmt_login_user'])){
            $test = array("saveTutorDataFromWeb");
            if(in_array($method,$test)){

            } else {
                redirect("login");
            }
        }

        date_default_timezone_set('Asia/Calcutta');
		$this->load->model('Tutor_model');
		$this->load->model('Skill');
		$this->load->model('Zone');
		$this->load->model('Tutoring_Experience_model');
        $this->load->model('Organization_Experience_model');
        $this->load->model('Tutor_Education_model');
        $this->load->model('User');
        $this->load->model('Lead_association');
        $this->load->model('Lead');
        $this->load->model('Tutor_lead_refrence');
        $this->load->model('Tutor_payment_collection');
        $this->load->library('image_lib');
	}
    /************** Search function ********************/
	public function index() {
        User::checkLogin();
        $pincodes = $subjects = $latitude = $longitude = $range = "";
        $lead_id = !empty($_GET['lead_id']) ? intval($_GET['lead_id']) : 0;
        $lead_data = null;
        $lead_minimal_info = "";

        if($lead_id > 0){
            $lead_data = $this->Lead->getDetail($lead_id);
            if(!empty($lead_data)){
                $lead_minimal_info = $this->_format_lead_minimal_info($lead_data);

                if(empty($_GET['area']) && !empty($lead_data->pincodes)){
                    $pincodes = $lead_data->pincodes;
                }
                if(empty($_GET['subject']) && !empty($lead_data->subject)){
                    $sub_lead = trim($lead_data->subject);
                    $sub_lead = rtrim($sub_lead, ',');
                    $skill_match = $this->Skill->getSkillIdFromName($sub_lead);
                    if(!empty($skill_match)){
                        $subjects = $skill_match[0];
                    }
                }
                if(empty($_GET['latitude']) && !empty($lead_data->latitude)){
                    $latitude = $lead_data->latitude;
                }
                if(empty($_GET['longitude']) && !empty($lead_data->longitude)){
                    $longitude = $lead_data->longitude;
                }
                $range = 5;
            }
        }

        if(!empty($_GET['area'])){
            $latitude = $_GET['latitude'];
            $longitude = $_GET['longitude'];
            $pincodes = urldecode($_GET['area']);
            $range = 5;
        }

        if(!empty($_GET['subject'])){
            $sub = trim(urldecode($_GET['subject']));
            $sub = rtrim($sub, ',');
            $subjects = $this->Skill->getSkillIdFromName($sub);
            if(!empty($subjects))
                $subjects = $subjects[0];

            $range = 5;
        }

        $data = array(
            "pincodes" => $pincodes,
            "subjects" => $subjects,
            "longitude" => $longitude,
            "latitude" => $latitude,
            "range"  => $range,
            "lead_id" => $lead_id,
            "lead_data" => $lead_data,
            "lead_minimal_info" => $lead_minimal_info
        );
		$this->load->main_template('tutor/index',$data);
	}

    public function _format_lead_minimal_info($lead){
        $ref_id = is_object($lead) ? $lead->lead_id : $lead['lead_id'];
        $subject = is_object($lead) ? $lead->subject : $lead['subject'];
        $class = is_object($lead) ? $lead->lead_class : $lead['lead_class'];
        $board = is_object($lead) ? $lead->edu_board : $lead['edu_board'];
        $area = is_object($lead) ? (!empty($lead->pincodes) ? $lead->pincodes : $lead->address) : (!empty($lead['pincodes']) ? $lead['pincodes'] : $lead['address']);
        $timing = is_object($lead) ? $lead->regular_class_time : $lead['regular_class_time'];
        $days = is_object($lead) ? $lead->days : $lead['days'];
        $duration = is_object($lead) ? $lead->duration : $lead['duration'];
        $rate = is_object($lead) ? $lead->rate : $lead['rate'];
        $gender_pref = is_object($lead) ? $lead->preffered_gender : $lead['preffered_gender'];

        $gender_text = "Any";
        if($gender_pref == "M" || $gender_pref == "1") $gender_text = "Male";
        else if($gender_pref == "F" || $gender_pref == "2") $gender_text = "Female";

        $time_str = "";
        if(!empty($timing)) $time_str .= $timing;
        if(!empty($days)) $time_str .= (!empty($time_str) ? ", " : "") . $days;
        if(!empty($duration)) $time_str .= (!empty($time_str) ? " (" : "") . $duration . (!empty($time_str) ? ")" : "");

        $class_str = $class . (!empty($board) ? " (".$board.")" : "");

        $msg = "*New Tuition Requirement Alert - TryMyTutor*\n";
        $msg .= "----------------------------------------\n";
        $msg .= "🆔 *Requirement Ref:* #".$ref_id."\n";
        $msg .= "📚 *Subject:* ".$subject."\n";
        if(!empty($class_str)) {
            $msg .= "🎓 *Class/Board:* ".$class_str."\n";
        }
        if(!empty($area)) {
            $msg .= "📍 *Location:* ".$area."\n";
        }
        if(!empty($time_str)) {
            $msg .= "⏰ *Timing/Days:* ".$time_str."\n";
        }
        if(!empty($rate) && $rate !== '0') {
            $msg .= "💰 *Budget:* Rs. ".$rate."\n";
        }
        if(!empty($gender_text) && $gender_text !== 'Any') {
            $msg .= "👤 *Tutor Preference:* ".$gender_text."\n";
        }
        $msg .= "----------------------------------------\n";
        $msg .= "👉 Reply *INTERESTED #".$ref_id."* on WhatsApp to show your interest.";

        return $msg;
    }

    public function get_lead_minimal_info(){
        User::checkLogin();
        $lead_id = intval($this->input->get_post('lead_id'));
        if(!$lead_id){
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Lead ID'));
            exit;
        }
        $lead = $this->Lead->getDetail($lead_id);
        if(!$lead){
            echo json_encode(array('status' => 'error', 'message' => 'Lead #'.$lead_id.' not found'));
            exit;
        }
        $msg = $this->_format_lead_minimal_info($lead);
        echo json_encode(array(
            'status' => 'success',
            'lead_id' => $lead->lead_id,
            'subject' => $lead->subject,
            'lead_class' => $lead->lead_class,
            'edu_board' => $lead->edu_board,
            'pincodes' => $lead->pincodes ? $lead->pincodes : $lead->address,
            'rate' => $lead->rate,
            'timing' => $lead->regular_class_time,
            'gender_pref' => $lead->preffered_gender,
            'minimal_text' => $msg
        ));
        exit;
    }

    /**
     * Send Lead Minimal Info to selected tutors via WhatsApp API
     */
    public function send_whatsapp_api() {
        User::checkLogin();
        $lead_id = intval($this->input->post('lead_id'));
        $tutor_ids_raw = $this->input->post('tutor_ids');
        $custom_message = $this->input->post('message');

        if (empty($tutor_ids_raw)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please select at least one tutor.'));
            exit;
        }

        if (is_array($tutor_ids_raw)) {
            $tutor_ids = $tutor_ids_raw;
        } else {
            $tutor_ids = array_filter(array_map('trim', explode(',', $tutor_ids_raw)));
        }

        if (empty($tutor_ids)) {
            echo json_encode(array('status' => 'error', 'message' => 'No valid tutors found.'));
            exit;
        }

        if (empty($custom_message) && $lead_id > 0) {
            $lead_data = $this->Lead->getDetail($lead_id);
            if ($lead_data) {
                $custom_message = $this->_format_lead_minimal_info($lead_data);
            }
        }

        if (empty($custom_message)) {
            $custom_message = "*Tuition Requirement Alert*\nPlease check TryMyTutor for details.";
        }

        $this->load->library('whatsapp_service');
        $this->load->model('Lead_assignment');

        $sent_count = 0;
        $failed_count = 0;
        $results = array();

        foreach ($tutor_ids as $tid) {
            $tutor = $this->Tutor_model->get_detail($tid);
            if (!$tutor || empty($tutor->mobile)) {
                $failed_count++;
                $results[] = array(
                    'tutor_id' => $tid,
                    'name' => $tutor ? $tutor->name : 'Unknown',
                    'mobile' => '',
                    'status' => 'failed',
                    'error' => 'Mobile number missing'
                );
                continue;
            }

            $tutor_mobile = $tutor->mobile;
            $tutor_name = $tutor->name;

            // Call WhatsApp API Service
            $api_res = $this->whatsapp_service->send_message($tutor_mobile, $custom_message);

            // Record in CRM lead_assignments
            if ($lead_id > 0) {
                $existing = $this->db->get_where('lead_assignments', array('lead_id' => $lead_id, 'tutor_id' => $tid))->row();
                $report_text = ($api_res['success'] ? 'WhatsApp API sent' : 'WhatsApp API attempt: ' . ($api_res['error'] ?? 'failed')) . ' on ' . date('d-M-Y H:i');

                $assignment_data = array(
                    'lead_id' => $lead_id,
                    'tutor_id' => $tid,
                    'reply_from' => $tutor_name . ' - ' . $tutor_mobile,
                    'status' => 16, // 16 = WhatsApp Sent
                    'report' => $report_text,
                    'assignment_dt' => time()
                );

                if ($existing) {
                    $this->Lead_assignment->update_assignment($existing->assignment_id, $assignment_data);
                } else {
                    $this->Lead_assignment->insert_assignment($assignment_data);
                }
            }

            if ($api_res['success']) {
                $sent_count++;
                $results[] = array(
                    'tutor_id' => $tid,
                    'name' => $tutor_name,
                    'mobile' => $tutor_mobile,
                    'status' => 'success',
                    'message_id' => !empty($api_res['message_id']) ? $api_res['message_id'] : ''
                );
            } else {
                $failed_count++;
                $results[] = array(
                    'tutor_id' => $tid,
                    'name' => $tutor_name,
                    'mobile' => $tutor_mobile,
                    'status' => 'failed',
                    'error' => $api_res['error']
                );
            }
        }

        echo json_encode(array(
            'status' => ($sent_count > 0 ? 'success' : 'partial'),
            'vendor' => $this->whatsapp_service->get_active_vendor(),
            'sent_count' => $sent_count,
            'failed_count' => $failed_count,
            'total' => count($tutor_ids),
            'results' => $results
        ));
        exit;
    }

    function search_tutor(){
        $subject_list = $this->input->post('txt_search_by_subject');
        $area_list = $this->input->post('txt_search_by_pincode');
        $gender = $this->input->post('search_by_gender');
        $hourlyrate_start = $this->input->post('hd_search_rate_from');
        $hourlyrate_end = $this->input->post('hd_search_rate_upto');
        $membership_status = $this->input->post('search_by_memebership_status');
        $english_fluency = $this->input->post('search_by_english_fluency');
        $tutor_name = $this->input->post('txt_search_by_name');
        $tutor_id = $this->input->post('txt_search_by_id');
        $mobile_no = $this->input->post('txt_search_by_mobilenumber');
        $priority = $this->input->post('priority');
        $private_vehicle = $this->input->post('checkbox_private_vehicle');
        $address_pincode = $this->input->post('txt_search_by_address_pincode');
        $area_range = $this -> input -> post('area_range');
        $subject_id= $this->input->post('txt_search_subject_ids');
        $search_experience_from = $this->input->post('hd_search_experience_from');
        $search_experience_to = $this->input->post('hd_search_experience_to');
        $page_no = max(1, intval($this->input->post('tutor_search_page_no')));
        // echo $this->input->post('per_page_entries'); die;
        if( $this->input->post('per_page_entries') < 1){
            $per_page_entries = 50;
        } else{
            $per_page_entries = $this->input->post('per_page_entries');
        }
        // echo $per_page_entries; die;
        $area_latitude = $this->input->post('area_latitude');
        $area_longitude = $this -> input -> post('area_longitude');
        $result = $this->Tutor_model->filter_tutor_data($subject_list,$area_list,$gender,$hourlyrate_start,$hourlyrate_end,$membership_status,$english_fluency,$tutor_name,$tutor_id,$mobile_no,$priority,$private_vehicle,$address_pincode,$page_no,$per_page_entries,$area_range,$area_latitude,$area_longitude,$subject_id,$search_experience_from,$search_experience_to);

        $tutor_ids = array();
        foreach($result['pagewise_result'] as $res){
            $tutor_ids[] = $res['tutor_id'];
        }
        $performance = $this->Tutor_model->getTutorPerformance($tutor_ids);

        //echo json_encode($result);
        $total_tutors = $result['total_search_result'];
        $data['tutors'] = $result['pagewise_result'];
        $data['performance']= $performance;
        $data['pages'] = max(1, ceil($total_tutors/ $per_page_entries));
        $data['page_no'] = $page_no;
        if(!empty($result['distancepincodes']))
            $data['distancepincodes'] = $result['distancepincodes'];
        else
            $data['distancepincodes'] = array();

        if($total_tutors == 0){
            $start_with = 0;
            $ends_at = 0;
        } else if($per_page_entries <$total_tutors){
            $start_with = (($page_no-1)*$per_page_entries)+1;
            $ends_at = $page_no*$per_page_entries;
            if($ends_at > $total_tutors)
               $ends_at =  $total_tutors;
        } else {
            $start_with = 1;
            $ends_at = $total_tutors;
        }
        $data['total_results'] = "showing ".$start_with." to ".$ends_at." of ".$total_tutors." entries";
        //print_r($data['tutors']);
        echo $this->load->view('tutor/tutor_listing',$data);
    }
    public function send_lead_inquiry_message(){
        $message = $this->input->post('message');
        $mobile_number = $this->input->post('mobile_number');
        echo $this->send_sms($mobile_number,$message);
    }
    public function send_sms($mobile_number,$message) {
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
           return true;
        }
        curl_close($ch);
    }
    public function send_inquiry(){
        $mobile_numbers = $this->input->post('sms_mobile_numbers');
        $txt_msg = $this -> input -> post('sms_txtarea');
        $mobile_list = explode(",",$mobile_numbers);
        $txt_msg = "DearTeacher ".$txt_msg;
        $ctr = 0;
        foreach($mobile_list as $mobile_no){
            if(!empty($mobile_no)) {
                $result = $this->send_sms($mobile_no,$txt_msg);
                $ctr++;
            }
        }
        if($ctr > 0 ){
            echo "SMS Sent Successfully";
        } else {
            echo "Error : ";
        }
    }
    /************* Function for autocomplete ***********/
    public function skill_autocomplete(){

        echo json_encode($this->Skill->get_filtered_skill($_GET['term']));
    }
    public function pincodes_autocomplete(){
       // print_r($this->Zone->get_filtered_area_pincode($_GET['term']));
        echo json_encode($this->Zone->get_filtered_area_pincode($_GET['term']));
    }
    /************** Tutor Profile display function ********************/
    // public function display_profile(){
    //     $tutor_id = $this->input->post('tutor_id');
    //     $_SESSION['back_to_search_btn'] =1;
    //     echo $this->profile($tutor_id);
    // }
    public function display_profile(){
        User::checkLogin();

        if($this->input->post('tutor_id')){
            $tutor_id = $this->input->post('tutor_id');
            // $_SESSION['back_to_search_btn'] =1;
            // $data["general_info"] = $this->Tutor_model->get_detail($tutor_id);
            // echo $this->load->view('tutor/profile_page',$data);
            echo $this->profile($tutor_id);
        }  else {
            $tutor_id = $this->input->get('id');
            $message = "";

            if(!empty($_FILES['tutor_profile_pic']['name'])){
                $ext = pathinfo($_FILES['tutor_profile_pic']['name'], PATHINFO_EXTENSION);
                $picture_name = $tutor_id.'-'.time().".".$ext;
                $this->image_config =  array(
                  'file_name'       => $picture_name,
                  'upload_path'     => dirname($_SERVER["SCRIPT_FILENAME"])."/avatar/",
                  'upload_url'      => base_url()."avatar/",
                  'allowed_types'   => "gif|jpg|png|jpeg",
                  'overwrite'       => TRUE,
                  'max_size'        => "2000KB",
                  'max_height'      => "768",
                  'max_width'       => "1024"
                );
                $this->load->library('upload', $this->image_config);
                if($this->upload->do_upload('tutor_profile_pic')) {
                    $data = array('profile_pic_name' => $picture_name );
                    $this -> Tutor_model -> update_record($tutor_id,$data);
                    $message = "Profile picture uploaded successfully";
                }
                else
                {
                    $message = $this->upload->display_errors();
                }
            }
            $data["general_info"] = $this->Tutor_model->get_detail($tutor_id);
            $data['skills'] = $this->Skill->get_skill_list();
            $data['category_list'] = $this->Skill->get_all_categories();
            $data['subcategory_list'] = $this->Skill->get_all_subcategories();
            $data['selected_skills'] = $this->Tutor_model->get_tutor_selected_subject($tutor_id);
            $data['area_list'] = $this->Zone->get_pincode_zonewise();
            $data['selected_areas'] = $this->Zone->get_selected_areas($tutor_id);
            $data['tutoring_experience'] = $this->Tutoring_Experience_model->get_tutoring_experince($tutor_id);
            $data['organization_experience'] = $this->Organization_Experience_model->get_organization_experince($tutor_id);
            $data['education_details'] = $this->Tutor_Education_model->get_education_details($tutor_id);
            $data['leads'] = $this->Tutor_lead_refrence->getTutorLeadRefrence($tutor_id);
            $data['payment_collection']  = $this->Tutor_payment_collection->getTutorWisePayment($tutor_id);
            $data['profile_pic_error_msg'] = $message;
            $data['resi_area_detail'] = $this->Tutor_model->getTutorResiAreaDetail($tutor_id);
            $query =  $this->db->query("select * from lead_assignments where status=15 and tutor_id = ".$tutor_id);
            $data['lead_payments']= $query -> result_array();

            $assignment_statics = $this->Tutor_model->getLeadAssignmentStaticsForTutor($tutor_id);
            $lead_assignment_statistic = array();
            if(!empty($assignment_statics)){
                foreach ($assignment_statics as $key => $statistics) {
                    $statistics['status_list'];
                    $lead_assignment_statistic[$statistics['year']] = array_count_values(explode(",",$statistics['status_list']));
                }
            }
            $query  = $this->db->query("select * from settings where id=3");
            $q_res = $query -> result_array();
            $data['callback_sms_template'] = $q_res[0]['value'];
            $data['lead_assignment_statistics_year_wise'] = $lead_assignment_statistic;
            $this->load->main_template('tutor/profile_page',$data);
        }
    }
    public function profile($tutor_id =1,$ajax=0){

        $data["general_info"] = $this->Tutor_model->get_detail($tutor_id);
        $data['skills'] = $this->Skill->get_skill_list();
        $data['category_list'] = $this->Skill->get_all_categories();
        $data['subcategory_list'] = $this->Skill->get_all_subcategories();
        $data['selected_skills'] = $this->Tutor_model->get_tutor_selected_subject($tutor_id);
        $data['area_list'] = $this->Zone->get_pincode_zonewise();
        $data['selected_areas'] = $this->Zone->get_selected_areas($tutor_id);
        $data['tutoring_experience'] = $this->Tutoring_Experience_model->get_tutoring_experince($tutor_id);
        $data['organization_experience'] = $this->Organization_Experience_model->get_organization_experince($tutor_id);
        $data['education_details'] = $this->Tutor_Education_model->get_education_details($tutor_id);
        $data['leads'] = $this->Tutor_lead_refrence->getTutorLeadRefrence($tutor_id);
        $data['payment_collection']  = $this->Tutor_payment_collection->getTutorWisePayment($tutor_id);
        $data['resi_area_detail'] = $this->Tutor_model->getTutorResiAreaDetail($tutor_id);
        if($ajax){
            return $this->load->view('tutor/profile_page',$data);
        }
    }

    public function sectionWiseProfileInfo($tutor_id,$section_name){
        if($section_name == "general_info"){
            $data["general_info"] = $this->Tutor_model->get_detail($tutor_id);
            $data['resi_area_detail'] = $this->Tutor_model->getTutorResiAreaDetail($tutor_id);
            return $this->load->view('tutor/profile_section/general_info',$data);
        } else if($section_name == "skills"){
            $data['skills'] = $this->Skill->get_skill_list();
            $data['category_list'] = $this->Skill->get_all_categories();
            $data['subcategory_list'] = $this->Skill->get_all_subcategories();
            $data['selected_skills'] = $this->Tutor_model->get_tutor_selected_subject($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/skill',$data);
        } else if($section_name == "areas"){
            $data['area_list'] = $this->Zone->get_pincode_zonewise();
            $data['selected_areas'] = $this->Zone->get_selected_areas($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/area',$data);
        }  else if($section_name == "personal_teaching_experience"){
            $data['tutoring_experience'] = $this->Tutoring_Experience_model->get_tutoring_experince($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/personal_teaching_experience',$data);
        } else if($section_name == "organization_experience"){
            $data['organization_experience'] = $this->Organization_Experience_model->get_organization_experince($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/organization_experience',$data);
        } else if($section_name == "educational_detail"){
            $data['education_details'] = $this->Tutor_Education_model->get_education_details($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/education_detail',$data);
        } else if($section_name == "payment_collection"){
            $data['payment_collection'] = $this->Tutor_payment_collection->getTutorWisePayment($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutor/profile_section/payment_collection',$data);
        }

    }

    /************** Tutor Profile CRUD Operation function ********************/

	public function add(){
		$data['skills'] = $this->Skill->get_skill_list();
		$data['category_list'] = $this->Skill->get_all_categories();
		$data['subcategory_list'] = $this->Skill->get_all_subcategories();
        $data['area_list'] = $this->Zone->get_pincode_zonewise();
        $data['tutors'] = $this->get_tutor_list();
		$this->load->main_template('tutor/add',$data);

	}
	public function save(){
		if(!empty($_POST['commutation'])) {
			$commutation = implode("|",$this->input->post('commutation'));
		} else {
			$commutation ='';
		}
		if(!empty($_POST['teaching_method'])){
			$teaching_method = implode("|",$this->input->post('teaching_method'));
		} else {
			$teaching_method ='';
		}
        $paid_member =0;
		if(!empty($this->input->post('reg_amount'))){
            $paid_member = 1;
			$paid_amount = $this->input->post('reg_amount');
			$d = $this->input->post('pdate');
            if(!empty($d))
            {
                $payment_date = $d;
            }else
            {
                $payment_date = Date('Y-m-d'); 
            }
            
        }
		else
		{
			$paid_amount= null;
			$payment_date= null;
		}

        $dob = strtotime($this->input->post('date_of_birth'));
        $address_pincode = trim($this->input->post('address_pincode'));
        $data = array("name" => $this->input->post('tutor_name'),
                "mobile" => $this->input->post('mobile'),
                "alternate_mobile" => $this->input->post('alternate_mobile'),
                "email" => $this->input->post('email'),
                "gender" => $this->input->post('gender'),
                "dob" => $dob,
                "job_type" => $this->input->post('job_type'),
                "hourly_rate" => $this->input->post('hourly_rate'),
                "student_taught" => $this->input->post('total_student_taught'),
                "teaching_since" => $this->input->post('teaching_since'),
                "english_fluency" => $this->input->post('english_fluency'),
                "commuting_method" => $commutation,
                "teaching_method" => $teaching_method,
                "paid_member" => $paid_member,
                "dob" => $dob,
                "priority" => ($this->input->post('priority'))?$this->input->post('priority'):0,
                "physical_address" => $this->input->post('physical_address'),
                "address_pincode" => $address_pincode,
                "area_id" => $this->input->post('hd_resi_area_id'),
                "current_profession" => $this->input->post('tutor_current_profession'),
                "interviewed_flg" => $this->input->post('interviewed_flag'),
                "interview_reason" => $this->input->post('interview_reason'),
                "alternate_mobile_2" => $this->input->post('alternate_mobile_2'),
                "alternate_mobile_3" => $this->input->post('alternate_mobile_3'),
                "marital_status" => $this->input->post('marital_status'),
                "accomodation" => $this->input->post('accomodation'),
                "reffered_by_name" => $this->input->post('reffered_by_name'),
                "reffered_by_number" => $this->input->post('reffered_by_number'),
                "age" => $this->input->post('tutor_age'),
                "accent" => $this->input->post('tutor_accent'),
                "available_slots" => $this->input->post('available_time_Slotes'),
                "profile_status_reason" => $this->input->post('profile_status_reason'),
                "personality" =>  $this->input->post('personality'),
                "source" => $this->input->post('source'),
                "short_link" => $this->input->post('short_link'),
                "reg_date" => time(),
                "about_tutor" => nl2br($this->input->post('txt_about_tutor')),
                "bank_acc_no" => $this->input->post('txt_bank_account_no'),
                "bank_acc_name" => $this->input->post('txt_bank_account_name'),
                "bank_ifsc_code" => $this->input->post('txt_bank_ifsc_code'),
                "relationship_manager" => $this->input->post('relationship_manager'),
				"reg_fee" =>$paid_amount,
				"payment_date" =>$payment_date);

		if($this->input->post('hd_tutor_id')){
            unset($data['reg_date']);
            $membership_info = $this->Tutor_model->get_detail($this->input->post('hd_tutor_id'),"paid_member,mobile,short_link");
            $tutor_id = $this->Tutor_model->update_record($this->input->post('hd_tutor_id'),$data);
            if($membership_info->paid_member == 0){
                if($paid_member == 1){
                    $query  = $this->db->query("select * from settings where id=2");
                    $data = $query -> result_array();
                    $sms_template = $data[0]['value'];
                    $short_link = $this->input->post('short_link');
                    $sms_template = str_replace("[short_link]",$short_link,$sms_template);
                    $this->Lead->leadSendSms($membership_info->mobile,$sms_template);
                }
            }
            echo $this->sectionWiseProfileInfo($tutor_id,"general_info");
		} else {
            $_SESSION['back_to_search_btn'] = 0;
			$tutor_id = $this->Tutor_model->insert_record($data);

            // Tutor Skills
            if(!empty($_POST['skills'])){
                $skill_string = "";
                $subject_ids = array();
                foreach($_POST['skills'] as $skill){
                    $subjects[] = "(".$tutor_id.",".$skill.")";
                    $subject_ids[] = $skill;
                }

                $insert_subject = implode(",",$subjects);
                $result = $this -> Skill -> associate_skill_with_tutor($insert_subject,$tutor_id);

                /********************test Automation start *********************/
                // if(!empty($subject_ids)){
                //     $query =  $this->db->query("select skill_subcategory_name from skills left join skill_subcategories on skill_subcategories.skill_subcategory_id = skills.skill_subcategory_id where skill_id IN (".implode(",",$subject_ids).") and  skills.skill_subcategory_id <> 0 group by skills.skill_subcategory_id");
                //     $sub_categories= $query->result_array();

                //      // Connect to DB of teaching test
                //     if(!empty($sub_categories)){

                //         $mobile_no = $this->input->post('mobile');
                //         $examdb = $this->load->database('examdb', TRUE);
                //         $quiz_ids = array();
                //         foreach($sub_categories as $sub_category_name){
                //             $query = $examdb->select('quiz_name,quid')->where(array('quiz_name' => trim($sub_category_name['skill_subcategory_name']) ))->get('tetquiz');
                //             $quizinfo = $query->row();
                //             $quiz_ids[] = $quizinfo->quid;
                //         }
                //         $examdb->query("Insert into tetusers  (uid,password,email,first_name,last_name,contact_no,gid,su,subscription_expired,verify_code)
                //             VALUES ('".$tutor_id."','".md5('sandeep')."','".$mobile_no."', '".$this->input->post('tutor_name')."', '',
                //                 '".$mobile_no."', '".$tutor_id."', '0', '1792047331', '0')");

                //         $examdb->query("Insert into tetgroup (gid,group_name,valid_for_days) VALUES ('".$tutor_id."','tutor_".$tutor_id."','0')");

                //         if(!empty($quiz_ids)){
                //             foreach ($quiz_ids as $key => $q_id) {
                //                 $examdb->query("Update tetquiz SET gids = concat(gids,',".$tutor_id."') where quid=".$q_id );
                //             }
                //         }
                //         /********************test Automation end *********************/
                //     }
                // }
            }
          //  $this->load->database('default',TRUE);
            // Tutor areas
            if(!empty($_POST['area_ids'])){
                $this->Zone->delete_tutor_areas($tutor_id);
                foreach ($_POST['area_ids'] as $key => $value) {
                        $area_ids[] =  array('tutor_id' =>$tutor_id ,
                                    'area_id' => $value
                                );
                    }
                $this->Tutor_model->update_tutor_areas($area_ids);
            }

            if(!empty($_POST['total_tutoring_experience'])){
                $total_tutoring_exp_detail = count($_POST['total_tutoring_experience']);
                if($total_tutoring_exp_detail >0)
                {
                    $subject_class = $_POST['tutoring_exp_subject_class'];
                    $school = $_POST['tutoring_exp_school'];
                    $location = $_POST['tutoring_exp_location'];
                    $remarks = $_POST['tutoring_exp_remarks'];
                    for($i=0 ; $i < $total_tutoring_exp_detail ; $i++) {
                        $data = array(  "subject_class" => $subject_class[$i],
                            "school" => $school[$i],
                            "remarks" => $remarks[$i],
                            "tutor_id" => $tutor_id,
                            'location' => $location[$i]
                        );
                        $this->Tutoring_Experience_model->insert_record($data);
                    }
                }
            }

            if(!empty($_POST['total_education_detail'])){
                $total_edu_detail = count($_POST['total_education_detail']);
                if($total_edu_detail >0)
                {
                    $degree = $_POST['degree'];
                    $specialization = $_POST['specialization'];
                    $university = $_POST['university'];
                    $passout_year = $_POST['passout_year'];
                    for($i=0 ; $i < $total_edu_detail ; $i++) {
                        $data = array(  "degree" => $degree[$i],
                            "specialization" => $specialization[$i],
                            "university" => $university[$i],
                            "passout_year" => $passout_year[$i],
                            "tutor_id" => $tutor_id
                        );
                        $this->Tutor_Education_model->insert_record($data);
                    }
                }
            }

            if(!empty($_POST['total_orgn_detail'])){
                $total_orgn_detail = count($_POST['total_orgn_detail']);
                if($total_orgn_detail >0)
                {
                    $organization_name = $_POST['organization_name'];
                    $designation = $_POST['designation'];
                    for($i=0 ; $i < $total_orgn_detail ; $i++) {
                        $data = array(  "organization_name" => $organization_name[$i],
                            "designation" => $designation[$i],
                            "tutor_id" => $tutor_id
                        );
                        $this->Organization_Experience_model->insert_record($data);
                    }
                }
            }
            $this->get_tutor_list(true);

            $this->load->library('googleurlapi');
            $key = 'AIzaSyCl7l68PuwS_jTYeIfBHc9b5WTYzMBAlR8';
            $googer = new GoogleURLAPI($key);

            $url = "http://trymytutor.com/tutor/detail/".$tutor_id;
            $shortlink = $googer->shorten($url);

            $data1["short_link"] = $shortlink;
            $this -> Tutor_model -> update_record($tutor_id,$data1);
            if($paid_member == 1){
                $query  = $this->db->query("select * from settings where id=2");
                $data = $query -> result_array();
                $sms_template = $data[0]['value'];
                $short_link = $shortlink;
                $sms_template = str_replace("[short_link]",$short_link,$sms_template);
                $this->Lead->leadSendSms($this->input->post('mobile'),$sms_template);
            }
    	}
	}
	function update_skills(){
    	$skill_string = "";
    	foreach($_POST['skills'] as $skill){
    		$subjects[] = "(".$this->input->post('hd_tutor_id').",".$skill.")";
    	}
    	$insert_subject = implode(",",$subjects);
    	$result = $this -> Skill -> associate_skill_with_tutor($insert_subject,$this->input->post('hd_tutor_id'));
    	if($result) {
            echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"skills");
    	}
    }

    function update_areas(){
    	$this->Zone->delete_tutor_areas($this->input->post('hd_tutor_id'));
    	foreach ($_POST['area_ids'] as $key => $value) {
	    		$data[] =  array('tutor_id' =>$this->input->post('hd_tutor_id') ,
					      	'area_id' => $value
				   		);
    		}
    	$result = $this->Tutor_model->update_tutor_areas($data);
        //if($result){
    	   echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"areas");
        //}
    }

    function add_tutoring_experince(){

    	$data = array(  "subject_class" => $this->input->post('subject_and_class'),
    					"school" => $this->input->post('school'),
                        "location" => $this->input->post('location'),
    					"remarks" => $this->input->post('remarks'),
    					"tutor_id" => $this->input->post('tutor_id'),
    					"teaching_exp_id" => $this->input->post('teaching_exp_id')
    				);
        if($this->input->post('only_add_form'))
            echo $this->load->view('tutor/tutoring_experience/add',$data);
        else
    	   echo $this->load->view('tutor/tutoring_experience/manage',$data);

    }
    function save_experience(){
    	$data = array('tutor_id' => $this->input->post('hd_tutor_id'),
    				'subject_class' => $this->input->post('subject_and_class'),
    				'remarks' => $this->input->post('remarks'),
    				'school' => $this->input->post('school'),
                    'location' => $this->input->post('location'),

    		);
    	$teaching_experience_id = $this->input->post('hd_teaching_experince_id');
    	if($teaching_experience_id){
    		$this->Tutoring_Experience_model->update_record($teaching_experience_id,$data);
    	} else {
    		$this->Tutoring_Experience_model->insert_record($data);
    	}
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"personal_teaching_experience");
    }

    function delete_tutoring_experience(){
    	$data = array('teaching_experience_id' =>$this->input->post('tutoring_experience_id'));
    	$this->Tutoring_Experience_model->delete_record($data);
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"personal_teaching_experience");
    }

    function add_organization_experince(){
    	$data = array(  "organizaton_name" => $this->input->post('organizaton_name'),
    					"designation" => $this->input->post('designation'),
    					"tutor_id" => $this->input->post('tutor_id'),
    					"organization_experience_id" => $this->input->post('organization_experience_id')
    				);
        if($this->input->post('only_add_form'))
           echo $this->load->view('tutor/organization_experience/add',$data);
        else
    	   echo $this->load->view('tutor/organization_experience/manage',$data);
    }

    function save_orgn_experience(){
    	$data = array('tutor_id' => $this->input->post('hd_tutor_id'),
                    'organization_name' => $this->input->post('organization_name'),
    				'designation' => $this->input->post('designation')
    		);
    	$organization_experience_id = $this->input->post('organization_experience_id');
    	if($organization_experience_id){
    		$this->Organization_Experience_model->update_record($organization_experience_id,$data);
    	} else {
    		$this->Organization_Experience_model->insert_record($data);
    	}
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"organization_experience");
    }
    function delete_organization_experience(){
        $data = array('organization_experience_id' =>$this->input->post('organization_experience_id'));
        $this->Organization_Experience_model->delete_record($data);
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"organization_experience");
    }

    function add_education_detail(){
        $data = array(  "degree" => $this->input->post('degree'),
                        "specialization" => $this->input->post('specialization'),
                        "university" => $this->input->post('university'),
                        "passout_year" => $this->input->post('passout_year'),
                        "tutor_id" => $this->input->post('tutor_id'),
                        "education_detail_id" => $this->input->post('education_detail_id')
                    );
        if($this->input->post('only_add_form'))
           echo $this->load->view('tutor/education_detail/add',$data);
        else
            echo $this->load->view('tutor/education_detail/manage',$data);
    }

    function save_education_detail(){
        $data = array('tutor_id' => $this->input->post('hd_tutor_id'),
                    'degree' => $this->input->post('degree'),
                    'specialization' => $this->input->post('specialization'),
                    'university' =>$this->input->post('university'),
                    "passout_year" => $this->input->post('passout_year')
            );
        $education_id = $this->input->post('education_detail_id');

        if($education_id){
            $this->Tutor_Education_model->update_record($education_id,$data);
        } else {
            $this->Tutor_Education_model->insert_record($data);
        }
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"educational_detail");
    }

    function add_payment_collection(){
        $data = array(  "payment_id" => $this->input->post('payment_id'),
                        "tutor_id" => $this->input->post('tutor_id'),
                        "payment_mode" => $this->input->post('payment_mode'),
                        "payment_amount" => $this->input->post('payment_amount'),
                        "payment_date" => $this->input->post('payment_date'),
                        "payment_remarks" => $this->input->post('payment_remarks'),
                        "payment_hours" => $this->input->post('payment_hours'),
                        "payment_lead_id" => $this->input->post('payment_lead_id')
                    );
        if($this->input->post('only_add_form'))
            echo $this->load->view('tutor/payment_collection/add',$data);
        else
            echo $this->load->view('tutor/payment_collection/manage',$data);
    }

    function save_payment_collection(){
         $data = array('tutor_id' => $this->input->post('hd_tutor_id'),
                    'payment_mode' => $this->input->post('sel_payment_mode'),
                    'payment_amount' => $this->input->post('txt_payment_amount'),
                    'payment_date' => strtotime($this->input->post('txt_payment_date')),
                    "payment_remarks"=> $this->input->post('txt_payment_remarks'),
                    "payment_hours" => $this->input->post('txt_payment_hours'),
                    "payment_lead_id" => ($this->input->post('txt_payment_lead_id'))?$this->input->post('txt_payment_lead_id'):0

            );
        $payment_id = $this->input->post('payment_id');

        if($payment_id){
            $this->Tutor_payment_collection->update_record($payment_id,$data);
        } else {
            $this->Tutor_payment_collection->insert_record($data);
        }
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"payment_collection");
    }

    function delete_payment_detail(){
        $data = array('payment_id' =>$this->input->post('payment_id'));
        $this->Tutor_payment_collection->delete_record($data);
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"payment_collection");
    }

    public function tutor_autocomplete(){
        echo json_encode($this->Tutor_model->get_filtered_tutors($_GET['term']));
    }

    function delete_education_detail(){
        $data = array('education_id' =>$this->input->post('education_id'));
        $this->Tutor_Education_model->delete_record($data);
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"educational_detail");
    }

    function get_tutor_list($is_ajax = false){
        if($is_ajax){
            $data['tutors'] = $this->Tutor_model->get_tutor_list(10,"DESC");
            echo $this->load->view('tutor/tutor_list',$data);
        } else {
            return  $this->Tutor_model->get_tutor_list(10,"DESC");
        }
    }

    function checkUniqueTutor(){
        $mobile_no = $_GET['mobile'];
        if($this->Tutor_model->checkTutorExist($mobile_no)){
            echo "false";
        } else {
            echo "true";
        }
    }

    function leadSaveAndSearchTutor(){
        User::checkLogin();
        $data =array("pincodes" => $this->input->post('pincode'),
                    "subjects" => $this->input->post('subject'));
        echo $this->load->view('tutor/index',$data);
    }
    function uploadProfilePicture(){

        $tutor_id = 6127;
        $data["general_info"] = $this->Tutor_model->get_detail($tutor_id);
        $data['skills'] = $this->Skill->get_skill_list();
        $data['category_list'] = $this->Skill->get_all_categories();
        $data['subcategory_list'] = $this->Skill->get_all_subcategories();
        $data['selected_skills'] = $this->Tutor_model->get_tutor_selected_subject($tutor_id);
        $data['area_list'] = $this->Zone->get_pincode_zonewise();
        $data['selected_areas'] = $this->Zone->get_selected_areas($tutor_id);
        $data['tutoring_experience'] = $this->Tutoring_Experience_model->get_tutoring_experince($tutor_id);
        $data['organization_experience'] = $this->Organization_Experience_model->get_organization_experince($tutor_id);
        $data['education_details'] = $this->Tutor_Education_model->get_education_details($tutor_id);
        $data['leads'] = $this->Tutor_lead_refrence->getTutorLeadRefrence($tutor_id);
        $data['payment_collection']  = $this->Tutor_payment_collection->getTutorWisePayment($tutor_id);
        $this->load->main_template('tutor/profile_page',$data);

    }
    function bulkDeleteTutors(){
        $this->Tutor_model->bulkDelete($this->input->post("tutor_id"));
        echo "1";
    }

    function saveTutorDataFromWeb(){

        $data = array("name" => $_GET['full_name'],
                "mobile" => $_GET['sms_alert_no'],
                "email" => $_GET['email'],
                "reg_date" => $_GET['rag_date'],
                "teaching_since" => date('Y'),
                "from_website_flg" => 1,
                "website_tutor_id" => $_GET['tutor_id']
               );

        $tutor_id = $this->Tutor_model->insert_record($data);
    }

    function cropTutorPhoto(){
        $tutor_id = $this->input->post('hd_img_tutor_id');
        if(!empty($_FILES['tutor_profile_pic']['name'])){
            $ext = pathinfo($_FILES['tutor_profile_pic']['name'], PATHINFO_EXTENSION);
            $picture_name = $tutor_id.'-'.time().".".$ext;
            $this->image_config =  array(
              'file_name'       => $picture_name,
              'upload_path'     => dirname($_SERVER["SCRIPT_FILENAME"])."/avatar/",
              'upload_url'      => base_url()."avatar/",
              'allowed_types'   => "gif|jpg|png|jpeg",
              'overwrite'       => TRUE,
              'max_size'        => "2000KB",
            );
            $this->load->library('upload', $this->image_config);
            if($this->upload->do_upload('tutor_profile_pic')) {
                $upload_data = $this->upload->data();
                $data['upload_data'] = $upload_data;
                $data['tutor_id'] = $tutor_id;
                $data['picture_name'] = $picture_name;
                // echo "<pre>";
                // print_r($data['upload_data']);
                // exit();
                echo $this->load->main_template('tutor/crop_photo',$data);

            } else {
               echo  $message = $this->upload->display_errors();
            }
        }
    }
    function doCropping(){
        $tutor_id = $this->input->post('hd_tutor_id');
        $picture_name = $this->input->post('hd_profile_pic_name');
        $file_path = $this->input->post('source_path');
        if($this->input->post('x',TRUE))
        {
            $x_axis = $this->input->post('x');
            $y_axis = $this->input->post('y');
            $width = $this->input->post('w');
            $height = $this->input->post('h');
            $source = $this->input->post('source_image');

            $config['image_library'] = 'gd2';
            $config['source_image'] = $source;
            $config['new_image'] = $source;
            $config['quality'] = '100%';
            $config['maintain_ratio'] = FALSE;
            $config['width'] = $width;
            $config['height'] = $height;
            $config['x_axis'] = $x_axis;
            $config['y_axis'] = $y_axis;

            $this->image_lib->clear();
            $this->image_lib->initialize($config);

            if (!$this->image_lib->crop()) {
                echo $this->image_lib->display_errors();
            } else {

                $this->image_lib->clear();
                $config1 = array();
                $config1['image_library'] = 'gd2';
                $config1['source_image'] = $source;
                $config1['new_image'] = $source;
                $config1['quality'] = '100%';
                $config1['create_thumb'] = FALSE;
                $config1['maintain_ratio'] = TRUE;
                $config1['width'] = 180;
                $config1['height'] = 180;
                 $this->image_lib->initialize($config1);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }

                $old_profile_pic = $this-> Tutor_model->get_detail($tutor_id,'profile_pic_name');
                $data = array('profile_pic_name' => $picture_name );
                $this -> Tutor_model -> update_record($tutor_id,$data);

                if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                    $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                    $unlink_link = $file_path.$unlink_profile_pic;

                    unlink($unlink_link);
                }
                redirect("tutors/display_profile?id=".$tutor_id);
            }
        } else{
            $old_profile_pic = $this-> Tutor_model->get_detail($tutor_id,'profile_pic_name');
            $data = array('profile_pic_name' => $picture_name );
            $this -> Tutor_model -> update_record($tutor_id,$data);

            if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                $unlink_link = $file_path.$unlink_profile_pic;
                unlink($unlink_link);
            }
            redirect("tutors/display_profile?id=".$tutor_id);
        }
    }

    function cropAddressProof(){
        $tutor_id = $this->input->post('hd_img_tutor_id');
        if(!empty($_FILES['tutor_address_proof']['name'])){
            $ext = pathinfo($_FILES['tutor_address_proof']['name'], PATHINFO_EXTENSION);
            $picture_name = $tutor_id.'-ap-'.time().".".$ext;
            $this->image_config =  array(
              'file_name'       => $picture_name,
              'upload_path'     => dirname($_SERVER["SCRIPT_FILENAME"])."/address_proof/",
              'upload_url'      => base_url()."address_proof/",
              'allowed_types'   => "gif|jpg|png|jpeg",
              'overwrite'       => TRUE,
              'max_size'        => "2000KB",
            );
            $this->load->library('upload', $this->image_config);
            if($this->upload->do_upload('tutor_address_proof')) {
                $upload_data = $this->upload->data();
                $data['upload_data'] = $upload_data;
                $data['tutor_id'] = $tutor_id;
                $data['picture_name'] = $picture_name;
                // echo "<pre>";
                // print_r($data['upload_data']);
                // exit();
                echo $this->load->main_template('tutor/crop_address_proof',$data);

            } else {
               echo  $message = $this->upload->display_errors();
            }
        }
    }
    function doCroppingAddressProof(){
        $tutor_id = $this->input->post('hd_tutor_id');
        $picture_name = $this->input->post('hd_address_proof_name');
        $file_path = $this->input->post('source_path');
        if($this->input->post('x',TRUE))
        {
            $x_axis = $this->input->post('x');
            $y_axis = $this->input->post('y');
            $width = $this->input->post('w');
            $height = $this->input->post('h');
            $source = $this->input->post('source_image');

            $config['image_library'] = 'gd2';
            $config['source_image'] = $source;
            $config['new_image'] = $source;
            $config['quality'] = '100%';
            $config['maintain_ratio'] = FALSE;
            $config['width'] = $width;
            $config['height'] = $height;
            $config['x_axis'] = $x_axis;
            $config['y_axis'] = $y_axis;

            $this->image_lib->clear();
            $this->image_lib->initialize($config);

            if (!$this->image_lib->crop()) {
                echo $this->image_lib->display_errors();
            } else {

                $this->image_lib->clear();
                $config1 = array();
                $config1['image_library'] = 'gd2';
                $config1['source_image'] = $source;
                $config1['quality'] = '100%';
                $config1['new_image'] = $source;
                $config1['maintain_ratio'] = TRUE;
                $config1['width'] = 200;
                $config1['height'] = 200;
                 $this->image_lib->initialize($config1);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }

                $old_address_proof_pic = $this-> Tutor_model->get_detail($tutor_id,'address_proof_doc_name');
                $data = array('address_proof_doc_name' => $picture_name );
                $this -> Tutor_model -> update_record($tutor_id,$data);

                if(isset($old_address_proof_pic->address_proof_doc_name) && !empty($old_address_proof_pic->address_proof_doc_name)){
                    $unlink_address_proof_pic = $old_address_proof_pic->address_proof_doc_name;
                    $unlink_link = $file_path.$unlink_address_proof_pic;

                    unlink($unlink_link);
                }
                redirect("tutors/display_profile?id=".$tutor_id);
            }
        } else{

            $old_address_proof_pic = $this-> Tutor_model->get_detail($tutor_id,'address_proof_doc_name');

            $data = array('address_proof_doc_name' => $picture_name );
            $this -> Tutor_model -> update_record($tutor_id,$data);

            if(isset($old_address_proof_pic->address_proof_doc_name) && !empty($old_address_proof_pic->address_proof_doc_name)){
                $unlink_address_proof_pic = $old_address_proof_pic->address_proof_doc_name;
                $unlink_link = $file_path.$unlink_address_proof_pic;
                unlink($unlink_link);
            }

            redirect("tutors/display_profile?id=".$tutor_id);
        }
    }
    function addressProofView(){
        $tutor_id = $this->input->get('id');
        $data['view_only'] = 1;
        $old_address_proof_pic = $this-> Tutor_model->get_detail($tutor_id,'address_proof_doc_name');

        $pic_name = base_url()."address_proof/".$old_address_proof_pic->address_proof_doc_name;
        $data['picture_name'] = $pic_name;

        echo $this->load->main_template('tutor/address_proof_view',$data);
    }

    function generateShortLinkOfTutor(){
        //Create instance with key
        $this->load->library('googleurlapi');

        $key = 'AIzaSyCl7l68PuwS_jTYeIfBHc9b5WTYzMBAlR8';
        $googer = new GoogleURLAPI($key);

        $tutor_id = $this->input->get('id');
        $url = "http://trymytutor.com/tutor/detail/".$tutor_id;
        $shortlink = $googer->shorten($url);

        $data["short_link"] = $shortlink;
        $this -> Tutor_model -> update_record($tutor_id,$data);
        sleep(1);
        $redirect_url = "http://trymytutor.com/software/admin/tutors/display_profile?id=".$tutor_id;
        redirect($redirect_url);
    }

    function send_common_sms_tutor(){
        $template_id = $this->input->post('template_id');
        $query  = $this->db->query("select * from settings where id=".$template_id);
        $data = $query -> result_array();
        $message = $data[0]['value'];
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
}
?>
