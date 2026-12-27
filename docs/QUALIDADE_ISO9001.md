# Política de Gestão da Qualidade e Melhoria Contínua (ISO 9001)

Esta política estabelece práticas objetivas e sustentáveis de **Gestão da Qualidade (SGQ)** para o projeto **CM1** (`https://cristiammatos.teo.br`), fundamentadas no ciclo **PDCA (Planejar, Fazer, Checar, Agir)** da norma **ISO 9001**.

---

## 1. Compromisso da Qualidade

Entregar um portal institucional e CMS administrativo **seguros, rápidos, acessíveis (Modo Claro/Escuro), aderentes à LGPD e confiáveis**, reduzindo defeitos em produção por meio de padronização, testes automatizados e melhoria contínua.

---

## 2. Ciclo de Controle de Qualidade (PDCA)

1. **Plan (Planejar):** definir requisitos e critérios de aceite em `docs/REQUISITOS.md` antes da implementação.
2. **Do (Executar):** desenvolver alterações de forma modular seguindo os tokens semânticos, a camada `Core\Security` / `Core\Csrf` / `Core\HtmlContent` e commits semânticos.
3. **Check (Verificar):** executar revisão de código, `bash scripts/build.sh` (lint + 12 suítes de testes + higiene) e smoke test pós-deploy (`bash scripts/smoke-test.sh`).
4. **Act (Agir):** registrar não conformidades, corrigir a causa raiz e incorporar novos testes automatizados para evitar regressões.

---

## 3. Procedimentos Operacionais Padrão

### 3.1 Registro e Tratamento de Bugs / Não Conformidades
Todo defeito identificado em homologação ou produção deve ser registrado contendo:
- **Severidade:** Crítica (indisponibilidade/segurança/perda de dados), Alta (fluxo principal quebrado), Média (degradação parcial) ou Baixa (cosmético).
- **Passos para reprodução**, ambiente (navegador/viewport/tema Claro ou Escuro) e evidência (`storage/logs/php-error.log`, HTTP status ou captura de tela).
- **Ação corretiva e preventiva:** correção + caso de teste em `tests/` ou regra estática em `scripts/lint.sh`.

### 3.2 Revisão de Código Pré-Merge
Antes de integrar qualquer alteração na branch `main`, validar obrigatoriamente:
- [ ] Nenhum segredo, senha, token, arquivo `.env` ou `storage/database.sqlite` incluído no diff.
- [ ] Nenhum log ou arquivo de sessão (`sessions/sess_*`) rastreado no Git.
- [ ] Sanitização de entradas, PDO prepared statements e proteção CSRF em novos formulários/endpoints.
- [ ] Compatibilidade visual nos modos **Claro** e **Escuro** e em telas mobile/desktop.
- [ ] Pipeline automatizado (`bash scripts/build.sh` e CI GitHub Actions) aprovado com 0 falhas.

### 3.3 Validação Pós-Deploy (Release Sign-off)
Após cada publicação em produção (`https://cristiammatos.teo.br`):
1. Confirmar `GET /health` retornando HTTP 200 com `"status":"ok"` e `"database":"connected"` (`mysql`).
2. Executar `bash scripts/smoke-test.sh https://cristiammatos.teo.br` verificando status HTTP, `/materias`, `/suporte`, `/login`, `/sitemap.xml`, `/robots.txt`, assets de tema, `/.env` bloqueado e cabeçalhos seguros.
3. Confirmar carregamento sem erros no console JavaScript, alternância Light/Dark com persistência após recarregar (`F5`) e responsividade desktop/mobile.
4. Em caso de anomalia crítica, executar rollback imediato para o último commit estável na branch `main` e restaurar backup SQL se necessário.

---

## 4. Revisão Gerencial e Melhoria Contínua

A cada trimestre, revisar em conjunto:
- Incidentes e logs registrados em `storage/logs/php-error.log` e `audit_logs`;
- Resultados das métricas em `docs/METRICAS_QUALIDADE.md`;
- Nível de maturidade em `docs/AVALIACAO_PROCESSO.md`;
- Priorização de melhorias técnicas (ex.: conversão automática de uploads para WebP, PHPStan e monitoramento externo de uptime).
