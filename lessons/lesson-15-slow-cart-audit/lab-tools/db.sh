#!/bin/bash
# MySQL tools for the Performance Demo lab site. Usage: db.sh mysql|mysqldump [args]
# The connection comes from the site's own files, so no password is written here.
R="$APPDATA/Local/run/YOUR_LOCAL_SITE_ID/conf"; B=$(ls -d "$APPDATA"/Local/lightning-services/mysql-8.0.35*/bin/win64/bin | head -1)
C="$(cd "$(dirname "$0")/../../../../lab-sites/perf-demo/app/public" && pwd)/wp-config.php"
g(){ sed -n "s/.*define( *'$1', *'\([^']*\)'.*/\1/p" "$C"; }
P=$(sed -n 's/^ *port *= *\([0-9]*\).*/\1/p' "$R/mysql/my.cnf" | head -1)
T=$1; shift
MYSQL_PWD="$(g DB_PASSWORD)" "$B/$T.exe" -h127.0.0.1 -P"$P" -u"$(g DB_USER)" "$@"
