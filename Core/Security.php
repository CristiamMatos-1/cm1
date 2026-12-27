<?php

declare(strict_types=1);

namespace Core;

/**
 * Utilitários de segurança: CSRF, sanitização de texto/HTML (anti-XSS),
 * validação de URLs e cabeçalhos HTTP seguros (ISO/IEC 25010 & ISO/IEC 5055).
 */
class Security
{
    /**
     * Escapa string para saída segura em HTML.
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Gera ou retorna o token CSRF ativo na sessão.
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Renderiza o campo input hidden de CSRF para formulários POST.
     */
    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::e(self::csrfToken()) . '">';
    }

    /**
     * Valida o token CSRF em tempo constante.
     */
    public static function verifyCsrf(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Sanitiza texto plano removendo tags HTML e caracteres de controle (compatível com PHP 8.1+).
     */
    public static function sanitizeText(?string $value, int $maxLength = 500): string
    {
        $clean = trim(strip_tags((string) ($value ?? '')));
        // Remove caracteres de controle invisíveis exceto quebra de linha e tab
        $clean = (string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean);

        if ($maxLength > 0 && mb_strlen($clean, 'UTF-8') > $maxLength) {
            $clean = mb_substr($clean, 0, $maxLength, 'UTF-8');
        }

        return $clean;
    }

    /**
     * Valida e sanitiza URLs de destino (bloqueia javascript:, data:, vbscript:).
     */
    public static function sanitizeUrl(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) ($url ?? ''));
        if ($url === '') {
            return $fallback;
        }

        // Permite âncoras internas e caminhos relativos seguros
        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            if (str_starts_with($url, '//')) {
                return $fallback;
            }
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
            return $url;
        }

        return $fallback;
    }

    /**
     * Sanitiza conteúdo HTML oriundo do editor WYSIWYG (TinyMCE) removendo scripts,
     * manipuladores de eventos (on*) e URLs maliciosas, preservando a formatação segura.
     */
    public static function sanitizeHtml(string $html): string
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        // Remove tags perigosas e seu conteúdo inteiro antes do parse DOM
        $trimmed = (string) preg_replace(
            '#<(script|style|iframe|object|embed|form|input|button|textarea|select|meta|link|base)\b[^>]*>.*?</\1>#is',
            '',
            $trimmed
        );
        $trimmed = (string) preg_replace(
            '#<(script|style|iframe|object|embed|form|input|button|meta|link|base)\b[^>]*\/?>#is',
            '',
            $trimmed
        );

        if (!class_exists(\DOMDocument::class)) {
            return strip_tags($trimmed, '<p><br><h1><h2><h3><h4><h5><h6><strong><b><em><i><u><s><ul><ol><li><a><img><blockquote><pre><code><hr><table><thead><tbody><tr><th><td><div><span>');
        }

        $allowedTags = [
            'p', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'strong', 'b', 'em', 'i', 'u', 's', 'del', 'mark', 'small', 'sub', 'sup',
            'ul', 'ol', 'li', 'a', 'img', 'blockquote', 'pre', 'code', 'hr',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'figure', 'figcaption',
            'div', 'span',
        ];

        $allowedAttrs = [
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
            'th' => ['colspan', 'rowspan', 'scope'],
            'td' => ['colspan', 'rowspan'],
            '*' => ['class', 'style'],
        ];

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $prevErrorState = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="cm1-root">' . $trimmed . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prevErrorState);

        $root = $dom->getElementById('cm1-root');
        if (!$root) {
            return self::e(strip_tags($trimmed));
        }

        self::sanitizeDomNode($root, $allowedTags, $allowedAttrs);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Percorre recursivamente os nós DOM aplicando allowlist de tags e atributos.
     */
    private static function sanitizeDomNode(\DOMNode $node, array $allowedTags, array $allowedAttrs): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMElement) {
                $tag = strtolower($child->tagName);

                if (!in_array($tag, $allowedTags, true)) {
                    // Preserva filhos de texto/formatação internos antes de remover a tag não permitida
                    self::sanitizeDomNode($child, $allowedTags, $allowedAttrs);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                $tagAllowedAttrs = array_merge($allowedAttrs['*'], $allowedAttrs[$tag] ?? []);
                $attrsToRemove = [];

                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->name);
                    if (str_starts_with($attrName, 'on') || !in_array($attrName, $tagAllowedAttrs, true)) {
                        $attrsToRemove[] = $attr->name;
                        continue;
                    }

                    if ($attrName === 'href' || $attrName === 'src') {
                        $safeUrl = self::sanitizeUrl($attr->value, '');
                        if ($safeUrl === '') {
                            $attrsToRemove[] = $attr->name;
                        } else {
                            $child->setAttribute($attr->name, $safeUrl);
                        }
                    }

                    if ($attrName === 'style') {
                        // Bloqueia expressões CSS perigosas
                        if (preg_match('/expression\s*\(|javascript:|vbscript:|url\s*\(/i', $attr->value)) {
                            $attrsToRemove[] = $attr->name;
                        }
                    }
                }

                foreach ($attrsToRemove as $attrName) {
                    $child->removeAttribute($attrName);
                }

                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }

                if ($tag === 'img' && !$child->hasAttribute('loading')) {
                    $child->setAttribute('loading', 'lazy');
                }

                self::sanitizeDomNode($child, $allowedTags, $allowedAttrs);
            } elseif ($child instanceof \DOMComment) {
                $node->removeChild($child);
            }
        }
    }

    /**
     * Envia cabeçalhos HTTP de segurança recomendados (OWASP / ISO 25010).
     */
    public static function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header_remove('X-Powered-By');
    }
}
