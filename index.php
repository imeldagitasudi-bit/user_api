<?php
require __DIR__ . '/vendor/autoload.php';

use Src\Controllers\UserController;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

$uri = explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));

$controller = new UserController();
$method = $_SERVER['REQUEST_METHOD'];

$id = null;
if (($key = array_search('user', $uri)) !== false && isset($uri[$key + 1])) {
    $id = $uri[$key + 1];
}

$controller->handleRequest($method, $id);