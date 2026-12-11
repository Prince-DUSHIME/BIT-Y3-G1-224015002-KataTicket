# KataTicket

### Online Bus Ticket Booking System

**A web-based platform for searching bus departures, selecting seats and
managing travel bookings in Rwanda.**

  Project detail            Information
  ------------------------- ----------------------------------------
  **Project title**         Online Bus Ticket Booking System
  **Project name**          KataTicket
  **Student**               DUSHIME PRINCE
  **Registration number**   224015002
  **Academic project**      Year 3 -- Web Programming
  **Main technologies**     HTML5, CSS3, JavaScript, PHP and MySQL
  **Languages**             English, Kinyarwanda and French

------------------------------------------------------------------------

## 1. About the project

KataTicket is an online bus ticket booking system developed to make it
easier for passengers to find available bus departures and organise
their journeys.

Instead of having to visit or contact different bus operators to ask
about routes and departure times, a passenger can use one platform to
search for a journey, compare the available departures, choose a seat
and complete the booking process.

The system also provides an administration area where authorised
administrators can manage the routes, buses and schedules displayed to
passengers.

The project is designed around the local bus-travel context in Rwanda.
It uses Rwandan towns, bus operators, vehicle details and fares in its
demonstration data. The sample information is intended for academic
demonstration and should not be treated as a live transport timetable.

## 2. Main objectives

The project was developed with the following objectives:

-   Make bus routes and departure information easier to find.
-   Allow passengers to search for journeys by origin, destination,
    travel date and, optionally, bus agency.
-   Show available departures and seat availability.
-   Allow registered passengers to select a seat and create a booking.
-   Provide a ticket reference and a printable electronic ticket after
    payment simulation.
-   Give administrators a central place to manage routes, buses and
    schedules.
-   Apply basic web application security practices, including password
    hashing, prepared SQL statements, CSRF protection and server-side
    validation.
-   Provide a responsive interface and support three languages.

## 3. Features

### 3.1 Passenger features

-   **Journey search:** Search by departure town, destination and travel
    date.
-   **Agency filter:** Narrow the results to a particular bus operator
    when one is selected.
-   **Dynamic search fields:** Destination and agency options are
    updated using JavaScript and the Fetch API.
-   **Departure results:** View the available bus departures, operator,
    departure time, fare and seat availability.
-   **Seat selection:** View a seat map and select an available seat.
-   **Booking creation:** Create a pending booking linked to the
    selected departure and passenger account.
-   **Payment simulation:** Choose one of the displayed payment methods
    and complete the demonstration payment process.
-   **Electronic ticket:** View and print a ticket containing the
    booking reference and journey details.
-   **My Bookings:** View previous and current bookings, check their
    status and cancel eligible bookings.
-   **Account registration and login:** Create a passenger account and
    sign in securely.
-   **Language selection:** Use the interface in English, Kinyarwanda or
    French.

### 3.2 Administrator features

The administration area is restricted to users with the administrator
role.

Administrators can:

-   Open the administration dashboard.
-   Create, view, update and delete or deactivate routes.
-   Create, view, update and delete or deactivate buses.
-   Create, view, update and delete or deactivate schedules.
-   Search and filter route, bus and schedule records.
-   Navigate management lists using pagination.
-   Use forms with server-side validation.

A record that is already referenced by bookings may be deactivated
instead of permanently deleted. This helps preserve existing booking
records and their history.

### 3.3 Public information pages

The application also includes public pages for:

-   About KataTicket
-   Routes
-   Bus agencies
-   Help
-   Frequently asked questions
-   Contact
-   Privacy policy
-   Terms and conditions

## 4. How the booking process works

The normal passenger journey is:

1.  Open the KataTicket homepage.
2.  Select the departure town and destination.
3.  Choose a travel date and, if desired, a bus agency.
4.  Submit the search and review the available departures.
5.  Select a departure.
6.  Sign in or create an account if not already authenticated.
7.  Choose an available seat and enter the passenger name.
8.  Confirm the booking details. The booking is initially marked as
    **pending**.
9.  Select one of the demonstration payment methods.
10. Complete the simulated payment and view the electronic ticket.
11. Open **My Bookings** later to review the booking or cancel it when
    the cancellation rules allow.

The system checks seat availability on the server when a booking is
created. The database also has a unique constraint intended to prevent
the same seat from being booked twice for the same bus, route, date and
departure time.

## 5. Booking rules

The current booking rules are configured in `config/config.php`.

  ---------------------------------------------------------------------
  Rule                             Current setting Meaning
  -------------------- --------------------------- --------------------
  Pending booking                       15 minutes An unpaid booking
  period                                           holds its seat for
                                                   up to 15 minutes.

  Cancellation                             2 hours A booking can be
  deadline                                         cancelled up to 2
                                                   hours before
                                                   departure.

  Booking horizon                          90 days A passenger can book
                                                   up to 90 days ahead.

  Time zone                          Africa/Kigali Application date and
                                                   time calculations
                                                   use Rwanda's time
                                                   zone.
  ---------------------------------------------------------------------

These values can be changed in the configuration file.

A pending booking that is not paid within the allowed period is expired
by the application, allowing its seat to become available again. A
cancelled booking has its seat number cleared so that the seat can be
booked again.

## 6. Payment notice

**Payment in this academic version is simulated.**

The payment page displays MTN Mobile Money, Airtel Money and card as
demonstration choices. Selecting a method and submitting the form
changes the booking status to `paid` when the booking is still valid.

KataTicket does not connect to MTN Mobile Money, Airtel Money, a bank or
a real card-processing provider. No actual money is transferred. The
payment flow is included to demonstrate the booking and payment-status
process.

## 7. Technology used

KataTicket is built with the technologies covered in the Web Programming
course.

  ---------------------------------------------------------------------
  Technology                         Use in the project
  ---------------------------------- ----------------------------------
  **HTML5**                          Page structure, forms, tables and
                                     accessible content.

  **CSS3**                           Layout, styling, responsive
                                     behaviour and visual presentation.

  **Vanilla JavaScript**             DOM interaction, seat-map
                                     interaction, interface behaviour
                                     and asynchronous requests.

  **Fetch API**                      Requests destination and agency
                                     data from PHP JSON endpoints.

  **PHP**                            Application logic, routing,
                                     authentication, validation and
                                     server-rendered pages.

  **MySQL / MariaDB**                Stores users, routes, buses,
                                     schedules and bookings.

  **PDO**                            Database connection and prepared
                                     SQL statements.
  ---------------------------------------------------------------------

The project does not use Laravel, React, Vue or Bootstrap. It does not
require a JavaScript package manager or a front-end build process.

## 8. Application structure

The project uses a simple MVC-inspired organisation. The public entry
point receives requests, the route list maps requests to controller
methods, controllers coordinate the application, models communicate with
the database, and views display the pages.

``` text
KataTicket/
│
├── config/
│   └── config.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       │   └── style.css
│       ├── images/
│       └── js/
│           ├── menu.js
│           ├── search.js
│           ├── seatmap.js
│           ├── theme.js
│           └── ui.js
│
├── src/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── ApiController.php
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   ├── HomeController.php
│   │   ├── PageController.php
│   │   └── SearchController.php
│   │
│   ├── Models/
│   │   ├── Booking.php
│   │   ├── Bus.php
│   │   ├── Route.php
│   │   ├── Schedule.php
│   │   └── User.php
│   │
│   ├── Services/
│   │   ├── BookingService.php
│   │   ├── BusValidator.php
│   │   ├── RouteValidator.php
│   │   └── ScheduleValidator.php
│   │
│   ├── Support/
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Database.php
│   │   └── Flash.php
│   │
│   ├── lang/
│   │   ├── en.php
│   │   ├── fr.php
│   │   └── rw.php
│   │
│   ├── bootstrap.php
│   ├── helpers.php
│   └── routes.php
│
├── tools/
│   └── check-lang.php
│
└── views/
    ├── admin/
    ├── auth/
    ├── booking/
    ├── errors/
    ├── layout/
    ├── pages/
    ├── home.php
    └── search.php
```

### What the main folders do

-   `config/` contains settings that may differ between computers,
    including database connection details and booking rules.
-   `database/` contains the SQL files used to create and populate the
    database.
-   `public/` is the web-accessible directory. It contains the front
    controller and static assets.
-   `src/Controllers/` contains the controllers for public pages,
    authentication, search, bookings, JSON endpoints and administration.
-   `src/Models/` contains the database operations for the application's
    main entities.
-   `src/Services/` contains booking rules and validation logic.
-   `src/Support/` contains shared classes for database access,
    authentication, CSRF and flash messages.
-   `src/lang/` contains the English, French and Kinyarwanda
    translations.
-   `views/` contains the PHP templates rendered for the user.
-   `tools/` contains a small utility for checking that the language
    files use matching translation keys.

## 9. Database design

The database is named **`kataticket`**. The schema creates five related
tables.

  -----------------------------------------------------------------------
  Table                   Primary key             Purpose
  ----------------------- ----------------------- -----------------------
  `users`                 `user_id`               Stores passenger and
                                                  administrator accounts.

  `routes`                `route_id`              Stores origin,
                                                  destination, distance,
                                                  fare and active status.

  `buses`                 `bus_id`                Stores vehicle
                                                  registration number,
                                                  seating capacity,
                                                  operator and active
                                                  status.

  `schedules`             `schedule_id`           Connects a bus to a
                                                  route and defines its
                                                  departure time.

  `bookings`              `booking_id`            Stores the passenger's
                                                  seat booking, travel
                                                  date, departure, fare,
                                                  ticket code and status.
  -----------------------------------------------------------------------

### Main relationships

-   A user can have multiple bookings.
-   A route can have multiple schedules.
-   A bus can operate multiple schedules.
-   Each schedule connects one route with one bus and a departure time.
-   A booking belongs to a user and refers to a route, bus and scheduled
    departure.

The schema uses primary keys, foreign keys, unique constraints and check
constraints. Foreign-key restrictions help prevent the deletion of
records that are still referenced by other records.

The `bookings` table also stores the fare amount at the time of booking.
This preserves the amount associated with an existing booking if an
administrator changes a route's fare later.

### Database files

-   `database/schema.sql` creates the `kataticket` database and its
    tables.
-   `database/seed.sql` inserts demonstration users, routes, buses,
    schedules and bookings.

**Important:** `schema.sql` drops the existing KataTicket tables before
recreating them. Importing it again will erase the current records in
those tables. Export or back up any data you need before running it.

## 10. Requirements

The following local environment is suitable for running the project:

-   PHP **8.1 or later**
-   MySQL **8.0** or MariaDB **10.4 or later**
-   PHP extensions:
    -   `PDO`
    -   `pdo_mysql`
    -   `mbstring`
-   A modern web browser
-   XAMPP or another local PHP/MySQL environment

The SQL schema specifies compatibility with MySQL 8 and MariaDB 10.4 or
later.

## 11. Installation and setup

The following steps use Windows with XAMPP. The project can also be run
with another PHP and MySQL environment by adjusting the configuration.

### Step 1: Place the project inside XAMPP's htdocs folder

Extract or copy the complete `KataTicket` folder into XAMPP's `htdocs`
directory.

For a standard XAMPP installation on Windows, the project path should
be:

``` text
C:\xampp\htdocs\KataTicket
```

The `KataTicket` folder must contain `config`, `database`, `public`,
`src`, `tools` and `views`. Do not copy only the `public` folder.

The public entry point is `public/index.php`. You will open the
application through the `public` directory in your browser.

### Step 2: Start Apache and MySQL

1.  Open the XAMPP Control Panel.
2.  Start **Apache**.
3.  Start **MySQL**.
4.  Confirm that both services show as running.

Unlike the PHP built-in server method, this setup uses Apache. You do
not need to run `php -S localhost:8000 -t public`.

If Apache does not start, check whether another application is already
using ports 80 or 443.

### Step 3: Create the database and tables

Open phpMyAdmin:

``` text
http://localhost/phpmyadmin
```

Then:

1.  Select the **Import** tab.
2.  Choose `database/schema.sql` from the project folder.
3.  Run the import.
4.  Import `database/seed.sql` in the same way.

The schema file creates the `kataticket` database, so there is no need
to create it manually first.

You can also import the files using the MySQL command line from the
project root:

``` bash
mysql -u root -p < database/schema.sql
mysql -u root -p kataticket < database/seed.sql
```

If your local MySQL root account has no password, press Enter when
prompted. Adjust the username and password if your installation uses
different credentials.

**Important:** `schema.sql` drops and recreates the project tables.
Importing it again will erase existing records. Back up any data you
need before running it.

### Step 4: Configuration

The project configuration has already been set for the XAMPP folder
structure described above.

The application uses the following local address:

``` text
http://localhost/KataTicket/public/
```

If you use a different MySQL username, password or port on your
computer, update the database connection settings in `config/config.php`
to match your local MySQL installation.

The current configuration is intended for local development. Do not use
an empty database root password outside a local development environment.

### Step 5: Protect application folders from direct web access

The browser should access the application through `public/index.php`,
not directly through folders containing PHP source, configuration, SQL
files or templates.

Inside each of these folders:

-   `config`
-   `database`
-   `src`
-   `tools`
-   `views`

create a file named `.htaccess` containing:

``` apache
Require all denied
```

This prevents direct HTTP requests to those folders when Apache's
`.htaccess` overrides are enabled (the normal XAMPP configuration).

For example, a visitor should not be able to open:

``` text
http://localhost/KataTicket/database/schema.sql
```

If Apache returns a 500 error after adding these files, check that
Apache 2.4 authorization modules are enabled and that the relevant
directory allows `.htaccess` overrides. Do not remove the protection and
leave SQL or application source folders publicly accessible.

### Step 6: Open KataTicket

Open this address in your browser:

``` text
http://localhost/KataTicket/public/
```

The homepage should appear. The application pages, stylesheets, images,
JavaScript files and JSON endpoints will use the configured
`/KataTicket/public` base path.

If the page does not load:

-   Confirm Apache and MySQL are running in XAMPP.
-   Confirm the project is located at `C:\xampp\htdocs\KataTicket`.
-   Confirm `base_url` is exactly `/KataTicket/public`.
-   Confirm the database name and credentials in `config/config.php`.
-   Check the Apache and PHP error logs for the actual error.

## 12. Demo accounts

The seed file inserts the following accounts for demonstration.

  Role            Username       Password
  --------------- -------------- -------------------
  Administrator   `admin`        `admin@2026`
  Administrator   `supervisor`   `supervisor@2026`
  Passenger       `alice`        `passenger@2026`
  Passenger       `bosco`        `passenger@2026`
  Passenger       `chantal`      `passenger@2026`

These are sample accounts for local academic demonstration. The database
stores password hashes rather than the plain-text passwords.

Do not use these credentials for a public or production installation.
Change or remove the sample accounts before any real deployment.

## 13. Application routes

The application uses a front-controller approach. With the XAMPP setup
above, most pages are reached through `public/index.php` using the
`route` query parameter.

For example:

``` text
http://localhost/KataTicket/public/index.php?route=login
```

The homepage is available directly at:

``` text
http://localhost/KataTicket/public/
```

### Public pages

  Page                               Route
  ---------------------------------- ----------------------------
  Homepage and journey search form   `/`
  Search results                     `index.php?route=search`
  Routes information                 `index.php?route=routes`
  Bus agencies                       `index.php?route=agencies`
  About                              `index.php?route=about`
  Help                               `index.php?route=help`
  Frequently asked questions         `index.php?route=faq`
  Contact                            `index.php?route=contact`
  Privacy policy                     `index.php?route=privacy`
  Terms and conditions               `index.php?route=terms`

The search results route accepts `from`, `to` and `date` parameters. The
`agency` parameter is optional.

Example:

``` text
http://localhost/KataTicket/public/index.php?route=search&from=Nyabugogo+%28Kigali%29&to=Huye&date=2026-12-10
```

### Authentication routes

  Action     Route
  ---------- ----------------------------
  Register   `index.php?route=register`
  Log in     `index.php?route=login`
  Log out    `index.php?route=logout`

Logging out is submitted as a POST request protected by a CSRF token.

### Passenger booking routes

  Action                   Route
  ------------------------ ----------------------------------
  Choose a seat            `index.php?route=book`
  Create a booking         `index.php?route=book/store`
  Payment simulation       `index.php?route=pay`
  View electronic ticket   `index.php?route=ticket`
  View my bookings         `index.php?route=my-bookings`
  Cancel a booking         `index.php?route=booking/cancel`

Booking, payment, ticket and personal booking pages require a logged-in
passenger. The relevant booking ID, schedule ID and travel date are
passed as query or form parameters by the application.

### Administrator routes

  ------------------------------------------------------------------------
  Action                    Route
  ------------------------- ----------------------------------------------
  Dashboard                 `index.php?route=admin`

  Manage routes             `index.php?route=admin/routes`

  Add a route               `index.php?route=admin/routes/create`

  Edit a route              `index.php?route=admin/routes/edit&id=ID`

  Save a route              `index.php?route=admin/routes/save`

  Delete or deactivate a    `index.php?route=admin/routes/delete`
  route                     

  Manage buses              `index.php?route=admin/buses`

  Add a bus                 `index.php?route=admin/buses/create`

  Edit a bus                `index.php?route=admin/buses/edit&id=ID`

  Save a bus                `index.php?route=admin/buses/save`

  Delete or deactivate a    `index.php?route=admin/buses/delete`
  bus                       

  Manage schedules          `index.php?route=admin/schedules`

  Add a schedule            `index.php?route=admin/schedules/create`

  Edit a schedule           `index.php?route=admin/schedules/edit&id=ID`

  Save a schedule           `index.php?route=admin/schedules/save`

  Delete or deactivate a    `index.php?route=admin/schedules/delete`
  schedule                  
  ------------------------------------------------------------------------

All administrator routes require an authenticated account with the
`admin` role. Save and delete operations use POST requests and CSRF
checks.

### JSON API routes

The homepage uses these GET endpoints to update search options without
reloading the page.

  ------------------------------------------------------------------------
  Endpoint                             Parameters        Response
  ------------------------------------ ----------------- -----------------
  `index.php?route=api/destinations`   `from`            JSON list of
                                                         destinations
                                                         reachable from
                                                         the selected
                                                         origin.

  `index.php?route=api/agencies`       `from`, `to`      JSON list of
                                                         agencies
                                                         operating the
                                                         selected route.
  ------------------------------------------------------------------------

Example requests:

``` text
http://localhost/KataTicket/public/index.php?route=api/destinations&from=Huye
```

``` text
http://localhost/KataTicket/public/index.php?route=api/agencies&from=Huye&to=Nyabugogo
```

The endpoints return JSON data. They require the relevant query
parameters and reject unsupported HTTP methods.

## 14. Security measures

The project includes several security measures required for the course.

-   **Password hashing:** New passwords are stored using PHP's
    `password_hash()` function. Login checks use `password_verify()`.
-   **Prepared statements:** Database queries use PDO prepared
    statements with emulated prepares disabled.
-   **Output escaping:** The shared `e()` helper uses
    `htmlspecialchars()` with quote escaping and UTF-8 encoding when
    displaying dynamic values.
-   **CSRF protection:** Forms that change application data include a
    CSRF token which is checked on the server.
-   **Server-side validation:** Registration, booking and administrator
    forms validate submitted data on the server. Browser-side validation
    is an additional convenience, not the only validation.
-   **Session protection:** Strict session mode is enabled. Session
    cookies use `HttpOnly` and `SameSite=Lax`, and the session ID is
    regenerated when a user logs in.
-   **Access control:** Passenger-only and administrator-only actions
    check the user's session and role.
-   **Database constraints:** Unique keys, foreign keys and check
    constraints provide additional protection for data integrity.
-   **Safe DOM updates:** Search results returned by the JSON endpoints
    are inserted into the page using DOM elements and `textContent`.

These measures are part of the academic implementation. They do not, by
themselves, constitute a full independent security audit or make the
application production-ready.

## 15. Languages

KataTicket currently provides three interface languages:

-   English (`en`)
-   French (`fr`)
-   Kinyarwanda (`rw`)

The language files are located in `src/lang/`. The selected language is
stored in the user's session.

To check that the three language files contain matching translation
keys, run this command from the project root:

``` powershell
& "C:\xampp\php\php.exe" tools/check-lang.php
```

The checker should report that all language files have the same keys.

## 16. Sample data notes

The records in `database/seed.sql` are provided to make it possible to
explore the system without entering every route, bus and schedule
manually.

Please keep the following distinctions in mind:

-   The seed file notes that selected route fares are based on the RURA
    tariff figures it references for travel from Nyabugogo (April 2026).
-   Rwamagana and Bugesera routes are inserted as inactive in the sample
    data until their fares are checked against the referenced tariff.
-   Bus agencies, vehicle registration numbers, buses and departure
    timetables are sample demonstration data, not confirmed live
    operator schedules.
-   Return schedules are generated six hours after the corresponding
    outward schedules in the seed data.
-   Sample bookings use dates relative to the date on which the seed
    file is imported.

Administrators can use the management area to add or change records
during testing.

## 17. Testing and test evidence

Testing should cover both successful actions and situations where the
application must reject an invalid request.

The following checks were completed while preparing this project
documentation:

  ---------------------------------------------------------------------
  Check                              Result
  ---------------------------------- ----------------------------------
  PHP syntax check across the 57 PHP Passed
  files in the project               

  Language-key consistency check     Passed --- all three language
  using `tools/check-lang.php`       files contain 443 matching keys

  Full browser-based booking and     Must be verified in the local
  payment flow                       environment before final
                                     submission

  Administrator CRUD operations      Must be verified in the local
                                     environment before final
                                     submission

  Responsive behaviour on desktop    Must be verified in the local
  and mobile                         environment before final
                                     submission

  Security failure cases, including  Must be verified in the local
  invalid CSRF submissions and       environment before final
  unauthorised access                submission
  ---------------------------------------------------------------------

The separate project test plan should record the test ID, feature, test
steps, expected result, actual result and pass/fail status. At least ten
test cases should be included, with both successful and unsuccessful
cases.

Suggested areas to test:

1.  Register a new passenger account.
2.  Try to register with an existing username or email.
3.  Log in with valid credentials.
4.  Try to log in with an incorrect password.
5.  Search for a valid route and travel date.
6.  Change the origin and confirm that destination options update.
7.  Change the route and confirm that agency options update.
8.  Attempt to book an already occupied seat.
9.  Complete the simulated payment for a pending booking.
10. Check that the paid booking has an electronic ticket.
11. Cancel a booking within the allowed cancellation period.
12. Attempt cancellation inside the restricted two-hour period.
13. Create, edit and delete or deactivate a route as an administrator.
14. Create, edit and delete or deactivate a bus as an administrator.
15. Create, edit and delete or deactivate a schedule as an
    administrator.
16. Try to open an administrator page using a passenger account.
17. Submit a protected form without a valid CSRF token.
18. Check the layout at desktop and mobile screen sizes.

Do not mark a test as passed until it has been performed and its actual
result has been recorded.

## 18. Current scope and limitations

KataTicket is an academic web application demonstrating the main steps
of an online bus booking process.

The current version:

-   Uses sample bus, agency and timetable information.
-   Simulates payment rather than transferring real money.
-   Does not connect to live bus operator systems.
-   Does not send real SMS or email booking confirmations.
-   Requires a local PHP and MySQL/MariaDB environment.

These limitations are intentional for the current project scope and
should be considered before using the application for real passenger
services.

------------------------------------------------------------------------

**KataTicket --- Your Ticket, Anytime, Anywhere.**

*Developed by DUSHIME Prince (224015002) as a Year 3 Web Programming
project.*
