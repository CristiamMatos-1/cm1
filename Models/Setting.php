<?php

declare(strict_types=1);

namespace Models;

use Config\Database;
use PDO;

class Setting
{
    private PDO $db;
    private static ?array $cache = null;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Limpa o cache em memória (útil após atualizações ou em testes).
     */
    public static function clearCache(): void
    {
        self::$cache = null;
    }

    /**
     * Carrega todas as configurações em memória uma única vez por requisição (reduz N+1 queries).
     */
    private function warmCache(): void
    {
        if (self::$cache !== null) {
            return;
        }

        self::$cache = [];
        try {
            $stmt = $this->db->query('SELECT key_name, key_value FROM settings');
            if ($stmt) {
                while ($row = $stmt->fetch()) {
                    self::$cache[(string) $row['key_name']] = (string) $row['key_value'];
                }
            }
        } catch (\PDOException $e) {
            error_log('Models\\Setting::warmCache erro: ' . $e->getMessage());
            self::$cache = [];
        }
    }

    /**
     * Busca o valor de uma configuração pelo nome da chave.
     */
    public function get(string $keyName, string $default = ''): string
    {
        $this->warmCache();
        if (array_key_exists($keyName, self::$cache ?? [])) {
            return self::$cache[$keyName];
        }

        return $default;
    }

    /**
     * Salva ou atualiza o valor de uma configuração (compatível com MySQL e SQLite).
     */
    public function set(string $keyName, string $keyValue): bool
    {
        $driver = (string) $this->db->getAttribute(PDO::ATTR_DRIVER_NAME);

        if ($driver === 'sqlite') {
            $stmt = $this->db->prepare(
                'INSERT INTO settings (key_name, key_value) VALUES (:key_name, :key_value)
                 ON CONFLICT(key_name) DO UPDATE SET key_value = excluded.key_value'
            );
            $ok = $stmt->execute([
                ':key_name' => $keyName,
                ':key_value' => $keyValue,
            ]);
        } else {
            $stmt = $this->db->prepare(
                'INSERT INTO settings (key_name, key_value) VALUES (:key_name, :key_value)
                 ON DUPLICATE KEY UPDATE key_value = :update_value'
            );
            $stmt->bindValue(':key_name', $keyName, PDO::PARAM_STR);
            $stmt->bindValue(':key_value', $keyValue, PDO::PARAM_STR);
            $stmt->bindValue(':update_value', $keyValue, PDO::PARAM_STR);
            $ok = $stmt->execute();
        }

        if ($ok) {
            if (self::$cache === null) {
                self::$cache = [];
            }
            self::$cache[$keyName] = $keyValue;
        }

        return $ok;
    }

    /**
     * Retorna todas as configurações como um array associativo.
     */
    public function getAll(): array
    {
        $this->warmCache();
        return self::$cache ?? [];
    }
}
