<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class RawDatas extends CI_Controller {

	function __construct()
    {
       // session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                    
		$this->load->model('Rawdata_model');
		$this->load->model('User');
	}
	public function index()
	{
		User::checkLogin();
		$data['rawrecords'] = $this->Rawdata_model->list_rawdata(20,0);
		$this->load->main_template('raw_data/rawdata_index',$data);
	}
	public function add(){
		$this->load->main_template('raw_data/add_form');
	}
	public function save(){
		$data = array("name" => $this->input->post('rawname'),
					"subject_detail" => $this->input->post('rawsubject'),
					"area" => $this->input->post('rawarea'),
					"12th_passing_year" => $this->input->post('rawpassingyear12'),
					"qualification" => $this->input->post('rawqualification'),
					"mobile_number" => $this->input->post('rawmobile'),
					"hourly_rate" => $this->input->post('rawcharge'),
					"email" => $this->input->post('rawemail')
				);
		echo $result = $this->Rawdata_model->save_record($data);
	}

}

?>