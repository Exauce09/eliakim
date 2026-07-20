@echo off
setlocal

echo === Publication ELIAKIM sur GitHub ===
echo.

where gh >nul 2>&1
if errorlevel 1 (
    echo GitHub CLI ^(gh^) est requis. Installez-le : winget install GitHub.cli
    exit /b 1
)

gh auth status >nul 2>&1
if errorlevel 1 (
    echo Connectez-vous d'abord a GitHub :
    gh auth login
)

set /p REPO_NAME="Nom du depot GitHub [ELIAKIM]: "
if "%REPO_NAME%"=="" set REPO_NAME=ELIAKIM

set /p VISIBILITY="Visibilite (public/private) [public]: "
if "%VISIBILITY%"=="" set VISIBILITY=public

gh repo create %REPO_NAME% --%VISIBILITY% --source=. --remote=origin --push

if errorlevel 1 (
    echo Echec de la creation du depot.
    exit /b 1
)

for /f "delims=" %%i in ('gh repo view --json url -q .url') do set REPO_URL=%%i
echo.
echo Depot publie : %REPO_URL%
echo Mettez a jour le lien dans README.md section "Liens".
