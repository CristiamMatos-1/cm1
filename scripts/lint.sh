#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

echo "=== [ISO/IEC 33000 & 5055] Linting e Análise Estática ==="

ERRORS=0

echo "[1/4] Validando sintaxe PHP (php -l)..."
while IFS= read -r -d '' file; do
    if ! php -l "$file" >/dev/null; then
        ERRORS=$((ERRORS + 1))
    fi
done < <(find index.php Config Controllers Core Models Public Views tests -type f -name '*.php' -print0)
echo "  -> Sintaxe PHP validada."

echo "[2/4] Verificando regras estáticas de segurança e depreciações..."
FORBIDDEN_PATTERNS=(
    'FILTER_SANITIZE_STRING'
    'Erro real do MySQL'
    'COLOQUE_SUA_API_KEY_AQUI'
    'COLOQUE_SEU_ACCESS_TOKEN_AQUI'
    'SenhaConinfoms'
    'admin123'
    'var_dump('
)
for pattern in "${FORBIDDEN_PATTERNS[@]}"; do
    if grep -rn --include='*.php' "$pattern" index.php Config Controllers Core Models Public Views >/dev/null 2>&1; then
        echo "  [ERRO] Padrão proibido encontrado: $pattern"
        grep -rn --include='*.php' "$pattern" index.php Config Controllers Core Models Public Views
        ERRORS=$((ERRORS + 1))
    fi
done
echo "  -> Análise estática de padrões concluída."

echo "[3/4] Validando sintaxe JavaScript (Public/assets/js/theme.js)..."
if command -v node >/dev/null 2>&1; then
    node --check Public/assets/js/theme.js
    echo "  -> JavaScript válido."
else
    echo "  [AVISO] Node.js não encontrado; verificação JS pulada."
fi

echo "[4/4] Validando tokens semânticos de tema (Public/assets/css/theme.css)..."
for token in '--surface-page' '--text-primary' '\[data-theme="dark"\]' 'prefers-reduced-motion'; do
    if ! grep -qE -- "$token" Public/assets/css/theme.css; then
        echo "  [ERRO] Token/regra ausente em theme.css: $token"
        ERRORS=$((ERRORS + 1))
    fi
done
echo "  -> Tokens CSS validados."

if [ "$ERRORS" -gt 0 ]; then
    echo "FALHA: $ERRORS erro(s) encontrado(s) no lint."
    exit 1
fi

echo "OK: Lint e análise estática aprovados sem erros."
