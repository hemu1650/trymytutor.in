<?php

class Area_search extends CI_Controller {

	function __construct(){

        parent::__construct(); 
		//$this->load->model('Area_lati_long');
		$this->load->model('Area_pincode');
	}

	// function get_areas_ui(){
	// 	$
	// }
	function get_pincodes(){
		$coords = array('latitude' => "28.65600014", 'longitude' => "77.23100281");

		$radius = 8;

		// SQL FOR KILOMETERS

		$sql = "SELECT area_name,pincode, ( 6371 * acos( cos( radians( {$coords['latitude']} ) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians( {$coords['longitude']} ) ) + sin( radians( {$coords['latitude']} ) ) * sin( radians( latitude ) ) ) ) AS distance FROM area_pincode HAVING distance <= {$radius} ORDER BY distance";

		// OUTPUT THE ZIPCODES AND DISTANCES

		$query = $this->db->query($sql);
        $result =  $query ->result_array();
        echo "<pre>";
        print_r($result);

		//$query = mysql_query($sql);

		// while($row = mysql_fetch_assoc($query)){

		//     echo "{$row['zipcode']} ({$row['distance']})<br>\n";

		// }
	}
	function get_lat_long(){
		//echo "<pre>";
		$pincodes = $this->Area_pincode->getAreaPincodeList();
		//print_r($pincodes);
		//exit;
		$ctr = 0;
		foreach($pincodes  as $pincode){
			if($pincode['area_id'] > 1000) {
				$ctr++;
		        $googleQuery = $pincode['area_name'];
		        $cities[1] = "Delhi";
		        $cities[2] = "Gurgaon";
		         $cities[3] = "Faridabad";
		          $cities[4] = "Noida";
		           $cities[5] = "Ghaziabad";
		            $cities[6] = "Bahadurgarh";
		             $cities[7] = "Chandigarh";
		             $cities[8] = "Hoshiarpur";
		             $cities[9] = "Palwal";
		             $cities[10] = "Panipat";

		        if($pincode['city_id'] ==1){
					$url = 'http://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($googleQuery."-".$pincode['pincode'].",Delhi, india") . '&sensor=false';
				} else{
					$url = 'http://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($googleQuery."-".$pincode['pincode'].",".$cities[$pincode['city_id']].", india") . '&sensor=false';
				}
		        $ch = curl_init();
				curl_setopt($ch, CURLOPT_URL, $url);
				curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
				$response = json_decode(curl_exec($ch), true);
				if(empty($response['results'])){
					echo $googleQuery;
				}
				$lat = $response['results'][0]['geometry']['location']['lat'];
				$long = $response['results'][0]['geometry']['location']['lng'];
				$formatted_address = $response['results'][0]['formatted_address'];

				$data = array("latitude" =>$lat ,
							"longitude" =>$long ,
							"lat_long_area_name" => $formatted_address);
				$this->Area_pincode->update_record($pincode['area_id'],$data);
				// echo "<pre>";
				// print_r($response);
				// //print_r($response);
				$lat = $response['results'][0]['geometry']['location']['lat'];
				$long = $response['results'][0]['geometry']['location']['lng'];
				$formatted_address = $response['results'][0]['formatted_address'];
				echo "latitude: " . $lat . " longitude: " . $long." adddress: ".$formatted_address."<br />";
			}

		}
		

	}
}
?>