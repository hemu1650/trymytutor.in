<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Skills extends CI_Controller {

	function __construct()
	{
       // session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                     
		$this->load->model('Tutor_model');
		$this->load->model('Skill');
		$this->load->model('Skill_category');
		$this->load->model('Skill_subcategory');
	        $this->load->model('User');
	}
	public function index(){
		$this->skillList();
	}
	function skillList($send_ajax_response = 0){
		User::checkLogin();
		
		$skill_categories = $this->Skill_category->get_skill_categories();
		$category_list = array();
		foreach($skill_categories as $category){
			$category_list[$category['skill_category_id']] = $category['skill_category_name'];
		}

		$skill_subcategories = $this->Skill_subcategory->get_skill_subcategories();
		$subcategory_list = array("0" => "None");
		foreach($skill_subcategories as $subcategory){
			$subcategory_list[$subcategory['skill_subcategory_id']] = $subcategory['skill_subcategory_name'];
		}

		$data =array();
		$data['skills'] = $this->Skill->get_skill_list();		
		$data['categories'] = $category_list;
		$data['subcategories'] = $subcategory_list;
		if($send_ajax_response){
			echo $this->load->view('skill/listing',$data);
		} else {
			$this->load->main_template('skill/listing',$data);
		}
	}

	function manage_skills(){
		$data = array("skill_id"=>$this->input->post("skill_id"),
					"skill_name"=>$this->input->post("skill_name"),
					"skill_category"=>$this->input->post("skill_category"),
					"skill_subcategory" => $this->input->post("skill_subcategory")
					);

		$data['categories'] = $this->Skill_category->get_skill_categories();
		$data['subcategories'] =$this->Skill_subcategory->get_skill_subcategories();;
		$this->load->view('skill/manage',$data);	
	}
	function save_skills(){
		$data = array("skill_name"=>$this->input->post("skill_name"),
					"skill_category_id"=>$this->input->post("skill_category"),
					"skill_subcategory_id" => $this->input->post("skill_subcategory")
					);
    	$skill_id = $this->input->post('hd_skill_id');
    	if($skill_id){
    		$result = $this->Skill->update_record($skill_id,$data);
    	} else {
    		$result = $this->Skill->insert_record($data);
    	}
    	if($result > 0){
    		$this->skillList(1);
    	}
    }
    function delete_skill(){
        $data = array('skill_id' =>$this->input->post('skill_id'));
        $result = $this->Skill->delete_record($data);
        $this->skillList(1);
    }

}
