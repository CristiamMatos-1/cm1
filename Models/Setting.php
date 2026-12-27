<?php

declare(strict_types=1);

namespace Models;

use Core\Model;
use PDO;
use Throwable;

/**
 * Modelo de configurações chave/valor com cache estático por requisição (ISO/IEC 25010 - Desempenho).
 */
class Setting extends Model
{
    /** @var array<string, string>|null */
    private static ?array $cache = null;

    public static function clearCache(): void
    {
        self::$cache = null;
    }

    public function get(string $keyName, string $default = ''): string
    {
        $all = $this->getAll();
        if (array_key_exists($keyName, $all) && $all[$keyName] !== null) {
            return (string) $all[$keyName];
        }
        return $default;
    }

    public function set(string $keyName, string $keyValue): bool
    {
        if ($this->isSqlite()) {
            $stmt = $this->db->prepare('
                INSERT INTO settings (key_name, key_value)
                VALUES (:key_name, :key_value)
                ON CONFLICT(key_name) DO UPDATE SET key_value = :update_value
            ');
        } else {
            $stmt = $this->db->prepare('
                INSERT INTO settings (key_name, key_value)
                VALUES (:key_name, :key_value)
                ON DUPLICATE KEY UPDATE key_value = :update_value
            ');
        }

        $stmt->bindValue(':key_name', $keyName, PDO::PARAM_STR);
        $stmt->bindValue(':key_value', $keyValue, PDO::PARAM_STR);
        $stmt->bindValue(':update_value', $keyValue, PDO::PARAM_STR);

        $ok = $stmt->execute();
        if ($ok && self::$cache !== null) {
            self::$cache[$keyName] = $keyValue;
        }
        return $ok;
    }

    /**
     * @return array<string, string>
     */
    public function getAll(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        try {
            $stmt = $this->db->query('SELECT key_name, key_value FROM settings');
            $settings = [];
            while ($row = $stmt->fetch()) {
                $settings[(string) $row['key_name']] = $row['key_value'] !== null ? (string) $row['key_value'] : '';
            }
            self::$cache = $settings;
            return self::$cache;
        } catch (Throwable $e) {
            return [];
        }
    }
}
