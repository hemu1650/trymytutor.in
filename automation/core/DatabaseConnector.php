<?php

class DatabaseConnector{
		#establish db connection
		private $servername;
		private $username;
		private $password;
		private $port;
		private $dbname;


    public function __construct($config)
    {
		$this->servername = $config["servername"];
        $this->username = $config["username"];
        $this->password = $config["password"];
        $this->port = $config["port"];
        $this->dbname = $config["dbname"];
    }
	
	public function getConnection(){
		$conn = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname", $this->username, $this->password);
		// set the PDO error mode to exception
		$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		#echo "Connected successfully";
		return $conn;
	}
}
