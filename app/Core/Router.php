<?php
// app/Core/Router.php

class Router {

    private $controllers = [
        'auth'      => 'AuthController',
        'stagiaire' => 'StagiaireController',
        'encadrant' => 'EncadrantController',
        'rh'        => 'RHController',
    ];

    public function dispatch($page, $action) {
        $parts = explode('/', $page);
        $section = strtolower(isset($parts[0]) ? $parts[0] : 'auth');
        $subAction = $action ? $action : (isset($parts[1]) ? $parts[1] : 'index');

        $controllerName = isset($this->controllers[$section]) ? $this->controllers[$section] : null;

        if (!$controllerName) {
            http_response_code(404);
            die('<h1>404 - Page introuvable</h1>');
        }

        $controllerFile = ROOT_PATH . '/app/Controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            die("Contrôleur introuvable : " . htmlspecialchars($controllerName));
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        $method = $subAction;
        if (!method_exists($controller, $method)) {
            $method = 'index';
        }

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            die('<h1>404 - Action introuvable</h1>');
        }

        $controller->$method();
    }
}
