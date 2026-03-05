<html>
<body>

<?php 
include "DBConnection.php"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') 
{ 
    
    if (empty($_POST['username']) || empty($_POST['password'])) 
    { 
        
        echo 
        "Incorrect username or password"; 
        // header("location: UserProfile.php");
    } 

    $inUsername = $_POST["username"]; 
    $inPassword = $_POST["password"]; 
    $sql_stmt = "SELECT * FROM admin_users where user_name='".$inUsername. "' and password='".$inPassword. "'"; 
    $result = mysqli_query($db,$sql_stmt); 
    
    while ($row = mysqli_fetch_array($result)) {
        $username = $row['user_name'];
        $password = $row['password'];
    }
 
    if ($inUsername==$username && $inPassword==$password) 
    {
        $_SESSION['username']=$inUsername; 
        header("location: dashboard.php"); 
    }
    else
    {
        header("location: index.php");
        
    } 
 } 
       ?>
 </body> 
 </html>