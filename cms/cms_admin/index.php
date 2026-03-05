<?php
include "DBConnection.php";
?>
 
        

<!doctype html>

<head>
<link rel="icon" type="image/x-icon" href="/assets/images/logo/iconlogo.png">
    <script type="text/javascript">
 
function validate()
{
var username = document.login.username.value;
var password = document.login.password.value;
 
if (username==null || username=="")
{
  alert("Please enter username");
  return false;
}
else if (password==null || password=="")
{
  alert("Please enter password");
  return false;
}
}
</script>
<style>
 input[type=text], input[type=password] {
 background-color: #EEEEEE;
 border: none;
 color: black;
 width:auto;
 padding: 8px;
 text-decoration: none;
 margin: 4px 2px;
 /* cursor: pointer; */
}
 
input[type=button], input[type=submit], input[type=reset] {
 background-color: #e78524;
 border: none;
 color: white;
 padding: 8px ;
 text-decoration: none;
 margin: 15px 4px;
 cursor: pointer;
 }
 
body{ 
 text-align:center;
 margin: 50px 400px;
}
</style>
<title>Egghub Admin</title>
</head>

<body>
 

    <div style="text-align:center"><h1>LOGIN</h1></div>
    <br>
    <form name="login" method="post" action="Login.php" onsubmit="return validate();" >
    <div>Username: <input type="text" name="username" /> </div>
    <div>Password: <input type="password" name="password" /> </div>
    <div>
        <input type="submit" value="Login"/> 
        <!-- <input type="reset" value="Reset"/> -->
    </div>
    </form>
</body>
</html>
