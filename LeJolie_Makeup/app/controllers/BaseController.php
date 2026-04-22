<?php
    class BaseController {
        protected function json($data) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($data);
            exit;
        }

        protected function show_view($file, $data=NULL) {
            if ($data)
                extract($data);

            require "../app/views/$file";
        }

        protected function requireLogin() {
            if (!Session::get("user_id")) {
                $this->show_view("loginNecessario.php");
            }
        }

        protected function requireAdmin() {
            if (!Session::get("is_admin")) {
                $this->show_view("acessoNegado.php");
            }
        }
    }
?>