<?php
include ("connect.php");

$ahliName = $_POST['ahliName'];
$phoneNo = $_POST['phoneNo'];
$ahliIC = $_POST ['ahliIC'];


$sql = "UPDATE userdetail SET ahliName ='$ahliName', phoneNo = '$phoneNo', ahliIC = '$ahliIC' WHERE ahliName = '$updateahliName";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_array($result);

$idAhli= row['idAhli'];
$ahliName = row['ahliName'];
$phoneNo = row['phoneNo'];
$ahliIC = row['ahliIC'];

$myObj = new stdClass();
$myObj -> idAhli = $idAhli;
$myObj -> ahliName = $ahliName;
$myObj -> phoneNo = $phoneNo;
$myObj -> ahliIC = $ahliIC;


?>