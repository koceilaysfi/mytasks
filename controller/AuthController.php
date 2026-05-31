<?php

require_once "./model/User.php";

class AuthController
{
    public function login(PDO $connexion): void
    {
        if (isset($_SESSION["userId"])) {
            header("Location: index.php?url=home/index");
            exit;
        }

        if (!isset($_POST["pseudo"]) || !isset($_POST["password"])) {
            require_once "./view/login.php";
            exit;
        }

        $data = $this->getLoginInput();
        $errors = $this->validateLoginInput($data);

        if (!empty($errors)) {
            require_once "./view/login.php";
            exit;
        }

        $user = new User($connexion);
        $id = $user->getUserId($data["pseudo"], $data["password"]);
        if ($id === -1) {
            require_once "./view/error_sql.php";
            exit;
        }

        if ($id === -2) {
            $errors["global"] = "Identifiant ou mot de passe incorrect.";
            require_once "./view/login.php";
            exit;
        }

        $_SESSION["userId"] = $id;

        header("Location: index.php?url=home/index");
        exit;
    }

    public function register(PDO $connexion): void
    {
        if (isset($_SESSION["userId"])) {
            header("Location: index.php?url=home/index");
            exit;
        }
        if (!isset($_POST["lastName"])
            || !isset($_POST["firstName"])
            || !isset($_POST["pseudo"])
            || !isset($_POST["password"])
            || !isset($_POST["confirmation"])
        ) {
            require_once "./view/register.php";
            exit;
        }
        $data = $this->getRegisterInput();
        $errors = $this->validateRegisterInput($data);

        $user = new User($connexion);
        $count = $user->countByPseudo($data["pseudo"]);
        if ($count === -1) {
            require_once "./view/error_sql.php";
            exit;
        }
        if ($count > 0) {
            $errors["pseudo"] = "Ce pseudo est déjà utilisé.";
            require_once "./view/register.php";
            exit;
        }
        if (!empty($errors)) {
            require_once "./view/register.php";
            exit;
        }

        $id = $user->createUser(
            $data["lastName"],
            $data["firstName"],
            $data["pseudo"],
            $data["password"]
        );

        if ($id === -1) {
            require_once "./view/error_sql.php";
            exit;
        }

        $_SESSION["userId"] = $id;

        header("Location: index.php?url=home/index");
        exit;
    }

    public function logout(PDO $connexion): void
    {
        session_destroy();
        $connexion = null;
        header("Location: index.php?url=auth/login");
        exit;
    }

    // UTILES

    private function getLoginInput(): array
    {
        return [
            "pseudo" => trim($_POST["pseudo"]),
            "password" => $_POST["password"],
        ];
    }

    private function getRegisterInput(): array
    {
        return [
            "lastName" => trim($_POST["lastName"]),
            "firstName" => trim($_POST["firstName"]),
            "pseudo" => trim($_POST["pseudo"]),
            "password" => $_POST["password"],
            "confirmation" => $_POST["confirmation"],
        ];
    }

    private function validateLoginInput(array $data): array
    {
        $errors = [];
        $isValidPseudo = preg_match("/^\p{L}[\p{L}0-9]{4,}$/", $data["pseudo"]);
        if (!$isValidPseudo) {
            $errors["pseudo"] = "Pseudo invalide (min 5 caractères, commence par une lettre).";
        }
        $isValidPassword = preg_match(
            "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{8,}$/",
            $data["password"]
        );
        if (!$isValidPassword) {
            $errors["password"] = "Mot de passe invalide (8 caractères, majuscule, miniscule, chiffre, symbole).";
        }
        return $errors;
    }

    private function validateRegisterInput(array $data): array
    {
        $errors = [];
        $isValidLastName = preg_match("/^[\p{L}\s\-]{2,50}$/u", $data["lastName"]);
        if (!$isValidLastName) {
            $errors["lastName"] = "Nom invalide (2 lettres minimum, 50 maximum).";
        }
        $isValidFirstName = preg_match("/^[\p{L}\s\-]{2,50}$/u", $data["firstName"]);
        if (!$isValidFirstName) {
            $errors["firstName"] = "Prénom invalide (2 lettres minimum, 50 maximum).";
        }
        $isValidPseudo = preg_match("/^\p{L}[\p{L}0-9]{4,}$/u", $data["pseudo"]);
        if (!$isValidPseudo) {
            $errors["pseudo"] = "Pseudo invalide (min 5 caractères, commence par une lettre).";
        }
        $isValidPassword = preg_match(
            "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).{8,}$/u",
            $data["password"]
        );
        if (!$isValidPassword) {
            $errors["password"] = "Mot de passe trop faible (8 caractères, majuscule, minuscule, chiffre, symbole).";
        }
        if ($isValidPassword && $data["password"] !== $data["confirmation"]) {
            $errors["confirmation"] = "La confirmation ne correspond pas au mot de passe.";
        }
        return $errors;
    }
}
