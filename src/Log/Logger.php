<?php
declare(strict_types=1);

namespace App\Log;

class Logger
{
    /** @var string */
    private $logPath;

    public function __construct(string $logPath)
    {
        $this->logPath = $logPath;

        $directory = dirname($logPath);

        if (!is_dir($directory)) {
            @mkdir($directory, 0777, true);
        }

        if (!file_exists($logPath)) {
            @touch($logPath);
        }
    }

    /**
     * Méthode principale pour écrire une erreur
     */
    public function writeError(string $text, array $extra = []): void
    {
        $timestamp = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

        $record = sprintf(
            '[%s] ERROR: %s | context=%s%s',
            $timestamp,
            $text,
            json_encode($extra, JSON_UNESCAPED_UNICODE),
            PHP_EOL
        );

        @file_put_contents($this->logPath, $record, FILE_APPEND);
    }

    /**
     * Méthode PSR-style pour que DBConnection puisse appeler error()
     */
    public function error(string $message, array $context = []): void
    {
        $this->writeError($message, $context);
    }

    /**
     * Optionnel : pour info ou warning si besoin plus tard
     */
    public function info(string $message, array $context = []): void
    {
        $this->writeError('[INFO] ' . $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->writeError('[WARNING] ' . $message, $context);
    }
}