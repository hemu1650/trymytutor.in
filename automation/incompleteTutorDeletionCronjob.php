<?php
require_once 'core/SendMessageManager.php';
require_once 'core/DatabaseConnector.php';
require_once 'tutor/Tutor.php';
require_once 'tutor/TutorService.php';

$config = parse_ini_file("config.properties");

try {
	$conn = (new DatabaseConnector($config))->getConnection();
#fetch all tutors whose registration is incomplete
	$configurable_period = $config["new.incomplete.tutor.delete.period"];
	$time_period_ago = time() - $configurable_period; 
	$grace_period_config = $config["new.tutor.grace.period"];
	$grace_period = time() - $grace_period_config; 
	$selectSql = "SELECT * FROM `tutors` WHERE hourly_rate = 0 AND reg_date >= $time_period_ago AND reg_date < $grace_period";
	$stmt = $conn->prepare($selectSql);
	#echo $selectSql;
    $stmt->execute();
    #echo "selection done";
	
	$insertSql = "INSERT IGNORE INTO incomplete_tutor(mobile,name,reg_date,email) VALUES ";
	$insertQueryValue="";
	$deleteSql = "DELETE FROM tutors where mobile in (";
	$deleteQueryValues="";
    // set the resulting array to associative
	$tutors=$stmt->fetchAll(PDO::FETCH_CLASS,'Tutor') ;
	foreach ($tutors as $row) {
		        #echo $row->getPhoneNumber();
		    	$insertQueryValue = $insertQueryValue.
					"('".$row->getMobile()."','".$row->getName()."',".$row->getRegDate().",'".$row->email."'),";
				#echo $insertQueryValue;
		    	$deleteQueryValues =$deleteQueryValues.$row->getMobile().",";
    }
	if($tutors){
				#insert into incomplete tutor
				$insertSql=$insertSql.rtrim($insertQueryValue, ',');
				echo($insertSql);
				#echo " insertion starts";
				$insertStmt = $conn->prepare($insertSql);
				$insertStmt->execute();
				#echo " insertion done";

				#delete from tutors table
				$deleteSql=$deleteSql.rtrim($deleteQueryValues,',').")";
				$deletetStmt = $conn->prepare($deleteSql);
				#echo $deleteSql;
				$deletetStmt->execute();
	}
	echo "Done";

#close connection
     $conn=null;
	
} catch(PDOException $e) {
	echo "Connection failed: " . $e->getMessage();
}


