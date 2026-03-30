<?php

require_once __DIR__.'/DB.php';
require_once __DIR__.'/../model/bolsafam.php';

class BolsafamDAO {
    
    public function list(){
        $query = "SELECT idbolsafam, regra, valor  from bolsafamilia";
        $sql = DB::getInstancia()->prepare($query);
        $sql->execute();
        return $sql->fetchAll();
    }
}