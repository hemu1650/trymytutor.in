<?php
class Tutor_login extends CI_model{
	function __construct() {
        parent::__construct();
    }
    function check_mobile($mobile){
    	$user_id =0;
        $sql = "SELECT * From tutors where mobile=". $this->db->escape($mobile);
        $query = $this->db->query($sql);
        $result =  $query->result_array();

    	if(count($result)>0)
    		return $result;
    	else 
    		return false;
    }

    function update_tutor($tutor_id, $data){
        if($this->db->update('tutors', $data, array('tutor_id' => $tutor_id))) {
               
            return $tutor_id;
        }
        else 
            return 0;
    }

    function check_otp($otp,$user_id){
        $sql = "SELECT * From tutors where tutor_id=". $this->db->escape($user_id)." and otp ='".$otp."' and otp_updated_at > NOW() - INTERVAL 10 MINUTE";
        $query = $this->db->query($sql);
        $result =  $query->result_array();

        if(count($result)>0)
            return $result;
        else 
            return false;
    }
}
?>