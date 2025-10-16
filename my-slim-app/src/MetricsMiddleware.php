<?php

declare(strict_types=1);

namespace App;

use OpenTelemetry\API\Metrics\MeterProviderInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class MetricsMiddleware implements MiddlewareInterface
{
    private MeterProviderInterface $meterProvider;

    public function __construct(MeterProviderInterface $meterProvider)
    {
        $this->meterProvider = $meterProvider;
    }

    public function process(Request $request, RequestHandler $handler): Response
    {
        $meter = $this->meterProvider->getMeter('slim-app');
        $requestCounter = $meter->createCounter('http.requests', 'requests', 'Number of HTTP requests');
        $requestDuration = $meter->createHistogram('http.request_duration', 'ms', 'HTTP request duration');

        $start = microtime(true);
        $requestCounter->add(1);

        try {
            $response = $handler->handle($request);
            return $response;
        } finally {
            $duration = (microtime(true) - $start) * 1000;
            $requestDuration->record($duration);
        }
    }
}