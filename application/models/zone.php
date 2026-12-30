<?php
class Zone extends CI_model{
	function __construct() {
        parent::__construct();
    }
    function get_filtered_area_pincode($search_term){
        $query =  $this->db->query("select zone_id,area_id,area_name,pincode,latitude,longitude from area_pincode where area_name LIKE '%".$search_term."%' or pincode LIKE '%".$search_term."%' order by area_name ASC");   
        $results = $query->result_array();

        $query =  $this->db->query("select * from zone");   
        $zones = $query->result_array();
        $zone_list = array();
        foreach ($zones as $key => $zone) {
            $zone_list[$zone['zone_id']] = $zone['zone_name'];
        }
        $zone_list[0] = "No Zone";

        $skills = array();
        foreach($results as $result){
            $skills[] = array('value' =>  $result['area_name']."  ".$zone_list[$result['zone_id']],
                            'latitude' => $result['latitude'],
                            'longitude' => $result['longitude'],
                            'area_id' => $result['area_id']);
            //$skills[]['latitude'] = $result['latitude'];
        }
        return $skills;
    }
}
?>