<?php
include ("connect.php");

if(isset($_POST['username']) || isset($_POST['password'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
   
    
    $sql = "SELECT *FROM membersdetail2 WHERE username='$username' and password='$password'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_num_rows($result);
    


if ($row>0){
    echo "SUCCESS";


} 
else{
    echo "ERROR";
}
}

?>


