<?php

include 'database.php';

$db = new Database();
$conn = $db->connect();

$id = $_GET['id'];

$conn->query(
    "DELETE FROM siswa WHERE id='$id'"
);

header("Location: siswa.php");
?>