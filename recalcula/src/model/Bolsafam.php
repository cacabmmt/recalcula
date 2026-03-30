<?php
class Bolsafam{
    private $idbolsafam;
    private $renda_familia;
    private $membros_familia;
    private $criancas_0a6;
    private $crianca_adolecente_geste;
    private $bolsafamilia;
    private $resultado;

    public function __construct() { } 

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function __get($name)
    {
        return $this->$name;
    }
}
?>