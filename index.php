<?php

session_start();

require_once "./config/Database.php";
require_once "./config/db.php";

require_once "./core/Router.php";
require_once "./core/routes.php";

require_once "./controller/AuthController.php";
require_once "./controller/HomeController.php";
require_once "./controller/CategoryController.php";
require_once "./controller/UserController.php";

$url = isset($_GET["url"]) ? $_GET["url"] : "auth/login";
$route = [];
if (!preg_match("/^([a-z]+)\/([a-z]+)\/?([0-9]+)?$/", $url, $route)) {
    require_once "./view/error_404.php";
    return;
}

$controller = $route[1];
$method = $route[2];

if (($route[2] === "update" || $route[2] === "delete") && !isset($route[3])) {
    require_once "./view/error_404.php";
    return;
}

$execute = !isset($route[3])
    ? $router->execute($controller, $method)
    : $router->execute($controller, $method, $route[3]);
if (!$execute) {
    require_once "./view/error_404.php";
}
