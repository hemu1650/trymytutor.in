<?php
class clsdatascraping
{
	# use for form elements
	var $action;
	var $dataScrapingStart;
	var $dataScrapingEnd;
	
	#use for scraping data
	var $schoolName;
	var $postalAddress;
	var $pinCode;
	
	# use for listing scrapped data
	var $arrScrappedData;
	
	function clsdatascraping()
	{
		# use for form elements
		$this->action 				= "";
		$this->dataScrapingStart 	= "";
		$this->dataScrapingEnd 		= "";
		
		#use for scraping data
		$this->schoolName 			= "";
		$this->postalAddress 		= "";
		$this->pinCode 				= "";
		
		# use for listing scrapped data
		$this->arrScrappedData 	= array();
	}
	
	function setGetVars()
	{
	}
	
	function setPostVars()
	{
		if(isset($_POST['clsdatascraping_action'])) $this->action 				= trim($_POST['clsdatascraping_action']);
		if(isset($_POST['clsdatascraping_start'])) 	$this->dataScrapingStart 	= trim($_POST['clsdatascraping_start']);
		if(isset($_POST['clsdatascraping_end'])) 	$this->dataScrapingEnd 		= trim($_POST['clsdatascraping_end']);
	}
	
	function pageDataScraping()
	{
		$this->setGetVars();
		$this->setPostVars();
		
		if(isset($this->action) && $this->action == "DataScrapingOfSchool")
		{
			$this->processDataScrapingOfSchool();
		}
	}
	
	function processDataScrapingOfSchool()
	{
		if($this->dataScrapingStart > 0 && $this->dataScrapingEnd > 0)
		{
			for($i=$this->dataScrapingStart;$i<=$this->dataScrapingEnd;$i++)
			{
				$url 	= "http://cbseaff.nic.in/SchoolDir/appviewdir.aspx?affno=";
				$url 	.= $i;
				$html 	= file_get_contents($url);
				
				$this->parseTable($html);
				$url = '';
			}
		}
	}
	
	function parseTable($html)
	{
		if(isset($html) && trim($html) != '')
		{
			$regExpTable 	= "/<table.*?>.*?<\/[\s]*table>/s";
			$regExpTR 		= "/<tr.*?>(.*?)<\/[\s]*tr>/s";
			$regExpTD 		= "/<td.*?>(.*?)<\/[\s]*td>/s";
			
			$tableData 	= array();
			$trData 	= array();
			$tdData 	= array();
			
			preg_match($regExpTable,$html,$tableData);
			
			if(is_array($tableData) && count($tableData) > 0)
			{
				if(isset($tableData[0]) && trim($tableData[0]) != '')
				{
					preg_match_all($regExpTR,$tableData[0],$trData);
					
					if(is_array($trData[0]) && count($trData[0]) > 0)
					{
						foreach($trData[0] as $data)
						{
							preg_match_all($regExpTD,$data,$tdData);
							
							if(is_array($tdData) && count($tdData) > 0)
							{
								if(isset($tdData[1][0]) && isset($tdData[1][1]))
								{
									$firstTDInnerText 	= trim(strip_tags($tdData[1][0]));
									$secondTDInnerText 	= trim(strip_tags($tdData[1][1]));
									
									if($firstTDInnerText == 'Name of Institution')
										$this->schoolName = $secondTDInnerText;
									if($firstTDInnerText == 'Postal Address')
										$this->postalAddress = $secondTDInnerText;
									if($firstTDInnerText == 'Pin Code')
										$this->pinCode = $secondTDInnerText;
								}
							}
						}
							
						$this->insertSchoolData();
						
						$this->schoolName 		= "";
						$this->postalAddress 	= "";
						$this->pinCode 			= "";
					}
				}
			}
		}
	}
	
	function insertSchoolData()
	{
		if($this->schoolName != "" && $this->postalAddress != "" && $this->pinCode != "")
		{
			$this->arrScrappedData[] = array(
												"school_name" 		=> $this->schoolName,
												"postal_address" 	=> $this->postalAddress,
												"pincode" 			=> $this->pinCode,
										);

			
			// echo $query = "INSERT IGNORE INTO 
			// 			schools 
			// 		  SET 
			// 			school_name 	= '".addslashes($this->schoolName)."',
			// 			postal_address 	= '".addslashes($this->postalAddress)."',
			// 			pincode 		= '".$this->pinCode."'";
		}
	}
}
?>