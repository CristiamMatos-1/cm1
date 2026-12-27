# Avaliação e Maturidade de Processos (ISO/IEC 33000)

Este documento define o modelo de autoavaliação contínua e os controles automatizados de processo do projeto **CM1** (`https://cristiammatos.teo.br`), alinhados à família **ISO/IEC 33000** (escala de capacidade ISO/IEC 33020: Níveis 0 a 5).

---

## 1. Controles Automatizados Implementados

| Controle | Ferramenta / Script | Gatilho | Critério de Aprovação |
| :--- | :--- | :--- | :--- |
| **Sintaxe PHP** | `php -l` (`scripts/lint.sh`) | Local + GitHub Actions CI | 0 erros de sintaxe em `index.php`, `Config/`, `Controllers/`, `Core/`, `Models/`, `Public/`, `Views/` e `tests/` |
| **Análise Estática de Segurança** | `scripts/lint.sh` | Local + GitHub Actions CI | 0 ocorrências de funções depreciadas (`FILTER_SANITIZE_STRING`), credenciais/senhas fixas (`SenhaConinfoms`, `admin123`) ou `var_dump` |
| **Sintaxe JS & Tokens CSS** | `node --check` + checagem CSS (`scripts/lint.sh`) | Local + GitHub Actions CI | `theme.js` válido e tokens Light/Dark + `prefers-reduced-motion` presentes em `theme.css` |
| **Testes Unitários e de Módulo** | `scripts/test.sh` (11 `*Test.php` + `tests/run.php`) | Local + GitHub Actions CI | 100% das 12 suítes aprovadas em banco SQLite isolado |
| **Validação de Build e Higiene** | `scripts/build.sh` | Pré-merge e pré-deploy | `composer.json` válido, artefatos obrigatórios presentes, `.env`, SQLite e sessões fora do Git |
| **Smoke Test Pós-Deploy** | `scripts/smoke-test.sh` | Pós-deploy em produção | Rotas HTTP 200/404, `/health`, `/sitemap.xml`, `/robots.txt`, toggle de tema, `/.env` bloqueado e cabeçalhos seguros verificados |

---

## 2. Escala de Maturidade (ISO/IEC 33020)

- **Nível 0 (Incompleto):** processo não implementado ou não atinge seu propósito.
- **Nível 1 (Executado):** processo atinge seu propósito básico de forma ad-hoc.
- **Nível 2 (Gerenciado):** execução planejada, monitorada e artefatos sob controle de versão.
- **Nível 3 (Estabelecido):** processo padronizado, documentado e automatizado via pipeline CI.
- **Nível 4 (Previsível):** processo operado dentro de limites quantitativos baseados em métricas.
- **Nível 5 (Otimizado):** melhoria contínua sistemática guiada por dados e auditorias periódicas.

---

## 3. Checklist de Auditoria Contínua de Processos

| Área de Processo | Evidência Verificável | Nível Atual | Próxima Evolução |
| :--- | :--- | :---: | :--- |
| **Engenharia de Requisitos** | `docs/REQUISITOS.md` com RF-01..RF-09 e RNF-01..RNF-08 | Nível 3 | Vincular IDs de requisitos em cada Pull Request |
| **Arquitetura e Construção** | MVC modular, `BaseAdminController`, layout único e tokens CSS semânticos | Nível 3 | Introduzir PHPStan nível 6+ no pipeline CI |
| **Banco de Dados e Migração** | `database/schema.sql`, `Core/Schema.php` com guarda de versão e índices sem redundância | Nível 3 | Adotar migrações versionadas incrementais |
| **Verificação e Testes** | 12 suítes automatizadas (`scripts/test.sh`) + CI em PHP 8.2/8.3 | Nível 3 | Cobertura de código (PCOV) e testes E2E em CI |
| **Gestão de Configuração** | `.gitignore`, `.env.example`, `.cpanel.yml` e commits semânticos na `main` | Nível 3 | Tags semânticas assinadas por release (`vX.Y.Z`) |
| **Segurança e LGPD** | `Core/Security.php`, `Core/Csrf.php`, `Core/Audit.php`, anonimização e `.htaccess` | Nível 3 | Varredura periódica automatizada (OWASP ZAP) |
| **Operação e Monitoramento** | `/health`, `scripts/smoke-test.sh` e logs em `storage/logs/php-error.log` | Nível 2 | Monitoramento externo de uptime com alertas |

---

## 4. Cadência de Auditoria

- **A cada alteração (contínua):** execução obrigatória de `bash scripts/build.sh` e `.github/workflows/ci.yml`.
- **Mensal:** revisão de `storage/logs/php-error.log`, auditoria de `audit_logs`, limpeza de sessões antigas e checagem de métricas em `docs/METRICAS_QUALIDADE.md`.
- **Trimestral:** revisão desta matriz de maturidade e ações corretivas/preventivas em `docs/QUALIDADE_ISO9001.md`.
