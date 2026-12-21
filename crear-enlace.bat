@echo off
chcp 65001 >nul
title Crear Enlace — GomeraRD SRL (Sistema de Gestión de Inventario)
cd /d "%~dp0"
echo ==========================================================
echo    GOMERARD SRL — SISTEMA DE GESTION DE INVENTARIO
echo    Vinculacion con XAMPP (htdocs\GOMERAsrl)
echo ==========================================================
echo.

set "XAMPP_HTDOCS="
if exist "C:\xampp\htdocs" set "XAMPP_HTDOCS=C:\xampp\htdocs"
if "%XAMPP_HTDOCS%"=="" if exist "D:\xampp\htdocs" set "XAMPP_HTDOCS=D:\xampp\htdocs"
if "%XAMPP_HTDOCS%"=="" if exist "E:\xampp\htdocs" set "XAMPP_HTDOCS=E:\xampp\htdocs"

if "%XAMPP_HTDOCS%"=="" (
    echo [ERROR] No se encontro ninguna instalacion de XAMPP (C:\xampp, D:\xampp o E:\xampp).
    echo Descargue XAMPP desde: https://www.apachefriends.org/es/download.html
    echo.
    pause
    exit /b 1
)

set "SRC_DIR=%~dp0"
if "%SRC_DIR:~-1%"=="\" set "SRC_DIR=%SRC_DIR:~0,-1%"
set "TARGET=%XAMPP_HTDOCS%\GOMERAsrl"

if exist "%TARGET%" (
    echo Eliminando enlace previo en "%TARGET%"...
    rmdir "%TARGET%" 2>nul
)

echo Creando union de directorio (Junction):
echo   "%TARGET%" --^> "%SRC_DIR%"
mklink /J "%TARGET%" "%SRC_DIR%"
if errorlevel 1 (
    echo [ERROR] No se pudo crear el enlace. Verifique que la carpeta destino no contenga archivos previos.
    pause
    exit /b 1
)

echo.
echo [OK] Enlace creado con exito.
echo 1. Inicie Apache y MySQL en XAMPP Control Panel.
echo 2. Importe "sql\gomerard_db.sql" en la base de datos "gomerard_db".
echo 3. Abra: http://localhost/GOMERAsrl/
echo.
pause
