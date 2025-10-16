<?php

use OpenTelemetry\API\Trace\TracerInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class OtelMiddleware implements MiddlewareInterface
{
    private TracerInterface $tracer;

    public function __construct(TracerInterface $tracer)
    {
        $this->tracer = $tracer;
    }

    public function process(Request $request, RequestHandler $handler): Response
    {
        $span = $this->tracer->spanBuilder('http.request')->startSpan();
        $scope = $span->activate();

        try {
            $response = $handler->handle($request);

            $span->setAttribute('http.method', $request->getMethod());
            $span->setAttribute('http.url', (string) $request->getUri());
            $span->setAttribute('http.status_code', $response->getStatusCode());

            return $response;
        } catch (\Throwable $e) {
            $span->recordException($e);
            throw $e;
        } finally {
            $span->end();
            $scope->detach();
        }
    }
}