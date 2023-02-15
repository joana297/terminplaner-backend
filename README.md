# Terminplaner

## Documents
The Documents reside in the `documents` branch.

## Requirements:
- Composer (PHP)

---

## Setup and how to run
Copy `.env.example` to `.env` and change the `DB_` variables according to your database.

Change the `MAIL_MAILER` variable in your `.env` to `log`.

Add `FRONTEND_URL="http://[yourFrontEndDomain]:[yourFrontEndPort]/verify"` to your `.env` file.

Run the following commands to set up your database and run the server:
```bash
composer update
php artisan key:generate
php artisan migrate
php artisan db:seed AdminSeeder
php artisan serve --port 8080
```

For Testing purposes you can also run the `DatabaseSeeder` instead of the `AdminSeeder`, to genereate testing users with the following default credentials.
To run the DatabaseSeeder run:
```bash
php artisan db:seed
```

The default credentials for some known users (in the `UserSeeder`) are:
- Default admin:
  - E-Mail: `admin@hof-university.de`
  - Password: `iamadmin`
- Default professors:
  - E-Mail: `professor1@hof-university.de` - `professor10@hof-university.de`
  - Password: `iamprofessor`
- Default student:
  - E-Mail: `student1@hof-university.de` - `student10@hof-university.de`
  - Password: `iamstudent`
- Default student (not pending and E-Mail not verfied)
  - E-Mail: `studentunverified@hof-university.de`
  - Password: `iamstudent`
- Default professor (needs password change)
  - E-Mail: `professorneedspasswordchange@hof-university.de`
  - Password: `iamprofessor`
---

## Run the Tests
To run the tests, copy your `.env` to `.env.testing` and change the database credentials to your testing database.

Then run the following command in the terminal:
```
php artisan test --env=testing
```

## API URLs
### General Headers
- `Accept: application/json`
- `Content-Type: application/json`
- `Authorization: Bearer TOKEN` (for all requests except `api/login` and `api/register`)

### POST            api/login
Fields: `email`, `password`

### POST            api/register
Fields: `email`, `password`, `name`, `faculty`

### POST            api/password
Fields: `password`

### GET|HEAD        api/user (Self only)
Returns the currently logged in user (with extended information)<br>
Relevant fields: `is_pending`, `needs_password_change`, `has_verified_email`

### GET|HEAD        api/professors

### POST            api/professors (Admin only)
Fields: `name`, `email`, `faculty`

### GET|HEAD        api/professors/{professor}

### PUT|PATCH       api/professors/{professor} (Admin/Own user only)
Fields: `name`, `email`, `faculty`

### DELETE          api/professors/{professor} (Admin only)

### GET|HEAD        api/professors/{professor}/timeslots

### POST            api/professors/{professor}/timeslots (Professor only)
Fields: `from`, `to`, `room`, `category`

### GET|HEAD        api/professors/{professor}/timeslots/{timeslot}

### PUT|PATCH       api/professors/{professor}/timeslots/{timeslot} (Professor only)
Fields: `from`, `to`, `room`, `category`

### DELETE          api/professors/{professor}/timeslots/{timeslot} (Professor only)

### GET|HEAD        api/professors/{professor}/timeslots/{timeslot}/appointments

### POST            api/professors/{professor}/timeslots/{timeslot}/appointments (Student only)
Fields: `from`, `to`

### GET|HEAD        api/professors/{professor}/timeslots/{timeslot}/appointments/{appointment}

### PUT|PATCH       api/professors/{professor}/timeslots/{timeslot}/appointments/{appointment} (Attending student/Professor only)
Fields: `from`, `to`

### DELETE          api/professors/{professor}/timeslots/{timeslot}/appointments/{appointment} (Attending student/Professor only)

### POST            api/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/accept (Professor only)
Accepts an appointment created/updated by a student

### POST            api/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/reject (Professor only)
Fields: `rejection_reason`<br>
Rejects an appointment created/updated by a student with the given reason

### POST            api/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/add (Student only)
Adds the current user to an already existing appointment (if allowed by the category)

### POST            api/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/invite (Professor only)
Fields: `invitee`<br>
Invites another professor to an appointment

### POST            api/professors/{profID}/timeslots/{timeslotID}/appointments/{id}/leave (Student only)
Removes the current user from an appointment and deletes the appointment if there are no more attendees

### GET|HEAD        api/professors/{professor}/appointments (Self only)

### GET|HEAD        api/professors/{professor}/notifications (Self only)

### POST            api/professors/{professor}/notifications (Self only)
Fields: `title`, `text`

### GET|HEAD        api/professors/{professor}/notifications/{notification} (Self only)

### PUT|PATCH       api/professors/{professor}/notifications/{notification} (Self only)
Fields: `title`, `text`

### DELETE          api/professors/{professor}/notifications/{notification} (Self only)

### GET|HEAD        api/students (Admin only)

### POST            api/students (Admin only)
Fields: `email`, `password`, `name`, `faculty`

### GET|HEAD        api/students/{student} (Self/Admin only)

### PUT|PATCH       api/students/{student} (Self/Admin only)
Fields: `email`, `password`, `name`, `faculty`

### DELETE          api/students/{student} (Self/Admin only)

### GET|HEAD        api/students/{student}/appointments (Self only)

### GET|HEAD        api/students/{student}/notifications (Self only)

### POST            api/students/{student}/notifications  (Self only)
Fields: `title`, `text`

### GET|HEAD        api/students/{student}/notifications/{notification}  (Self only)

### PUT|PATCH       api/students/{student}/notifications/{notification}  (Self only)
Fields: `title`, `text`

### DELETE          api/students/{student}/notifications/{notification}  (Self only)

### POST            email/verification-notification (Self only)
Resends a verification notification to the current user

### GET|HEAD        email/verify (Self only)

### GET|HEAD        email/verify/{id}/{hash} (Self only)
Verifies the current user's email
