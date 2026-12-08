<?php
    include ("connect.php");
    $searchmembername = $_POST['membername'];

    $sql = "SELECT * from membersdetail2 WHERE username = '$searchusername'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($result);

    //$sql2 = "INSERT INTO userdetail (ahliName, phoneNo, ahliIC) VALUES ('$ahliName', '$phoneNo', '$ahliIC')";
    //mysqli_query($conn, $sql2) or die ("Error: " . mysqli_error($conn));

    $idAhli= row['idAhli'];
$ahliName = row['ahliName'];
$phoneNo = row['phoneNo'];
$ahliIC = row['ahliIC'];

$myObj = new stdClass();
$myObj -> idAhli = $idAhli;
$myObj -> ahliName = $ahliName;
$myObj -> phoneNo = $phoneNo;
$myObj -> ahliIC = $ahliIC;
    $myJSON = json_encode($myObj);

    echo $myJSON;
    mysqli_close($conn);
    
?>

  