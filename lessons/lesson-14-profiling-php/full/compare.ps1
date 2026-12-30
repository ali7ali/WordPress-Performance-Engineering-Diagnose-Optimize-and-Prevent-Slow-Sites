$ErrorActionPreference = 'Stop'
$plugin = '../../../lab-sites/perf-demo/app/public/wp-content/plugins/course-pickup'
$url = 'http://performance-demo.local/pickup-list/'
function Read-PickupList {
    $r = Invoke-WebRequest -UseBasicParsing -Uri $url
    $id = $r.Headers['X-Pickup-Request']
    $html = [regex]::Match($r.Content, '(?s)<ul class="store-finder">.*?</ul>').Value
    if (!$id -or ([regex]::Matches($html, '<li>')).Count -ne 12) { throw 'Check response' }
    return @{ Id = $id; Html = $html }
}
if ((Get-Content "$plugin/variant.txt" -Raw) -cne 'C') { throw 'Expected C' }
try { $c = Read-PickupList }
finally { Set-Content "$plugin/variant.txt" -Value A -NoNewline -Encoding ascii }
$a = Read-PickupList
$c.Id
$a.Id
if ($c.Id -eq $a.Id -or $c.Html -cne $a.Html) { throw 'Check cache or list' }
$a.Html
