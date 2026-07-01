<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === "admin" && $password === "ctf123") {

        $_SESSION["loggedin"] = true;

        header("Location: index.php");
        exit();

    } else {

        $error = "Invalid username or password.";

    }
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

<div class="login-box">

<h1>Simple Docker CTF</h1>

<p>Login to begin the challenge</p>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Start Challenge</button>

</form>

<p class="error"><?php echo $error; ?></p>

</div>

</body>
</html>