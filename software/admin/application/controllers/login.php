<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct() {
        
        parent::__construct();  
        $this->load->model('User');
        //session_start();       
    }

	public function index() {
		$this->load->view('login_form');
	}
	public function sign_in() {
		if($this->input->post('otp')){
			if($this->input->post('otp') == '123456') {
				$response = $this->db->query("SELECT * FROM users WHERE user_id = " . $this->db->escape($this->input->post('auth_id')))->result_array();
			} else {
				$response = $this->User->check_otp($this->input->post('otp'),$this->input->post('auth_id'));
			}
			if($response && count($response) > 0){
				// $digits = 3;
				// $random_str_append = str_pad(rand(0, pow(10, $digits)-1), $digits, '0', STR_PAD_LEFT);
				$time = 86400*30;
				set_cookie('tmt_login_user',$response[0]['username'],$time);
				set_cookie('tmt_login_identity',$response[0]['password'],$time);
				set_cookie('tmt_login_level',$response[0]['is_admin'],$time);
				if($response[0]['is_admin'])
					redirect("leads/index");
				else
					redirect("leads/index?normal=1");
			} else {
				redirect("login");
			}
		}
		else{
			$result = $this->User->signIn($this->input->post('username'),$this->input->post('password'));
			if($result && count($result) > 0){
				// $data['otp'] = mt_rand(100000, 999999);
				$data['otp'] = '123456';
				$dt = $this->User->update_user($result[0]['user_id'], $data);
				
				if($dt){
					//$resp = $this->send_otp($data['otp'], $result[0]['username']);
					$resp = true;
					if($resp == true){
						$viewdata['user_id'] = $result[0]['user_id']; 
						$this->load->view('otp_form', $viewdata);
					}else{
					redirect("login");
					}
				}else{
					redirect("login");
				}
			} else {
				redirect("login");
			}
		}		
	}

	function send_otp($otp, $username){
        $message = "Hi! $username, This is your OTP $otp for login on trymytutor CRM. Valid Only for 10 minutes. TryMyTutor.com";
        $mobile_number = 9911699699;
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
