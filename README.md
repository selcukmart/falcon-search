# FalconSearch

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D8.1-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Packagist](https://img.shields.io/badge/Packagist-selcukmart%2Ffalcon--search-orange.svg)](https://packagist.org/packages/selcukmart/falcon-search)

A powerful and flexible PHP library for building advanced search forms with adaptive filtering, grouping, and session management.

## Features

- 🔍 **Advanced Search Capabilities** - Build complex search forms with multiple field types
- 🎯 **Adaptive Filtering** - Dynamic SQL generation based on user input
- 📊 **Grouping & Aggregation** - Support for GROUP BY operations with optimized queries
- 💾 **Session Management** - Persistent search state across requests
- 🚀 **Performance Optimized** - Automatic index creation and query optimization
- 🔒 **Type Safe** - PHP 8.1+ with strict typing
- 🎨 **Flexible Templates** - Customizable HTML output
- 📅 **Date Optimization** - Automatic date field optimization with materialized columns

## Requirements

- PHP >= 8.1
- ext-mbstring
- ext-pdo

## Installation

Install via Composer:

```bash
composer require selcukmart/falcon-search
```

## Quick Start

```php
<?php
require_once 'vendor/autoload.php';

use FalconSearch\AdaptiveSearch;
use FalconSearch\TemplateV3;

// Initialize search instance
$search = AdaptiveSearch::getInstance($pageId);

// Configure search
$search->setTable('users');
$search->setTableAs('u');

// Build search array
$searchConfig = [
    'bolum' => 4, // Number of columns
    'has_grup' => true, // Enable grouping
    [
        'type' => 'text',
        'variables' => [
            'field' => 'name',
            'label' => 'Name'
        ]
    ],
    [
        'type' => 'select',
        'variables' => [
            'field' => 'status',
            'label' => 'Status',
            'secenekler' => [
                '1' => 'Active',
                '0' => 'Inactive'
            ]
        ]
    ]
];

// Generate search form
$searchForm = TemplateV3::extract($searchConfig, $pageId);

// Get SQL WHERE clause
$whereClause = $search->ara();

// Use in your query
$sql = "SELECT * FROM users u {$whereClause}";
```

## Configuration

### Search Field Types

#### Text Input
```php
[
    'type' => 'text',
    'variables' => [
        'field' => 'username',
        'label' => 'Username'
    ]
]
```

#### Select Dropdown
```php
[
    'type' => 'select',
    'variables' => [
        'field' => 'role',
        'label' => 'Role',
        'secenekler' => [
            'admin' => 'Administrator',
            'user' => 'User'
        ]
    ]
]
```

#### Date Range
```php
[
    'type' => 'text',
    'variables' => [
        'field' => 'created_at',
        'label' => 'Created Date',
        'islem' => 'aralik_yakalama'
    ]
]
```

### Grouping

Enable grouping to generate GROUP BY clauses:

```php
$search->setHasGrup(true);
$groupByClause = $search->grup();
```

### Session Management

Search state is automatically persisted in sessions:

```php
// Check if search is active
if ($search->has_search()) {
    // Search is active
}

// Reset search
if (isset($_POST['IE_ARAMA_RESET'])) {
    // Search will be reset automatically
}
```

## Advanced Features

### Date Optimization

The library automatically optimizes date-based GROUP BY operations using materialized columns:

```php
use FalconSearch\AdaptiveSearch\DateGroupOptimizer;

// Automatically creates optimized date columns
$groupBy = DateGroupOptimizer::ensureAndGetGroupBy(
    'created_at',  // Field name
    'DATE',        // Function: DATE, MONTH, or YEAR
    'users'        // Table alias
);
```

### Custom Search Implementations

Implement the `CustomSearchInterface` for custom search logic:

```php
use FalconSearch\CustomSearch\CustomSearchInterface;
use FalconSearch\AdaptiveSearch;

class MyCustomSearch implements CustomSearchInterface
{
    public function __construct() {}
    
    public static function searchArray(): array
    {
        return [
            // Your search configuration
        ];
    }
    
    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        // Return custom SQL
        return "custom_field = 'value'";
    }
}
```

## Examples

See the `examples/` directory for complete usage examples:

- `examples/basic-search.php` - Basic search implementation
- `examples/advanced-search.php` - Advanced search with grouping
- `examples/custom-search.php` - Custom search implementation

## Testing

Run the test suite:

```bash
composer test
```

Run tests with coverage:

```bash
composer test:coverage
```

## Code Quality

Run static analysis:

```bash
composer phpstan
```

Check code style:

```bash
composer cs:check
```

Fix code style:

```bash
composer cs:fix
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This library is open-sourced software licensed under the [MIT license](LICENSE).

## Author

**Selçuk Mart**
- Email: admin@hostingdevi.com
- GitHub: [@selcukmart](https://github.com/selcukmart)

## Support

- [Issues](https://github.com/selcukmart/FalconSearch/issues)
- [Documentation](https://github.com/selcukmart/FalconSearch)

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for details on updates and changes.
