# Bootstrap Laravel project on Windows PowerShell 5.1
# Usage: Right-click > Run with PowerShell, or:
#   powershell -ExecutionPolicy Bypass -File .\setup.ps1

$ErrorActionPreference = 'Stop'

function Write-Info($msg) { Write-Host "[INFO] $msg" -ForegroundColor Cyan }
function Write-Ok($msg) { Write-Host "[OK]   $msg" -ForegroundColor Green }
function Write-Warn($msg) { Write-Host "[WARN] $msg" -ForegroundColor Yellow }
function Write-Err($msg) { Write-Host "[ERR]  $msg" -ForegroundColor Red }

try {
    Write-Info "Checking prerequisites"

    if (-not (Get-Command php -ErrorAction SilentlyContinue)) {
        throw "PHP no está en PATH. Instala PHP 8.2+ y vuelve a intentar."
    }
    if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
        throw "Composer no está en PATH. Instala Composer y vuelve a intentar."
    }

    Write-Info "Installing PHP dependencies (composer install)"
    composer install --no-interaction --prefer-dist | Out-Host
    Write-Ok "Composer packages installed"

    if (-not (Test-Path ".env")) {
        if (Test-Path ".env.example") {
            Copy-Item ".env.example" ".env"
            Write-Ok ".env creado desde .env.example"
        } else {
            Write-Warn ".env.example no existe; crea un .env manualmente"
        }
    } else {
        Write-Info ".env ya existe; lo conservaré"
    }

    Write-Info "Generating APP_KEY (idempotent)"
    php artisan key:generate | Out-Host

    # Optional: storage link
    try {
        php artisan storage:link | Out-Host
    } catch { Write-Warn "storage:link opcional falló: $($_.Exception.Message)" }

    # Run migrations if database available
    try {
        php artisan migrate --force | Out-Host
        Write-Ok "Migraciones ejecutadas"
    } catch {
        Write-Warn "Migraciones omitidas o fallaron: $($_.Exception.Message)"
    }

    # Frontend optional (only if npm is available)
    if (Get-Command npm -ErrorAction SilentlyContinue) {
        Write-Info "Installing Node dependencies (npm ci || npm install)"
        if (Test-Path package-lock.json) { npm ci | Out-Host } else { npm install | Out-Host }
        try {
            if (Test-Path package.json) { npm run build | Out-Host }
        } catch { Write-Warn "npm run build falló (opcional): $($_.Exception.Message)" }
    } else {
        Write-Warn "npm no encontrado. Saltando pasos de frontend (opcional)"
    }

    Write-Ok "Setup completado. Para iniciar el servidor:"
    Write-Host "    php artisan serve" -ForegroundColor Magenta
    exit 0
} catch {
    Write-Err $_
    exit 1
}
