<?php
    class DataBase {
        private static $instance = NULL;

        public static function getConn(){
            // Instancia se n tiver instanciado ainda
            if (self::$instance == NULL){
                self::$instance = new PDO(
                    "mysql:host=localhost;dbname=nomedobancodaloja;charset=utf8",
                    "root",
                    "");
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }

            return self::$instance;
        }
    }
?>