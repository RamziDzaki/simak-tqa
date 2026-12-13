# Backup database lokal SIMAK TQA.
#
# Contoh:
#   powershell -ExecutionPolicy Bypass -File scripts\backup-db.ps1
#   powershell -ExecutionPolicy Bypass -File scripts\backup-db.ps1 -Keep 10
#
# Password TIDAK ditulis di skrip. Skrip membaca kredensial dari .env
# lalu menaruh password di environment variable MYSQL_PWD hanya selama
# proses mysqldump berjalan, dan menghapusnya lagi di blok finally.

[CmdletBinding()]
param(
    [string]$BackupDir = 'C:\laragon\backups\simak-tqa',
    [int]$Keep = 7,
    [string]$ProjectRoot = ''
)

$ErrorActionPreference = 'Stop'

if ([string]::IsNullOrWhiteSpace($ProjectRoot)) {
    if (-not [string]::IsNullOrWhiteSpace($PSScriptRoot)) {
        $ProjectRoot = Split-Path -Parent $PSScriptRoot
    }
    else {
        $ProjectRoot = (Get-Location).Path
    }
}

if ($Keep -lt 1) {
    throw "Nilai -Keep minimal 1."
}

function Read-DotEnv {
    param([string]$Path)

    if (-not (Test-Path -LiteralPath $Path)) {
        throw "File .env tidak ditemukan: $Path"
    }

    $config = @{}
    Get-Content -LiteralPath $Path | ForEach-Object {
        if ($_ -match '^\s*([A-Za-z0-9_]+)\s*=\s*(.*)$') {
            $key = $Matches[1]
            $value = $Matches[2].Trim()

            if ($value.Length -ge 2) {
                $first = $value.Substring(0, 1)
                $last = $value.Substring($value.Length - 1, 1)
                if (($first -eq '"' -and $last -eq '"') -or ($first -eq "'" -and $last -eq "'")) {
                    $value = $value.Substring(1, $value.Length - 2)
                }
            }

            $config[$key] = $value
        }
    }

    return $config
}

$envPath = Join-Path $ProjectRoot '.env'
$config = Read-DotEnv -Path $envPath

foreach ($key in @('DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME')) {
    if (-not $config.ContainsKey($key) -or [string]::IsNullOrWhiteSpace($config[$key])) {
        throw "Konfigurasi $key tidak ditemukan atau kosong di .env."
    }
}

# Password boleh kosong (mis. root lokal tanpa password).
$hasPassword = $config.ContainsKey('DB_PASSWORD') -and
    -not [string]::IsNullOrEmpty($config['DB_PASSWORD'])

$mysqldump = 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe'
if (-not (Test-Path -LiteralPath $mysqldump)) {
    $found = Get-Command mysqldump -ErrorAction SilentlyContinue
    if (-not $found) {
        throw "mysqldump tidak ditemukan. Pasang MySQL/MariaDB atau sesuaikan path di skrip."
    }
    $mysqldump = $found.Source
}

if (-not (Test-Path -LiteralPath $BackupDir)) {
    New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null
}

$stamp = Get-Date -Format 'yyyyMMdd_HHmmss'
$baseName = Join-Path $BackupDir ("simak_tqa_{0}" -f $stamp)
$outFile = "$baseName.sql"

# Hindari menimpa file bila dua backup berjalan pada detik yang sama.
$counter = 1
while (Test-Path -LiteralPath $outFile) {
    $outFile = "{0}_{1}.sql" -f $baseName, $counter
    $counter++
}

if ($hasPassword) {
    $env:MYSQL_PWD = $config['DB_PASSWORD']
}
try {
    & $mysqldump `
        --host=$($config['DB_HOST']) `
        --port=$($config['DB_PORT']) `
        --user=$($config['DB_USERNAME']) `
        --single-transaction `
        --skip-lock-tables `
        --routines `
        --triggers `
        --no-tablespaces `
        --default-character-set=utf8mb4 `
        --result-file=$outFile `
        $($config['DB_DATABASE']) 2>&1 | ForEach-Object { Write-Host $_ }

    $exitCode = $LASTEXITCODE
    if ($exitCode -ne 0) {
        throw "mysqldump gagal dengan exit code $exitCode."
    }
}
finally {
    Remove-Item Env:MYSQL_PWD -ErrorAction SilentlyContinue
}

if (-not (Test-Path -LiteralPath $outFile)) {
    throw "File backup tidak terbentuk: $outFile"
}

$file = Get-Item -LiteralPath $outFile
if ($file.Length -le 0) {
    throw "File backup kosong: $outFile"
}

$complete = Select-String -LiteralPath $outFile -Pattern '^-- Dump completed' -Quiet
if (-not $complete) {
    throw "Dump tidak lengkap (penanda '-- Dump completed' tidak ditemukan): $outFile"
}

# Retensi hanya menyentuh file dengan pola nama otomatis, bukan backup manual.
$pattern = '^simak_tqa_\d{8}_\d{6}(_\d+)?\.sql$'
$autoBackups = Get-ChildItem -LiteralPath $BackupDir -File |
    Where-Object { $_.Name -match $pattern } |
    Sort-Object LastWriteTime -Descending

if ($autoBackups.Count -gt $Keep) {
    $autoBackups |
        Select-Object -Skip $Keep |
        ForEach-Object {
            Remove-Item -LiteralPath $_.FullName -Force
            Write-Host ("Hapus backup lama: {0}" -f $_.Name)
        }
}

$remaining = (Get-ChildItem -LiteralPath $BackupDir -File |
    Where-Object { $_.Name -match $pattern }).Count

Write-Host ("Backup OK: {0} ({1:N0} byte)." -f $file.FullName, $file.Length)
Write-Host ("Total backup otomatis: {0} dari maksimum {1}." -f $remaining, $Keep)
