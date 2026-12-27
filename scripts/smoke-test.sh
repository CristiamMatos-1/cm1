#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${1:-https://devsolutio.com.br/cm1}"
BASE_URL="${BASE_URL%/}"

echo "=== [ISO 9001 & 25020] Smoke Test em Produção: ${BASE_URL} ==="

FAILURES=0

check_status() {
    local path="$1"
    local expected="$2"
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' -m 15 "${BASE_URL}${path}")"
    if [ "$code" = "$expected" ]; then
        echo "  [OK] GET ${path} -> HTTP ${code}"
    else
        echo "  [FAIL] GET ${path} -> HTTP ${code} (esperado: ${expected})"
        FAILURES=$((FAILURES + 1))
    fi
}

check_status "/" "200"
check_status "/materias" "200"
check_status "/login" "200"
check_status "/health" "200"
check_status "/Public/assets/css/theme.css" "200"
check_status "/Public/assets/js/theme.js" "200"
check_status "/rota-inexistente-smoke-test" "404"

# Segurança: .env não pode retornar 200
ENV_CODE="$(curl -sS -o /dev/null -w '%{http_code}' -m 15 "${BASE_URL}/.env")"
if [ "$ENV_CODE" = "403" ] || [ "$ENV_CODE" = "404" ]; then
    echo "  [OK] GET /.env bloqueado -> HTTP ${ENV_CODE}"
else
    echo "  [FAIL] GET /.env retornou HTTP ${ENV_CODE} (esperado 403 ou 404)"
    FAILURES=$((FAILURES + 1))
fi

# Conteúdo do tema Light/Dark na home
HOME_HTML="$(curl -sS -m 15 "${BASE_URL}/")"
if echo "$HOME_HTML" | grep -q 'data-theme-toggle' && echo "$HOME_HTML" | grep -q 'cm1_theme_preference'; then
    echo "  [OK] Markup do toggle Light/Dark e persistência detectados na home."
else
    echo "  [FAIL] Toggle Light/Dark não detectado no HTML da home."
    FAILURES=$((FAILURES + 1))
fi

# Cabeçalhos de segurança
HEADERS="$(curl -sS -D - -o /dev/null -m 15 "${BASE_URL}/")"
if echo "$HEADERS" | grep -qi 'x-content-type-options: nosniff'; then
    echo "  [OK] Cabeçalho X-Content-Type-Options: nosniff presente."
else
    echo "  [FAIL] Cabeçalho X-Content-Type-Options ausente."
    FAILURES=$((FAILURES + 1))
fi

if [ "$FAILURES" -gt 0 ]; then
    echo "FALHA: ${FAILURES} verificação(ões) falharam no smoke test."
    exit 1
fi

echo "OK: Smoke test concluído com sucesso!"
