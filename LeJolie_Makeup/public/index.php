<?php
    require "../app/core/Router.php";
    require "../app/core/Session.php";

    Session::start();
    Session::checkTimeout();

    $router = new Router();

    $router->dispatch($_SERVER['REQUEST_URI']);
    #echo $_SERVER['REQUEST_URI']
?>