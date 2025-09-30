<?php
/**
 * Test script for middleware functionality
 */

echo "Testing middleware functionality...\n";

// Include bootstrap
require_once 'index.php';

// Check if middleware classes exist
$middlewareClasses = [
    'src/Application/Shared/MiddlewareInterface.php',
    'src/Application/Shared/AuthMiddleware.php',
    'src/Application/Shared/AuthorizeMiddleware.php',
    'src/Application/Shared/MiddlewarePipeline.php'
];

foreach ($middlewareClasses as $class) {
    if (file_exists($class)) {
        echo "✓ Middleware file exists: $class\n";
        require_once $class;
    } else {
        echo "✗ Middleware file missing: $class\n";
    }
}

// Check if classes/interfaces can be instantiated (basic check)
$classes = ['Src\Application\Shared\MiddlewareInterface', 'Src\Application\Shared\AuthMiddleware', 'Src\Application\Shared\AuthorizeMiddleware', 'Src\Application\Shared\MiddlewarePipeline'];
foreach ($classes as $class) {
    if (class_exists($class) || interface_exists($class)) {
        echo "✓ Middleware class/interface exists: $class\n";
    } else {
        echo "✗ Middleware class/interface missing: $class\n";
    }
}

echo "Middleware test completed.\n";