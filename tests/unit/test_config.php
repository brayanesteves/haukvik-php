<?php
/**
 * Test script for configuration loading
 */

echo "Testing configuration loading...\n";

// Include bootstrap or index to load config
require_once 'index.php';

// Check if BASE_URL is defined
if (defined('BASE_URL')) {
    echo "✓ BASE_URL is defined: " . BASE_URL . "\n";
} else {
    echo "✗ BASE_URL is not defined\n";
}

// Check if other constants are defined
$constants = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'HASH_KEY'];
foreach ($constants as $const) {
    if (defined($const)) {
        echo "✓ $const is defined\n";
    } else {
        echo "✗ $const is not defined\n";
    }
}

echo "Configuration test completed.\n";