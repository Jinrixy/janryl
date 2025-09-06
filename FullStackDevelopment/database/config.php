<?php
class Database 
   {
     private $HostName = "localhost";
     private $UserName = "root";
     private $Password = "";
     private $DatbaseName = "atms_db";


     protected = $conn;

     public function __construct()
     {
         $this->conn = new mysqli(
                        $this->HostName,
                        $this->UserName,
                        $this->Password,
                        $this->DatbaseName
         );

         if($this->conn->connection_errno)
         {
            die("Connection Failed: " . $this->conn->connection_errno);
         }
            


     }

     public function get connection()
     {
        return $this->conn;
     }

   }

?>