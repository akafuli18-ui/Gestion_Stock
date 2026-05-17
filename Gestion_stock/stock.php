<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();
$movements = $productModel->getStockMovements();
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3">Historique des mouvements</h1>
        <p class="text-muted">Suivez toutes les entrées et sorties de stock avec le responsable et les notes associées.</p>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0">Mouvements de stock</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Type</th>
                        <th>Quantité</th>
                        <th>Responsable</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movements)): ?>
                        <tr><td colspan="6" class="text-center text-muted">Aucun mouvement enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($movements as $movement): ?>
                            <tr>
                                <td><?= htmlspecialchars($movement['created_at']) ?></td>
                                <td><?= htmlspecialchars($movement['product_name']) ?></td>
                                <td><?= $movement['type'] === 'exit' ? '<span class="badge bg-danger">Sortie</span>' : '<span class="badge bg-success">Entrée</span>' ?></td>
                                <td><?= intval($movement['quantity']) ?></td>
                                <td><?= htmlspecialchars($movement['user_name']) ?></td>
                                <td><?= htmlspecialchars($movement['notes']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
