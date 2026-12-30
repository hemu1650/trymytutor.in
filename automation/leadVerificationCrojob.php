<?php
require_once 'core/SendMessageManager.php';
require_once 'core/DatabaseConnector.php';
require_once 'lead/Lead.php';
require_once 'lead/LeadService.php';

$config = parse_ini_file("config.properties");



try {
	$conn = (new DatabaseConnector($config))->getConnection();
#fetch leads
  #fetch leads which created in last 24 hrs and are in new state
	$messageDispatcher=new MessageDispatcher($config);
	$leadService=new LeadService($config);
	#print_r($messageDispatcher);
    $sender=$messageDispatcher->getMessageSender();
	#print_r($sender);
    $configurable_period = $config["new.lead.scan.period"];
	$time_period_ago = time() - $configurable_period; 
	#echo $time_period_ago."new period";
	$stmt = $conn->prepare("SELECT * FROM `leads` WHERE created_date >= $time_period_ago and lead_status = 1");
    $stmt->execute();

    // set the resulting array to associative
	foreach ($stmt->fetchAll(PDO::FETCH_CLASS,'Lead') as $row) {
	//Assumption: DB has correct phone numbers	
	#echo "parsing message";	
    $lead_message=$leadService->newLeadArrivalMessage($row);
	#echo $lead_message;
	$phone=$row->getPhoneNumber()."";
	$testModeNumber = $config["lead.message.test.mode.number"];
    if (!empty($testModeNumber)) {
         echo "Cronjob Testing Mode On";
         $lead_message="ARN [phoneNo]".$phone." Msg:-".$lead_message;
         $phone=$testModeNumber;
         }		
	$messageSent = $sender->sendMessageToTutee($lead_message,$phone);
		if($messageSent){
			//Mark lead status
			$updateSql = "UPDATE leads SET lead_status = 2 WHERE lead_id =".$row->getLeadId();
			#echo "\n [".$updateSql."]";
			$updateStmt = $conn->prepare($updateSql);
			$updateStmt->execute();
		    $sender->sleep();
		}
    }
	echo "Done";
	
	
  # Logic For TutorMessageCronjob for each lead fetch tutors
      #for each lead extract lead id
      # fetch subject, area pincode, lat and long and search
      #for each tutor send message
        #build a message
        #extract phone number
        #sleep logic
        #send message to the tutor
   #update the lead status to 0

#Flow
	$messageSent=$sender->sendMessageToTutee(".","+918510916320");
	echo $messageSent;

#close connection
     $conn=null;
	
} catch(PDOException $e) {
	echo "Connection failed: " . $e->getMessage();
}


