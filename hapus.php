<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$cek = mysqli_query($conn, "SELECT * FROM idmahasiswa WHERE id='$id'");
if(mysqli_num_rows($cek) > 0){
    mysqli_query($conn, "DELETE FROM idmahasiswa WHERE id='$id'");
    header("Location: index.php");
    exit;
} else {
    die("Data tidak ditemukan.");
}

mysqli_close($conn);
?>