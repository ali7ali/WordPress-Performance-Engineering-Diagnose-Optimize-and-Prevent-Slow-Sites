# PowerShell from lesson-14-v4. Use the official jokkedk/webgrind ZIP.
$ErrorActionPreference = 'Stop'
New-Item -ItemType Directory -Force remake/profiles, full/storage
tar.exe -xf remake/webgrind.zip -C full
Get-Item full/webgrind-master/config.php
