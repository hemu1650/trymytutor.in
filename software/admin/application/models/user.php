<?php
class User extends CI_model{
	function __construct() {
        parent::__construct();
    }
    function signIn($username,$password){
    	$user_id =0;
        $sql = "SELECT * From users where username=". $this->db->escape($username)." and password='".md5($password)."'"; 
		//$sql = "SELECT * From users where username=". $this->db->escape($username)." and password='".$password."'";
        $query = $this->db->query($sql);
        $result =  $query->result_array();

    	
    	if(count($result)>0)
    		return $result;
    	else 
    		return false;
    }

    static function checkLogin(){
        if(!empty($_COOKIE['tmt_login_identity'])){
            $password = $_COOKIE['tmt_login_identity'];
            $user_id =0;
            $sql = "SELECT * From users where username='".$_COOKIE['tmt_login_user']."' and password='".$password."'";
            $userObj = new User();
            $query = $userObj->db->query($sql);
            $result =  $query->result_array();

            if(count($result)>0)
                return true;
            else {
		redirect("login");
	  }
        } else {
        	redirect("login");
        }

    }

    function update_user($user_id, $data){
        if($user_id){
            $this->db->update('users', $data, array('user_id' => $user_id));   
            return $user_id;
        }
        else 
            return 0;
    }

    function check_otp($otp,$user_id){
        $sql = "SELECT * From users where user_id=". $this->db->escape($user_id)." and otp ='".$otp."' and updated_at > NOW() - INTERVAL 10 MINUTE";
        $query = $this->db->query($sql);
        $result =  $query->result_array();

        if(count($result)>0)
            return $result;
        else 
            return false;
    }
}
?>