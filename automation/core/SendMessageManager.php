<?php

interface MessageSender
{
    public function sendMessageToTutee($message, $recipient): bool;
    public function sendMessageToTutor($message, $recipient): bool;
	public function sleep();

}

class UltraMsg implements MessageSender
{
	private  $tuteeApiKey;
    private  $tuteeInstanceId;
    private  $tutorApiKey;
    private  $tutorInstanceId;
    private  $testModeNumber;
	private  $waitTime;

    public function __construct($config)
    {
		$this->tuteeApiKey = $config["ultraMsg.tutee.apiKey"];
        $this->tuteeInstanceId = $config["ultraMsg.tutee.instanceId"];
        $this->tutorApiKey = $config["ultraMsg.tutor.apiKey"];
        $this->tutorInstanceId = $config["ultraMsg.tutor.instanceId"];
		$this->waitTime = $config["ultraMsg.wait.time"];
        $this->testModeNumber = $config["message.test.mode.number"];
    }

    public function sendMessageToTutee( $message,  $recipient): bool{
         return $this->sendMessage($message,$recipient,$this->tuteeApiKey, $this->tuteeInstanceId);
    }
    public function sendMessageToTutor( $message,  $recipient): bool{
        return $this->sendMessage($message,$recipient,$this->tutorApiKey, $this->tutorInstanceId);
    }
	public function sleep(){
		sleep($this->waitTime);
	}


    public function sendMessage( $message,  $to,  $apiKey,  $instanceId): bool{
        if (!empty($this->testModeNumber)) {
            echo "Testing Mode On";
            $message="Testing. Actual receipient [phoneNo]".$to." Msg:-".$message;
            $to=$this->testModeNumber;
          }
        $params=array('token' => $apiKey,
						'to' => $to,
						'body' => $message,
						'priority' => '1',
						'referenceId' => '',
						'msgId' => '',
						'mentions' => '');
		$curl = curl_init();
		curl_setopt_array($curl, array(CURLOPT_URL => "https://api.ultramsg.com/".$instanceId."/messages/chat",
	  									CURLOPT_RETURNTRANSFER => true,
										  CURLOPT_ENCODING => "",
										  CURLOPT_MAXREDIRS => 10,
										  CURLOPT_TIMEOUT => 30,
										  CURLOPT_SSL_VERIFYHOST => 0,
										  CURLOPT_SSL_VERIFYPEER => 0,
										  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
										  CURLOPT_CUSTOMREQUEST => "POST",
										  CURLOPT_POSTFIELDS => http_build_query($params),
										  CURLOPT_HTTPHEADER => array(
											"content-type: application/x-www-form-urlencoded"),
										));

		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);

		if ($err) {
		  #echo "cURL Error #:" . $err;
		  return false;	
		} else {
		  #echo $response;
		  return true;
		}
	}
}

// Vendor B implementation (similar to VendorA, using Vendor B's logic)
class TextMeBot implements MessageSender
{
	
    private  $tuteeApiKey;
    private  $tutorApiKey;
    private  $testModeNumber;
	private  $waitTime;


    public function __construct($config)
    {
		$this->tuteeApiKey = $config["textmebot.tutee.apiKey"];
        $this->tutorApiKey = $config["textmebot.tutor.apiKey"];
		$this->waitTime = $config["textmebot.wait.time"];
        $this->testModeNumber = $config["message.test.mode.number"];
    }
    public function sendMessageToTutee( $message,  $recipient): bool{
        return $this->sendMessage($message,$recipient,$this->tuteeApiKey);
    }
   public function sendMessageToTutor( $message,  $recipient): bool{
       return $this->sendMessage($message,$recipient,$this->tutorApiKey);
    }
	public function sleep(){
		sleep($this->waitTime);
	} 
    public function sendMessage( $message,  $to,  $apiKey): bool{
        if (!empty($this->testModeNumber)) {
            #echo "Testing Mode On";
            $message="Testing. Actual receipient [phoneNo]".$to." Msg:-".$message;
            $to=$this->testModeNumber;
          }
		$encodedMessage= urlencode($message);
		#echo "encoded message $encodedMessage";
		$finalMessage = str_replace("%5Cn", "%0A",$encodedMessage);
		#echo "final message $finalMessage";
		$url="http://api.textmebot.com/send.php?recipient=".$to."&apikey=".$apiKey."&text=".$finalMessage;
		#echo $url;
		if($curl = curl_init()){
		curl_setopt_array($curl, array(
		  CURLOPT_URL => $url,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_SSL_VERIFYHOST => 0,
		  CURLOPT_SSL_VERIFYPEER => 0,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
			"content-type: application/x-www-form-urlencoded"),
		));
			$response = curl_exec($curl);
			$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
			$err = curl_error($curl);
			curl_close($curl);
			#echo "Output:".$response; 
			return (int) $status;
		}else{
			echo "message failed";
		    return false;
		}
	}
	
}

// Message sender class
class MessageDispatcher
{
	
    private  $sender;

    public function __construct($config)
    {
        $selectedVendor = $config["message.vendor"];
        #echo $selectedVendor;
        // Instantiate the appropriate vendor based on configuration
		switch ($selectedVendor) {
			  case 'UltraMsg':
				$this->sender = new UltraMsg($config);
				#echo ' UltraMsg selected ';
				break;
			  case 'TextMeBot':
				$this->sender = new TextMeBot($config);
				#echo ' TextMeBot selected ';
				break;
		      default :
				$this->sender = new UltraMsg($config);
				#echo ' Default selected ';
				break;
		}
    }

    public function getMessageSender()
    {
       return $this->sender;
    }
}
