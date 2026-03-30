<?php
class Fgts{
    private $idfgts;
    private $salario_comhe_semdesconto;
    private $contribuicao_fgts;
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