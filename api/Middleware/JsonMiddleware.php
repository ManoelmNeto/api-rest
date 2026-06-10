<?php

declare(strict_types=1);

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

class JsonMiddleware implements MiddlewareInterface
{
    public function process(Request $request, Handler $handler): Response
    {
        try {
            $response = $handler->handle($request);
        } catch (\Throwable $e) {
            $response = new SlimResponse(500);
            $response->getBody()->write(json_encode([
                'sucesso'  => false,
                'mensagem' => 'Erro interno no servidor.',
                'detalhe'  => $e->getMessage(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            return $response->withHeader('Content-Type', 'application/json');
        }

        return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
    }
}