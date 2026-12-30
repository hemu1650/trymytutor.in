<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	function __construct()
	{
       // session_start();
        parent::__construct(); 
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  
         date_default_timezone_set('Asia/Calcutta');
		$this->load->model('Lead');
	}
	function getStartAndEndDate($week, $year) {
	  $dto = new DateTime();
	  $dto->setISODate($year, $week);
	  $ret['week_start'] = $dto->format('d-m-Y');
	  $dto->modify('+6 days');
	  $ret['week_end'] = $dto->format('d-m-Y');
	  return $ret;
	}
	function index(){

		$leadobj = new Lead();
		$lastsevendays = $leadobj->getLast7DaysLeads();
		$weekleads = $leadobj->getLast4WeeksLeads();

		$lastfourweekleads = array();
		$current_week_no = date('W');
		$current_week_no++;
		$last_4week_array = array();
		for($i = $current_week_no ; $i >= $current_week_no-5 ; $i--) {
			$temp = $this->getStartAndEndDate($i,date('Y'));
			$last_4week_array[$i] = $temp['week_start']." - ".$temp['week_end'];
		}
		// exit();
		$lasttwelvemonths = $leadobj->getLast12MonthsLeads();
		$sourcewise_lead = $leadobj->sourcewiseLead();

		$othersourcewise_lead = $leadobj->otherSourcewiseLead();

		$datewiseconfirm_lead = $leadobj->datewiseConfirmLead();

		$datewiselast4week_lead = $leadobj->datewise4WeeksLeads();

		$datewsielas12month_leads = $leadobj->datewiseLast12MonthsLead();

		$data = array(	"lastsevendays" => $lastsevendays,
						"lastfourweekleads" => $weekleads,
						"lasttwelvemonths" => $lasttwelvemonths,
						"last_4week_array" => $last_4week_array,
						"sourcewise_lead" => $sourcewise_lead,
						"othersourcewise_lead" => $othersourcewise_lead,
						"datewiseconfirm_lead" => $datewiseconfirm_lead,
						"datewiselast4week_lead" => $datewiselast4week_lead,
						"datewsielas12month_leads" =>$datewsielas12month_leads );
		
		$this->load->main_template('dashboard/index',$data);
	}

	function getDaywiseUserWiseList($user_name){
		$leadobj = new Lead();
		$lastsevendays = $leadobj->getLast7DaysLeads($user_name);
		echo json_encode($lastsevendays);
	}

	
}