#!/bin/bash

echo "🚀 Configurando Funcional Bank API..."


if [ ! -f .env ]; then
    echo "📝 Criando arquivo .env..."
    cp .env.example .env
fi


echo "📦 Instalando dependências..."
composer install


echo "🔑 Gerando chave da aplicação..."
php artisan key:generate


echo "🗄️  Executando migrations..."
php artisan migrate


echo "🌱 Executando seeders..."
php artisan db:seed --class=ContaSeeder

echo "✅ Setup concluído!"
echo ""
echo "📌 Para iniciar o servidor, execute:"
echo "   php artisan serve"
echo ""
echo "📌 Para testar, execute:"
echo "   php artisan test"

