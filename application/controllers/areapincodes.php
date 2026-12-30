<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class AreaPincodes extends CI_Controller {

	function __construct()
	{
        parent::__construct();         
		$this->load->model('Zone');
		$this->load->model('City');
		$this->load->model('Area_pincode');
	}
	function areaPincodeList($send_ajax_response = 0){
		$zones = $this->Zone->get_zone_list();
		$zone_list = array();
		foreach($zones as $zone){
			$zone_list[$zone['zone_id']] = $zone['zone_name'];
		}

		$cities = $this->City->getCityList();
		$city_list = array("0" => "None");
		foreach($cities as $city){
			$city_list[$city['city_id']] = $city['city_name'];
		}

		$data =array();
		$data['cities'] = $city_list;		
		$data['zones'] = $zone_list;
		$data['areas'] = $this->Area_pincode->getAreaPincodeList();
		if($send_ajax_response){
			echo $this->load->view('area_pincode/listing',$data);
		} else {
			$this->load->main_template('area_pincode/listing',$data);
		}
	}

	function manage_areas(){
		$data = array("area_id"=>$this->input->post("area_id"),
					"area_name"=>$this->input->post("area_name"),
					"pincode"=>$this->input->post("pincode"),
					"zone_id" => $this->input->post("zone_id"),
					"city_id" => $this->input->post("city_id")
					);

		$data['cities'] = $this->City->getCityList();		
		$data['zones'] = $this->Zone->get_zone_list();
		$this->load->view('area_pincode/manage',$data);	
	}
	function save_areas(){
		$data = array("area_name"=>$this->input->post("area_name"),
					"pincode"=>$this->input->post("pincode"),
					"zone_id" => $this->input->post("zone"),
					"city_id" => $this->input->post("city")
					);
    	$area_id = $this->input->post('hd_area_id');
    	if($area_id){
    		$result = $this->Area_pincode->update_record($area_id,$data);
    	} else {
    		$result = $this->Area_pincode->insert_record($data);
    	}
    	if($result > 0){
    		$this->areaPincodeList(1);
    	}
    }
    function delete_area(){
        $data = array('area_id' =>$this->input->post('area_id'));
        $result = $this->Area_pincode->delete_record($data);
        $this->areaPincodeList(1);
    }

}
