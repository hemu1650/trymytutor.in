<?php
class Tutor
{
    private $tutor_id;
	private $name;
	private $hourly_rate;
	private $paid_member;
	private $messge_state;
	private $reg_date;
	private $mobile;

	
	public function getPhoneNumber(){
		$firstLetter = substr( $this->mobile, 0, 1 );
        $countryCodeAppended = $firstLetter === "+";
		if($countryCodeAppended){
			return $this->mobile . "";
		}else{
		    return "+91".$this->mobile;
		}
	}
	public function getTutorId(){
		return $this->tutor_id;
	}
	public function getName(){
		return $this->name;
	}
	public function getHourlyRate(){
		return $this->hourly_rate;
	}
	public function getRegDate(){
		return $this->reg_date;
	}
	public function getMobile(){
		#echo $this->mobile;
		return $this->mobile;
	}
}