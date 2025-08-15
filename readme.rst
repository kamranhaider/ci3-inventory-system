# CodeIgniter Inventory Demo

A basic inventory CRUD module created in CodeIgniter 3.

## Features
- Product listing
- Add new product
- Bootstrap Table

## Usage
1. Download a fresh CodeIgniter 3 project.
2. Copy `application/` folder from this repo and **replace** the one in CI.
3. Create a `products` table in your database:

```sql
CREATE TABLE `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `sku` VARCHAR(50),
  `qty` INT,
  PRIMARY KEY (`id`)
);
