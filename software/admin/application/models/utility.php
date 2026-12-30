<?php
class Utility extends CI_model{
	function __construct() {
        parent::__construct();
    }
    function signIn($username ='ad',$password='ad'){
    	$user_id =0;
    	$condition = array('username' => $username,'password' => $password );
    	$query = $this->db->get_where("users",$condition);
    	$result = $query->row();

    	if($query->row()){
    		$result = $query->row();
    		return $result->user_id;
    	}
    	else 
    		return false;
    }
    function logout(){
    	session_destroy();
    	redirect("login");
    }
}
?>