#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${1:-https://cristiammatos.teo.br}"
BASE_URL="${BASE_URL%/}"

echo "=== Smoke Test de Produção: ${BASE_URL} ==="

FAILS=0

check_status() {
    local path="$1"
    local expected="$2"
    local code
    code="$(curl -sS -o /dev/null -w '%{http_code}' -L --max-time 15 "${BASE_URL}${path}")"
    if [ "$code" = "$expected" ]; then
        echo "  [OK]   ${path} -> HTTP ${code}"
    else
        echo "  [FAIL] ${path} -> HTTP ${code} (esperado ${expected})"
        FAILS=$((FAILS + 1))
    fi
}

check_contains() {
    local path="$1"
    local needle="$2"
    local desc="$3"
    local body
    body="$(curl -sS -L --max-time 15 "${BASE_URL}${path}")"
    if printf '%s' "$body" | grep -qF -- "$needle"; then
        echo "  [OK]   ${path} contém ${desc}"
    else
        echo "  [FAIL] ${path} NÃO contém ${desc} (${needle})"
        FAILS=$((FAILS + 1))
    fi
}

check_status "/" "200"
check_status "/materias" "200"
check_status "/suporte" "200"
check_status "/login" "200"
check_status "/health" "200"
check_status "/sitemap.xml" "200"
check_status "/robots.txt" "200"
check_status "/Public/assets/css/theme.css" "200"
check_status "/Public/assets/js/theme.js" "200"
check_status "/rota-inexistente-smoke-check" "404"

# Arquivos internos não podem ser expostos (403 .htaccess, 404 ou 406 ModSecurity WAF)
ENV_TMP="$(mktemp)"
ENV_CODE="$(curl -sS -o "$ENV_TMP" -w '%{http_code}' --max-time 15 "${BASE_URL}/.env")"
if { [ "$ENV_CODE" = "403" ] || [ "$ENV_CODE" = "404" ] || [ "$ENV_CODE" = "406" ]; } && ! grep -qE '^(DB_PASS|DB_NAME|DB_USER)=' "$ENV_TMP"; then
    echo "  [OK]   /.env bloqueado (HTTP ${ENV_CODE})"
else
    echo "  [FAIL] /.env acessível ou vazando conteúdo (HTTP ${ENV_CODE})"
    FAILS=$((FAILS + 1))
fi
rm -f "$ENV_TMP"

check_contains "/" "data-theme-toggle" "botão de alternância de tema"
check_contains "/" "theme.css" "folha de tokens semânticos"
check_contains "/" "theme.js" "controlador JS do tema"
check_contains "/health" '"status":"ok"' "status saudável em /health"

# Verifica cabeçalhos HTTP de segurança
HEADERS="$(curl -sSI --max-time 15 "${BASE_URL}/")"
for h in "x-content-type-options" "x-frame-options" "referrer-policy"; do
    if printf '%s' "$HEADERS" | grep -qi "$h"; then
        echo "  [OK]   Header presente: ${h}"
    else
        echo "  [FAIL] Header ausente: ${h}"
        FAILS=$((FAILS + 1))
    fi
done

if [ "$FAILS" -gt 0 ]; then
    echo "FALHA: Smoke test encontrou ${FAILS} problema(s)."
    exit 1
fi

echo "OK: Smoke test de produção aprovado!"
