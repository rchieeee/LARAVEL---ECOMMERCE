# Archiora Pets E-Commerce Database Schema & ERD

This document outlines the database schema for the Archiora Pets Laravel-based e-commerce system. It includes the table structures (based on Laravel migrations) and an Entity-Relationship Diagram (ERD) in text format.

## Tables Overview

The database consists of the following tables:

1. **users** - Stores customer/user information.
2. **admins** - Stores admin user information (separate from customers).
3. **addresses** - Stores shipping/billing addresses for users.
4. **products** - Stores product details (e.g., pet food, toys).
5. **categories** - Stores product categories (e.g., Dog Food, Cat Toys).
6. **orders** - Stores order details.
7. **order_items** - Stores individual items within an order (junction table for orders and products).
8. **payments** - Stores payment information for orders.
9. **shippings** - Stores shipping details for orders.
10. **carts** - Stores temporary cart items for users (persisted in DB).
11. **wishlists** - Stores wishlist items for users.

## Table Structures (Migration Summaries)

### 1. users
- id (primary key)
- name
- email (unique)
- email_verified_at
- password
- profile_image (nullable)
- remember_token
- timestamps

### 2. admins
- id (primary key)
- name
- email (unique)
- password
- timestamps

### 3. addresses
- id (primary key)
- user_id (foreign key to users)
- type (e.g., shipping, billing)
- full_name
- phone
- address_line_1
- address_line_2 (nullable)
- city
- state
- postal_code
- country
- is_default (boolean)
- timestamps

### 4. products
- id (primary key)
- category_id (foreign key to categories)
- name
- description (nullable)
- price (decimal)
- stock (integer)
- image (string, filename)
- brand (nullable)
- timestamps

### 5. categories
- id (primary key)
- name
- description (nullable)
- timestamps

### 6. orders
- id (primary key)
- user_id (foreign key to users)
- status (e.g., processing, completed, cancelled)
- subtotal (decimal)
- shipping (decimal)
- total (decimal)
- billing (JSON for billing details)
- payment (JSON for payment details)
- timestamps

### 7. order_items
- id (primary key)
- order_id (foreign key to orders)
- product_id (foreign key to products)
- product_name (stored for history)
- unit_price (decimal)
- quantity (integer)
- subtotal (decimal)
- timestamps

### 8. payments
- id (primary key)
- order_id (foreign key to orders)
- payment_method (e.g., gcash, card, cod)
- amount (decimal)
- status (e.g., pending, completed)
- transaction_id (nullable)
- timestamps

### 9. shippings
- id (primary key)
- order_id (foreign key to orders)
- address_id (foreign key to addresses)
- status (e.g., pending, shipped, delivered)
- tracking_number (nullable)
- shipping_cost (decimal)
- shipped_at (date, nullable)
- delivered_at (date, nullable)
- timestamps

### 10. carts
- id (primary key)
- user_id (foreign key to users)
- product_id (foreign key to products)
- quantity (integer)
- timestamps

### 11. wishlists
- id (primary key)
- user_id (foreign key to users)
- product_id (foreign key to products)
- timestamps

## Entity-Relationship Diagram (ERD)

Below is a text-based ERD showing the relationships between entities. Arrows indicate relationships (e.g., 1:N means one-to-many).

```
+----------------+       +-----------------+
|     users      |       |     admins      |
+----------------+       +-----------------+
| id (PK)        |       | id (PK)         |
| name           |       | name            |
| email          |       | email           |
| ...            |       | ...             |
+----------------+       +-----------------+
        | 1                    (Separate admin table, no direct relations shown)
        |
        | 1:N (hasMany)
        v
+----------------+       +-----------------+
|   addresses    |       |   categories    |
+----------------+       +-----------------+
| id (PK)        |       | id (PK)         |
| user_id (FK)   |       | name            |
| ...            |       | ...             |
+----------------+       +-----------------+
        ^                        |
        | 1:N (belongsTo)         | 1:N (hasMany)
        |                         v
+----------------+       +-----------------+
|    products    |<------|   categories    |
+----------------+       +-----------------+
| id (PK)        |       (belongsTo)
| category_id(FK)|
| name           |
| price          |
| stock          |
| image          |
+----------------+
        ^
        | 1:N (belongsTo)
        |
+----------------+       +-----------------+
|   order_items  |       |     orders      |
+----------------+       +-----------------+
| id (PK)        |       | id (PK)         |
| order_id (FK)  |<------| user_id (FK)    |
| product_id (FK)|       | status          |
| quantity       |       | total           |
| ...            |       | ...             |
+----------------+       +-----------------+
        |                         |
        | 1:N (belongsTo)         | 1:1 (hasOne)
        v                         v
+----------------+       +-----------------+
|   payments     |       |   shippings     |
+----------------+       +-----------------+
| id (PK)        |       | id (PK)         |
| order_id (FK)  |       | order_id (FK)   |
| payment_method |       | address_id (FK) |
| amount         |       | status          |
| status         |       | shipping_cost   |
+----------------+       +-----------------+
                                  ^
                                  | 1:N (belongsTo)
                                  |
+----------------+       +-----------------+
|     carts      |       |   wishlists     |
+----------------+       +-----------------+
| id (PK)        |       | id (PK)         |
| user_id (FK)   |       | user_id (FK)    |
| product_id (FK)|       | product_id (FK) |
| quantity       |       |                 |
+----------------+       +-----------------+
```

### Key Relationships:
- **users** 1:N **addresses** (A user can have multiple addresses)
- **users** 1:N **orders** (A user can have multiple orders)
- **users** 1:N **carts** (A user can have multiple cart items)
- **users** 1:N **wishlists** (A user can have multiple wishlist items)
- **categories** 1:N **products** (A category can have multiple products)
- **products** 1:N **order_items** (A product can be in multiple order items)
- **products** 1:N **carts** (A product can be in multiple carts)
- **products** 1:N **wishlists** (A product can be in multiple wishlists)
- **orders** 1:N **order_items** (An order can have multiple items)
- **orders** 1:1 **payments** (An order has one payment)
- **orders** 1:1 **shippings** (An order has one shipping record)
- **addresses** 1:N **shippings** (An address can be used for multiple shippings)
- **admins** - No direct relationships shown (separate auth system)

This ERD assumes standard e-commerce relationships. Foreign keys ensure referential integrity. For a visual ERD, tools like Draw.io or Lucidchart can be used with this as a base.