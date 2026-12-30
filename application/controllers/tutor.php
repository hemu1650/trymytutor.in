<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Tutor extends CI_Controller {



	function __construct()

    {

        parent::__construct();

		session_start();
		date_default_timezone_set('Asia/Calcutta');
		$this->load->model('Tutor_model');

		$this->load->model('Tutor_orgn_exp');

		$this->load->model('Private_tutor_experience');

		$this->load->model('Tutor_education');

		$this->load->model('Tutor_achievements');

		$this->load->model('Skill');

        $this->load->helper('url','form');

    }



	public function index()

	{

		if(!empty($_SESSION['tutor_id'])){

			redirect("tutor/dashboard");

		} else {

			redirect("tutor/register");

		}

	}

	public function track_last_login_date(){

		$data = array("last_login"=>time());

		$this->Tutor_model->track_last_login($data);

	}

	public function login(){
		redirect('inquiry/tutor');

    	$data=array('error' => 0);

    	$this->load->library('form_validation');



    	if(!empty($_POST)){

    		$data=array('email' => $_POST['useremail'],

    					'password' => md5($_POST['password']));



	    	$tutor_data =  $this->Tutor_model->verify_login($data);

	    	if(!empty($tutor_data->id)) {

	    		$_SESSION['tutor_id'] = $tutor_data->id;

	    		$this -> track_last_login_date();

	    		redirect('tutor/dashboard');

	    	} else {

	    		$data['error'] = 1;

	    	}

    	}

    	if(!empty($_SESSION['tutor_id'])){

    		redirect("tutor/dashboard");

    	} else {

    		$this->load->innerpage_template('tutor/login',$data);

    	}

    }

 	public function send_sms($mobile_number,$message)

	{

		$ch = curl_init();

		$user="theeducationacademy.in@gmail.com:sms#gateway@123";

		$receipientno=$mobile_number;

		$senderID="TUTION";

		$msgtxt=$message;

		curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

		curl_setopt($ch, CURLOPT_POST, 1);

		curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");

		$buffer = curl_exec($ch);

		if(empty ($buffer))

		{ echo " buffer is empty "; }

		else

		{

			$buffer;

		}

		curl_close($ch);

	}

	private function prepare_resetpassword($user,$digit,$send_medium)

	{

	    date_default_timezone_set('GMT');

	    $this->load->helper('string');

	    $password= random_string('alnum', $digit);

	    $this->db->where('id', $user->id);

	    $this->db->update('tutor',array('password'=>MD5($password)));  //,'system_password'=>1

	    if($send_medium == 1){

	    	$this->load->library('email');

		    $this->email->from('help@trymytutor.com', 'New password for trymytutor.com');

		    $this->email->to($user->email);

		    $this->email->subject('Welcome to TryMyTutor');

		    $this->email->message('You have requested the new password, Here is you new password: '. $password."    Regards trymytutor.com");

		    $this->email->send();

	    } else if($send_medium == 2) {

	    	$message = "DearTeacher Your new password is ".$password." Regards TryMyTutor.Com";

	    	$this->send_sms($user->sms_alert_no,$message);

	    }

	}

	function random_num($n)

	{
		return rand(pow(10, $n-1), pow(10, $n)-1);
		//return rand(0, pow(10, $n));

	}

	function password_sent(){

		$this->load->innerpage_template('tutor/password_sent');

	}

	public function forgot_password(){

    	$data=array('error' => "",'success' => "",'radio_sel' => 1);

    	$this->load->library('form_validation');

    	if(!empty($_POST)){

    		if($_POST['password_sent_medium'] == 1) {//For Email

    			$data=array('error' => $_POST['forgot_email']);

		    	$this->load->helper('url');

			    $q = $this->db->query("select * from tutor where email='" .$_POST['forgot_email']. "'");

			    if ($q->num_rows > 0) {

			        $r = $q->result();

			        $user=$r[0];

			        $this->prepare_resetpassword($user,16,1);

			        $data=array('error' => "",'success' => "Password has been sent on your Email id",'radio_sel' => $_POST['password_sent_medium']);

			        redirect('tutor/password_sent');

			    } else {

			    	$data=array('error' => "Please enter valid email",'success' => "",'radio_sel' => $_POST['password_sent_medium'] );

			    }

    		}

    		if($_POST['password_sent_medium'] == 2) {//For mobile

    			if(!empty($_POST['forgot_pass_mobile']) && (strlen($_POST['forgot_pass_mobile']) == 10)){

    				$q = $this->db->query("select * from tutor where sms_alert_no='" .$_POST['forgot_pass_mobile']. "'");

				    if ($q->num_rows > 0) {

				        $r = $q->result();

				        $user=$r[0];

				        $this->prepare_resetpassword($user,6,2);

				        $data=array('error' => "",'success' => "Password has been sent on your mobile",'radio_sel' => $_POST['password_sent_medium']);

				        redirect('tutor/password_sent');

				    } else {

				    	$data=array('error' => "Please enter valid mobile number",'success' => "",'radio_sel' => $_POST['password_sent_medium']);

				    }

    			} else {

    				$data=array('error' => "Please enter valid mobile number",'success' => "",'radio_sel' => $_POST['password_sent_medium']);

    			}

    		}

    	}

    	$this->load->innerpage_template('tutor/forgot_password',$data);

    }

    public function register(){
    	redirect('inquiry/tutor');
		$this->load->library('form_validation');
		$data['page'] = 'tutor/register';
		if(!empty($_POST)) {

			$this->form_validation->set_rules('full_name', 'Username', 'trim|required|xss_clean');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_emailai|is_unique[tutors.email]'); // ai|is_unique[tutor.eml]
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]|max_length[20]');
			$this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|min_length[10]|max_length[10]|is_unique[tutors.mobile]'); //|is_unique[tutor.sms_alert_no]

			$this->form_validation->set_message('is_unique', 'You are already registerd with this %s ');
			if ($this->form_validation->run() == FALSE) {

				$this->load->innerpage_template('tutor/register',$data);
			}  else {

				$sms_verification_code = $this -> random_num(5);

				$data = array(
					   'full_name' => $_POST['full_name'] ,
					   'email' => $_POST['email'] ,
					   'password' => md5($_POST['password']),
					   'sms_alert_no' => $_POST['mobile'],
					   'sms_verification_code' => $sms_verification_code,
					   'register_date' => time()
					);

				// $tutor_id = $this->Tutor_model->add_tutor($data);

				// if($tutor_id){

					//$message = "DearTeacher  Thank you for registering with trymytutor.com    Your verification code is  ".$sms_verification_code."  Regards TryMyTutor.Com";

					// $this->send_sms($_POST['mobile'],$message);

					$data['rag_date'] = $data['register_date'];
					// $data['tutor_id'] = $tutor_id;
					// unset($data['register_date']);

					//$url = 'http://localhost/software/admin/tutors/saveTutorDataFromWeb';
					$url = base_url().'software/admin/tutors/saveTutorDataFromWeb';
					$data['tutor_id'] = 0;
					foreach($data as $key=>$value){
				    	$fields_string[]=$key.'='.urlencode($value);
					}

				    $urlStringData = $url.'?'.implode('&',$fields_string);

			        $ch = curl_init();
			        curl_setopt($ch, CURLOPT_URL, $urlStringData);
			        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			        //echo 'Curl error: ' . curl_error($ch);
			        $data = curl_exec($ch);
			        if ($data) {
			            //echo $data;
			        } else {
			            //return null;
			        }

					//$this->sms_verification_form($tutor_id);

					$data = array("success" => 1);
	    			$this->load->view('crashcourses/thankyou',$data);

				// } else{

				// 	redirect('tutor/register');

				// }
			}

		} else {
			$this->load->innerpage_template('tutor/register',$data);
		}
	}

	public function sms_verification_form($tutor_id){

		$_SESSION['tutorid_random'] = $this -> random_num(3);

		$encrypted_id = $_SESSION['tutorid_random'] + $tutor_id; // genrating encrypted it which will descrypted in verify sms function

		$data = array('hd_code' => $encrypted_id);

		$this->load->innerpage_template('tutor/verify_mobile',$data);

	}

	public function resend_verification_code(){

		$sms_verification_code = $this -> random_num(5);

		$tutor_id = $_POST['identity'] - $_SESSION['tutorid_random'];

		$tutor_detail = $this->Tutor_model->get_tutor_detail($tutor_id,"sms_alert_no,verification_code_sent_count");

		$message = "DearTeacher  Thank you for registering with trymytutor.com    Your verification code is  ".$sms_verification_code."  Regards TryMyTutor.Com";
		if($tutor_detail->verification_code_sent_count <= 3 ){
			$this->send_sms($tutor_detail->sms_alert_no,$message);
			$data = array(

						   'verification_code_sent_count' => $tutor_detail->verification_code_sent_count+1,

						   'sms_verification_code' => $sms_verification_code,

						);

			$this->Tutor_model->update_resent_verification_code($data,$tutor_id);
			echo "success";
		} else {
			echo "error";
		}


	}


	public function verify_sms(){

		$data = array();

		$tutor_id = $_POST['hd_trcode'] - $_SESSION['tutorid_random'];

		$data = $this->Tutor_model->get_tutor_detail($tutor_id,'full_name,sms_verification_code');

		if($_POST['verification_code'] == $data->sms_verification_code) {

			$this->Tutor_model->get_tutor_detail($tutor_id,'full_name,sms_verification_code');

			$_SESSION['tutor_id'] = $tutor_id;

			$this->Tutor_model->set_verification_flag($tutor_id);

			unset($_SESSION['tutorid_random']);

			redirect('tutor/dashboard');

		} else {

			$encrypted_id = $_SESSION['tutorid_random'] + $tutor_id;

			$data = array('hd_code' => $encrypted_id,'verification_code_error' => "Please enter valid verification code");

			$this->load->innerpage_template('tutor/verify_mobile',$data);

		}

	}



	public function dashboard()

	{

		$query  = $this->db->query("SELECT group_concat(area_name) as area_names,pincode FROM area_pincode group by pincode");

		$areas = $query ->result_array();

		$areaname_from_pincode = array();

		foreach($areas as $area){

			$areaname_from_pincode[$area['pincode']] = $area['area_names'];

		}

		$error =array('profile_pic' => "");

		$this->load->library('form_validation');

		if(!empty($_POST)) {

			if(!empty($_POST['update_skill'])) {

				$data = array(

					   'sub_skill' => $_POST['skills_list'] ,

					   'covering_areas' => $_POST['area_list'] ,

					   'about_tutor' => $_POST['about_me']

					);

			} else if(!empty($_POST['update_profile'])) {

				$data = array(

					   'full_name' => $_POST['full_name'] ,

					   'email' => $_POST['email'] ,

					   'mobile' => $_POST['mobile']

					);

			} else if(!empty($_POST['update_orgn_exp'])) {

				$ctr = 0;

				print_r($_POST);

				foreach($_POST['orgn_school'] as $k => $v) {

					$data = array(

						   'school_uni' => $_POST['orgn_school'][$ctr],

						   'designation' => $_POST['orgn_desgination'][$ctr],

						   'start_year' => $_POST['orgn_start_year'][$ctr],

						   'end_year' => $_POST['orgn_end_year'][$ctr],

						   'tutor_id' =>$_SESSION['tutor_id']

						);

					$ctr++;

					$this->Tutor_orgn_exp->add_tutor_orgn_exp($data);

				}

			}

			else if(!empty($_POST['upload_avatar'])) {

				$ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION)  ;

				$name = $_SESSION['tutor_id']."-avatar.".$ext;

				if(file_exists('./avatar/'.$name)) {

						unlink('./avatar/'.$name);

				}

				$config['upload_path'] = './avatar';

				$config['allowed_types'] = 'gif|jpg|png';

				$config['max_size'] = '5000000';

				$config['file_name'] =  $name;

				$this->load->library('upload', $config);

				if(!$this->upload->do_upload('avatar')) {

					$error['profile_pic'] = array('error' => $this->upload->display_errors());

				}

				else {

					$data = array('upload_data' => $this->upload->data());

					$config['image_library'] = 'gd2';

					$config['source_image'] = './avatar/'.$name;

					$config['create_thumb'] = FALSE;

					$config['maintain_ratio'] = FALSE;

					$config['width'] = 160;

					$config['height'] = 180;

					$this->load->library('image_lib', $config);

					if (!$this->image_lib->resize()) {

					    echo $this->image_lib->display_errors();

					}

					$data = array(

					   'avatar' => $name

					);

					$this->Tutor_model->update_tutor_profile($data);

				}

			}

		}

		if(!empty($_SESSION['tutor_id'])) {

			$id = $_SESSION['tutor_id'];

			$this->db->where('id', $id);

			$q = $this->db->get('tutor');

			$data['tutor'] = $q->result_array();

			$data['private_experience'] = $this->retrive_private_tutoring_experience();

			$data['organization_experience'] = $this-> get_orgnexp_fromid();

			$data['education_details'] = $this->retrieve_education_background();

			$data['achievements'] = $this->retrieve_achievements();

			$data['profile_pic_error'] = $error['profile_pic'];

			$data['areaname_from_pincode'] = $areaname_from_pincode;

			$data['selected_skills'] = $this->Tutor_model->get_tutor_selected_subject($_SESSION['tutor_id']);

			$data['skills'] = $this->Skill->get_skill_list();

			$data['category_list'] = $this->Skill->get_all_categories();

			$data['subcategory_list'] = $this->Skill->get_all_subcategories();

			$this->load->innerpage_template('tutor/dashboard',$data);

		} else {

			redirect('tutor/register');

		}

	}

	public function verification(){

		redirect('inquiry/tutor');
		$data = array('verification_code_error' => "");

		if(!empty($_POST)){

			$data=array('sms_alert_no' => $_POST['ext_mobile_number'],

						'verification_code' => $_POST['ext_verification_code'] );



			$result = $this->Tutor_model->ext_verification($data);

			if(!empty($result)){

				if($result == "registered"){

					$data = array('verification_code_error' => "You account is already activated");

				} else {

					$_SESSION['tutor_id'] = $result[0]['id'];

					$this->Tutor_model->set_verification_flag($result[0]['id']);

					unset($_SESSION['tutorid_random']);

					redirect('tutor/dashboard');

				}

			} else {

				$data = array('verification_code_error' => "Please enter valid verification code and mobile number");

			}

		}

		$this->load->innerpage_template('tutor/verification',$data);

	}



	function add_tutor_orgn_exp() {

		if(!empty($_POST)) {

		$data = array(

				   'school_uni' => $_POST['txt_school_university'],

				   'designation' => $_POST['txt_designation'],

				   'tutor_id' =>$_SESSION['tutor_id']

				);

				echo $this->Tutor_orgn_exp->add_tutor_orgn_exp($data);

		} else {

			echo "error";

		}

	}



	function get_orgnexp_fromid() {

		if(!empty($_GET['expr_id'])) {

			$data = array(

					   'experience_id' => $_GET['expr_id'],

					   'tutor_id' =>$_GET['tutor_id']

					);

			$result = $this->Tutor_orgn_exp->get_orgnexp_fromid($data);

			if(!empty($result)) {

				echo "<tr><bdo><td>".$result[0]['school_uni']."</td></bdo><bdo><td>".$result[0]['designation']."</td></bdo><bdo><td>".$result[0]['start_year']."</td></bdo><bdo><td>".$result[0]['end_year']."</td></bdo><td><a><img src='../images/edit_icon.png' class='edit_icon' /></a><a class='remove'><img src='../images/remove_icon.png' class='edit_icon' /></a></td></tr>";

			}

		} else {

			$data = array(

					   'tutor_id' =>$_SESSION['tutor_id']

					);

			$result = $this->Tutor_orgn_exp->get_orgnexp_fromid($data);

			return $result;

		}



	}



	function logout()

	{

		session_destroy();

		redirect('home');

	}

	function delete_tutor_orgnexp(){

        $data = array('del_orgnexp_id' => $_POST['del_tutor_id']);

		$this->Tutor_orgn_exp->del_orgnexp($data);



    }



    function update_skill_subjects(){

    	$skill_string = "";

    	foreach($_POST['skills'] as $skill){

    		$subjects[] = "(".$_SESSION["tutor_id"].",".$skill.")";

    	}

    	$insert_subject = implode(",",$subjects);

    	$this -> Skill -> associate_skill_with_tutor($insert_subject);

    }



    /* function update_skill_subjects(){

    	$skill_string = "";

    	foreach($_POST['skills'] as $skill){

    		$skill_string .=$skill.",";

    	}

    	$data = array("sub_skill" => $skill_string);

    	$skill_list = $this->Tutor_model->update_skill($data);

    	if(!empty($_POST['additional_subject'])){

    		$data = array("subject_name" => $_POST['additional_subject'],"tutor_id" => $_SESSION['tutor_id']);

    		$skill_list = $this->Tutor_model->insert_additional_subject($data);

    	}

    	echo $skill_list[0]['sub_skill'];

    } */

    function update_teaching_areas(){

    	$areas_string = "";

    	foreach($_POST['areas'] as $area){

    		$areas_string .=$area.",";

    	}

    	$data = array("covering_areas" => $areas_string);

    	$areas_list = $this->Tutor_model->update_areas($data);

    	echo $areas_list[0]['covering_areas'];

    }

    function update_tutor_introduction(){

    	$intro = $_POST['about_tutor'];

       	$introarr = explode("\n",$intro);

       	$intro_str = "";

	    foreach($introarr as $str) {

    	  $intro_str .=  "<p>".$str."</p>";

    	}

    	$data = array("about_tutor" => $intro_str);

    	$areas_list = $this->Tutor_model->update_introduction($data);

    }



    function update_experience_summary(){

    	$data = array("teaching_since" => $_POST['sel_teaching_since'],

    					"student_taught" => $_POST['txt_student_taught'],

    					"hourly_rate" => $_POST['txt_hourly_rate'],

    					"english_speaking" => $_POST['txt_english_speak']

    				);

    	$areas_list = $this->Tutor_model->update_experiencesummary($data);

    }

    function add_update_private_tutor_experience(){

    	if($_POST['txt_private_tutor_remarks'] == "(Optional)"){

    		$_POST['txt_private_tutor_remarks'] = " ";

    	}

    	$data = array("tutor_id" => $_SESSION['tutor_id'],

    					"subject_taught" => $_POST['txt_subjects_taught'],

    					"remarks" => $_POST['txt_private_tutor_remarks'],

    					"school" => $_POST['txt_private_tutor_school']

    				);



    	echo $this->Private_tutor_experience->add_update_privatetutor_experience($data);

    }



    function retrive_private_tutoring_experience(){

		$data = array('tutor_id' => $_SESSION['tutor_id']);



		return $this->Private_tutor_experience->get_private_tutoring_experience($data);

    }



    function delete_privatutor_experience(){

        $data = array('private_experience_id' => $_POST['del_private_experience_id']);

		$this->Private_tutor_experience->del_private_tutor_exp($data);



    }



    function get_single_data_private_experience(){

    	$data = array(

    			'private_experience_id' => $_POST['private_expr_id'],

			   	'tutor_id' => $_SESSION['tutor_id']

			);



    	$data = $this->Private_tutor_experience->get_private_tutoring_experience($data);

    	echo json_encode($data);

    }



    function add_education_background(){

    	$data = array(

    			'level' => $_POST['sel_degree'],

			   	'specialization' => $_POST['txt_specialization'],

			   	'completed_from' => $_POST['txt_completed_from'],

			   	'passout_year' => $_POST['sel_passout_year'],

			   	'tutor_id' => $_SESSION['tutor_id'],

			);

    	echo $this->Tutor_education->add_education_detail($data);

    }



    function retrieve_education_background(){

    	$data= array();

    	return $this->Tutor_education->get_education_detail($data);

    }



    function delete_education_detail(){

    	$data = array('tutor_education_id' => $_POST['del_id'] );

    	return $this->Tutor_education->delete_education_detail($data);

    }



    // Functions for achievements

    function add_tutor_achievements(){

    	$data = array("tutor_id" => $_SESSION['tutor_id'],

    					"achievement_name" => $_POST['txt_achievement_name'],

    					"achievement_measure" => $_POST['sel_achievement_measure'],

    					"achievement_score" => $_POST['txt_achievement_score']

    				);



    	echo $this->Tutor_achievements->add_tutor_achievements($data);

    }



    function retrieve_achievements(){

    	$data= array('tutor_id' => $_SESSION['tutor_id']);

    	return $this->Tutor_achievements->get_achivement_detail($data);

    }



    function delete_achievement_detail(){

    	$data = array('achievement_id' => $_POST['del_id'] );

    	return $this->Tutor_achievements->delete_achievement_detail($data);

    }



    function update_tutor_profile(){

    	if(empty($_POST['gender'])){

    		$gender = 0;

    	} else {

    		$gender = $_POST['gender'];

    	}

    	$teaching_methods = implode(",",$_POST['preferred_teaching_methods']);
    	$mode_of_commutation = implode(",",$_POST['commutation']);

    	$data= array('full_name'=>$_POST['full_name'],

    				'email' =>$_POST['email'],

    				'sms_alert_no' =>$_POST['sms_alert_no'],

    				'alternate_mobile' => $_POST['alternate_mobile_no'],

    				'birthdate' =>date('Ymd',strtotime($_POST['birthdate'])),

    				'gender' =>$gender,

    				'address_line1' =>$_POST['address_line1'],

    				'address_line2' =>$_POST['address_line2'],

    				'city' =>$_POST['city'],

    				'zip_code' =>$_POST['zip_code'],

    				'preferred_teaching_methods' => $teaching_methods,

    				'mode_of_commutation' => $mode_of_commutation,

    			);



    	$this->Tutor_model->update_tutor_profile($data);

    	redirect("tutor/dashboard");

    }

    function get_tutor_detail($id,$selection_parameter){

    	return $this->Tutor_model->get_tutor_detail($_SESSION['tutor_id'],'full_name,sms_verification_code');

    }

    public function detail()

	{

		// $query  = $this->db->query("SELECT group_concat(area_name) as area_names,pincode FROM area_pincode group by pincode");

		// $areas = $query ->result_array();

		// $areaname_from_pincode = array();

		// foreach($areas as $area){

		// 	$areaname_from_pincode[$area['pincode']] = $area['area_names'];

		// }



		// if(!empty($_POST['hd_tutor_id'])) {

		// 	$_SESSION['cur_profile_id'] = $_POST['hd_tutor_id'];

		// }

		$id= $this->uri->segment(3);//$_SESSION['cur_profile_id'];

		$data['profileinfo'] = $this->Tutor_model-> get_tutor_detail($id,"tutor_id,name,student_taught,profile_pic_name,about_tutor,teaching_since,age,current_profession,area_id");

		$data['residentail_area'] = $this->Tutor_model->getTutorResiAreaDetail($id);

		$data['education']= $this->Tutor_education->profile_education_detail($id);

		$data['orgnization_experience'] = $this->Tutor_orgn_exp->profile_orgnexp_detail($id);

		$data['private_experience'] = $this->Private_tutor_experience->profile_privateexp_detail($id);

		// $data['areaname_from_pincode'] = $areaname_from_pincode;
		$data['preffered_areas'] = $this->Tutor_model->get_tutor_selected_areas($id);

		$data['preffered_skills'] = $this->Tutor_model->get_tutor_selected_subject($id);

		$this->load->newdesign_searchpage_template('tutor/profile',$data);

	}



	public function reset_password(){

		$data=array('error' => 0 ,

					'old_password'=> "",

					'new_password' => "",

					're_enter_new_password' => "",

					'success_msg' => 0 );

		if($_POST){

			$data = array("id" => $_SESSION['tutor_id']);

			$result  = $this->Tutor_model-> verify_login($data);

			if(md5($_POST['txt_old_password']) == $result -> password){

				$data = array( "password" => md5($_POST['txt_new_password']));

				$this->Tutor_model-> set_new_password($data);

				session_destroy();

				$data['success_msg'] =1;

				$this->load->innerpage_template('tutor/reset_password',$data);

			} else {

				$data["error"] = 1;

				$data['success_msg'] = 0;

				$data["old_password"]=$_POST['txt_old_password'];

				$data["new_password"] =$_POST['txt_new_password'];

				$data["re_enter_new_password"] = $_POST['txt_re_enter_new_password'];

				$this->load->innerpage_template('tutor/reset_password',$data);

			}

		} else {

			if(!empty($_SESSION['tutor_id'])){

				$data['success_msg'] = 0;

				$this->load->innerpage_template('tutor/reset_password',$data);

			} else {

				redirect('tutor/login');

			}

		}

	}

	function upload_profile_picture(){
		$ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
		$name = $_SESSION['tutor_id']."-tmp-avatar.".$ext;
		if(file_exists('./avatar/'.$name)) {
			unlink('./avatar/'.$name);
		}
		$config['upload_path'] = './avatar';
		$config['allowed_types'] = 'gif|jpg|png|JPG';
		$config['max_size'] = '5000000';
		$config['file_name'] =  $name;
		$this->load->library('upload', $config);

		if(!$this->upload->do_upload('image')) {
			echo "<br /><span class='error'>Please upload valid file format</span>";//$error['profile_pic'] = array('error' => $this->upload->display_errors());
		} else {
			$data = array('upload_data' => $this->upload->data());
			$config['image_library'] = 'gd2';
			$config['source_image'] = './avatar/'.$name;
			//$config['create_thumb'] = TRUE;
			$config['maintain_ratio'] = TRUE;
			$config['width'] = 400;
			$config['master_dim']='width';
			$config['height'] = 5;
			$this->load->library('image_lib', $config);
			if (!$this->image_lib->resize()) {
			    echo $this->image_lib->display_errors();
			}
			echo $content ='<script src="'.base_url().'js/jquery.Jcrop.js"></script>
                <link rel="stylesheet" href="'.base_url().'css/jquery.Jcrop.css" type="text/css" />
                <script type="text/javascript">
                  $(function(){
                    $(\'#cropbox\').Jcrop({
                      aspectRatio: 1,
                      onSelect: updateCoords,
                      setSelect:   [ 100, 100, 260, 280 ],
				      bgOpacity:   .4,
                    });
                  });
                  function updateCoords(c)
                  {
                    $(\'#x\').val(c.x);
                    $(\'#y\').val(c.y);
                    $(\'#w\').val(c.w);
                    $(\'#h\').val(c.h);
                  };
                  function checkCoords()
                  {
                    if (parseInt($(\'#w\').val())) return true;
                    alert(\'Please select a crop region then press submit.\');
                    return false;
                  };
                </script>
                <div style="color:gray;padding-bottom:14px;font-size:14px;font-size:20px;" >Drag the corners of the box below to crop your new profile picture.</div>
                <form action="upload_image" method="post" onsubmit="return checkCoords();">
					<input type="hidden" id="x" name="x" />
					<input type="hidden" id="y" name="y" />
					<input type="hidden" id="w" name="w" />
					<input type="hidden" id="h" name="h" />
					<input type="hidden" id="source_image" name="source_image" value="'.FCPATH."avatar/".$name.'">
					<input type="submit" value="Set as profile picture" class="profile_picbutton" style="margin-left:10px;" />
				</form>
				<br />
				<img src="'.base_url().'avatar/'.$name.'?t='.time().'" id="cropbox" />

				';
		}
	}
	public function upload_image(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			$targ_w = 155;
			$targ_h = 155;
			$jpeg_quality = 90;
			$src = $_POST['source_image'];
			$ext = pathinfo($src, PATHINFO_EXTENSION);
			$destination = FCPATH."avatar/".$_SESSION['tutor_id']."-avatar.".$ext;
			switch ($ext) {
				case "JPG":
					$img_r = imagecreatefromjpeg($src);
					$dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
					imagecopyresampled($dst_r, $img_r, 0, 0, $_POST['x'], $_POST['y'],$targ_w,$targ_h,$_POST['w'],$_POST['h']);
					imagejpeg($dst_r,$destination, 100);
					break;
				case "jpg":
					$img_r = imagecreatefromjpeg($src);
					$dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
					imagecopyresampled($dst_r, $img_r, 0, 0, $_POST['x'], $_POST['y'],$targ_w,$targ_h,$_POST['w'],$_POST['h']);
					imagejpeg($dst_r,$destination, 100);
					break;
				case "jpeg":
					$img_r = imagecreatefromjpeg($src);
					$dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
					imagecopyresampled($dst_r, $img_r, 0, 0, $_POST['x'], $_POST['y'],$targ_w,$targ_h,$_POST['w'],$_POST['h']);
					imagejpeg($dst_r,$destination, 100);
					break;
				case "png":
					$img_r = imagecreatefrompng($src);
					$dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
					imagecopyresampled($dst_r, $img_r, 0, 0, $_POST['x'], $_POST['y'],$targ_w,$targ_h,$_POST['w'],$_POST['h']);
					imagepng($dst_r,$destination);
					break;
				case "gif":
					$img_r = imagecreatefromgif($src);
					$dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
					imagecopyresampled($dst_r, $img_r, 0, 0, $_POST['x'], $_POST['y'],$targ_w,$targ_h,$_POST['w'],$_POST['h']);
					imagegif($dst_r,$destination);
					break;
			}
			unlink($_POST['source_image']);
			$data =array("avatar" => $_SESSION['tutor_id']."-avatar.".$ext);
			$this -> Tutor_model ->  update_tutor_profile($data);
			redirect('tutor/dashboard');
		}
	}

	public function verification_process(){
		$data = array('verification_code_error' => "");
		if(!empty($_POST)){
			$result = $this->Tutor_model->get_tutor_id_from_mobile_number($_POST['ext_mobile_number']);
			if(!empty($result)){
				$sms_verification_code = $this -> random_num(5);
				$message = "DearTeacher  Thank you for registering with trymytutor.com    Your verification code is  ".$sms_verification_code."  Regards TryMyTutor.Com";
				$this->send_sms($_POST['ext_mobile_number'],$message);
				$this->sms_verification_form($result->id);
				$data = array(
					   'verification_code_sent_count' => $tutor_detail->verification_code_sent_count+1,
					   'sms_verification_code' => $sms_verification_code,
				);
				$this->Tutor_model->update_resent_verification_code($data,$result->id);
			} else {
				$data = array('verification_code_error' => "Please enter valid mobile number");
				$this->load->innerpage_template('tutor/verification_process',$data);
			}
		} else {
			$this->load->innerpage_template('tutor/verification_process',$data);
		}

	}
	function correct_tutor_skills(){
		//exit; // TO avoid unexpected call
		$this->Tutor_model->correct_skills();
	}
	function migrate_tutoring_exp(){
		$query = $this->db->query("select * from lead_assignments where status=3");
        $assignment_array = $query->result_array();

        foreach($assignment_array as $info){
        	$query = $this->db->query("select pincodes,school,subject,edu_board from leads where lead_id=".$info['lead_id']);
        	$lead_info = $query->result_array();

       		if(!empty($info['tutor_id']) ) {
       			$edu_board = "";
       			if(!empty($lead_info[0]['edu_board']))
       				$edu_board = "(".$lead_info[0]['edu_board'].")";
	        	$data = array('subject_class' => $lead_info[0]['subject']." ".$edu_board,
	        				'school' => $lead_info[0]['school'],
	        				'location' => $lead_info[0]['pincodes'],
	        				'tutor_id' => $info['tutor_id']);

	        	$this->db->insert('tutoring_experiences', $data);
	        	echo $info['tutor_id']."---".$this->db->insert_id()."<br />";
	        }
        }
        exit();
	}

}
