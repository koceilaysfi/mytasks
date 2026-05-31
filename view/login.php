<?php $js = "../view/js/auth.js"?>
<?php require_once "./view/_header.php"; ?>
<div class="login-container" >
    <div class="card" >
        <h2>MyTasks</h2>
        <p>Le moteur de votre productivité</p>
        <?php if (isset($errors['global'])): ?>
            <p class="error"><?= htmlspecialchars($errors['global']) ?></p>
        <?php endif; ?>
    
        <form method="POST" action="index.php?url=auth/login">
            <div class="input-container">
                <label for="pseudo">PSEUDO</label>
                <input type="text" id="pseudo" name="pseudo"
                       value="<?= htmlspecialchars($data['pseudo'] ?? '') ?>"
                       placeholder="Nom d'utilisateur" require autocomplete="off">
                <?php if (isset($errors['pseudo'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['pseudo']) ?></p>
                <?php endif; ?>
            </div>

            <div class="input-container">
                <div class="password-label">
                    <label for="password">MOT DE PASSE</label>
                    <i class="eye fa-solid fa-eye-slash"></i>
                </div>
                <input type="password" id="password" name="password" 
                    placeholder="Mot de passe" require>
                <?php if (isset($errors['password'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['password']) ?></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn primary-btn">
                Se connecter
            </button>
        </form>        
        <p>
            Pas encore de compte ?
            <a href="index.php?url=auth/register">S'inscrire</a>
        </p>
    </div>
</div>
</body>
</html>
