# Hotel Booking Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: hotel_booking_db
Main table: bookings

## Setup
1. Place the project folder in the local web server's document root (for XAMPP, `C:\xampp\htdocs\`).
2. Import database.sql (phpMyAdmin: Import, choose the file, Go). It creates the database, the table and three sample bookings.
3. Set local credentials and the database name in config.php.
4. Open the local URL below.

## Local URL
http://localhost/hotel-booking-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Dates must be valid and check-out must be later than check-in.
