<?php


require_once "./model/Task.php";
require_once "./model/Category.php";

class HomeController
{
    public function index(PDO $connexion): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $task = new Task($connexion);
        $userTasks = $task->getAllTasksByUserId($userId);
        $categorie = new Category($connexion);
        $userCategories = $categorie->getUserCategories($userId);
        if ($userTasks === null || $userCategories === null) {
            require_once "./view/error_sql.php";
            return;
        }
        require_once "./view/home.php";
    }

    public function delete(PDO $connexion, string $taskId): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $task = new Task($connexion);
        $res = $task->deleteTask($taskId, $userId);
        if ($res ===  -1) {
            require_once "./view/error_sql.php";
            return;
        }
        if ($res === -2) {
            require_once "./view/error_forbidden.php";
            return;
        }
        header("Location: index.php?url=home/index");
        exit;
    }

    public function new(PDO $connexion): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $cat = new Category($connexion);
        $userCategories = $cat->getUserCategories($userId);
        if ($userCategories === null) {
            require_once "./view/error_sql.php";
            return;
        }
        if (!isset($_POST["title"])
            || !isset($_POST["description"])
            || !isset($_POST["category"])
            || !isset($_POST["limitDate"])
            || !isset($_POST["status"])
            || !isset($_POST["priority"])
        ) {
            require_once "./view/newTask.php";
            return;
        }

        $userCategoriesIds = [];
        for ($k = 0; $k < count($userCategories); ++$k) {
            $userCategoriesIds[] = $userCategories[$k]["CATEGORIE_ID"];
        }

        $data = $this->getTaskInput();
        $errors = $this->validateTaskInput($data, $userCategoriesIds, "new");
        if (!empty($errors)) {
            require_once "./view/newTask.php";
            return;
        }
        $task = new Task($connexion);
        $taskId = $task->createTask(
            $data["title"],
            $data["description"],
            $data["status"],
            $data["priority"],
            $data["limitDate"],
            $userId,
            $data["category"],
        );

        if ($taskId === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        header("Location: index.php?url=home/index");
        exit;
    }

    public function update(PDO $connexion, string $taskId): void
    {
        if (!isset($_SESSION["userId"])) {
            require_once "./view/error_auth.php";
            return;
        }
        $userId = $_SESSION["userId"];
        $task = new Task($connexion);
        $data = $task->getTaskById($taskId, $userId);
        if ($data === null) {
            require_once "./view/error_sql.php";
            return;
        }
        if (empty($data)) {
            require_once "./view/error_forbidden.php";
            return;
        }
        $lastDate = $data["DATE_LIMITE"];
        $cat = new Category($connexion);
        $userCategories = $cat->getUserCategories($userId);
        if ($userCategories === null) {
            require_once "./view/error_sql.php";
            return;
        }
        if (!isset($_POST["title"])
            || !isset($_POST["description"])
            || !isset($_POST["category"])
            || !isset($_POST["limitDate"])
            || !isset($_POST["status"])
            || !isset($_POST["priority"])
        ) {
            require_once "./view/editTask.php";
            return;
        }
        $data = $this->getTaskInput();

        $userCategoriesIds = [];
        for ($k = 0; $k < count($userCategories); ++$k) {
            $userCategoriesIds[] = $userCategories[$k]["CATEGORIE_ID"];
        }

        $errors = $this->validateTaskInput(
            $data,
            $userCategoriesIds,
            "update",
            $lastDate
        );
        if (!empty($errors)) {
            require_once "./view/editTask.php";
            return;
        }
        $res = $task->updateTask(
            $taskId,
            $data["title"],
            $data["description"],
            $data["status"],
            $data["priority"],
            $data["limitDate"],
            $userId,
            $data["category"]
        );
        if ($res === -1) {
            require_once "./view/error_sql.php";
            return;
        }
        header("Location: index.php?url=home/index");
        exit;
    }

    // UTILES

    private function getTaskInput(): array
    {
        return [
            "title" => trim($_POST["title"]),
            "description" => trim($_POST["description"]),
            "status" => $_POST["status"],
            "priority" => $_POST["priority"],
            "limitDate" => $_POST["limitDate"],
            "category" => $_POST["category"],
        ];
    }

    private function validateTaskInput(
        array $data,
        array $userCategoriesIds,
        string $method,
        string|null $lastDate = null
    ): array {
        $errors = [];
        $isValidTitle = preg_match(
            "/^(?=.*\p{L})[\p{L}\p{N}\s.,;:!?_\-\'\"()]{3,1000}$/u",
            $data["title"]
        );
        if (!$isValidTitle) {
            $errors["title"] = "Titre invalide";
        }
        $isValidDescription = preg_match(
            "/^(?=.*\p{L})[\p{L}\p{N}\s.,;:!?_\-\'\"()]{3,1000}$/u",
            $data["description"]
        );
        if (!$isValidDescription) {
            $errors["description"] = "Description invalide";
        }
        $isValidCategory = is_numeric($data["category"])
            && in_array((int)$data["category"], $userCategoriesIds, true);

        if (!$isValidCategory) {
            $errors["category"] = "Catégorie invalide";
        }

        $isValidStatus = in_array($data["status"], ["0", "1", "2"], true);
        if (!$isValidStatus) {
            $errors["status"] = "Statut invalide";
        }

        $isValidPriority = in_array($data["priority"], ["0", "1", "2"], true);
        if (!$isValidPriority) {
            $errors["priority"] = "Priorité invalide";
        }

        $today = new DateTime();
        $today->setTime(0, 0, 0);

        $dateObj = DateTime::createFromFormat('Y-m-d', $data["limitDate"]);

        $dateTestByMethod = $method === "new"
            ? $dateObj >= $today
            : $dateObj >= $today || $data["limitDate"] === $lastDate;

        $isValidLimitDate = $dateObj
            && $dateObj->format('Y-m-d') === $data["limitDate"]
            && $dateTestByMethod;

        if (!$isValidLimitDate) {
            $errors["limitDate"] = "Date invalide";
        }
        return $errors;
    }
}
