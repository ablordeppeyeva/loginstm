<?php
session_start();

 include 'config.php';
if (isset($_POST["submit"])) {
   
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $age = $_POST["age"];
    $role = $_POST["role"];

    if(isset($age) && $age < 18){
        $message = "<div class='error'>You must be at least 18 years old to register.</div>";
    } else {
        $mysql = "INSERT INTO login (FullName,Email,UserPassword,age,role) VALUES('$name','$email','$password','$age','$role')";
        
        if ($conn->query($mysql) === TRUE) {
            $message = "<div class='success'>Registration successful!</div>";
        } else {
            $message = "<div class='error'>Error: " . $conn->error . "</div>";
        }
    }         
    
    $_SESSION['message'] = $message;
    header("Location: index.php");
    exit();
}





?>