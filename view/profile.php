<?php
if (!isset($userData)
    || !isset($userTasks)
    || !isset($nmembDoneTasks)
    || !isset($nmembTasksTodo)
    || !isset($urgentTasks)
    || !isset($normalTasks)
) {
    require "./view/error_sql.php";
    exit;
}
?>
<?php $js = "../view/js/profile.js"?>
<?php require_once "./view/_header.php"; ?>
<main class="container profil-container">
    <h1>Mon profil</h1>
    <p>
        Gérez votre compte et suivez votre productivité.
    </p>
    <div>
        <div class="card">
            <div class="page-header">
                <div class="profil-img">
                    <?= strtoupper(mb_substr($userData['PRENOM'] ?? '?', 0, 1))
                    .strtoupper(mb_substr($userData['NOM'] ?? '?', 0, 1)) ?>
                </div>
                <div>
                    <h2>Informations personnelles</h2>
                    <p>Détails de votre compte utilisateur</p>
                </div>
            </div>
            <div class="infos-personal">
                <div class="input-container">
                    <label>Nom</label>
                    <h3><?= htmlspecialchars($userData['NOM']) ?></h3>
                </div>
                <div class="input-container">
                    <label>Prénom</label>
                    <h3><?= htmlspecialchars($userData['PRENOM']) ?></h3>
                </div>
                <div class="input-container">
                    <label>Pseudo</label>
                    <h3>@<?= htmlspecialchars($userData['PSEUDO']) ?></h3>
                </div>
                <a href="index.php?url=user/delete/<?= $userData['UTILISATEUR_ID'] ?>"
                    class="btn delete-btn delete-link"                    
                >
                    Supprimer le compte
                </a>
            </div>
        </div>
        <div class="infos-tasks-container">
            <div class="card info-tasks">
                <label>TÂCHES TERMINÉES</label>
                <p><?= htmlspecialchars($nmembDoneTasks) ?></p>
            </div>
            <div class="card info-tasks">
                <label>TÂCHES EN ATTENTE</label>
                <p><?= htmlspecialchars($nmembTasksTodo) ?></p>
                <span class="urgent">IMPORTANT: <?= htmlspecialchars($urgentTasks) ?></span>
                <span class="normal">NORMAL: <?= htmlspecialchars($normalTasks) ?></span>
            </div>
        </div>
    </div>
</main>
</body>
</html>
