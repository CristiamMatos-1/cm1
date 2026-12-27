<?php

declare(strict_types=1);

namespace Core\Services;

use Config\Env;
use Core\Security;

class GeminiAIService
{
    private string $apiKey;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey = Env::get('GEMINI_API_KEY', '') ?? '';
        $model = Env::get('GEMINI_MODEL', 'gemini-2.0-flash') ?? 'gemini-2.0-flash';
        $safeModel = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $model) ?: 'gemini-2.0-flash';
        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$safeModel}:generateContent";
    }

    /**
     * Envia um prompt para o Gemini e retorna o texto gerado sanitizado em HTML.
     */
    public function generateArticleContent(string $topic): ?string
    {
        $safeTopic = Security::sanitizeText($topic, 250);
        if ($safeTopic === '') {
            return null;
        }

        if ($this->apiKey === '') {
            return '<p><em>Chave de API do Gemini não configurada em GEMINI_API_KEY (.env).</em></p>'
                . '<p>Tema solicitado: <strong>' . Security::e($safeTopic) . '</strong></p>';
        }

        if (!function_exists('curl_init')) {
            error_log('GeminiAIService: Extensão cURL indisponível.');
            return null;
        }

        $prompt = "Aja como um redator especialista em tecnologia. Escreva um artigo completo, profissional e engajador sobre o tema: '{$safeTopic}'. "
            . 'Retorne o texto formatado exclusivamente em HTML (use <h2>, <h3>, <p>, <ul>, <li>, <strong>, etc.). '
            . 'Não inclua a tag <h1> nem as tags <html> ou <body>. Apenas o conteúdo interno. '
            . 'Não adicione blocos de markdown ```html antes ou depois do texto.';

        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 2048,
            ],
        ];

        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 25,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . $this->apiKey,
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError !== '') {
            error_log('GeminiAIService cURL erro: ' . $curlError);
            return null;
        }

        if ($httpCode === 200 && is_string($response)) {
            $result = json_decode($response, true);
            $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if (is_string($text) && trim($text) !== '') {
                return Security::sanitizeHtml($text);
            }
        }

        error_log("GeminiAIService: Resposta HTTP inesperada ({$httpCode}).");
        return null;
    }
}
