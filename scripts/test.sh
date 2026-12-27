#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

echo "=== [ISO/IEC 12207 & 25010] Execução da Suíte Completa de Testes ==="

TMP_DB="$(mktemp /tmp/cm1_test_XXXXXX.sqlite)"
trap 'rm -f "$TMP_DB"' EXIT

export DB_CONNECTION=sqlite
export DB_DATABASE="$TMP_DB"
export DB_SQLITE_FALLBACK=false

PASSED_FILES=0
for test_file in tests/*Test.php; do
    echo "--- Executando ${test_file} ---"
    php "$test_file"
    PASSED_FILES=$((PASSED_FILES + 1))
done

echo "--- Executando tests/run.php (Segurança, Tema, Router, Cache, ISO) ---"
php tests/run.php
PASSED_FILES=$((PASSED_FILES + 1))

echo "OK: Todas as ${PASSED_FILES} suítes de testes passaram com sucesso."
