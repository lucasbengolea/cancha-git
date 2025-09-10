<?php
namespace App\Config;


class Env {
public static function get(string $key, $default = null) {
static $loaded = false;
if (!$loaded) {
$envPath = dirname(__DIR__, 2) . '/.env';
if (file_exists($envPath)) {
foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
if (str_starts_with(trim($line), '#')) continue;
[$k, $v] = array_pad(explode('=', $line, 2), 2, '');
$_ENV[trim($k)] = trim(trim($v), "\"'");
}
}
$loaded = true;
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'America/Argentina/Buenos_Aires');
}
return $_ENV[$key] ?? $default;
}
}