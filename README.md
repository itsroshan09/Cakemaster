# Cakemaster

A PHP cake storefront with a session-based cart, order records and a separate administration interface for products and categories.

## How it works

| Source | Responsibility |
| --- | --- |
| [shop.php](shop.php) | Displays the catalog. |
| [cart.php](cart.php) | Resolves product IDs from the session and presents weight, price and payment options. |
| [insert_orders.php](insert_orders.php) | Persists the user, delivery date, payment method and total in `cake_shop_orders`. |
| [admin/add_product.php](admin/add_product.php) | Provides the product creation screen. |

## Local setup

1. Use PHP with MySQLi and an isolated MySQL database named `onlinecakeshop`.
2. Review [sqlfiles/onlinecakeshop.sql](sqlfiles/onlinecakeshop.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `config.php`. Keep credentials out of commits.
4. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php).

## Walkthrough

Populate a sample category and cake, add it to the cart and change its weight. Check the revised total before submitting a test order. A saved payment method alone does not establish payment settlement.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
