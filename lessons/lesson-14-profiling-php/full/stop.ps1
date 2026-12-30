$viewer = [int](Get-Content full/viewer.pid)
$proc = Get-CimInstance Win32_Process -Filter "ProcessId=$viewer"
if ($proc.Name -eq 'php.exe' -and
    $proc.CommandLine.Contains('127.0.0.1:8091 -t full/webgrind-master')) {
    Stop-Process -Id $viewer
    Wait-Process -Id $viewer -ErrorAction SilentlyContinue
}
