<?php
include ("connect.php");

   $username= $_POST['username'];
   $memberName= $_POST['memberName'];
   $memberIC= $_POST['memberIC'];
   $phoneNum= $_POST['phoneNum'];
   $email= $_POST['email'];
   $password= $_POST['password'];

   $sql = "INSERT INTO membersdetail2  (username, memberName, memberIC, phoneNum, email, password) VALUES ('$username', '$memberName', '$memberIC', '$phoneNum', '$email', '$password')";
   mysqli_query($conn, $sql) or die ("Error: " . mysqli_error($conn));

   //$sql2= "INSERT INTO user ( password,username) VALUES ('$password','$username')";
   //mysqli_query($conn, $sql2) or die ("Error: " . mysqli_error($conn));

   echo " Data has been saved";

/*
$membersdetail_username= mysqli_real_escape_string($conn, $_POST['username']);
$membersdetail_memberName= mysqli_real_escape_string($conn, $_POST['memberName']) ;
$membersdetail_memberIC= mysqli_real_escape_string($conn, $_POST['memberIC']);
$membersdetail_phoneNum= mysqli_real_escape_string($conn, $_POST['phoneNum']);
$membersdetail_email= mysqli_real_escape_string($conn, $_POST['email']);
$membersdetail_password= mysqli_real_escape_string($conn, $_POST['password']);

//mysqli quesry
$sql ="INSERT INTO membersdetail (username, memberName, memberIC, phoneNum, email,password) values ('$membersdetail_username','$membersdetail_memberName','$membersdetail_memberIC','$membersdetail_phoneNum','$membersdetail_email','$membersdetail_password')";

//$result=mysqli_query($conn, $sql); // $con is getting from "include connect.php" ;
$result = $conn->query($sql);
if (isset($_POST["submitBtn"]))
{
    if (mysqli_query($conn, $sql)) {
        //echo "Data inserted successfully";
        header('location:display.php'); // redirecting to read.php
    } 
    else {
        echo "die die die";
        die(mysqli_error($conn));
        
    }
}
else{
    echo $sql;
}*/

?>
<!--
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>INPUT DATA</title> 
</head>

<body>
    <h1 class="container my-5"><center>INPUT DATA</center></h1>
    <div class="container my-5">
        <form action="daftar.php" method="post">
            <div class="mb-3">
                <label class="form-label">NAMA</label>
                <input type="text" class="form-control" placeholder="Sila isi nama penuh anda" name="memberName" id="memberName">
            </div>
            <div class="mb-3">
                <label class="form-label">IC</label></label>
                <input type="text" class="form-control" placeholder="Sila masukkan nombor kad pengenalan" name="memberIC" id="memberIC" >
            </div>
            <div class="mb-3">
                <label class="form-label">NOMBOR TELEFON</label>
                <input type="text" class="form-control" placeholder="Masukkan nombor telefon" name="phoneNum" id="phoneNum" >
            </div>
            <div class="mb-3">
                <label class="form-label">EMEL</label>
                <input type="email" class="form-control" placeholder="Masukkan emel anda" name="email" id="email" >
            </div>
            <div class="mb-3">
                <label class="form-label">USERNAME</label>
                <input type="text" class="form-control" placeholder="Masukkan username anda" name="username" id="username">
            </div>
            <div class="mb-3">
                <label class="form-label">KATA LALUAN</label>
                <input type="text" class="form-control" placeholder="Masukkan kata laluan anda" name="password" id="password">
            </div>
            <input type="submit" button class="btn btn-dark btn-lg my-3" name="submit">SUBMIT</button>
            <a href="display.php" class="btn btn-danger btn-lg my-3">DISPLAY DATA</a>
        </form>
        
    </div>



</body>

</html> -->