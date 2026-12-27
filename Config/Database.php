<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Gerenciador Singleton de conexão PDO com MySQL.
 * Carrega credenciais exclusivamente via variáveis de ambiente (.env) sem segredos fixos no código.
 */
class Database
{
    private static ?Database $instance = null;
    private ?PDO $connection = null;

    private string $host;
    private string $port;
    private string $dbName;
    private string $username;
    private string $password;
    private string $charset;

    private function __construct()
    {
        Env::load();

        $this->host = Env::get('DB_HOST', 'localhost') ?? 'localhost';
        $this->port = Env::get('DB_PORT', '3306') ?? '3306';
        $this->dbName = Env::get('DB_NAME', '') ?? '';
        $this->username = Env::get('DB_USER', '') ?? '';
        $this->password = Env::get('DB_PASS', '') ?? '';
        $this->charset = Env::get('DB_CHARSET', 'utf8mb4') ?? 'utf8mb4';

        if ($this->dbName === '' || $this->username === '') {
            error_log('Config\\Database: Variáveis de ambiente DB_NAME/DB_USER não configuradas.');
            throw new RuntimeException('Configuração de banco de dados indisponível.');
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $this->host,
            $this->port,
            $this->dbName,
            $this->charset
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ];

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            error_log('Config\\Database: Falha ao conectar ao MySQL: ' . $e->getMessage());
            throw new RuntimeException('Não foi possível conectar ao banco de dados no momento.', 0, $e);
        }
    }

    private function __clone() {}

    public function __wakeup(): void
    {
        throw new RuntimeException('Não é possível desserializar um singleton.');
    }

    /**
     * Retorna a única instância da classe Database.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    /**
     * Permite injeção de conexão em testes automatizados (ex.: SQLite em memória).
     */
    public static function setConnectionForTesting(?PDO $pdo): void
    {
        if ($pdo === null) {
            self::$instance = null;
            return;
        }

        $reflection = new \ReflectionClass(self::class);
        /** @var Database $mockInstance */
        $mockInstance = $reflection->newInstanceWithoutConstructor();
        $mockInstance->connection = $pdo;
        self::$instance = $mockInstance;
    }

    /**
     * Retorna a conexão PDO ativa.
     */
    public function getConnection(): PDO
    {
        if ($this->connection === null) {
            throw new RuntimeException('Conexão PDO não inicializada.');
        }

        return $this->connection;
    }
}
