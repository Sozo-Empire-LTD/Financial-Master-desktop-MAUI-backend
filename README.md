# Updating Production

## Script

- Updating the databse with new permmissions and permission groups

  `php artisan db:seed`

- Updating the table data

  `php artisan migrate`

<!-- ### Aalternatively

For  -->

## Runing Jobs on the prod Server non-stop

- When login to server shell and in the project directory, run command

    `nohup php artisan queue:work --daemon >> storage/logs/laravel.log &`
