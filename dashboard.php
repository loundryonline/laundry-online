<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Laundry</title>
</head>
<body>

<h2>Halo, <?php echo $_SESSION['user']; ?>!</h2>
<p>Selamat datang di Dashboard Laundry Online.</p>

<a href="logout.php">Logout</a>

</body>
</html>
