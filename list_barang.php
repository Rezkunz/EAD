<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Barang</title>
</head>
<body>
    <?php include("navbar.php") ?>
    <center>
        <div class="container">
            <h1>List Barang</h1>
        <table class="table">
        <thead>
            <tr>
            <th scope="col">ID</th>
            <th scope="col">Nama Barang</th>
            <th scope="col">Jenis Barang</th>
            <th scope="col">Lokasi Terakhir/TKP</th>
            <th scope="col">Kontak Pemilik/Penemuan</th>
            <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
            include("connect.php");
            // Buatlah query untuk mengambil data dari database (CLUE: gunakan perulangan FOREACH)
            $query = $conn->query("SELECT * FROM barang ORDER BY id DESC");

            foreach ($query as $row) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama_barang']}</td>
                    <td>{$row['jenis_barang']}</td>
                    <td>{$row['lokasi_barang']}</td>
                    <td>{$row['kontak']}</td>
                    <td><a href='form_detail_barang.php?id={$row['id']}' class='btn btn-primary'>Detail</a></td>
                    </tr>";
            }
        ?>
        </tbody>
        </table>
        </div>
    </center>
</body>
</html>
