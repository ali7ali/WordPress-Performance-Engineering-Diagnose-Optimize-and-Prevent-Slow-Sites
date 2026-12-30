$ErrorActionPreference = 'Stop'
if (!(Test-Path site-backup/ready)) { throw 'Back up first' }
$homeUrl = ./lab-tools/wp.ps1 option get home --skip-plugins --skip-themes
if ($homeUrl -ne 'https://performance-demo.local') { throw 'Check site' }
$dir = '../../../lab-sites/perf-demo/app/public/wp-content/plugins/course-wrap'
New-Item -ItemType Directory $dir | Out-Null
Copy-Item course-wrap/wrap.php,course-wrap/trace.php $dir
Set-Content "$dir/release.txt" old -Encoding ascii
New-Item "$dir/trace.on" -ItemType File | Out-Null
./lab-tools/wp.ps1 term create product_tag 'Lesson Wrap' --slug=lesson-wrap
./lab-tools/wp.ps1 post term add 43 product_tag lesson-wrap --by=slug
./lab-tools/wp.ps1 plugin activate course-wrap
./lab-tools/wp.ps1 plugin list --skip-update-check '--fields=name,status,version'

