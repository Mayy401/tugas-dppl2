<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "login"
);

if(!$conn){
    die("Koneksi database gagal");
}

session_start();

?>