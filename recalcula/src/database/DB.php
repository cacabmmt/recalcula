<?php

abstract class DB{

    private static ?PDO $instancia = null;

    public static function getInstancia():PDO{
        if(self::$instancia === null){

            $config = parse_ini_file(__DIR__ . '/../../.env')?:[];

            $host = $config ['DB_HOST'] ?? 'localhost';
            $dbname = $config ['DB_NAME'] ?? 'recalcula';
            $user = $config ['DB_USER'] ?? 'root';
            $pass = $config ['DB_PASS'] ?? '';
            $charset = $config ['DB_CHARSET'] ?? 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

            try{
                self::$instancia = new PDO($dsn,$user,$pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ]);
            } catch (PDOException $e) {
                error_log('Erro ao conectar no banco:' . $e->getMessage());

            }

        }

        return self::$instancia;

    }

        protected function __construct(){ }
        private function __clone(){ }
        
}

?>