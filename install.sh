#!/bin/bash

echo "🚀 SQLite Manager - Instalação Automática"
echo "=========================================="

# Verificar se o PHP está instalado
if ! command -v php &> /dev/null; then
    echo "❌ PHP não encontrado. Instale o PHP 8.1+ primeiro."
    exit 1
fi

# Verificar se o Composer está instalado
if ! command -v composer &> /dev/null; then
    echo "❌ Composer não encontrado. Instale o Composer primeiro."
    exit 1
fi

echo "✅ PHP $(php -r 'echo PHP_VERSION;') encontrado"
echo "✅ Composer encontrado"

# Instalar dependências
echo "📦 Instalando dependências..."
composer install --no-dev --optimize-autoloader

# Configurar ambiente
if [ ! -f .env ]; then
    echo "🔧 Configurando ambiente..."
    cp .env.example .env
    php artisan key:generate
fi

# Configurar permissões
echo "🔒 Configurando permissões..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Criar diretório para bancos de dados
mkdir -p storage/app/databases

echo ""
echo "🎉 Instalação concluída!"
echo ""
echo "Para iniciar o servidor:"
echo "  php artisan serve"
echo ""
echo "Ou para produção:"
echo "  php artisan serve --host=0.0.0.0 --port=80"
echo ""
echo "Acesse: http://localhost:8000"