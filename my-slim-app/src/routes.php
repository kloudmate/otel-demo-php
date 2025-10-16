<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use OpenTelemetry\SDK\Metrics\MeterProvider;
use Psr\Log\LoggerInterface;
use Slim\App;

return function (App $app) {
    $app->get('/', function (Request $request, Response $response) {
        $logger = $this->get(LoggerInterface::class);
        $logger->info('Hello, world!');
        $response->getBody()->write('<h1>Welcome to my Slim application!</h1>');
        return $response;
    });

    $app->get('/about', function (Request $request, Response $response) {
        $response->getBody()->write('<h1>About Us</h1><p>This is the about page.</p>');
        return $response;
    });

    $app->get('/hello/{name}', function (Request $request, Response $response, array $args) {
        $name = $args['name'];
        $response->getBody()->write("Hello, $name");
        return $response;
    });

    $app->get('/jobs', function (Request $request, Response $response) {
        $meterProvider = $this->get(MeterProvider::class);
        $up_down = $meterProvider
            ->getMeter('demo_meter')
            ->createUpDownCounter('queued', 'jobs', 'The number of jobs enqueued');
        //jobs come in
        $up_down->add(5);
        //job completed
        $up_down->add(-1);
        //more jobs come in
        $up_down->add(2);

        $meterProvider->forceFlush();

        $response->getBody()->write('<h1>Jobs metric created!</h1>');
        return $response;
    });
};