<?php
class Lead
{
    private $lead_id;
	private $subject;
	private $pincodes;
	private $mobile;
	private $lead_from;
	private $edu_board;
	private $lead_class;
	private $school;

	
	public function getPhoneNumber(){
		$firstLetter = substr( $this->mobile, 0, 1 );
        $countryCodeAppended = $firstLetter === "+";
		if($countryCodeAppended){
			return $this->mobile . "";
		}else{
		    return "+91".$this->mobile;
		}
	}
	public function getLeadId(){
		return $this->lead_id;
	}
	public function getSubject(){
		return $this->subject;
	}
	public function getPincode(){
		return $this->pincodes;
	}
	public function getLeadFrom(){
		return $this->lead_from;
	}
	public function getEduBoard(){
		return $this->edu_board;
	}
	public function getLeadClass(){
		return $this->lead_class;
	}
	public function getSchool(){
		return $this->school;
	}
	
}