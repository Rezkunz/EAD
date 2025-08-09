<!-- Logika untuk menambahkan data ikan ke-dalam database -->
<?php
include('connect.php');
if (isset($_POST['nama_barang'])) {
    $stmt = $conn->prepare(
        "INSERT INTO barang (nama_barang, jenis_barang, lokasi_barang, kontak) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $_POST['nama_barang'], $_POST['jenis_barang'], $_POST['lokasi_barang'], $_POST['kontak']);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='form_create_barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data: {$stmt->error}');</script>";
    }

    $stmt->close();
}
?>