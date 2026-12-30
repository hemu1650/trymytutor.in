<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Team extends CI_Controller {

	function __construct()
    {
        parent::__construct();         
		session_start();
        $this->load->helper('url','form');
    }
	public function index()
	{
		$data = array();
		$this->load->view('team/index',$data);
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */