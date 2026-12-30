<?php
require_once 'core/SendMessageManager.php';
require_once 'core/DatabaseConnector.php';
require_once 'tutor/Tutor.php';
require_once 'tutor/TutorService.php';

$config = parse_ini_file("config.properties");



try {
	$conn = (new DatabaseConnector($config))->getConnection();
#fetch leads
  #fetch leads which created in last 24 hrs and are in new state
	$messageDispatcher=new MessageDispatcher($config);
	$service=new TutorService($config);
	#print_r($messageDispatcher);
    $sender=$messageDispatcher->getMessageSender();
	#print_r($sender);
    $configurable_period = $config["new.tutor.scan.period"];
	$time_period_ago = time() - $configurable_period; 
	#echo $time_period_ago."new period";
	$stmt = $conn->prepare("SELECT * FROM `tutors` WHERE reg_date >= $time_period_ago and hourly_rate = 99 and message_state=0 or message_state=1");
    $stmt->execute();

    // set the resulting array to associative
	foreach ($stmt->fetchAll(PDO::FETCH_CLASS,'Tutor') as $row) {
	//Assumption: DB has correct phone numbers	
	#echo "parsing message";	
    $message=$service->newRegistrationMessage($row);
	#echo $lead_message;
	$phone=$row->getPhoneNumber()."";
	$testModeNumber = $config["tutor.complete.message.test.mode.number"];
    if (!empty($testModeNumber)) {
         echo "Cronjob Testing Mode On";
         $lead_message="ARN [phoneNo]".$phone." Msg:-".$message;
         $phone=$testModeNumber;
         }		
	$messageSent = $sender->sendMessageToTutor($message,$phone);
		if($messageSent){
			//Mark lead status
			$updateSql = "UPDATE tutors SET message_state = 2 WHERE tutor_id =".$row->getTutorId();
			#echo "\n [".$updateSql."]";
			$updateStmt = $conn->prepare($updateSql);
			$updateStmt->execute();
			
			$deleteSql = "delete from incomplete_tutor WHERE  mobile =".$row->getPhoneNumber();
			#echo "\n [".$updateSql."]";
			$deleteStmt = $conn->prepare($deleteSql);
			$deleteStmt->execute();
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
	$messageSent=$sender->sendMessageToTutor("...","+918510916320");
	echo $messageSent;

#close connection
     $conn=null;
	
} catch(PDOException $e) {
	echo "Connection failed: " . $e->getMessage();
}


