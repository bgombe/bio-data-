<!-- 
// $host:"localhost";
// $user:"root";
// $pass:"";
// $db:"details";
// $conn=mysqli($host,$user,$pass,$db);
// if($conn-> connect_error){
//     echo "Failed to connect DB".$conn->connect_error;  }

// ?> -->

<?php 
$host="localhost";
$user="root";
$pass="";
$db="details";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    echo "Failed to connect DB".$conn->connect;
}


?>
