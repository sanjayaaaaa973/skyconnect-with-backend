<?php 
// Enable error reporting for InfinityFree
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set session path for InfinityFree - MUST be before session_start()
ini_set('session.save_path', '/tmp');
session_start();

include 'connect.php';

if(isset($_POST['signUp'])){
    $firstName = mysqli_real_escape_string($conn, $_POST['fName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $password = md5($password);

    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $checkEmail);
    
    if(!$result) {
        echo "Error: " . mysqli_error($conn);
        exit();
    }
    
    if(mysqli_num_rows($result) > 0){
        echo "Email Address Already Exists !";
    }
    else{
        $insertQuery = "INSERT INTO users (firstName, lastName, email, password)
                       VALUES ('$firstName', '$lastName', '$email', '$password')";
        
        if(mysqli_query($conn, $insertQuery)){
            header("location: index.php?success=Registration successful! Please login.");
            exit();
        }
        else{
            echo "Error: " . mysqli_error($conn);
        }
    }
}

if(isset($_POST['signIn'])){
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $password = mysqli_real_escape_string($conn, $_POST['password']);
   $password = md5($password);
   
   $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
   $result = mysqli_query($conn, $sql);
   
   if(!$result) {
        echo "Error: " . mysqli_error($conn);
        exit();
   }
   
   if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['email'] = $row['email'];
        $_SESSION['firstName'] = $row['firstName'];
        $_SESSION['lastName'] = $row['lastName'];
        $_SESSION['user_id'] = $row['id'];
        
        header("Location: homepage.php");
        exit();
   }
   else{
        echo "Not Found, Incorrect Email or Password";
   }
}

mysqli_close($conn);
?>