<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Gerenciador Singleton de conexão PDO (MySQL em produção / SQLite explícito em testes).
 * Carrega credenciais exclusivamente via variáveis de ambiente (.env) — sem segredos fixos no código.
 * Conformidade: ISO/IEC 25010 (Segurança, Confiabilidade e Portabilidade).
 */
class Database
{
    private static ?Database $instance = null;
    private ?PDO $connection = null;
    private ?string $lastError = null;
    private string $driver = 'mysql';

    private function __construct()
    {
        $this->connect();
    }

    private function __clone() {}

    public function __wakeup(): void
    {
        throw new RuntimeException('Não é possível desserializar um singleton.');
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Reinicia a instância singleton (útil em testes automatizados).
     */
    public static function reset(): void
    {
        self::$instance = null;
    }

    /**
     * Injeta conexão PDO para testes automatizados (ex.: SQLite in-memory).
     */
    public static function setConnectionForTesting(?PDO $pdo, string $driver = 'sqlite'): void
    {
        if ($pdo === null) {
            self::$instance = null;
            return;
        }

        $reflection = new \ReflectionClass(self::class);
        /** @var Database $mockInstance */
        $mockInstance = $reflection->newInstanceWithoutConstructor();
        $mockInstance->connection = $pdo;
        $mockInstance->driver = $driver;
        $mockInstance->lastError = null;
        self::$instance = $mockInstance;
    }

    public function isConnected(): bool
    {
        return $this->connection instanceof PDO;
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    public function getLastError(): ?string
    {
        return $this->lastError;
    }

    public function getConnection(): PDO
    {
        if (!$this->connection instanceof PDO) {
            throw new RuntimeException('Banco de dados indisponível: ' . ($this->lastError ?? 'conexão não estabelecida'));
        }
        return $this->connection;
    }

    public function isSqlite(): bool
    {
        return $this->driver === 'sqlite';
    }

    private function connect(): void
    {
        $driver = strtolower((string) App::env('DB_CONNECTION', 'mysql'));
        $this->driver = $driver === 'sqlite' ? 'sqlite' : 'mysql';

        if ($this->driver === 'sqlite') {
            $this->connectSqlite((string) App::env('DB_DATABASE', App::rootPath() . '/storage/database.sqlite'));
            return;
        }

        $host = (string) App::env('DB_HOST', '127.0.0.1');
        $port = (string) App::env('DB_PORT', '3306');
        $name = (string) App::env('DB_NAME', '');
        $user = (string) App::env('DB_USER', '');
        $pass = (string) App::env('DB_PASS', '');
        $charset = (string) App::env('DB_CHARSET', 'utf8mb4');

        if ($name === '' || $user === '') {
            $this->lastError = 'Variáveis de ambiente DB_NAME/DB_USER não configuradas.';
            error_log('Config\\Database: ' . $this->lastError);
            if (App::envBool('DB_SQLITE_FALLBACK', false)) {
                $this->connectSqlite(App::rootPath() . '/storage/database.sqlite');
            }
            return;
        }

        try {
            $this->connection = $this->createMysqlPdo($host, $port, $name, $user, $pass, $charset);
        } catch (PDOException $e) {
            // Em hospedagem cPanel, "localhost" tenta Unix socket e pode falhar com [2002].
            // Faz fallback automático para TCP 127.0.0.1 antes de declarar falha.
            if (strtolower($host) === 'localhost' && str_contains($e->getMessage(), '2002')) {
                try {
                    $this->connection = $this->createMysqlPdo('127.0.0.1', $port, $name, $user, $pass, $charset);
                    return;
                } catch (PDOException $retryException) {
                    $e = $retryException;
                }
            }

            $this->lastError = $e->getMessage();
            $this->connection = null;
            error_log('Config\\Database: Falha ao conectar ao MySQL: ' . $e->getMessage());

            if (App::envBool('DB_SQLITE_FALLBACK', false)) {
                $this->connectSqlite(App::rootPath() . '/storage/database.sqlite');
            }
        }
    }

    private function createMysqlPdo(
        string $host,
        string $port,
        string $name,
        string $user,
        string $pass,
        string $charset
    ): PDO {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $name, $charset);
        $options = $this->pdoOptions();
        if (defined('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')) {
            $options[PDO::MYSQL_ATTR_USE_BUFFERED_QUERY] = true;
        }
        return new PDO($dsn, $user, $pass, $options);
    }

    private function connectSqlite(string $path): void
    {
        try {
            if ($path !== ':memory:') {
                $dir = dirname($path);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
            }
            $this->driver = 'sqlite';
            $this->connection = new PDO('sqlite:' . $path, null, null, $this->pdoOptions());
            $this->connection->exec('PRAGMA foreign_keys = ON');
            $this->lastError = null;
        } catch (PDOException $e) {
            $this->connection = null;
            $this->lastError = $e->getMessage();
            error_log('Config\\Database: Falha SQLite: ' . $e->getMessage());
        }
    }

    private function pdoOptions(): array
    {
        return [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ];
    }
}
