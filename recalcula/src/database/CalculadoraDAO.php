<?php

    require_once __DIR__ .'/DB.php';
    require_once __DIR__ .'/../model/Bolsafam.php';
    require_once __DIR__ .'/../model/Decimo.php';
    require_once __DIR__ .'/../model/Fgts.php';
    require_once __DIR__ .'/../model/Horaextra.php';
    require_once __DIR__ .'/../model/Inss.php';
    require_once __DIR__ .'/../model/Calculadora.php';


    class CalculadoraDAO{

    public function list(?Calculadora $obj = null){
            $query = 'SELECT 
                        id_calculadora, data, idbolsafam, iddecimo, idfgts, idhe, idinss, valor_original, resultado
                    from calculadora';
            
            if($obj !== null){
                $query .= ' WHERE id_calculadora = :id_calculadora';
                $sql = DB::getInstancia()->prepare($query);
                $parametros = [':id_calculadora'=> $obj->id_calculadora];
                $sql->execute($parametros);
            }else{
                $sql = DB::getInstancia()->prepare($query);
                $sql->execute();
            }
            return $sql->fetchAll();
        }

    }

?>