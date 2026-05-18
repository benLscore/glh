# Greenfield Local Hub

This project is what I worked on for my 2026 Occupational Specialism assessment, in year 2 of my T Level in Digital Production, Design and Development (now called Digital Software Development). The scenario was to create a digital solution for Greenfield Local Hub, a cooperative of local farmers and food producers, that would allow customers to place orders for collection or delivery using an online shop. It should also allow for producers to view orders made for their products, and allow them to update details about products and change product stock levels.

There are three types of accounts: Customer, Producer, and Admin. All accounts created using the registration feature will be customer accounts; producer and admin accounts are hardcoded into the database. Customers can place orders, view their order history, cancel orders that are in progress, reset their password / delete their account, and earn loyalty points to apply discounts to orders. Producers can view individual items bought as part of orders, set order items as cancelled / completed, and update details about products. Admins can view every order / order item, can edit the status of each that is currently in progress, and can view KPIs relating to the project, e.g. how many orders have been placed, how much money has been made, etc.

We were given 30 hours to create this project out of the 67 hours given for the entire exam, which includes design and gathering feedback.

## Setup (using XAMPP)

1. Start Apache and MySQL
2. Copy the project folder into htdocs (by default this is in C:/xampp/htdocs)
3. Open phpMyAdmin
4. Create a new database named "glh"
5. Click "Import", and import the file named "glh.sql"
6. Navigate to the project using Apache (e.g. http://localhost/glh)

## Tools used

- HTML
- CSS
- JavaScript
- PHP
- SQL
- XAMPP

## Configuration

The database connection script is located in "dbcon.php".

## Features

- Placeholder information about producers, their methods, and the benefits of buying locally
- Registration / login system
- An online shop with transparent pricing and availability for each product
- Ordering system
- Order summary
- Customer dashboard, where customers can view their order history, manage their account and view their loyalty points
- Loyalty scheme that rewards users with points after an item order is completed, that can be spent at checkout to recieve a discount
- Producer dashboard, where producers can view their order history and update a product's name, price and stock level
- Cancel order feature
- Cancel / complete order item feature
- Accessibility features in the form of changable font sizes / page themes, stored using local storage cookies


## Account credentials

Three producer accounts are provided, each using the emails:

- redfarm@example.com
- bluefarm@example.com
- greenfarm@example.com

There is also an admin account, using the email "admin@example.com".

The password for all of these accounts is "password".

## Future improvements

- Reformat how orders are displayed; instead of a simple table, a more compacted format should be implemented, that displays more information about each order item
- Change the data type of some database values (e.g. "AccountType" which is a string can only be equal to one of three values) to a data type more suitable for only three possibilities, e.g. an enum
- Instead of having "ProducerName" stored in order_items, remove it and link the two instances of "ProducerName" in accounts and products together in the database
- Improve UI/UX allround for better usability
- Implement more back-end validation (only front-end validation for forms has been implemented)
