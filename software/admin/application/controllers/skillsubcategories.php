<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Skillsubcategories extends CI_Controller {

	function __construct()
	{
        //session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                  
        $this->load->model('Skill_category');
		$this->load->model('Skill_subcategory');
	        $this->load->model('User');
	}
	public function index(){
		$this->subCategoryList();
	}
	function subCategoryList($send_ajax_response = 0){
		User::checkLogin();
		
		$skill_categories = $this->Skill_category->get_skill_categories();
		$category_list = array();
		foreach($skill_categories as $category){
			$category_list[$category['skill_category_id']] = $category['skill_category_name'];
		}

		$data =array();
		$data['categories'] = $category_list;
		$data['subcategories'] = $this->Skill_subcategory->get_skill_subcategories();
		if($send_ajax_response){
			echo $this->load->view('skill_subcategory/listing',$data);
		} else {
			$this->load->main_template('skill_subcategory/listing',$data);
		}
	}

	function manage_subcategories(){
		$data = array("category_id"=>$this->input->post("category_id"),
					"subcategory_id"=>$this->input->post("subcategory_id"),
					"subcategory_name"=>$this->input->post("subcategory_name")
					);

		$data['categories'] = $this->Skill_category->get_skill_categories();
		$this->load->view('skill_subcategory/manage',$data);	
	}
	function save_subcategories(){
		$data = array("skill_category_id"=>$this->input->post("skill_category"),
					"skill_subcategory_name"=>$this->input->post("subcategory_name")
					);
    	$subcategory_id = $this->input->post('hd_subcategory_id');
    	if($subcategory_id){
    		$result = $this->Skill_subcategory->update_record($subcategory_id,$data);
    	} else {
    		$result = $this->Skill_subcategory->insert_record($data);
    	}
    	if($result > 0){
    		$this->subCategoryList(1);
    	}
    }
    function delete_subcategories(){
        $data = array('skill_subcategory_id' =>$this->input->post('subcategory_id'));
        $result = $this->Skill_subcategory->delete_record($data);
        $this->subCategoryList(1);
    }

}
