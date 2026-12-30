<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class AreaPincodes extends CI_Controller {

	function __construct()
	{
       // session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
                    
		$this->load->model('Zone');
		$this->load->model('City');
		$this->load->model('Area_pincode');
	        $this->load->model('User');
	}
	public function index(){
		$this->areaPincodeList();
	}
	function areaPincodeList($send_ajax_response = 0){
		User::checkLogin();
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
					"city_id" => $this->input->post("city_id"),
					"latitude" => $this->input->post("latitude"),
					"longitude" => $this->input->post("longitude"),
					);

		$data['cities'] = $this->City->getCityList();		
		$data['zones'] = $this->Zone->get_zone_list();
		$this->load->view('area_pincode/manage',$data);	
	}
	function save_areas(){
		$data = array("area_name"=>$this->input->post("area_name"),
					"pincode"=>$this->input->post("pincode"),
					"zone_id" => $this->input->post("zone"),
					"city_id" => $this->input->post("city"),
					"latitude" => $this->input->post("latitude"),
					"longitude" => $this->input->post("longitude")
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

    function save_areas_bulk(){
    	$area_names = explode(',', $this->input->post("area_name_bulk"));
    	$zone_id = $this->input->post("zone_bulk");
    	$city_id = $this->input->post("city_bulk");
    	$city_name = $this->City->getCityName($city_id);

    	foreach ($area_names as $area) {
    		$address = $area." ".$city_name;
    		$gmapData = $this->getZipcode($address);
    		// print_r($gmapData); die;
    		$data = array("area_name"=>$area,
					"pincode"=>$gmapData['pin'],
					"zone_id" => $zone_id,
					"city_id" => $city_id,
					"latitude" => $gmapData['latitude'],
					"longitude" => $gmapData['longitude']
					);
    	
    		$result = $this->Area_pincode->insert_record($data);
    	}
    	if($result > 0){
    		$this->areaPincodeList(1);
    	}
    }

    function getZipcode($address){
    	$response = array();
	    if(!empty($address)){
	        //Formatted address
	        $formattedAddr = str_replace(' ','+',$address);
	        $apiKey='&key=AIzaSyD9eOlZNRp7RP4HPwVXci3XUidO67Isaiw';
	        //Send request and receive json data by address
			//echo 'http://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&sensor=true_or_false'.$apiKey;
			//die;
	        $geocodeFromAddr = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?address='.$formattedAddr.'&sensor=true_or_false'.$apiKey); 
	        $output1 = json_decode($geocodeFromAddr);
	        //Get latitude and longitute from json data
	        $response['latitude'] = $latitude = $output1->results[0]->geometry->location->lat; 
	        $response['longitude'] = $longitude = $output1->results[0]->geometry->location->lng;
	        $placeId=$output1->results[0]->place_id;
	        //Send request and receive json data by latitude longitute
	        $geocodeFromLatlon = file_get_contents('https://maps.googleapis.com/maps/api/geocode/json?latlng='.$latitude.','.$longitude.'&sensor=true_or_false'.$apiKey);
	        $output2 = json_decode($geocodeFromLatlon);
	        if(!empty($output2)){
	            $addressComponents = $output2->results[0]->address_components;
	            foreach($addressComponents as $addrComp){
	                if($addrComp->types[0] == 'postal_code'){
	                    //Return the zipcode
	                    $response['pin'] = $addrComp->long_name;
	                    return $response;
	                }
	            }
	            return false;
	        }else{
	            return false;
	        }
	    }else{
	        return false;   
	    }
	}

}
