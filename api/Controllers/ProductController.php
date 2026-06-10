<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProductModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ProductController
{
    public function __construct(private readonly ProductModel $model) {}

    // GET /produtos
    public function index(Request $request, Response $response): Response
    {
        $products = $this->model->findAll();
        return $this->json($response, [
            'sucesso'  => true,
            'total'    => count($products),
            'produtos' => $products,
        ]);
    }

    // GET /produtos/{id}
    public function show(Request $request, Response $response, array $args): Response
    {
        $id      = (int) $args['id'];
        $product = $this->model->findById($id);

        if (!$product) {
            return $this->json($response, [
                'sucesso'  => false,
                'mensagem' => "Produto com ID {$id} não encontrado.",
            ], 404);
        }

        return $this->json($response, ['sucesso' => true, 'produto' => $product]);
    }

    // POST /produtos
    public function store(Request $request, Response $response): Response
    {
        $body   = (array) $request->getParsedBody();
        $errors = $this->validate($body, ['nome', 'preco']);

        if ($errors) {
            return $this->json($response, ['sucesso' => false, 'erros' => $errors], 422);
        }

        $product = $this->model->create($body);
        return $this->json($response, [
            'sucesso'  => true,
            'mensagem' => 'Produto criado com sucesso.',
            'produto'  => $product,
        ], 201);
    }

    // PUT /produtos/{id}
    public function update(Request $request, Response $response, array $args): Response
    {
        $id   = (int) $args['id'];
        $body = (array) $request->getParsedBody();

        if (empty($body)) {
            return $this->json($response, [
                'sucesso'  => false,
                'mensagem' => 'Nenhum dado enviado para atualização.',
            ], 400);
        }

        $product = $this->model->update($id, $body);

        if (!$product) {
            return $this->json($response, [
                'sucesso'  => false,
                'mensagem' => "Produto com ID {$id} não encontrado.",
            ], 404);
        }

        return $this->json($response, [
            'sucesso'  => true,
            'mensagem' => 'Produto atualizado com sucesso.',
            'produto'  => $product,
        ]);
    }

    // DELETE /produtos/{id}
    public function destroy(Request $request, Response $response, array $args): Response
    {
        $id      = (int) $args['id'];
        $deleted = $this->model->delete($id);

        if (!$deleted) {
            return $this->json($response, [
                'sucesso'  => false,
                'mensagem' => "Produto com ID {$id} não encontrado.",
            ], 404);
        }

        return $this->json($response, [
            'sucesso'  => true,
            'mensagem' => "Produto com ID {$id} removido com sucesso.",
        ]);
    }

    // Helpers
    private function json(Response $response, mixed $data, int $status = 200): Response
    {
        $response->getBody()->write(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }

    private function validate(array $data, array $required): array
    {
        $errors = [];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                $errors[] = "O campo '{$field}' é obrigatório.";
            }
        }
        return $errors;
    }
}