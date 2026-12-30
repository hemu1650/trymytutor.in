<?php

class TutorService
{
	
	private $incompleteMessageTemplate;
	private $registeredMessageTemplate;
	

	public function __construct($config)
    {
        $this->registeredMessageTemplate = "Hi [name] [salutation], You have a wonderful profile. Thank you for signing in. \nWe have a dedicated team to work for you. We manage your profile personally to make it attractive to Parents & Students. We have 1-on-1 online and offline tutoring opportunities for you. Our dedicated Relationship Executive will regularly be in touch to guide you throughout the journey. Looking forward to working with you.\n \n To start with us, STEP-2 for you is to read our terms & get a few formalities \ndone as soon as possible. Please Read our complete terms here on this link; https://TryMyTutor.com/procedure\n \nWe're excited to onboard you in our team of tutors";
        $this->incompleteMessageTemplate = "Hello [name] [salutation] 🙋🏻‍♂️\n \nYou were trying to create a tutor profile with us on TryMyTutor.com but it was left incomplete, please try completing it again here. \n\nI will guide you as we go;\nStep-1; Help us understand you; Fill out a form here;-\nClick https://TryMyTutor.com/tutor \n\n\n# Write Hi, to make the link clickable if it is not.\n# Please Don't refresh the webpage & dont go back while filing the form, fill it all in one go.\"# Inform us here for step-2 after completing the form.";
 
    }
	public function newRegistrationMessage($tutor){
		#echo "Processing template";
		#echo "{".$this->incompleteMessageTemplate."}";
		#echo "tutor ".$tutor->getName();
		$placeholders = array(
			"[name]",
			"[salutation]"
		);
		
		$genderSalutation = "";
		if(!empty($tutor->gender)){
		  $genderSalutation= $tutor->gender=="F"?"Mam":"Sir"; 
		}

		// Values to replace placeholders with
		$replacements = array(
			$tutor->getName(),
			$genderSalutation
		);

		// Replace placeholders with actual values
		$messageTemplate=$this->registeredMessageTemplate;
		if($tutor->getHourlyRate() == 0){
			$messageTemplate=$this->incompleteMessageTemplate;
		}
		$parsedMessage = str_replace($placeholders, $replacements, $messageTemplate);	
		#echo "parsed message [".$parsedMessage."]";
		return $parsedMessage;       
	}
}
