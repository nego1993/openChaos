<?php

/** @var \Laravel\Lumen\Routing\Router $router */

// API Routes
$router->group(['prefix' => 'api'], function () use ($router) {
    
    // Chaos Engineering endpoints
    $router->post('/iniciar-caos', 'ChaosController@iniciarCaos');
    $router->get('/status-caos', 'ChaosController@statusCaos');
    $router->get('/tipos-caos', 'ChaosController@listarTipos');
    
    // Health check
    $router->get('/health', function () {
        return ['status' => 'ok', 'service' => 'painel-controle'];
    });
});