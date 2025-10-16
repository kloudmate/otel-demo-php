# Slim Framework OpenTelemetry Instrumentation Example

This project demonstrates how to manually instrument a PHP application built with the Slim framework using OpenTelemetry. It provides a practical example of how to set up tracing, logging, and metrics for all incoming requests using a middleware-based approach.

## Key Components for Instrumentation

This example uses a middleware-based approach to centralize the instrumentation logic. Here are the key files and components you should pay attention to when instrumenting your own application:

### 1. `src/OtelMiddleware.php`

This is the core of the tracing instrumentation. It's a Slim middleware that intercepts every incoming HTTP request, creates an OpenTelemetry span, and adds relevant attributes like the HTTP method, URL, and status code.

### 2. `src/MetricsMiddleware.php`

This middleware captures standard HTTP request metrics, such as the number of requests and the request duration.

### 3. `src/dependencies.php`

This file is responsible for setting up the OpenTelemetry SDK and the dependency injection container. It configures the `TracerProvider`, `MeterProvider`, `LoggerInterface`, and the middleware. You'll need to configure your OTLP endpoint and authentication token here.

### 4. `src/middleware.php`

This file registers the `OtelMiddleware` and `MetricsMiddleware` with the Slim application, ensuring that they're executed for every request.

### 5. `composer.json`

This file lists all the required OpenTelemetry packages. You'll need to include the following packages in your `composer.json` to get started:

```json
"require": {
    "open-telemetry/sdk": "^1.0",
    "open-telemetry/exporter-otlp": "^1.0",
    "php-di/php-di": "^6.3",
    "monolog/monolog": "^2.10",
    "open-telemetry/opentelemetry-logger-monolog": "^1.0",
    "open-telemetry/sdk-metrics": "^1.0"
}
```

## Project Structure

-   `public/index.php`: The entry point of the application.
-   `src/app.php`: The file that bootstraps the Slim application, container, middleware, and routes.
-   `src/routes.php`: Defines the application routes.
-   `src/dependencies.php`: Sets up the application dependencies, including the OpenTelemetry tracer, logger, and meter.
-   `src/middleware.php`: Registers the application middleware.
-   `src/OtelMiddleware.php`: The OpenTelemetry middleware for tracing.
-   `src/MetricsMiddleware.php`: The OpenTelemetry middleware for metrics.
-   `src/Otel/Logs.php`: A helper class for creating the OpenTelemetry logger.
-   `composer.json`: The Composer configuration file.

## Installation and Usage

1.  **Clone the repository** and navigate to the `my-slim-app` directory.
2.  **Install dependencies:** `composer install`
3.  **Configure your OTLP endpoint and token** in `src/dependencies.php`.
4.  **Run the application:** `php -S localhost:8080 -t public`

You can then access the application at `http://localhost:8080` and see the traces, logs, and metrics in your OpenTelemetry backend.

## Available Routes

-   `GET /`: Displays a welcome message and generates a log and a trace.
-   `GET /about`: Displays the about page and generates a trace.
-   `GET /hello/{name}`: Displays a greeting to the specified name and generates a trace.
-   `GET /jobs`: Displays a message and generates a custom metric.