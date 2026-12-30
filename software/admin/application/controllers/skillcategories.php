<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Skillcategories extends CI_Controller {

	function __construct()
	{
       // session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                    
		$this->load->model('Skill_category');
	        $this->load->model('User');
	}
	public function index(){
		$this->skillCategoryList();
	}
	function skillCategoryList($send_ajax_response = 0){
		User::checkLogin();
		$data =array();	
		$data['categories'] =$this->Skill_category->get_skill_categories();;
		if($send_ajax_response){
			echo $this->load->view('skill_category/listing',$data);
		} else {
			$this->load->main_template('skill_category/listing',$data);
		}
	}

	function manage_categories(){
		$data = array("category_id"=>$this->input->post("category_id"),
					"category_name"=>$this->input->post("category_name")
					);
		$this->load->view('skill_category/manage',$data);	
	}
	function save_categories(){
		$data = array("skill_category_name"=>$this->input->post("category_name"));
    	$category_id = $this->input->post('hd_category_id');
    	if($category_id){
    		$result = $this->Skill_category->update_record($category_id,$data);
    	} else {
    		$result = $this->Skill_category->insert_record($data);
    	}
    	if($result > 0){
    		$this->skillCategoryList(1);
    	}
    }
    function delete_category(){
        $data = array('skill_category_id' =>$this->input->post('category_id'));
        $result = $this->Skill_category->delete_record($data);
        $this->skillCategoryList(1);
    }

}
