<?php
/**
 * Test script for error handling functionality
 */

echo "Testing error handling functionality...\n";

// Include bootstrap
require_once 'index.php';

// Check if exception classes exist
$exceptionClasses = [
    'src/Application/Shared/Exception/AppDomainException.php',
    'src/Application/Shared/Exception/ValidationException.php',
    'src/Application/Shared/Exception/ServiceException.php'
];

foreach ($exceptionClasses as $class) {
    if (file_exists($class)) {
        echo "✓ Exception file exists: $class\n";
        require_once $class;
    } else {
        echo "✗ Exception file missing: $class\n";
    }
}

// Check if classes exist
$classes = ['AppDomainException', 'ValidationException', 'ServiceException'];
foreach ($classes as $class) {
    if (class_exists($class)) {
        echo "✓ Exception class exists: $class\n";
    } else {
        echo "✗ Exception class missing: $class\n";
    }
}

// Test error controller
if (file_exists('controllers/errorController.php')) {
    echo "✓ Error controller exists\n";
} else {
    echo "✗ Error controller missing\n";
}

echo "Error handling test completed.\n";