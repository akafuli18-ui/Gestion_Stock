<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();
if (!$userModel->isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$editUser = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $userModel->create([
            'fullname' => trim($_POST['fullname'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'role' => trim($_POST['role'] ?? 'user'),
            'status' => isset($_POST['status']),
        ]);
        $message = 'Utilisateur créé avec succès.';
    }

    if ($action === 'update') {
        $userModel->update((int) $_POST['id'], [
            'fullname' => trim($_POST['fullname'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
            'role' => trim($_POST['role'] ?? 'user'),
            'status' => isset($_POST['status']),
        ]);
        $message = 'Utilisateur mis à jour.';
    }

    if ($action === 'delete') {
        $userModel->delete((int) $_POST['id']);
        $message = 'Utilisateur supprimé.';
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editUser = $userModel->find((int) $_GET['id']);
}

$users = $userModel->all();
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3">Gestion des utilisateurs</h1>
        <p class="text-muted">Créez, modifiez et supprimez les comptes du personnel.</p>
    </div>
</div>
<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="row gy-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Liste des utilisateurs</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Login</th>
                                <th>Rôle</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['fullname']) ?></td>
                                    <td><?= htmlspecialchars($user['username']) ?></td>
                                    <td><?= htmlspecialchars($user['role']) ?></td>
                                    <td><?= $user['status'] ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>' ?></td>
                                    <td class="text-end">
                                        <a href="users.php?action=edit&id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-primary me-2">Modifier</a>
                                        <?php if ($user['id'] !== $currentUser['id']): ?>
                                            <form class="d-inline" method="post" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><?= $editUser ? 'Modifier un utilisateur' : 'Ajouter un utilisateur' ?></h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
                    <?php if ($editUser): ?>
                        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-control" name="fullname" required value="<?= htmlspecialchars($editUser['fullname'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required value="<?= htmlspecialchars($editUser['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom d’utilisateur</label>
                        <input type="text" class="form-control" name="username" required value="<?= htmlspecialchars($editUser['username'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe <?= $editUser ? '(laisser vide si inchangé)' : '' ?></label>
                        <input type="password" class="form-control" name="password" <?= $editUser ? '' : 'required' ?>>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select class="form-select" name="role">
                            <option value="admin" <?= isset($editUser['role']) && $editUser['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
                            <option value="user" <?= isset($editUser['role']) && $editUser['role'] === 'user' ? 'selected' : '' ?>>Utilisateur</option>
                        </select>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="status" name="status" <?= isset($editUser['status']) && $editUser['status'] ? 'checked' : (!isset($editUser['status']) ? 'checked' : '') ?>>
                        <label class="form-check-label" for="status">Activer ce compte</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><?= $editUser ? 'Mettre à jour' : 'Ajouter' ?></button>
                    <?php if ($editUser): ?>
                        <a href="users.php" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
