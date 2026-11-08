@echo off
setlocal
cd /d "%~dp0"

rem Detecta o runner de PHP (prioriza Laravel Herd)
set "PHP_CMD="
where herd >nul 2>nul && set "PHP_CMD=herd php"
if not defined PHP_CMD (
	where php >nul 2>nul && set "PHP_CMD=php"
)

if not defined PHP_CMD (
	echo Nao foi encontrado 'herd' nem 'php' no PATH.
	echo Abra o Laravel Herd e habilite o CLI, ou adicione o PHP ao PATH.
	pause
	exit /b 1
)

rem Este projeto usa o MySQL iniciado pelo DBngin, nao SQLite.
findstr /R /B /C:"DB_CONNECTION=mysql" ".env" >nul
if errorlevel 1 (
	echo O .env nao esta configurado para MySQL.
	echo Defina DB_CONNECTION=mysql e confira DB_HOST, DB_PORT e DB_DATABASE.
	pause
	exit /b 1
)

echo Limpando o cache de configuracao...
%PHP_CMD% artisan config:clear
if errorlevel 1 goto :failed

echo Rodando migrations no MySQL configurado no .env...
%PHP_CMD% artisan migrate --force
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
