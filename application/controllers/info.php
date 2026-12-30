<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Info extends CI_Controller {

	function __construct()
    {
        parent::__construct();         
		session_start();
        $this->load->helper('url','form');
    }
	public function index()
	{
		redirect("home");
	}
	public function aboutus(){
		$this->load->innerpage_template('info/aboutus');
	}
	public function contactus(){
		$this->load->innerpage_template('info/contactus');
	}
	public function faq(){
		$this->load->innerpage_template('info/faq');
	}
	public function terms_and_conditions(){
		$this->load->innerpage_template('info/terms_and_conditions');
	}

	public function team(){
		$this->load->innerpage_template('info/team');	
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */