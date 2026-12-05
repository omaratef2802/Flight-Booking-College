# SkyWay — Flight Booking System

A college flight-booking system built with **HTML, CSS, PHP Native, MySQL and procedural MySQLi**, and intended to run locally with **XAMPP**.

The frontend uses normal HTML forms and full-page PHP requests. There is no JavaScript, no PDO, no Laravel, and no separate API frontend.

## Requirements
- XAMPP with Apache, MySQL and PHP 8 or newer.
- phpMyAdmin (included with standard XAMPP).

## Installation on XAMPP
1. Copy the project folder into XAMPP's `htdocs`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open the project once, for example `http://localhost/Flights/`. The project creates a separate empty database named `flight_booking_v2`.
4. Open `http://localhost/phpmyadmin`, choose the `flight_booking_v2` database, and import `database/flight_booking.sql`.
5. Reload the project. When something is missing, open `http://localhost/Flights/system-check.php` to see which database tables are ready.

The project connects to MySQL on port **3309 only**. Make sure XAMPP MySQL is configured to use port 3309. Update the username or password in `config/db.php` only when your local setup differs.

**Important:** Importing the SQL file drops and recreates the tables inside `flight_booking_v2`, so it resets this new demo database. It does not touch the older `flight_booking` database, which this project does not use.

## Demo administrator
- Email: `admin@flightbooking.com`
- Password: `Admin@123`

Change the demo password before using this project outside your local college demonstration.

## Included features

### Customer
- Create an account, log in and log out.
- Search future flights by departure airport, destination, date and passenger count.
- View flight schedule, airline, route, fare and remaining seats.
- Enter details for each passenger.
- Enter passenger details for every traveler, reserve seats and create a booking reference.
- Complete a simulated payment using Card, Bank Transfer or Wallet.
- View booking history, cancel an unpaid booking and open the confirmed e-ticket.

### Administration
- Dashboard totals for users, flights, airports and bookings.
- Add, edit and cancel flight schedules (cancellation is blocked while bookings are active).
- Add airports and airlines.
- Review customer bookings and payment status.

### Seed data
- 16 airports, including AUH (Abu Dhabi) and FCO (Rome).
- 9 airlines, including Etihad Airways.
- Sample flights for December 2026 and January 2027.
- The sample schedule includes AUH → FCO on 25 December 2026 for testing the search example.

## Project structure
```
admin/                  Admin pages
assets/css/style.css    All project styling
config/db.php           MySQLi connection
database/               SQL schema and sample records
includes/               Shared PHP functions and layouts
index.php               Home and flight search form
flights.php             Search results
flight-details.php      Flight details
account.php             Registration and login
booking.php             Passenger information form
confirm-booking.php     Transactional booking and seat reservation
cancel-booking.php      Cancel unpaid customer bookings
payment.php             Demo payment
my-bookings.php         Customer booking history
ticket.php              Confirmed e-ticket
system-check.php        PHP/MySQL setup checker
```

## Payment and security notes
- Demo payment is a simulation only. It does not connect to a real bank or charge a real card.
- Passwords are stored with PHP's `password_hash()` and checked with `password_verify()`.
- Database writes use procedural MySQLi prepared statements.
- Forms use session CSRF tokens and output is escaped before display.
- The project is designed for local learning and demonstration, not production airline operations.
