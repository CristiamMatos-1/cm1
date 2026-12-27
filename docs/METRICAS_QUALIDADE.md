# Métricas de Qualidade e Auditoria SQuaRE (ISO/IEC 25010 & ISO/IEC 25020)

Este documento estabelece os indicadores mensuráveis de qualidade do produto **CM1** conforme **ISO/IEC 25020** e registra a auditoria técnica dos **8 pilares da ISO/IEC 25010 (SQuaRE)**.

---

## 1. Indicadores Mensuráveis de Qualidade (ISO/IEC 25020)

| Categoria | Indicador (Métrica) | Método de Medição | Meta (Alvo) | Estado Atual |
| :--- | :--- | :--- | :---: | :---: |
| **Desempenho** | Tempo de resposta inicial (TTFB) da Home | `curl -w '%{time_starttransfer}'` / Lighthouse | <= 600 ms | Otimizado (cache em `Setting` + TTL 15 min no `YouTubeService`) |
| **Desempenho** | Pontuação Lighthouse Performance (Desktop/Mobile) | Chrome DevTools / PageSpeed Insights | >= 90 / >= 80 | Imagens e iframe com `loading="lazy"`, GZIP e cache HTTP ativos |
| **Desempenho** | Peso dos assets proprietários (CSS + JS) | `scripts/build.sh` (`wc -c`) | <= 25 KB (não comprimido) | `theme.css` (16,5 KB) + `theme.js` (6,2 KB) = 22,7 KB |
| **Confiabilidade** | Taxa de erros 5xx em rotas públicas | Monitoramento `/health` e `php-error.log` | < 0,1% | Handler global de exceções + fallbacks em `header.php` e `footer.php` |
| **Confiabilidade** | Erros de console JS nas páginas públicas | Browser Smoke Test | 0 erros | Validado via smoke test em produção |
| **Qualidade / Testes** | Taxa de aprovação da suíte automatizada | `bash scripts/test.sh` (`tests/run.php`) | 100% | 100% aprovado (47/47 testes: Env, Url, Security, Router, Models) |
| **Qualidade / Código** | Erros de sintaxe PHP/JS e violações estáticas | `bash scripts/lint.sh` (ISO 5055) | 0 erros / 0 padrões proibidos | 0 erros críticos ou depreciações |
| **Acessibilidade** | Contraste visual Light e Dark (WCAG 2.1 AA) | Inspeção de tokens CSS / Lighthouse Accessibility | >= 4.5:1 (texto) / Score >= 95 | Tokens semânticos AA, `aria-pressed`, `aria-label`, `aria-expanded` e skip-link |
| **Segurança** | Exposição de arquivos sensíveis e cabeçalhos HTTP | `bash scripts/smoke-test.sh` | `/.env` bloqueado (403/404) + 4 headers | Bloqueio via `.htaccess` + headers via PHP/Apache + CSRF + anti-XSS |

---

## 2. Auditoria dos 8 Pilares da ISO/IEC 25010 (SQuaRE)

### 2.1 Adequação Funcional
- Todas as rotas públicas (`/`, `/materias`, `/artigo`, `/pagina`, `/health`) e administrativas (`/login`, `/admin`, CRUDs de artigos, páginas, usuários e configurações) revisadas e operacionais.
- Corrigidos defeitos funcionais pré-existentes: chave indefinida `$data['slug']` em `ArticleController::store()`, link de retorno quebrado em `Views/auth/login.php`, itens ausentes na barra lateral do admin e contadores estáticos (`0`) no dashboard (substituídos por contagem real via banco).
- Adicionado suporte a requisições `HEAD` no `Core\Router`.

### 2.2 Eficiência de Desempenho
- Eliminado problema de consultas repetitivas (N+1) em `Models\Setting` por meio de cache em memória por requisição.
- Eliminado bloqueio síncrono de API externa na home com cache TTL de 15 minutos e timeouts curtos em `Core\Services\YouTubeService`.
- Aplicados `loading="lazy"` e `decoding="async"` em imagens de artigos/rodapé e `loading="lazy"` no player do YouTube, além de `preconnect`, GZIP (`mod_deflate`) e cache HTTP (`mod_expires`) no `.htaccess`.

### 2.3 Compatibilidade
- Interface responsiva validada para viewports mobile (375px), tablet (768px) e desktop (1280px+).
- Uso de `color-scheme: light dark`, propriedades CSS padrão e fallback seguro quando `localStorage` ou `matchMedia` estiverem restritos.

### 2.4 Usabilidade
- Alternância de Tema Claro/Escuro acessível no cabeçalho público (desktop e mobile), na tela de login e no painel administrativo, com transição suave e respeito a `prefers-reduced-motion`.
- Feedback visual padronizado para mensagens de sucesso/erro, estado de carregamento no gerador IA, página 404 amigável e modal acessível de confirmação de exclusão no painel admin.

### 2.5 Confiabilidade
- Handler global de exceções em `Public/index.php` com página amigável `Views/errors/500.php` e ocultação de stack trace quando `APP_DEBUG=false`.
- Fallbacks defensivos no carregamento de configurações globais e timeouts explícitos em todas as chamadas cURL externas.

### 2.6 Segurança
- Remoção total de credenciais hardcoded (`Config/Database.php`), chaves placeholder (`GeminiAIService`, `SocialMediaService`), script de teste (`test_hash.php`), logs (`Public/error_log`) e sessões versionadas (`sessions/sess_*`).
- Proteção CSRF com comparação em tempo constante (`hash_equals`) em formulários POST, chamadas AJAX e exclusões.
- Sanitização de texto plano (`Security::sanitizeText`, eliminando `FILTER_SANITIZE_STRING`) e sanitização HTML anti-XSS baseada em allowlist DOM (`Security::sanitizeHtml`).
- Cabeçalhos HTTP seguros (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`), cookies de sessão `HttpOnly`/`SameSite=Lax`/`Secure` e bloqueio de diretórios internos via `.htaccess`.

### 2.7 Manutenibilidade
- Unificação do layout do painel administrativo (`Views/admin/layout/header.php` e `footer.php`), eliminando ~900 linhas de HTML/JS duplicado.
- Remoção do diretório duplicado `Controllers/Controllers/` e da view órfã `Views/home/sobre.php`.
- Centralização de responsabilidades em `Config\Env`, `Core\Url`, `Core\Security` e tokens de tema em `Public/assets/css/theme.css`.

### 2.8 Portabilidade
- Configuração 100% externalizada via `.env` e documentada em `.env.example` (`APP_BASE_PATH`, `APP_URL`, `DB_*`, `GEMINI_*`, `META_*`).
- Loader de `.env` sem dependências externas e compatibilidade de modelos com MySQL (produção) e SQLite in-memory (testes).
