<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/view/style/main.css">
    <link rel="icon" href="../view/assets/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>MyTasks</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../view/js/_header.js" type="module"></script>
    <?php if (isset($js)): ?>
    <script src=<?= $js ?> type="module" ></script>
    <?php endif;?>    
</head>
<body>
    <?php if (isset($_SESSION['userId'])): ?>
    <header>
        <nav class="nav-bar">
            <a class="brand" href="index.php?url=home/index">MyTasks</a>
            <div class="nav-links-container">
                <ul class="nav-links">
                    <li>
                        <a href="index.php?url=home/index">Dashboard</a>
                    </li>
                    <li>
                        <a href="index.php?url=category/index">Catégories</a>
                    </li>
                </ul>
                <ul class="nav-links">
                    <li>
                        <a href="index.php?url=user/profile">Profil</a>
                    </li>
                    <li>
                        <a class="logout-link" href="index.php?url=auth/logout">Déconnexion</a>
                    </li>
                </ul>
            </div>
            
        </nav>
    </header>
    <?php endif; ?>


    