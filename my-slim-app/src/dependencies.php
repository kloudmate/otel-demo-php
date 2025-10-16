<?php
use DI\ContainerBuilder;
use App\MetricsMiddleware;
use App\Otel\Logs;
use OpenTelemetry\Contrib\Otlp\OtlpHttpTransportFactory;
use OpenTelemetry\Contrib\Otlp\MetricExporter;
use OpenTelemetry\Contrib\Otlp\SpanExporter;
use OpenTelemetry\SDK\Metrics\MeterProvider;
use OpenTelemetry\SDK\Metrics\MetricReader\ExportingReader;
use OpenTelemetry\SDK\Resource\ResourceInfo;
use OpenTelemetry\SDK\Resource\ResourceInfoFactory;
use OpenTelemetry\SemConv\ResourceAttributes;
use OpenTelemetry\SDK\Common\Attribute\Attributes;
use OpenTelemetry\SDK\Trace\SpanProcessor\SimpleSpanProcessor;
use OpenTelemetry\SDK\Trace\TracerProvider;
use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;

return function (ContainerBuilder $containerBuilder) {
    $containerBuilder->addDefinitions([
        'settings' => [
            'displayErrorDetails' => true, // Set to false in production
        ],
        'app.name' => function (ContainerInterface $c) {
            $composer = json_decode(file_get_contents(__DIR__ . '/../composer.json'), true);
            return $composer['name'];
        },
        'otel.base_url' => 'https://otel.kloudmate.com:4318',
        'otel.auth_key' => 'ADDD_WORKSPACE_PRIVATE_KEY',
        'otel.transport.traces' => function (ContainerInterface $c) {
            $transportFactory = new OtlpHttpTransportFactory();
            return $transportFactory->create(
                $c->get('otel.base_url') . '/v1/traces',
                'application/json',
                [
                    'Authorization' => $c->get('otel.auth_key'),
                ]
            );
        },
        'otel.transport.logs' => function (ContainerInterface $c) {
            $transportFactory = new OtlpHttpTransportFactory();
            return $transportFactory->create(
                $c->get('otel.base_url') . '/v1/logs',
                'application/json',
                [
                    'Authorization' => $c->get('otel.auth_key'),
                ]
            );
        },
        'otel.transport.metrics' => function (ContainerInterface $c) {
            $transportFactory = new OtlpHttpTransportFactory();
            return $transportFactory->create(
                $c->get('otel.base_url') . '/v1/metrics',
                'application/json',
                [
                    'Authorization' => $c->get('otel.auth_key'),
                ]
            );
        },
        MeterProvider::class => function (ContainerInterface $c) {
            $exporter = new MetricExporter($c->get('otel.transport.metrics'));
            $reader = new ExportingReader($exporter);
            return MeterProvider::builder()
                ->addReader($reader)
                ->setResource(
                    ResourceInfoFactory::defaultResource()->merge(
                        ResourceInfo::create(Attributes::create([
                            ResourceAttributes::SERVICE_NAME => $c->get('app.name'),
                        ]))
                    )
                )
                ->build();
        },
        TracerProvider::class => function (ContainerInterface $c) {
            $transport = $c->get('otel.transport.traces');
            $exporter = new SpanExporter($transport);
            $spanProcessor = new SimpleSpanProcessor($exporter);
            return new TracerProvider($spanProcessor);
        },
        LoggerInterface::class => function (ContainerInterface $c) {
            return Logs::createLogger($c->get('otel.transport.logs'), $c->get('app.name'));
        },
        'tracer' => function (ContainerInterface $c) {
            $tracerProvider = $c->get(TracerProvider::class);
            return $tracerProvider->getTracer($c->get('app.name'));
        },
        OtelMiddleware::class => function (ContainerInterface $c) {
            return new OtelMiddleware($c->get('tracer'));
        },
        MetricsMiddleware::class => function (ContainerInterface $c) {
            return new MetricsMiddleware($c->get(MeterProvider::class));
        },
    ]);
};