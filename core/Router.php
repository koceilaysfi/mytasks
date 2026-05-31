<?php

class Router
{
    //  ATTRIBUTS
    private $routes = [];
    private PDO $connexion;

    // CONSTRUCTEURS
    //  CONSTRUCTEUR
    /**
     * @pre
     *      connexion !== null
     * @post
     *      $this->connexioo === $connexion
     */
    public function __construct(PDO $connexion)
    {
        if ($connexion === null) {
            throw new Exception("Error: Unexpected argument <null>");
        }
        $this->connexion = $connexion;
    }

    // COMMANDES
    public function add(string $controller, string $method): void
    {
        $this->routes[$this->getControllerClass($controller)][] = $method;
    }

    public function execute(
        string $controller,
        string $method,
        string|null $id = null
    ): bool {
        $controllerClass = $this->getControllerClass($controller);
        if (!array_key_exists($controllerClass, $this->routes)
            || !in_array($method, $this->routes[$controllerClass])
            || !class_exists($controllerClass)
            || !method_exists($controllerClass, $method)) {
            return false;
        }
        $cntrl = new $controllerClass();
        if ($id === null) {
            $cntrl->$method($this->connexion);
        } else {
            $cntrl->$method($this->connexion, $id);
        }
        return true;
    }

    //  UTILES
    private function getControllerClass(string $controller): string
    {
        return strtoupper($controller[0]).substr($controller, 1)."Controller";
    }

}
