<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();

$invoice = null;
$items = [];

if (isset($_GET['id'])) {
    $invoice = $invoiceModel->find((int) $_GET['id']);
}

if (!$invoice) {
    header('Location: invoices.php');
    exit;
}

$items = $invoiceModel->getItems((int) $invoice['id']);
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3">Détail facture #<?= $invoice['id'] ?></h1>
        <p class="text-muted">Client : <?= htmlspecialchars($invoice['customer_name']) ?></p>
    </div>
    <a href="invoices.php" class="btn btn-outline-primary">Retour aux factures</a>
</div>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <strong>Émis par</strong>
                <p class="mb-0"><?= htmlspecialchars($invoice['user_name']) ?></p>
            </div>
            <div class="col-md-3 mb-3">
                <strong>Date</strong>
                <p class="mb-0"><?= htmlspecialchars($invoice['created_at']) ?></p>
            </div>
            <div class="col-md-3 mb-3">
                <strong>Total</strong>
                <p class="mb-0"><?= number_format((float) ($invoice['total_amount'] ?? 0), 2, ',', ' ') ?> €</p>
            </div>
        </div>
    </div>
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0">Articles de la facture</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= number_format($item['price'], 2, ',', ' ') ?> €</td>
                            <td><?= intval($item['quantity']) ?></td>
                            <td><?= number_format($item['total'], 2, ',', ' ') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
