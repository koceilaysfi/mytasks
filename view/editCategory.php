<?php
if (!isset($categoryId)) {
    require_once "./view/error_404.php";
    exit;
}
if (!isset($title) || !isset($color)) {
    require_once "./view/error_sql.php";
    exit;
}
?>
<?php $js = '../view/js/newCategory.js' ?>
<?php require_once "./view/_header.php"; ?>
<main class="container new-container ">
    <h1>Modifier la catégorie</h1>
    <div class="card">
        <form method="POST" action="index.php?url=category/update/<?= $categoryId?>">
            <div class="input-container">
                <label for="title">Titre de la catégorie</label>
                <input
                  class="glass-input"
                  type="text"
                  id="title"
                  name="title"
				  autocomplete="off"
                  placeholder="Ex : Travail, Perso, Sport…"
                  value="<?= htmlspecialchars($title) ?>"
                />
                <?php if (isset($errors['title'])): ?>
                    <div class="error">
                        <?= htmlspecialchars($errors['title']) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="input-container">
                    <label for="color">Code hexadécimal</label>
                    <div class="prefix-wrap">
                        <span class="prefix">#</span>
                        <input
                          class="glass-input mono"
                          type="text"
                          id="color"
                          name="color"
                          placeholder="6366f1"
                          maxlength="6"
                          value="<?= htmlspecialchars($color) ?>"
                        />
                    </div>
                    <?php if (isset($errors['color'])): ?>
                        <div class="error">
                            <?= htmlspecialchars($errors['color']) ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="input-container">
                    <label for="colorPicker">Sélecteur de couleur</label>
                    <div class="picker-wrap">
                        <input
                          type="color"
                          id="colorPicker"
                          value="#<?= htmlspecialchars(preg_match('/^[a-fA-F0-9]{6}$/', $color)
                                  ? $color
                                  : '6366f1'
                          ) ?>"
                        />
                    </div>
                </div>
            </div>
            <div class="input-container">
                <label>Palettes recommandées</label>
                <div class="swatches">
                    <div class="swatch-cont" style="background:#6366f1">
                        <input type="radio" class="swatch" name="swatch" value="#6366f1">
                    </div>                                  
                    <div class="swatch-cont" style="background:#a855f7">
                        <input type="radio" class="swatch" name="swatch" value="#a855f7">
                    </div>          
                    <div class="swatch-cont" style="background:#ec4899">
                        <input type="radio" class="swatch" name="swatch" value="#ec4899">
                    </div>          
                    <div class="swatch-cont" style="background:#ef4444">
                        <input type="radio" class="swatch" name="swatch" value="#ef4444">
                    </div>          
                    <div class="swatch-cont" style="background:#f59e0b">
                        <input type="radio" class="swatch" name="swatch" value="#f59e0b">
                    </div>          
                    <div class="swatch-cont" style="background:#10b981">
                        <input type="radio" class="swatch" name="swatch" value="#10b981">
                    </div>          
                    <div class="swatch-cont" style="background:#06b6d4">
                        <input type="radio" class="swatch" name="swatch" value="#06b6d4">
                    </div>          
                    <div class="swatch-cont" style="background:#3b82f6">
                        <input type="radio" class="swatch" name="swatch" value="#3b82f6">
                    </div>
                </div>
            </div>
            <div class="btn-container">
                <a href="index.php?url=category/index" class="btn">Annuler</a>
                <button class="btn primary-btn" type="submit">Modifier la catégorie</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
