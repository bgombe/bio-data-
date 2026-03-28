<?php
include 'connect.php';

if(isset($_POST['submit'])) {
    $username=$_POST['username'];
    $password=$_POST['password'];
     $password=md5($password);   // password encription//
    $department=$_POST['department'];

    $checkUserName="SELECT *From users where username='$username'";
    $result=$conn->query($checkUserName);
    if($result->num_rows>0){
        echo "Username already exists";
    }
    else{
        $insertQuery="INSERT INTO users(username, password, department) 
        VALUES ('$username', '$password', '$department')";
        if($conn->query($insertQuery) === TRUE){
            echo "New record created successfully";
             header("Location: biodata.html");
        } else {
            echo "Error: " . $insertQuery . "<br>" . $conn->error;
        }
    }
}
 $sql="INSERT INTO employees(firstName,LastName,Email,Address,membership) 
    VALUES ('$firstName', '$lastName', '$email', '$address', '$membership')";
?>