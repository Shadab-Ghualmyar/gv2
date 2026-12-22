# Grocery Store Management Information System (Grocery MIS)

Laravel 12 + MySQL grocery store system. This project follows the supplied Laravel folder structure and uses the local assets already included in `public/`:

- Bootstrap 5.3.8: `public/bootstrap-5.3.8-dist/`
- jQuery 4.0.0: `public/jquery/`
- SweetAlert2: `public/sweetalert2/`



## Requirements

- PHP 8.2+
- Composer
- MySQL 8+
- XAMPP or Laragon

## Installation

1. Extract this ZIP into your web project folder.
2. Open a terminal in the project folder.
3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Copy `.env.example` to `.env` and configure your MySQL database:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grocery_mis
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Create a MySQL database named `grocery_mis` (or use your own name in `.env`).
6. Generate application key and create database tables:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

7. Start Laravel:

   ```bash
   php artisan serve --port=8002
   ```

8. Open `http://127.0.0.1:8002`.

## Initial login

- Email: `admin@grocery.local`
- Password: `password`

Change the initial password after the first login.

## Included modules

Dashboard, products, stock movements, purchases, sales/POS, customers, suppliers, borrowed products and partial returns, stock loss adjustments (lost/stolen/broken/damaged), expenses, payments, reports, user accounts and language selector (English/Dari/Pashto).

## Product unit conversion

Each product has a purchase unit, quantity contained in one purchase unit, a normal selling unit and base quantity represented by one selling unit. In a sale, the operator can choose either the normal selling unit or the purchase package unit, with a separate selling price for each. For example, one carton may contain 12 bottles. Purchase stock is increased by `purchase quantity × purchase_unit_factor`; sales and borrow records reduce stock by `selling quantity × selling_unit_factor`.

The `stock` field stores the base quantity. Purchase and sale detail records keep the transaction's historical price and selected sale unit type.

## Existing database upgrade (important)

Before delivering an update to an existing shop database, take a full database backup and run:

```bash
php artisan migrate
```

Do not run `php artisan migrate:fresh` or `php artisan db:wipe` on a database that contains client data. The unit lookup migration moves the existing product unit names into `purchase_units` and `selling_units`; the later sale-detail migration records whether each new sale line used the purchase unit or selling unit. For a brand-new database only, configure `.env` and use `php artisan migrate --seed`.

## Capital tracking

The Capital page records opening store capital. The running balance is calculated as:

`Opening capital + received customer payments - purchase totals - expenses - outgoing payments`.

Purchases and expenses are recorded as capital outflows; received payments are recorded as inflows. Sale invoices with partial payment only increase capital by the amount actually received. The Dashboard shows current capital and expenses for the current month and year. The new `capital_transactions` table is added by a normal new migration, so existing databases can be upgraded with `php artisan migrate` without refreshing or deleting data.

## Search, returns and editing

Purchase and Sales lists include invoice/customer/supplier search. Product selectors in Purchase and Sales forms can be filtered by product name or SKU/barcode. Sales calculates the invoice total and pre-fills Paid amount with that total; the user can change the paid amount before completing the sale. Purchase and Sale records can be edited from their list pages. Borrow detail pages accept a return quantity per borrowed product; only the quantity returned is added back to stock and deducted from outstanding borrowed quantity.

## Important notes

- Bootstrap, jQuery and SweetAlert are loaded from local `public` folders; no CDN is used.
- The ZIP excludes `vendor/`, `node_modules/`, `.env`, and runtime caches. Run `composer install` after extracting.
- This is a functional starter implementation. Test all business workflows with sample data before using it for live shop accounting. In particular, review how you want to handle supplier balances, customer credit, purchase returns and stock loss records before production.
"# grocery" 
