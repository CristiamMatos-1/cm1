# Especificação de Requisitos de Software (ISO/IEC/IEEE 29148)

Este documento formaliza as necessidades das partes interessadas, os requisitos funcionais (RF), os requisitos não funcionais (RNF) e os critérios de aceite verificáveis do sistema **CM1** (`https://cristiammatos.teo.br`), conforme **ISO/IEC/IEEE 29148**.

---

## 1. Partes Interessadas (Stakeholders) e Necessidades

| Stakeholder | Papel | Necessidades Principais |
| :--- | :--- | :--- |
| **Visitantes / Leitores** | Usuários finais do portal | Navegação rápida, leitura confortável em modo claro ou escuro, downloads de materiais, avisos importantes claros, consentimento LGPD transparente e responsividade em celular/desktop. |
| **Administradores / Redatores** | Gestores de conteúdo no painel `/admin` | Publicação segura de matérias, páginas dinâmicas (menu/rodapé/novidades), banners, avisos, arquivos de download, identidade visual, SEO, usuários e auditoria LGPD. |
| **Engenharia / Operações** | Desenvolvimento, QA e deploy em cPanel + MariaDB | Código limpo, testável, seguro (sem segredos expostos), schema MySQL otimizado, pipeline CI automatizado e monitoramento `/health`. |

---

## 2. Requisitos Funcionais (RF)

| ID | Descrição do Requisito | Critério de Aceite Verificável |
| :--- | :--- | :--- |
| **RF-01** | Exibir página inicial institucional com carrossel de banners ativos, hero configurável, últimas matérias publicadas, páginas em novidades e player de vídeo (MP4 ou YouTube). | `GET /` retorna HTTP 200 exibindo banners ativos, matérias publicadas e seções configuradas sem erros. |
| **RF-02** | Listar todas as matérias publicadas e permitir leitura completa individual por slug com compartilhamento social e SEO. | `GET /materias` lista artigos publicados; `GET /artigo?slug=<slug>` exibe conteúdo UTF-8 sanitizado; slug inválido retorna HTTP 404. |
| **RF-03** | Exibir páginas institucionais dinâmicas com posicionamento configurável (cabeçalho, rodapé, novidades e ordenação). | `GET /pagina?slug=<slug>` exibe página publicada; páginas ocultas não aparecem nos menus e retornam HTTP 404. |
| **RF-04** | Fornecer área pública de Suporte / Downloads com texto e rótulo editáveis no painel e entrega segura de arquivos sem path traversal. | `GET /suporte` exibe arquivos publicados; `GET /download?id=<id>` entrega apenas arquivos `published` validados contra path traversal. |
| **RF-05** | Exibir modal de avisos importantes publicados (com dispensa por sessão) e banner/modal LGPD de consentimento de cookies. | Avisos publicados exibem modal acessível em Light/Dark; consentimento persiste em `cm1_cookie_consent_v1`. |
| **RF-06** | Fornecer alternância entre **Modo Claro (Light)** e **Modo Escuro (Dark)** no cabeçalho principal (desktop e mobile), tela de login, páginas de erro e painel administrativo. | Clicar em `[data-theme-toggle]` alterna imediatamente entre `data-theme="light"` e `data-theme="dark"` em toda a interface, atualizando ícone, rótulo, `aria-pressed` e editor TinyMCE. |
| **RF-07** | Detectar preferência inicial de tema do sistema operacional e persistir escolha manual do usuário. | Sem preferência salva, aplica `prefers-color-scheme`; após clique manual, grava `cm1_theme_preference` no `localStorage` e mantém o tema após recarregar ou abrir outras abas. |
| **RF-08** | Autenticar administradores por e-mail/senha com proteção de sessão e oferecer CRUD completo (Artigos, Páginas, Downloads, Banners, Avisos, Usuários + Anonimização LGPD, Auditoria e Configurações). | `POST /login/authenticate` valida CSRF e senha bcrypt, regenera sessão e redireciona para `/admin`; ações administrativas registram trilha em `audit_logs`. |
| **RF-09** | Gerar `sitemap.xml`, `robots.txt` e disponibilizar endpoint de monitoramento operacional `/health`. | `GET /sitemap.xml` e `GET /robots.txt` retornam HTTP 200; `GET /health` retorna JSON `{status, database, driver, timestamp}` (HTTP 200 saudável / 503 degradado). |

---

## 3. Requisitos Não Funcionais (RNF)

| ID | Categoria (ISO 25010) | Especificação | Critério de Aceite |
| :--- | :--- | :--- | :--- |
| **RNF-01** | Usabilidade / Acessibilidade | Contraste mínimo WCAG 2.1 AA em ambos os temas, foco visível por teclado, skip-link e transições suaves sem FOUC. | Tema aplicado antes da pintura inicial; contraste >= 4.5:1; respeito a `prefers-reduced-motion: reduce`; `aria-label`, `aria-pressed` e `aria-expanded` presentes. |
| **RNF-02** | Manutenibilidade | Tokens semânticos CSS centralizados, layout administrativo unificado (`Views/admin/partials/`) e separação MVC clara. | Cores gerenciadas via variáveis CSS em `Public/assets/css/theme.css`; zero código morto ou duplicado. |
| **RNF-03** | Segurança | Zero credenciais ou senhas hardcoded no repositório; proteção contra XSS, CSRF, SQL Injection, path traversal e acesso a arquivos internos. | `scripts/lint.sh` aprovado; PDO prepared statements; `HtmlContent::normalize()` e `Security::sanitizeHtml()` ativos; `/.env` retorna 403/404; cabeçalhos HTTP seguros presentes. |
| **RNF-04** | Eficiência de Desempenho | Cache de configurações por requisição (`Models\Setting`), guarda de schema (`Core\Schema`), cache YouTube, lazy loading, GZIP e cache HTTP. | `Setting` executa 1 query por requisição; `Schema::ensure()` evita DDL repetido em produção; `loading="lazy"` em imagens/iframes. |
| **RNF-05** | Compatibilidade | Layout responsivo sem quebra horizontal em mobile (375px), tablet (768px) e desktop (1280px+) nos navegadores modernos. | Validação visual confirma ausência de overflow horizontal em 375px e 1280px nos modos claro e escuro. |
| **RNF-06** | Confiabilidade | Falhas de banco ou exceções não expõem stack trace em produção; fallback automático de socket `localhost` para TCP `127.0.0.1` no MySQL. | `APP_DEBUG=false` exibe `Views/errors/500.php` e registra detalhes em `storage/logs/php-error.log`; erro `[2002]` faz retry automático via TCP. |
| **RNF-07** | Portabilidade | Aplicação 100% configurável via `.env` sem alterar código-fonte, funcionando na raiz (`/`) ou subpasta (`/cm1`). | `.env.example` documenta todas as chaves; `Config\App` e `Core\Request` normalizam rotas automaticamente. |
| **RNF-08** | Qualidade Interna (ISO 5055) | Código livre de código morto, índices MySQL redundantes, funções depreciadas no PHP 8.1+ e erros de sintaxe. | `bash scripts/build.sh` finaliza com status `0` e 100% das 12 suítes de testes aprovadas. |
