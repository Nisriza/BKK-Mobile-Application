<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "bkkmobile";
$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);

if(!isset($conn))
{
    echo "Connection is not ok";
}

?>
