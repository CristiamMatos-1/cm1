# CM1 — Portal Institucional e CMS Modular

Aplicação web institucional e CMS em **PHP 8.1+ (MVC)** com **MariaDB/MySQL**, **Modo Claro / Escuro (Light / Dark)** acessível (WCAG 2.1 AA), conformidade **LGPD**, **SEO** dinâmico e governança de engenharia baseada nas normas **ISO/IEC/IEEE 12207, 29110, 33000, 25010, 25020, 5055, 29148 e ISO 9001**.

- **Produção:** `https://cristiammatos.teo.br` (diretório `public_html/cm1` no cPanel)
- **Banco de Dados:** MariaDB/MySQL (`database/schema.sql`)

---

## 1. Funcionalidades Principais

- **Modo Claro / Escuro (Light & Dark):** alternância acessível no cabeçalho público (desktop e mobile), tela de login, páginas de erro e painel admin; detecção inicial via `prefers-color-scheme`; persistência em `localStorage`; sincronização entre abas e com o editor TinyMCE; tokens semânticos em `Public/assets/css/theme.css`.
- **CMS Completo (`/admin`):**
  - Artigos / Matérias (TinyMCE UTF-8 nativo, capa padrão pela logo, SEO, geração opcional via Gemini IA);
  - Páginas Institucionais com posicionamento dinâmico (cabeçalho, rodapé, novidades e ordenação);
  - Suporte e Downloads (título, descrição e rótulo do link editáveis; entrega segura contra path traversal);
  - Carrossel de Banners dinâmico na home;
  - Modal de Avisos Importantes (dispensa por sessão);
  - Vídeo na home (upload MP4 ou YouTube/canal com cache);
  - Usuários, LGPD (banner/modal de cookies, Política de Privacidade e anonimização de usuário) e Logs de Auditoria;
  - Identidade visual, contatos, redes sociais e SEO (`sitemap.xml` e `robots.txt`).
- **Observabilidade:** endpoint `GET /health` retornando status da aplicação e conexão ao banco de dados.

---

## 2. Estrutura do Repositório (ISO/IEC 12207)

```text
cm1/
├── Config/                 # Boot de ambiente (.env) e conexão PDO MySQL/SQLite
├── Controllers/            # Controladores públicos, SEO, Auth e painel Admin
├── Core/                   # Router, Request, Security, Csrf, Schema, HtmlContent, Audit, Services/
├── Models/                 # Acesso a dados (PDO prepared statements) das 8 tabelas
├── Public/                 # Front Controller (index.php), assets (theme.css/theme.js) e uploads/
├── Views/                  # Templates públicos, auth, erros (404/500) e admin (partials/)
├── database/               # Schema MySQL oficial (schema.sql)
├── docs/                   # Documentação normativa ISO/IEC/IEEE e ISO 9001
├── scripts/                # Automação de lint, testes, build e smoke test
├── sessions/               # Diretório isolado de sessões PHP (ignorado no Git)
├── storage/                # Downloads protegidos e logs (storage/logs/php-error.log)
├── tests/                  # 12 suítes automatizadas (11 módulos + segurança/tema/ISO)
├── .cpanel.yml             # Automação de deploy cPanel preservando .env e uploads
├── .env.example            # Modelo portável de variáveis de ambiente
├── .htaccess               # Roteamento Apache, bloqueio de internos, headers, GZIP e cache
├── composer.json           # Metadados, requisitos PHP e scripts de verificação
└── index.php               # Fallback do Front Controller para DocumentRoot na raiz
```

---

## 3. Ciclo de Vida: Setup, Desenvolvimento, Build e Testes (ISO/IEC 12207)

### 3.1 Pré-requisitos
- PHP `>= 8.1` com extensões `pdo`, `pdo_mysql` (ou `pdo_sqlite` em testes), `mbstring`, `dom`, `fileinfo`, `json`
- MariaDB `10.6+` ou MySQL `8.0+`
- Node.js (opcional, para validação sintática de `Public/assets/js/theme.js`)

### 3.2 Setup Local
```bash
cp .env.example .env
# Edite .env com DB_HOST, DB_NAME, DB_USER e DB_PASS do ambiente
# Para rodar localmente sem MySQL, defina DB_CONNECTION=sqlite e DB_DATABASE=storage/database.sqlite

php -S 127.0.0.1:8080 -t . Public/router.php
```

### 3.3 Verificação, Testes e Build de Produção
```bash
# Lint PHP, JS, CSS e análise estática de segurança (ISO 5055 / 33000)
bash scripts/lint.sh

# Execução das 12 suítes de testes em SQLite isolado
bash scripts/test.sh

# Pipeline completo de build de produção (Composer + lint + testes + higiene + métricas)
bash scripts/build.sh
```

---

## 4. Operação, Deploy e Manutenção (cPanel)

### 4.1 Configuração em Produção
1. Mantenha o arquivo `.env` exclusivamente no servidor (`~/public_html/cm1/.env`, permissão `0600`, fora do Git) com `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1` e credenciais do banco `cristiammatos_novoinstitucional`.
2. O repositório Git no cPanel acompanha a branch `main`. O `.cpanel.yml` garante que `Public/uploads/`, `storage/downloads/`, `storage/logs/`, `sessions/` e `.env` nunca sejam sobrescritos.
3. Importe ou atualize a estrutura do banco usando `database/schema.sql` quando provisionar um novo ambiente.

### 4.2 Validação Pós-Deploy (Smoke Test)
```bash
bash scripts/smoke-test.sh https://cristiammatos.teo.br
```
Confirme:
- `GET /health` retornando HTTP `200` com `"status":"ok"` e `"database":"connected"`;
- Carregamento sem erros no console JS;
- Alternância Claro/Escuro funcionando e persistindo após recarregar (`F5`);
- Responsividade em mobile (375px) e desktop (1280px).

### 4.3 Manutenção e Descarte / Arquivamento de Artefatos
- **Logs:** rotacione ou arquive periodicamente `storage/logs/php-error.log` quando ultrapassar 5 MB.
- **Sessões:** arquivos antigos em `sessions/` são removidos pelo garbage collector do PHP; limpe manualmente sessões órfãs > 7 dias se necessário.
- **Marcador de Schema:** ao aplicar alterações manuais de DDL, remova `storage/.schema_*` para forçar nova verificação única pelo `Core\Schema::ensure()`.
- **Backup e Arquivamento:** realize dump SQL periódico antes de migrações estruturais e remova backups temporários de `public_html` após validação (nunca deixe arquivos `.sql` ou `.zip` acessíveis publicamente).

---

## 5. Documentação Normativa

- [docs/REQUISITOS.md](docs/REQUISITOS.md) — Especificação de Requisitos (ISO/IEC/IEEE 29148)
- [docs/GESTAO_PROJETO.md](docs/GESTAO_PROJETO.md) — Gestão Enxuta e Checklist de Entregas (ISO/IEC 29110)
- [docs/AVALIACAO_PROCESSO.md](docs/AVALIACAO_PROCESSO.md) — Maturidade e Controles de Processo (ISO/IEC 33000)
- [docs/METRICAS_QUALIDADE.md](docs/METRICAS_QUALIDADE.md) — Métricas e Auditoria dos 8 Pilares SQuaRE (ISO/IEC 25010 & 25020)
- [docs/QUALIDADE_ISO9001.md](docs/QUALIDADE_ISO9001.md) — Política de Gestão da Qualidade e Melhoria Contínua (ISO 9001)
