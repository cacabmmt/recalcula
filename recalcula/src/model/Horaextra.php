<?php
class Horaextra{
    private $idhe;
    private $cpf;
    private $jornada_sem;
    private $he_noite;
    private $he_normal;
    private $he_doming_feriado;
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