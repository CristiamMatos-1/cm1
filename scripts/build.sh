#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

echo "============================================================"
echo "  CM1 - Pipeline de Build e Verificação de Produção"
echo "  Conformidade: ISO/IEC 12207, 25010, 33000 e 5055"
echo "============================================================"

# 1. Validação de dependências Composer (se composer.json existir)
if command -v composer >/dev/null 2>&1; then
    echo "[1/5] Validando composer.json..."
    composer validate --no-check-publish --strict
fi

# 2. Linting e análise estática
echo "[2/5] Executando lint e análise estática..."
bash scripts/lint.sh

# 3. Testes automatizados
echo "[3/5] Executando testes automatizados..."
bash scripts/test.sh

# 4. Verificação de integridade de artefatos obrigatórios
echo "[4/5] Verificando artefatos de produção e higiene do repositório..."
REQUIRED_FILES=(
    ".env.example"
    ".gitignore"
    ".htaccess"
    ".cpanel.yml"
    "index.php"
    "Public/index.php"
    "Public/assets/css/theme.css"
    "Public/assets/js/theme.js"
    "Config/App.php"
    "Config/Database.php"
    "Core/Security.php"
    "Core/Request.php"
    "Core/Router.php"
    "Core/Schema.php"
    "Core/HtmlContent.php"
    "database/schema.sql"
    "README.md"
    "docs/GESTAO_PROJETO.md"
    "docs/AVALIACAO_PROCESSO.md"
    "docs/METRICAS_QUALIDADE.md"
    "docs/REQUISITOS.md"
    "docs/QUALIDADE_ISO9001.md"
)

MISSING=0
for f in "${REQUIRED_FILES[@]}"; do
    if [ ! -f "$f" ]; then
        echo "  [ERRO] Arquivo obrigatório ausente: $f"
        MISSING=$((MISSING + 1))
    fi
done

if [ "$MISSING" -gt 0 ]; then
    echo "FALHA: $MISSING artefato(s) obrigatório(s) ausente(s)."
    exit 1
fi

# Verifica se não há arquivos de sessão, SQLite ou .env rastreados no Git
if git ls-files --error-unmatch .env >/dev/null 2>&1; then
    echo "  [ERRO] Arquivo .env está rastreado pelo Git!"
    exit 1
fi

if git ls-files --error-unmatch storage/database.sqlite >/dev/null 2>&1; then
    echo "  [ERRO] Arquivo storage/database.sqlite está rastreado pelo Git!"
    exit 1
fi

TRACKED_SESSIONS="$(git ls-files 'sessions/sess_*' | wc -l | tr -d ' ')"
if [ "$TRACKED_SESSIONS" -gt 0 ]; then
    echo "  [ERRO] Existem $TRACKED_SESSIONS arquivos de sessão rastreados no Git!"
    exit 1
fi

# 5. Métricas de tamanho dos assets estáticos
echo "[5/5] Métricas de assets de produção:"
CSS_BYTES="$(wc -c < Public/assets/css/theme.css | tr -d ' ')"
JS_BYTES="$(wc -c < Public/assets/js/theme.js | tr -d ' ')"
echo "  -> Public/assets/css/theme.css: ${CSS_BYTES} bytes"
echo "  -> Public/assets/js/theme.js:   ${JS_BYTES} bytes"
echo "============================================================"
echo "BUILD DE PRODUÇÃO CONCLUÍDO COM SUCESSO!"
echo "============================================================"
