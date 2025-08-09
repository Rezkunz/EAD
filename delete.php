<!-- Buatkan logika untuk melakukan delete data dari database -->
<?php 
include('connect.php');
if(isset($_GET['id'])){
    $stmt = $conn->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='list_barang.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data: {$stmt->error}');</script>";
    }

    $stmt->close();
}
?>