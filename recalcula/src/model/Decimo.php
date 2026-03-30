<?php
class Decimo{
    private $idterceirio;
    private $salario_comhe_semdesconto;
    private $mes_trabalho;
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