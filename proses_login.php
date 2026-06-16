<?php

include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'"
);

if(mysqli_num_rows($query) > 0){

    $_SESSION['login'] = true;

    header("Location: data_jadwal.php");
    exit;

}else{

    echo "
    <script>
        alert('Username atau Password salah');
        window.location='login.php';
    </script>
    ";

}