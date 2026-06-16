<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $mata_pelajaran = $_POST['mata_pelajaran'];
    $guru = $_POST['guru'];
    $kelas = $_POST['kelas'];

    $query = mysqli_query($conn, "
        INSERT INTO jadwal (
            hari,
            jam_mulai,
            jam_selesai,
            mata_pelajaran,
            guru,
            kelas
        )
        VALUES (
            '$hari',
            '$jam_mulai',
            '$jam_selesai',
            '$mata_pelajaran',
            '$guru',
            '$kelas'
        )
    ");

    if($query){
        echo "<script>
                alert('Jadwal berhasil ditambahkan');
                window.location='data_jadwal.php';
              </script>";
    }else{
        echo "Gagal menambahkan data";
    }
}
?>