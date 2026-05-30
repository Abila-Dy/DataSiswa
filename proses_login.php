<?php
session_start();

include 'database.php';

$db = new Database();
$conn = $db->connect();

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM admin
WHERE username='$username'
AND password='$password'";

$result = $conn->query($query);

if($result->num_rows > 0){

    $_SESSION['login'] = true;

    header("Location: dashboard.php");

}else{

    echo "Login gagal";
}
?>