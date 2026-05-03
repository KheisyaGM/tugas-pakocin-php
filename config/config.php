<?php
$conn = mysqli_connect("localhost", "root", "", "tugas.php");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>