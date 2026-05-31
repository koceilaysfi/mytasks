<?php $js = "../view/js/home.js"?>
<?php require_once "./view/_header.php";
if (!isset($userTasks) || !isset($userCategories)) {
    require "./view/error_sql.php";
    exit;
}
$statusLabel   = ['À FAIRE', 'EN COURS', 'TERMINÉE'];
$priorityLabel = ['BASSE', 'MOYENNE', 'HAUTE'];
?>
<main class="container">
    <div class="search-add-container">
        <input type="search" class="search-input" placeholder="Recherche une tache par titre" />
        <a href="index.php?url=home/new" class="add-task-btn primary-btn btn">
            Ajouter une tache
        </a>
    </div>
    <div class="filters-container">
        <div>
            <p><i class="fa-solid fa-filter"></i>FILTRES AVANCÉS</p>
            <button class="reset-sorts">
                <i class="fa-solid fa-arrow-rotate-left"></i>RÉINITIALISER LE TRI
            </button>
        </div>
        <form class="filters-form">
            <div class="filter-container">
                <label for="status">STATUS</label>
                <select name="status" id="status">
                    <option value="" selected>Tous les status</option>
                    <?php for ($k = 0; $k < count($statusLabel); ++$k): ?>
                        <option value="<?= $k ?>">
                            <?= htmlspecialchars($statusLabel[$k]) ?> 
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="filter-container">
                <label for="category">CATÉGORIE</label>
                <select name="category" id="category">
                    <option value="" selected>Toutes les catégories</option>
                    <?php foreach ($userCategories as $categorie): ?>
                        <option value="<?= htmlspecialchars($categorie["CATEGORIE_ID"]) ?>">
                            <?= htmlspecialchars($categorie["TITRE"]) ?> 
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-container">
                <label for="priority">PRIORITÉ</label>
                <select name="priority" id="priority">
                    <option value="" selected>Toutes les priorités</option>
                    <?php for ($k = 0; $k < count($priorityLabel); ++$k): ?>
                        <option value="<?= $k ?>">
                            <?= htmlspecialchars($priorityLabel[$k]) ?> 
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="filter-container">
                <label for="date">ÉCHÉANCE</label>
                <input type="date" id="date" />
            </div>
        </form>
    </div>

    <?php if (empty($userTasks)): ?>
    <div class="content-container empty-content">
        <h4>Aucune tâche pour le moment</h4>
        <p>
          Votre liste est vide. C'est le moment idéal pour <br> planifier votre
          journée et libérer votre esprit.
        </p>
        <a href="index.php?url=home/new" class="add-task-btn primary-btn btn">
          Ajouter une tache
        </a>
    </div>
    <?php else: ?>
        <div class="content-container">
            <table>
                <thead>
                    <tr>
                        <th>
                            <p>TITRE</p>        
                            <div>
                                <i class="fa-solid fa-angle-up sort" data-value="title-up"></i>
                                <i class="fa-solid fa-angle-down sort" data-value="title-down"></i>
                            </div>
                        </th>        
                        <th>
                            <p>DESCRIPTION</p>        
                        </th>
                        <th>
                            <p>STATUS</p>        
                            <div>
                                <i class="fa-solid fa-angle-up sort" data-value="status-up"></i>
                                <i class="fa-solid fa-angle-down sort" data-value="status-down"></i>
                            </div>
                        </th>
                        <th>
                            <p>PRIORITÉ</p>        
                            <div>
                                <i class="fa-solid fa-angle-up sort" data-value="priority-up"></i>
                                <i class="fa-solid fa-angle-down sort" data-value="priority-down"></i>
                            </div>
                        </th>
                        <th>
                            <p>ÉCHÉANCE</p>        
                            <div>
                                <i class="fa-solid fa-angle-up sort" data-value="date-up"></i>
                                <i class="fa-solid fa-angle-down sort" data-value="date-down"></i>
                            </div>
                        </th>
                        <th>
                            <p>CATÉGORIE</p>        
                            <div>
                                <i class="fa-solid fa-angle-up sort" data-value="category-up"></i>
                                <i class="fa-solid fa-angle-down sort" data-value="category-down"></i>
                            </div>
                        </th>
                        <th>ACTION</th>       
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
        <div class="pagination-handler">
            <input type="number" name="max-tasks" min="1" max="100" 
                id="max-tasks" step="1" value="10">
            <div>
                <button class="previous-btn pagination-btn">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <p class="current-page"></p>
                <button class="next-btn pagination-btn">
                    <i class="fa-solid fa-angle-right"></i>
                </button>    
            </div>
        </div>
    <?php endif; ?>
</main>
<script>
    window.data = {
        tasks: <?= json_encode($userTasks) ?>,
        categories: <?= json_encode($userCategories) ?>,
    }
</script>
</body>
</html>
