<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM jadwal WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $guru = $_POST['guru'];
    $kelas = $_POST['kelas'];

    mysqli_query(
        $conn,
        "UPDATE jadwal SET
        hari='$hari',
        jam_mulai='$jam_mulai',
        jam_selesai='$jam_selesai',
        mata_pelajaran='$mata_pelajaran',
        guru='$guru',
        kelas='$kelas'
        WHERE id='$id'"
    );

    header("Location: data_jadwal.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>
    <style>
        
body{
            font-family: Arial;
            background:#f5f5f5;
            padding:30px;
        }

        .container{
            width:400px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:#007bff;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            opacity:0.9;
        }
        </style>
</head>
<body>

<h2>Edit Jadwal</h2>

<form method="POST">

<label>Hari</label><br>
<select name="hari" required>
    <option <?= ($row['hari']=='Senin')?'selected':''; ?>>Senin</option>
    <option <?= ($row['hari']=='Selasa')?'selected':''; ?>>Selasa</option>
    <option <?= ($row['hari']=='Rabu')?'selected':''; ?>>Rabu</option>
    <option <?= ($row['hari']=='Kamis')?'selected':''; ?>>Kamis</option>
    <option <?= ($row['hari']=='Jumat')?'selected':''; ?>>Jumat</option>
    <option <?= ($row['hari']=='Sabtu')?'selected':''; ?>>Sabtu</option>
</select>

<br><br>

<label>Jam Mulai</label><br>
<input type="time"
       name="jam_mulai"
       value="<?= $row['jam_mulai']; ?>"
       required>

<br><br>

<label>Jam Selesai</label><br>
<input type="time"
       name="jam_selesai"
       value="<?= $row['jam_selesai']; ?>"
       required>

<br><br>

<label>Mata Pelajaran</label><br>
<input type="text"
       name="mata_pelajaran"
       value="<?= $row['mata_pelajaran']; ?>"
       required>

<br><br>

<label>Guru</label><br>
<input type="text"
       name="guru"
       value="<?= $row['guru']; ?>"
       required>

<br><br>

<label>Kelas</label><br>
<input type="text"
       name="kelas"
       value="<?= $row['kelas']; ?>"
       required>

<br><br>

<button type="submit" name="update">
    Update Jadwal
</button>

<a href="data_jadwal.php">
    Kembali
</a>

</form>

</body>
</html>