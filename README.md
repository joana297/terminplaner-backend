# Terminplaner

## Requirements:
- Composer (PHP)

---

## Setup and how to run
Copy `.env.example` to `.env` and change the `DB_` variables according to your database.

Change the `MAIL_MAILER` variable in your `.env` to `log`.

Run the following commands to set up your database and run the server:
```bash
composer update
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve --port 8080
```

The default credentials for some known users are:
- Default admin:
  - E-Mail: `admin@hof-university.de`
  - Password: `iamadmin`
- Default professor:
  - E-Mail: `professor@hof-university.de`
  - Password: `iamprofessor`
- Default student:
  - E-Mail: `student@hof-university.de`
  - Password: `iamstudent`

---

## Run the Tests
To run the tests, copy your `.env` to `.env.testing` and change the database credentials to your testing database.

Then run the following command in the terminal:
```
php artisan test
```