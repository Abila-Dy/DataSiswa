<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="menu">
    <a href="dashboard.php">Dashboard</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

<h1>Dashboard</h1>

<div class="card">
    <h3>Aplikasi Pendataan Siswa</h3>
    <p>Mengelola data siswa menggunakan PHP OOP dan MySQL.</p>
</div>

</div>

</body>
</html>