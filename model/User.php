<?php

class User
{
    //  ATTRIBUTS
    private PDO $connexion;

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

    //  REQUETES
    public function getUserId(string $pseudo, string $password): int
    {
        $query = "SELECT UTILISATEUR_ID, PASSWORD
            FROM UTILISATEUR 
            WHERE PSEUDO = :pseudo";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute([":pseudo" => $pseudo]);
        if (!$response) {
            return -1;
        }
        $user = $reqprep->fetch(PDO::FETCH_ASSOC);
        if ($user === false || !password_verify($password, $user["PASSWORD"])) {
            return -2;
        }
        return (int)$user["UTILISATEUR_ID"];
    }

    public function getUserById(string $id): array|null
    {
        $query = "SELECT *
            FROM UTILISATEUR 
            WHERE UTILISATEUR_ID = :id";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute([":id" => $id]);
        if (!$response) {
            return null;
        }
        $user = $reqprep->fetch(PDO::FETCH_ASSOC);
        if ($user === false) {
            return [];
        }
        return $user;
    }

    public function getAllUsers(): array|null
    {
        $query = "SELECT *
            FROM UTILISATEUR";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute();
        if (!$response) {
            return null;
        }
        return $reqprep->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByPseudo(string $pseudo): int
    {
        $query = "SELECT COUNT(*) FROM UTILISATEUR WHERE PSEUDO = :pseudo";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute([":pseudo" => $pseudo]);
        if (!$response) {
            return -1;
        }
        return (int)$reqprep->fetchColumn();
    }

    //  COMMANDES
    public function createUser(
        string $lastName,
        string $firstName,
        string $pseudo,
        string $password
    ): int {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO UTILISATEUR (NOM, PRENOM, PSEUDO, PASSWORD)
            VALUES (:nom, :prenom, :pseudo, :password)";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute(
            [":nom" => $lastName, ":prenom" => $firstName, ":pseudo" => $pseudo,
             ":password" => $hashed_password]
        );
        if (!$response) {
            return -1;
        }
        return (int)$this->connexion->lastInsertId();
    }

    public function updateUser(
        string $id,
        string $lastName,
        string $firstName,
        string $pseudo
    ): int {
        $query = "UPDATE UTILISATEUR
            SET NOM = :nom, PRENOM = :prenom, PSEUDO = :pseudo
            WHERE UTILISATEUR_ID = :id";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute(
            [":nom" => $lastName, ":prenom" => $firstName,
            ":pseudo" => $pseudo, ":id" => $id]
        );
        if (!$response) {
            return -1;
        }
        return (int)$id;
    }

    public function deleteUser(string $id): int
    {
        $query = "DELETE FROM UTILISATEUR
            WHERE UTILISATEUR_ID = :id";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute(
            [":id" => $id]
        );
        if (!$response) {
            return -1;
        }
        return 0;
    }
}
