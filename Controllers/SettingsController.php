<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Core\Security;
use Core\Services\ImageUploadService;
use Models\Setting;

class SettingsController extends Controller
{
    private Setting $settingModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->settingModel = new Setting();
    }

    public function index(): void
    {
        $settings = $this->settingModel->getAll();

        $msg = $_SESSION['settings_msg'] ?? null;
        $error = $_SESSION['settings_error'] ?? null;
        unset($_SESSION['settings_msg'], $_SESSION['settings_error']);

        $this->render('admin/settings', [
            'title' => 'Configurações - Admin',
            'settings' => $settings,
            'msg' => $msg,
            'error' => $error,
        ]);
    }

    public function store(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->redirect('/admin/settings');
        }

        $this->verifyCsrfOrRedirect('/admin/settings', 'settings_error');

        $allowedKeys = [
            'company_name',
            'whatsapp_number',
            'whatsapp_message',
            'youtube_api_key',
            'youtube_channel_id',
            'meta_access_token',
            'meta_page_id',
            'contact_email',
            'contact_phone',
            'hero_title',
            'hero_subtitle',
            'hero_btn1_text',
            'hero_btn1_link',
            'hero_btn2_text',
            'hero_btn2_link',
            'client_area_text',
            'client_area_link',
            'articles_section_title',
            'news_section_title',
            'youtube_section_title',
            'youtube_section_subtitle',
            'footer_about_text',
            'facebook_page_id',
            'facebook_access_token',
            'instagram_account_id',
            'instagram_access_token',
        ];

        $urlKeys = ['hero_btn1_link', 'hero_btn2_link', 'client_area_link'];

        foreach ($allowedKeys as $key) {
            if (array_key_exists($key, $_POST)) {
                $value = trim((string) $_POST[$key]);
                if (in_array($key, $urlKeys, true) && $value !== '') {
                    $value = Security::sanitizeUrl($value, '#');
                }
                $this->settingModel->set($key, $value);
            }
        }

        // Upload do Logotipo
        if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
            $uploadService = new ImageUploadService();
            $logoPath = $uploadService->uploadLogo($_FILES['company_logo']);
            if ($logoPath !== false) {
                $this->settingModel->set('company_logo', (string) $logoPath);
            }
        }

        // Remoção do Logotipo
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] === '1') {
            $this->settingModel->set('company_logo', '');
        }

        Setting::clearCache();
        $_SESSION['settings_msg'] = 'Configurações atualizadas com sucesso!';
        $this->redirect('/admin/settings');
    }
}
