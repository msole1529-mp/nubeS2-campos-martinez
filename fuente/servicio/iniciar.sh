#!/bin/sh
# Arranque del servicio de la API (PHP). NO MODIFICAR.
faltan=""
for v in APP_PORT DB_HOST DB_PORT DB_NAME DB_USER DB_PASSWORD; do
  eval "valor=\${$v:-}"
  [ -z "$valor" ] && faltan="$faltan $v"
done

if [ -n "$faltan" ]; then
  echo "[api] ERROR: faltan variables de entorno:$faltan" >&2
  exit 1
fi

echo "[api] PHP escuchando en 0.0.0.0:$APP_PORT  (BD -> $DB_HOST:$DB_PORT/$DB_NAME)"
exec php -S "0.0.0.0:$APP_PORT" index.php
