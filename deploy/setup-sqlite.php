<?php
/**
 * Upload to public_html/setup-sqlite.php
 * Visit: https://arcaneplcs.com/setup-sqlite.php?token=ArcaneSetup2026
 * DELETE after success.
 *
 * Use ONLY if pdo_mysql is missing but pdo_sqlite is available (check-php.php).
 */
declare(strict_types=1);

const SETUP_TOKEN = 'ArcaneSetup2026';

header('Content-Type: text/plain; charset=utf-8');

if (($_GET['token'] ?? '') !== SETUP_TOKEN) {
    http_response_code(403);
    exit("Forbidden. Use: setup-sqlite.php?token=".SETUP_TOKEN."\n");
}

function step(string $message): void
{
    echo $message."\n";
    if (function_exists('flush')) {
        flush();
    }
}

$root = is_dir(dirname(__DIR__).'/minu/vendor')
    ? dirname(__DIR__).'/minu'
    : dirname(__DIR__);

step('=== Arcane SQLite setup (no pdo_mysql) ===');
step('Laravel root: '.$root);
step('PHP: '.PHP_VERSION);

if (! extension_loaded('pdo_sqlite')) {
    step('FAIL: pdo_sqlite is also missing. You must ask Yegara Host to enable pdo_mysql.');
    exit(1);
}

$dbFile = $root.'/database/database.sqlite';
$dbDir = dirname($dbFile);

if (! is_dir($dbDir)) {
    mkdir($dbDir, 0775, true);
}

if (! is_file($dbFile)) {
    touch($dbFile);
    chmod($dbFile, 0664);
    step('Created database/database.sqlite');
}

$envPath = $root.'/.env';
if (! is_file($envPath)) {
    step('FAIL: Upload .env first');
    exit(1);
}

$env = file_get_contents($envPath);
$env = preg_replace('/^DB_CONNECTION=.*/m', 'DB_CONNECTION=sqlite', $env);
$env = preg_replace('/^DB_HOST=.*/m', '# DB_HOST=localhost', $env);
$env = preg_replace('/^DB_PORT=.*/m', '# DB_PORT=3306', $env);
$env = preg_replace('/^DB_DATABASE=.*/m', 'DB_DATABASE='.$dbFile, $env);
$env = preg_replace('/^DB_USERNAME=.*/m', '# DB_USERNAME=', $env);
$env = preg_replace('/^DB_PASSWORD=.*/m', '# DB_PASSWORD=', $env);

if (! preg_match('/^APP_KEY=base64:.+/m', $env)) {
    step('FAIL: APP_KEY missing in .env');
    exit(1);
}

file_put_contents($envPath, $env);
step('Updated .env to use SQLite');

foreach (['config.php', 'routes-v7.php'] as $cached) {
    @unlink($root.'/bootstrap/cache/'.$cached);
}

foreach (['storage', 'storage/logs', 'storage/framework', 'storage/framework/cache', 'storage/framework/sessions', 'storage/framework/views', 'bootstrap/cache', 'database'] as $dir) {
    $path = $root.'/'.$dir;
    if (! is_dir($path)) {
        @mkdir($path, 0775, true);
    }
    @chmod($path, 0775);
}

try {
    require $root.'/vendor/autoload.php';
    $app = require_once $root.'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    Illuminate\Support\Facades\Artisan::call('config:clear');
    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    step(trim(Illuminate\Support\Facades\Artisan::output()) ?: 'Migrations done');

    Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\ProductionSeeder', '--force' => true]);
    step('Seeded EYERUSALEMTA admin + lookups');

    step('');
    step('SUCCESS with SQLite');
    step('Test: https://arcaneplcs.com/up');
    step('Login: EYERUSALEMTA / Ee192168.');
    step('>>> DELETE setup-sqlite.php and check-php.php <<<');
} catch (Throwable $e) {
    step('ERROR: '.$e->getMessage());
    exit(1);
}
