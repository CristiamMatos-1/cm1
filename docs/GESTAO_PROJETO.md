# Gestão de Projeto — Perfil Enxuto / PME (ISO/IEC 29110)

Este documento estabelece a governança ágil e enxuta do projeto **CM1 (Site Institucional e CMS)** com base no perfil básico da norma **ISO/IEC 29110**, evitando burocracia excessiva e mantendo rastreabilidade de entregas, controle de versão e critérios objetivos de conclusão.

---

## 1. Escopo e Princípios Arquiteturais

- **Arquitetura enxuta:** MVC em PHP 8.1+ sem dependências externas obrigatórias em runtime (compatível com hospedagem compartilhada cPanel).
- **Modularidade:** separação explícita entre `Config/` (ambiente/banco), `Core/` (roteamento, segurança, URLs e serviços), `Models/`, `Controllers/` e `Views/` (com layouts reutilizáveis para público e admin).
- **Simplicidade operacional:** deploy automatizado via `.cpanel.yml`, configuração por `.env` e verificação local com um único comando (`bash scripts/build.sh`).

---

## 2. Controle de Versão (Git Flow Simplificado)

Utilizamos um fluxo baseado em **trunk-based / GitHub Flow simplificado**:

1. **`main` (produção):** branch sempre estável, testada e pronta para deploy.
2. **Branches de trabalho (quando houver mudanças maiores):**
   - `feat/<nome-curto>` — novas funcionalidades (ex.: `feat/dark-mode`).
   - `fix/<nome-curto>` — correções de defeitos (ex.: `fix/article-slug`).
   - `chore/<nome-curto>` — manutenção, documentação e refatorações.
3. **Commits Semânticos (Conventional Commits):**
   - `feat:` nova funcionalidade;
   - `fix:` correção de bug;
   - `refactor:` refatoração interna sem mudança de comportamento;
   - `docs:` atualização de documentação;
   - `chore:` tarefas de build, CI ou limpeza.
4. **Regra de Merge:** nenhuma alteração entra em `main` sem passar em `bash scripts/build.sh` (lint + testes automatizados + validação de artefatos).

---

## 3. Checklist de Entregas da Versão Atual

- [x] **UX / Tema Claro e Escuro:** toggle acessível no cabeçalho público (desktop e mobile), login e painel admin; detecção automática via `prefers-color-scheme`; persistência em `localStorage`; tokens semânticos em `Public/assets/css/theme.css`.
- [x] **Higiene e Código Interno (ISO 5055):** remoção de código morto (`Controllers/Controllers/`, `Views/home/sobre.php`, `test_hash.php`), remoção de logs e sessões versionadas (`Public/error_log`, `sessions/sess_*`), eliminação de `FILTER_SANITIZE_STRING` depreciado e correção do bug `$data['slug']`.
- [x] **Segurança e Portabilidade (ISO 25010):** carregamento de credenciais via `.env` (`Config/Env.php` e `.env.example`), proteção CSRF em todos os formulários e ações destrutivas, sanitização HTML anti-XSS (`Core\Security::sanitizeHtml`), cabeçalhos HTTP seguros e `.htaccess` endurecido.
- [x] **Desempenho e Confiabilidade:** cache por requisição em `Models/Setting`, cache TTL de 15 minutos + timeouts em `YouTubeService`, `loading="lazy"` em imagens/iframes e páginas de erro 404/500 amigáveis.
- [x] **Automação e Ciclo de Vida:** `scripts/lint.sh`, `scripts/test.sh`, `scripts/build.sh`, `scripts/smoke-test.sh`, `tests/run.php`, `composer.json`, `.cpanel.yml` e `.github/workflows/ci.yml`.
- [x] **Documentação Normativa:** `README.md`, `GESTAO_PROJETO.md`, `AVALIACAO_PROCESSO.md`, `METRICAS_QUALIDADE.md`, `REQUISITOS.md` e `QUALIDADE_ISO9001.md`.

---

## 4. Critérios de Validação de Tarefas (Definition of Done)

Uma tarefa só é considerada **Concluída** quando atende simultaneamente:

1. **Funcionalidade validada:** comportamento testado nos cenários nominal e de erro (incluindo Light/Dark e mobile/desktop).
2. **Qualidade estática aprovada:** `bash scripts/lint.sh` retorna código `0` sem padrões proibidos ou erros de sintaxe.
3. **Testes aprovados:** `bash scripts/test.sh` executa 100% dos casos sem falhas.
4. **Segurança verificada:** nenhum segredo em código, entradas sanitizadas e formulários com token CSRF.
5. **Documentação sincronizada:** requisitos, README ou checklists atualizados quando aplicável.
6. **Validação em produção:** smoke test pós-deploy (`bash scripts/smoke-test.sh`) aprovado na URL final.
