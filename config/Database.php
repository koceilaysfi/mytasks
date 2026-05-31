<?php

class Database
{
    //  ATTRIBUTS
    private string $server;
    private string $database;
    private string $user;
    private string $password;
    private PDO|null $connexion = null;

    //  CONSTRUCTEURS
    public function __construct(
        string $server,
        string $database,
        string $user,
        string $password
    ) {
        $this->server = $server;
        $this->database = $database;
        $this->user = $user;
        $this->password = $password;
    }

    //  REQUETES
    public function getConnexion(): PDO|null
    {
        return $this->connexion;
    }

    //  COMMANDES
    public function connect(): void
    {
        $dsn = "mysql:host=".$this->server.";dbname=".$this->database;
        try {
            $this->connexion = new PDO($dsn, $this->user, $this->password);
        } catch (PDOException $e) {
            $this->connexion = null;
        }
    }

}
