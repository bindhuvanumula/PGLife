# PG Life - Student Accommodation Website

## Project Overview

PG Life is a responsive web application that helps students search for PG accommodation by city, view property details, shortlist suitable properties, and submit booking requests.

## Technologies

- HTML, CSS, Bootstrap, JavaScript, AJAX, and React
- PHP and MySQL
- XAMPP for local development

## Main Features

- City-based property listings with image, address, rent, gender type, and rating
- Responsive property detail pages with image gallery, amenities, descriptions, ratings, and testimonials
- Signup, login, logout, and a logged-in user Dashboard
- AJAX booking submission without a page refresh
- AJAX shortlist: users can add or remove a property with the heart icon
- React filter component for gender and maximum monthly rent, with AJAX filtering and a loading overlay

## Database Design

The database contains `users`, `cities`, `properties`, `amenities`, `properties_amenities`, `interested_users_properties`, `testimonials`, and `bookings` tables. `properties_amenities` links properties to amenities; `interested_users_properties` stores each user's shortlist.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Import `database/pglife.sql` into phpMyAdmin if a database import is required.
3. Open `http://localhost/PGLife/`.

## Future Enhancements

- Deploy the project to a PHP/MySQL hosting platform.
- Add online payment and booking cancellation.
- Add an owner/admin dashboard.
