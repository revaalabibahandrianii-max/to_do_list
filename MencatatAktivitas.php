
<?php
trait MencatatAktivitas {
    private $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas) {
        $this->riwayatAktivitas[] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas() {
        return $this->riwayatAktivitas;
    }
}
?>
