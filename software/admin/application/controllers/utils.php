<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Utils extends CI_Controller {

	function __construct()
    {
        session_start();
        if(empty($_COOKIE['tmt_login_user']))
            redirect("login");  

        parent::__construct();     
        date_default_timezone_set('Asia/Calcutta');
		$this->load->model('Area_pincode');
		$this->load->model('Tutor_model');
		$this->load->model('Tutor_Education_model');	
		$this->load->model('Organization_Experience_model');	
		$this->load->model('Tutoring_Experience_model');	
		$this->load->library('PHPExcel');
		$this->load->model('Utility');
		$this->load->model('Skill');
		$this->load->model('User');		
		$this->load->model('School');		
		$this->load->model('Lead');		
		$this->load->library('clsdatascraping');
		$this->load->library('googleurlapi');
	}
	function index(){
		User::checkLogin();

		$paths = get_included_files();
		print_r($paths);
	}

	function import_areas(){ 
		User::checkLogin();

		$excelFile = "./js/pin-east.xlsx";

		$objReader = PHPExcel_IOFactory::createReader('Excel2007');
		$objPHPExcel = $objReader->load($excelFile);

		//Itrating through all the sheets in the excel workbook and storing the array data
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $arrayData[$worksheet->getTitle()] = $worksheet->toArray();
		}
		$prepare_data = array();
		echo "<pre>";
		echo $ctr = 0;
		foreach ($arrayData['Ghaziabad'] as $key => $value) {
			$area_names = explode(",", $value[1]);
			foreach($area_names as $area){
				if(!empty($area)){
					$data = array("area_name" => ucwords($area), "pincode" => $value[0],"zone_id" =>0 ,"city_id" => 5);
					array_push($prepare_data,$data);
					$ctr++;
				}
			}
		}
		$this->db->insert_batch('area_pincode', $prepare_data); 
		echo "Total added ".$ctr;

	exit;
	}

	public function importTutors(){
		User::checkLogin();        
        $query = $this->db->get_where('settings', array('key' => 'div_between_user'));
        $result = $query->result();
        $data = array('div_between_user' => $result[0] -> value);
        $this->load->main_template('tutor/import_tutor',$data);
    }
    function doImport(){
    	try{
    		
    		User::checkLogin();
    		$this->db->trans_start();
	    	$skill_list_array = $this->Skill->get_skill_list();
	    	$skill_list = array();
	    	foreach ($skill_list_array as $key => $value) {
	    		$skill_list[$value['skill_name']] =  $value['skill_id'];
	    	}
	    	
			$excelFile = "./js/subject_final.xlsx";
	    	//$result = $this->validateExcelSheet($_FILES['choose_import_tutors']);

	    	$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			$objPHPExcel = $objReader->load($excelFile);
	    
	    		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
				    $subjectData = $worksheet->toArray();
				    //$arrayData[$worksheet->getTitle()] = $worksheet->toArray(); to get one by one sheet
				}
			//print_r($subjectData);
			$Subject_list_array = array();
			foreach ($subjectData as $value) {
				$software_subject_list_array[$value[0]] = array("cat_1" => $value[1],
											"cat_2" => $value[2],
											"cat_3" => $value[3],
											"cat_4" => $value[4],
											"cat_5" => $value[5],
											"cat_6" => $value[6]);
			}

			// Subject list prepared now start excel sheet work 

			$excelFile = "./js/area_pincode.xlsx";
	    	//$result = $this->validateExcelSheet($excelFile);

	    	$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			$objPHPExcel = $objReader->load($excelFile);
	    
			foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
			    $areaData = $worksheet->toArray();
			    //$arrayData[$worksheet->getTitle()] = $worksheet->toArray(); to get one by one sheet
			}
			 echo "<pre>";
			// print_r($areaData);	
			// exit;
			$pincode_list = $this->Area_pincode->getAreaPincodeList();
			// print_r($pincode_list);
			// exit;
			$area_list = array();
			foreach ($areaData as $area) {
				$area_name = trim(ucwords($area[0]));
				$area_list[$area_name] = $area[3];
			}
			// echo "<pre>";
			// print_r($area_list);
			// Area List Fetched

	    	$excelFile = $_FILES['choose_import_tutors']['tmp_name'];
	    	$result = $this->validateExcelSheet($_FILES['choose_import_tutors']);

	    	$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			$objPHPExcel = $objReader->load($excelFile);
	    	if($result){
	    		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
				    $arrayData = $worksheet->toArray();
				    //$arrayData[$worksheet->getTitle()] = $worksheet->toArray(); to get one by one sheet
				}
				// echo "<pre>";
				// print_r($arrayData);
				// exit;
				$tutor_array = array();
				foreach ($arrayData as $key => $value) {
					$tutor_array[$value[0]][] =$value; 
				}
				// echo "<pre>";
				//  print_r($tutor_array);
				// exit;
				$ctr = 0;
				foreach ($tutor_array as $tutors) {
					$result = $this->Tutor_model->checkTutorExist($tutors[0][6]);
					if ($result == 0){
						$subject_ids = array();
						$temp_mobile_no = 0;
						$temp_tutor_id = 0;
						foreach ($tutors as $tutor) {
								//$temp_mobile_no = $tutor[6];
						    	if(is_numeric($tutor[6]) && !empty($tutor[6]) && $temp_mobile_no !=$tutor[6] ){
						    		$temp_mobile_no = $tutor[6];
							    	$name = $tutor[1];
							    	$mobile = $tutor[6];
							    	echo $area_pincode = trim(ucwords($tutor[3]));
							    	$gender = $tutor[2];
							    	if($gender == "Female")
							    		$gender = "F";
							    	else if($gender == "Male")
							    		$gender = "M";

							    	$address = $tutor[3];
							    	
							    	$experience = $tutor[8];
							    	$experience = str_replace("yr","", $experience);
							    	$final_experience = date('Y');
							    	if($experience)
							    		$final_experience = date('Y')-$experience;

							    	$membership = $tutor[9];
							    	$paid_member = 0;
							    	if($membership>0)
							    		$paid_member = 1;

							    	// $english = $tutor[19];
							    	// if($english == "Average")
							    	// 	$eng_fluency = "Average";

							    	$hourly_rate = 0;
						    		if(!empty($tutor[11])){ 
						    			$hourly_rate = $tutor[11];
						    		}
						    		if(!empty($tutor[12])){ 
						    			$hourly_rate = $tutor[12];
						    		}
						    		if(!empty($tutor[13])){ 
						    			$hourly_rate = $tutor[13];
						    		}
						    		if(!empty($tutor[14])){ 
						    			$hourly_rate = $tutor[14];
						    		}
						    		if(!empty($tutor[15])){ 
						    			$hourly_rate = $tutor[15];
						    		}
						    		if(!empty($tutor[16])){ 
						    			$hourly_rate = $tutor[16];
							    	}
							    	if(!empty($area_list[$area_pincode])){
							    		//$area_id = $area_list[$area_pincode]+1;
							    		$area_name =$area_list[$area_pincode]; // $pincode_list[$area_id]['pincode'];
							    	}
							    	else 
							    		$area_name = "";

									$data = array("name" => $name,
												"mobile" => $mobile,
												"gender" => $gender,
												"teaching_since" => $final_experience,
												"paid_member" => $paid_member,
												"physical_address" => $address,
												"hourly_rate" => $hourly_rate,
												"area_id" => $area_name
												);
									print_r($data);
									$tutor_id = $this->Tutor_model->insert_record($data);
									$temp_tutor_id = $tutor_id;
									$qualification = $tutor[7];
									$qualification_arr = explode(",", $qualification);
									foreach ($qualification_arr as $qualification ) {
										$data = array('tutor_id' => $tutor_id,
									                    'degree' => $qualification
													);

								        $this->Tutor_Education_model->insert_record($data);
									}
									$ctr++;
				 					$teaching_zone = $tutor[10];
									$pincodes = array();
									if($teaching_zone == "Delhi_South")
										$pincodes = array(110020,110025,110044,110047,110048,110065,110076,110003,110013,110014,110019,110024,110049,110016,110017,110021,110022,110023,110029,110030,110062,110068,110037,110038,110057,110061,110066,110067,110070,110074);
				 					if($teaching_zone == "Delhi_Central")
										$pincodes = array(110060,110055,110012,110011,110008,110006,110004,110002,110001);
									if($teaching_zone == "Delhi_North")
										$pincodes = array(110084,110054,110052,110036,110033,110009,110007);
									if($teaching_zone == "Delhi_East")
										$pincodes = array(110031,110051,110091,110092,110096,110032,110053,110093,110094,110095);
									if($teaching_zone == "Delhi_West")
										$pincodes = array(110010,110018,110026,110027,110043,110045,110046,110058,110059,110063,110064,110072,110073,110075,110077,110078,110082,110083,110087,110015,110028,110071,110041);
									if($teaching_zone == "Noida")
										$pincodes = array(201008,201301,201302,201303,201304,201305,201307,201309,201310,203131,203135,203141,203155,203201,203202,203203,203207,203208,203209,201306,201308);
									if($teaching_zone == "Gurgoan")
										$pincodes = array(121104,122001,122002,122003,122004,122006,122008,122009,122010,122011,122015,122016,122017,122018,122050,122051,122101,122102,122103,122104,122105,122106,122107,122108,122211,122508,123003,123413,123414,123502,123504,123505,123506);					
									if($teaching_zone == "Faridabad")
										$pincodes = array(121001,121002,121003,121004,121005,121006,121007,121008,121009,121010,121011,121101,121103,121106);
									if($teaching_zone == "Ghaziabad")
										$pincodes = array(201001,201002,201003,201004,201005,201007,201009,201010,201011,201012,201013,201014,201016,201102,201201,201204,201206,245101,245201,245301,245304);
									
									$data = array();
									foreach($pincodes as $area_id){
							    		$data[] =  array('tutor_id' =>$tutor_id,
											      	'area_id' => $area_id 
										   		);
						    		}

						    		$this->Tutor_model->update_tutor_areas($data);
						    		unset($data);
				    		
						    	} // Validate fro valid number
						    	if($temp_mobile_no == $tutor[6] && $temp_tutor_id > 0 ) {
						    		$subject_name = $tutor[17];
						    		$total_subject_list = array();
						    		if(!empty($subject_name)){ 
							    		if(!empty($tutor[11])){ // category 1 
							    			if(!empty($software_subject_list_array[$subject_name]['cat_1']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_1'];
							    		}
							    		if(!empty($tutor[12])){ // category 2
							    			if(!empty($software_subject_list_array[$subject_name]['cat_2']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_2'];
							    		}
							    		if(!empty($tutor[13])){ // category 3 for 9th and 10th  
							    			if(!empty($software_subject_list_array[$subject_name]['cat_3']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_3'];
							    		}
							    		if(!empty($tutor[14])){ // category 4 for 11th and 12th 
							    			if(!empty($software_subject_list_array[$subject_name]['cat_4']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_4'];
							    		}
							    		if(!empty($tutor[15])){ // category 5 for graduation
							    			if(!empty($software_subject_list_array[$subject_name]['cat_5']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_5'];
							    		}
							    		if(!empty($tutor[16])){ // category 6 for post graduation	
							    			if(!empty($software_subject_list_array[$subject_name]['cat_6']))
							    				$total_subject_list[] = $software_subject_list_array[$subject_name]['cat_6'];
							    		}
							    	}

							    	$final_subject_tutor_teach = implode(",",$total_subject_list);
							    	
							    	$final_arr = explode(",", $final_subject_tutor_teach);
							    	//echo "<pre>";
							    	//print_r($final_arr);
							    	foreach ($final_arr as $subject) {
							    		if(!empty($skill_list[trim($subject)]))
							    			$subject_ids[$skill_list[trim($subject)]] = $skill_list[trim($subject)];
							    	}
							    	//echo $tutor_id."===".implode(",",$subject_ids)."<br/>";
							    	
							    	//print_r($subject_ids);
							    	//if($temp_tutor_id){
							    	$skill_string = "";
							    	
							    	$subjects = array();
					                foreach($subject_ids as $skill){
					                	$data = array("tutor_id" => $temp_tutor_id,
					                				"skill_id" => $skill);
					                	$this->db->insert('tutor_skills', $data);
					                   // $subjects[] = "(".$temp_tutor_id.",".$skill.")";
					                }
					            }
					                //print_r($subjects);
					                // $insert_subject = implode(",",$subjects);
					                // $result = $this -> Skill -> associate_skill_with_tutor($insert_subject,$temp_tutor_id); 
								//}
						}
					}
				} // Foreach of array end
				echo "Total Tutors Imported: ".$ctr."<br/>\n";
				$url = base_url()."utils/importTutors";
				echo "<a class='btn' href='$url'>Import Another</a>";
				$this->db->trans_commit();
	    	}
	    	else 
	    		echo "Please upload only valid excel sheet having (.xlsx) extension";   
	   	} catch( DBException $e ) {
	       // $this->db->trans_rollback();
	        echo "Error in saving";
	        // on error
	    } 	
    }

    function addAddressPincodeToTutors(){
		
		print_r($area_list);
    }

    function validateExcelSheet($file_data){
		$temp = explode(".", $file_data["name"]);
		$extension = end($temp);
		if($extension == "xlsx")
			return true;
		else 
			return false;

    }
    function schoolsDataScrap(){
    	$clsdatascraping = new clsdatascraping();
		$clsdatascraping->pageDataScraping();	
    	$data = array( 'dataScrapingStart' => $clsdatascraping->dataScrapingStart,
    					'dataScrapingEnd' => $clsdatascraping->dataScrapingEnd,
    					'arrScrappedData' => $clsdatascraping->arrScrappedData);

    	$school_data = $clsdatascraping->arrScrappedData;
    	if(!empty($school_data)){
    		foreach($school_data as $scrapedData)
				{
					$this->School->insert_record($scrapedData);	
				}
    		
    	}
    	
    	//$clsdatascraping->arrScrappedData
    	 $this->load->main_template('utils/cbse_school_data_scrap',$data);	
    }
    function repair_subjects(){
    	$query = $this->db->query("select tutor_id from tutors where tutor_id BETWEEN 1 and 100000");
    	$tutors_data = $query -> result_array();
	$count = 0;
    	foreach ($tutors_data as $tutor) {
    		$query = $this->db->query("select tutor_subject_id from tutor_skills where 1=1 and tutor_id=".$tutor['tutor_id']." group by tutor_id,skill_id");
	    	$results = $query->result_array();
	    	$subjects = array();
	    	foreach($results as $result){
	    		$subjects[] = $result['tutor_subject_id'];
	    	}
	    	$subject_ids = implode(",",$subjects);
	    	if(!empty($subject_ids )){
	    		$query = $this->db->query("delete from tutor_skills where tutor_subject_id not in (".$subject_ids.")  and tutor_id =".$tutor['tutor_id']);
				$count++;
	    	}
	    	
    		# code...
    	}
	echo $count;
	echo "Removed Duplicate successfully";
    }
    public function correct_lat_long(){
		$excelFile = "./js/corrected_lat_long.xlsx";
    	$objReader = PHPExcel_IOFactory::createReader('Excel2007');
		$objPHPExcel = $objReader->load($excelFile);
    		print_r($objPHPExcel);
		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
		    $areaData = $worksheet->toArray();
		}
		print_r($areaData);
		$Subject_list_array = array();

		$pincode_list = $this->Area_pincode->getAreaPincodeList();
		$pincodes_in_sw = array();
		foreach ($pincode_list as $pincode) {
			$pincodes_in_sw[$pincode['area_name']] = $pincode['area_id'];
		}

		$ctr = 0;
		foreach ($areaData as $areadetail) {
			$area_id = trim($areadetail[4]);
			$data = array(
					"latitude" => $areadetail[1],
					"longitude" => $areadetail[2]
					);
			
			if(!empty($area_id)){
				$result = $this->Area_pincode->update_record($area_id,$data);
				$ctr++;
			}			
		}
		echo "Total areas updated: ".$ctr;
		exit;
    }

    function deleteAllTutors(){
    	if($_COOKIE['tmt_login_level'] == 1) { 
    		User::checkLogin();
    		$this->db->empty_table('tutors');
    		echo "All tutors deleted successfully";
    	}
    }

    function getMobileDetailFromExtension(){
    	echo "!111";
    	exit;
    	$lead_id = (int)$this->input->get('extn');
    	$this->db->select('mobile, alternate_mobile, landline');
		$query = $this->db->get_where('leads',array("lead_id" => $lead_id));
		$result = $query ->row();

		$data = array("extension" => $this->input->get('extn'),
						"mobile" => $result-> mobile,
						"landline" => $result -> landline ,
						"alternate_mobile" => $result -> alternate_mobile );

		echo json_encode($data);
    	exit;
    }

    public function tutorscrap(){
    	$CI = &get_instance();
		$this->webdb = $CI->load->database('webdb', TRUE);
        $this->webdb->select('*');
		$query = $this->webdb->get_where('tutor',array());
		$result = $query ->result_array();

		$query = $this->webdb->get_where('skills',array());
		$web_subjects = $query ->result_array();

		//$CI = &get_instance();
		//$this->db = $CI->load->database('default', TRUE,100,0);
		$subject_mapping = array();
		foreach ($web_subjects as $key => $w_subject) {
			$this->webdb->select('*');
			$query = $this->webdb->get_where('skills',array("skill_name" => trim($w_subject['skill_name']) ));
			$sw_subject = $query ->row();
			if(!empty($sw_subject)){
				$subject_mapping[$w_subject['skill_id']] = $sw_subject->skill_id;
			}
		}
		// Tutor wise skills 
		$this->webdb->select('*');
		$query = $this->webdb->get_where('tutor_skills',array());
		$web_tutorwise_subject = $query ->result_array();
		$final_web_tutorwise_subject = array();
		
		foreach ($web_tutorwise_subject as $key => $subject) {
			$final_web_tutorwise_subject[$subject['tutor_id']][] = $subject['skill_id'];
		}

		$ctr = 0;
		
		foreach ($result as $res) {  // Website Data
			
			if(!empty($res['sms_alert_no'])){
				$CI = &get_instance();
				$this->db = $CI->load->database('default', TRUE,100,0);
				$this->db->select('*');
				$query = $this->db->get_where('tutors',array("mobile" => $res['sms_alert_no']));
				$sw_tutor_info = $query ->row();
				$tutor_id = 0;
				$flg_add_edu_exp_info = 0;
				if(empty($sw_tutor_info)){
					
				 	$gender = '';
					if($res['gender'] > 0){
						if($res['gender'] == 1)
							$gender = "M";
						else if($res['gender'] == 2)
							$gender = "F";
					}
					$flg_add_edu_exp_info = 1;

					$proifile_pic = "";
					// if(!empty($res['avatar'])){
					// 	if(file_exists('../../avatar/'.$res['avatar'])) {
					// 		$path_parts = pathinfo($res['avatar'])
					// 		$proifile_pic = $sw_tutor_info->tutor_id.'-'.time().'.'.$path_parts['extension'];
					// 		rename('../../avatar/'.$res['avatar'],'../../avatar1/'.$proifile_pic);
					// 	}
					// }

					$data = array("name" => $res['full_name'],
								"mobile" => $res['sms_alert_no'],
								"gender" => $gender,
								"email"  => $res['email'],
								"dob"	 => strtotime($res['birthdate']),
								"alternate_mobile" => $res['alternate_mobile'],
								"teaching_since" => $res['teaching_since'],
								"student_taught" => $res['student_taught'],
								"hourly_rate" => $res['hourly_rate'],
								"about_tutor" => $res['about_tutor'],
								"from_website_flg" =>1,
								"website_tutor_id" => $res['id'],
								"profile_pic_name" => $proifile_pic
								);
					
					$tutor_id = $this->Tutor_model->insert_record($data);
					if(isset($final_web_tutorwise_subject[$res['id']])) {
						foreach ($final_web_tutorwise_subject[$res['id']] as $key => $skill_id) {
							if(isset($subject_mapping[$skill_id]))
								$query =  $this->db->query("Insert into tutor_skills (tutor_id,skill_id) VALUES (".$tutor_id.",".$subject_mapping[$skill_id].")"); 
							//$this->Skill->insert_record($skill_data);
						}
					}
					// Areas 
					if($res['covering_areas'] != ""){
						$web_areas = explode(",",$res['covering_areas']);
						foreach ($web_areas as $key => $area) {
							if(is_numeric($area))
								$query =  $this->db->query("Insert into tutor_areas (tutor_id,area_id) VALUES (".$tutor_id.",".$area.")"); 
						}
					}

					echo "New -------- Website id ".$res['id']."  - tutor id ".$tutor_id."<br />";

				} else {

					$proifile_pic = "";
					// if(!empty($res['avatar'])){
					// 	if(file_exists('../../avatar/'.$res['avatar'])) {
					// 		$proifile_pic = $sw_tutor_info->tutor_id.'-'.time().'.jpg';
					// 		rename('../../avatar/'.$res['avatar'],'../../avatar1/'.$proifile_pic);
					// 	}
					// }

					$data = array(
								"about_tutor" => $res['about_tutor'],
								"profile_pic_name" => $proifile_pic,
								"from_website_flg" =>1,
								"website_tutor_id" => $res['id']
								);

					$this->Tutor_model->update_record($sw_tutor_info->tutor_id,$data);	
					$tutor_id = $sw_tutor_info->tutor_id;
					echo "Website id ".$res['id']."  - tutor id ".$sw_tutor_info->tutor_id."<br />";
					if($sw_tutor_info->paid_member == 0)
						$flg_add_edu_exp_info = 1;
				}
				// Education and experience information which is general for add or update
				//print_r($sw_tutor_info);

				if($flg_add_edu_exp_info == 1){

					$CI = &get_instance();
					$this->webdb = $CI->load->database('webdb', TRUE);
					$this->webdb->select('*');
					$query = $this->webdb->get_where('tutor_educations',array('tutor_id' => $res['id']));
					$web_tutor_educations = $query ->result_array();

					$query = $this->webdb->get_where('exp_organization',array('tutor_id' => $res['id']));
					$web_tutor_exp_organization = $query ->result_array();

					$query = $this->webdb->get_where('private_tutor_experiences',array('tutor_id' => $res['id']));
					$web_tutor_exp_tutoring = $query ->result_array();

					$CI = &get_instance();
					$this->db = $CI->load->database('default', TRUE,100,0);

					foreach($web_tutor_educations as $key => $education){
						$education = (object)$education;
						$data = array(  "degree" => $education->level,
                            "specialization" => $education->specialization,
                            "university" => $education->level,
                            "passout_year" => $education->level,
                            "tutor_id" => $tutor_id
                        );
                        $this->Tutor_Education_model->insert_record($data);
					} 

					foreach($web_tutor_exp_organization as $key => $organization){
						$organization = (object)$organization;
						$data = array(  "organization_name" => $organization->school_uni,
                            "designation" => $organization->designation,
                            "tutor_id" => $tutor_id,
                            "teaching_year" => $organization->end_year
                        );
                        $this->Organization_Experience_model->insert_record($data);
					} 
					foreach($web_tutor_exp_tutoring as $key => $tutoring){
						$tutoring = (object)$tutoring;
						$data = array('tutor_id' => $tutor_id,
			    				'subject_class' => $tutoring->subject_taught,
			    				'remarks' => $tutoring->remarks,
			    				'school' => $tutoring->school
			    		);
			    	
			    		$this->Tutoring_Experience_model->insert_record($data);
			    	}
				}					        
			}			
		}
    }

    public function tutorscrapProfilePic(){
    	$CI = &get_instance();
		$this->webdb = $CI->load->database('webdb', TRUE);
        $this->webdb->select('*');
		$query = $this->webdb->get_where('tutor',array());
		$result = $query ->result_array();

		$ctr = 0;
		
		foreach ($result as $res) {  // Website Data
			
			if(!empty($res['sms_alert_no'])){
				$CI = &get_instance();
				$this->db = $CI->load->database('default', TRUE,100,0);
				$this->db->select('*');
				$query = $this->db->get_where('tutors',array("mobile" => $res['sms_alert_no']));
				$sw_tutor_info = $query ->row();
				$tutor_id = 0;
				$flg_add_edu_exp_info = 0;
				if(empty($sw_tutor_info)){
					
				} else {

					$proifile_pic = "";
					if(!empty($res['avatar'])){

						//if(file_exists('http://localhost/tmt-website/avatar/'.$res['avatar'])) {
							$path_parts = pathinfo($res['avatar']);
							$proifile_pic = $sw_tutor_info->tutor_id.'-'.time().'.'.$path_parts['extension'];
							rename('../../avatar/'.$res['avatar'],'avatar1/'.$proifile_pic);
							$data = array(
								"profile_pic_name" => $proifile_pic
								);
							echo $proifile_pic."<br />";
							$this->Tutor_model->update_record($sw_tutor_info->tutor_id,$data);	
							
						//}
					}

					
				}				        
			}			
		}
    }
    public function tutorscrapAddressInfo(){
    	$CI = &get_instance();
		$this->webdb = $CI->load->database('webdb', TRUE);
        $this->webdb->select('*');
		$query = $this->webdb->get_where('tutor',array());
		$result = $query ->result_array();

		$ctr = 0;
		
		foreach ($result as $res) {  // Website Data
			
			if(!empty($res['sms_alert_no'])){
				$CI = &get_instance();
				$this->db = $CI->load->database('default', TRUE,100,0);
				$this->db->select('*');
				$query = $this->db->get_where('tutors',array("mobile" => $res['sms_alert_no']));
				$sw_tutor_info = $query ->row();
				$tutor_id = 0;
				$flg_add_edu_exp_info = 0;
				if(empty($sw_tutor_info)){
					// for new entries
				} else {
					if($sw_tutor_info->physical_address == ''){
						$address = $res['address_line1'].",".$res['address_line2'].", ".$res['zip_code'];
						$data = array(
							"physical_address" => $address
							);
						echo $sw_tutor_info->tutor_id.'---------'.$address."<br />";
						$this->Tutor_model->update_record($sw_tutor_info->tutor_id,$data);	
					}					
				}				        
			}			
		}
    }

    function doSchoolImport(){
    	try{
    		$CI = &get_instance();
			$this->db = $CI->load->database('default', TRUE,100,0);
    		User::checkLogin();
    		$this->db->trans_start();
			$excelFile = "./js/crm-school.xlsx";
	    	
	    	$objReader = PHPExcel_IOFactory::createReader('Excel2007');
			$objPHPExcel = $objReader->load($excelFile);
    		foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
			    $schoolData = $worksheet->toArray();
			}
			
			$crm_map = array();
			foreach ($schoolData as $key => $school) {
				$temp = '';
				if(!empty($school[2]))
					$temp = "-".$school[2];

				$crm_map[$school[0]] = $school[1].$temp;
			}

			$this->db->select('school,lead_id');
			$query = $this->db->get_where('leads',"lead_id BETWEEN 1 AND 10000");
			$leads = $query ->result_array();
			$ctr = 0 ;
			foreach ($leads as $key => $lead) {
				if(isset($crm_map[trim($lead['school'])])){
					$data = array('school' => trim($lead['school']));
					$this->Lead->update_record($data,$lead['lead_id']);
					$ctr++;
				}
			}
			echo $ctr;
			// echo "<pre>";
			// print_r($leads);
			// print_r($crm_map);
			// echo "<\pre>";
			echo "completed";
			$this->db->trans_commit();
			exit(); 
	   	} catch( DBException $e ) {
	        echo "Error in saving";
	    } 	
    }

    function sms_template_view(){
    	$query = $this->db->query("select * from settings");
    	$data = $query -> result_array();
    	$final = array();
    	foreach($data as $d){
    		$final[$d['key']] = $d['value'];
    	}

    	$this->load->main_template('utils/sms_template',$final);
    }	

    function save_sms_template(){
    	$data = array();
    	$data['value'] = $this->input->post('sms_after_create_profile');
    	$this->db->update('settings', $data, array('id' => 2));   

    	$data['value']  = $this->input->post('sms_parent_callback');
    	$this->db->update('settings', $data, array('id' => 3));   

    	$data['value']  = $this->input->post('sms_via_lead_api');
    	$this->db->update('settings', $data, array('id' => 4)); 

    	$data['value']  = $this->input->post('sms_acknowledge_parent');
    	$this->db->update('settings', $data, array('id' => 5)); 

    	$data['value']  = $this->input->post('sms_lead_confirm_parent');
    	$this->db->update('settings', $data, array('id' => 6));    	

    	$data['value']  = $this->input->post('sms_teacher_via_api');
    	$this->db->update('settings', $data, array('id' => 7));    	   	

    	$data['value']  = $this->input->post('sms_office_address');
    	$this->db->update('settings', $data, array('id' => 8));   

    	$data['value']  = $this->input->post('sms_membership_request');
    	$this->db->update('settings', $data, array('id' => 9));   

    	$data['value']  = $this->input->post('sms_payment_request');
    	$this->db->update('settings', $data, array('id' => 10));

    	$data['value']  = $this->input->post('sms_parent_link');
    	$this->db->update('settings', $data, array('id' => 11));

    	$data['value']  = $this->input->post('sms_teacher_link');
    	$this->db->update('settings', $data, array('id' => 12));

    	$data['value']  = $this->input->post('sms_parent_for_tutotr_assigned');
    	$this->db->update('settings', $data, array('id' => 13));

    	$data['value']  = $this->input->post('sms_teacher_for_call');
    	$this->db->update('settings', $data, array('id' => 14));

    	$data['value']  = $this->input->post('payment_options_template');
    	$this->db->update('settings', $data, array('id' => 15));

    	$data['value']  = $this->input->post('sms_tutor_after_signup');
    	$this->db->update('settings', $data, array('id' => 16));    	 
    	
    	redirect('utils/sms_template_view');
    }

    function generateShortLink(){
    	//Create instance with key
		$key = 'AIzaSyCl7l68PuwS_jTYeIfBHc9b5WTYzMBAlR8';
		$googer = new GoogleURLAPI($key);

		// Test: Shorten a URL

		$query = $this->db->query("select tutor_id from tutors where short_link ='0' or short_link ='' limit 0,1000;  ");
    	$tutors = $query -> result_array();
 		$ctr = 1;

    	foreach($tutors as $tutor){
    		
    		$tutor_id = $tutor['tutor_id'];  
	        $url = "http://trymytutor.com/tutor/detail/".$tutor_id;
	        $shortlink = $googer->shorten($url);
	        $data = array();
	        $data["short_link"] = $shortlink;
        	$this -> Tutor_model -> update_record($tutor_id,$data);
        	$ctr++;
    	}
    	echo $ctr;
    }
}
?>