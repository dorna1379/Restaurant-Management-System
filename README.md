# Restaurant Management System (RMS)

PHP + MySQL restaurant management system with Admin, Manager, and Customer roles.

## Tech Stack
- PHP
- MySQL / MariaDB

## Database: `restaurantdb`
- **users** — accounts & roles (Admin, Manager, Customer)
- **restaurants** — restaurant profiles
- **products** — menu items per restaurant
- **cart** — customer cart items
- **orders** — placed orders & status (Pending → Preparing → Shipped → Delivered)

## Setup
1. Clone the repo
2. Import `restaurantdb.sql` into phpMyAdmin
3. Update DB credentials in your config file
4. Run via local server (XAMPP/WAMP/Laragon)

## Roles
- **Admin** — full access
- **Manager** — manage own restaurant/products
- **Customer** — browse, cart, order
