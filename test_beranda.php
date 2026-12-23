<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
$user = \App\Models\User::where('username', 'siswarizky')->first() ?: \App\Models\User::first();
if ($user) {
    auth()->login($user);
    try {
        $rendered = view('pages.student.beranda')->render();
        echo 'BERANDA RENDER SUCCESS (length: ' . strlen($rendered) . ')' . PHP_EOL;
    } catch (\Throwable $e) {
        echo 'ERROR: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
    }
}
