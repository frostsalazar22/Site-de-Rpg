@echo off
setlocal
cd /d "%~dp0"
set "PHP_BIN="
set "PHP_RUNNER="
rem Prefere o PHP 8.2 incluido no projeto. O CLI do Herd depende do app desktop aberto.
if exist "%~dp0.runtime\php82\php.exe" (
  set "PHP_BIN=%~dp0.runtime\php82\php.exe"
  goto :php_ready
)
where php >nul 2>nul
if not errorlevel 1 (
  set "PHP_BIN=php"
  goto :php_ready
)
where herd >nul 2>nul
if not errorlevel 1 (
  call herd php -v >nul 2>nul
  if not errorlevel 1 (
    set "PHP_RUNNER=herd"
    goto :php_ready
  )
)
if not defined PHP_BIN (
  echo PHP nao encontrado ou indisponivel. Use o PHP incluido em .runtime, habilite o PHP no PATH ou inicie o Laravel Herd.
  goto :failed
)
:php_ready
echo.
echo ========================================
echo  Broken Forge - Iniciar servidor
echo ========================================
echo  1 - Local: somente neste computador
echo  2 - Rede: outros PCs por Wi-Fi/Ethernet
echo.
choice /C 12 /N /M "Escolha 1 ou 2: "
if errorlevel 2 goto :network
set "RPG_MODE=local"
set "RPG_HOST=127.0.0.1"
goto :prepare

:network
set "RPG_MODE=network"
set "RPG_IP_FILE=%TEMP%\brokenforge-ip-%RANDOM%-%RANDOM%.txt"
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0scripts\Selecionar-IP-Rede.ps1" -OutputPath "%RPG_IP_FILE%"
if errorlevel 1 goto :failed
if not exist "%RPG_IP_FILE%" goto :failed
set /p "RPG_HOST="<"%RPG_IP_FILE%"
del /q "%RPG_IP_FILE%" >nul 2>nul
if not defined RPG_HOST goto :failed

:prepare
rem Configuracao somente deste terminal: preserva o .env original.
set "APP_URL=http://%RPG_HOST%:8000"
set "ASSET_URL=http://%RPG_HOST%:8000"
set "SESSION_DOMAIN="
set "SESSION_SECURE_COOKIE=false"
findstr /R /B /C:"DB_CONNECTION=mysql" ".env" >nul
if errorlevel 1 (
  echo O .env precisa usar DB_CONNECTION=mysql para migrar no DBngin.
  goto :failed
)
call :run_php artisan optimize:clear
if errorlevel 1 goto :failed
call :run_php artisan migrate --force
if errorlevel 1 goto :failed
echo.
echo Endereco para abrir no navegador: %APP_URL%
echo Mantenha esta janela aberta. CTRL+C encerra o servidor.
if "%RPG_MODE%"=="local" goto :serve_local
echo Os outros PCs devem abrir o mesmo endereco acima.
call :run_php artisan serve --host=%RPG_HOST% --port=8000 --no-reload
goto :after_server

:serve_local
call :run_php artisan serve --port=8000 --no-reload
:after_server
if errorlevel 1 goto :failed
exit /b 0

:run_php
if "%PHP_RUNNER%"=="herd" (
  herd php %*
) else (
  "%PHP_BIN%" %*
)
exit /b %ERRORLEVEL%

:failed
echo.
echo Nao foi possivel iniciar. Confira a mensagem acima.
pause
exit /b 1
