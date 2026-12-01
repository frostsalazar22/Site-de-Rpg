@echo off
setlocal
cd /d "%~dp0"

rem Prefere o PHP 8.2 incluido no projeto. O CLI do Herd depende do app desktop aberto.
set "PHP_BIN="
set "PHP_RUNNER="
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
	pause
	exit /b 1
)

:php_ready
rem Este projeto usa o MySQL iniciado pelo DBngin, nao SQLite.
findstr /R /B /C:"DB_CONNECTION=mysql" ".env" >nul
if errorlevel 1 (
	echo O .env nao esta configurado para MySQL.
	echo Defina DB_CONNECTION=mysql e confira DB_HOST, DB_PORT e DB_DATABASE.
	pause
	exit /b 1
)

echo Limpando o cache de configuracao...
call :run_php artisan config:clear
if errorlevel 1 goto :failed

echo Rodando migrations no MySQL configurado no .env...
call :run_php artisan migrate --force
set "EXITCODE=%ERRORLEVEL%"

if not "%EXITCODE%"=="0" (
	echo.
	echo Falhou com codigo %EXITCODE%.
	pause
	exit /b %EXITCODE%
)

echo.
echo OK! Banco atualizado.
pause
exit /b 0

:failed
echo.
echo Nao foi possivel ler a configuracao do Laravel.
pause
exit /b 1

:run_php
if "%PHP_RUNNER%"=="herd" (
	herd php %*
) else (
	"%PHP_BIN%" %*
)
exit /b %ERRORLEVEL%
