<?php
/**
 * Standalone PHP test — does NOT use Laravel.
 * Upload to: minu/public/info.php
 * Visit: https://arcaneplcs.com/info.php
 * DELETE after use.
 */
header('Content-Type: text/plain; charset=utf-8');
echo "PHP works: ".PHP_VERSION."\n";
echo "Document root: ".($_SERVER['DOCUMENT_ROOT'] ?? 'unknown')."\n";
echo "Script path: ".__FILE__."\n";
