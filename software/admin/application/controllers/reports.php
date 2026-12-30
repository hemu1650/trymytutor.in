<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Reports extends CI_Controller {
    function __construct() {
        
        session_start();
        parent::__construct();         
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('User');
        $this->load->model('Tutor_model');
        $this->load->model('Tutor_payment_collection');          
    }

    public function index(){
        $this->paymentCollectionReport();
    }

    function paymentCollectionReport(){
        User::checkLogin();
        $data['payments'] = $this->Tutor_payment_collection->getPaymentCollectionReport();
      
        $this->load->main_template('report/payment_collection',$data);    
    }
}