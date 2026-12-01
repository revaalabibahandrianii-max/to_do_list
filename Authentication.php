<?php
class Authentication {
    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }
    public function login($username, $password) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];

            return true;
        }

        return false;
    }
}
?>
