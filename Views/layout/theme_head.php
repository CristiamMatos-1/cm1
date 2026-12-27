<?php
use Core\Url;
?>
    <meta name="theme-color" content="#004aad">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23004aad'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%23ffffff' font-family='Arial,sans-serif' font-size='34' font-weight='bold'%3ED%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <!-- Anti-FOUC: aplica o tema salvo ou preferência do sistema antes da pintura -->
    <script>
        (function () {
            try {
                var saved = window.localStorage.getItem('cm1_theme_preference');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = (saved === 'dark' || saved === 'light') ? saved : (prefersDark ? 'dark' : 'light');
                var root = document.documentElement;
                root.classList.toggle('dark', theme === 'dark');
                root.setAttribute('data-theme', theme);
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) {
                    meta.setAttribute('content', theme === 'dark' ? '#0b1120' : '#004aad');
                }
            } catch (_e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <!-- Tailwind CSS via CDN com darkMode por classe e tokens semânticos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: 'var(--brand-primary)',
                            hover: 'var(--brand-primary-hover)',
                            dark: '#0f172a',
                            light: '#f8fafc'
                        }
                    }
                }
            }
        };
    </script>
    <!-- Tokens semânticos Light/Dark -->
    <link rel="stylesheet" href="<?= htmlspecialchars(Url::asset('/assets/css/theme.css'), ENT_QUOTES, 'UTF-8') ?>">
    <!-- FontAwesome (Ícones) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Controlador do Tema Claro/Escuro -->
    <script defer src="<?= htmlspecialchars(Url::asset('/assets/js/theme.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
