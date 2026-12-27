<?php

declare(strict_types=1);

namespace Config;

/**
 * Carregador leve de variáveis de ambiente (.env) sem dependências externas.
 * Garante portabilidade entre ambientes local, homologação e produção (ISO/IEC 25010).
 */
class Env
{
    private static bool $loaded = false;

    /**
     * Carrega variáveis de um arquivo .env para $_ENV e ambiente do processo.
     */
    public static function load(?string $filePath = null): void
    {
        if (self::$loaded) {
            return;
        }

        self::$loaded = true;
        $path = $filePath ?? dirname(__DIR__) . '/.env';

        if (!is_file($path) || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $pos));
            $value = trim(substr($trimmed, $pos + 1));

            if ($key === '') {
                continue;
            }

            // Remove aspas simples ou duplas envolventes
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"') && strlen($value) >= 2) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'") && strlen($value) >= 2)
            ) {
                $value = substr($value, 1, -1);
            }

            // Não sobrescreve variáveis já definidas no ambiente do servidor
            if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
    }

    /**
     * Obtém uma variável de ambiente com valor padrão seguro.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        self::load();

        if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }

        $envValue = getenv($key);
        if ($envValue !== false && $envValue !== '') {
            return (string) $envValue;
        }

        if (array_key_exists($key, $_SERVER) && $_SERVER[$key] !== '') {
            return (string) $_SERVER[$key];
        }

        return $default;
    }

    /**
     * Obtém uma variável booleana do ambiente.
     */
    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key);
        if ($value === null) {
            return $default;
        }

        return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Reinicia o estado de carregamento (útil para testes automatizados).
     */
    public static function reset(): void
    {
        self::$loaded = false;
    }
}
