# PHPStan infinite recursion with `Data::collect()` + `Closure` property

## Bug

Calling `Data::collect()` on a `spatie/laravel-data` Data class that has a `Closure` property causes PHPStan to enter infinite type recursion and OOM.

`Data::from()` on the same class works fine.

## Versions

- phpstan/phpstan: 2.1.x
- larastan/larastan: 3.x
- spatie/laravel-data: 4.x
- laravel/framework: 12.x

## Reproduction

```bash
composer install
vendor/bin/phpstan analyse app/Example.php --memory-limit=512M
```

PHPStan crashes with OOM in `ClosureType.php` / `TypeTraverser.php`.

## Relevant files

- `app/DataWithClosure.php` — minimal Data class with a single `Closure` property
- `app/Example.php` — `fromWorks()` passes, `collectCrashes()` causes OOM
