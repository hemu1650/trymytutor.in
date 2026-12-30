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
    }

	public function index()
	{
		$result=array();
		if(!empty($_GET['tutor_for'])){
			$_SESSION['search_text'] = $_GET['tutor_for'];
			$data = array('subjects' => $_GET['tutor_for']);
			$result = $this->Tutor_model->search_tutor($data);
		} else if(!empty($_GET['tutor_in'])) {
			$_SESSION['search_zone'] = $_GET['tutor_in'];
			unset($_SESSION['search_text']);
			$data = array('zone_name' => $_GET['tutor_in']);
			$result = $this->Tutor_model->search_tutor_zonewise($data);
		} else {
			$_SESSION['search_text'] = "";
			$data = array('limit' => 30);
			$result = $this->Tutor_model->get_tutor_list($data);
		}
		$data=array('tutors' => $result);
		$this->load->searchpage_template('search_page',$data);
	}

	public function all(){
		$data = array('limit' => 30);
		$result = $this->Tutor_model->get_all_tutor_list($data);
		$data=array('tutors' => $result);
		$this->load->searchpage_template('search_page',$data);
	}
}
?>