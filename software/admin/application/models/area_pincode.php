<?php
class Area_pincode extends CI_model{
	function __construct() {
        parent::__construct();
    }

    function getAreaPincodeList(){
    	$query = $this->db->get_where("area_pincode");
    	return $query->result_array();
    }

    public function insert_record($data){
        $this->db->insert('area_pincode', $data);
        return $this->db->insert_id();
    }
    public function update_record($area_id=0, $data = array()){
        if($area_id){
            $this->db->update('area_pincode', $data, array('area_id' => $area_id));   
            return $area_id;
        }
        else 
            return 0;
    }

    public function delete_record($data){
        $this->db->delete("area_pincode",$data);
    }
}
?>