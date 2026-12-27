# CM1 — Site Institucional e CMS Modular

Aplicação web institucional e painel administrativo construídos em **PHP 8.1+ (MVC + PDO)** com suporte nativo a **Modo Claro / Modo Escuro**, arquitetura enxuta compatível com hospedagem compartilhada **cPanel (Apache)** e governança de engenharia alinhada às normas **ISO/IEC/IEEE**.

---

## 1. Arquitetura e Organização do Repositório (ISO/IEC 12207)

```text
cm1/
├── Config/                 # Carregador de ambiente (.env) e Singleton PDO
├── Controllers/            # Controladores MVC (Público, Auth e Painel Admin)
├── Core/                   # Router, Controller base, Url, Security e Services (AI/YouTube/Upload/Meta)
├── Models/                 # Acesso a dados PDO (Article, Page, Setting, User)
├── Public/                 # Front Controller (index.php), assets (CSS/JS) e uploads
│   ├── assets/css/         # Tokens semânticos Light/Dark (theme.css)
│   └── assets/js/          # Controlador de tema com localStorage e prefers-color-scheme (theme.js)
├── Views/                  # Templates públicos, login, erros (404/500) e layout unificado do Admin
├── docs/                   # Documentação normativa ISO/IEC/IEEE e ISO 9001
├── scripts/                # Automação de ciclo de vida (lint, test, build, smoke-test)
├── sessions/               # Diretório isolado de sessões PHP (ignorado pelo Git, bloqueado via .htaccess)
├── tests/                  # Suíte de testes automatizados unitários e de integração
├── .cpanel.yml             # Receita de deploy seguro no cPanel
├── .env.example            # Modelo portável de variáveis de ambiente
├── .htaccess               # Roteamento Apache, segurança, GZIP e cache HTTP
└── composer.json           # Metadados e scripts de ciclo de vida
```

---

## 2. Pré-requisitos e Setup Local

- **PHP 8.1+** (recomendado 8.2 ou 8.3) com extensões `pdo`, `pdo_mysql`, `pdo_sqlite` (testes), `mbstring`, `dom`, `fileinfo`, `curl` e `gd`.
- **MySQL 5.7+ / MariaDB 10.3+** (em produção/desenvolvimento completo).
- **Node.js 18+** (opcional, usado no lint de sintaxe JS).
- **Composer 2+** (opcional, para executar os atalhos `composer lint`, `composer test`, `composer build`).

### Passos de Instalação

1. Clone o repositório:
   ```bash
   git clone https://github.com/CristiamMatos-1/cm1.git
   cd cm1
   ```
2. Crie o arquivo `.env` a partir do modelo:
   ```bash
   cp .env.example .env
   ```
3. Preencha as credenciais reais do banco de dados e parâmetros de ambiente em `.env` (**nunca versione este arquivo**):
   - `APP_ENV=local` e `APP_DEBUG=true` para desenvolvimento (`APP_ENV=production` e `APP_DEBUG=false` em produção).
   - `APP_BASE_PATH=/cm1` (ou vazio `""` se hospedado na raiz do domínio).
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Garanta permissão de escrita em `sessions/` e `Public/uploads/`:
   ```bash
   mkdir -p sessions Public/uploads/articles
   chmod 750 sessions
   chmod 755 Public/uploads Public/uploads/articles
   ```

---

## 3. Execução, Verificação e Build (Ciclo de Vida)

| Etapa | Comando | Descrição |
| :--- | :--- | :--- |
| **Desenvolvimento Local** | `php -S 127.0.0.1:8080 Public/index.php` | Sobe o servidor embutido do PHP (use `APP_BASE_PATH=` no `.env` local ou acesse `/cm1/`). |
| **Lint e Análise Estática** | `bash scripts/lint.sh` (ou `composer lint`) | Valida sintaxe PHP (`php -l`), sintaxe JS (`node --check`), padrões proibidos de segurança e tokens CSS. |
| **Testes Automatizados** | `bash scripts/test.sh` (ou `composer test`) | Executa testes unitários e de integração (`Env`, `Url`, `Security`, `Router` e `Models` em SQLite in-memory). |
| **Build de Produção** | `bash scripts/build.sh` (ou `composer build`) | Valida `composer.json`, executa lint + testes, verifica artefatos obrigatórios e higiene Git. |
| **Smoke Test Pós-Deploy** | `bash scripts/smoke-test.sh https://devsolutio.com.br/cm1` | Valida rotas públicas, `/health`, assets de tema, cabeçalhos de segurança e bloqueio de `.env`. |

---

## 4. Sistema de Tema Claro / Escuro

- **Alternância acessível:** botão dedicado no cabeçalho público (desktop e mobile), na tela de login e no topo do painel administrativo.
- **Detecção e persistência:** detecta automaticamente `prefers-color-scheme` no primeiro acesso, previne *FOUC* via script inline no `<head>` e persiste a escolha em `localStorage` (`cm1_theme_preference`), sincronizando entre abas abertas.
- **Tokens semânticos:** todas as cores de superfície, texto, bordas, alertas, formulários, tabelas, modais e conteúdo rico (`.app-prose`) estão centralizadas em [theme.css](Public/assets/css/theme.css).

---

## 5. Operação, Deploy e Manutenção

### Deploy em Produção (cPanel)
- O arquivo `.cpanel.yml` automatiza a cópia segura para `${HOME}/public_html/cm1`, preservando `.env`, `Public/uploads/` e `sessions/` do servidor.
- Antes de publicar qualquer alteração na branch `main`, execute `bash scripts/build.sh` e valide a entrega com `bash scripts/smoke-test.sh`.
- Endpoint de monitoramento: `GET /cm1/health` (retorna HTTP `200` com status do banco de dados ou `503` se degradado).

### Manutenção Preventiva
- **Logs:** monitore `php-error.log` na raiz do servidor (não versionado) e rotacione mensalmente.
- **Dependências e Runtime:** mantenha o PHP do servidor na versão 8.2/8.3 suportada pela hospedagem.
- **Backups:** realize backup semanal do banco MySQL e da pasta `Public/uploads/` antes de atualizações estruturais.

---

## 6. Descarte e Arquivamento de Artefatos (ISO/IEC 12207)

- **Sessões expiradas (`sessions/sess_*`):** arquivos de sessão antigos (> 24h) devem ser limpos periodicamente via coleta de lixo do PHP ou cron job (`find sessions/ -name 'sess_*' -mtime +1 -delete`).
- **Logs rotacionados (`php-error.log`):** arquive logs de incidentes críticos por 90 dias em armazenamento seguro fora de `public_html` e descarte após auditoria.
- **Uploads órfãos:** revisar trimestralmente imagens em `Public/uploads/` não referenciadas nas tabelas `articles` ou `settings` e arquivar/remover após validação.
- **Descomissionamento:** ao encerrar o sistema ou migrar versão, revogue chaves em `.env`, exporte dump criptografado do banco MySQL e arquive a tag final no Git antes de remover o diretório de produção.

---

## 7. Documentação Normativa (`docs/`)

- [docs/GESTAO_PROJETO.md](docs/GESTAO_PROJETO.md) — Gestão enxuta, entregas e Git flow simplificado (**ISO/IEC 29110**).
- [docs/AVALIACAO_PROCESSO.md](docs/AVALIACAO_PROCESSO.md) — Checklist de maturidade e auditoria de processos (**ISO/IEC 33000**).
- [docs/METRICAS_QUALIDADE.md](docs/METRICAS_QUALIDADE.md) — Indicadores mensuráveis, metas e medições (**ISO/IEC 25020**).
- [docs/REQUISITOS.md](docs/REQUISITOS.md) — Requisitos funcionais, não funcionais, stakeholders e critérios de aceite (**ISO/IEC/IEEE 29148**).
- [docs/QUALIDADE_ISO9001.md](docs/QUALIDADE_ISO9001.md) — Política de gestão da qualidade e melhoria contínua (**ISO 9001**).
