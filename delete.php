<?php
include "connect.php";

$ahliName = $_POST['ahliName'];
$sql = "SELECT * FROM userdetail where ahliName='$ahliName'";

$result = mysqli_query($conn,$sql);
$row = mysqli_num_rows($result);

$sql_del = "DELETE FROM ahliDetail WHERE ahliName = '$ahliName'";
if($row > 0)
{
    mysqli_query($conn,$sql_del);
}
?>
