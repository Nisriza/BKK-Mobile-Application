<?php
include ("connect.php");

   $ahliName= $_POST['ahliName'];
   $phoneNo= $_POST['phoneNo'];
   $ahliIC= $_POST['ahliIC'];
   $ahliEmail= $_POST['ahliEmail'];

   $sql = "INSERT INTO userdetail (ahliName, phoneNo, ahliIC, ahliEmail) VALUES ('$ahliName', '$phoneNo', '$ahliIC', '$ahliEmail')";
   mysqli_query($conn, $sql) or die ("Error: " . mysqli_error($conn));



   echo " Data has been saved";

?>