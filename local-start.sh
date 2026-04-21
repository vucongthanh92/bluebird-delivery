redis-server &
sleep 2

php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan about

php artisan about
php artisan env
php artisan storage:link

# php artisan run:test --format=text

# while true
# do
#   php artisan schedule:run >> /dev/null 2>&1
#   sleep 60
# done &

exec php artisan horizon &
exec php artisan queue:listen --queue=high,default,low -v &
exec php artisan reverb:start --debug &
exec php artisan serve -v
