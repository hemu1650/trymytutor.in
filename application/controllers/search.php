<?php
class Search extends CI_Controller {

	function __construct()
    {
        parent::__construct();         
		session_start();
		$this->load->model('Tutor_model');
		// $this->load->model('Tutor_orgn_exp');
		// $this->load->model('Private_tutor_experience');
		// $this->load->model('Tutor_education');
		//$this->load->model('Tutor_search');
        $this->load->helper('url','form');
        date_default_timezone_set('Asia/Calcutta');
    }

	public function index()
	{
		
		$limit = 5;
		$record_offset = 0;
		$result=array();
		if(!empty($_GET['tutor_for'])){
			$_SESSION['search_text'] = $_GET['tutor_for'];
			$data = array('subjects' => $_GET['tutor_for'],'limit' => $limit,"record_offset" => $record_offset);
			$result = $this->Tutor_model->search_tutor($data);
		} else if(!empty($_GET['tutor_in'])) {
			$_SESSION['search_zone'] = $_GET['tutor_in'];
			unset($_SESSION['search_text']);
			$data = array('zone_name' => $_GET['tutor_in'],'limit' => $limit,"record_offset" => $record_offset);
			$result = $this->Tutor_model->search_tutor_zonewise($data);
		} else {
			$_SESSION['search_text'] = "";
			$data = array('subjects' =>"",'limit' => $limit,"record_offset" => $record_offset);
			$result = $this->Tutor_model->get_tutor_list($data);
		}
		$stats= $this->Tutor_model->getWebstatistics();
		$data=array('tutors' => $result,'statistics' => $stats);
		$this->load->newdesign_searchpage_template('search_page',$data);
		
	}

	public function getDataForLazyLoad(){
		$record_offset = $this->input->get("record_start_from");
		if(empty($record_offset)){
			$record_offset =0;
		}
		$limit = 5;
		$result=array();
		if(!empty($_SESSION['search_text'])  && $_SESSION['search_text'] != "Search" ){
			//$_SESSION['search_text'] = $_GET['tutor_for'];
			$data = array('subjects' => $_SESSION['search_text'],'limit' => $limit,"record_offset" => $record_offset);
			$result = $this->Tutor_model->search_tutor($data);
		} else if(!empty($_SESSION['search_zone'])) {
			//$_SESSION['search_zone'] = $_GET['tutor_in'];
			//unset($_SESSION['search_text']);
			$data = array('zone_name' => $_SESSION['search_zone'],'limit' => $limit,"record_offset" => $record_offset);
			$result = $this->Tutor_model->search_tutor_zonewise($data);
		} 
		// else {
		// 	$_SESSION['search_text'] = "";
		// 	$data = array('subjects' =>"",'limit' => $limit,"record_offset" => $record_offset);
		// 	$result = $this->Tutor_model->search_tutor($data);
		// }
		$data=array('tutors' => $result,"masonary_id" => $record_offset);
		$this->load->view('profile_list',$data);
	}

	public function all(){
		$data = array('limit' => 30);
		$result = $this->Tutor_model->get_all_tutor_list($data);
		$data=array('tutors' => $result);
		$this->load->searchpage_template('search_page',$data);
	}

	public function inquiry(){
		$this->load->view('tutors.html');
	}
}
?>