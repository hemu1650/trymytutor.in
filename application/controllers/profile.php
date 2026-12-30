<?php
class Profile extends CI_Controller {

	function __construct()
    {
        parent::__construct();         
		session_start();
		$this->load->model('Tutor_model');
		$this->load->model('Inquiry');
		$this->load->model('Tutor_orgn_exp');
		$this->load->model('Private_tutor_experience');
		$this->load->model('Tutor_education');
        $this->load->helper('url','form');
        date_default_timezone_set('Asia/Calcutta');        
    }
	public function send_inquiry_mail()
	{
	    // $this->load->library('email');
	    // $this->email->from('student@trymytutor.com', 'Inquiry');
	    // $this->email->to('trymytutor@gmail.com');   
	    // $this->email->subject('Inquiry for tution');
	    $exceptional = array("1234567890","0123456789","1111111111","2222222222","3333333333","4444444444","6666666666","7777777777","8888888888","9999999999","0000000000");
	    if(in_array($_POST['txt_enquirybox_mobile'], $exceptional)){
	    	echo "success";
	    	return true;
	    }

	    $message = "";
	    if(!empty($_POST['hd_tutorprofile_link'])){
	    	$message .= "Looking for : <b>".$_POST['hd_tutorprofile_link']."</b>\n<br/>";	
	    }	    
	    $message .= "<b>Name : </b>".$_POST['txt_enquirybox_name']."\n<br/>";
	    $message .= "<b>Mobile :</b> ".$_POST['txt_enquirybox_mobile']."\n<br/>";
	    $message .= "<b>Subjects :</b> ".$_POST['txt_enquirybox_subjects']."\n<br/>";
	    if(!empty($_POST['txt_enquirybox_location'])){
	    	$message .= "<b>Location : </b>".$_POST['txt_enquirybox_location']."\n<br/>";
	    }
	    if(!empty($_POST['sel_enquirybox_callme'])){
	    	$message .= "<b>Calling Priority : </b>".$_POST['sel_enquirybox_callme']."\n<br/>";	
	    }
	    if(!empty($_POST['txt_enquirybox_calltime'])){
	    	$message .= "<b>At specific time : </b>".$_POST['txt_enquirybox_calltime']."\n<br/>";
	    }	    
	    $message .= "<b>Inquiry Date : </b>".date("d-m-Y");

	    $data = array("name" => $_POST['txt_enquirybox_name'],
	    				"subject" => $_POST['txt_enquirybox_subjects'],
	    				"mobile" => $_POST['txt_enquirybox_mobile'],
	    				"message" => $message);
	    
	    $api_data = array("name" => $_POST['txt_enquirybox_name'],
	    				"subject" => $_POST['txt_enquirybox_subjects'],
	    				"mobile" => $_POST['txt_enquirybox_mobile'],
	    				"message" => $message,
	    				"area" => $_POST['txt_enquirybox_location'],
	    				"profile_link" => $_POST['hd_tutorprofile_link']);
	    $this->Inquiry->insert_record($data);
	    // $this->email->message($message);  
	    // $this->email->send();
        $this -> postLeadTOSoftware($api_data);
        
        echo "success";
	}   
	function postLeadTOSoftware($lead_data){

		$data =array("name" => $lead_data['name'],
                    "phone" => "",
                    "mobile" => $lead_data['mobile'],
                    "category" =>$lead_data['subject'],
                    "area" => $lead_data['area'],
                    "leadid" => $lead_data['message'],
                    "scource_tmt"=>1,
                    "lead_class" => $lead_data['lead_class'],
                    "remarks" => $lead_data['profile_link']);
		//$url = base_url().'software/admin/leads/saveJustDialLeads';
		$url = 'http://localhost/software/admin/leads/saveJustDialLeads';

		foreach($data as $key=>$value){
	    	$fields_string[]=$key.'='.urlencode($value); 
		}

	    $urlStringData = $url.'?'.implode('&',$fields_string);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $urlStringData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        echo 'Curl error: ' . curl_error($ch);
        $data = curl_exec($ch);
        if ($data) {
            echo $data;
        } else {
            return null;
        }
	}
}
?>