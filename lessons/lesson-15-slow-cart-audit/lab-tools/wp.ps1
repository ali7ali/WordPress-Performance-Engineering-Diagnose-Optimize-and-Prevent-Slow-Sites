$ErrorActionPreference = 'Stop'
$php = "$env:APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64/php.exe"
$ini = "$env:APPDATA/Local/run/YOUR_LOCAL_SITE_ID/conf/php/php.ini"
$cli = 'C:/Program Files (x86)/Local/resources/extraResources/bin/wp-cli/wp-cli.phar'
$site = (Resolve-Path '../../../lab-sites/perf-demo/app/public').Path
& $php -c $ini -d display_startup_errors=0 $cli "--path=$site" @args
if ($LASTEXITCODE) { throw 'WP-CLI failed' }
