<?php
header("Content-Type: text/plain");
echo "=== DIAGNOSTIC REPORT ===\n";
echo "Current Directory: " . getcwd() . "\n";
echo "PHP Version: " . phpversion() . "\n\n";

echo "--- Directory contents of root ---\n";
$files = scandir('.');
if ($files !== false) {
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $is_dir = is_dir($file);
        $size = $is_dir ? "DIR" : filesize($file) . " bytes";
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        echo sprintf("%-30s | %-12s | Perms: %s\n", $file, $size, $perms);
    }
} else {
    echo "Failed to scan directory.\n";
}

echo "\n--- Checking style.css specifically ---\n";
if (file_exists('style.css')) {
    echo "style.css exists!\n";
    echo "Size: " . filesize('style.css') . " bytes\n";
    echo "Permissions: " . substr(sprintf('%o', fileperms('style.css')), -4) . "\n";
    echo "First 100 bytes: " . substr(file_get_contents('style.css'), 0, 100) . "\n";
} else {
    echo "style.css does NOT exist in the root folder.\n";
}

echo "\n--- Checking layouts folder ---\n";
if (is_dir('layouts')) {
    echo "layouts folder exists!\n";
    echo "Permissions: " . substr(sprintf('%o', fileperms('layouts')), -4) . "\n";
    echo "Contents:\n";
    $layoutFiles = scandir('layouts');
    foreach ($layoutFiles as $lf) {
        if ($lf === '.' || $lf === '..') continue;
        $lf_path = 'layouts/' . $lf;
        echo sprintf("  %-28s | %-12s | Perms: %s\n", $lf, filesize($lf_path) . " bytes", substr(sprintf('%o', fileperms($lf_path)), -4));
    }
} else {
    echo "layouts folder does NOT exist.\n";
}
?>
