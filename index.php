<?php
session_start();

if(!isset($_SESSION["loggedin"])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Simple Docker CTF</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>🏁 Welcome to the CTF</h1>

<p>You have successfully logged in.</p>

<p>Your first challenge is to find the hidden flag.</p>

<!-- FLAG{welcome_to_my_first_docker_ctf} -->

<p><strong>Hint:</strong> Not everything is visible on the page.</p>

<br>

<a href="logout.php">Logout</a>

</div>

</body>
</html>