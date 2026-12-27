<?php

declare(strict_types=1);

namespace Core;

use Config\Env;

/**
 * Helper centralizado de URLs, caminhos de assets e detecção de rota ativa.
 */
class Url
{
    public const ASSET_VERSION = '20261227';

    /**
     * Retorna o prefixo base configurado da aplicação (ex.: "/cm1" ou "").
     */
    public static function basePath(): string
    {
        $configured = Env::get('APP_BASE_PATH', '/cm1');
        if ($configured === null || $configured === '' || $configured === '/') {
            return '';
        }

        return '/' . trim($configured, '/');
    }

    /**
     * Constrói um caminho relativo à raiz da aplicação.
     */
    public static function to(string $path = '/'): string
    {
        $base = self::basePath();
        $cleanPath = '/' . ltrim($path, '/');

        if ($cleanPath === '/') {
            return $base === '' ? '/' : $base . '/';
        }

        return $base . $cleanPath;
    }

    /**
     * Constrói URL de asset estático localizado em Public/ com versionamento de cache.
     */
    public static function asset(string $path): string
    {
        $clean = '/' . ltrim($path, '/');
        $base = self::basePath();
        return $base . '/Public' . $clean . '?v=' . self::ASSET_VERSION;
    }

    /**
     * Constrói URL de arquivo de upload localizado em Public/uploads/.
     */
    public static function upload(string $relativePath): string
    {
        if (str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
            return $relativePath;
        }

        $clean = '/' . ltrim($relativePath, '/');
        return self::basePath() . '/Public' . $clean;
    }

    /**
     * Retorna a URL absoluta atual da requisição (para SEO/canonical e compartilhamento).
     */
    public static function currentUrl(): string
    {
        $appUrl = Env::get('APP_URL');
        $requestUri = $_SERVER['REQUEST_URI'] ?? self::to('/');

        if (!empty($_SERVER['HTTP_HOST'])) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
                || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);
            $scheme = $isHttps ? 'https' : 'http';
            $host = preg_replace('/[^a-zA-Z0-9\.\-\:\[\]]/', '', (string) $_SERVER['HTTP_HOST']);
            return $scheme . '://' . $host . $requestUri;
        }

        return rtrim($appUrl ?? 'https://devsolutio.com.br/cm1', '/') . '/';
    }

    /**
     * Normaliza a URI da requisição removendo o basePath e index.php.
     */
    public static function normalizeRequestPath(string $requestUri): string
    {
        $path = (string) parse_url($requestUri, PHP_URL_PATH);
        $base = self::basePath();

        if ($base !== '') {
            if (str_starts_with($path, $base . '/Public/')) {
                $path = substr($path, strlen($base . '/Public'));
            } elseif (str_starts_with($path, $base . '/')) {
                $path = substr($path, strlen($base));
            } elseif ($path === $base) {
                $path = '/';
            }
        }

        if (str_starts_with($path, '/Public/')) {
            $path = substr($path, strlen('/Public'));
        }

        $path = str_replace('index.php', '', $path);
        return trim($path, '/');
    }

    /**
     * Verifica se o caminho atual corresponde ao path informado (para destaque de navegação).
     */
    public static function isCurrent(string $targetPath): bool
    {
        $current = self::normalizeRequestPath($_SERVER['REQUEST_URI'] ?? '/');
        $target = trim($targetPath, '/');
        return $current === $target;
    }
}
