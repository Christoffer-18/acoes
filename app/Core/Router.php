<?php
namespace App\Core; # Esta classe mora dentro da pasta lógica App\Core.

use App\Controllers\HomeController;

class Router
{
    public function dispatch(){
        $controller = new HomeController();
        $controller-> index();
    }
}