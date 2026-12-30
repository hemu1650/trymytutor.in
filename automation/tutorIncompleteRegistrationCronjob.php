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
    $configurable_period = $config["new.incomplete.tutor.scan.period"];
	$time_period_ago = time() - $configurable_period; 
	#echo $time_period_ago."new period";
	$selectstmt="SELECT * FROM `incomplete_tutor` WHERE (message_sent_date < from_unixtime($time_period_ago) or message_sent_date is null) AND reg_date >= $time_period_ago";
	#echo $selectstmt;
	$stmt = $conn->prepare($selectstmt);
    $stmt->execute();

    // set the resulting array to associative
	foreach ($stmt->fetchAll(PDO::FETCH_CLASS,'Tutor') as $row) {
	//Assumption: DB has correct phone numbers	
	#echo "parsing message";	
    $message=$service->newRegistrationMessage($row);
	#echo $lead_message;
	$phone=$row->getPhoneNumber()."";
	$testModeNumber = $config["tutor.incomplete.message.test.mode.number"];
    if (!empty($testModeNumber)) {
         echo "Cronjob Testing Mode On";
         $lead_message="ARN [phoneNo]".$phone." Msg:-".$message;
         $phone=$testModeNumber;
         }		
	$messageSent = $sender->sendMessageToTutor($message,$phone);
		if($messageSent){
			//Mark lead status
			$message_counter = $row->message_counter +1;
			$updateSql = "UPDATE incomplete_tutor SET message_sent_date = '".date("Y:m:d H:i:s",time())."', message_counter= ".$message_counter." WHERE mobile =".$row->getMobile();
			echo "\n [".$updateSql."]";
			$updateStmt = $conn->prepare($updateSql);
			$updateStmt->execute();
		    $sender->sleep();
		}
    }
	echo "Done";

#Flow
	$messageSent=$sender->sendMessageToTutor("..","+918510916320");
	echo $messageSent;

#close connection
     $conn=null;
	
} catch(PDOException $e) {
	echo "Connection failed: " . $e->getMessage();
}


