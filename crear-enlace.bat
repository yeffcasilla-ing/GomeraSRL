@echo off
title Crear Enlace Simbolico GomeraRD SRL
:: Cambiar al directorio actual
cd /d "%~dp0"
echo ==========================================================
echo    CREANDO ENLACE SIMBOLICO PARA DESARROLLO LOCAL
echo ==========================================================
echo.
echo Este script creara un enlace entre la carpeta de XAMPP:
echo C:\xampp\htdocs\GOMERAsrl
echo.
echo y tu carpeta actual de OneDrive:
echo %~dp0
echo.
echo Presiona una tecla para continuar (se solicitaran permisos de Administrador)...
pause >nul

:: Ejecutar la creacion del enlace simbolico en una consola de PowerShell elevada
powershell -NoProfile -ExecutionPolicy Bypass -Command "Start-Process powershell -ArgumentList '-NoProfile -Command New-Item -ItemType SymbolicLink -Path C:\xampp\htdocs\GOMERAsrl -Value ''%~dp0.'' -Force' -Verb RunAs"

echo.
echo Si aceptaste el aviso de Windows, el enlace se habra creado con exito.
echo.
echo Pasos finales recomendados:
echo 1. Abre el XAMPP Control Panel y enciende Apache y MySQL.
echo 2. Entra a http://localhost/phpmyadmin/ y crea la base de datos "gomerard_db".
echo 3. Importa el archivo "sql/gomerard_db.sql" ubicado en tu carpeta de proyecto.
echo 4. ¡Listo! Navega a: http://localhost/GOMERAsrl/
echo.
pause