<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'Admin')->first();

if (!$user) {
    $user = new User();
    $user->email = 'Admin';
}

$user->name = 'Administrator';
$user->password = Hash::make('Admin');
$user->type = 'admin';
$user->save();

echo "Admin user created/updated successfully.\n";
