<?php
class City extends CI_model{
	function __construct() {
        parent::__construct();
    }

    function getCityList(){
    	$query = $this->db->get("city");
    	return $query->result_array();
    }

    function getCityName($id){
    	// echo $id; die;
    	$query = $this->db->query("SELECT city_name from city where city_id = $id"); 
    	$result = $query->result_array();
    	return $result[0]['city_name'];
    }
}
?>