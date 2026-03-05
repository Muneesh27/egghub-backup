<?php 

session_start();
//  define('DB_SERVER', '35.201.30.98'); 
//  define('DB_USERNAME', 'root');  
//  define('DB_PASSWORD', 'Venolin@hacked'); 
//  define('DB_DATABASE', 'egghub_database'); 
 
//  $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE); 

$servername = "localhost";
$username = "root";
$password = "Venolin@hacked";
$dbname = "egghub_database";
// Create connection
$db = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

?>