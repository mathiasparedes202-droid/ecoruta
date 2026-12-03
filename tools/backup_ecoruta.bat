@echo off
REM Respaldo diario de EcoRuta. Ejecuta el script PowerShell con la misma carpeta.
REM Uso manual:        tools\backup_ecoruta.bat
REM Retención custom:  tools\backup_ecoruta.bat -KeepDays 60 -OutputDir D:\respaldos\ecoruta
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0backup_ecoruta.ps1" %*
exit /b %ERRORLEVEL%
