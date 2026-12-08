<?php
include "connect.php";
include "login.php";

$sql="SELECT *FROM membersdetail2 WHERE username='$username'";
$data = mysqli_query($conn, $sql);

while($result = mysqli_fetch_array($data))
{
    echo "Name: ".$result['memberName']."\n";
    echo "IC Number: ".$result['memberIC']."\n";
    echo "Phone Number: ".$result['phoneNum']."\n";
    echo "Email: ".$result['email']."\n";
    echo "\n";
}

?>