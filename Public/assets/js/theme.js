/**
 * CM1 Theme Manager (Light / Dark)
 * - Detecta preferência do sistema operacional via prefers-color-scheme
 * - Persiste escolha manual em localStorage
 * - Sincroniza botões de alternância, atributos ARIA, abas abertas e TinyMCE
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'cm1_theme_preference';
    const DARK = 'dark';
    const LIGHT = 'light';
    const MEDIA_QUERY = '(prefers-color-scheme: dark)';

    function safeGetStoredTheme() {
        try {
            const value = window.localStorage.getItem(STORAGE_KEY);
            return value === DARK || value === LIGHT ? value : null;
        } catch (_err) {
            return null;
        }
    }

    function safeSetStoredTheme(theme) {
        try {
            window.localStorage.setItem(STORAGE_KEY, theme);
        } catch (_err) {
            // Ignora falha em modos de navegação restritos (private/sandbox)
        }
    }

    function getSystemTheme() {
        if (window.matchMedia && window.matchMedia(MEDIA_QUERY).matches) {
            return DARK;
        }
        return LIGHT;
    }

    function resolveInitialTheme() {
        return safeGetStoredTheme() || getSystemTheme();
    }

    function updateToggleButtons(theme) {
        const isDark = theme === DARK;
        const buttons = document.querySelectorAll('[data-theme-toggle]');
        const nextLabel = isDark ? 'Alternar para modo claro' : 'Alternar para modo escuro';
        const shortLabel = isDark ? 'Claro' : 'Escuro';

        buttons.forEach(function (btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('aria-label', nextLabel);
            btn.setAttribute('title', nextLabel);

            const sunIcon = btn.querySelector('[data-theme-icon="sun"]');
            const moonIcon = btn.querySelector('[data-theme-icon="moon"]');
            const labelEl = btn.querySelector('[data-theme-label]');

            if (sunIcon) {
                sunIcon.classList.toggle('hidden', !isDark);
            }
            if (moonIcon) {
                moonIcon.classList.toggle('hidden', isDark);
            }
            if (labelEl) {
                labelEl.textContent = shortLabel;
            }
        });
    }

    function syncTinyMceContent(theme) {
        if (typeof window.tinymce === 'undefined' || !window.tinymce.editors) {
            return;
        }
        const isDark = theme === DARK;
        window.tinymce.editors.forEach(function (editor) {
            try {
                const body = editor.getBody();
                if (body) {
                    body.style.backgroundColor = isDark ? '#0f172a' : '#ffffff';
                    body.style.color = isDark ? '#f1f5f9' : '#0f172a';
                }
            } catch (_err) {
                // Editor ainda inicializando
            }
        });
    }

    function applyTheme(theme, options) {
        const opts = options || {};
        const normalized = theme === DARK ? DARK : LIGHT;
        const root = document.documentElement;

        if (opts.animate) {
            root.classList.add('theme-transitioning');
            window.setTimeout(function () {
                root.classList.remove('theme-transitioning');
            }, 260);
        }

        root.classList.toggle('dark', normalized === DARK);
        root.setAttribute('data-theme', normalized);

        const metaThemeColor = document.querySelector('meta[name="theme-color"]');
        if (metaThemeColor) {
            metaThemeColor.setAttribute('content', normalized === DARK ? '#0b1120' : '#004aad');
        }

        if (opts.persist) {
            safeSetStoredTheme(normalized);
        }

        updateToggleButtons(normalized);
        syncTinyMceContent(normalized);

        try {
            window.dispatchEvent(new CustomEvent('cm1:themechange', { detail: { theme: normalized } }));
        } catch (_err) {
            // Fallback silencioso
        }

        return normalized;
    }

    function getTheme() {
        return document.documentElement.getAttribute('data-theme') === DARK ? DARK : LIGHT;
    }

    function toggleTheme() {
        const next = getTheme() === DARK ? LIGHT : DARK;
        return applyTheme(next, { persist: true, animate: true });
    }

    function bindEvents() {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            if (btn.dataset.themeBound === '1') {
                return;
            }
            btn.dataset.themeBound = '1';
            btn.addEventListener('click', function () {
                toggleTheme();
            });
        });

        updateToggleButtons(getTheme());
    }

    // Reage à mudança do sistema operacional somente se o usuário não definiu escolha manual
    if (window.matchMedia) {
        const mq = window.matchMedia(MEDIA_QUERY);
        const onMediaChange = function (event) {
            if (!safeGetStoredTheme()) {
                applyTheme(event.matches ? DARK : LIGHT, { persist: false, animate: true });
            }
        };
        if (typeof mq.addEventListener === 'function') {
            mq.addEventListener('change', onMediaChange);
        } else if (typeof mq.addListener === 'function') {
            mq.addListener(onMediaChange);
        }
    }

    // Sincroniza múltiplas abas abertas
    window.addEventListener('storage', function (event) {
        if (event.key === STORAGE_KEY && (event.newValue === DARK || event.newValue === LIGHT)) {
            applyTheme(event.newValue, { persist: false, animate: true });
        }
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindEvents);
    } else {
        bindEvents();
    }

    window.CM1Theme = {
        STORAGE_KEY: STORAGE_KEY,
        getTheme: getTheme,
        setTheme: function (theme) {
            return applyTheme(theme, { persist: true, animate: true });
        },
        toggleTheme: toggleTheme,
        syncUI: function () {
            updateToggleButtons(getTheme());
            syncTinyMceContent(getTheme());
        },
        resolveInitialTheme: resolveInitialTheme
    };
})();
