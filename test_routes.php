<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$routes = [
    '/vs001/lesson',
    '/vs002/lesson',
    '/vs003/lab',
    '/progress/mastery/evaluate',
];
foreach($routes as $uri) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    $response = $kernel->handle($request);
    echo "$uri -> " . $response->getStatusCode() . "\n";
}
