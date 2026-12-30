<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Leads extends CI_Controller {
    function __construct() {
        
        session_start();
        parent::__construct(); 
        $method = $this->router->fetch_method();
        if(empty($_COOKIE['tmt_login_user'])){
            $test = array("saveJustDialLeads","testapi","displayJusdialLead");
            if(in_array($method,$test)){
            } else {
                redirect("login");      
            }
        }            
        date_default_timezone_set('Asia/Calcutta');
        $this->load->model('User');
        $this->load->model('Lead');
        $this->load->model('Lead_assignment');   
    }

    public function refresh_leads(){
        $this->index(1);
    }

    public function refresh_lead_rows(){
        $data = array();
        if($this->input->post('order_by'))
            $data = array('order_by' => $this->input->post('order_by'),'set_order'=>$this->input->post('set_order'));

        $data['leads'] = $this->Lead->leadsList($data);
        $data['status'] =$this->Lead->getLeadStatus();
        echo $this->load->view('lead/listing_rows',$data);    
    }

    public function index($ajax_request =0,$data=array()) {
        unset($_SESSION);
        $data['leads'] = $this->Lead->searchWithParameter($data);
        //data['status'] =$this->Lead->getLeadStatus();
        $data['total_leads'] = $this->Lead->get_total_lead_count();
        $data['per_page_entries'] = 50;
        if($ajax_request)
            echo $this->load->view('lead/listing',$data);
        else 
          $this->load->main_template('lead/listing',$data);
    }

    function saveLead(){
        $lead_id = $this->input->post('hd_lead_id');
        $lead_from = $this->input->post('lead_from');
        $landline=$this->input->post('landline');
        $mobile_number=$this->input->post('mobile_number');
        $alternate_name = $this->input->post('alternate_name');
        $alternate_mobile=$this->input->post('alternate_mobile');
        $address=$this->input->post('address');
        $subject=$this->input->post('subject');
        $class=$this->input->post('class');
        $school=$this->input->post('school');
        $rate=$this->input->post('rate');
        $demo_time=strtotime($this->input->post('demo_time'));
        $preffered_gender=$this->input->post('preffered_gender');
        $pincodes =$this->input->post('lead_pincodes');
        $lead_source = $this->input->post('lead_source');
        $lead_remarks = $this->input->post('remarks');
        $student_gender = $this->input->post('student_gender');
        if($lead_id){
            $data =array("lead_from" => $lead_from,
                        "landline" => $landline,
                        "mobile" => $mobile_number,
                        "alternate_name" => $alternate_name,
                        "alternate_mobile" => $alternate_mobile,
                        "address" => $address,
                        "subject" =>$subject,
                        "lead_class" =>$class,
                        "school" => $school,
                        "rate" => $rate,
                        "preffered_gender" => $preffered_gender,
                        "demo_time" => $demo_time,
                        "pincodes" => $pincodes,
                        "source_id" => $lead_source,
                        "remarks" => $lead_remarks,
                        "other_refrence" => $this->input->post("other_refrence"),
                        "student_gender" => $student_gender );
        
           $this->Lead->update_record($data,$lead_id);
           
        }
        else {
            $data =array("lead_from" => $lead_from,
                        "landline" => $landline,
                        "mobile" => $mobile_number,
                        "alternate_name" => $alternate_name,
                        "alternate_mobile" => $alternate_mobile,
                        "address" => $address,
                        "subject" =>$subject,
                        "lead_class" =>$class,
                        "school" => $school,
                        "rate" => $rate,
                        "preffered_gender" => $preffered_gender,
                        "demo_time" => $demo_time,
                        "created_date" => time(),
                        "pincodes" => $pincodes,
                        "source_id" => $lead_source,
                        "remarks" => $lead_remarks,
                        "other_refrence" => $this->input->post("other_refrence"),
                        "student_gender" => $student_gender  );
            
            $this->Lead->insert_record($data);
        }

        if($this->input->post("btn_save_search")){
            $data =array("pincodes" => $pincodes,
                        "subjects" => $subject);
            echo $this->load->view('tutor/index',$data);
        } else {
            unset($_SESSION);
            $this->searchLeads();    
        }
        
    }

    function getLeadDetail(){
        $lead_id = $this->input->post('lead_id');
        $detail['detail'] = $this->Lead->getDetail($lead_id);
        $detail['assignment'] = $this->Lead_assignment->getLeadAssignment($lead_id);
        if($detail['detail']->demo_time)
            $detail['lead_demo_time'] = array("demotime" => date("d F y h:i A",$detail['detail']->demo_time));
        else 
            $detail['lead_demo_time'] = 0;

        echo json_encode($detail);
        exit;
    }

    function deleteLead(){
        $lead_id = $this->input->post("lead_id");
        $this->Lead->delete_record($lead_id);
        $this->index(1);
    }

    /* Lead Assignment */
    public function leadWiseAssignmentView($lead_id){
        $data['assignments'] = $this->Lead_assignment->getLeadAssignment($lead_id);
        $data['lead_id'] = $lead_id;
        return $this->load->view('lead/lead_assignment_view',$data);
    }
    
    public function manage_lead_assignment(){
        $data = array("reply_from"=>$this->input->post("reply_from"),
                    "report"=>$this->input->post("report"),
                    "status" => $this->input->post("status"),
                    "assignment_id" => $this->input->post("assignment_id"),
                    "lead_id" => $this->input->post("lead_id")
                    );
        $this->load->view('lead/lead_assignment_form',$data);
    }

    public function saveLeadAssignment(){
        $lead_id = $this->input->post("hd_lead_id");
        $data = array("reply_from" => $this->input->post("reply_from"),
                    "report" => $this->input->post("report"),
                    "status" => $this->input->post("status"),
                    "lead_id" => $lead_id 
                    );
        $assignment_id = $this->input->post("assignment_id");
        if($assignment_id)
            $this->Lead_assignment->update_assignment($assignment_id,$data);
        else 
            $this->Lead_assignment->insert_assignment($data);

        echo $this->leadWiseAssignmentView($lead_id);
    }
    function deleteLeadAssignment(){
        $assignment_id = $this->input->post("assignment_id");
        $lead_id = $this->input->post("lead_id");

        $data = array("assignment_id" => $assignment_id);
        $this->Lead_assignment->delete_assignment($data);
        echo $this->leadWiseAssignmentView($lead_id);
    }

    function bulkDelete(){
        $lead_ids = $this->input->post("lead_delete");
        $this->Lead->bulkDelete($lead_ids);
        $this->index(1);
    }

    function getLeadAssignmentDetail(){
        $lead_id = $this->input->get('lead_id');
        echo $this->leadWiseAssignmentView($lead_id);
    }

    function searchLeads(){



        // $search_start=strtotime($this->input->post('lead_search_start'));
        // $search_end=strtotime($this->input->post('lead_search_end'));
        // $status=$this->input->post('lead_search_status');
        // $condition = array("search_start" => $search_start ,"search_end" => $search_end,"lead_status" => $status);
        // $data['leads'] = $this->Lead->searchWithParameter($condition);
        // $data['status'] =$this->Lead->getLeadStatus();
        
        // echo $this->load->view('lead/listing_rows',$data);
        //if(!empty($this->input->post('lead_search_start')))
            $data['search_start']=strtotime($this->input->post('lead_search_start'));
        //if(!empty($this->input->post('lead_search_end')))
            $data['search_end'] = strtotime($this->input->post('lead_search_end'));
        //if(!empty($this->input->post('lead_search_status')))
            $data['status'] = $this->input->post('lead_search_status');
        //if(!empty($this->input->post('page_no')))
            $data['page_no'] = $this->input->post('page_no');
            if($this->input->post("lead_search_status"))
                $_SESSION['lead_search_status'] = $this->input->post("lead_search_status");
            else 
                $_SESSION['lead_search_status'] = "";
            
            if($this->input->post('order_by')){
                $data['order_by'] = $this->input->post('order_by');
                $data['set_order'] = $this->input->post('set_order');
            }
                
        $data['leads'] = $this->Lead->searchWithParameter($data);
        echo $this->load->view('lead/listing_rows',$data);     


    }

    function resetLeadSearch(){
        unset($_SESSION);
        $this->searchLeads();           
    }

    function saveJustDialLeads(){
        $postdata = file_get_contents("php://input"); 
        $data = print_r($postdata,true);
        $file_path = "./cimage/justdial.txt";
        file_put_contents($file_path, $data);
        echo "Data Posted Successfully";
    }

    function displayJusdialLead(){
        $file_path = "./cimage/justdial.txt";
        $data = file_get_contents($file_path);
        echo $data;
    }

    function testapi(){
        $data = array();
        echo $this->load->view('lead/test_api_form',$data);  
    }
    function updatLeadStatus(){
        $lead_id = $this->input->post("lead_id");
        $status_id = $this->input->post("status_id");
        $data = array("lead_status" => $status_id);
        $this->Lead->update_record($data,$lead_id);
    }

    function getLeadsPageWise(){
        $page = $this->input->post('page_no');
        $data = array("page_no"=> $page,"per_page_record" =>50);
        $data['leads'] = $this->Lead->leadsList($data);
        $data['status'] =$this->Lead->getLeadStatus();
        echo $this->load->view('lead/listing_rows',$data);
    }

}