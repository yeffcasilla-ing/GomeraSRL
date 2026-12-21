# Instalador y Configurador de Entorno Local — GomeraRD SRL
# Sistema de Gestión de Inventario (Código: GOMERARD-INV-2026-01)
# Nota: No almacena ni expone credenciales reales ni archivos .env.

$ErrorActionPreference = "Continue"

Write-Host "====================================================================" -ForegroundColor Cyan
Write-Host "    GOMERARD SRL — SISTEMA DE GESTION DE INVENTARIO" -ForegroundColor Green
Write-Host "    Configuracion de Entorno Local (PHP 8 + MySQL 8 + Apache)" -ForegroundColor Yellow
Write-Host "====================================================================" -ForegroundColor Cyan
Write-Host ""

$ProjectFolder = $PSScriptRoot

# 1. Detectar instalación de XAMPP (C:\xampp, D:\xampp, E:\xampp)
$XamppDir = $null
foreach ($candidate in @("C:\xampp", "D:\xampp", "E:\xampp")) {
    if (Test-Path (Join-Path $candidate "htdocs")) {
        $XamppDir = $candidate
        break
    }
}

# 2. Si XAMPP no está instalado, intentar con winget solo si winget existe (sin argumentos inválidos)
if (-not $XamppDir) {
    Write-Host "[1/3] XAMPP no detectado en C:\xampp, D:\xampp ni E:\xampp." -ForegroundColor Yellow
    $winget = Get-Command winget -ErrorAction SilentlyContinue
    if ($winget) {
        Write-Host "      Intentando instalar XAMPP 8.2 mediante Winget oficial..." -ForegroundColor Blue
        & $winget.Source install -e --id ApacheFriends.Xampp.8.2 --accept-source-agreements --accept-package-agreements
        foreach ($candidate in @("C:\xampp", "D:\xampp", "E:\xampp")) {
            if (Test-Path (Join-Path $candidate "htdocs")) {
                $XamppDir = $candidate
                break
            }
        }
    } else {
        Write-Host "      Winget no está disponible en este equipo." -ForegroundColor Yellow
        Write-Host "      Descargue XAMPP oficial desde: https://www.apachefriends.org/es/download.html" -ForegroundColor Cyan
    }
} else {
    Write-Host "[1/3] XAMPP detectado en: $XamppDir" -ForegroundColor Green
}

# 3. Vincular el Sistema de Gestión de Inventario en htdocs usando Junction (no requiere admin)
if ($XamppDir) {
    Write-Host "[2/3] Vinculando el Sistema de Gestion de Inventario en $XamppDir\htdocs\GOMERAsrl..." -ForegroundColor Blue
    $HtdocsTarget = Join-Path $XamppDir "htdocs\GOMERAsrl"

    if (Test-Path $HtdocsTarget) {
        $existing = Get-Item $HtdocsTarget -Force
        if ($existing.Attributes -match "ReparsePoint") {
            cmd /c rmdir "`"$HtdocsTarget`"" 2>$null
        } else {
            $backupName = "GOMERAsrl_backup_$(Get-Date -Format 'yyyyMMddHHmmss')"
            Rename-Item -Path $HtdocsTarget -NewName $backupName -Force
            Write-Host "      Carpeta previa respaldada como: $backupName" -ForegroundColor Yellow
        }
    }

    New-Item -ItemType Junction -Path $HtdocsTarget -Target $ProjectFolder -Force | Out-Null
    if (Test-Path $HtdocsTarget) {
        Write-Host "      Vinculo creado con exito: $HtdocsTarget -> $ProjectFolder" -ForegroundColor Green
    } else {
        Write-Host "      No se pudo crear el vinculo automaticamente." -ForegroundColor Red
    }

    # 4. Verificar archivo SQL (sin sobrescribir bases de datos existentes)
    Write-Host "[3/3] Verificando scripts SQL de gomerard_db..." -ForegroundColor Blue
    $SqlSchema = Join-Path $ProjectFolder "sql\gomerard_db.sql"
    if (Test-Path $SqlSchema) {
        Write-Host "      Esquema SQL encontrado: $SqlSchema" -ForegroundColor Green
    } else {
        Write-Host "      Advertencia: No se encontro sql\gomerard_db.sql." -ForegroundColor Yellow
    }

    Write-Host ""
    Write-Host "====================================================================" -ForegroundColor Green
    Write-Host "   CONFIGURACION COMPLETADA — SISTEMA DE GESTION DE INVENTARIO" -ForegroundColor Green
    Write-Host "====================================================================" -ForegroundColor Green
    Write-Host "Pasos siguientes:" -ForegroundColor Yellow
    Write-Host "  1. Abra XAMPP Control Panel ($XamppDir\xampp-control.exe) e inicie Apache y MySQL."
    Write-Host "  2. En phpMyAdmin (http://localhost/phpmyadmin/) cree la BD 'gomerard_db' e importe:"
    Write-Host "     $SqlSchema"
    Write-Host "  3. Abra en su navegador: http://localhost/GOMERAsrl/"
} else {
    Write-Host ""
    Write-Host "No se pudo completar la vinculacion porque XAMPP/Apache no esta instalado." -ForegroundColor Yellow
    Write-Host "Una vez instalado XAMPP, vuelva a ejecutar instalar.bat o el instalador Windows .exe." -ForegroundColor Cyan
}
