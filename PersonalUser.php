
<?php
require_once __DIR__ . "/User.php";

class PersonalUser extends User {
    public function tampilkanNama() {
        return "To-Do List milik " . $this->getNama();
    }
}
?>
