@echo off
chcp 65001 >nul
title Instalador — GomeraRD SRL (Sistema de Gestión de Inventario)
cd /d "%~dp0"
echo ====================================================================
echo    GOMERARD SRL — SISTEMA DE GESTION DE INVENTARIO
echo    Asistente de Instalacion y Configuracion de Entorno Local
echo ====================================================================
echo.
echo Este asistente comprobara su entorno local (XAMPP / Apache / PHP 8 / MySQL),
echo vinculara el Sistema de Gestion de Inventario en htdocs y verificara la BD.
echo.
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0setup.ps1"
if errorlevel 1 (
    echo.
    echo [AVISO] La configuracion reporto advertencias. Revise los mensajes anteriores.
)
echo.
pause
