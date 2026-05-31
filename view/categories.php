<?php $js = "../view/js/categories.js"?>
<?php require_once "./view/_header.php"; ?>
<main class="container categories-container">
    <div class="page-header">
        <div class="page-header-text">
          <h1>Catégories</h1>
          <p>Organisez votre flux de travail en classant vos tâches par thématiques distinctes.</p>
        </div>
        <a href="index.php?url=category/new" class="primary-btn">
          Ajouter une catégorie
        </a>
    </div>
    <section>
        <h2 class="section-label">
            <span>Catégories par défaut</span>
        </h2>
        <div class="grid-default">
            <?php if (empty($defaultCategories)): ?>
            <p>Aucune catégorie par défaut.</p>
            <?php else: ?>
            <?php foreach ($defaultCategories as $cat): ?>
            
            <div class="glass-card card-default"
             style="border-left-color: #<?= $cat['COULEUR']?> ;"   
            >
                <h3><?= htmlspecialchars($cat['TITRE']) ?></h3>
                <p><?= htmlspecialchars($cat['DESCRIPTION']) ?></p>                
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <section>
        <h2 class="section-label">
            <span>Catégories personnelles</span>
        </h2>
        <div class="grid-personal">
        <?php if (empty($customCategories)): ?>
            <p>
                Aucune catégorie personnalisée.
                <a href="index.php?url=category/new">Créez-en une !</a>
            </p>
        <?php else: ?>
            <?php foreach ($customCategories as $cat): ?>
            <div class="glass-card personal-card"
                style="border-left-color: #<?= htmlspecialchars($cat['COULEUR']) ?>;">
                <h3><?= htmlspecialchars($cat['TITRE']) ?></h3>
                <div class="action-container">
                    <a href="index.php?url=category/update/<?= $cat['CATEGORIE_ID'] ?>">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a class="delete-link" href="index.php?url=category/delete/<?=$cat['CATEGORIE_ID'] ?>">
                        <i class="fa-solid fa-trash" id=<?= $cat['CATEGORIE_ID'] ?>></i>
                    </a>
                </div>  
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        </div>
    </section>
</main>
</body>
</html>
