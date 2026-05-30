<?php
include 'database.php';

class Siswa {

    public $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // MENAMPILKAN DATA SISWA
    public function tampil(){

        return $this->conn->query(
            "SELECT * FROM siswa ORDER BY kelas ASC"
        );
    }

    // MENAMBAH DATA SISWA
    public function tambah($nama,$kelas,$jurusan){

        return $this->conn->query(
            "INSERT INTO siswa
            (nama,kelas,jurusan)
            VALUES
            ('$nama','$kelas','$jurusan')"
        );
    }
}

// KONEKSI DATABASE
$db = new Database();
$conn = $db->connect();

// MEMBUAT OBJECT
$siswa = new Siswa($conn);

// JIKA TOMBOL SIMPAN DIKLIK
if(isset($_POST['simpan'])){

    $siswa->tambah(
        $_POST['nama'],
        $_POST['kelas'],
        $_POST['jurusan']
    );
}

// MENAMPILKAN DATA
$data = $siswa->tampil();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

</head>
<body>

<h1>Data Siswa</h1>

<!-- FORM INPUT -->

<form method="POST">

    <input type="text" name="nama" placeholder="Nama Siswa" required>

    <input type="text" name="kelas" placeholder="Kelas" required>

    <input type="text" name="jurusan" placeholder="Jurusan" required>

    <button type="submit" name="simpan">
        Tambah Data
    </button>

</form>

<!-- TABEL -->

<table border="1" cellpadding="10">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Jurusan</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;
$kelas_sekarang = "";

while($row = $data->fetch_assoc()){

    // MENAMPILKAN JUDUL KELAS
    if($kelas_sekarang != $row['kelas']){

        $kelas_sekarang = $row['kelas'];

        echo "
        <tr>
            <td colspan='5'
            style=background:#ff4d8d;
            color:white;
            font-weight:bold;
            text-align:center;'>
                Kelas : $kelas_sekarang
            </td>
        </tr>
        ";
    }

?>

<tr>

    <td><?= $no++ ?></td>

    <td><?= $row['nama'] ?></td>

    <td><?= $row['kelas'] ?></td>

    <td><?= $row['jurusan'] ?></td>

    <td>
        <a href="hapus.php?id=<?= $row['id'] ?>">
            Hapus
        </a>
    </td>

</tr>

<?php } ?>

</table>

</body>
</html>