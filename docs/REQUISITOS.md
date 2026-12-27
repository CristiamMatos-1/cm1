# Especificação de Requisitos de Software (ISO/IEC/IEEE 29148)

Este documento formaliza as necessidades das partes interessadas, os requisitos funcionais (RF), os requisitos não funcionais (RNF) e os critérios de aceite verificáveis do sistema **CM1**, conforme **ISO/IEC/IEEE 29148**.

---

## 1. Partes Interessadas (Stakeholders) e Necessidades

| Stakeholder | Papel | Necessidades Principais |
| :--- | :--- | :--- |
| **Visitantes / Clientes** | Usuários finais do site institucional | Navegação rápida, leitura confortável em modo claro ou escuro, acesso responsivo em celular/desktop e canal rápido via WhatsApp/Área do Cliente. |
| **Administradores / Redatores** | Gestores de conteúdo no painel `/admin` | Publicação segura de matérias e páginas institucionais, personalização visual/contatos sem editar código e apoio opcional de IA. |
| **Engenharia / Operações** | Desenvolvimento, QA e deploy em cPanel | Código limpo, testável, seguro (sem segredos expostos), com pipeline automatizado e fácil manutenção. |

---

## 2. Requisitos Funcionais (RF)

| ID | Descrição do Requisito | Critério de Aceite Verificável |
| :--- | :--- | :--- |
| **RF-01** | Exibir página inicial institucional com banner configurável, últimas 3 matérias publicadas e integração do canal YouTube. | `GET /cm1/` retorna HTTP 200 exibindo textos configurados, cards de matérias e player/fallback do YouTube. |
| **RF-02** | Listar todas as matérias publicadas e permitir leitura completa individual por slug. | `GET /cm1/materias` lista artigos publicados; `GET /cm1/artigo?slug=<slug>` exibe o conteúdo sanitizado e botões de compartilhamento; slug inválido retorna HTTP 404. |
| **RF-03** | Exibir páginas institucionais dinâmicas cadastradas no menu e rodapé. | `GET /cm1/pagina?slug=<slug>` exibe a página publicada; páginas ocultas não aparecem no menu e retornam 404. |
| **RF-04** | Fornecer alternância entre **Modo Claro (Light)** e **Modo Escuro (Dark)** no cabeçalho principal (desktop e mobile), tela de login e painel administrativo. | Clicar no botão `[data-theme-toggle]` alterna imediatamente entre `data-theme="light"` e `data-theme="dark"` em toda a interface, atualizando ícone, rótulo e atributo `aria-pressed`. |
| **RF-05** | Detectar preferência inicial de tema do sistema operacional e persistir escolha manual do usuário. | Sem preferência salva, aplica `prefers-color-scheme`; após clique manual, grava `cm1_theme_preference` no `localStorage` e mantém o tema após recarregar a página ou abrir outra rota/aba. |
| **RF-06** | Autenticar administradores por e-mail/senha com proteção de sessão e permitir logout seguro. | `POST /cm1/login/authenticate` valida CSRF e senha bcrypt, regenera ID da sessão e redireciona para `/admin`; rotas `/admin/*` redirecionam usuários não autenticados para `/login`. |
| **RF-07** | Permitir gerenciamento completo (CRUD) de Artigos, Páginas Institucionais, Usuários e Configurações gerais no painel administrativo. | Todas as operações de criação, edição e exclusão validam CSRF, sanitizam entradas, persistem no MySQL e exibem feedback claro ao operador. |
| **RF-08** | Disponibilizar endpoint de verificação de saúde para monitoramento operacional. | `GET /cm1/health` retorna JSON com `status`, `database` e `timestamp` (HTTP 200 quando saudável ou 503 quando degradado). |

---

## 3. Requisitos Não Funcionais (RNF)

| ID | Categoria (ISO 25010) | Especificação | Critério de Aceite |
| :--- | :--- | :--- | :--- |
| **RNF-01** | Usabilidade / Acessibilidade | Contraste mínimo WCAG 2.1 AA em ambos os temas, foco visível por teclado, skip-link e transições suaves sem FOUC. | Tema aplicado antes da pintura inicial; contraste >= 4.5:1; respeito a `prefers-reduced-motion: reduce`; `aria-label` e `aria-pressed` presentes. |
| **RNF-02** | Manutenibilidade | Tokens semânticos CSS centralizados e eliminação de layouts duplicados no admin. | Cores gerenciadas via variáveis CSS em `Public/assets/css/theme.css`; painel admin utiliza layout único em `Views/admin/layout/`. |
| **RNF-03** | Segurança | Zero credenciais hardcoded no repositório; proteção contra XSS, CSRF, SQL Injection e acesso direto a arquivos internos. | `scripts/lint.sh` aprovado; PDO prepared statements; `Security::sanitizeHtml()` ativo; `/.env` retorna 403/404; cabeçalhos HTTP seguros presentes. |
| **RNF-04** | Eficiência de Desempenho | Carregamento ágil de páginas, imagens lazy-loaded, cache de configurações por requisição e cache TTL para YouTube. | `loading="lazy"` em cards/iframes; `Setting` executa 1 query por requisição; `YouTubeService` respeita TTL de 15 min e timeout <= 5s. |
| **RNF-05** | Compatibilidade | Layout responsivo sem quebra horizontal em smartphones, tablets e desktops nos navegadores modernos (Chrome, Firefox, Safari, Edge). | Smoke test visual confirma ausência de overflow horizontal em 375px e 1280px nos modos claro e escuro. |
| **RNF-06** | Confiabilidade | Falhas internas ou de banco não devem expor mensagens técnicas ou stack trace ao público em produção. | `APP_DEBUG=false` exibe `Views/errors/500.php` e registra detalhes apenas em `php-error.log`. |
| **RNF-07** | Portabilidade | Aplicação configurável entre ambientes via `.env` sem alterar código-fonte. | `.env.example` documenta todas as chaves; `APP_BASE_PATH` ajusta links e roteamento automaticamente. |
| **RNF-08** | Qualidade Interna (ISO 5055) | Código livre de código morto, funções depreciadas no PHP 8.2/8.3 e erros de sintaxe. | `bash scripts/build.sh` finaliza com status `0` em PHP 8.2 e 8.3. |
