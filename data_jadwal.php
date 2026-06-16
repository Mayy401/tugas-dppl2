<?php
include 'koneksi.php';

// Ambil semua data jadwal dari database
$data = mysqli_query($conn, "SELECT * FROM jadwal");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Jadwal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f8f9fa;
        }

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
            margin-top: 15px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: white;
            font-size: 15px;
        }

        tr:hover {
            background-color: #f1f3f5;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            font-size: 14px;
            display: inline-block;
        }

        .tambah {
            background: #28a745;
            font-weight: bold;
            padding: 10px 15px;
        }

        .tambah:hover { background: #218838; }

        .edit { background: #ffc107; color: #212529; }
        .edit:hover { background: #e0a800; }

        .hapus { background: #dc3545; }
        .hapus:hover { background: #c82333; }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
            font-weight: bold;
        }
        .bg-aktif { background-color: #28a745; }
        .bg-nonaktif { background-color: #6c757d; }


        .btn-toggle {
            background: #17a2b8;
            color: white;
        }
        .btn-toggle:hover { background: #138496; }
    </style>
</head>

<body>

    <h2>Data Jadwal Kelas</h2>
    <br>
    <a href="dashboard.php" class="btn tambah">
        Lihat jadwal kelas
    </a>
    <a href="admin.php" class="btn tambah">
        + Tambah Jadwal
    </a>
    <br><br>
    
    <table>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
            <th>Kelas</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($data)) {
            // Tentukan status pasangannya untuk link tombol ubah status
            $status_sekarang = isset($row['status']) ? $row['status'] : 'aktif';
            $status_baru = ($status_sekarang == 'aktif') ? 'nonaktif' : 'aktif';
            $teks_tombol_status = ($status_sekarang == 'aktif') ? 'Matikan' : 'Aktifkan';
            $kelas_badge = ($status_sekarang == 'aktif') ? 'bg-aktif' : 'bg-nonaktif';
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['hari']; ?></td>
                <td><?= $row['jam_mulai']; ?></td>
                <td><?= $row['jam_selesai']; ?></td>
                <td><?= $row['mata_pelajaran']; ?></td>
                <td><?= $row['guru']; ?></td>
                <td><?= $row['kelas']; ?></td>
                <td>
                    <span class="badge <?= $kelas_badge; ?>">
                        <?= ucfirst($status_sekarang); ?>
                    </span>
                </td>
                <td>
                    <a href="ubah_status.php?id=<?= $row['id']; ?>&status=<?= $status_baru; ?>" 
                       class="btn btn-toggle" 
                       onclick="return confirm('Ubah status jadwal ini menjadi <?= $status_baru; ?>?')">
                        <?= $teks_tombol_status; ?>
                    </a>
                    
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn edit">
                        Edit
                    </a>
                    
                    <a href="delete_jadwal.php?id=<?= $row['id']; ?>" 
                       class="btn hapus" 
                       onclick="return confirm('Yakin ingin menghapus?')">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>