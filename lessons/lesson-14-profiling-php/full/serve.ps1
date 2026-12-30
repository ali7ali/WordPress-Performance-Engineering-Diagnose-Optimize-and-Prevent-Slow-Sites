# PowerShell from lesson-14-v4
$bin = "$env:APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64"
$flags = '-n -d "extension_dir=' + $bin + '/ext" -d extension=php_mbstring.dll'
$flags += ' -d memory_limit=768M -S 127.0.0.1:8091 -t full/webgrind-master'
$server = Start-Process "$bin/php.exe" $flags -PassThru -WindowStyle Hidden
$server.Id | Set-Content full/viewer.pid
Get-NetTCPConnection -LocalPort 8091 -State Listen -OwningProcess $server.Id
