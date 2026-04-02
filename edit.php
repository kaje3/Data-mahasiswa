<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Koneksi gagal: " . mysqli_connect_error()); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM idmahasiswa WHERE id='$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
if (!$row) { die("Data mahasiswa tidak ditemukan."); }

if (isset($_POST['submit'])) {
    $nama = trim($_POST['nama']);
    $nim = trim($_POST['nim']);
    $jurusan = trim($_POST['jurusan']);

    if ($nama == "" || $nim == "" || $jurusan == "") {
        $error = "Semua field harus diisi!";
    } else {
        $update = "UPDATE idmahasiswa SET nama='$nama', nim='$nim', jurusan='$jurusan' WHERE id='$id'";
        if (mysqli_query($conn, $update)) {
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
<title>Edit Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f8f9fa;">
<div class="container mt-5">
<h1 class="text-center mb-4">Edit Mahasiswa</h1>

<?php if(isset($error)): ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-6">
<form method="POST">
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
    </div>
    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($row['nim']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Jurusan</label>
        <input type="text" name="jurusan" class="form-control" value="<?= htmlspecialchars($row['jurusan']) ?>" required>
    </div>
    <div class="text-center">
        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </div>
</form>
</div>
</div>
</div>
</body>
</html>
<?php mysqli_close($conn); ?>