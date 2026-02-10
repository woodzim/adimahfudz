<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Use facades
use Illuminate\Support\Facades\Auth;

// Log in as user ID 1
Auth::loginUsingId(1);

// Call controller actions
$response = app()->call('App\\Http\\Controllers\\Admin\\NotificationController@count');
echo "COUNT:\n" . $response->getContent() . "\n\n";

$response2 = app()->call('App\\Http\\Controllers\\Admin\\NotificationController@summary');
echo "SUMMARY:\n" . $response2->getContent() . "\n";

