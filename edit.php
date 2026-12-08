
<?php
require_once "koneksi.php";
require_once "class/Task.php";
require_once "class/Authorization.php";

Authorization::cekLogin();

$task = new Task($koneksi);
$user_id = $_SESSION['user_id'];

if (isset($_POST['ubah'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_tugas'];
    $status = $_POST['status'];

    $task->ubah($id, $user_id, $nama, $status);

    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM tasks WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tugas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Tugas</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

    <label>Nama Tugas:</label>
    <input type="text" name="nama_tugas"
        value="<?php echo htmlspecialchars($data['nama_tugas']); ?>" required>

    <br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Belum Selesai" <?php if ($data['status'] == "Belum Selesai") echo "selected"; ?>>
            Belum Selesai
        </option>

        <option value="Selesai" <?php if ($data['status'] == "Selesai") echo "selected"; ?>>
            Selesai
        </option>
    </select>

    <br><br>

    <button type="submit" name="ubah">Simpan Perubahan</button>
    <a href="index.php">Kembali</a>
</form>

</body>
</html>
