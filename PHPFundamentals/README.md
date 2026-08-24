# PHP Fundamentals

Two standalone PHP coursework scripts, each demonstrating a different set of core language and OOP concepts.

## `ecommerce.php`

Procedural PHP: reusable functions (order totals with tax, discount calculation, name/description formatting), array manipulation (deduplication, sorting, merging supplier inventories), and string manipulation (sanitizing input, keyword search, review formatting).

## `Car_Dealership.php`

Object-oriented PHP: a `Vehicle` base class extended by `Car`, `Truck`, and `Motorcycle`, each adding one class-specific attribute. Covers inheritance, method overriding with `parent::`, a static property shared across all subclasses, and polymorphism (`compareTo()` runs correctly no matter which two vehicle types are compared). Includes an HTML form, with JS for conditional fields, that builds new vehicle objects from POST data.

## Running it

`ecommerce.php` just echoes to stdout, so it can be run directly on the CLI:

```
php ecommerce.php
```

`Car_Dealership.php` renders an HTML form and needs a PHP server:

```
php -S localhost:8000
```

then open `http://localhost:8000/Car_Dealership.php`.

## Status

Coursework exercises.
