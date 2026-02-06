
<?php

    $success = 0;
    $user =0;

    if($_SERVER['REQUEST_METHOD']=='POST'){
        include "connect.php";

        $username = $_POST['username'];
        $password = $_POST['password'];

    //     $sql = "insert into `registration`(username,password)
    //     values('$username','$password')";
    //     $result = mysqli_query($conn,$sql);

    //     if($result){
    //         echo "Data inserted successfully. ";
    //     }
    //     else{
    //         die(mysqli_error($conn));
    //     }

    
        $sql = "select * from `registration` where username = '$username' ";
        $result = mysqli_query($conn,$sql);

        if($result){
            $num = mysqli_num_rows($result);
            if($num >0){
                //echo "User already exist";
                $user =1;
            }
            else{
                $sql = "insert into `registration`(username,password)
                    values('$username','$password')";
               $result = mysqli_query( $conn,$sql);

               if($result){
                    //echo "Signup Successful";
                    $success =1;
                    header("location: login.php");
                }
                else{
                    die(mysqli_error($conn));
                }
            }

            
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>Signup Page</title>
</head>
<body>

    <?php
        if($user){
            echo '<div class="alert alert-warning alert-danger fade show" role="alert">
                    <strong>Oh No Sorry</strong> User already exists
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
        }
    
    ?>

    <?php
        if($success){
            echo '<div class="alert alert-warning alert-success fade show" role="alert">
                    <strong>Success</strong> You are successfully signed up.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
        }
    
    ?>
    
    <h1 class="text-center">SignUp Page</h1>

    <div class="container mt-5">
        <form action="sign.php" method="post">
            <div class="form-group">
                <label for="exampleInputEmail1">Name</label>
                <input type="text" class="form-control" 
                 placeholder="Enter your username" name="username">
            </div>

            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" 
                placeholder="Enter your Password" name="password">
            </div>

            <button type="submit" class="btn btn-primary w-100">Signup</button>
        </form>
    </div>
    
</body>
</html>