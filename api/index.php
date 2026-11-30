<?php

// 0. Sécurité : masquer la signature PHP (Anti-Fingerprinting)
if (!headers_sent() && function_exists('header_remove')) {
    @header_remove('X-Powered-By');
}
@ini_set('expose_php', '0');

// 0.1 Bouclier WAF ultra-rapide (Web Application Firewall) : Blocage strict des sondes et injections
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$queryString = $_SERVER['QUERY_STRING'] ?? '';

// Blocage d'accès aux fichiers cachés, configs, backups et probes de scanners malveillants
if (preg_match('#(^|/)(\.env|\.git|\.sqlite|\.sql|\.bak|\.ini|\.sh|composer\.|package\.|vendor/|node_modules/|wp-.*|xmlrpc.*)#i', $requestUri)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('404 Not Found');
}

// Blocage des tentatives d'injections SQL connues dans l'URI ou query string
$rawFullUrl = $requestUri . '?' . $queryString;
if (preg_match('#(union(\s+all)?\s+select|benchmark\s*\(|sleep\s*\(|\b(select|insert|update|delete|drop|alter|truncate)\b.{1,25}\b(from|into|table)\b|<script|javascript:|onerror\s*=)#i', $rawFullUrl)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('403 Forbidden - Bouclier de Sécurité Actif');
}

// 1. Initialiser les répertoires d'écriture requis par Laravel dans /tmp (seul dossier inscriptible sur Vercel)
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// 2. Copier la base SQLite vers /tmp si présente pour permettre la lecture/écriture
$localSqlite = __DIR__ . '/../database/database.sqlite';
$tmpSqlite = '/tmp/database.sqlite';
if (file_exists($localSqlite) && !file_exists($tmpSqlite)) {
    @copy($localSqlite, $tmpSqlite);
}

// 3. Forcer HTTPS sur Vercel
if ((isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || isset($_SERVER['VERCEL'])) {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = 443;
}

putenv('DB_CONNECTION=sqlite');
putenv('DB_DATABASE=' . $tmpSqlite);
putenv('DB_SQLITE_PATH=' . $tmpSqlite);
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = $tmpSqlite;
$_ENV['DB_SQLITE_PATH'] = $tmpSqlite;
$_SERVER['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_DATABASE'] = $tmpSqlite;
$_SERVER['DB_SERVER'] = $tmpSqlite;

putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
putenv('APP_CONFIG_CACHE=/tmp/bootstrap/cache/config.php');
putenv('APP_EVENTS_CACHE=/tmp/bootstrap/cache/events.php');
putenv('APP_PACKAGES_CACHE=/tmp/bootstrap/cache/packages.php');
putenv('APP_ROUTES_CACHE=/tmp/bootstrap/cache/routes.php');
putenv('APP_SERVICES_CACHE=/tmp/bootstrap/cache/services.php');

// 4. Charger et démarrer Laravel directement
define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Illuminate\Http\Request::capture());
