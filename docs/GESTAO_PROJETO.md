# Gestão de Projeto — Perfil Enxuto / PME (ISO/IEC 29110)

Este documento estabelece a governança ágil e enxuta do projeto **CM1** (`https://cristiammatos.teo.br`) com base no perfil básico da norma **ISO/IEC 29110**, mantendo rastreabilidade de entregas, controle de versão simplificado e critérios objetivos de conclusão.

---

## 1. Escopo e Princípios Arquiteturais

- **Arquitetura enxuta:** MVC modular em PHP 8.1+ sem dependências externas obrigatórias em runtime (compatível com hospedagem cPanel + MariaDB 10.6+).
- **Separação de responsabilidades:** `Config/` (ambiente e conexão PDO), `Core/` (roteamento, request, segurança, schema, SEO, LGPD/auditoria e serviços), `Models/` (8 tabelas MySQL), `Controllers/` (público e admin com `BaseAdminController`) e `Views/` (layouts reutilizáveis com tokens Light/Dark).
- **Simplicidade operacional:** deploy controlado via Git (`main`) + `.cpanel.yml`, credenciais isoladas em `.env` no servidor e validação local com `bash scripts/build.sh`.

---

## 2. Controle de Versão (Git Flow Simplificado)

Fluxo baseado em **trunk-based / GitHub Flow simplificado**:

1. **`main` (produção):** branch única de produção, sempre estável, testada e sincronizada com `/home2/cristiammatos/public_html/cm1`.
2. **Branches de trabalho (quando necessário):**
   - `feat/<nome-curto>` — novas funcionalidades;
   - `fix/<nome-curto>` — correções de defeitos;
   - `chore/<nome-curto>` — manutenção, documentação e refatorações.
3. **Commits Semânticos (Conventional Commits):** `feat:`, `fix:`, `refactor:`, `docs:`, `chore:`.
4. **Regra de Merge e Deploy:** nenhuma alteração chega à `main` sem passar integralmente em `bash scripts/build.sh` (validação Composer + lint estático + 12 suítes de testes + higiene de artefatos).

---

## 3. Checklist de Entregas da Versão Atual

- [x] **Unificação da Produção (`main` + cPanel):** consolidação de todos os módulos ativos em produção (Artigos, Páginas com menu dinâmico, Suporte/Downloads editável, Banners, Avisos, Usuários + LGPD, Auditoria, SEO, Vídeo MP4/YouTube) na branch `main`.
- [x] **UX / Modo Claro e Escuro:** toggle acessível no cabeçalho público (desktop e mobile), tela de login, páginas de erro (404/500) e painel admin; anti-FOUC; detecção automática via `prefers-color-scheme`; persistência em `localStorage`; tokens semânticos em `Public/assets/css/theme.css` cobrindo inclusive modais de LGPD/Avisos, formulários CRUD e editor TinyMCE.
- [x] **Auditoria e Otimização MySQL (`cristiammatos_novoinstitucional`):** verificação das 8 tabelas InnoDB, eliminação dos 3 índices duplicados (`idx_articles_slug`, `idx_pages_slug`, `idx_settings_key`), padronização do charset padrão do banco para `utf8mb4_unicode_ci` e eliminação de DDL por requisição via marcador em `Core\Schema`.
- [x] **Segurança e Portabilidade (ISO 25010 & 5055):** remoção total de credenciais hardcoded (`Config/Database.php` e `Core/Schema.php`), retry automático TCP `127.0.0.1` contra erro `[2002]` no cPanel, desativação de fallback silencioso para SQLite em produção, remoção de código morto (`Views/home/sobre.php`), proteção CSRF, sanitização anti-XSS endurecida e cabeçalhos HTTP seguros.
- [x] **Desempenho e Confiabilidade:** cache estático por requisição em `Models\Setting`, `loading="lazy"` em imagens/iframes, suporte a `HEAD` em `Core\Router`, endpoint `/health`, handler global de exceções e páginas 404/500.
- [x] **Automação e Documentação ISO:** `scripts/lint.sh`, `scripts/test.sh`, `scripts/build.sh`, `scripts/smoke-test.sh`, 12 suítes de testes, `README.md` e documentos em `docs/`.

---

## 4. Critérios de Validação de Tarefas (Definition of Done)

Uma tarefa só é concluída quando atende simultaneamente:

1. **Funcionalidade validada:** testada em modo Claro e Escuro, desktop e mobile, sem regressão nos módulos existentes.
2. **Qualidade estática aprovada:** `bash scripts/lint.sh` retorna código `0` (PHP, JS, CSS e regras de segurança).
3. **Testes aprovados:** `bash scripts/test.sh` executa 100% das 12 suítes de testes sem falhas.
4. **Segurança verificada:** zero segredos no código, entradas sanitizadas, CSRF ativo e `.env` fora do Git.
5. **Documentação sincronizada:** requisitos, métricas e README atualizados.
6. **Validação em produção:** smoke test pós-deploy aprovado em `https://cristiammatos.teo.br`.
