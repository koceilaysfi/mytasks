<?php
if (!isset($connexion)) {
    require_once './view/error_404.php';
    exit;
}
$router = new Router($connexion);

$router->add("auth", "login");
$router->add("auth", "register");
$router->add("auth", "logout");

$router->add("home", "index");
$router->add("home", "new");
$router->add("home", "update");
$router->add("home", "delete");

$router->add("category", "index");
$router->add("category", "new");
$router->add("category", "update");
$router->add("category", "delete");

$router->add("user", "profile");
$router->add("user", "delete");
