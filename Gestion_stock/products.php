<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();
$message = '';
$editProduct = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $productModel->create([
            'name' => trim($_POST['name'] ?? ''),
            'sku' => trim($_POST['sku'] ?? ''),
            'price' => (float) $_POST['price'],
            'quantity' => (int) $_POST['quantity'],
            'min_quantity' => (int) $_POST['min_quantity'],
            'description' => trim($_POST['description'] ?? ''),
        ]);
        $message = 'Produit ajouté avec succès.';
    }

    if ($action === 'update') {
        $productModel->update((int) $_POST['id'], [
            'name' => trim($_POST['name'] ?? ''),
            'sku' => trim($_POST['sku'] ?? ''),
            'price' => (float) $_POST['price'],
            'quantity' => (int) $_POST['quantity'],
            'min_quantity' => (int) $_POST['min_quantity'],
            'description' => trim($_POST['description'] ?? ''),
        ]);
        $message = 'Produit mis à jour.';
    }

    if ($action === 'delete') {
        $productModel->delete((int) $_POST['id']);
        $message = 'Produit supprimé.';
    }

    if ($action === 'stock') {
        $type = $_POST['movement_type'] ?? 'entry';
        $quantity = (int) $_POST['quantity'];
        if ($productModel->adjustStock((int) $_POST['id'], $quantity, $type, $currentUser['id'], trim($_POST['notes'] ?? ''))) {
            $message = $type === 'exit' ? 'Sortie de stock enregistrée.' : 'Entrée de stock enregistrée.';
        } else {
            $message = 'Impossible de mettre à jour le stock. Vérifiez la quantité disponible.';
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editProduct = $productModel->find((int) $_GET['id']);
}

$products = $productModel->all();
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3">Gestion des produits</h1>
        <p class="text-muted">Ajoutez des références, suivez les quantités et conservez l’historique des entrées/sorties.</p>
    </div>
</div>
<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="row gy-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Catalogue produit</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produit</th>
                                <th>Réfe.</th>
                                <th>Qté</th>
                                <th>PrixUnitaire</th>
                                <th>Minimum</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= htmlspecialchars($product['name']) ?></td>
                                    <td><?= htmlspecialchars($product['sku']) ?></td>
                                    <td><?= intval($product['quantity']) ?></td>
                                    <td><?= number_format($product['price'], 2, ',', ' ') ?> €</td>
                                    <td><?= intval($product['min_quantity']) ?></td>
                                    <td class="text-end">
                                        <a href="products.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary me-2">Éditer</a>
                                        <form class="d-inline" method="post" onsubmit="return confirm('Supprimer ce produit ?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><?= $editProduct ? 'Modifier le produit' : 'Ajouter un produit' ?></h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'create' ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-control" name="name" required value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Référence SKU</label>
                        <input type="text" class="form-control" name="sku" required value="<?= htmlspecialchars($editProduct['sku'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix unitaire (€)</label>
                        <input type="number" step="0.01" class="form-control" name="price" required value="<?= htmlspecialchars($editProduct['price'] ?? '0.00') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" class="form-control" name="quantity" required value="<?= htmlspecialchars($editProduct['quantity'] ?? '0') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seuil minimum</label>
                        <input type="number" class="form-control" name="min_quantity" required value="<?= htmlspecialchars($editProduct['min_quantity'] ?? '0') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><?= $editProduct ? 'Enregistrer' : 'Ajouter' ?></button>
                    <?php if ($editProduct): ?>
                        <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Entrée / sortie stock</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="stock">
                    <div class="mb-3">
                        <label class="form-label">Produit</label>
                        <select class="form-select" name="id" required>
                            <option value="">Choisir</option>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?> (<?= intval($product['quantity']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type de mouvement</label>
                        <select class="form-select" name="movement_type">
                            <option value="exit">Sortie</option>
                            <option value="entry">Entrée</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" class="form-control" name="quantity" required min="1" value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100">Mettre à jour le stock</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
