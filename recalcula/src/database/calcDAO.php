<?php

require_once __DIR__ . '/DB.php';

class CalcDAO {

    private $conn;

    public function __construct() {
        $this->conn = DB::getInstancia();
    }

    public function insert($idusuario, $tipo, $valor_original, $resultado) {

        $idbolsafam = null;
        $idinss = null;
        $idhe = null;
        $idfgts = null;
        $iddecimo = null;

        switch ($tipo) {
            case 'bolsa':
                $idbolsafam = 1;
                break;
            case 'inss':
                $idinss = 1;
                break;
            case 'horaextra':
                $idhe = 1;
                break;
            case 'fgts':
                $idfgts = 1;
                break;
            case 'decimo':
                $iddecimo = 1;
                break;
        }

        $sql = "INSERT INTO calculadora 
                (idusuario, data, idbolsafam, iddecimo, idfgts, idhe, idinss, valor_original, resultado)
                VALUES (?, CURDATE(), ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $idusuario,
            $idbolsafam,
            $iddecimo,
            $idfgts,
            $idhe,
            $idinss,
            $valor_original,
            $resultado
        ]);
    }
}