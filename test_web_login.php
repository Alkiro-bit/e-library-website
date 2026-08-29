<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

// Test validation
$validator = Validator::make([
    'identifier' => 'PGW-001',
    'password' => 'admin123',
    'role' => 'pegawai',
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

$credentials = $validator->validated();

if ($credentials['role'] === 'petugas') {
    $result = Auth::guard('pegawai')->attempt(['id_pegawai' => $credentials['identifier'], 'password' => $credentials['password']]);
    echo "Attempt result: " . ($result ? 'true' : 'false') . PHP_EOL;
    echo "Check after attempt: " . (Auth::guard('pegawai')->check() ? 'true' : 'false') . PHP_EOL;
    
    if ($result) {
        $user = Auth::guard('pegawai')->user();
        echo "User: " . $user->id_pegawai . " - " . $user->nama . PHP_EOL;
    }
}