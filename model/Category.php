<?php

class Category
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
    public function getUserCategories(string $userId): array|null
    {
        $query = "SELECT *
            FROM CATEGORIE
            WHERE CATEGORIE_ID IN (
                SELECT CATEGORIE_ID 
                FROM CATEGORIE_DEFAUT
                UNION
                SELECT CATEGORIE_ID 
                FROM CATEGORIE_PERSO
                WHERE UTILISATEUR_ID = :userId
            )";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute([":userId" => $userId]);
        if (!$response) {
            return null;
        }
        return $reqprep->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCustomCategoryById(string $id, string $userId): array|null
    {
        $query = "SELECT *
            FROM CATEGORIE
            WHERE CATEGORIE_ID IN (SELECT CATEGORIE_ID
                                   FROM CATEGORIE_PERSO
                                   WHERE CATEGORIE_ID = :id
                                       AND UTILISATEUR_ID = :userId)";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute([":id" => $id, ":userId" => $userId]);
        if (!$response) {
            return null;
        }
        $category = $reqprep->fetch(PDO::FETCH_ASSOC);
        if ($category === false) {
            return [];
        }
        return $category;
    }

    public function getDefaultCategories(): array|null
    {
        $query = "SELECT *
            FROM CATEGORIE
            WHERE CATEGORIE_ID IN (SELECT CATEGORIE_ID
                                   FROM CATEGORIE_DEFAUT
                                  )";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute();
        if (!$response) {
            return null;
        }
        $defaultCategories = $reqprep->fetchAll(PDO::FETCH_ASSOC);
        $query = "SELECT DESCRIPTION
            FROM CATEGORIE_DEFAUT";
        $reqprep = $this->connexion->prepare($query);
        $response = $reqprep->execute();
        if (!$response) {
            return null;
        }
        $descriptions = $reqprep->fetchAll(PDO::FETCH_ASSOC);
        if (count($defaultCategories) != count($descriptions)) {
            return null;
        }
        for ($k = 0; $k < count($defaultCategories); ++$k) {
            $defaultCategories[$k]["DESCRIPTION"] = $descriptions[$k]["DESCRIPTION"];
        }
        return $defaultCategories;
    }

    public function getCustomCategories(string $userId): array|null
    {
        $query = "SELECT *
            FROM CATEGORIE
            WHERE CATEGORIE_ID IN (SELECT CATEGORIE_ID
                                   FROM CATEGORIE_PERSO
                                   WHERE UTILISATEUR_ID = :id
                                  )";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute([":id" => $userId]);
        if (!$response) {
            return null;
        }
        return $reqprep->fetchAll(PDO::FETCH_ASSOC);
    }

    //  COMMANDES
    public function createCustomCategory(
        string $title,
        string $color,
        string $userId,
    ): int {
        $query1 = "INSERT INTO CATEGORIE (TITRE, COULEUR)
            VALUES (:title, :color)";
        try {
            $reqprep1 = $this->connexion->prepare($query1);
        } catch (PDOException $e) {
            return -1;
        }
        $response1 = $reqprep1->execute(
            [":title" => $title, ":color" => $color]
        );
        if (!$response1) {
            return -1;
        }
        $id = $this->connexion->lastInsertId();
        $query2 = "INSERT INTO CATEGORIE_PERSO
            VALUES (:id, :userId)";
        try {
            $reqprep2 = $this->connexion->prepare($query2);
        } catch (PDOException $e) {
            return -1;
        }
        $response2 = $reqprep2->execute(
            [":id" => $id, ":userId" => $userId]
        );
        if (!$response2) {
            $this->deleteById($id);
            return -1;
        }
        return (int)$id;
    }

    public function updateCustomCategory(
        string $id,
        string $title,
        string $color,
    ): int {
        $query = "UPDATE CATEGORIE
            SET TITRE = :title, COULEUR = :color
            WHERE CATEGORIE_ID = :id";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute(
            [":title" => $title, ":color" => $color, ":id" => $id]
        );
        if (!$response) {
            return -1;
        }
        return (int)$id;
    }

    public function deleteCustomCategory(string $id, string $userId): int
    {
        $query = "
            DELETE FROM CATEGORIE 
            WHERE CATEGORIE_ID = :id
                AND CATEGORIE_ID IN (SELECT CATEGORIE_ID
                                    FROM CATEGORIE_PERSO
                                    WHERE UTILISATEUR_ID = :userId)";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute([":id" => $id, ":userId" => $userId]);
        if (!$response) {
            return -1;
        }
        if ($reqprep->rowCount() === 0) {
            return -2;
        }
        return (int)$id;
    }

    // UTILES
    private function deleteById(string $id): void
    {
        $reqprep = $this->connexion->prepare(
            "DELETE FROM CATEGORIE WHERE CATEGORIE_ID = :id"
        );
        $reqprep->execute([":id" => $id]);
    }
}
