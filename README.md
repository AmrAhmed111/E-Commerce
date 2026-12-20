# E-Commerce: a PHP storefront with an admin panel

An online shop written in plain PHP and MySQL, without a framework: product catalogue, cart, checkout, accounts, reviews and messages on the storefront, and a separate admin area for products, admins and messages.

## Features

**Storefront**
- Product listing and product detail pages
- Cart with add, update quantity and remove (`carts` table keyed by user and product)
- Checkout page
- Sign up, login, logout, forgotten password
- Product reviews and a contact form that stores messages
- AJAX calls for the cart, reviews and messages instead of full page reloads

**Admin**
- Dashboard, product management (add, edit, delete), admin accounts, customer messages
- Login check on every admin page

## Stack

| Layer | Choice |
| --- | --- |
| Language | PHP 8 |
| Database | MySQL, accessed with `mysqli` |
| Front-end | HTML, CSS, JavaScript, jQuery and AJAX |
| Storefront theme | Boutique (Bootstrap Temple) |
| Admin theme | Frest admin template |

The two themes are third party templates; the PHP application code (cart, checkout, admin wiring, database access) is the project's own.

## Project structure

```
index.php, shop.php, detail.php     # catalogue and product pages
cart.php, checkout.php              # cart and checkout
login.php, signup.php, forgotPass.php
contact.php
functions/                          # SignUp, loginUser, logoutUser, addToCart, sendMessage, submitRating
includes/navbar.php
admin/                              # admin panel: index.php, products.php, admins.php, message.php
  functions/                        # connect, loginCheck, adminAdd, adminEdit, adminDelete
  includes/                         # sidebar, topbar, footer
css/, js/, img/, icons/, vendor/    # theme assets
```

## Getting started

You need PHP 8 with the `mysqli` extension and MySQL (XAMPP, Laragon or MAMP all work).

1. Put the project in your web root (`htdocs` or `www`).
2. Create a database, for example `ecommerce`.
3. Set the credentials in `admin/functions/connect.php`.
4. Import the schema. **The schema is not in the repo yet** (see Notes), so create the tables the code expects: `products`, `carts`, `reviews`, `users`, `admins`, `messages`.
5. Open `http://localhost/E-Commerce/`.

There is no build step. The themes ship compiled CSS and JS in `css/` and `js/`.

## Notes

- **No schema dump.** A fresh clone cannot run until the tables exist. Exporting the working database to `database/schema.sql` and adding the import step above is the first thing to fix.
- **Queries are built by string interpolation.** The next step is prepared statements with bound parameters for every query that takes user input.
- The admin area uses the Frest template, the storefront uses Boutique. Both are credited in `credits.txt` and `readme.txt`.

## Next steps

- Add the schema dump and a small installer.
- Move to PDO with prepared statements.
- Harden the admin login (password hashing, CSRF tokens).
