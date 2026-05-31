<?php if (!isset($userCategories)) {
    require_once "./view/error_sql.php";
    exit;
}?>
<?php require_once "./view/_header.php"; ?>
<main class="container new-container">
    <a href="index.php?url=home/index">Retour au tableau de bord</a>
    <h1>Nouvelle tâche</h1>
    <p>Organisez votre journée en ajoutant une nouvelle mission à votre liste.</p>
    <div class="card">
        <form method="POST" action="index.php?url=home/new">
            <div class="input-container">
                <label for="title">Titre</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($data['title'] ?? '') ?>"
                       placeholder="Titre de la tâche" autocomplete="off">
                <?php if (isset($errors['title'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['title']) ?></div>
                <?php endif; ?>
            </div>

            <div class="input-container">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                    placeholder="Décrivez votre tâche..."><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="error"><?= htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="input-container">
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <option value="0" <?= (($data['status'] ?? '') == '0') ? 'selected' : '' ?>>À faire</option>
                        <option value="1" <?= (($data['status'] ?? '') == '1') ? 'selected' : '' ?>>En cours</option>
                        <option value="2" <?= (($data['status'] ?? '') == '2') ? 'selected' : '' ?>>Terminée</option>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['status']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-container">
                    <label for="priority">Priorité</label>
                    <select id="priority" name="priority">
                        <option value="0" <?= (($data['priority'] ?? '') == '0') ? 'selected' : '' ?>>Basse</option>
                        <option value="1" <?= (($data['priority'] ?? '') == '1') ? 'selected' : '' ?>>Moyenne</option>
                        <option value="2" <?= (($data['priority'] ?? '') == '2') ? 'selected' : '' ?>>Haute</option>
                    </select>
                    <?php if (isset($errors['priority'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['priority']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row">
                <div class="input-container">
                    <label for="limitDate">Date limite</label>
                    <input type="date" id="limitDate" name="limitDate"
                           value="<?= htmlspecialchars($data['limitDate'] ?? '') ?>"
                           min="<?= date('Y-m-d') ?>">
                    <?php if (isset($errors['limitDate'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['limitDate']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="input-container">
                    <label for="category">Catégorie</label>
                    <select id="category" name="category">
                        <?php foreach ($userCategories as $cat): ?>
                            <option value="<?= (int)$cat['CATEGORIE_ID'] ?>"
                                <?= (($data['category'] ?? '') == $cat['CATEGORIE_ID']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['TITRE']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category'])): ?>
                        <div class="error"><?= htmlspecialchars($errors['category']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="btn-container">
                <a href="index.php?url=home/index" class="btn">Annuler</a>
                <button type="submit" class="btn primary-btn">Créer la tâche</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
