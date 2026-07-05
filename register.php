<?php
include 'connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);

    if(empty($username) || empty($password)){
        echo "You Must Fill All Fields";
    } else {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username , password) VALUES ('$username','$password')";
        mysqli_query($connect , $sql);

        header("Location: index.php");
        exit; 
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button>Register</button>
</form>

<p>Already have an account?</p>
<a href="index.php">Login</a>