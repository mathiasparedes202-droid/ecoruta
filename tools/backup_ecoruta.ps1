<#
.SYNOPSIS
  Respaldo diario de la base de datos de EcoRuta (mysqldump + ZIP + retención).

.DESCRIPTION
  Genera un volcado completo de ecoruta_db, lo comprime en ZIP y elimina los
  respaldos más viejos que -KeepDays. Lee las credenciales de backend/.env
  (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD) y permite sobreescribirlas
  por parámetro.

  Programación recomendada en Windows (Task Scheduler):
    Programa:   powershell.exe
    Argumentos: -NoProfile -ExecutionPolicy Bypass -File "C:\xampp\htdocs\ecoruta\tools\backup_ecoruta.ps1"
    Iniciar en: C:\xampp\htdocs\ecoruta
    Horario:    diario, fuera del horario de atención (ej. 02:00)

  Restauración:
    1) Expand-Archive backups\ecoruta_db_AAAAMMDD_HHMMSS.zip -DestinationPath C:\temp\restore
    2) mysql -u root -p ecoruta_db < C:\temp\restore\ecoruta_db_AAAAMMDD_HHMMSS.sql

.EXAMPLE
  .\backup_ecoruta.ps1
  .\backup_ecoruta.ps1 -KeepDays 60 -OutputDir D:\respaldos\ecoruta
#>
[CmdletBinding()]
param(
    [string]$OutputDir = '',
    [int]$KeepDays = 30,
    [string]$DbHost,
    [int]$DbPort = 0,
    [string]$DbName,
    [string]$DbUser,
    [string]$DbPassword,
    [string]$Mysqldump,
    [switch]$KeepSql
)

$ErrorActionPreference = 'Stop'
$scriptDir = $PSScriptRoot
if (-not $scriptDir) {
    $scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
}
$root = Split-Path -Parent $scriptDir
if (-not $OutputDir) {
    $OutputDir = Join-Path $root 'backups'
}
$envFile = Join-Path $root 'backend\.env'

function Read-DotEnv([string]$path) {
    $values = @{}
    if (-not (Test-Path -LiteralPath $path)) { return $values }
    foreach ($line in Get-Content -LiteralPath $path) {
        $trimmed = $line.Trim()
        if ($trimmed -eq '' -or $trimmed.StartsWith('#')) { continue }
        $idx = $trimmed.IndexOf('=')
        if ($idx -le 0) { continue }
        $key = $trimmed.Substring(0, $idx).Trim()
        $value = $trimmed.Substring($idx + 1).Trim()
        if ($value.Length -ge 2) {
            $first = $value.Substring(0, 1)
            $last = $value.Substring($value.Length - 1, 1)
            if (($first -eq '"' -and $last -eq '"') -or ($first -eq "'" -and $last -eq "'")) {
                $value = $value.Substring(1, $value.Length - 2)
            }
        }
        $values[$key] = $value
    }
    return $values
}

function Write-Log([string]$logPath, [string]$message, [string]$level = 'INFO') {
    $line = '{0} [{1}] {2}' -f (Get-Date -Format 'yyyy-MM-dd HH:mm:ss'), $level, $message
    Add-Content -LiteralPath $logPath -Value $line -Encoding UTF8
    Write-Host $line
}

$dotenv = Read-DotEnv $envFile
if (-not $DbHost -and $dotenv.ContainsKey('DB_HOST')) { $DbHost = $dotenv['DB_HOST'] }
if ($DbPort -le 0) {
    if ($dotenv.ContainsKey('DB_PORT')) {
        $parsedPort = 0
        if ([int]::TryParse($dotenv['DB_PORT'], [ref]$parsedPort)) { $DbPort = $parsedPort } else { $DbPort = 3306 }
    } else {
        $DbPort = 3306
    }
}
if (-not $DbName -and $dotenv.ContainsKey('DB_NAME')) { $DbName = $dotenv['DB_NAME'] }
if (-not $DbUser -and $dotenv.ContainsKey('DB_USER')) { $DbUser = $dotenv['DB_USER'] }
if (-not $DbPassword -and $dotenv.ContainsKey('DB_PASSWORD')) { $DbPassword = $dotenv['DB_PASSWORD'] }

if (-not $DbHost) { $DbHost = '127.0.0.1' }
if (-not $DbName) { throw 'No se indicó DB_NAME y no existe backend/.env con DB_NAME.' }
if (-not $DbUser) { throw 'No se indicó DB_USER y no existe backend/.env con DB_USER.' }

if (-not $Mysqldump) {
    $candidates = @(
        'C:\xampp\mysql\bin\mysqldump.exe',
        (Get-Command mysqldump.exe -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Source -ErrorAction SilentlyContinue)
    )
    $candidates += Get-ChildItem 'C:\Program Files\MySQL\MySQL Server *\bin\mysqldump.exe' -ErrorAction SilentlyContinue | ForEach-Object { $_.FullName }
    foreach ($candidate in $candidates) {
        if ($candidate -and (Test-Path -LiteralPath $candidate)) {
            $Mysqldump = $candidate
            break
        }
    }
}
if (-not $Mysqldump -or -not (Test-Path -LiteralPath $Mysqldump)) {
    throw 'No se encontró mysqldump.exe. Indicá la ruta con -Mysqldump "C:\...\mysqldump.exe".'
}

$OutputDir = [System.IO.Path]::GetFullPath($OutputDir)
if (-not (Test-Path -LiteralPath $OutputDir)) {
    New-Item -ItemType Directory -Path $OutputDir -Force | Out-Null
}
$logPath = Join-Path $OutputDir 'backup.log'
$stamp = Get-Date -Format 'yyyyMMdd_HHmmss'
$baseName = "${DbName}_$stamp"
$sqlPath = Join-Path $OutputDir "$baseName.sql"
$zipPath = Join-Path $OutputDir "$baseName.zip"
$cnfPath = Join-Path ([System.IO.Path]::GetTempPath()) ("ecoruta_backup_{0}.cnf" -f ([guid]::NewGuid().ToString('N')))
$started = Get-Date

Write-Log $logPath "Inicio de respaldo de '$DbName' en $DbHost`:$DbPort"

# Archivo temporal de credenciales: evita exponer la contraseña en la línea de comandos.
$cnfLines = @('[client]', "host=$DbHost", "port=$DbPort", "user=$DbUser")
if ($DbPassword -ne $null -and $DbPassword -ne '') {
    $escaped = $DbPassword.Replace('\', '\\').Replace('"', '\"')
    $cnfLines += "password=`"$escaped`""
}
Set-Content -LiteralPath $cnfPath -Value $cnfLines -Encoding ASCII

try {
    $dumpArgs = @(
        "--defaults-extra-file=$cnfPath",
        '--single-transaction',
        '--quick',
        '--routines',
        '--triggers',
        '--default-character-set=utf8mb4',
        '--databases', $DbName,
        "--result-file=$sqlPath"
    )
    & $Mysqldump @dumpArgs
    if ($LASTEXITCODE -ne 0) {
        throw "mysqldump terminó con código $LASTEXITCODE."
    }
    if (-not (Test-Path -LiteralPath $sqlPath)) {
        throw 'mysqldump no generó el archivo SQL.'
    }

    Compress-Archive -LiteralPath $sqlPath -DestinationPath $zipPath -CompressionLevel Optimal -Force
    if (-not $KeepSql) { Remove-Item -LiteralPath $sqlPath -Force }

    $sizeMb = [math]::Round((Get-Item -LiteralPath $zipPath).Length / 1MB, 2)
    Write-Log $logPath "Respaldo creado: $zipPath ($sizeMb MB)"

    $cutoff = (Get-Date).AddDays(-[math]::Abs($KeepDays))
    $old = Get-ChildItem -LiteralPath $OutputDir -Filter '*.zip' -File |
        Where-Object { $_.Name -like "${DbName}_*" -and $_.LastWriteTime -lt $cutoff }
    foreach ($file in $old) {
        Remove-Item -LiteralPath $file.FullName -Force
        Write-Log $logPath "Respaldo antiguo eliminado: $($file.Name)"
    }

    $elapsed = [math]::Round(((Get-Date) - $started).TotalSeconds, 1)
    Write-Log $logPath "Respaldo completado en $elapsed s. Retención: $KeepDays días."
    $exitCode = 0
}
catch {
    Write-Log $logPath "ERROR: $($_.Exception.Message)" 'ERROR'
    if (Test-Path -LiteralPath $sqlPath) { Remove-Item -LiteralPath $sqlPath -Force -ErrorAction SilentlyContinue }
    $exitCode = 1
}
finally {
    if (Test-Path -LiteralPath $cnfPath) { Remove-Item -LiteralPath $cnfPath -Force -ErrorAction SilentlyContinue }
}
exit $exitCode
