<?php

require_once "./model/User.php";

class UserController
{
    public function profile(PDO $connexion): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $user = new User($connexion);
        $userData = $user->getUserById($userId);
        $task = new Task($connexion);
        $userTasks = $task->getAllTasksByUserId($userId);
        if ($userData === null || empty($userData) || $userTasks === null) {
            require_once "./view/error_sql.php";
            return;
        }
        $nmembDoneTasks = 0;
        $urgentTasks = 0;
        foreach ($userTasks as $task) {
            if ($task["STATUS"] === 2) {
                ++$nmembDoneTasks;
            } else {
                if ($task["PRIORITE"] === 2) {
                    ++$urgentTasks;
                }
            }
        }
        $nmembTasksTodo = count($userTasks) - $nmembDoneTasks;
        $normalTasks = $nmembTasksTodo - $urgentTasks;
        require_once "./view/profile.php";
    }
    public function delete(PDO $connexion, string $userId): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        if ($userId !== $_SESSION["userId"]) {
            require_once "./view/error_forbidden.php";
            return;
        }
        $user = new User($connexion);
        $res = $user->deleteUser($userId);
        if ($res === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        header("Location: index.php?url=auth/logout");
        exit;
    }
}
