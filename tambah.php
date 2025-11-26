<?php include"koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
</head>
<body>
    <h2>Form Tambah Siswa</h2>
    <form action="" method="POST">
        <label for="">Nama</label><br>
        <input type="text" name="nama" required><br><br>
        <label for="">Kelas</label><br>
        <input type="text" name="kelas" required><br><br>
        <label for="">Jurusan</label><br>
        <input type="text" name="jurusan" required><br><br>
        <button type="submit" name="submit">Simpan</button>
    </form>
    <?php
        if (isset($_POST['submit'])) {
            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $jurusan = $_POST['jurusan'];

            $query = $conn->prepare("INSERT INTO siswa (nama, kelas, jurusan) VALUES (?, ?, ?)");
            $query->execute([$nama, $kelas, $jurusan]);
            echo "<p>Data siswa berhasil ditambahkan.</p>";
        }
    ?>
</body>
</html>