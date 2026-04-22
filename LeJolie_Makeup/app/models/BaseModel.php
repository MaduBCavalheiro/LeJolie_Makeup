<?php
    require "../core/DataBase.php";

    class BaseModel {
        protected $db = NULL;

        public function __construct(){
            $this->db = DataBase::getConn();
        }
    }
?>