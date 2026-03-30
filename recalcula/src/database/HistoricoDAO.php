<?php
require_once __DIR__ . '/DB.php';

class HistoricoDAO {

    private $conn;

    public function __construct() {
        $this->conn = DB::getInstancia();
    }

    public function listarPorUsuario($idusuario) {
        $sql = "SELECT * FROM calculadora 
                WHERE idusuario = ? 
                ORDER BY data DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idusuario]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}