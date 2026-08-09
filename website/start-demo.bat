@echo off
setlocal EnableExtensions
title Website Demo Server
color 0A

:: Resolve website folder (this .bat lives in /website)
set "ROOT=%~dp0"
set "PUBLIC=%ROOT%public"
set "PORT=8080"
set "URL=http://localhost:%PORT%/"

echo ========================================
echo   Website Demo Server
echo ========================================
echo.

if not exist "%PUBLIC%\index.php" (
    echo [ERROR] Could not find public\index.php
    echo Expected: %PUBLIC%\index.php
    pause
    exit /b 1
)

:: Prefer XAMPP PHP, then PATH php
set "PHP="
if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if not defined PHP if exist "C:\php\php.exe" set "PHP=C:\php\php.exe"
if not defined PHP (
    where php >nul 2>&1
    if not errorlevel 1 for /f "delims=" %%I in ('where php') do (
        if not defined PHP set "PHP=%%I"
    )
)

if not defined PHP (
    echo [ERROR] PHP not found.
    echo Install XAMPP or add php.exe to PATH.
    echo Tried: C:\xampp\php\php.exe
    pause
    exit /b 1
)

echo PHP:    %PHP%
echo Root:   %PUBLIC%
echo URL:    %URL%
echo.
echo Opening browser...
echo Keep this window open while demoing.
echo Press Ctrl+C to stop the server.
echo ========================================
echo.

:: Open browser after a short delay so the server can bind
start "" cmd /c "timeout /t 2 /nobreak >nul & start "" "%URL%""

cd /d "%PUBLIC%"
"%PHP%" -S localhost:%PORT%
set "ERR=%ERRORLEVEL%"

echo.
if not "%ERR%"=="0" (
    echo [ERROR] PHP server exited with code %ERR%
    echo Is port %PORT% already in use?
)
pause
endlocal
exit /b %ERR%
