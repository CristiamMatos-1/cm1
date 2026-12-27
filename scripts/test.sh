#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

echo "=== [ISO/IEC 12207 & 25010] Execução da Suíte de Testes ==="
php tests/run.php
