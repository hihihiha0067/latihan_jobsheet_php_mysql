<?php include "koneksi.php"; ?>
<html>
    <head>
        <title>Data Siswa</title>
    </head>
    <body>
        <h2>Data Siswa</h2>
        <a href="tambah.php">Tambah Data Siswa</a>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                </tr>
                <?php
                    $no = 1;
                    $stmt = $conn->query("SELECT * FROM siswa ORDER BY id DESC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                            <td>{$no}</td>
                            <td>{$row['nama']}</td>
                            <td>{$row['kelas']}</td>
                            <td>{$row['jurusan']}</td>
                        </tr>";
                        $no++;
                    }
                ?>
    </body>
</html>