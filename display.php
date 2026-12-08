<?php
include "connect.php";

$sql="select *from userdetail";
$data = mysqli_query($conn, $sql);

while($result = mysqli_fetch_array($data))
{
    echo "Name: ".$result['ahliName']."\n";
    echo "Phone Number: ".$result['phoneNo']."\n";
    echo "IC Number: ".$result['ahliIC']."\n";
    echo "Email: ".$result['ahliEmail']."\n";
    echo "\n";
}
//$result=mysqli_query($conn,$sql) or die (mysqli_error($conn));
/*
while($r=mysqli_fetch_array($result,MYSQLI_ASSOC)){
    $json[]=$r;
}
//echo json_encode($json, JSON_UNSESCPAED_UNICODE);

mysqli_free_result($result);
mysqli_close($conn);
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

    <title>Display Data</title>
</head> 
<body>
    <h1 class="container my-5"><center>DISPLAY DATA</center></h1>
    <div class="container my-5">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#username</th>
                    <th scope="col">memberName</th>
                    <th scope="col">memberIC</th>
                    <th scope="col">phoneNum</th>
                    <th scope="col">email</th>
                    <th scope="col">password</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php
                //select query and display output*************************************************************************************
                $sql = "Select * from `bkkmobile`";
                $result = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    //echo $row['fname'];
                    //echo $row['lname'];
                    //echo $row['email'];
                    //echo $row['phone'];
                    $username = $row['username'];
                    $memberName = $row['memberName'];
                    $memberIC = $row['memberIC'];
                    $phoneNum = $row['phoneNum'];
                    $email = $row['email'];

                    echo '<tr>
                        <th scope="row">'.$username.'</th> <!--// the two-dot as in (.$username.) is a concatinate operator-->
                        <td>'.$memberName.'</td> <!--// you can replace it with $row[...]-->
                        <td>'.$memberIC.'</td>
                        <td>'.$phoneNum.'</td>
                        <td>'.$email.'</td>
                        <td>
                            <a href="update.php?updateid='.$username.'" class="btn btn-dark" >UPDATE</a> <!--// updateid is a variable. you can change the name-->
                            <a href="delete.php?deleteid='.$username.'" class="btn btn-danger">DELETE</a>
                        </td>
                        </tr>';
                }
                // end query ***********************************************************************************************
                ?>
            </tbody>
        </table>
        <a href="read.php" class="btn btn-danger">HOME</a>
        
    </div>
</body>
</html> -->

*/

?>
