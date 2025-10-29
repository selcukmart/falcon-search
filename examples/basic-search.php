<?php
/**
 * Basic Search Example
 * 
 * This example demonstrates basic search functionality with FalconSearch.
 * Note: This is a conceptual example. The library currently has dependencies
 * that need to be provided by your application.
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Example configuration - adapt to your needs
$pageId = 1; // Your page identifier

// Note: The following code requires database and session dependencies
// that must be provided by your application

/*
use FalconSearch\AdaptiveSearch;
use FalconSearch\TemplateV3;

// Initialize search
$search = AdaptiveSearch::getInstance($pageId);
$search->setTable('users');
$search->setTableAs('u');

// Define search configuration
$searchConfig = [
    'bolum' => 4, // Number of columns in grid
    'has_grup' => false, // Disable grouping for basic search
    
    // Text search field
    [
        'type' => 'text',
        'variables' => [
            'field' => 'name',
            'label' => 'Name'
        ]
    ],
    
    // Email search field
    [
        'type' => 'text',
        'variables' => [
            'field' => 'email',
            'label' => 'Email'
        ]
    ],
    
    // Status dropdown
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

// Generate search form HTML
$searchFormHTML = TemplateV3::extract($searchConfig, $pageId);

// Get WHERE clause for SQL
$whereClause = $search->ara();

// Build complete query
$sql = "SELECT * FROM users u {$whereClause}";

// Output
echo $searchFormHTML;
echo "\n<!-- Generated SQL: {$sql} -->\n";
*/

echo "Basic Search Example\n";
echo "====================\n\n";
echo "This example shows how to create a basic search form.\n";
echo "Please refer to README.md for dependencies and setup instructions.\n";
