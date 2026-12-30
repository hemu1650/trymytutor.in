<?php
class Tutor_model extends CI_Model{
	function __construct()
    {
        // Call the Model constructor
        parent::__construct();
    }

	public function insert_record($data){
		$this->db->insert('tutors', $data);
        return $this->db->insert_id();
	}
	public function update_record($tutor_id=0, $data = array()){
		if($tutor_id){
			$this->db->update('tutors', $data, array('tutor_id' => $tutor_id));   
			return $tutor_id;
		}
		else 
			return 0;
       
	}
	public function get_detail($tutor_id=0,$fields=''){
        if($fields){
            $this->db->select($fields);
            $cond_array = array('tutor_id'=>$tutor_id);
        } else {
            $cond_array = array('tutor_id'=>$tutor_id);
        }

        $query =$this->db->get_where('tutors',$cond_array);
        return $query->row(1); 
    }
	/* Tutor Skill  table*/
	function get_tutor_selected_subject($tutor_id){
        $query = $this->db->query("SELECT TutorSkill.skill_id,Skill.skill_name from 
        							tutors as Tutor 
        							LEFT JOIN tutor_skills as TutorSkill on Tutor.tutor_id = TutorSkill.tutor_id
        							LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id 
        							where 1=1 and Skill.skill_name!='' and Tutor.tutor_id=".$tutor_id);
        return $query->result_array();       
    }

    /* Tutor area table */
    function update_tutor_areas($data){
    	
    	$this->db->insert_batch('tutor_areas', $data); 
    }

    function filter_tutor_data($subject_list,$area_list,$gender,$hourlyrate_start,$hourlyrate_end,$membership_status,$english_fluency,$tutor_name,$tutor_id,$mobile_no,$priority,$private_vehicle,$address_pincode,$page_no,$per_page_entries,$area_range,$area_latitude,$area_longitude,$subject_ids,$search_experience_from,$search_experience_to){
        $distancewithpincode = array();
        $tutor_in_pincodes = '';
        if(!empty($area_range) && $area_range > 0 && !empty($area_latitude) && !empty($area_longitude)) {
            $coords = array('latitude' => $area_latitude, 'longitude' => $area_longitude);
            $radius = $area_range;
            $sql = "SELECT area_name,pincode,area_id, ( 6371 * acos( cos( radians( {$coords['latitude']} ) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians( {$coords['longitude']} ) ) + sin( radians( {$coords['latitude']} ) ) * sin( radians( latitude ) ) ) ) AS distance FROM area_pincode HAVING distance <= {$radius} ORDER BY distance";
            $query = $this->db->query($sql);
            $results =  $query ->result_array();

            if(!empty($results)){
                foreach ($results as $result) {
                   $pincodes[] =  $result['area_id'];
                   $distancewithpincode[$result['area_id']] = $result['distance'];
                }
            } else {
                $pincodes = array();
            }
            $pincodes = array_unique($pincodes);
            $tutor_in_pincodes = implode(',',$pincodes);
        }
        //print_r($tutor_in_pincodes);
        $sql = "SELECT COALESCE(AreaName.area_name, Tutor.area_name, '') as tutor_area_name,Tutor.*,";
      //  $sql .="group_concat(Skill.skill_name) as skill_list,";        $sql .="group_concat(Pincode.area_name) as preffered_area_list,";
         $sql .="group_concat(DISTINCT CONCAT_WS(' - ',Education.degree,Education.specialization) SEPARATOR '|' ) as degree_list";
        $sql .=" from tutors as Tutor ";
        if(!empty($subject_ids)){
            foreach($subject_ids as $subject_id){
                $subject_cond[] =" TutorSkill.skill_id in (".$subject_id.")";
            }
            $sql .=" LEFT JOIN tutor_skills as TutorSkill on Tutor.tutor_id = TutorSkill.tutor_id ";//" and (".implode(" or ",$subject_cond).")";
        }
         // $sql .=" LEFT JOIN skills as Skill on TutorSkill.skill_id = Skill.skill_id";
        $sql .=" LEFT JOIN tutor_areas as PrefferedAreas on PrefferedAreas.tutor_id = Tutor.tutor_id";
        $sql .=" LEFT JOIN area_pincode as Pincode on Pincode.area_id=PrefferedAreas.area_id";
        $sql .=" LEFT JOIN area_pincode as AreaName on AreaName.area_id=Tutor.area_id";
        $sql .=" LEFT JOIN tutor_educations as Education on Education.tutor_id = Tutor.tutor_id";
        $sql .=" where 1=1 ";
        if(is_numeric($hourlyrate_start) && is_numeric($hourlyrate_end)){
            $sql .=" and hourly_rate BETWEEN ".$hourlyrate_start." and ".$hourlyrate_end;
        }
        if(is_numeric($search_experience_from) && is_numeric($search_experience_to) && ($search_experience_from > 0 || $search_experience_to < 40)){
            $sql .=" and (".date('Y')."-Tutor.teaching_since) BETWEEN ".$search_experience_from." and ".$search_experience_to;
        }
        if($tutor_name){
            $sql .= " and Tutor.name like '%".$tutor_name."%'";
        }
        if($tutor_id){
            $sql .= " and Tutor.tutor_id = ".$tutor_id;
        }
        if($mobile_no){
            $sql .= " and (Tutor.mobile like '%".$mobile_no."%' or Tutor.alternate_mobile like '%".$mobile_no."%' )";
        }
        if(!empty($subject_ids)){
            $sql .=" and (";
            foreach($subject_ids as $subject_id){
                $sub_sql[] =" TutorSkill.skill_id in (".$subject_id.")";
            }        
            $sql .=" ".implode(" or ", $sub_sql)." )";    
        }
        if($gender)
            $sql .=" and Tutor.gender='".$gender."'";

        if(!empty($membership_status)){
            if($membership_status == 1)
                $sql .=" and Tutor.paid_member=1"; // Paid
            else if($membership_status == 2)
                $sql .=" and Tutor.paid_member=0"; // Not Paid 
        }

        if($english_fluency){
            if($english_fluency == "Good")
                $sql .=" and Tutor.english_fluency='Good'"; 
            if($english_fluency == "Average")
                $sql .=" and Tutor.english_fluency='Average'"; 
            if($english_fluency == "Poor")
                $sql .=" and Tutor.english_fluency='Poor'"; 
        }
        // if($priority){
        //     $sql .=" and Tutor.priority=".$priority; 
        // }
        if($private_vehicle){
            $sql .=" and Tutor.commuting_method LIKE '%PR%' ";    
        }

        // Search by Residential Area (supports Google Places formatted address or direct area name/pincode)
        if(!empty($address_pincode)){
            $search_val = trim($address_pincode, ", \t\n\r\0\x0B");
            if (!empty($search_val)) {
                $parts = array_filter(array_map('trim', explode(',', $search_val)));
                $first_part = !empty($parts) ? $parts[0] : $search_val;
                
                $pincode_term = '';
                if (preg_match('/\b([0-9]{6})\b/', $search_val, $m)) {
                    $pincode_term = trim($m[1]);
                }
                
                $esc_full = $this->db->escape_like_str($search_val);
                $esc_first = $this->db->escape_like_str($first_part);

                $resi_cond = "(
                    Tutor.area_name LIKE '%".$esc_full."%' 
                    OR Tutor.area_name LIKE '%".$esc_first."%'
                    OR Tutor.physical_address LIKE '%".$esc_full."%' 
                    OR Tutor.physical_address LIKE '%".$esc_first."%'
                    OR Tutor.address_pincode LIKE '%".$esc_full."%'
                    OR Tutor.address_pincode LIKE '%".$esc_first."%'
                    OR AreaName.area_name LIKE '%".$esc_full."%'
                    OR AreaName.area_name LIKE '%".$esc_first."%'
                    OR AreaName.pincode LIKE '%".$esc_full."%'";
                
                if (count($parts) > 1) {
                    $second_part = $parts[1];
                    if (!in_array(strtolower($second_part), array('india', 'delhi', 'new delhi'))) {
                        $esc_second = $this->db->escape_like_str($second_part);
                        $resi_cond .= " OR Tutor.area_name LIKE '%".$esc_second."%' OR Tutor.physical_address LIKE '%".$esc_second."%' OR AreaName.area_name LIKE '%".$esc_second."%'";
                    }
                }

                if (!empty($pincode_term)) {
                    $esc_pin = $this->db->escape_like_str($pincode_term);
                    $resi_cond .= " OR Tutor.address_pincode LIKE '%".$esc_pin."%' OR AreaName.pincode LIKE '%".$esc_pin."%'";
                }
                $resi_cond .= ")";
                $sql .= " and " . $resi_cond;
            }
        }

        // Search by Preferred Areas
        if(!empty($area_list)){
            $pref_val = trim($area_list, ", \t\n\r\0\x0B");
            if(!empty($pref_val)){
                $esc_pref = $this->db->escape_like_str($pref_val);
                $sql .= " and (Pincode.area_name LIKE '%".$esc_pref."%' OR Pincode.pincode LIKE '%".$esc_pref."%')";
            }
        }

        if(!empty($tutor_in_pincodes)){
            $sql .=" and Tutor.area_id in (".$tutor_in_pincodes.")";
        }

        $sql .=" group by Tutor.tutor_id order by Tutor.paid_member DESC,Tutor.tutor_id DESC";
        $total_tutor_sql = $sql;
        if(empty($page_no)){
          $page_no= 1;
        
          $sql.=" LIMIT 0,".$per_page_entries;
          // echo $sql; die; 

        } else {
          $page_no = $page_no-1;
          $entry_start_with = $page_no * $per_page_entries;

          $sql.=" LIMIT ".$entry_start_with.",".$per_page_entries;
        }
        
// echo $sql;
// exit;
        $total_result_query = $this->db->query($total_tutor_sql);
        $query = $this->db->query($sql);
        $total_tutors_array = $total_result_query -> result_array();
        $total_tutor_count  = count($total_tutors_array);
        $result = array('total_search_result' => $total_tutor_count ,
                        'pagewise_result' => $query->result_array(),
                        'distancepincodes' => $distancewithpincode
                        );
        return $result;
    }

    function get_filtered_tutors($search_term){
        $query =  $this->db->query("select tutor_id,name,mobile,paid_member,short_link from tutors where name LIKE '%".$search_term."%' or mobile LIKE '%".$search_term."%' order by name ASC");   
        $results = $query->result_array();
        $tutors = array();
        foreach($results as $result){
            $membership = "";
            if($result['paid_member']){
                $membership = "[Verified]";
            }
            $data_arr = array('detail' => $result['name']." (".$result['mobile'].")".$membership,
                                'tutor_id' => $result['tutor_id'],
                                'name_number' => $result['name']." (".$result['mobile'].") ".$result['short_link']);
            $tutors[] = $data_arr;
        }
        return $tutors;
    }

    function checkTutorExist($mobile_no){
        $this->db->where('mobile',$mobile_no);
        $query = $this->db->get('tutors');
        return $query->num_rows();
    }

    function get_tutor_list($rows,$order){
        $query = $this->db->query("SELECT * from tutors where 1=1 order by tutor_id ".$order." LIMIT 0,15");
        return $query->result_array();      
    }

    function getTotalTutorCount(){
        return $this->db->count_all('tutors');
    }
    public function bulkDelete($tutor_id){
        $sql = "delete from tutors where tutor_id=".$tutor_id;
        $this->db->query($sql);
        $this->Zone->delete_tutor_areas($tutor_id);
        $data = array('tutor_id' => $tutor_id);
        $this->db->delete("tutor_skills",$data);
        $this->db->delete("tutoring_experiences",$data);
        $this->Tutor_payment_collection->delete_record($data);
        $this->Organization_Experience_model->delete_record($data);
        $this->Tutor_Education_model->delete_record($data);
    }
    public function getTutorAreaDetail($tutor_id){

    }
    public function getTutorResiAreaDetail($tutor_id){
        $query = $this->db->query("SELECT Tutor.area_id,AreaPincode.area_name,AreaPincode.pincode from tutors as Tutor LEFT JOIN area_pincode as AreaPincode on AreaPincode.area_id=Tutor.area_id where Tutor.tutor_id=".$tutor_id);
        return $query->result_array();
    }

    public function getLeadAssignmentStaticsForTutor($tutor_id){
        $query = $this->db->query("SELECT GROUP_CONCAT(status) as status_list,YEAR(DATE_FORMAT(FROM_UNIXTIME(assignment_dt) , '%Y-%m-%d' ))  as year from lead_assignments  
            where lead_assignments.tutor_id=".$tutor_id." group by YEAR( DATE_FORMAT( FROM_UNIXTIME( assignment_dt) , '%Y-%m-%d' ) )");

        return $query->result_array();
    }

    public function getTutorPerformance($tutor_id){
        $tutor_ids = implode(',',$tutor_id);
        $result = array();
        if(!empty($tutor_ids)){
            $query = $this->db->query("SELECT group_concat(status) as status_list,tutor_id from lead_assignments where tutor_id IN (".$tutor_ids.") and status IN (2,3,4,5,8) group by tutor_id");
            $result =  $query->result_array();
        }

        $payment_hrs = array();
        if(!empty($tutor_ids)){
            $query = $this->db->query("SELECT SUM(payment_hours) as payment_hr,tutor_id from tutor_payment_collections where tutor_id IN (".$tutor_ids.") group by tutor_id");
            $payment_hrs =  $query->result_array();
        }

        $tutor_payment_hr= array();
        foreach($payment_hrs as $payment){
            $tutor_payment_hr[$payment['tutor_id']] = $payment['payment_hr'];
        }

        $assignment_performance = array();
        foreach($result as $res){
            $tmp_arr = explode(",",$res['status_list']);
            $status_arr = array_count_values($tmp_arr);
            $conf = isset($status_arr[3])?$status_arr[3]:0;
            $assignment_performance[$res['tutor_id']]['confirmed'] = $conf;
            $assign = isset($status_arr[5])?$status_arr[5]:0;
            $assignment_performance[$res['tutor_id']]['demo_given'] = $assign;
            $assignment_performance[$res['tutor_id']]['not_confirm'] = count($tmp_arr)-$conf-$assign;
            $assignment_performance[$res['tutor_id']]['payment_hour'] =  isset($tutor_payment_hr[$res['tutor_id']])?$tutor_payment_hr[$res['tutor_id']]:0;

        }
        return $assignment_performance;
    }
} 
?>