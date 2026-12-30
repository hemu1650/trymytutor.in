<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

	function __construct()
    {
        parent::__construct();         
		session_start();
		//$this->load->model('Tutor_model');
	        $this->load->helper('url','form');
    }
	public function index()
	{
		//$data['statistics'] = $this->Tutor_model->getWebstatistics();
		//$this->load->newdesign_homepage_template('new_design/home_page',$data);
		$data = array();
		$this->load->newdesign_homepage_template('new_design/home_page',$data);
	}
	public function aboutus(){
		$this->load->template('aboutus');
	}
	
	public function test()
	{
		$this->load->view('new_design/index');
	}
	public function skill_list()
	{
				
				if(!empty($_POST["keyword"])) {
				$key = $_POST["keyword"];
				$this->load->model('skill');
				$data = $this->skill->getskill_list($key);
				//print_r($data);
				if(!empty($data)){
				?>
				<ul id="country-list">
				<?php
				foreach($data as $pr ) {
				?>
				<li onClick="selectCountry('<?php echo $pr->skill_name; ?>');"><?php echo $pr->skill_name;  ?></li>
				<?php } ?>
				</ul>
				<?php 
				
				}
				}
				
				
				
					
	}
	
	
	public function procedure(){
//		header("Content-type: application/html"); header("Content-Disposition: inline; filename=terms.html"); @readfile('tutorTerms'); 
		$this->load->view('tutorTerms');	}
	

	public function terms(){
//                header("Content-type: application/pdf"); header("Content-Disposition: inline; filename=procedure.pdf"); @readfile('procedure.pdf');
		$this->load->view('tutorTerms');
        }
	
		public function qna(){
                header("Content-type: application/pdf"); header("Content-Disposition: inline; filename=procedure.pdf"); @readfile('procedure.pdf');
		$this->load->view('tutorTerms');
        }
	
	
	
	
	
	// public function admin_dashboard(){
	//     $q = $this->db->query("select * from tutor order by id DESC");
	//     $data['details'] = $q->result();
	//     if(!empty($_SESSION['admin_id'])){
	//     	$this->load->innerpage_template('admin/dashboard',$data);		
	//     } else {
	//     	redirect('admin/index');
	//     }
	// }
	/* Temporarity commented, This code works fine , you need to enter commaseparetd area with single pincode
		public function add_pincode(){
		$data = array();
	    if(!empty($_POST)){
	    	$array_a = explode(",",$_POST['area_name']);
	    	foreach( $array_a as $area_name) {
	    		$data = array("area_name" =>$area_name,
	    					"pincode" => $_POST['pincode'],
	    					"zone_id" => $_POST['zone'],
	    					"city_id" => $_POST['city']);
		    	$tutor_id = $this->Tutor_model->add_pincode($data);
		    	if($tutor_id){
		    		echo "Pincode_added_successfully<a href='add_pincode'>Add Another</a>";
		    	}
	    	}	    	
	    } else {
	    	$this->load->innerpage_template('admin/add_pincode',$data);		
	    }
	} */
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
