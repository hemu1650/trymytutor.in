<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inquiry extends CI_Controller {

	function __construct()
	{
        parent::__construct();         
        $this->load->helper('url','form');
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('Zone');
        $this->load->model('School');
        $this->load->model('Lead');
        $this->load->model('Skill');
        $this->load->model('Lead_assignment');
        $this->load->model('Tutor_model');
        $this->load->model('Tutor_education');
        $this->load->library('image_lib');
        $this->load->library('google_url_api');
	}

	function index(){
		// $data = array();
		// $this->load->newdesign_searchpage_template('inquiry/submit_inquiry',$data);
        redirect("inquiry/tutor");
	}
	function hireRedirect(){

            redirect("inquiry/register");
    	}
	function register() {
		$data['sub'] = $this->input->post('tutor_for');
		$this->load->view('inquiry/submit_lead',$data);	
	} 

	function saveLead(){

        $lead_id = $this->input->post('hd_token_id'); // it is lead id
        $subject=$this->input->post('subject');
        $class=$this->input->post('lead_class');
        $pincodes =$this->input->post('lead_pincodes');
        $latitude = $this->input->post('area_latitude');
        $longitude = $this->input->post('area_longitude');
        $school=$this->input->post('school');
        $edu_borad = $this->input->post('board');
        $lead_from = $this->input->post('lead_from_name');
        $mobile_number=$this->input->post('mobile_number');
        $alternate_mobile=""; //$this->input->post('alternate_mobile');
        $email = $this->input->post('lead_email');
        $alternate_name = ""; //$this->input->post('alternate_name');
        $student_gender = $this->input->post('student_gender');
        $frequency = $this->input->post('add_frequency');
        
        $lead_days = $this->input->post('lead_days');
        if(isset($lead_days) && !empty($lead_days))
            $lead_days = implode(",", $lead_days);
        else
            $lead_days = "";

        $lead_duration = $this->input->post('duration');

        $demo_time=strtotime($this->input->post('demo_time'));
        $preffered_class_time = $this->input->post('regular_class_time');
        if(isset($preffered_class_time) && !empty($preffered_class_time))
            $regular_class_time=implode(",",$preffered_class_time);
        else
            $regular_class_time='';

        $tutor_age_preference = $this->input->post('tutor_age_preference');
        if(isset($tutor_age_preference) && !empty($tutor_age_preference))
            $tutor_age_preference = implode(",",$tutor_age_preference);
        else 
            $tutor_age_preference = '';

        $preffered_gender=$this->input->post('preffered_gender');
        $lead_source = 1; // Trymytutor Website
        $preffered_qualification = $this->input->post('qualification_preference');
        $lead_remarks = $this->input->post('remarks');
        $came_to_know_aboutus = $this->input->post('came_to_know_aboutus');
        $lead_create_time = time();

        $lead_name_type = "";
        $lead_alternate_name_type = "";
        $comission = "";
        $last_performance = "";
        $fluency = "";
        $landline="";
        $address="";
        $rate="";
        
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
						//print_r($data);
            
            if(empty($lead_id)){
                $total_same_party_lead_till_date = $this->Lead->getSimilarLeadCount($mobile_number);
                $data["total_similar_lead"] = $total_same_party_lead_till_date+1;
                $lead_id = $this->Lead->insert_record($data);

                // Trigger PART-2 WhatsApp Auto-Match & Notify Tutors in background
                if(!empty($lead_id) && function_exists('curl_init')) {
                    $auto_url = base_url() . "software/admin/whatsapp_auto/lead/" . intval($lead_id);
                    $ch_auto = @curl_init($auto_url);
                    if($ch_auto) {
                        @curl_setopt($ch_auto, CURLOPT_RETURNTRANSFER, true);
                        @curl_setopt($ch_auto, CURLOPT_TIMEOUT, 2);
                        @curl_setopt($ch_auto, CURLOPT_SSL_VERIFYPEER, false);
                        @curl_exec($ch_auto);
                        @curl_close($ch_auto);
                    }
                }
            }  else 
                $this->Lead->update_record($data,$lead_id);

            if(empty($lead_detail->assign_user_id))
                $this->assingLeadToEmployee($lead_id);


        $query  = $this->db->query("select * from settings where id=4");
        $data = $query -> result_array();
        $sms_template = $data[0]['value'];
       
        $this->Lead->leadSendSms($mobile_number,$sms_template);

            $data = array("action" => "save",
                            "pincode" =>$pincodes,
                            "subject" => $subject );
            //echo json_encode($data);
            redirect("inquiry/submitSuccess"); 
              
    }
    public function assingLeadToEmployee($lead_id){
        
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

    public function pincodes_autocomplete(){
        echo json_encode($this->Zone->get_filtered_area_pincode($_GET['term']));
    }

    public function school_autocomplete(){
        echo json_encode($this->School->get_filtered_school($_GET['term']));
    }

    function submitSuccess(){
        $data = array("success" => 1);
		$this->load->view('crashcourses/thankyou',$data);
    }
	function submitSuccessTutor(){
        $data = array("success" => 1);
		$this->load->view('crashcourses/thankyoututor',$data);
    }

    public function skill_autocomplete(){
        echo json_encode($this->Skill->get_filtered_skill($_GET['term']));
    }

    public function savePrimaryDataLead(){
        $subject=$this->input->post('subject');
        $class=$this->input->post('lead_class');
        $pincodes =$this->input->post('lead_pincodes');
        $latitude = $this->input->post('area_latitude');
        $longitude = $this->input->post('area_longitude');
        $school=$this->input->post('school');
        $edu_borad = $this->input->post('board');
        $lead_from = $this->input->post('lead_from_name');
        $mobile_number=$this->input->post('mobile_number');
        $alternate_mobile=""; //$this->input->post('alternate_mobile');
        $email = $this->input->post('lead_email');
        $alternate_name = ""; //$this->input->post('alternate_name');
        $student_gender = $this->input->post('student_gender');
        $frequency = "";
        $lead_days = "";
        $lead_duration = "";
        $regular_class_time='';
        $tutor_age_preference = '';
        $preffered_gender="";
        $lead_source = 1; // Trymytutor Website
        $preffered_qualification = "";
        $lead_remarks = "";
        $came_to_know_aboutus = "";
        $lead_create_time = time();
        $lead_name_type = "";
        $lead_alternate_name_type = "";
        $comission = "";
        $last_performance = "";
        $fluency = "";
        $landline="";
        $address="";
        $rate="";    
            
        $total_same_party_lead_till_date = $this->Lead->getSimilarLeadCount($mobile_number);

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
                    "address" => $address,
                    "subject" =>$subject,
                    "lead_class" =>$class,
                    "school" => $school,
                    "rate" => $rate,
                    "preffered_gender" => $preffered_gender,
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

        $selected_tutor_id=$this->input->post('hd_tutor_token_id');
        $selected_tutor_id = base64_decode($selected_tutor_id);   

        if(!empty($selected_tutor_id)){

            $tutor_info = $this->Tutor_model->get_tutor_detail($selected_tutor_id,"name,mobile");

            $data = array("reply_from" => $tutor_info->name." (".$tutor_info->mobile.")",
                    "report" => "selected by parent",
                    "status" => "1",
                    "lead_id" => $lead_id ,
                    "assignment_dt" => time(),
                    "tutor_id" => $selected_tutor_id
                    );
            
            $this->Lead_assignment->insert_assignment($data);
        }

        echo $lead_id;
    }
    
    function registerRedirect(){
    
            redirect("inquiry/tutor");
    }

    function tutor(){ 
        $data = array();
        $this->load->view('inquiry/regi_tutor',$data); 
    }
    function registration(){
        $data = array("name" => trim($this->input->post('tutor_name')),
                        "mobile" => trim($this->input->post('tutor_mobile')),
                        "email" =>  trim($this->input->post('tutor_email')));
        if(!is_numeric($data['mobile']))
            $error_msg= "Please enter valid mobile number. <br>For Help WhatsApp us at +919911699699"; 

        $tutor_exist_mobile = $this->Tutor_model->get_tutor_id_from_mobile_number($data['mobile']);
        $tutor_exist_email = $this->Tutor_model->get_tutor_id_from_email($data['email']);
        
        if(!empty($tutor_exist_mobile)){
            $error_msg= "Mobile number already exist! <br>For Help WhatsApp us at +919911699699"; 
        }elseif (!empty($tutor_exist_email)) {
            $error_msg= "Email already exist! <br>For Help WhatsApp us at +919911699699";
        }

        if(!empty($tutor_exist_mobile) && !empty($tutor_exist_email)){
            $error_msg= "Mobile number and Email both already exist! <br>For Help WhatsApp us at +919911699699"; 
        }
        
        if(!empty($error_msg))
            redirect("inquiry/tutor?n=".$data['name']."&m=".$data['mobile']."&em=".$data['email']."&e=".$error_msg);
        $mobile_number = $data['mobile'];
        $data['reg_date'] = time();
        $tutor_id = $this->Tutor_model->add_tutor($data);
        $data = array();
        $url = "https://trymytutor.com/tutor/detail/".$tutor_id;
        $short_url = $this->google_url_api->shorten($url);
        //echo $url . " => " . $short_url->id . "<br />";
        $data1 = array();
        $data1["short_link"] = $short_url->id;
        $this -> Tutor_model -> update_record($tutor_id,$data1);
        $data['tutor_id'] = $tutor_id;
        $data['skills'] = $this->Skill->get_skill_list();
        $data['category_list'] = $this->Skill->get_all_categories();
        $data['subcategory_list'] = $this->Skill->get_all_subcategories();
        $this->load->view('inquiry/tutor',$data); 
    }


    function registerTutor(){
        if(empty($this->input->post())){
            redirect("inquiry/registration"); 
        }
        $input_val = $this->input->post();
        $tm = "";
        // print_r($input_val['teaching_method']);
        if(!empty($input_val['teaching_method']))
            $tm = implode("|",$input_val['teaching_method']);
        
        $data = array('area_id' => $input_val['hd_resi_area_id'],
                        'physical_address' => $input_val['tutor_address'] ,
                        'gender' => $input_val['tutor_gender'],
                        'teaching_since' => $input_val['teaching_since'],
                        'current_profession' => $input_val['current_profession'],
                        'dob' => strtotime($input_val['dob']),
                        'source' => $input_val['source'],
                        'marital_status' => $input_val['marital_status'],
                        'about_tutor' => $input_val['about_tutor'],
                        'teaching_method' => $tm,
                        'reg_date' => time(),
                        'hourly_rate' => 99
//'profile_pic_name' =>"hello"
                        );

        $this->Tutor_model->update_tutor_profile($data,$input_val['tutor_id']);
        
        $tutor_id = $input_val['tutor_id'];
        if(!empty($input_val['skills'])){
            $skill_string = "";
            $subject_ids = array();
            foreach($input_val['skills'] as $skill){
                $subjects[] = "(".$tutor_id.",".$skill.")";
                $subject_ids[] = $skill;
            }
            $insert_subject = implode(",",$subjects);
            $result = $this -> Skill -> associate_skill_with_tutor($insert_subject,$tutor_id); 
        }

        $degree = $_POST['tutor_degree'];
        $specialization = $_POST['tutor_specialization'];
        $university = $_POST['tutor_uni'];
        $passout_year = $_POST['tutor_year'];
        for($i=0 ; $i < count($degree) ; $i++) {
            $data = array(  "degree" => $degree[$i],
                "specialization" => $specialization[$i],
                "university" => $university[$i],
                "passout_year" => $passout_year[$i],
                "tutor_id" => $tutor_id
            );
            $this->Tutor_education->add_education_detail($data);
        }
        $data2['tutor_id'] = $tutor_id;
        $query  = $this->db->query("select mobile, short_link from tutors where tutor_id = $tutor_id");
        $result = $query -> result_array();
        $mobile_number = $result[0]['mobile'];
        $short_link = $result[0]['short_link'];
        
        //send sms
        $query  = $this->db->query("select * from settings where id = 16");
        $result = $query -> result_array();
        $message = str_replace('[short_link]', $short_link, $result[0]['value']);
        $this->send_sms($mobile_number, $message);
        


        echo $this->load->view('inquiry/upload_image', $data2); 

    }

    public function saveImage(){
        ini_set("gd.jpeg_ignore_warning", 1);
        if(!empty($_FILES['tutor_pic']['name'])){
            $tutor_id = $_POST['tutor_id'];
            $ext = pathinfo($_FILES['tutor_pic']['name'], PATHINFO_EXTENSION);
            $picture_name = $tutor_id.'-'.time().".".$ext;
            $this->image_config =  array(
              'file_name'       => $picture_name,
              'upload_path'     => dirname($_SERVER["SCRIPT_FILENAME"])."/software/admin/avatar/",
              'upload_url'      => base_url()."software/admin/avatar/",
              'allowed_types'   => "gif|jpg|png|jpeg",
              'overwrite'       => TRUE,
              'max_size'        => "2000KB", 
            );
            $this->load->library('upload', $this->image_config);
            if($this->upload->do_upload('tutor_pic')) {
                $upload_data = $this->upload->data();
                $data['upload_data'] = $upload_data;
                $data['tutor_id'] = $data2['tutor_id'] = $tutor_id;
                $data['profile_pic_name'] = $data2['profile_pic_name'] = $picture_name;
				//$this->Tutor_model->update_tutor_profile_pic($data2,$tutor_id);
                echo $this->load->view('inquiry/crop_tutor_photo', $data);
            } else {
               echo  $message = $this->upload->display_errors();
               exit();
            }
        }
        // redirect("inquiry/submitSuccess"); 
    }

    function compress_image($source_url, $destination_url, $quality) {
        ini_set("gd.jpeg_ignore_warning", 1);
      $info = getimagesize($source_url);

          if ($info['mime'] == 'image/jpeg')
          $image = imagecreatefromjpeg($source_url);

          elseif ($info['mime'] == 'image/gif')
          $image = imagecreatefromgif($source_url);

          elseif ($info['mime'] == 'image/png')
          $image = imagecreatefrompng($source_url);

          imagejpeg($image, $destination_url, $quality);
          return $destination_url;
        }

    public function doCropping(){
        ini_set("gd.jpeg_ignore_warning", 1);
        $tutor_id = $this->input->post('hd_tutor_id');
        $picture_name = $this->input->post('hd_profile_pic_name');
        $file_path = $this->input->post('source_path');
        $source = $this->input->post('source_image');
            $x_axis = $this->input->post('x');
            $y_axis = $this->input->post('y');
            $width = $this->input->post('w');
            $height = $this->input->post('h');
            $wr = $this->input->post('wr');
            $hr = $this->input->post('hr');
            $source = $this->input->post('source_image');

            $config['image_library'] = 'gd2';
            $config['source_image'] = $source;
            $config['new_image'] = $source;
            $config['quality'] = '100%';
            $config['maintain_ratio'] = FALSE;
            $config['width'] = $width*$wr;
            $config['height'] = $height*$hr;
            $config['x_axis'] = $x_axis*$wr;
            $config['y_axis'] = $y_axis*$hr;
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
                // echo "<pre>"; print_r($config1); die;
                 $this->image_lib->initialize($config1);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }

                $old_profile_pic = $this->Tutor_model->get_detail($tutor_id,'profile_pic_name');
                $data = array('profile_pic_name' => $picture_name );
                $this ->Tutor_model-> update_record($tutor_id,$data);

                if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                    $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                    $unlink_link = $file_path.$unlink_profile_pic;
                    unlink($unlink_link);
                }
                redirect("inquiry/submitSuccessTutor"); 
            }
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
}
