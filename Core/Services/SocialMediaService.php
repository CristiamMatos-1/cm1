<?php

declare(strict_types=1);

namespace Core\Services;

use Config\Env;
use Models\Setting;

class SocialMediaService
{
    private string $metaAccessToken;
    private string $instagramAccountId;
    private string $facebookPageId;

    public function __construct()
    {
        $setting = new Setting();
        $this->metaAccessToken = $setting->get('facebook_access_token', '')
            ?: (Env::get('META_ACCESS_TOKEN', '') ?? '');
        $this->instagramAccountId = $setting->get('instagram_account_id', '')
            ?: (Env::get('META_INSTAGRAM_ACCOUNT_ID', '') ?? '');
        $this->facebookPageId = $setting->get('facebook_page_id', '')
            ?: (Env::get('META_FACEBOOK_PAGE_ID', '') ?? '');
    }

    /**
     * Publica na Meta (Facebook) quando as credenciais estiverem configuradas.
     */
    public function postToMeta(string $title, string $link, ?string $imageUrl = null): bool
    {
        if ($this->metaAccessToken === '' || $this->facebookPageId === '') {
            error_log("SocialMediaService: Post não enviado (credenciais Meta ausentes). Título: {$title}");
            return false;
        }

        $message = "Nova matéria no ar: {$title}\n\nLeia mais em: {$link}";
        return $this->postToFacebook($message, $link);
    }

    private function postToFacebook(string $message, string $link): bool
    {
        if (!function_exists('curl_init')) {
            return false;
        }

        $url = "https://graph.facebook.com/v18.0/{$this->facebookPageId}/feed";
        $payload = http_build_query([
            'message' => $message,
            'link' => $link,
            'access_token' => $this->metaAccessToken,
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            error_log("SocialMediaService: Falha ao publicar no Facebook (HTTP {$httpCode}).");
            return false;
        }

        return is_string($response) && $response !== '';
    }
}
