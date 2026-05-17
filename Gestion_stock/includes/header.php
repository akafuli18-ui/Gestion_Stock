<?php
if (!defined('APP_INIT')) {
    define('APP_INIT', true);
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Gestion de stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container-fluid py-2">
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <img src="assets/images/logo.svg" width="30" height="30" class="d-inline-block align-text-top me-2" alt="Logo">
                Gestion Stock
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <?php if ($userModel->isAuthenticated()): ?>
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Tableau de bord</a></li>
                        <li class="nav-item"><a class="nav-link" href="products.php">Produits</a></li>
                        <li class="nav-item"><a class="nav-link" href="invoices.php">Factures</a></li>
                        <li class="nav-item"><a class="nav-link" href="stock.php">Mouvements</a></li>
                        <?php if ($userModel->isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="users.php">Utilisateurs</a></li>
                        <?php endif; ?>
                    </ul>
                    <div class="d-flex align-items-center text-white">
                        <span class="me-3">Bonjour monsieur ou madame,<br>vous Etes connectes en tant que: <?= htmlspecialchars($_SESSION['user']['fullname'] ?? 'Utilisateur') ?></span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>
<main class="container py-4">
