<?php

function dbconnection() {

    try {

      require_once(ABSPATH . 'wp-config.php');
      
    $dbhost = DB_HOST;
    $dbname= DB_NAME; 
    $dbuser = DB_USER; 
    $dbpass = DB_PASSWORD; 

    $connec = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass); 
    //$connec = new PDO("mysql:host=DB_HOST;dbname=DB_NAME", $dbuser, $dbpass); 

  }catch (PDOException $e) 
   {
        echo "Error : " . $e->getMessage() . "<br/>";
        return; 
       //die(); 
    } 

return $connec;
}


?>