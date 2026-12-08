
<?php
require_once __DIR__ . "/User.php";
require_once __DIR__ . "/MencatatAktivitas.php";

class PersonalUser extends User {
    use MencatatAktivitas;

    public function tampilkanNama() {
        $this->catatAktivitas("Melihat daftar tugas");
        return "To-Do List milik " . $this->getNama();
    }
}
?>
