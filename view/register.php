<?php $js = "../view/js/auth.js"?>
<?php require_once "./view/_header.php"; ?>
<main class="register-container">
    <section class="presentation">
        <h2 id="presentation-title"><span>My</span>Tasks </h2>
        <article class="feature">
            <i class="fa-solid fa-bolt"></i>
            <div>
                <h3>Rapidité Absolue</h3>
                <p>Gérez vos tâches rapidement avec une interface fluide.</p>
            </div>
        </article>
        <article class="feature">
            <i class="fa-solid fa-brain"></i>
            <div>
                <h3>Focus Créatif</h3>
                <p>Un design minimaliste pour améliorer votre concentration.</p>
            </div>
        </article>
        <article class="feature">
            <i class="fa-solid fa-cloud"></i>
            <div>
                <h3>Synchronisation</h3>
                <p>Accédez à vos données partout.</p>
            </div>
        </article>
        <p class="quote-text">"L'outil indispensable pour transformer mes idées en actions concrètes"</p>
    </section>
    <section class="form-section">
        <div>
            <h2 id="form-title">Créer un compte</h2>
            <p>Rejoignez MyTasks et commencez à organiser votre succès dès aujourd'hui.</p>
        </div>
        <form action="index.php?url=auth/register" method="post">
            <div class="row">
                <div class="input-container">
                    <label for="firstName">PRÉNOM</label>
                    <input id="firstName" name="firstName" type="text" 
                    value="<?= htmlspecialchars($data['firstName'] ?? '') ?>"
                    placeholder="Prénom" required autocomplete="off">
                    <?php if (isset($errors['firstName'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['firstName'])?></p>
                    <?php endif; ?>
                </div>
                <div class="input-container">
                    <label for="lastName">NOM</label>
                    <input id="lastName" name="lastName" type="text" 
                    value="<?= htmlspecialchars($data['lastName'] ?? '') ?>"
                    placeholder="Nom" required autocomplete="off">
                    <?php if (isset($errors['lastName'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['lastName'])?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="input-container">
                <label for="pseudo">PSEUDO</label>
                <input id="pseudo" name="pseudo" type="text" 
                value="<?= htmlspecialchars($data['pseudo'] ?? '') ?>"
                placeholder="Pseudo (Nom utilisateur)"  required autocomplete="off">
                <?php if (isset($errors['pseudo'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['pseudo']) ?></p>
                <?php endif; ?>
            </div>
            <div class="input-container">
                <div class="password-label">
                    <label for="password">MOT DE PASSE</label>
                    <i class="eye fa-solid fa-eye-slash"></i>
                </div>
                <input id="password" name="password" type="password" 
                placeholder="Mot de passe" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['password']) ?></p>
                <?php endif; ?>
            </div>
            <div class="input-container">
                <div class="password-label">
                    <label for="confirmation">CONFIRMATION MOT DE PASSE</label>
                    <i class="eye fa-solid fa-eye-slash"></i>
                </div>
                <input id="confirmation" name="confirmation" type="password" 
                placeholder="Confirmation du mot de passe" required>
                <?php if (isset($errors['confirmation'])): ?>
                    <p class="error"><?= htmlspecialchars($errors['confirmation']) ?></p>
                <?php endif; ?>
            </div>
            <button class="btn primary-btn" type="submit">S'inscrire maintenant</button>
            <?php if (isset($errors['global'])): ?>
                <p class="error"><?= htmlspecialchars($errors['global']) ?></p>
            <?php endif?>
        </form>
        <p>
            Déjà un compte ?
            <a href="index.php?url=auth/login">Se connecter</a>
        </p>
    </section>
</main>
</body>
</html>