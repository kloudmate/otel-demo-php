<?php

use Slim\App;

return function (App $app) {
    $app->add(\App\MetricsMiddleware::class);
    $app->add(OtelMiddleware::class);
};