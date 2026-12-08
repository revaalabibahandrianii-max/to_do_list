
<?php
require_once "koneksi.php";
require_once "class/Task.php";
require_once "class/Authorization.php";

Authorization::cekLogin();

$task = new Task($koneksi);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $task->hapus($id, $user_id);
}

header("Location: index.php");
exit;
?>
