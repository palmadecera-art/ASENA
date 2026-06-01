<?php
class Acta {
    private $conn;
    private $table_name = "actas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerActas() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>