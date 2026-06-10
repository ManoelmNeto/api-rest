<?php

declare(strict_types=1);

use App\Controllers\ProductController;
use App\Models\ProductModel;
use DI\ContainerBuilder;

$builder = new ContainerBuilder();

$builder->addDefinitions([
    ProductModel::class     => \DI\create(ProductModel::class),
    ProductController::class => \DI\autowire(ProductController::class),
]);

return $builder->build();