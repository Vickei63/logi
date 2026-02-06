<?php

    $hostname = "localhost";
    $username = "root";
    $password = "";
    $dbname = "signupforms";
    $conn = mysqli_connect($hostname,$username,$password,$dbname);

    if(!$conn){
        die("Error" .mysqli_error($conn));
    }
    


?>