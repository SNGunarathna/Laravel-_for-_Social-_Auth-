<?php

// Final simple test to check if Google classes are accessible
echo "Testing Google classes with new approach...\n";

try {
    // Include essential Google API client files
    require_once 'vendor/google/apiclient/src/Service.php';
    require_once 'vendor/google/apiclient/src/Client.php';
    require_once 'vendor/google/apiclient-services/src/Calendar.php';
    
    echo "✅ Files included successfully\n";
    
    // Check if classes exist
    if (class_exists('Google\Client')) {
        echo "✅ Google\\Client class found\n";
    } else {
        echo "❌ Google\\Client class not found\n";
    }
    
    if (class_exists('Google\Service\Calendar')) {
        echo "✅ Google\\Service\\Calendar class found\n";
    } else {
        echo "❌ Google\\Service\\Calendar class not found\n";
    }
    
    // Try to create instances
    $client = new \Google\Client();
    echo "✅ Google\\Client instance created\n";
    
    $calendar = new \Google\Service\Calendar($client);
    echo "✅ Google\\Service\\Calendar instance created\n";
    
    echo "✅ All tests passed! The controllers should now work.\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
