# From lesson-14-v4 in PowerShell, using only the training fixture.
$php = "$env:APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64/php.exe"
$plugin = '../../../lab-sites/perf-demo/app/public/wp-content/plugins/course-pickup'
if ((Get-Content "$plugin/variant.txt" -Raw).Trim() -ne 'A') { throw 'Expected A' }
& $php -n lab-tools/import.php first
if ($LASTEXITCODE -ne 0) { throw 'Import failed' }
Set-Content "$plugin/variant.txt" -Value C -NoNewline -Encoding ascii
Get-Content "$plugin/variant.txt"
Get-Content "$plugin/first.json"
