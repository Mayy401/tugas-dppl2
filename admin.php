<?php

include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="container">
<h2>Tambah Jadwal</h2>

<form action="proses_tambah_jadwal.php" method="POST">

    <label>Hari</label><br>
    <select name="hari" required>
        <option value="">-- Pilih Hari --</option>
        <option>Senin</option>
        <option>Selasa</option>
        <option>Rabu</option>
        <option>Kamis</option>
        <option>Jumat</option>
        <option>Sabtu</option>
    </select>

    <br><br>

    <label>Jam Mulai</label><br>
    <input type="time" name="jam_mulai" required>

    <br><br>

    <label>Jam Selesai</label><br>
    <input type="time" name="jam_selesai" required>

    <br><br>

    <label>Mata Pelajaran</label><br>
    <input type="text" name="mata_pelajaran" required>

    <br><br>

    <label>Guru</label><br>
    <input type="text" name="guru" required>

    <br><br>

    <label>Kelas</label><br>
    <input type="text" name="kelas" placeholder="Contoh: X RPL 1" required>

    <br><br>
    <a href="data_jadwal.php" class="login">Data jadwal kelas</a>
    <button type="submit" name="simpan">
        Simpan Jadwal
    </button>
    

</form>
</div>
</body>
</html>