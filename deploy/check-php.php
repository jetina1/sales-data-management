<?php
/**
 * Upload to public_html/check-php.php — visit once, then DELETE.
 */
header('Content-Type: text/plain; charset=utf-8');

echo "PHP: ".PHP_VERSION."\n\n";

echo "Loaded extensions:\n";
echo implode(', ', get_loaded_extensions())."\n\n";

echo "PDO drivers: ";
if (class_exists('PDO')) {
    echo implode(', ', PDO::getAvailableDrivers())."\n";
} else {
    echo "PDO not available\n";
}

echo "\nMySQL options:\n";
echo '  pdo_mysql: '.(extension_loaded('pdo_mysql') ? "YES\n" : "NO\n");
echo '  mysqli:    '.(extension_loaded('mysqli') ? "YES\n" : "NO\n");
echo '  pdo_sqlite:'.(extension_loaded('pdo_sqlite') ? "YES\n" : "NO\n");

echo "\nIf pdo_mysql=NO and pdo_sqlite=YES -> you can use SQLite (see deploy/SQLITE-FALLBACK.txt)\n";
echo "If both NO -> contact Yegara Host to enable pdo_mysql\n";
