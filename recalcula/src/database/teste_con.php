<?php
require_once 'DB.php';

try{
    $conn = DB::getInstancia();
    echo 'Conectou';
} catch(RuntimeException $e){
    $e->getMessage();
}
?>