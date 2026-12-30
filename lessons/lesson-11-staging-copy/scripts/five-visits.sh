#!/bin/bash
# Opens a page five times as a visitor and shows how long the server needs (without the time to connect).
# Usage: bash five-visits.sh https://shop-copy.local/
for i in 1 2 3 4 5; do
  curl -s -o /dev/null -w '%{time_starttransfer} %{time_appconnect}\n' "$1"
done | awk '{ printf "visit %d: %4.0f ms\n", NR, ($1 - $2) * 1000 }'
