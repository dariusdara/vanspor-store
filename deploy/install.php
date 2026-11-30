<?php
/**
 * Vanspor Store – Hostinger kurulum sihirbazı.
 * Kullanım: ilk kurulumdan sonra bu dosya kendini siler. Silinmediyse dosya yöneticisinden elle silin.
 * Güvenlik: TOKEN olmadan hiçbir işlem yapılmaz. Paket oluşturulurken TOKEN rastgele üretilir.
 */
declare(strict_types=1);

const TOKEN = '__INSTALL_TOKEN__';
const PACKAGE = 'vanspor_package.zip';
const APP_DIR = 'vanspor_app';

@set_time_limit(300);
header('X-Robots-Tag: noindex');
$root = dirname(__DIR__);              // domains/<alan-adı>
$appPath = $root.'/'.APP_DIR;
$token = $_POST['token'] ?? $_GET['token'] ?? '';
if (! hash_equals(TOKEN, (string) $token)) {
    http_response_code(403);
    exit('Yetkisiz erişim. Kurulum bağlantısındaki token gerekli.');
}

function out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function envValue(string $v): string
{
    return '"'.str_replace(['\\', '"', "\n", '$'], ['\\\\', '\\"', '', '\\$'], $v).'"';
}

$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $t = htmlspecialchars(TOKEN);
    $host = htmlspecialchars('https://'.($_SERVER['HTTP_HOST'] ?? ''));
    echo <<<HTML
<!doctype html><html lang="tr"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Vanspor Store Kurulum</title>
<style>body{font:15px system-ui;background:#f7f5f2;color:#121212;max-width:640px;margin:40px auto;padding:0 16px}h1{color:#7a1428}label{display:block;margin:12px 0 4px;font-weight:600}input{width:100%;padding:10px;border:1px solid #ccc;box-sizing:border-box}button{margin-top:16px;padding:12px 20px;background:#7a1428;color:#fff;border:0;font-weight:700;cursor:pointer}.box{background:#fff;border:1px solid #ddd;padding:20px;margin:16px 0}</style>
<h1>Vanspor Store kurulumu</h1>
<div class="box"><b>1. Adım – Paketi aç</b><p>public_html içine yüklediğiniz <code>vanspor_package.zip</code> dosyasını açar.</p>
<form method="post"><input type="hidden" name="token" value="$t"><input type="hidden" name="action" value="extract"><button>Paketi aç</button></form></div>
<div class="box"><b>2. Adım – Veritabanı ve yönetici</b><p>hPanel &gt; Veritabanları bölümünde oluşturduğunuz MySQL bilgilerini girin.</p>
<form method="post"><input type="hidden" name="token" value="$t"><input type="hidden" name="action" value="install">
<label>Veritabanı sunucusu</label><input name="db_host" value="127.0.0.1">
<label>Veritabanı adı</label><input name="db_name" required><label>Veritabanı kullanıcısı</label><input name="db_user" required>
<label>Veritabanı şifresi</label><input name="db_pass" type="password" required>
<label>Site adresi</label><input name="app_url" value="$host">
<label>Yönetici e-postası</label><input name="admin_email" type="email" value="admin@vansporstore.test" required>
<label>Geçici yönetici şifresi (ilk girişte değiştirilecek)</label><input name="admin_password" type="text" minlength="10" required>
<button>Kurulumu tamamla</button></form></div>
<div class="box"><b>3. Adım – Temizlik</b><form method="post"><input type="hidden" name="token" value="$t"><input type="hidden" name="action" value="cleanup"><button>Kurulum dosyalarını sil</button></form></div>
HTML;
    exit;
}

if ($action === 'extract') {
    $zipFile = __DIR__.'/'.PACKAGE;
    if (! is_file($zipFile)) {
        out(['ok' => false, 'error' => PACKAGE.' bulunamadı. Dosyayı public_html içine yükleyin.'], 400);
    }
    $zip = new ZipArchive();
    if ($zip->open($zipFile) !== true) {
        out(['ok' => false, 'error' => 'Zip açılamadı.'], 500);
    }
    // Yalnızca beklenen üst dizinlere izin ver (zip-slip koruması)
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $n = $zip->getNameIndex($i);
        if (str_contains($n, '..') || ! (str_starts_with($n, APP_DIR.'/') || str_starts_with($n, 'public_html/'))) {
            out(['ok' => false, 'error' => 'Paket içinde beklenmeyen yol: '.$n], 400);
        }
    }
    $ok = $zip->extractTo($root);
    $count = $zip->numFiles;
    $zip->close();
    foreach (['storage/app/public', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $d) {
        @mkdir($appPath.'/'.$d, 0755, true);
    }
    @mkdir(__DIR__.'/uploads', 0755, true);
    out(['ok' => $ok, 'files' => $count]);
}

if ($action === 'install') {
    foreach (['db_name', 'db_user', 'db_pass', 'admin_email', 'admin_password'] as $f) {
        if (empty($_POST[$f])) {
            out(['ok' => false, 'error' => "$f zorunlu"], 422);
        }
    }
    if (strlen($_POST['admin_password']) < 10) {
        out(['ok' => false, 'error' => 'Yönetici şifresi en az 10 karakter olmalı.'], 422);
    }
    $dbHost = $_POST['db_host'] ?: '127.0.0.1';
    try {
        new PDO("mysql:host=$dbHost;dbname={$_POST['db_name']};charset=utf8mb4", $_POST['db_user'], $_POST['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch (Throwable $e) {
        out(['ok' => false, 'error' => 'Veritabanına bağlanılamadı: '.$e->getMessage()], 422);
    }
    $appUrl = rtrim($_POST['app_url'] ?: 'https://'.($_SERVER['HTTP_HOST'] ?? 'localhost'), '/');
    $envFile = $appPath.'/.env';
    $key = is_file($envFile) && preg_match('/^APP_KEY=(base64:\S+)/m', (string) file_get_contents($envFile), $m) ? $m[1] : 'base64:'.base64_encode(random_bytes(32));
    $env = [
        'APP_NAME' => '"Vanspor Store"', 'APP_ENV' => 'production', 'APP_KEY' => $key, 'APP_DEBUG' => 'false', 'APP_URL' => $appUrl,
        'APP_LOCALE' => 'tr', 'APP_FALLBACK_LOCALE' => 'tr', 'APP_FAKER_LOCALE' => 'tr_TR',
        'LOG_CHANNEL' => 'daily', 'LOG_LEVEL' => 'warning',
        'DB_CONNECTION' => 'mysql', 'DB_HOST' => $dbHost, 'DB_PORT' => '3306', 'DB_DATABASE' => envValue($_POST['db_name']),
        'DB_USERNAME' => envValue($_POST['db_user']), 'DB_PASSWORD' => envValue($_POST['db_pass']),
        'SESSION_DRIVER' => 'file', 'SESSION_LIFETIME' => '120', 'SESSION_SECURE_COOKIE' => str_starts_with($appUrl, 'https') ? 'true' : 'false',
        'CACHE_STORE' => 'file', 'QUEUE_CONNECTION' => 'sync', 'FILESYSTEM_DISK' => 'local', 'MAIL_MAILER' => 'log',
    ];
    $content = '';
    foreach ($env as $k => $v) {
        $content .= "$k=$v\n";
    }
    file_put_contents($envFile, $content);
    @chmod($envFile, 0600);

    // Yönetici bilgileri .env'e yazılmaz; yalnızca bu istek süresince ortam değişkeni olarak verilir.
    foreach (['ADMIN_EMAIL' => $_POST['admin_email'], 'ADMIN_INITIAL_PASSWORD' => $_POST['admin_password']] as $k => $v) {
        putenv("$k=$v");
        $_ENV[$k] = $_SERVER[$k] = $v;
    }
    @unlink($appPath.'/bootstrap/cache/config.php');

    require $appPath.'/vendor/autoload.php';
    $app = require $appPath.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    $log = [];
    try {
        foreach ([['migrate', ['--force' => true]], ['db:seed', ['--force' => true]], ['config:cache', []], ['route:cache', []], ['view:cache', []]] as [$cmd, $args]) {
            $code = $kernel->call($cmd, $args);
            $log[] = "$cmd => $code ".trim(preg_replace('/Yönetici: .*/u', 'Yönetici hesabı oluşturuldu.', $kernel->output()));
        }
    } catch (Throwable $e) {
        out(['ok' => false, 'error' => $e->getMessage(), 'log' => $log], 500);
    }
    out(['ok' => true, 'log' => $log, 'products' => App\Models\Product::count(), 'url' => $appUrl]);
}

if ($action === 'dump') {
    // MySQL yedeği (phpMyAdmin ile içe aktarılabilir)
    $envFile = $appPath.'/.env';
    $vars = [];
    foreach (file($envFile, FILE_IGNORE_NEW_LINES) as $line) {
        if (preg_match('/^([A-Z_]+)=(.*)$/', $line, $m)) {
            $vars[$m[1]] = stripcslashes(trim($m[2], '"'));
        }
    }
    $pdo = new PDO("mysql:host={$vars['DB_HOST']};dbname={$vars['DB_DATABASE']};charset=utf8mb4", $vars['DB_USERNAME'], $vars['DB_PASSWORD']);
    header('Content-Type: application/sql; charset=utf-8');
    echo "-- Vanspor Store demo veritabanı\n-- Oluşturma: ".date('c')."\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
    $skip = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens'];
    foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $t) {
        $create = $pdo->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1];
        echo "DROP TABLE IF EXISTS `$t`;\n$create;\n\n";
        if (in_array($t, $skip, true) || $t === 'users') {
            continue; // yönetici şifre özeti yedeğe konmaz
        }
        foreach ($pdo->query("SELECT * FROM `$t`", PDO::FETCH_ASSOC) as $row) {
            $vals = array_map(fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $row);
            echo "INSERT INTO `$t` (`".implode('`,`', array_keys($row)).'`) VALUES ('.implode(',', $vals).");\n";
        }
        echo "\n";
    }
    echo "SET FOREIGN_KEY_CHECKS=1;\n";
    exit;
}

if ($action === 'cleanup') {
    @unlink(__DIR__.'/'.PACKAGE);
    $self = @unlink(__FILE__);
    out(['ok' => true, 'installer_deleted' => $self]);
}

out(['ok' => false, 'error' => 'Bilinmeyen işlem'], 400);
