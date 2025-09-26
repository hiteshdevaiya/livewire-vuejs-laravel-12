cd /var/www/c2c

#!/bin/bash
git stash
git pull origin development
#### update PHP dependencies

php artisan down

composer install --ignore-platform-reqs

npm install
npm run build

sudo rm -rf .env
sudo cp .env.development .env

php artisan up #wake up application
php artisan migrate

sudo php artisan optimize:clear #clear old cache only for development
php artisan queue:restart       # restart the queue

sudo chmod -R 777 storage/
sudo chmod -R 777 resources/
