<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Tutorhome extends CI_Controller {

	var $name;
	var $mobile;
	var $tutor_id;
	function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('Tutorhomemodel');
		$this->load->model('Tutor_login');
        $this->load->library('image_lib');
	}

    
    /************* Function for autocomplete ***********/
    public function skill_autocomplete(){
        echo json_encode($this->Tutorhomemodel->get_auto_skill($_GET['term']));
    }
    public function pincodes_autocomplete(){
        echo json_encode($this->Tutorhomemodel->get_auto_area_pincode($_GET['term']));
    }
    /************** Tutor Profile display function ********************/
 
    public function index(){
        //Tutor_login::checkLogin();
			$tutor_id = $this->session->userdata('tutor_id');
			if($tutor_id == '' || $tutor_id == null){
				redirect("inquiry/tutor");
				//echo "hello"; die;
			}
            $data["general_info"] = $this->Tutorhomemodel->get_tutor_detail($tutor_id);
            $data['skills'] = $this->Tutorhomemodel->get_skill_list();
            $data['category_list'] = $this->Tutorhomemodel->get_all_categories();
            $data['subcategory_list'] = $this->Tutorhomemodel->get_all_subcategories();
            $data['selected_skills'] = $this->Tutorhomemodel->get_tutor_selected_subject($tutor_id);
            $data['area_list'] = $this->Tutorhomemodel->get_pincode_zonewise();
            $data['selected_areas'] = $this->Tutorhomemodel->get_selected_areas($tutor_id);
            $data['tutoring_experience'] = $this->Tutorhomemodel->get_tutoring_experince($tutor_id);
            $data['organization_experience'] = $this->Tutorhomemodel->get_organization_experince($tutor_id);
            $data['education_details'] = $this->Tutorhomemodel->get_tutor_edu_details($tutor_id);
            $data['leads'] = $this->Tutorhomemodel->getTutorLeadRefrence($tutor_id);
            //$data['payment_collection']  = $this->Tutorhomemodel->getTutorWisePayment($tutor_id);
            $data['resi_area_detail'] = $this->Tutorhomemodel->getTutorResiAreaDetail($tutor_id);
            $query =  $this->db->query("select * from lead_assignments where status=15 and tutor_id = ".$tutor_id);
            $data['lead_payments']= $query -> result_array();

            $assignment_statics = $this->Tutorhomemodel->getLeadAssignmentStaticsForTutor($tutor_id);
            $lead_assignment_statistic = array();
            if(!empty($assignment_statics)){
                foreach ($assignment_statics as $key => $statistics) {
                    $statistics['status_list'];
                    $lead_assignment_statistic[$statistics['year']] = array_count_values(explode(",",$statistics['status_list']));
                }
            }
            $data['lead_assignment_statistics_year_wise'] = $lead_assignment_statistic;
            $this->load->view('tutor/tutorhome',$data);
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
            $data["general_info"] = $this->Tutorhomemodel->get_tutor_detail($tutor_id);
            $data['resi_area_detail'] = $this->Tutorhomemodel->getTutorResiAreaDetail($tutor_id);
            return $this->load->view('tutorhome/profile_section/general_info',$data);
        } else if($section_name == "skills"){
            $data['skills'] = $this->Tutorhomemodel->get_skill_list();
            $data['category_list'] = $this->Tutorhomemodel->get_all_categories();
            $data['subcategory_list'] = $this->Tutorhomemodel->get_all_subcategories();
            $data['selected_skills'] = $this->Tutorhomemodel->get_tutor_selected_subject($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/skill',$data);
        } else if($section_name == "areas"){
            $data['area_list'] = $this->Tutorhomemodel->get_pincode_zonewise();
            $data['selected_areas'] = $this->Tutorhomemodel->get_selected_areas($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/area',$data);
        }  else if($section_name == "personal_teaching_experience"){
            $data['tutoring_experience'] = $this->Tutorhomemodel->get_tutoring_experince($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/personal_teaching_experience',$data);
        } else if($section_name == "organization_experience"){
            $data['organization_experience'] = $this->Tutorhomemodel->get_organization_experince($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/organization_experience',$data);
        } else if($section_name == "educational_detail"){
            $data['education_details'] = $this->Tutorhomemodel->get_tutor_edu_details($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/education_detail',$data);
        } else if($section_name == "payment_collection"){
            $data['payment_collection'] = $this->Tutorhomemodel->getTutorWisePayment($tutor_id);
            $data['tutor_id'] = $tutor_id;
            return $this->load->view('tutorhome/profile_section/payment_collection',$data);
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
        //print_r($this->input->post()); die;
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
        if(!empty($_POST['membership_status'])){
            $paid_member =1;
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
                "commuting_method" => $commutation,
                "teaching_method" => $teaching_method,
                "dob" => $dob,
                "physical_address" => $this->input->post('physical_address'),
                "address_pincode" => $address_pincode,
                "area_id" => $this->input->post('hd_resi_area_id'),
                "current_profession" => $this->input->post('tutor_current_profession'),
                "alternate_mobile_2" => $this->input->post('alternate_mobile_2'),
                "marital_status" => $this->input->post('marital_status'),
                "accomodation" => $this->input->post('accomodation'),
                "reffered_by_name" => $this->input->post('reffered_by_name'),
                "reffered_by_number" => $this->input->post('reffered_by_number'),
                "age" => $this->input->post('tutor_age'),
                "available_slots" => $this->input->post('available_time_Slotes'),
                "source" => $this->input->post('source'),
                "reg_date" => time(),
                "about_tutor" => nl2br($this->input->post('txt_about_tutor')),
                "bank_acc_no" => $this->input->post('txt_bank_account_no'),
                "bank_acc_name" => $this->input->post('txt_bank_account_name'),
                "bank_ifsc_code" => $this->input->post('txt_bank_ifsc_code'));

		if($this->input->post('hd_tutor_id')){
            unset($data['reg_date']);
            $this->Tutorhomemodel->update_tutor_profile($data,$this->input->post('hd_tutor_id'));
            echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"general_info");
		}
            
	}
	function update_skills(){
    	$skill_string = "";
    	foreach($_POST['skills'] as $skill){
    		$subjects[] = "(".$this->input->post('hd_tutor_id').",".$skill.")";
    	}
    	$insert_subject = implode(",",$subjects);
    	$result = $this ->Tutorhomemodel-> associate_skill_with_tutor($insert_subject,$this->input->post('hd_tutor_id'));
    	if($result) {
            echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"skills");
    	}
    }

    function update_areas(){
    	$this->Tutorhomemodel->delete_tutor_areas($this->input->post('hd_tutor_id'));
    	foreach ($_POST['area_ids'] as $key => $value) {
	    		$data[] =  array('tutor_id' =>$this->input->post('hd_tutor_id') ,
					      	'area_id' => $value
				   		);
    		}
    	$result = $this->Tutorhomemodel->update_tutor_areas($data);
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
            echo $this->load->view('tutorhome/tutoring_experience/add',$data);
        else
    	   echo $this->load->view('tutorhome/tutoring_experience/manage',$data);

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
    		$this->Tutorhomemodel->update_experience($teaching_experience_id,$data);
    	} else {
    		$this->Tutorhomemodel->add_experience($data);
    	}
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"personal_teaching_experience");
    }

    function delete_tutoring_experience(){
    	$data = array('teaching_experience_id' =>$this->input->post('tutoring_experience_id'));
    	$this->Tutorhomemodel->delete_experience($data);
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"personal_teaching_experience");
    }

    function add_organization_experince(){
    	$data = array(  "organizaton_name" => $this->input->post('organizaton_name'),
    					"designation" => $this->input->post('designation'),
    					"tutor_id" => $this->input->post('tutor_id'),
    					"organization_experience_id" => $this->input->post('organization_experience_id')
    				);
        if($this->input->post('only_add_form'))
           echo $this->load->view('tutorhome/organization_experience/add',$data);
        else
    	   echo $this->load->view('tutorhome/organization_experience/manage',$data);
    }

    function save_orgn_experience(){
    	$data = array('tutor_id' => $this->input->post('hd_tutor_id'),
                    'organization_name' => $this->input->post('organization_name'),
    				'designation' => $this->input->post('designation')
    		);
    	$organization_experience_id = $this->input->post('organization_experience_id');
    	if($organization_experience_id){
    		$this->Tutorhomemodel->update_org_record($organization_experience_id,$data);
    	} else {
    		$this->Tutorhomemodel->insert_org_record($data);
    	}
    	echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"organization_experience");
    }
    function delete_organization_experience(){
        $data = array('organization_experience_id' =>$this->input->post('organization_experience_id'));
        $this->Tutorhomemodel->delete_org_record($data);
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
           echo $this->load->view('tutorhome/education_detail/add',$data);
        else
            echo $this->load->view('tutorhome/education_detail/manage',$data);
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
            $this->Tutorhomemodel->update_tutor_edu($education_id,$data);
        } else {
            $this->Tutorhomemodel->insert_tutor_edu($data);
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
            echo $this->load->view('tutorhome/payment_collection/add',$data);
        else
            echo $this->load->view('tutorhome/payment_collection/manage',$data);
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
        $this->Tutorhomemodel->delete_tutor_edu($data);
        echo $this->sectionWiseProfileInfo($this->input->post('hd_tutor_id'),"educational_detail");
    }

    function get_tutor_list($is_ajax = false){
        if($is_ajax){
            $data['tutors'] = $this->Tutor_model->get_tutor_list(10,"DESC");
            echo $this->load->view('tutorhome/tutor_list',$data);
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
        Tutor_login::checkLogin();
        $data =array("pincodes" => $this->input->post('pincode'),
                    "subjects" => $this->input->post('subject'));
        echo $this->load->view('tutorhome/index',$data);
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
        ini_set("gd.jpeg_ignore_warning", 1);
        $tutor_id = $this->input->post('hd_img_tutor_id');
        if(!empty($_FILES['tutor_profile_pic']['name'])){
            $ext = pathinfo($_FILES['tutor_profile_pic']['name'], PATHINFO_EXTENSION);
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
            if($this->upload->do_upload('tutor_profile_pic')) {
                $upload_data = $this->upload->data();
                $data['upload_data'] = $upload_data;
                $data['tutor_id'] = $tutor_id;
                $data['tutor_name'] = $this->session->userdata('name');
                $data['picture_name'] = $picture_name;
                // echo "<pre>";
                // print_r($data['upload_data']);
                // exit();
                echo $this->load->view('tutorhome/crop_photo',$data);

            } else {
               echo  $message = $this->upload->display_errors();
            }
        }
    }

    public function doCropping(){
        ini_set("gd.jpeg_ignore_warning", 1);
        $tutor_id = $this->input->post('hd_tutor_id');
        $picture_name = $this->input->post('hd_profile_pic_name');
        $file_path = $this->input->post('source_path');
        $source = $this->input->post('source_image');
            $x_axis = $this->input->post('x');
            $x_axis = ($x_axis)?$x_axis:0;
            $y_axis = $this->input->post('y');
            $y_axis = ($y_axis)?$y_axis:0;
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

                $old_profile_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'profile_pic_name');
                //echo $old_profile_pic->profile_pic_name; die;
                $data = array('profile_pic_name' => $picture_name );
                $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

                if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                    $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                    $unlink_link = $file_path.$unlink_profile_pic;
                    unlink($unlink_link);
                }
                redirect("tutorhome/index"); 
            }
    }


    function doCroppingold(){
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

                $old_profile_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'profile_pic_name');
                $data = array('profile_pic_name' => $picture_name );
                $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

                if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                    $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                    $unlink_link = $file_path.$unlink_profile_pic;

                    unlink($unlink_link);
                }
                redirect("tutorhome/index");
            }
        } else{
            $old_profile_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'profile_pic_name');
            $data = array('profile_pic_name' => $picture_name );
            $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

            if(isset($old_profile_pic->profile_pic_name) && !empty($old_profile_pic->profile_pic_name)){
                $unlink_profile_pic = $old_profile_pic->profile_pic_name;
                $unlink_link = $file_path.$unlink_profile_pic;
                unlink($unlink_link);
            }
            redirect("tutorhome/index");
        }
    }

    function cropAddressProof(){
        ini_set("gd.jpeg_ignore_warning", 1);
        $tutor_id = $this->input->post('hd_img_tutor_id');
        if(!empty($_FILES['tutor_address_proof']['name'])){
            $ext = pathinfo($_FILES['tutor_address_proof']['name'], PATHINFO_EXTENSION);
            $picture_name = $tutor_id.'-ap-'.time().".".$ext;
            $this->image_config =  array(
              'file_name'       => $picture_name,
              'upload_path'     => dirname($_SERVER["SCRIPT_FILENAME"])."/software/admin/address_proof/",
              'upload_url'      => base_url()."software/admin/address_proof/",
              'allowed_types'   => "gif|jpg|png|jpeg",
              'overwrite'       => TRUE,
              'max_size'        => "2000KB",
            );
            $this->load->library('upload', $this->image_config);
            if($this->upload->do_upload('tutor_address_proof')) {
                $upload_data = $this->upload->data();
                $data['upload_data'] = $upload_data;
                $data['tutor_id'] = $tutor_id;
                $data['tutor_name'] = $this->session->userdata('name');
                $data['picture_name'] = $picture_name;
                // echo "<pre>";
                // print_r($data['upload_data']);
                // exit();
                echo $this->load->view('tutorhome/crop_address_proof',$data);

            } else {
               echo  $message = $this->upload->display_errors();
            }
        }
    }

    public function doCroppingAddressProof(){
        ini_set("gd.jpeg_ignore_warning", 1);
        $tutor_id = $this->input->post('hd_tutor_id');
        $picture_name = $this->input->post('hd_address_proof_name');
        $file_path = $this->input->post('source_path');
        $source = $this->input->post('source_image');
            $x_axis = $this->input->post('x');
            $x_axis = ($x_axis)?$x_axis:0;
            $y_axis = $this->input->post('y');
            $y_axis = ($y_axis)?$y_axis:0;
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
                $config1['width'] = 300;
                $config1['height'] = 300*$hr;
                // echo "<pre>"; print_r($config1); die;
                 $this->image_lib->initialize($config1);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }

                $old_address_proof_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'address_proof_doc_name');
                $data = array('address_proof_doc_name' => $picture_name );
                $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

                if(isset($old_address_proof_pic->address_proof_doc_name) && !empty($old_address_proof_pic->address_proof_doc_name)){
                    $unlink_address_proof_pic = $old_address_proof_pic->address_proof_doc_name;
                    $unlink_link = $file_path.$unlink_address_proof_pic;

                    unlink($unlink_link);
                }
                redirect("tutorhome/index"); 
            }
    }

    function doCroppingAddressProofOLd(){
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

                $old_address_proof_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'address_proof_doc_name');
                $data = array('address_proof_doc_name' => $picture_name );
                $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

                if(isset($old_address_proof_pic->address_proof_doc_name) && !empty($old_address_proof_pic->address_proof_doc_name)){
                    $unlink_address_proof_pic = $old_address_proof_pic->address_proof_doc_name;
                    $unlink_link = $file_path.$unlink_address_proof_pic;

                    unlink($unlink_link);
                }
                redirect("tutorhome/index");
            }
        } else{

            $old_address_proof_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'address_proof_doc_name');

            $data = array('address_proof_doc_name' => $picture_name );
            $this ->Tutorhomemodel-> update_tutor_profile($data,$tutor_id);

            if(isset($old_address_proof_pic->address_proof_doc_name) && !empty($old_address_proof_pic->address_proof_doc_name)){
                $unlink_address_proof_pic = $old_address_proof_pic->address_proof_doc_name;
                $unlink_link = $file_path.$unlink_address_proof_pic;
                unlink($unlink_link);
            }

            redirect("tutorhome/index");
        }
    }


    function addressProofView(){
        $tutor_id = $this->input->get('id');
        $data['view_only'] = 1;
        $old_address_proof_pic = $this->Tutorhomemodel->get_tutor_detail($tutor_id,'address_proof_doc_name');

        $pic_name = base_url()."software/admin/address_proof/".$old_address_proof_pic->address_proof_doc_name;
        $data['picture_name'] = $pic_name;
        $data['tutor_name'] = $this->session->userdata('name');
        echo $this->load->view('tutorhome/address_proof_view',$data);
    }

    
}
?>
