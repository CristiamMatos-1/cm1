<?php

declare(strict_types=1);

namespace Core\Services;

use Models\Setting;

class YouTubeService
{
    private const CACHE_TTL_SECONDS = 900; // 15 minutos

    private Setting $settingModel;
    private string $apiKey;
    private string $channelId;

    public function __construct()
    {
        $this->settingModel = new Setting();
        $this->apiKey = $this->settingModel->get('youtube_api_key', '');
        $this->channelId = $this->settingModel->get('youtube_channel_id', '');
    }

    /**
     * Busca o ID do último vídeo enviado pelo canal (prioriza Lives) com cache TTL
     * para evitar chamadas síncronas repetitivas à API do Google em cada visita.
     */
    public function getLatestVideoId(): ?string
    {
        $cachedId = $this->settingModel->get('youtube_last_video_id', '');
        $lastChecked = (int) $this->settingModel->get('youtube_last_video_checked_at', '0');

        if ($cachedId !== '' && (time() - $lastChecked) < self::CACHE_TTL_SECONDS) {
            return $cachedId;
        }

        if ($this->apiKey === '' || $this->channelId === '' || !function_exists('curl_init')) {
            return $cachedId !== '' ? $cachedId : null;
        }

        $queryBase = http_build_query([
            'key' => $this->apiKey,
            'channelId' => $this->channelId,
            'part' => 'snippet,id',
            'type' => 'video',
            'maxResults' => 1,
        ]);

        // Tentativa 1: Live ativa no momento
        $liveResult = $this->fetchVideoId("https://www.googleapis.com/youtube/v3/search?{$queryBase}&eventType=live");
        if ($liveResult['quota_exceeded']) {
            $this->settingModel->set('youtube_last_video_checked_at', (string) time());
            return $cachedId !== '' ? $cachedId : null;
        }
        if ($liveResult['video_id'] !== null) {
            $this->settingModel->set('youtube_last_video_id', $liveResult['video_id']);
            $this->settingModel->set('youtube_last_video_checked_at', (string) time());
            return $liveResult['video_id'];
        }

        // Tentativa 2: Vídeo mais recente publicado
        $latestResult = $this->fetchVideoId("https://www.googleapis.com/youtube/v3/search?{$queryBase}&order=date");
        $this->settingModel->set('youtube_last_video_checked_at', (string) time());

        if ($latestResult['video_id'] !== null) {
            $this->settingModel->set('youtube_last_video_id', $latestResult['video_id']);
            return $latestResult['video_id'];
        }

        return $cachedId !== '' ? $cachedId : null;
    }

    /**
     * Executa chamada cURL com timeout curto e tratamento seguro de erros.
     *
     * @return array{video_id: ?string, quota_exceeded: bool}
     */
    private function fetchVideoId(string $url): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 5,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 403) {
            error_log('YouTubeService: Cota excedida ou chave inválida. Usando cache.');
            return ['video_id' => null, 'quota_exceeded' => true];
        }

        if ($httpCode === 200 && is_string($response)) {
            $data = json_decode($response, true);
            $videoId = $data['items'][0]['id']['videoId'] ?? null;
            if (is_string($videoId) && $videoId !== '') {
                return ['video_id' => $videoId, 'quota_exceeded' => false];
            }
        }

        return ['video_id' => null, 'quota_exceeded' => false];
    }
}
