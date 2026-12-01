
<?php
require_once "koneksi.php";
require_once "class/Task.php";
require_once "class/Authorization.php";

Authorization::cekLogin();

$task = new Task($koneksi);

if (isset($_POST['nama_tugas'])) {
    $nama = $_POST['nama_tugas'];
    $user_id = $_SESSION['user_id'];

    $task->tambah($user_id, $nama);
}

header("Location: index.php");
exit;
?>
