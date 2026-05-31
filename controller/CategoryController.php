<?php

require_once "./model/Category.php";

class CategoryController
{
    public function index(PDO $connexion): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $category = new Category($connexion);
        $defaultCategories = $category->getDefaultCategories();
        $customCategories = $category->getCustomCategories($userId);
        if ($defaultCategories === null
           || $customCategories === null) {
            require_once "./view/error_sql.php";
            return;
        }
        require_once "./view/categories.php";
    }

    public function delete(PDO $connexion, string $categoryId): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $category = new Category($connexion);
        $res = $category->deleteCustomCategory($categoryId, $userId);
        if ($res === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        if ($res === -2) {
            require_once "./view/error_forbidden.php";
            return;
        }
        header("Location: index.php?url=category/index");
        exit;
    }

    public function new(PDO $connexion): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        if (!isset($_POST["title"]) || !isset($_POST["color"])) {
            require_once "./view/newCategory.php";
            return;
        }
        $title = trim($_POST["title"]);
        $color = trim($_POST["color"]);
        $errors = $this->validateCategoryInput($title, $color);
        if (!empty($errors)) {
            require_once "./view/newCategory.php";
            return;
        }
        $category = new Category($connexion);
        $categoryId = $category->createCustomCategory($title, $color, $userId);
        if ($categoryId === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        header("Location: index.php?url=category/index");
        exit;
    }

    public function update(PDO $connexion, string $categoryId): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $category = new Category($connexion);
        $categoryData = $category->getCustomCategoryById($categoryId, $userId);
        if ($categoryData === null) {
            require_once "./view/error_sql.php";
            return;
        }
        if (empty($categoryData)) {
            require_once "./view/error_forbidden.php";
            return;
        }
        if (!isset($_POST["title"]) || !isset($_POST["color"])) {
            $title = $categoryData["TITRE"];
            $color = $categoryData["COULEUR"];
            require_once "./view/editCategory.php";
            return;
        }
        $title = trim($_POST["title"]);
        $color = trim($_POST["color"]);
        $errors = $this->validateCategoryInput($title, $color);
        if (!empty($errors)) {
            require_once "./view/editCategory.php";
            return;
        }
        $res = $category->updateCustomCategory($categoryId, $title, $color);
        if ($res === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        header("Location: index.php?url=category/index");
        exit;
    }

    // UTILES

    private function validateCategoryInput(string $title, string $color): array
    {
        $errors = [];
        if (!preg_match("/^[\p{L}\s\-]{3,50}$/u", $title)) {
            $errors["title"] = "Titre invalide";
        }
        if (!preg_match("/^[a-fA-F0-9]{6}$/", $color)) {
            $errors["color"] = "Couleur invalide (format hex attendu)";
        }
        return $errors;
    }
}
