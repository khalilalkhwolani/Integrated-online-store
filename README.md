# Laravel storefront prototype

Explore how a shop built with Laravel 12 and Blade connects a product listing to product details, cart and checkout pages. A second set of views covers product and user administration.

The [shop controller](app/Http/Controllers/ShopController.php) supplies example products. Use the project to study the page flow. The checkout page alone does not demonstrate order processing or payment capture.

## Browse the project

| Route | What opens |
| --- | --- |
| `/` or `/shops` | Storefront with sample product cards |
| `/shops/shop` and `/shops/detail` | Catalog and product detail templates |
| `/shops/cart` and `/shops/checkout` | Cart and checkout views |
| `/admin` and `/admin/add_product` | Administration and product entry screens |

Follow the [route definitions](routes/web.php) to the [product controller](app/Http/Controllers/ProductController.php) and [Blade views](resources/views).

## Local preview

Use PHP 8.2 or later, Composer, Node.js and npm. In a new checkout, run the following from the project root. On Windows PowerShell use `Copy-Item .env.example .env` for the copy step.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
```

For a file-backed development preview, set `SESSION_DRIVER=file` and `CACHE_STORE=file` in the local `.env`. Then run `php artisan serve` and open [the storefront](http://127.0.0.1:8000/shops).

## Database setup caveat

Two migrations create the same `products` table, one dated [May 8](database/migrations/2025_05_08_180246_create_products_table.php) and one dated [May 10](database/migrations/2025_05_10_195216_create_products_table.php). A fresh migration can stop at the second definition. Review the intended schema in an isolated database before testing writes. Keep this prototype local and use sample data.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
