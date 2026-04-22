<?php
    require "BaseModel.php";

    class UserModel extends BaseModel {
        public function list() {
            $stmt = $this->db->prepare("SELECT * FROM usuarios");
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getById($id) {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE cod_usuario = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function validateLogin($email, $senha) {
            $stmt = $this->db->prepare("SELECT senha FROM usuarios WHERE email = :email");
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Senha bate com a senha hash do banco de dados?
            return $user && password_verify($senha, $user['senha']);
        }

        public function getByEmail($email) {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email");
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
?>