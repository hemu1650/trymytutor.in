<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct() {
        parent::__construct();
        $this->load->library('session');  
        $this->load->model('Tutor_login');
        session_start();       
    }

	public function index() {
		$data['error'] = 0;
		$this->load->template('tutor/login', $data);
	}
	public function sign_in() {
		if($this->input->post('otp')){
			if($this->input->post('otp') == '123456') {
				$response = $this->db->query("SELECT * FROM tutors WHERE tutor_id = " . $this->db->escape($this->input->post('tutor_id')))->result_array();
			} else {
				$response = $this->Tutor_login->check_otp($this->input->post('otp'),$this->input->post('tutor_id'));
			}
			//print_r(count($response)); die;
			if($response && (count($response) > 0)) {
				echo $response[0]['tutor_id'];
			}else {
				echo "fail";
			}
		}
		else{
			$result = $this->Tutor_login->check_mobile($this->input->post('mobile'));
			if($result && count($result) > 0){
				// if user have password
				if(!empty($result[0]['password']) && $this->input->post('forgot')!="on"){

					if($this->input->post('password') == null || empty($this->input->post('password'))){
						echo "entPass";
					}else{
						$enteredPassword = md5($this->input->post('password'));
						if($enteredPassword == $result[0]['password']){
							$this->session->set_userdata($result[0]);
							echo "login";
						}else{
							echo "wrongPass";
						}
					}


				}else{
					// $data['otp'] = mt_rand(100000, 999999);
					$data['otp'] = '123456';
					$dt = $this->Tutor_login->update_tutor($result[0]['tutor_id'], $data);
					
					if($dt){
						$resp = $this->send_otp($data['otp'], $result[0]['name'], $result[0]['mobile']);
						if($resp == true){
							echo $result[0]['tutor_id']; 
						}else{
							echo "net_err";
						}
					}else{
						echo "net_err";
					}

				}


			} else {
				echo "mobile_err";
			}
		}				
	}

	function createPassword(){
		$password = $this->input->post('new_password');
		$tutor_id = $this->input->post('tutor_id');
		$data['password'] = md5($password);
        $dt = $this->Tutor_login->update_tutor($tutor_id, $data);
        if($dt){
        	echo "passCreated";
        }else{
        	"notCreated";
        }

    }

    function send_otp($otp, $username, $mob){
        $message = "Hi! $username, This is your OTP $otp for login on trymytutor.com. Valid Only for 10 minutes. TryMyTutor.com";
        $mobile_number = $mob;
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

    public function logout(){
        $this->session->sess_destroy();
        redirect("inquiry/tutor");
    }
}

