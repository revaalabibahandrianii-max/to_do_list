
<?php

trait MencatatAktivitas {
    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas) {
        $this->riwayatAktivitas[] = $aktivitas;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['riwayat_aktivitas'])) {
            $_SESSION['riwayat_aktivitas'] = [];
        }

        $_SESSION['riwayat_aktivitas'][] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['riwayat_aktivitas'] ?? [];
    }
}

?>
