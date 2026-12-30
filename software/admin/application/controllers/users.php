<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Users extends CI_Controller {
    function __construct() {
        
        session_start();
        parent::__construct(); 
        $method = $this->router->fetch_method();
        if(empty($_COOKIE['tmt_login_user'])){
            redirect("login");      
        }            
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('User');
        $this->load->model('Lead');
        $this->load->model('Lead_assignment');   
    }

    public function change_password(){
        User::checkLogin();
        $data = array();
        echo $this->load->main_template('user/change_password',$data);  
    } 

    public function user_logout(){
        set_cookie('tmt_login_user','',time()-3600);
        set_cookie('tmt_login_identity','',time()-3600);
        set_cookie('tmt_login_level','',time()-3600);
        unset($_COOKIE['tmt_login_user']);
        redirect("login");
    }

    function update_password(){
        $sql = "SELECT * From users where username='".$this->input->post('username')."' and password='".md5($this->input->post('password'))."'";
        $query = $this->db->query($sql);
        $result =   $query->row();
        if(!empty($result)){
            if($this->input->post('new_password') == $this->input->post('confirm_new_password')){
                $sql = "UPDATE users SET  password='".md5($this->input->post('new_password'))."' where user_id=".$result->user_id;
                $query = $this->db->query($sql);
                echo "Password changed successfully";
            } else {
                echo "New password and confirmation password not match";
            }
        } else {
            echo "Please enter correct username and current password";
        }
    }
}