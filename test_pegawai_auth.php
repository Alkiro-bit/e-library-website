<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$result = Auth::guard('pegawai')->attempt(['id_pegawai' => 'PGW-001', 'password' => 'admin123']);
echo "attempt result: " . ($result ? 'true' : 'false') . PHP_EOL;
echo "check: " . (Auth::guard('pegawai')->check() ? 'true' : 'false') . PHP_EOL;