<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Schools extends CI_Controller {

	function __construct()
	{
        //session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                   
		$this->load->model('School');
	        $this->load->model('User');
	}
	public function index(){
		$this->schoolList();
	}
	function schoolList($send_ajax_response = 0){
		User::checkLogin();
		$data =array();	
		$data['schools'] =$this->School->getschools();
		if($send_ajax_response){
			echo $this->load->view('school/listing',$data);
		} else {
			$this->load->main_template('school/listing',$data);
		}
	}

	function manageSchools(){
		$data = array("school_id"=>$this->input->post("school_id"),
					"school_name"=>$this->input->post("school_name"),
					"branch" => $this->input->post("branch_name"),
					"principal_name" => $this->input->post("principal_name"),
					"pincode" => $this->input->post("pincode"),
					"postal_address" => $this->input->post("postal_address"),					
					"phone_no" => $this->input->post("phone_no"),
					"email_id" => $this->input->post("email_id"),
					"website" => $this->input->post("website")
					);
		$this->load->view('school/manage',$data);	
	}
	function saveSchools(){
		$data = array("school_name"=>$this->input->post("school_name"),
					"branch" => $this->input->post("branch_name"),
					"principal_name" => $this->input->post("principal_name"),
					"pincode" => $this->input->post("pincode"),
					"postal_address" => $this->input->post("postal_address"),					
					"phone_no" => $this->input->post("phone_no"),
					"email_id" => $this->input->post("email_id"),
					"website" => $this->input->post("website")
					);
    	$school_id = $this->input->post('school_id');
    	if($school_id){
    		//$data["school_id"]=$this->input->post("school_id");
    		$result = $this->School->update_record($school_id,$data);
    	} else {
    		$result = $this->School->insert_record($data);
    	}
    	if($result > 0){
    		$this->schoolList(1);
    	}
    }
    function deleteSchools(){
        $data = array('school_id' =>$this->input->post('school_id'));
        $result = $this->School->delete_record($data);
        $this->schoolList(1);
    }

    public function school_autocomplete(){

        echo json_encode($this->School->get_filtered_school($_GET['term']));
    }

}
