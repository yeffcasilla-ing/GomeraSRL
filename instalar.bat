@echo off
title Instalador GomeraRD SRL
:: Cambiar al directorio del script para evitar errores de ruta relativa
cd /d "%~dp0"
echo ==========================================================
echo        INICIANDO INSTALADOR AUTOMATIZADO GOMERARD
echo ==========================================================
echo.
echo Este script abrira una consola de PowerShell con privilegios
echo de Administrador para realizar las siguientes acciones:
echo 1. Instalar Git (Control de Versiones)
echo 2. Instalar Visual Studio Code (Editor de Codigo)
echo 3. Instalar XAMPP (Apache, PHP 8.2 y MySQL)
echo 4. Configurar el enlace simbolico de tu proyecto OneDrive
echo.
echo Presiona una tecla para continuar...
pause >nul
powershell -NoProfile -ExecutionPolicy Bypass -File "setup.ps1"