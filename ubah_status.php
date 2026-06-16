<?php
include 'koneksi.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Query untuk mengubah status jadwal
    $query = "UPDATE jadwal SET status = '$status' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: data_jadwal.php"); // Kembali ke halaman utama data jadwal
    } else {
        echo "Gagal mengubah status: " . mysqli_error($conn);
    }
}
?>