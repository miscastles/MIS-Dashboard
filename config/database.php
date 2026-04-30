<?php
  class Database {
    // DB Params

    // **** Local Connection
    private $host = '127.0.0.1:3306';
    private $db_name = 'miscastlesdb';
    private $username = 'miscastles';
    private $password = 'G@X0_Fg.wae]';
    private $conn;

    // DB Connect
    public function connect() {

      $this->conn = null;

      try
      {
        $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password, 
        array(
            PDO::MYSQL_ATTR_LOCAL_INFILE => 1, // Enable LOAD DATA LOCAL INFILE
            PDO::ATTR_TIMEOUT => 3600, // Set connection timeout to 3600 seconds (1 hour)
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION) // Enable exceptions for error handling
        );
        
        //$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //echo 'Connected to database successfully.';
      }
      catch(PDOException $e)
      {
        echo 'Connection Error: ' . $e->getMessage();
      }

      return $this->conn;
    }
  }
?>