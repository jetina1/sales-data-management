<?php
/**
 * ONE-TIME web setup (no SSH required)
 *
 * 1. Upload this file to: public_html/setup-once.php (or minu/public/setup-once.php)
 * 2. Upload deploy/.env.arcaneplcs.upload as minu/.env
 * 3. Delete bootstrap/cache/config.php and routes-v7.php (File Manager)
 * 4. Visit: https://arcaneplcs.com/setup-once.php?token=ArcaneSetup2026
 * 5. DELETE this file immediately after success
 */
declare(strict_types=1);

const SETUP_TOKEN = 'ArcaneSetup2026';

header('Content-Type: text/plain; charset=utf-8');

if (($_GET['token'] ?? '') !== SETUP_TOKEN) {
    http_response_code(403);
    exit("Forbidden. Use: setup-once.php?token=".SETUP_TOKEN."\n");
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

step('=== Arcane one-time setup ===');
step('Laravel root: '.$root);
step('PHP: '.PHP_VERSION);

if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    step('FAIL: PHP 8.2+ required. Change PHP version in DirectAdmin -> PHP Settings.');
    exit(1);
}

$required = ['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'json', 'bcmath', 'fileinfo'];
foreach ($required as $ext) {
    if (! extension_loaded($ext)) {
        step("FAIL: Missing PHP extension: {$ext}");
        exit(1);
    }
}

if (! is_file($root.'/.env')) {
    step('FAIL: .env not found. Upload deploy/.env.arcaneplcs.upload to minu/.env');
    exit(1);
}

$env = file_get_contents($root.'/.env') ?: '';
if (! preg_match('/^APP_KEY=base64:.+/m', $env)) {
    step('FAIL: APP_KEY missing in .env. Re-upload deploy/.env.arcaneplcs.upload');
    exit(1);
}

if (! is_file($root.'/vendor/autoload.php')) {
    step('FAIL: vendor/ missing. Re-upload the full minu folder from the deployment package.');
    exit(1);
}

foreach (['config.php', 'routes-v7.php'] as $cached) {
    $path = $root.'/bootstrap/cache/'.$cached;
    if (is_file($path) && @unlink($path)) {
        step("Deleted bootstrap/cache/{$cached}");
    }
}

foreach (['storage', 'storage/logs', 'storage/framework', 'storage/framework/cache', 'storage/framework/sessions', 'storage/framework/views', 'bootstrap/cache'] as $dir) {
    $path = $root.'/'.$dir;
    if (! is_dir($path)) {
        @mkdir($path, 0775, true);
        step("Created {$dir}");
    }
    @chmod($path, 0775);
}

step('Bootstrapping Laravel...');

try {
    require $root.'/vendor/autoload.php';
    $app = require_once $root.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    Illuminate\Support\Facades\Artisan::call('config:clear');
    step(trim(Illuminate\Support\Facades\Artisan::output()) ?: 'Config cache cleared');

    Illuminate\Support\Facades\Artisan::call('route:clear');
    step('Route cache cleared');

    Illuminate\Support\Facades\Artisan::call('view:clear');
    step('View cache cleared');

    Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    step('Migrations:');
    step(trim(Illuminate\Support\Facades\Artisan::output()) ?: 'done');

    Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\ProductionSeeder', '--force' => true]);
    step('Production seed (EYERUSALEMTA admin + lookups):');
    step(trim(Illuminate\Support\Facades\Artisan::output()) ?: 'done');

    Illuminate\Support\Facades\Artisan::call('storage:link');
    step('Storage link created (or already exists)');

    $publicStorage = dirname(__DIR__).'/storage';
    $target = $root.'/storage/app/public';
    if (is_dir($target) && ! file_exists($publicStorage)) {
        if (@symlink($target, $publicStorage)) {
            step('Linked public_html/storage -> minu/storage/app/public');
        }
    }

    step('');
    step('SUCCESS');
    step('Test: https://arcaneplcs.com/up');
    step('Login: https://arcaneplcs.com/login');
    step('  Username: EYERUSALEMTA');
    step('  Password: Ee192168.');
    step('');
    step('>>> DELETE setup-once.php NOW <<<');
} catch (Throwable $e) {
    step('');
    step('ERROR: '.$e->getMessage());
    step('File: '.$e->getFile().':'.$e->getLine());
    step('');
    step('Check .env database settings match DirectAdmin MySQL.');
    exit(1);
}
