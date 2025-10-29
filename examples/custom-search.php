<?php
/**
 * Custom Search Implementation Example
 * 
 * This example shows how to create custom search implementations.
 */

require_once __DIR__ . '/../vendor/autoload.php';

echo "Custom Search Implementation Example\n";
echo "===================================\n\n";

/*
use FalconSearch\CustomSearch\CustomSearchInterface;
use FalconSearch\AdaptiveSearch;

// Define custom search class
class ProductSearch implements CustomSearchInterface
{
    public function __construct()
    {
        // Initialize custom search
    }
    
    public static function searchArray(): array
    {
        return [
            'type' => 'select',
            'variables' => [
                'field' => 'category',
                'label' => 'Product Category',
                'secenekler' => [
                    'electronics' => 'Electronics',
                    'clothing' => 'Clothing',
                    'food' => 'Food & Beverage'
                ]
            ]
        ];
    }
    
    public static function sql(AdaptiveSearch $adaptiveSearch): string
    {
        // Custom SQL logic
        $category = $_POST['category'] ?? null;
        
        if ($category) {
            return "p.category = '" . addslashes($category) . "'";
        }
        
        return '';
    }
}

// Usage
$pageId = 3;
$search = AdaptiveSearch::getInstance($pageId);
$search->setTable('products');
$search->setTableAs('p');

// Get custom search configuration
$customConfig = ProductSearch::searchArray();

// Generate custom SQL
$customSQL = ProductSearch::sql($search);

echo "Custom search configuration created.\n";
echo "Custom SQL: {$customSQL}\n";
*/

echo "This example demonstrates:\n";
echo "- Creating custom search classes\n";
echo "- Implementing CustomSearchInterface\n";
echo "- Generating custom SQL logic\n";
echo "\nRefer to README.md for complete implementation.\n";
