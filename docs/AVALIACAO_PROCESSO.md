# Avaliação e Maturidade de Processos (ISO/IEC 33000)

Este documento define o modelo de autoavaliação contínua e os controles automatizados de processo do projeto **CM1**, alinhados à família **ISO/IEC 33000** (escala de capacidade de processos ISO/IEC 33020: Níveis 0 a 5).

---

## 1. Controles Automatizados Implementados

| Controle | Ferramenta / Script | Gatilho | Critério de Aprovação |
| :--- | :--- | :--- | :--- |
| **Sintaxe PHP** | `php -l` (`scripts/lint.sh`) | Local + GitHub Actions CI | 0 erros de sintaxe em `Config/`, `Controllers/`, `Core/`, `Models/`, `Public/`, `Views/`, `tests/` |
| **Análise Estática de Segurança** | `scripts/lint.sh` | Local + GitHub Actions CI | 0 ocorrências de funções depreciadas (`FILTER_SANITIZE_STRING`), credenciais fixas ou `var_dump` |
| **Sintaxe JS & Tokens CSS** | `node --check` + verificação CSS (`scripts/lint.sh`) | Local + GitHub Actions CI | `theme.js` válido e tokens Light/Dark + `prefers-reduced-motion` presentes |
| **Testes Unitários e Integração** | `php tests/run.php` (`scripts/test.sh`) | Local + GitHub Actions CI | 100% dos testes aprovados (Env, Url, Security, Router, Models) |
| **Validação de Build e Higiene** | `scripts/build.sh` | Pré-merge e pré-deploy | `composer.json` válido, artefatos presentes, `.env` e sessões fora do Git |
| **Smoke Test Pós-Deploy** | `scripts/smoke-test.sh` | Pós-deploy em produção | Rotas HTTP 200/404, `/health`, toggle de tema e cabeçalhos seguros verificados |

---

## 2. Escala de Maturidade (ISO/IEC 33020)

- **Nível 0 (Incompleto):** processo não implementado ou não atinge seu propósito.
- **Nível 1 (Executado):** processo atinge seu propósito básico (ad-hoc).
- **Nível 2 (Gerenciado):** execução planejada, monitorada e artefatos sob controle de versão.
- **Nível 3 (Estabelecido):** processo padronizado, documentado e automatizado via pipeline CI.
- **Nível 4 (Previsível):** processo operado dentro de limites quantitativos baseados em métricas.
- **Nível 5 (Otimizado):** melhoria contínua sistemática guiada por dados e auditorias periódicas.

---

## 3. Checklist de Auditoria Contínua de Processos

| Área de Processo | Evidência Verificável | Nível Atual | Próxima Evolução |
| :--- | :--- | :---: | :--- |
| **Engenharia de Requisitos** | `docs/REQUISITOS.md` com RF, RNF e critérios de aceite | Nível 3 | Vincular IDs de requisitos em cada Pull Request |
| **Arquitetura e Construção** | MVC modular, layouts compartilhados e tokens CSS semânticos | Nível 3 | Introduzir análise estática avançada (PHPStan nível 6+) |
| **Verificação e Testes** | `tests/run.php` + GitHub Actions em PHP 8.2 e 8.3 | Nível 3 | Adicionar cobertura de código (Xdebug/PCOV) e testes E2E em CI |
| **Gestão de Configuração** | `.gitignore`, `.env.example`, commits semânticos e `.cpanel.yml` | Nível 3 | Assinatura de tags de release (`vX.Y.Z`) |
| **Segurança e Conformidade** | `Core/Security.php`, `.htaccess`, CSRF e sanitização anti-XSS | Nível 3 | Auditoria periódica OWASP ZAP automatizada |
| **Operação e Monitoramento** | `/health`, `scripts/smoke-test.sh` e política de logs | Nível 2 | Alertas proativos de uptime e erro 5xx |

---

## 4. Cadência de Auditoria

- **A cada alteração (contínua):** execução obrigatória do workflow `.github/workflows/ci.yml` e `bash scripts/build.sh`.
- **Mensal:** revisão de logs (`php-error.log`), limpeza de sessões expiradas e revisão das métricas em `docs/METRICAS_QUALIDADE.md`.
- **Trimestral:** reavaliação completa desta matriz de maturidade e atualização do plano de ação na política ISO 9001 (`docs/QUALIDADE_ISO9001.md`).
