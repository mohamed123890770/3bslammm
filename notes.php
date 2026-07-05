<?php
include 'connect.php';
session_start();

if(!isset($_SESSION['logged_in'])){
    header('location: index.php');
    exit; 
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == "POST" ){
    $note = htmlspecialchars($_POST['note']);

    if(!empty($note)){
        $sql = "INSERT INTO notes (user_id , note) VALUES ('$user_id' , '$note')";
        mysqli_query($connect , $sql);
    }
}
?>

<form method="POST">
    <input type="text" name="note" placeholder="Write A Note">
    <button>Add</button>
</form>

<h1>Your Notes:</h1>

<?php
$sql2 = "SELECT * FROM notes WHERE user_id ='$user_id'";
$result = mysqli_query($connect ,  $sql2);

while($row = mysqli_fetch_assoc($result)){
    echo "<p>" . $row['note'] . "</p>";
}
?>