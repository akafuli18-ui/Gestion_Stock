<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();

$totalUsers = $db->getPdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalProducts = $db->getPdo()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalInvoices = $db->getPdo()->query('SELECT COUNT(*) FROM invoices')->fetchColumn();
$totalMovements = $db->getPdo()->query('SELECT COUNT(*) FROM stock_movements')->fetchColumn();
$lastProducts = $productModel->all();
$lowStockProducts = $db->getPdo()->query('SELECT * FROM products WHERE quantity <= min_quantity ORDER BY quantity ASC LIMIT 5')->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="mb-1"><?= intval($totalProducts) ?></h2>
                        <p class="text-muted mb-1">Produits</p>
                    </div>
                    <span class="badge bg-success p-2">Stock</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="mb-1"><?= intval($totalInvoices) ?></h2>
                        <p class="text-muted mb-0">Factures</p>
                    </div>
                    <span class="badge bg-warning text-dark p-2">Ventes</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="mb-1"><?= intval($totalUsers) ?></h2>
                        <p class="text-muted mb-0">Utilisateurs</p>
                    </div>
                    <span class="badge bg-info text-dark p-2">Equipe</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="mb-1"><?= intval($totalMovements) ?></h2>
                        <p class="text-muted mb-0">Mouvements</p>
                    </div>
                    <span class="badge bg-secondary p-2">Historique</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($lowStockProducts)): ?>
    <div class="row gy-4 mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Produits en rupture ou seuil critique</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Produit</th>
                                    <th>Quantité</th>
                                    <th>Seuil</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= intval($product['quantity']) ?></td>
                                        <td><?= intval($product['min_quantity']) ?></td>
                                        <td><a href="products.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary">Mettre à jour</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<div class="row gy-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Derniers produits ajoutés</h5>
            </div>
            <div class="card-body">
                <?php if (empty($lastProducts)): ?>
                    <p class="text-muted">Aucun produit pour le moment.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Référence</th>
                                    <th>Quantité</th>
                                    <th>Prix</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($lastProducts, 0, 8) as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['sku']) ?></td>
                                        <td><?= intval($product['quantity']) ?></td>
                                        <td><?= number_format($product['price'], 2, ',', ' ') ?> €</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Conseils de gestion</h5>
            </div>
            <div class="card-body text-muted">
                <p>Utilisez la section Produits pour mettre à jour les quantités et suivre les niveaux minimums.</p>
                <p>Créez des factures dans Factures pour sortir automatiquement les références du stock.</p>
                <p>Le tableau Mouvements conserve l’état de sortie et les entrées de stock réalisées.</p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
