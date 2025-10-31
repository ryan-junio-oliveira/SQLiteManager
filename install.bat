@echo off
echo 🚀 SQLite Manager - Instalação Automática
echo ==========================================

REM Verificar se o PHP está instalado
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ PHP não encontrado. Instale o PHP 8.1+ primeiro.
    echo Baixe em: https://windows.php.net/download/
    pause
    exit /b 1
)

REM Verificar se o Composer está instalado
composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Composer não encontrado. Instale o Composer primeiro.
    echo Baixe em: https://getcomposer.org/download/
    pause
    exit /b 1
)

echo ✅ PHP encontrado
echo ✅ Composer encontrado

REM Instalar dependências
echo 📦 Instalando dependências...
composer install --no-dev --optimize-autoloader

REM Configurar ambiente
if not exist .env (
    echo 🔧 Configurando ambiente...
    copy .env.example .env
    php artisan key:generate
)

REM Configurar permissões (no Windows isso é limitado)
echo 🔒 Configurando permissões...

REM Criar diretório para bancos de dados
if not exist storage\app\databases mkdir storage\app\databases

echo.
echo 🎉 Instalação concluída!
echo.
echo Para iniciar o servidor:
echo   php artisan serve
echo.
echo Ou para produção:
echo   php artisan serve --host=0.0.0.0 --port=80
echo.
echo Acesse: http://localhost:8000
echo.
pause