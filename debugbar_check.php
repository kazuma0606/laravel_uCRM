<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$debugEnabled = config('debugbar.enabled');
$debugbarInstance = app()->has('debugbar') ? app('debugbar')->isEnabled() : 'not bound';
echo "config.debugbar.enabled: " . var_export($debugEnabled, true) . PHP_EOL;
echo "debugbar.isEnabled: " . ($debugbarInstance === true ? 'true' : ($debugbarInstance === false ? 'false' : $debugbarInstance)) . PHP_EOL;

// Dump MySQL PDO options for verification
$options = config('database.connections.mysql.options');
echo "database.connections.mysql.options: ";
var_export($options);
echo PHP_EOL;
