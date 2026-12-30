c/<?php

class LeadService
{
	
	private $messageTemplate;

	public function __construct($config)
    {
        $this->messageTemplate = "Hi,This is regarding your inquiry about [edu_board] [lead_class] [subject] tutor for [lead_from]. Please confirm a day & time arrange your first one-on-one class with our experienced [subject] teacher. Also, let us know your hourly fee budget range?          \n TryMyTutor.com";
        #print_r($config);
		#echo $this->messageTemplate;
 
    }
	public function newLeadArrivalMessage($lead){
		#echo "Processing template";
		#echo "{".$this->messageTemplate."}";
		#echo "lead ".$lead->getLeadFrom();
		$placeholders = array(
			"[lead_from]",
			"[edu_board]",
			"[lead_class]",
			"[school]",
			"[subject]"
		);

		// Values to replace placeholders with
		$replacements = array(
			$lead->getLeadFrom(),
			$lead->getEduBoard(),
			$lead->getLeadClass(),
			$lead->getSchool(),
			$lead->getSubject()
		);

// Replace placeholders with actual values
		$parsedMessage = str_replace($placeholders, $replacements, $this->messageTemplate);	
		#echo "parsed message [".$parsedMessage."]";
		return $parsedMessage;
		       
	}
}
