
<?php
session_start();

require_once "koneksi.php";
require_once "class/Authentication.php";

$auth = new Authentication($koneksi);
$pesan = "";

if (isset($_POST['login'])) {
    if ($auth->login($_POST['username'], $_POST['password'])) {
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Login To-Do List</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p><?php echo $pesan; ?></p>
</body>
</html>
