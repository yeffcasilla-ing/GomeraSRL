# Script de Configuracion Automatizada para GomeraRD SRL
# Codigo de Proyecto: GOMERARD-INV-2026-01
# Este script descarga e instala XAMPP (PHP 8.2), VS Code y Git de forma automatizada usando Winget.
# Enlaza el proyecto hacia el htdocs de XAMPP de forma dinamica.

# 1. Comprobar Privilegios de Administrador
$isAdmin = ([Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)
if (-not $isAdmin) {
    Write-Host "==========================================================" -ForegroundColor Red
    Write-Host "   SOLICITANDO PERMISOS DE ADMINISTRADOR...               " -ForegroundColor Yellow
    Write-Host "==========================================================" -ForegroundColor Red
    Start-Process powershell -ArgumentList "-NoProfile -ExecutionPolicy Bypass -File '$PSCommandPath'" -Verb RunAs
    Exit
}

Clear-Host
Write-Host "=====================================================================" -ForegroundColor Cyan
Write-Host "    GOMERARD SRL - INSTALADOR DE ENTORNO LOCAL DE DESARROLLO         " -ForegroundColor Green
Write-Host "    Codigo: GOMERARD-INV-2026-01                                     " -ForegroundColor Yellow
Write-Host "=====================================================================" -ForegroundColor Cyan
Write-Host ""

# 2. Actualizar Origen de Winget
Write-Host "[1/5] Actualizando el Gestor de Paquetes de Windows (Winget)..." -ForegroundColor Blue
winget source update | Out-Null

# 3. Instalar Git
Write-Host "[2/5] Verificando e instalando Git..." -ForegroundColor Blue
winget install -e --id Git.Git --silent --accept-source-agreements --accept-package-agreements --erroraction SilentlyContinue

# 4. Instalar Visual Studio Code
Write-Host "[3/5] Verificando e instalando Visual Studio Code..." -ForegroundColor Blue
winget install -e --id Microsoft.VisualStudioCode --silent --accept-source-agreements --accept-package-agreements --erroraction SilentlyContinue

# 5. Instalar XAMPP 8.2 (PHP 8.2 + MySQL)
Write-Host "[4/5] Verificando e instalando XAMPP 8.2 (Esto puede tomar unos minutos)..." -ForegroundColor Blue
winget install -e --id ApacheFriends.Xampp.8.2 --silent --accept-source-agreements --accept-package-agreements --erroraction SilentlyContinue

# 6. Crear Enlace Simbolico Dinamico
Write-Host "[5/5] Vinculando el proyecto con el directorio de XAMPP..." -ForegroundColor Blue
$ProjectFolder = $PSScriptRoot
$SymlinkPath = "C:\xampp\htdocs\GOMERAsrl"

# Asegurar que el directorio de XAMPP htdocs exista
if (-not (Test-Path "C:\xampp\htdocs")) {
    Write-Host "Esperando a que termine de configurarse la carpeta de XAMPP..." -ForegroundColor Yellow
    Start-Sleep -Seconds 5
}

if (Test-Path $SymlinkPath) {
    # Eliminar enlace anterior si existe
    $item = Get-Item $SymlinkPath
    if ($item.Attributes -match "ReparsePoint") {
        Remove-Item -Path $SymlinkPath -Force
    } else {
        # Si es una carpeta real, respaldarla antes
        Rename-Item -Path $SymlinkPath -NewName "GOMERAsrl_backup_$(Get-Date -Format 'yyyyMMddHHmmss')" -Force
    }
}

if (Test-Path "C:\xampp\htdocs") {
    New-Item -ItemType SymbolicLink -Path $SymlinkPath -Value $ProjectFolder -Force | Out-Null
    Write-Host "Enlace simbolico creado con exito!" -ForegroundColor Green
    Write-Host "Ruta enlazada: $SymlinkPath -> $ProjectFolder" -ForegroundColor Green
} else {
    Write-Host "Error: No se pudo localizar el directorio C:\xampp\htdocs. Asegurate de que XAMPP se instalo correctamente." -ForegroundColor Red
}

Write-Host ""
Write-Host "=====================================================================" -ForegroundColor Green
Write-Host "                 INSTALACION COMPLETADA CON EXITO!                  " -ForegroundColor Green
Write-Host "=====================================================================" -ForegroundColor Green
Write-Host ""
Write-Host "Siguientes pasos para iniciar a trabajar:" -ForegroundColor Yellow
Write-Host "1. Abre el panel de control de XAMPP (C:\xampp\xampp-control.exe)."
Write-Host "2. Enciende los servicios Apache y MySQL haciendo clic en Start."
Write-Host "3. Ve a tu navegador e ingresa a: http://localhost/phpmyadmin/"
Write-Host "4. Crea una base de datos llamada gomerard_db."
Write-Host "5. Importa el archivo SQL de respaldo ubicado en:"
Write-Host "   $ProjectFolder\sql\gomerard_db.sql"
Write-Host "6. Listo! Abre tu navegador en: http://localhost/GOMERAsrl/"
Write-Host ""
Read-Host "Presione Enter para salir..."