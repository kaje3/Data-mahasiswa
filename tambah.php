<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $jurusan = trim($_POST['jurusan']);

    if ($nama == "" || $nim == "" || $jurusan == "") {
        $error = "Semua field harus diisi!";
    } else {
        $query = "INSERT INTO idmahasiswa (nama, nim, jurusan) VALUES ('$nama', '$nim', '$jurusan')";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Tambah Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">
<div class="container mt-5">
<h1 class="text-center mb-4">Tambah Mahasiswa</h1>

<?php if(isset($error)): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-6">
<form method="POST">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control" required>
    </div>
    <div class="text-center">
        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>
</div>
</div>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>