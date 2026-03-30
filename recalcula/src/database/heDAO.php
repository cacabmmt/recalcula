<?php

require_once __DIR__.'/DB.php';
require_once __DIR__.'/../model/horaextra.php';

class heDAO {
    
    public function list(){
        $query = "SELECT idhe, he, descrição from horaextra";
        $sql = DB::getInstancia()->prepare($query);
        $sql->execute();
        return $sql->fetchAll();
    }
}