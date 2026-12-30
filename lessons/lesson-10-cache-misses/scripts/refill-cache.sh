#!/bin/bash
# Opens every page in the sitemap once, one after another, first as a computer and then as a phone. Usage: refill-cache.sh https://example.com
SITE=${1%/}; links() { grep -o '<loc>[^<]*' | sed 's/<loc>//'; }
PAGES=$(for map in $(curl -sk "$SITE/wp-sitemap.xml" | links); do curl -sk "$map" | links; done | grep -v -E '/(cart|checkout|my-account)/')
for AGENT in "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/143.0 refill-cache" "Mozilla/5.0 (Linux; Android 15) Chrome/143.0 Mobile refill-cache"; do
  for PAGE in $PAGES; do echo "url=\"$PAGE\""; echo 'output="/dev/null"'; done | curl -sk -A "$AGENT" -K -
done
echo "$(($(echo "$PAGES" | wc -l) * 2)) pages opened in $SECONDS seconds"
