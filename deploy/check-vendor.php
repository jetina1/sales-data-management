<?php
/**
 * Upload to public_html/check-vendor.php — visit once, then DELETE.
 */
header('Content-Type: text/plain; charset=utf-8');

$root = is_dir(dirname(__DIR__).'/minu/vendor') ? dirname(__DIR__).'/minu' : dirname(__DIR__);

echo "Checking: {$root}/vendor\n\n";

$required = [
    'vendor/autoload.php',
    'vendor/composer/platform_check.php',
    'vendor/composer/autoload_real.php',
    'vendor/laravel/framework/src/Illuminate/Foundation/Application.php',
];

$ok = true;
foreach ($required as $file) {
    $path = $root.'/'.$file;
    $exists = is_file($path);
    echo ($exists ? 'OK  ' : 'MISS')."  {$file}\n";
    if (! $exists) {
        $ok = false;
    }
}

echo "\n";
if ($ok) {
    echo "vendor/ looks complete. Run setup-sqlite.php again.\n";
} else {
    echo "vendor/ is INCOMPLETE. Upload deploy/vendor-only.tar.gz to minu/ and extract.\n";
}
