<?php
/**
 * Advanced Search with Grouping Example
 * 
 * This example demonstrates advanced search with GROUP BY functionality.
 */

require_once __DIR__ . '/../vendor/autoload.php';

echo "Advanced Search with Grouping Example\n";
echo "=====================================\n\n";

/*
use FalconSearch\AdaptiveSearch;
use FalconSearch\TemplateV3;

$pageId = 2;

// Initialize search with grouping
$search = AdaptiveSearch::getInstance($pageId);
$search->setTable('orders');
$search->setTableAs('o');
$search->setHasGrup(true);

// Advanced search configuration with grouping
$searchConfig = [
    'bolum' => 3,
    'has_grup' => true, // Enable grouping
    
    // Date field with grouping
    [
        'type' => 'text',
        'variables' => [
            'field' => 'created_at',
            'label' => 'Order Date',
            'field_postfix' => [
                'gxun' => 'Gün Gün',  // Daily
                'axy' => 'Ay Ay',      // Monthly
                'yxil' => 'Yıl Yıl'    // Yearly
            ]
        ]
    ],
    
    // Status with grouping
    [
        'type' => 'select',
        'variables' => [
            'field' => 'status',
            'label' => 'Order Status',
            'secenekler' => [
                'pending' => 'Pending',
                'completed' => 'Completed',
                'cancelled' => 'Cancelled'
            ]
        ],
        'make_group' => true
    ],
    
    // Customer field
    [
        'type' => 'text',
        'variables' => [
            'field' => 'customer_name',
            'label' => 'Customer'
        ]
    ]
];

// Generate form
$searchForm = TemplateV3::extract($searchConfig, $pageId);

// Get WHERE and GROUP BY clauses
$whereClause = $search->ara();
$groupByClause = $search->grup();

// Build query with aggregation
$sql = "SELECT 
    COUNT(*) AS total_orders,
    SUM(amount) AS total_amount,
    o.status,
    DATE(FROM_UNIXTIME(o.created_at)) AS order_date
FROM orders o 
{$whereClause}
{$groupByClause}
ORDER BY order_date DESC";

echo $searchForm;
echo "\n<!-- Generated SQL:\n{$sql}\n-->\n";
*/

echo "This example demonstrates:\n";
echo "- Date-based grouping (daily, monthly, yearly)\n";
echo "- Field grouping with COUNT aggregation\n";
echo "- Combined WHERE and GROUP BY clauses\n";
echo "\nRefer to README.md for complete setup.\n";
