# start.sh
#!/usr/bin/env bash
php artisan serve --host=0.0.0.0 --port="${PORT:-5000}" &