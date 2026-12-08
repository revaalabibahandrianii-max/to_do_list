
<?php

require_once __DIR__ . "/User.php";
require_once __DIR__ . "/../trait/MencatatAktivitas.php";

class PersonalUser extends User {
    use MencatatAktivitas;

    public function tampilkanNama() {
        return "To-Do List milik " . $this->getNama();
    }
}

?>
