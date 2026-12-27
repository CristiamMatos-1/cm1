# Política de Gestão da Qualidade e Melhoria Contínua (ISO 9001)

Esta política estabelece práticas objetivas e sustentáveis de **Gestão da Qualidade (SGQ)** para o projeto **CM1**, fundamentadas no ciclo **PDCA (Planejar, Fazer, Checar, Agir)** da norma **ISO 9001**.

---

## 1. Compromisso da Qualidade

Entregar um portal institucional e painel administrativo **seguros, rápidos, acessíveis (Modo Claro/Escuro) e confiáveis**, reduzindo defeitos em produção por meio de padronização, verificações automatizadas e melhoria contínua.

---

## 2. Ciclo de Controle de Qualidade (PDCA)

1. **Plan (Planejar):** definir requisitos e critérios de aceite em `docs/REQUISITOS.md` antes da implementação.
2. **Do (Executar):** desenvolver alterações de forma modular seguindo os tokens semânticos, a camada `Core\Security` e commits semânticos.
3. **Check (Verificar):** executar revisão de código, `bash scripts/build.sh` (lint + testes + higiene) e smoke test pós-deploy (`bash scripts/smoke-test.sh`).
4. **Act (Agir):** registrar incidentes/não conformidades, corrigir a causa raiz e incorporar novos testes automatizados para evitar regressões.

---

## 3. Procedimentos Operacionais Padrão

### 3.1 Registro e Tratamento de Bugs / Não Conformidades
Todo defeito identificado em homologação ou produção deve ser registrado (via GitHub Issues) contendo:
- **Severidade:** Crítica (indisponibilidade/segurança), Alta (fluxo principal quebrado), Média (degradação parcial) ou Baixa (cosmético).
- **Passos para reprodução**, ambiente (navegador/viewport/tema Light ou Dark) e evidência (log/screenshot).
- **Ação corretiva e preventiva:** correção no código + caso de teste correspondente em `tests/run.php` ou regra em `scripts/lint.sh`.

### 3.2 Revisão de Código Pré-Merge
Antes de integrar qualquer alteração na branch `main`, validar obrigatoriamente:
- [ ] Nenhum segredo, senha, token ou arquivo `.env` incluído no diff.
- [ ] Nenhum arquivo temporário, log ou sessão (`sessions/sess_*`) rastreado.
- [ ] Sanitização de entradas e proteção CSRF em novos formulários/endpoints.
- [ ] Compatibilidade visual nos modos **Claro** e **Escuro** e em telas mobile/desktop.
- [ ] Pipeline automatizado (`bash scripts/build.sh` / CI GitHub Actions) aprovado com 0 falhas.

### 3.3 Validação Pós-Deploy (Release Sign-off)
Após cada publicação em produção (`https://devsolutio.com.br/cm1/`):
1. Executar `bash scripts/smoke-test.sh https://devsolutio.com.br/cm1` verificando status HTTP, `/health`, assets e cabeçalhos seguros.
2. Confirmar carregamento em navegador real sem erros no console JavaScript.
3. Validar alternância Light/Dark e persistência após recarregamento da página (`F5`).
4. Validar responsividade em viewport desktop e mobile.
5. Em caso de anomalia crítica, executar rollback imediato para o último commit estável na branch `main` e abrir registro de não conformidade.

---

## 4. Revisão Gerencial e Melhoria Contínua

A cada trimestre, revisar em conjunto:
- Quantidade e reincidência de bugs abertos;
- Resultados das métricas em `docs/METRICAS_QUALIDADE.md`;
- Nível de maturidade em `docs/AVALIACAO_PROCESSO.md`;
- Priorização de melhorias técnicas (ex.: ampliação da cobertura de testes, otimização de imagens para WebP e observabilidade).
