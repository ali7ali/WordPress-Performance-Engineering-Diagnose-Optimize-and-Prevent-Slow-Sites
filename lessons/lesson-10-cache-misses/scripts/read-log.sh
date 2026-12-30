#!/bin/bash
# Groups the requests in the log, and sorts them by the total time they cost. Usage: read-log.sh access.log
# Fields: time | method | address | status | saved copy | time in PHP | time in all | who asked
awk -F'|' '
{ a = $3; g = "pages"
  if (a ~ /[?&](filter_|orderby=|min_price=|max_price=)/) g = "filter addresses"
  else if (a ~ /[?&]utm_/) g = "campaign links"
  else if (a ~ /^\/(cart|checkout|my-account)/) g = "cart and checkout"
  else if (a ~ /^\/(wp-|robots|index\.php|\?wc-ajax)/) g = "other"
  n[g]++; t[g] += $6; if ($5 != "Served") w[g]++ }
END { for (g in n) printf "%.1f|%s|%d|%d\n", t[g], g, n[g], w[g] }' "$1" | sort -t'|' -k1,1nr |
awk -F'|' 'BEGIN { printf "%-20s %9s %16s %14s\n", "GROUP", "REQUESTS", "BUILT BY WP", "TOTAL SECONDS" }
{ printf "%-20s %9d %16d %14.1f\n", $2, $3, $4, $1; r += $3; b += $4; s += $1 }
END { printf "%-20s %9d %16d %14.1f\n", "ALL", r, b, s }'
