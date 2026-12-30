<?php
class Zone extends CI_model{
	function __construct() {
        parent::__construct();
    }

    function get_pincode_zonewise(){
    	$query =  $this->db->query("SELECT group_concat(Area.area_name SEPARATOR ', ') as area_name_list, group_concat(Area.area_id) as area_id__list, IFNULL(Zone.zone_id, Area.zone_id) as zone_id, Area.pincode, IFNULL(Zone.zone_name, concat('Zone ', Area.zone_id)) as zone_name, Area.city_id, Area.area_id, IFNULL(City.city_name, '') as city_name 
    								FROM area_pincode as Area 
    								LEFT JOIN zone as Zone on Area.zone_id=Zone.zone_id 
    								LEFT JOIN city as City on City.city_id = Area.city_id 
    								WHERE Area.pincode IS NOT NULL AND Area.pincode > 0
    								GROUP BY Area.pincode 
    								ORDER BY Area.city_id, Area.zone_id ASC");   
        return  $query ? $query->result_array() : array();
    }

    function get_selected_areas($tutor_id){
    	$query = $this->db->query("select Area.pincode,group_concat(Area.area_name) as area_name_list from tutor_areas as TutorArea 
    								LEFT JOIN area_pincode as Area on Area.pincode = TutorArea.area_id 
    								WHERE TutorArea.tutor_id=".$tutor_id." GROUP BY Area.pincode order by Area.city_id ASC");
    	return  $result = $query->result_array();
    }

    function delete_tutor_areas($tutor_id){
    	$this->db->where('tutor_id',$tutor_id);
        $this->db->delete('tutor_areas'); 
    }

    function get_filtered_area_pincode($search_term){
        $esc_term = $this->db->escape_like_str($search_term);

        // 1. Fetch tutor-entered residential areas from tutors table
        $tutor_query = $this->db->query("SELECT DISTINCT area_name, address_pincode 
                                         FROM tutors 
                                         WHERE (area_name LIKE '%".$esc_term."%' OR address_pincode LIKE '%".$esc_term."%') 
                                           AND area_name != '' AND area_name != '0' 
                                         LIMIT 15");
        $tutor_areas = $tutor_query->result_array();

        // 2. Fetch from area_pincode table
        $query = $this->db->query("SELECT area_id, area_name, pincode, latitude, longitude 
                                   FROM area_pincode 
                                   WHERE area_name LIKE '%".$esc_term."%' OR pincode LIKE '%".$esc_term."%' 
                                   ORDER BY area_name ASC LIMIT 25");   
        $results = $query->result_array();

        $seen = array();
        $skills = array();

        // Add tutor-entered areas first
        foreach($tutor_areas as $ta){
            $name = trim($ta['area_name']);
            if(!empty($name) && !isset($seen[strtolower($name)])){
                $seen[strtolower($name)] = true;
                $label = $name;
                if(!empty($ta['address_pincode'])){
                    $label .= " (".$ta['address_pincode'].")";
                }
                $skills[] = array(
                    'label' => $label,
                    'value' => $name,
                    'latitude' => '',
                    'longitude' => '',
                    'area_id' => 0
                );
            }
        }

        // Add master area_pincode areas
        foreach($results as $result){
            $name = trim($result['area_name']);
            if(!empty($name) && !isset($seen[strtolower($name)])){
                $seen[strtolower($name)] = true;
                $label = $name;
                if(!empty($result['pincode'])){
                    $label .= " (".$result['pincode'].")";
                }
                $skills[] = array(
                    'label' => $label,
                    'value' => $name,
                    'latitude' => $result['latitude'],
                    'longitude' => $result['longitude'],
                    'area_id' => $result['area_id']
                );
            }
        }
        return $skills;
    }

    function get_zone_list(){
        $query = $this->db->get("zone");
        return $query->result_array();
    }

}
?>