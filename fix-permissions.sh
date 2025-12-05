#!/bin/bash


echo "Fixing permissions for storage and bootstrap/cache directories..."


CURRENT_USER=$(whoami)
CURRENT_GROUP=$(id -gn)


sudo chown -R $CURRENT_USER:$CURRENT_GROUP storage bootstrap/cache 2>/dev/null || chown -R $CURRENT_USER:$CURRENT_GROUP storage bootstrap/cache


chmod -R 775 storage bootstrap/cache 2>/dev/null || chmod -R 777 storage bootstrap/cache


mkdir -p storage/logs
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

chmod -R 775 storage/logs storage/framework bootstrap/cache 2>/dev/null || chmod -R 777 storage/logs storage/framework bootstrap/cache

echo "Permissions fixed!"
echo ""
echo "If you're using Docker, you may need to rebuild the container:"
echo "  docker-compose build app"
echo "  docker-compose up -d"

