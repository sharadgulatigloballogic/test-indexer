<?php

declare(strict_types=1);

namespace TestProject\Services;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Formatter\LineFormatter;

class LoggerService
{
    private Logger $logger;

    public function __construct()
    {
        $this->logger = new Logger('TestProject');
        
        // Console handler for development
        $consoleHandler = new StreamHandler('php://stdout', Logger::INFO);
        $consoleHandler->setFormatter(new LineFormatter(
            "[%datetime%] %level_name%: %message% %context%\n"
        ));
        
        // File handler for production
        $fileHandler = new RotatingFileHandler(
            __DIR__ . '/../../logs/app.log',
            0,
            Logger::INFO
        );
        
        $this->logger->pushHandler($consoleHandler);
        $this->logger->pushHandler($fileHandler);
    }

    public function info(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->logger->debug($message, $context);
    }
}