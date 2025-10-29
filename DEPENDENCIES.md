# External Dependencies Documentation

This document lists the external dependencies required by FalconSearch that are not included in this package.

## Overview

FalconSearch was originally part of a larger application and has dependencies on several external classes. To use this library in a standalone environment, you need to provide implementations for the following interfaces and classes.

## Required Dependencies

### Database Layer

#### `Veritabani\Db`
Database abstraction layer for executing queries and managing database operations.

**Required Methods:**
```php
class Db {
    public static function query(string $sql): \PDOStatement;
    public static function exec(string $sql): bool;
    public static function get_fields(string $table, bool $cache = true): array;
    public static function get_all_field_options(string $table, string $field): array;
    public static function row_count(\PDOStatement $stmt): int;
    public static function fetchOne(string $sql): ?array;
    public static function fetchAllWithParams(string $sql, array $params): array;
}
```

#### `Veritabani\Tables`
Table management and metadata.

**Required Methods:**
```php
class Tables {
    public static function getInstance(): self;
    public function getTableNameByAlias(string $alias): ?string;
}
```

### Utility Classes

#### `Arrays`
Array manipulation utilities.

**Required Methods:**
```php
class Arrays {
    public static function dizi_arama($needle, array $haystack): bool;
    public static function size_of(array $array): int;
}
```

#### `Cache3D`
Caching layer.

**Required Methods:**
```php
class Cache3D {
    public static function getInstance(): self;
    public function delete(string $key): bool;
}
```

#### `Zaman`
Date and time utilities.

**Required Methods:**
```php
class Zaman {
    public static function make_unix_time($date): int;
    public static function otele(int $timestamp, int $amount, string $unit): int;
    public static function second(): int;
    public static function set_day(int $timestamp): string;
    public static function set_day_time(int $timestamp): string;
    public static function set_ay_yil(int $timestamp): string;
    public static function set_yil(int $timestamp): string;
}
```

### Page/UI Layer

#### `Sayfa\Sayfa`
Page management.

**Required Methods:**
```php
namespace Sayfa;

class Sayfa {
    public static function getInstance(): self;
    public function getId(): int;
}
```

#### `Sayfa\Template`
Template engine.

**Required Methods:**
```php
namespace Sayfa;

class Template {
    public static function html(array $vars, string $template): string;
    public static function degistir(array $replacements, string $text): string;
}
```

#### `Sayfa\Form`
Form generation.

**Required Methods:**
```php
namespace Sayfa;

class Form {
    const SELECT = '...';
    const CHECK = '...';
    const OPTION = '...';
    const BOS_OPTION = '...';
    
    public static function set_text_type(string $type): string;
    public static function editformaction(bool $bool, array $exclude): string;
}
```

#### `Sayfa\StringOperations`
String manipulation utilities.

**Required Methods:**
```php
namespace Sayfa;

class StringOperations {
    public static function tr2en(string $text): string;
    public static function tr_karakter_kucult(string $text): string;
    public static function tr_ucfirst(string $text): string;
    public static function tr_karakter_buyut(string $text): string;
    public static function bosluk_temizle(string $text): string;
}
```

#### `Sayfa\Dom`
DOM manipulation.

**Required Methods:**
```php
namespace Sayfa;

class Dom {
    public static function base64_decode(string $encoded): callable;
}
```

#### `Sayfa\Links`
Link generation.

**Required Methods:**
```php
namespace Sayfa;

class Links {
    public static function smart_link(string $uri, array $excludeParams): string;
}
```

#### `Sayfa\PageSession`
Page session management.

**Required Methods:**
```php
namespace Sayfa;

class PageSession {
    public static function veri_kontrolu(int $type = 0, ?int $pageId = null): bool;
    public static function verisi(int $type, int $pageId): array;
    public static function insert(array $data, int $type, ?int $pageId = null): bool;
}
```

#### `Sayfa\Siralama`
Sorting/ordering.

**Required Methods:**
```php
namespace Sayfa;

class Siralama {
    public static function link(array $options): string;
}
```

#### `Sayfa\JS`
JavaScript management.

**Required Methods:**
```php
namespace Sayfa;

class JS {
    public static function register_array(array $scripts): void;
}
```

### Template Engine

#### `Smarty\AdminSmarty`
Smarty template engine wrapper.

**Required Methods:**
```php
namespace Smarty;

class AdminSmarty {
    public function fetch(string $template): string;
    public function assign(string $var, mixed $value): void;
}
```

### Application-Specific Classes

#### `insan\*` namespace
User/people management classes (used in CustomSearch examples).

- `insan\Kul`
- `insan\Kullanici`
- `insan\Ogrenciler`
- `insan\Veli\VeliV3ForManagement`

#### `App\MartCodeAdvancedSearch\MartCodeAdvancedSearchGraphData`
Graph data management (optional, used in TemplateV3).

## Helper Functions

The following global helper functions are expected:

```php
// Array size helper
function _sizeof(array $array): int;

// String trim helper  
function _trim(string $str, string $char = ' '): string;

// Numeric array check
function are_is_numeric($value): bool;

// Phone number formatter
function tel_duzenle(string $phone): string;

// Uppercase first letter (Turkish)
function tr_ucfirst(string $str): string;

// Default value helper
function defaults(array $array, array $defaults): array;
```

## Implementation Options

### Option 1: Provide All Dependencies
Implement all required classes and functions in your application.

### Option 2: Use Adapters
Create adapter classes that bridge your existing code to these interfaces.

### Option 3: Refactor (Recommended for standalone use)
We recommend refactoring the library to:
1. Remove hard dependencies
2. Use dependency injection
3. Provide interfaces for all external dependencies
4. Include reference implementations

## Migration Guide

If you're migrating this library to a standalone package, consider:

1. Extract interfaces for all external dependencies
2. Use dependency injection instead of static calls
3. Provide PSR-compliant implementations
4. Add documentation for custom implementations

## Support

For questions about implementing these dependencies, please open an issue on GitHub.
