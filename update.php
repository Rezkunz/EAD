<!-- File untuk melakukan handle untuk logika update -->
<?php
// (1) Jangan lupa sertakan koneksi database dari yang sudah kalian buat yaa
include('connect.php');

if (isset($_POST['update'])) {
    // (2) Tangkap nilai "id" barang (CLUE: gunakan GET)
    // (3) Tangkap data yang diinput dari form (CLUE: gunakan POST)
    // (4) Buat query untuk mengupdate data barang ke database
    // (5) Buat kondisi jika proses update berhasil atau tidak
    $id = $_GET['id'];

    $nama_barang   = $_POST['nama_barang'];
    $jenis_barang  = $_POST['jenis_barang'];
    $lokasi_barang = $_POST['lokasi_barang'];
    $kontak        = $_POST['kontak'];

    $sql = "UPDATE barang SET nama_barang = ?, jenis_barang = ?, lokasi_barang = ?, kontak = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $nama_barang, $jenis_barang, $lokasi_barang, $kontak, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='list_barang.php';</script>";
    } else {
        echo "<script> alert('Gagal memperbarui data: " . mysqli_error($conn) . "'); window.location='list_barang.php'; </script>";
    }


}
?>