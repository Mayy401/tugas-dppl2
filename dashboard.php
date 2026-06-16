<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "login"
);

if (!$conn) {
    die("Koneksi database gagal");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Jadwal Kelas</title>
    <style>
* {
    cursor: default;
}

body {
    padding: 20px;
    font-family: 'Times New Roman', Times, serif;
    animation: slideUp 0.8s ease-out;
    margin: 30px;
}

h2{
    text-align: center;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px);}
    to { opacity: 1; transform: translateY(0);}
}

select {
    width: 300px;
    padding: 12px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
    background: linear-gradient(to right, cyan, white);
}

button {
    width: 100px;
    padding: 10px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(to right, red, white);
    color: black;
    cursor: pointer;
}

form{
    margin-bottom: 20px;
}

select{
    padding: 10px;
    width: 250px;
}

button{
    padding: 10px 15px;
    cursor: pointer;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td{
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

th{
    background-color: #007bff;
    color: white;
}

.login-btn {
    position: absolute;
    top: 20px;
    left: 20px;
    padding: 10px 20px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
}

.login-btn:hover {
    background-color: #0056b3;
}
</style>

</head>
<body>
    <center>
<h2>Sistem Informasi Jadwal Kelas</h2>
<a href="login.php" class="login-btn">Login Atmin</a>
<form method="GET">
    <label>Pilih Kelas</label>
    <br><br>
    <select name="kelas" required>
        <option value="">-- Pilih Kelas --</option>

        <?php
        $data_kelas = mysqli_query(
            $conn,
            "SELECT DISTINCT kelas FROM jadwal ORDER BY kelas ASC"
        );

        while($kelas = mysqli_fetch_assoc($data_kelas)){
        ?>
            <option value="<?= $kelas['kelas']; ?>">
                <?= $kelas['kelas']; ?>
            </option>

        <?php } ?>
    </select><br><br>
    <button type="submit">
        Cari Jadwal
    </button>
</form>

<?php
if(isset($_GET['kelas']) && $_GET['kelas'] != ''){
    $kelas = $_GET['kelas'];
    $query = mysqli_query(
        $conn,
        "SELECT * FROM jadwal WHERE kelas='$kelas'"
    );
?>

<table>
    <tr>
        <th>Hari</th>
        <th>Jam Mulai</th>
        <th>Jam Selesai</th>
        <th>Mata Pelajaran</th>
        <th>Guru</th>
        <th>Kelas</th>
    </tr>
    <?php
    while($row = mysqli_fetch_assoc($query)){
    ?>

    <tr>
        <td><?= $row['hari']; ?></td>
        <td><?= $row['jam_mulai']; ?></td>
        <td><?= $row['jam_selesai']; ?></td>
        <td><?= $row['mata_pelajaran']; ?></td>
        <td><?= $row['guru']; ?></td>
        <td><?= $row['kelas']; ?></td>
    </tr>
    <?php } ?>
</table>
</center>
<?php } ?>

</body>
</html>