# Cakemaster

A PHP cake storefront with a session-based cart, order records and a separate administration interface for products and categories.

**PHP · MySQL · MySQLi**

## Why I built this

A shopping cart changes while a customer browses, but an order needs to remain available after the session ends. I used a cake shop to explore that boundary and to see how weight, quantity and product price affect a customer’s total.

## How it works

| Source | Responsibility |
| --- | --- |
| [shop.php](shop.php) | Displays the catalog. |
| [cart.php](cart.php) | Resolves product IDs from the session and presents weight, price and payment options. |
| [insert_orders.php](insert_orders.php) | Persists the user, delivery date, payment method and total in `cake_shop_orders`. |
| [admin/add_product.php](admin/add_product.php) | Provides the product creation screen. |

## Design decisions and trade-offs

The browser uses quantity × price × weight to calculate a line total. The PHP cart reads product IDs from the session and resolves the corresponding catalog records. At checkout, `insert_orders.php` writes a header, obtains the generated ID with `mysqli_insert_id`, then uses that ID for the detail rows.

The order header answers who ordered and when delivery is due. Detail rows answer which products were ordered. This separation allows a single order to contain several cakes.

## Example calculation

For a base price of 400 per weight unit, a selected weight of 1.5 and a quantity of 2, the line total is `400 × 1.5 × 2 = 1200`. This is an arithmetic example for reviewing the JavaScript. Use the actual options available in the cart for a browser test.

## Local setup

### 1. Get the source

```sh
git clone https://github.com/itsroshan09/Cakemaster.git
cd Cakemaster
```

### 2. Prepare the database

1. Use PHP with MySQLi and an isolated MySQL database named `onlinecakeshop`.
2. Review [sqlfiles/onlinecakeshop.sql](sqlfiles/onlinecakeshop.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `config.php`. Keep credentials out of commits.

In a local MySQL session with database creation privileges, create a fresh schema. Save only the reviewed table and index definitions to a separate file outside the web root. Replace the example path below with that file.

```sql
CREATE DATABASE onlinecakeshop CHARACTER SET utf8mb4;
USE onlinecakeshop;
SOURCE C:/demo/schema-only.sql
SHOW TABLES;
```

Check `cake_shop_category`, `cake_shop_product`, `cake_shop_orders` and `cake_shop_orders_detail`. Create one local category with two products through a development admin account. Use a separate customer session and a fictional delivery address.

### 3. Serve the application

Run `php -m` to check that `mysqli` is enabled in the CLI runtime. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php). Stop the local server with Ctrl+C when you finish.

## Walkthrough

Populate a sample category and cake, add it to the cart and change its weight. Check the revised total before submitting a test order. A saved payment method alone does not establish payment settlement.

## What to verify

These are manual checks for a local build.

| Scenario | What to inspect |
| --- | --- |
| Two items at different weights | Recalculate the displayed total by hand and compare. |
| Remove one product | Refresh the cart and check that the session contents and total agree. |
| Submit a two-product order | Find one order header and two detail rows sharing its `orders_id`. |

## What I would improve next

Calculate the final amount from trusted catalog data on the server and save a price and weight snapshot on every line. Wrap header and detail writes in a transaction so a failed detail insert cannot leave a partial order.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
