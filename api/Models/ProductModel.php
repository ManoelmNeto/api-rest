<?php

declare(strict_types=1);

namespace App\Models;

class ProductModel
{
    private static array $products = [
        1 => [
            'id'            => 1,
            'nome'          => 'Notebook Dell ',
            'descricao'     => 'intel Core i7 + ssd 500gb',
            'preco'         => 5789.90,
            'estoque'       => 15,
            'criado_em'     => '2026-01-10 09:00:00',
            'atualizado_em' => '2026-01-10 09:00:00',
        ],
        2 => [
            'id'            => 2,
            'nome'          => 'monitor',
            'descricao'     => 'HD 4k',
            'preco'         => 349.90,
            'estoque'       => 42,
            'criado_em'     => '2026-01-11 10:30:00',
            'atualizado_em' => '2026-01-11 10:30:00',
        ],
        3 => [
            'id'            => 3,
            'nome'          => 'Teclado Mecânico mancer',
            'descricao'     => 'Teclado com fio',
            'preco'         => 99.00,
            'estoque'       => 3,
            'criado_em'     => '2026-01-12 14:00:00',
            'atualizado_em' => '2026-01-12 14:00:00',
        ],
    ];

    private static int $nextId = 4;

    public function findAll(): array
    {
        return array_values(self::$products);
    }

    public function findById(int $id): ?array
    {
        return self::$products[$id] ?? null;
    }

    public function create(array $data): array
    {
        $now     = date('Y-m-d H:i:s');
        $product = [
            'id'            => self::$nextId,
            'nome'          => $data['nome'],
            'descricao'     => $data['descricao'] ?? '',
            'preco'         => (float) $data['preco'],
            'estoque'       => (int) ($data['estoque'] ?? 0),
            'criado_em'     => $now,
            'atualizado_em' => $now,
        ];
        self::$products[self::$nextId] = $product;
        self::$nextId++;
        return $product;
    }

    public function update(int $id, array $data): ?array
    {
        if (!isset(self::$products[$id])) return null;

        $e = self::$products[$id];
        $updated = [
            'id'            => $id,
            'nome'          => $data['nome']      ?? $e['nome'],
            'descricao'     => $data['descricao'] ?? $e['descricao'],
            'preco'         => isset($data['preco'])   ? (float) $data['preco']   : $e['preco'],
            'estoque'       => isset($data['estoque']) ? (int)   $data['estoque'] : $e['estoque'],
            'criado_em'     => $e['criado_em'],
            'atualizado_em' => date('Y-m-d H:i:s'),
        ];
        self::$products[$id] = $updated;
        return $updated;
    }

    public function delete(int $id): bool
    {
        if (!isset(self::$products[$id])) return false;
        unset(self::$products[$id]);
        return true;
    }
}