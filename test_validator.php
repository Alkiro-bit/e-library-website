<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Validator;

// Test validation with explicit string
$role = 'pegawai';
echo "Role: '$role'" . PHP_EOL;
echo "Length: " . strlen($role) . PHP_EOL;
echo "In array: " . (in_array($role, ['siswa', 'petugas']) ? 'yes' : 'no') . PHP_EOL;

$validator = Validator::make([
    'identifier' => 'PGW-001',
    'password' => 'admin123',
    'role' => $role,
], [
    'identifier' => ['required'],
    'password'   => ['required'],
    'role'       => ['required', 'in:siswa,petugas'],
]);

if ($validator->fails()) {
    echo "Validation failed: " . json_encode($validator->errors()->all()) . PHP_EOL;
    exit;
}

echo "Validation passed" . PHP_EOL;