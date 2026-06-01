<?php
class ActaController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();

        $acta = new Acta($db);
        $stmt = $acta->obtenerActas();

        include 'views/home.php';
    }
}
?>