#!/bin/bash
# Shows how two sites name the same data in Redis. Long names are shortened.
name() { redis-cli -n "$1" --scan --pattern '*options:alloptions' | sed -E 's/^(.{6}).{50,}(wp:options:alloptions)$/\1...\2/'; }
echo "Shop Copy:         $(name 1)"
echo "Performance Demo:  $(name 2)"
