<?php

/* DATABASE CONNECTION */

$conn = mysqli_connect("localhost","root","","school_system");

$message = "";

if(isset($_POST['signup'])){

    $school = $_POST['school_name'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if($password == $confirmPassword){

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn,$check);

        if(mysqli_num_rows($result) > 0){

            $message = "Email already exists!";

        }else{

            $insert = "INSERT INTO users
            (school_name, full_name, email, password)

            VALUES
            ('$school','$name','$email','$password')";

            if(mysqli_query($conn,$insert)){

                $message = "School Account Created Successfully!";

            }else{

                $message = "Database Error!";
            }
        }

    }else{

        $message = "Passwords do not match!";
    }
}

?>