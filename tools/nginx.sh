#/bin/bash
nginx -p $PWD -c nginx/nginx.conf
php-fpm8.6 -p $PWD/nginx -y $PWD/nginx/php-fpm.conf -D
