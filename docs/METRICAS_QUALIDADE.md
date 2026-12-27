# Métricas de Qualidade e Auditoria SQuaRE (ISO/IEC 25010 & ISO/IEC 25020)

Este documento estabelece os indicadores mensuráveis de qualidade do produto **CM1** (`https://cristiammatos.teo.br`) conforme **ISO/IEC 25020** e registra a auditoria técnica completa dos **8 pilares da ISO/IEC 25010 (SQuaRE)**.

---

## 1. Indicadores Mensuráveis de Qualidade (ISO/IEC 25020)

| Categoria | Indicador (Métrica) | Método de Medição | Meta (Alvo) | Estado Atual |
| :--- | :--- | :--- | :---: | :---: |
| **Desempenho** | Tempo de resposta inicial (TTFB) da Home | `curl -w '%{time_starttransfer}'` / Lighthouse | <= 600 ms | Otimizado (cache em `Setting` + guarda em `Schema::ensure` + cache YouTube) |
| **Desempenho** | Consultas SQL por carregamento da Home | Auditoria de Models e `Schema::ensure()` | <= 6 queries | Reduzido de ~40+ queries (DDL + N+1 settings) para <= 6 queries |
| **Desempenho** | Peso dos assets proprietários (CSS + JS) | `scripts/build.sh` (`wc -c`) | <= 30 KB (não comprimido) | `theme.css` + `theme.js` (~26 KB, ~6 KB com GZIP) |
| **Confiabilidade** | Taxa de erros 5xx em rotas públicas | Monitoramento `/health` e `storage/logs/php-error.log` | < 0,1% | Handler global + fallback automático TCP `127.0.0.1` em erro `[2002]` |
| **Confiabilidade** | Erros de console JS nas páginas públicas | Browser / Smoke Test | 0 erros | Validado em modo Claro e Escuro |
| **Qualidade / Testes** | Taxa de aprovação das suítes automatizadas | `bash scripts/test.sh` (12 suítes) | 100% | 100% aprovado (11 módulos + suíte Segurança/Tema/ISO) |
| **Qualidade / Código** | Erros de sintaxe PHP/JS e violações estáticas | `bash scripts/lint.sh` (ISO 5055) | 0 erros / 0 padrões proibidos | 0 erros, 0 credenciais hardcoded, 0 código morto |
| **Acessibilidade** | Contraste visual Light e Dark (WCAG 2.1 AA) | Tokens CSS / Inspeção visual | >= 4.5:1 / Score >= 95 | Tokens AA em público, modais, login, erros e admin; skip-link e ARIA completos |
| **Segurança** | Proteção de arquivos internos e cabeçalhos HTTP | `scripts/smoke-test.sh` | `/.env` bloqueado + 4 headers | `.htaccess` endurecido + `Security::sendSecurityHeaders()` + CSRF + anti-XSS |

---

## 2. Auditoria dos 8 Pilares da ISO/IEC 25010 (SQuaRE)

### 2.1 Adequação Funcional
- Unificação completa de todas as rotas públicas (`/`, `/materias`, `/artigo`, `/pagina`, `/suporte`, `/download`, `/sitemap.xml`, `/robots.txt`, `/health`) e administrativas (`/login`, `/admin`, Artigos, Páginas, Downloads, Banners, Avisos, Usuários + Anonimização LGPD, Auditoria e Configurações).
- Corrigido suporte a requisições `HEAD` em `Core\Router`, marcação dinâmica do nome do portal (`company_name` substituindo hardcodes `'CONINFOMS'`) e retorno HTTP 404 real para slugs inexistentes (eliminando soft-404s).

### 2.2 Eficiência de Desempenho
- Eliminadas ~15 queries DDL/inspeção repetidas a cada requisição HTTP via marcador de versão em `Core\Schema::ensure()`.
- Eliminado problema N+1 em `Models\Setting` por meio de cache estático por requisição (1 query única para todas as configurações).
- Removidos 3 índices redundantes no MySQL (`idx_articles_slug`, `idx_pages_slug`, `idx_settings_key`) que duplicavam índices `UNIQUE`.
- Adicionados `loading="lazy"` e `decoding="async"` em imagens/iframes, `preload="metadata"` em vídeo MP4, compressão GZIP (`mod_deflate`) e cache HTTP (`mod_expires`).

### 2.3 Compatibilidade
- Responsividade validada para mobile (375px), tablet (768px) e desktop (1280px+) nos modos Claro e Escuro.
- `color-scheme: light dark`, propriedades CSS padrão e tratamento defensivo caso `localStorage` ou `matchMedia` estejam restritos.

### 2.4 Usabilidade
- Alternância de Modo Claro/Escuro acessível no cabeçalho público (desktop e mobile), tela de login, páginas de erro e painel admin, sem FOUC e com respeito a `prefers-reduced-motion`.
- Adaptação completa de modais (Avisos e Consentimento LGPD), tabelas, formulários, badges e editor TinyMCE em ambos os temas.

### 2.5 Confiabilidade
- Corrigida causa raiz do erro `[27-Oct-2026] SQLSTATE[HY000] [2002] No such file or directory` observado em `storage/logs/php-error.log`: retry automático para TCP `127.0.0.1` quando `localhost` falha no Unix socket, e desativação do fallback silencioso para SQLite vazio em produção.
- Handler global de exceções em `Public/index.php` com página amigável `Views/errors/500.php` ocultando stack trace quando `APP_DEBUG=false`.

### 2.6 Segurança
- Remoção total de credenciais hardcoded em `Config/Database.php` e da senha padrão fraca `'admin123'` em `Core/Schema.php`.
- Endurecimento de `Core/HtmlContent::normalize()` removendo corpos completos de `<script>`, `<style>`, `<iframe>` e URIs `javascript:`/`vbscript:`/`data:text/html`.
- Proteção CSRF (`hash_equals`) em formulários POST, proteção contra path traversal em downloads, cookies `HttpOnly`/`SameSite=Lax`/`Secure` (incluindo detecção atrás de proxy HTTPS), cabeçalhos HTTP de segurança e bloqueio de `.env`, `storage/`, `database/` e pastas internas no `.htaccess`.

### 2.7 Manutenibilidade
- Eliminação de código morto e duplicado (`Views/home/sobre.php`, `Views/admin/layout/` duplicado, `Config/Env.php` e `Core/Url.php` redundantes).
- Padronização do schema MySQL (`database/schema.sql`) e documentação normativa sincronizada com a arquitetura real.

### 2.8 Portabilidade
- Configuração 100% externalizada via `.env` (`Config/App.php` e `.env.example`), compatível com execução na raiz do domínio (`/`) ou em subdiretório (`/cm1`), e testes isolados em SQLite in-memory/temporário.
