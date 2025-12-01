<?php
// Memulai session untuk memastikan kita bisa mengakses variabel session
session_start();

// Menghapus semua variabel session
 $_SESSION = array();

// Menghancurkan session secara keseluruhan
session_destroy();

// Mengarahkan pengguna kembali ke halaman login
header('Location: login.php');
exit; // Penting untuk menghentikan eksekusi script lebih lanjut
?>