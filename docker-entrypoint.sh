#!/bin/sh
set -e
# Pull secrets from SSM when HUB_SSM_LOAD=1 (ECS task role or local AWS profile).
if [ -f /var/www/html/scripts/ssm-env.sh ]; then
  # shellcheck disable=SC1091
  . /var/www/html/scripts/ssm-env.sh
fi
php artisan config:cache
php artisan migrate --force
exec apache2-foreground
