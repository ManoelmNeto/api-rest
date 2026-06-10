<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Middleware\JsonMiddleware;
use Slim\Factory\AppFactory;

$container = require __DIR__ . '/../container.php'


AppFactory::setContainer($container);
$app = AppFactory::create();


$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->add(new JsonMiddleware());


$errorMiddleware = $app->addErrorMiddleware(true, true, true);


$errorMiddleware->setErrorHandler(
    \Slim\Exception\HttpNotFoundException::class,
    function ($request, $exception, $displayErrorDetails) use ($app) {
        $response = $app->getResponseFactory()->createResponse();
        $response->getBody()->write(json_encode([
            'sucesso'  => false,
            'mensagem' => 'Rota não encontrada.',
            'uri'      => (string) $request->getUri(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
    }
);

$errorMiddleware->setErrorHandler(
    \Slim\Exception\HttpMethodNotAllowedException::class,
    function ($request, $exception, $displayErrorDetails) use ($app) {
        $response = $app->getResponseFactory()->createResponse();
        $response->getBody()->write(json_encode([
            'sucesso'  => false,
            'mensagem' => 'Método HTTP não permitido.',
            'metodo'   => $request->getMethod(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(405);
    }
);

(require __DIR__ . '/../routes.php')($app);

$app->run();