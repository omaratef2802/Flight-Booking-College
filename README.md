# Flight Booking System

A college project built only with **HTML, CSS, PHP Native, MySQL, MySQLi Procedural and XAMPP**. No JavaScript, framework, PDO or API frontend.

## Run locally
1. Put this folder inside XAMPP **htdocs**.
2. Start Apache and MySQL.
3. Open phpMyAdmin and import **database/flight_booking.sql**.
4. Check the MySQL username/password in **config/db.php**.
5. Open **http://localhost/Flight-Booking-College/** (change the folder name in the URL if needed).

## Demo admin
- Email: **admin@flightbooking.com**
- Password: **Admin@123**

## Features
- Customer registration, login and logout.
- Flight search by airports, travel date and passenger count.
- Flight details and available seats.
- Booking creation and seat reservation.
- Demo payment simulation (Card, Bank Transfer or Wallet; success or failure).
- Booking history and confirmed ticket page.
- Admin dashboard, flight management, airport and airline directories, and booking overview.
- Sample airports, airlines and flights.

All forms submit through standard HTML forms and PHP requests. The database is accessed with procedural MySQLi and prepared statements. Demo payment does not process real money.