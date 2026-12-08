
<?php

require_once __DIR__ . "/../trait/MencatatAktivitas.php";

class Task {
    use MencatatAktivitas;

    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function tambah($user_id, $nama) {
        $sql = "INSERT INTO tasks (user_id, nama_tugas)
                VALUES (?, ?)";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "is", $user_id, $nama);

        $hasil = mysqli_stmt_execute($stmt);

        if ($hasil) {
            $this->catatAktivitas("Menambahkan tugas: " . $nama);
        }

        return $hasil;
    }

    public function tampil($user_id) {
        $sql = "SELECT * FROM tasks WHERE user_id = ?";
        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        return mysqli_stmt_get_result($stmt);
    }

    public function ubah($id, $user_id, $nama, $status) {
        $sql = "UPDATE tasks
                SET nama_tugas = ?, status = ?
                WHERE id = ? AND user_id = ?";

        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ssii", $nama, $status, $id, $user_id);

        $hasil = mysqli_stmt_execute($stmt);

        if ($hasil) {
            $this->catatAktivitas("Mengubah tugas: " . $nama);
        }

        return $hasil;
    }

    public function hapus($id, $user_id) {
        $sql = "DELETE FROM tasks
                WHERE id = ? AND user_id = ?";

        $stmt = mysqli_prepare($this->koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);

        $hasil = mysqli_stmt_execute($stmt);

        if ($hasil) {
            $this->catatAktivitas("Menghapus tugas ID: " . $id);
        }

        return $hasil;
    }

    public static function total($koneksi, $user_id) {
        $sql = "SELECT COUNT(*) AS jumlah FROM tasks WHERE user_id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($hasil);

        return $data['jumlah'];
    }
}

?>
