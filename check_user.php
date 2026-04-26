<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = \App\Models\User::where('username', 'developer')->first();
if ($user) {
    echo "✓ User ditemukan:\n";
    echo "  Username: " . $user->username . "\n";
    echo "  Email: " . $user->email . "\n";
    echo "  Status: " . $user->status . "\n";
    echo "  Nama: " . $user->nama . "\n";
    echo "\nTest password 'developer' dengan password '12345678':\n";
    if (Hash::check('12345678', $user->password)) {
        echo "✓ Password cocok!\n";
    } else {
        echo "✗ Password TIDAK cocok!\n";
    }
} else {
    echo "✗ User 'developer' tidak ditemukan di database!\n";
    echo "Daftar semua user:\n";
    $all = \App\Models\User::all();
    foreach ($all as $u) {
        echo "  - " . $u->username . " (" . $u->email . ")\n";
    }
}
