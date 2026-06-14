<?php
/**
 * Temporary server diagnostic — upload to minu/public/server-check.php
 * Visit https://arcaneplcs.com/server-check.php then DELETE this file.
 */
header('Content-Type: text/plain; charset=utf-8');

$root = dirname(__DIR__);

echo "=== Arcane server check ===\n\n";
echo 'PHP version: '.PHP_VERSION.(version_compare(PHP_VERSION, '8.2.0', '>=') ? " OK\n" : " FAIL (need 8.2+)\n");

$extensions = ['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo'];
foreach ($extensions as $ext) {
    echo "Extension {$ext}: ".(extension_loaded($ext) ? "OK\n" : "MISSING\n");
}

echo "\nPaths:\n";
echo "Project root: {$root}\n";
echo "Public root: ".__DIR__."\n";
echo "index.php exists: ".(file_exists(__DIR__.'/index.php') ? "yes\n" : "no\n");
echo "vendor/autoload.php: ".(file_exists($root.'/vendor/autoload.php') ? "yes\n" : "no — run composer install\n");
echo ".env exists: ".(file_exists($root.'/.env') ? "yes\n" : "no — upload .env\n");

$appKeyOk = false;
if (file_exists($root.'/.env')) {
    $env = file_get_contents($root.'/.env');
    $appKeyOk = (bool) preg_match('/^APP_KEY=base64:.+/m', $env);
    echo 'APP_KEY set: '.($appKeyOk ? "yes\n" : "no — run: php artisan key:generate --force\n");
}

foreach (['storage', 'storage/logs', 'storage/framework', 'bootstrap/cache'] as $dir) {
    $path = $root.'/'.$dir;
    $writable = is_dir($path) && is_writable($path);
    echo "{$dir} writable: ".($writable ? "yes\n" : "no — chmod 775 {$dir}\n");
}

if (file_exists($root.'/storage/logs/laravel.log')) {
    echo "\nLast 15 lines of laravel.log:\n";
    echo str_repeat('-', 40)."\n";
    $lines = file($root.'/storage/logs/laravel.log', FILE_IGNORE_NEW_LINES);
    echo implode("\n", array_slice($lines ?: [], -15))."\n";
} else {
    echo "\nNo laravel.log yet (app may fail before logging).\n";
}

if (! $appKeyOk) {
    echo "\n>>> Most likely fix: cd {$root} && php artisan key:generate --force\n";
}

echo "\nDelete this file after fixing.\n";
