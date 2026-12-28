<?php

namespace App\Core;

use App\Controllers\HomeController;
use App\Controllers\LoginController;

class Router
{
    public function dispatch()
    {
        $basePath = '/acoes/public'; // onde o site mora no XAMPP

        // 1. Pega só o caminho da URL
        // Ex: "/acoes/public/login/autenticar"
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // 2. Corta o "/acoes/public" do começo
        // Assim "/acoes/public/login/autenticar" vira "/login/autenticar"
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // 3. Tira a barra do final (se sobrar vazio, vira "/")
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // 4. Vê se foi GET (abriu página) ou POST (enviou formulário)
        $method = $_SERVER['REQUEST_METHOD'];

        // 5. Decide qual Controller chamar!
        if ($uri === '/' && $method === 'GET') {
            if (empty($_SESSION['idusuarios'])) {
                header('Location: /acoes/public/login');
                // header('Location: /acoes/Controllers/LoginController'); // não logado? vai pro login
                exit;
            }
            $controller = new HomeController();
            $controller->index();
            return;
        }

        if ($uri === '/login' && $method === 'GET') {
            $controller = new LoginController();
            $controller->index(); // mostra a tela de login
            return;
        }

        if ($uri === '/login/autenticar' && $method === 'POST') {
            $controller = new LoginController();
            $controller->autenticar(); // confere email e senha no banco
            return;
        }

        if ($uri === '/logout' && $method === 'GET') {
            $controller = new LoginController();
            $controller->logout(); // sai da conta
            return;
        }

        http_response_code(404);
        echo 'Página não encontrada (404)';
    }
}