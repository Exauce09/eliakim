# Start ELIAKIM with working CV uploads on Windows.
# Usage: composer serve   OR   powershell -File scripts/serve.ps1
$ErrorActionPreference = 'Stop'
$root = Resolve-Path (Join-Path $PSScriptRoot '..')
Set-Location $root

$tmpDir = Join-Path $root 'storage\app\tmp'
New-Item -ItemType Directory -Force -Path $tmpDir | Out-Null
$tmp = ($tmpDir -replace '\\', '/')

$server = Join-Path $root 'vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php'
$public = Join-Path $root 'public'

Write-Host "ELIAKIM server: http://127.0.0.1:8000"
Write-Host "Upload tmp: $tmp"

Set-Location $public
& php `
  "-d" "upload_tmp_dir=$tmp" `
  "-d" "sys_temp_dir=$tmp" `
  "-d" "upload_max_filesize=10M" `
  "-d" "post_max_size=12M" `
  "-S" "127.0.0.1:8000" `
  $server
