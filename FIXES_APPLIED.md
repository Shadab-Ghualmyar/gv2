# Grocery MIS – Update Notes

This update preserves the existing Laravel 12, Bootstrap 5, jQuery, Yajra, and English/Dari/Pashto setup. No database migration was added; borrowed-product returns use the existing `borrow_details.returned_quantity` field.

## Changes made

### Modal and AJAX behavior
- Added a shared Bootstrap modal for Create, Edit, and Details links across Products, Customers, Purchases, Sales, Borrowed Products, Expenses, Payments, and Users.
- The current page stays in place while the requested Laravel page is loaded inside the modal. The modal hides the nested page navigation and displays its form/content only.
- Forms inside the modal submit through AJAX and return JSON validation/success responses. Successful saves close the modal and refresh the current listing; they do not navigate the main page to a create/update route.
- Cancel links close the modal instead of navigating the iframe to an index page.
- The Supplier screen keeps its existing AJAX modal and search workflow.
- Added an AJAX Bootstrap modal for adding opening capital.
- Added one shared AJAX delete confirmation for the other modules. Supplier deletion continues to use its existing custom AJAX handler, avoiding duplicate confirmations.

### Stock and transaction integrity
- Editing a purchase now checks the total original quantity per product before reversing stock. It blocks edits if the original stock has already been consumed, preventing negative stock from purchase edits.
- Purchase edits now record stock-reversal movements and correctly create or update the related capital transaction.
- Editing a sale records stock-restoration movements.
- Sale discounts cannot exceed the sale subtotal, and the initial payment cannot exceed the sale total.
- Additional received payments linked to a sale cannot exceed its outstanding balance. A sale's paid total is recalculated from its linked received payment records.
- The paid amount on an existing sale is read-only in the sale edit form; additional payments should be recorded through Payments.
- Product unit names and conversion factors cannot be changed after the product has stock or transaction history, protecting historical quantity conversions.
- Customer deletion is blocked when sales, payments, or borrowing history exists. Supplier deletion is blocked when purchase history exists.
- Added partial/full borrowed-product returns. Returned quantities are checked against the remaining borrowed quantity, stock is restored, stock movements are recorded, and the borrow balance is reduced. A return that would make the customer overpaid is blocked because this project does not yet have a refund workflow.
- Borrow payment status now correctly treats a zero-balance borrow as paid.

### Cleanup and language support
- Removed duplicated repeated sections from `resources/views/suppliers/index.blade.php` while retaining its first complete AJAX implementation.
- Added the new UI and validation messages to `lang/en.json`, `lang/dr.json`, and `lang/ps.json`.

## Setup

1. Copy `.env.example` to `.env`.
2. Configure the database credentials in `.env`.
3. Run `php artisan key:generate`.
4. Run `php artisan migrate --seed` for a new database, or keep your existing database and take a backup before deployment.
5. Run `php artisan serve`.

The archive intentionally does not include the original `.env`, Git metadata, or runtime log files. This avoids distributing private credentials and repository internals. The existing `vendor` directory is included as in the supplied project.

## Verification performed

- PHP syntax check: passed for application, route, and migration PHP files.
- Blade compile check: passed for all 29 Blade templates.
- Language JSON validation: passed for English, Dari, and Pashto files.
- Laravel route registration: passed; the borrowed-product return route is registered.
- JavaScript syntax check: passed for the new shared modal/AJAX script section.

## Environment limitation

The automated PHPUnit suite could not run in this execution environment because PHP is missing the `dom`, `mbstring`, and `xmlwriter` extensions (and the standard PHP test command stops on those missing extensions). The project should be runtime-tested on the target Laragon/PHP installation with its database configured before production use.


### Product unit lookup tables (2026-12-17)
- Replaced the `products.purchase_unit` and `products.selling_unit` text columns with foreign keys: `purchase_unit_id` and `selling_unit_id`.
- Added independent `purchase_units` and `selling_units` lookup tables. The migration copies existing product unit names into the correct lookup table and reconnects existing products, preserving their current unit values.
- Added common starter units for fresh installations.
- Product create/edit now loads both dropdowns from their respective tables.
- Added a `+` button beside each dropdown. It opens a Bootstrap modal, saves a new unit through AJAX, and immediately selects the newly created unit without leaving the product form.
- Kept the existing product transaction logic working through Product model accessors that return the related unit names. Purchase, sale, borrow, stock, and product display screens continue to read the unit names.
- Added validation to prevent duplicate unit names within each lookup table.


### Purchase and selling unit integrity follow-up (2026-12-22)
- Kept the existing separate `purchase_units` and `selling_units` tables and the product foreign keys; the product form layout and quick-add modals remain unchanged.
- Added `sale_details.unit_type` with a safe default and a migration that identifies legacy purchase-unit rows where the product's purchase and selling unit IDs differ. Older rows where both unit names are the same remain marked as selling because the previous schema did not record enough information to distinguish them.
- Sale creation and editing now save the selected unit type explicitly. Editing a sale no longer guesses the selected unit from matching unit-name text.
- Product creation and its opening-stock movement now run in one database transaction. Products with stock-movement history can no longer be deleted or have their unit conversion definitions changed.
- Purchase and selling unit names are trimmed before validation when added through the existing quick-add dialogs.

### Deployment note
Run `php artisan migrate` after taking a database backup. Do not use `migrate:fresh` on the client's database; it deletes existing data. Run `composer install` if the project does not have a complete `vendor` directory.
