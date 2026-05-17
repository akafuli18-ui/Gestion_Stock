<?php
require_once 'config.php';
$userModel->ensureAdmin();
$alert = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($userModel->login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    }

    $alert = 'Identifiants invalides ou compte désactivé.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Connexion Gestion de stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex align-items-center justify-content-center min-vh-100 py-4">
    <div class="card shadow-sm border-0 w-100" style="max-width: 420px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <img src="assets/images/logo.svg" width="56" alt="Logo">
                <h2 class="mt-3">Logiciel de Gestion de stock</h2>
                <p class="text-muted">Bienvenue sur le site officiel de Gestion Destinho Business <br>
                Connectez-vous pour beneficier de nos services </p>
            </div>

            <?php if ($alert): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($alert) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label">Nom d’utilisateur</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Se connecter</button>
            </form>

            <div class="mt-4 text-center text-muted small">

            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
