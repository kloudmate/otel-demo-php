<?php

declare(strict_types=1);

namespace App\Otel;

use Monolog\Logger;
use OpenTelemetry\Contrib\Logs\Monolog\Handler;
use OpenTelemetry\SDK\Logs\LoggerProvider;
use OpenTelemetry\SDK\Logs\Processor\SimpleLogRecordProcessor;
use OpenTelemetry\Contrib\Otlp\LogsExporter;
use OpenTelemetry\SDK\Common\Export\TransportInterface;
use OpenTelemetry\SDK\Resource\ResourceInfoFactory;
use Psr\Log\LogLevel;

class Logs
{
    public static function createLogger(TransportInterface $transport, string $appName): Logger
    {
        $exporter = new LogsExporter($transport);
        $logProcessor = new SimpleLogRecordProcessor($exporter);

        $loggerProvider = LoggerProvider::builder()
            ->addLogRecordProcessor($logProcessor)
            ->setResource(ResourceInfoFactory::emptyResource())
            ->build();

        $handler = new Handler(
            $loggerProvider,
            LogLevel::INFO,
        );

        return new Logger($appName, [$handler]);
    }
}