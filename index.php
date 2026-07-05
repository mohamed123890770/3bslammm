<?php
include 'connect.php';
session_start(); 

ini_set('display_errors', 1);

if($_SERVER['REQUEST_METHOD'] == "POST" ){
    $username = $_POST["username"];
    $password = $_POST["password"];

    if(empty($username) || empty($password)){
        echo "You Must Fill All Fields";
    } else {

        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($connect , $sql);

        if(mysqli_num_rows($result) > 0){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password , $user['password'])){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['logged_in'] = true;
                header("Location: notes.php");
                exit;
            } else {
                echo "Wrong Password";
            }

        } else {
            echo "User Not Found";
        }
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button>Login</button>
</form>

<a href="register.php">Register</a>