# Backup ELIAKIM — SQLite DB + CV files
# Usage: powershell -File scripts/backup.ps1
$ErrorActionPreference = 'Stop'
$root = Resolve-Path (Join-Path $PSScriptRoot '..')
Set-Location $root

$stamp = Get-Date -Format 'yyyy-MM-dd_HH-mm'
$dest = Join-Path $root "storage\backups\$stamp"
New-Item -ItemType Directory -Force -Path $dest | Out-Null

$db = Join-Path $root 'database\database.sqlite'
if (Test-Path $db) {
    Copy-Item $db (Join-Path $dest 'database.sqlite')
    Write-Host "DB OK -> $dest\database.sqlite"
} else {
    Write-Host "DB introuvable (database/database.sqlite) — ignoré"
}

$cvs = Join-Path $root 'storage\app\private\cvs'
if (-not (Test-Path $cvs)) {
    $cvs = Join-Path $root 'storage\app\cvs'
}
if (Test-Path $cvs) {
    $cvsDest = Join-Path $dest 'cvs'
    New-Item -ItemType Directory -Force -Path $cvsDest | Out-Null
    Copy-Item -Path (Join-Path $cvs '*') -Destination $cvsDest -Recurse -Force -ErrorAction SilentlyContinue
    Write-Host "CV OK -> $cvsDest"
} else {
    Write-Host "Dossier CV introuvable — ignoré"
}

Write-Host "Backup terminé : $dest"
