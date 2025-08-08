<?php

  class Database{

     private $server_name = "localhost";  //xampp and manp
     private $username = "root";  //default username
     private $password = "";  //no password for windows
     private $db_name ="the_company";
     protected $conn;

      public function __construct(){
            $this->conn = new mysqli($this->server_name, $this->username, $this->password,$this->db_name);

            if($this->conn->connect_error){
                die("Unable to connect to the database. " . $this->conn->connect_error);
            }
      }
  }

  
?>
