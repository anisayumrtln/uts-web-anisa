<?php
header("Content-Type: text/plain");
echo "=== SERVER DIAGNOSTIC START ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";

// 1. Check directory structure
echo "\n--- Files in current directory ---\n";
$files = scandir('.');
foreach ($files as $file) {
    if ($file === '.' || $file === '..') continue;
    $type = is_dir($file) ? 'DIR' : 'FILE';
    $size = is_file($file) ? filesize($file) : '';
    echo "[$type] $file" . ($size !== '' ? " ($size bytes)" : "") . "\n";
}

// 2. Check vendor directory
echo "\n--- Checking vendor/autoload.php ---\n";
if (is_dir('vendor')) {
    echo "vendor directory exists.\n";
    if (file_exists('vendor/autoload.php')) {
        echo "vendor/autoload.php exists. Size: " . filesize('vendor/autoload.php') . " bytes.\n";
        
        // Try including it
        try {
            require 'vendor/autoload.php';
            echo "Successfully required vendor/autoload.php!\n";
            
            // Check classes
            echo "Checking Dompdf class: " . (class_exists('Dompdf\Dompdf') ? "FOUND" : "NOT FOUND") . "\n";
            echo "Checking PhpSpreadsheet class: " . (class_exists('PhpOffice\PhpSpreadsheet\Spreadsheet') ? "FOUND" : "NOT FOUND") . "\n";
        } catch (Throwable $e) {
            echo "ERROR requiring vendor/autoload.php: " . $e->getMessage() . "\n";
        }
    } else {
        echo "vendor/autoload.php DOES NOT EXIST inside vendor!\n";
    }
} else {
    echo "vendor directory DOES NOT EXIST!\n";
}

// 3. Test generating PDF headers
echo "\n--- End of Diagnostic ---\n";
?>
