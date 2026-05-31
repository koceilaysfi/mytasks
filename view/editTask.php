<?php
if (!isset($userCategories)) {
    require_once "./view/error_sql.php";
    exit;
}
if (!isset($taskId)) {
    require_once "./view/error_404.php";
    exit;
}
?>
<?php require_once "./view/_header.php";

$title = htmlspecialchars($data['TITRE'] ?? ($data['title'] ?? ''));
$description = htmlspecialchars($data['DESCRIPTION'] ?? ($data['description'] ?? ''));
$status = $data['STATUS'] ?? ($data['status'] ?? 0);
$priority = $data['PRIORITE'] ?? ($data['priority'] ?? 0);
$limitDate = $data['DATE_LIMITE'] ?? ($data['limitDate'] ?? '');
$categoryId = $data['CATEGORIE_ID'] ?? ($data['category'] ?? '');
?> 
<main class="container edit-task-container new-container">
    <aside>
        <h1>Modifier la tâche</h1>
        <p class="subtitle">
            Affinez les détails de votre projet pour rester productif.
        </p>
        <div class="glass tip">
            "La clarté de la tâche est le premier pas vers l'accomplissement."
        </div>
    </aside>
    <div class="card">
        <form method="POST" action="index.php?url=home/update/<?= $taskId ?>">
            <div class="input-container">
                <label for="title">Titre</label>
                <input type="text" id="title" name="title" value="<?= $title ?>"
                       placeholder="Titre de la tâche">
                <?php if (isset($errors['title'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['title']) ?></div>
                <?php endif; ?>
            </div>
            <div class="input-container">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= $description ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="input-container">
                    <label for="category">Catégorie</label>
                    <select id="category" name="category">
                        <?php foreach ($userCategories as $cat): ?>
                            <option value="<?= (int)$cat['CATEGORIE_ID'] ?>"
                                <?= ($categoryId == $cat['CATEGORIE_ID']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['TITRE']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['category']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="input-container">
                    <label for="limitDate">Date limite</label>
                    <input type="date" id="limitDate" name="limitDate"
                           value="<?= htmlspecialchars($limitDate) ?>">
                    <?php if (isset($errors['limitDate'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['limitDate']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="input-container">
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <option value="0" <?= ($status == 0) ? 'selected' : '' ?>>À faire</option>
                        <option value="1" <?= ($status == 1) ? 'selected' : '' ?>>En cours</option>
                        <option value="2" <?= ($status == 2) ? 'selected' : '' ?>>Terminée</option>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['status']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <div class="input-container">
                    <label for="priority">Priorité</label>
                    <select id="priority" name="priority">
                        <option value="0" <?= ($priority == 0) ? 'selected' : '' ?>>Basse</option>
                        <option value="1" <?= ($priority == 1) ? 'selected' : '' ?>>Moyenne</option>
                        <option value="2" <?= ($priority == 2) ? 'selected' : '' ?>>Haute</option>
                    </select>
                    <?php if (isset($errors['priority'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['priority']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="btn-container">
                <a href="index.php?url=home/index" class="btn ">Annuler</a>
                <button type="submit" class="btn primary-btn">Enregistrer</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
