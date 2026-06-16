<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
<form action="proses_login.php" method="POST">

    <h2>Login Admin</h2>

    <label>Username</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Password</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">
        Login
    </button>

</form>
</div>
</body>
</html>