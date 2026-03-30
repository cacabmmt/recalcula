<?php

require_once __DIR__.'/../database/DB.php';

    class Calculadora{

        private $id_calculadora;
        private $data;
        private $idbolsafam;
        private $iddecimo;
        private $idfgts;
        private $idhe;
        private $idinss;
        private $valor_original;
        private $resultado;

        
        public function __construct() {}

        public function __set($name, $value)
        {
            $this->$name = $value;
        }

        public function __get($name)
        {
            return $this->$name;
        }

    }