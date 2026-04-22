<?php
    require "BaseController.php";
    require "../models/UserModel.php";
    require "../core/Session.php";

    class UserController extends BaseController {
        
        public function validateLogin() {
            $email = $_POST['email'] ?? NULL;
            $senha = $_POST['senha'] ?? NULL;

            $userModel = new UserModel();

            if ($email == NULL or $senha == NULL) {
                return $this->json([
                    "success" => false,
                    "message" => "Email e senha são obrigatórios"
                ]);
            }else if (!$userModel->validateLogin($email, $senha)) {
                return $this->json([
                    "success" => false,
                    "message" => "Email ou senha inválidos"
                ]);
            }else {
                $userData = $userModel->getByEmail($email);   
                
                Session::start();

                Session::set("user_id", $userData['cod_usuario']);
                Session::set("user_email", $userData['email']);
                Session::set("user_name", $userData['nome']); 
            
                return $this->json([
                    "success" => true,
                    "message" => "Login Correto"
                ]); // View que é para ir quando o login for bem sucedido
            }
        }
    
    }
?>


