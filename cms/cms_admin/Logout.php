<?php 
 
 session_start();
 $username = $_SESSION['username']; 
 
 unset($_SESSION['username']); 
 session_destroy(); 
 header("location: index.php"); 
 exit();
 
 if(!isset($_SESSION['username'])) 
 {
 
 header("location:index.php");
 }
?>