<?php
//Masukkan data host, username, password, dan nama database
$host = '127.0.0.1';
$username= 'root';
$password= '';
$db_name= 'EAD';
$port = '3306';
// 

//Tambahkan var $conn untuk koneksi ke database
$conn = mysqli_connect($host, $username, $password, $db_name, $port);

?>