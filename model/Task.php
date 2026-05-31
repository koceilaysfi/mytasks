<?php

class Task
{
    //  ATTRIBUTS
    private PDO $connexion;

    //  CONSTRUCTEUR
    /**
     * @pre
     *      connexion !== null
     * @post
     *      $this->connexion === $connexion
     */
    public function __construct(PDO $connexion)
    {
        if ($connexion === null) {
            throw new Exception("Error: Unexpected argument <null>");
        }
        $this->connexion = $connexion;
    }

    //  REQUETES
    public function getTaskById(string $id, string $userId): array|null
    {
        $query = "SELECT *
            FROM TACHE 
            WHERE TACHE_ID = :id
                AND UTILISATEUR_ID = :userId";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return null;
        }
        $response = $reqprep->execute([":id" => $id, ":userId" => $userId]);
        if (!$response) {
            return null;
        }
        $task = $reqprep->fetch(PDO::FETCH_ASSOC);
        if ($task === false) {
            return [];
        }
        return $task;
    }

    public function getAllTasksByUserId(string $userId): array|null
    {
        $query = "SELECT TACHE_ID, TITRE, DESCRIPTION, STATUS, PRIORITE, DATE_LIMITE, CATEGORIE_ID
            FROM TACHE 
            WHERE UTILISATEUR_ID = :userId";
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

    //  COMMANDES
    public function createTask(
        string $title,
        string $desc,
        string $status,
        string $priority,
        string $limitDate,
        string $userId,
        string $categoryId,
    ): int {
        $query = "
        INSERT INTO TACHE (TITRE, DESCRIPTION, STATUS, PRIORITE, DATE_LIMITE, UTILISATEUR_ID, CATEGORIE_ID)
        VALUES (:title, :desc, :status, :priority, :limitDate, :userId, :categoryId)
        ";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute([
            ":title" => $title,
            ":desc" => $desc,
            ":status" => $status,
            ":priority" => $priority,
            ":limitDate" => $limitDate,
            ":userId" => $userId,
            ":categoryId" => $categoryId
        ]);
        if (!$response) {
            return -1;
        }
        return (int)$this->connexion->lastInsertId();
    }

    public function updateTask(
        string $id,
        string $title,
        string $desc,
        string $status,
        string $priority,
        string $limitDate,
        string $userId,
        string $categoryId
    ): int {
        $query = "UPDATE TACHE
              SET TITRE = :title,
                  DESCRIPTION = :desc,
                  STATUS = :status,
                  PRIORITE = :priority,
                  DATE_LIMITE = :limitDate,
                  CATEGORIE_ID = :categoryId
              WHERE TACHE_ID = :id
              AND UTILISATEUR_ID = :userId";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        $response = $reqprep->execute([
            ":title" => $title,
            ":desc" => $desc,
            ":status" => $status,
            ":priority" => $priority,
            ":limitDate" => $limitDate,
            ":categoryId" => $categoryId,
            ":id" => $id,
            ":userId" => $userId
        ]);
        if (!$response) {
            return -1;
        }
        return (int)$id;
    }

    public function deleteTask(string $id, string $userId): int
    {
        $query = "DELETE FROM TACHE
              WHERE TACHE_ID = :id
              AND UTILISATEUR_ID = :userId";
        try {
            $reqprep = $this->connexion->prepare($query);
        } catch (PDOException $e) {
            return -1;
        }
        if (!$reqprep->execute([
            ":id" => $id,
            ":userId" => $userId
        ])) {
            return -1;
        }
        if ($reqprep->rowCount() === 0) {
            return -2;
        }
        return 0;
    }
}
