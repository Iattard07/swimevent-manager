# SwimEvent Manager

A Laravel 10 application for organising swimming events, swimmers and registrations. Designed for a local XAMPP installation with fictional swimmers. There is no sign-in screen. Keep it on your own computer.

## Set up the project

1. Use PHP 8.2 with PDO MySQL. Start MySQL and Apache in XAMPP. In phpMyAdmin create an empty database named `swimevent_ha_db` and grant a local user access to this database.
2. Open XAMPP Shell in the folder containing `artisan`. Copy `.env.example` to `.env`. Set the MySQL port, username and password there. Keep `.env` private.
3. For a Git clone, place the Composer file from VLE beside `artisan` and run `php composer install`. If the starter's vendor folder is already present, skip this command.
4. Run `php artisan key:generate` on the new installation. Run `php artisan migrate`. For fictional examples on a new database, run `php artisan db:seed`.
5. Run `php artisan serve`. Open the address shown in the terminal.

## Try a registration

The demo has one open place at Sprint Gala. Add Ella Camilleri to it. Try adding her again, then try another swimmer. The first attempt should give a duplicate warning and the second should report a full event. Edit Ella’s notes, cancel her entry and check the available places again.

## Project structure

- `routes/web.php` maps each public URL to a controller action. The event detail link combines the ID and title. Changing the title redirects old links to the current address.
- `app/Models` defines the two one-to-many relationships. The database enforces a unique swimmer and event pair.
- `app/Http/Controllers` holds the list filters, validation and record changes. The registration controller locks the selected event in a transaction before counting other entries. The event controller checks for existing entries before applying a lower capacity.
- `resources/views` holds the main layout, three sets of pages and shared form and alert templates.

## Checks

Run `php artisan test` with PDO SQLite enabled. The tests use an in-memory database. To check MySQL locking, open two browser sessions with different swimmers and one place left. Submit both forms, then verify only one new registration exists. SQLite does not exercise MySQL row locks.

## Framework references

- [Laravel 10 transactions](https://laravel.com/docs/10.x/database#database-transactions) group the checks and save into one operation.
- [Pessimistic locking](https://laravel.com/docs/10.x/queries#pessimistic-locking) coordinates requests for the same event.
- [Counting related models](https://laravel.com/docs/10.x/eloquent-relationships#counting-related-models) supplies the count on each event without a second capacity counter.

## Credits

The project uses the VLE Laravel 10 starter and follows the ContactApp lesson structure. Bootstrap 4.3.1 is included locally with its original licence notice. The MVC design is in the docs folder. OpenAI Codex assisted with the design, code, tests and documentation.
