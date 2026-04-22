<?php

class Router {
    private $routes = [
        '/' => 'HomeController.index',
        '/home/' => "HomeController.index",
        'produtos/' => 'ProdutoController.list',
        'produtos/:slug' => 'ProdutoController.show_produto',
        'produtos/adicionar' => 'ProdutoController.show_adicionar',
        'produtos/adicionar_push' => 'ProdutoController.adicionar',
        'login/validar' => 'UserController.validateLogin'
    ];

    // Retorno é um array com dois elementos, a rota e o parâmetro (caso tenha, se não tiver esse elemento é um NULL)
    public function process_url($url) {
        if (isset($this->routes[$url])){
            return [$url, NULL];
        }

        // Considerando que a URL possa receber apenas UM (1) parâmetro!!!!

        $parts = explode('/', $url);
        $param = array_pop($parts);

        $route = implode('/', $parts) . '/:slug';

        if (!isset($this->routes[$route])){
            // Rota não encontrada, mexer nisso aqui depois para ficar mais bonitinho
            exit("Rota não encontrada"); 
        }

        return [$route, $param];
    }

    public function dispatch($url) {
        [$route, $param] = $this->process_url($url);

        [$controller, $method] = explode('.', $this->routes[$route]);

        require "../app/controllers/$controller.php";

        $controller = new $controller();

        if ($param)
            $controller->$method($param);
        else
            $controller->$method();
    }
}

?>