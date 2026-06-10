<?php

declare(strict_types=1);

use App\Controllers\ProductController;
use Slim\App;

return function (App $app): void {

    $app->get('/', function ($request, $response) {
        $response->getBody()->write(json_encode([
            'api'    => 'Slim REST API',
            'versao' => '1.0.0',
            'status' => 'online',
            'rotas'  => [
                'GET    /produtos'      => 'Lista todos os produtos',
                'GET    /produtos/{id}' => 'Busca produto por ID',
                'POST   /produtos'      => 'Cria novo produto',
                'PUT    /produtos/{id}' => 'Atualiza produto existente',
                'DELETE /produtos/{id}' => 'Remove produto',
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->group('/produtos', function (\Slim\Routing\RouteCollectorProxy $group) {
        $group->get('',                    [ProductController::class, 'index']);
        $group->get('/{id:[0-9]+}',        [ProductController::class, 'show']);
        $group->post('',                   [ProductController::class, 'store']);
        $group->put('/{id:[0-9]+}',        [ProductController::class, 'update']);
        $group->delete('/{id:[0-9]+}',     [ProductController::class, 'destroy']);
    });
};