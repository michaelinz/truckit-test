<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Container;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

$request = Request::createFromGlobals();

// Handle CORS preflight
if ($request->getMethod() === 'OPTIONS') {
    $response = new JsonResponse(null, 204);
    $response->headers->set('Access-Control-Allow-Origin', '*');
    $response->headers->set('Access-Control-Allow-Methods', 'GET, OPTIONS');
    $response->headers->set('Access-Control-Allow-Headers', 'Content-Type');
    $response->send();
    exit;
}

$path   = $request->getPathInfo();
$method = $request->getMethod();

if ($path === '/autosuggest' && $method === 'GET') {
    $container  = new Container();
    $controller = $container->getController();
    $controller->handle($request)->send();
    exit;
}

$notFound = new JsonResponse(['error' => 'Not found'], 404);
$notFound->headers->set('Access-Control-Allow-Origin', '*');
$notFound->send();
