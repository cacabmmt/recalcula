<?php

require_once __DIR__.'/DB.php';
require_once __DIR__.'/../model/inss.php';

class inssDAO {
    
    public function list(){
        $query = "SELECT idinss, teto, colaboracao_inss  from inss";
        $sql = DB::getInstancia()->prepare($query);
        $sql->execute();
        return $sql->fetchAll();
    }
}