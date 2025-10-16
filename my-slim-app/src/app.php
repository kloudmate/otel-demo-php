<?php

use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

// Require the middleware file
require_once __DIR__ . '/OtelMiddleware.php';

// Instantiate PHP-DI ContainerBuilder
$containerBuilder = new ContainerBuilder();

// Set up dependencies
(require __DIR__ . '/dependencies.php')($containerBuilder);

// Build PHP-DI Container instance
$container = $containerBuilder->build();

// Instantiate the app
AppFactory::setContainer($container);
$app = AppFactory::create();

// Register middleware
(require __DIR__ . '/middleware.php')($app);

// Register routes
(require __DIR__ . '/routes.php')($app);

return $app;