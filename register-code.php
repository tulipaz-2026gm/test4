<?php
session_start();

require_once "dbcon.php";

if(isset($_POST['registerBtn']))
{
    $name1 = mysqli_real_escape_string($conn,$_POST['registeredaccount']);
    $phone1 = mysqli_real_escape_string($conn,$_POST['registeredphone']);
    $email1 = mysqli_real_escape_string($conn,$_POST['registeredemail']);
    $password1 = mysqli_real_escape_string($conn,$_POST['registeredpassword']);

    $errors = [];

    if($name1 == '' OR $phone1 == '' OR $email1 == '' OR $password1 == ''){
        array_push($errors, "All fields are required");
    }

    if($email != '' && !filter_var($email1, FILTER_VALIDATE_EMAIL)){
        array_push($errors, "Enter valid email address");
    }

    if($email1 != ''){
        $userCheck = mysqli_query($conn, "SELECT email FROM users WHERE email='$email1'");
        if($userCheck){
            if(mysqli_num_rows($userCheck) > 0){
                array_push($errors, "Email already registered");
            }
        }else{
            array_push($errors, "Something Went Wrong!");
        }
    }

    if(count($errors) > 0){
        $_SESSION['errors'] = $errors;
        header('Location: login.php');
        exit();
    }

    $query = "INSERT INTO users (name,phone,email,password) VALUES ('$name1','$phone1','$email1','$password1')";
    $userResult = mysqli_query($conn, $query);

    if($userResult){
        $_SESSION['message'] = "Registered Successfully";
        header('Location: index1.php');
        exit();
    }else{
        $_SESSION['message'] = "Something Went Wrong";
        header('Location: login.php');
        exit();
    }

}

?>
