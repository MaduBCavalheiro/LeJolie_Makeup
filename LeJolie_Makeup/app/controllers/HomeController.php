<?php
    require "../app/controllers/BaseController.php";

    class HomeController extends BaseController {
        public function index() {
            $this->show_view("home.php");
        }
    }

?>
