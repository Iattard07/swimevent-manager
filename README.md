# SwimEvent Manager

A Laravel 10 application for organising swimming events, swimmers and registrations. Designed for a local XAMPP installation with fictional swimmers. There is no sign-in screen. Keep it on your own computer.

## Set up the project

1. Use PHP 8.2 with PDO MySQL. Start MySQL and Apache in XAMPP. In phpMyAdmin create an empty database named `swimevent_ha_db` and grant a local user access to this database.
2. Open XAMPP Shell in the folder containing `artisan`. Copy `.env.example` to `.env`. Set the MySQL port, username and password there. Keep `.env` private.
3. For a Git clone, place the Composer file from VLE beside `artisan` and run `php composer install`. If the starter's vendor folder is already present, skip this command.
4. Run `php artisan key:generate` on the new installation. Run `php artisan migrate`, then `php artisan serve`. Open the address shown in the terminal.

The project uses the VLE Laravel 10 starter and follows the ContactApp lesson structure. Bootstrap 4.3.1 is included locally with its original licence notice. The MVC design is in the docs folder. OpenAI Codex assisted with the design, code, tests and documentation.
