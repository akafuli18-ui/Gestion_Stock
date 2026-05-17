<?php
require_once 'config.php';
$currentUser = $userModel->requireAuth();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $items = [];
    $productIds = $_POST['product_id'] ?? [];
    $prices = $_POST['price'] ?? [];
    $quantities = $_POST['quantity'] ?? [];

    foreach ($productIds as $index => $productId) {
        $productId = (int) $productId;
        $quantity = (int) ($quantities[$index] ?? 0);
        $price = (float) ($prices[$index] ?? 0);

        if ($productId > 0 && $quantity > 0) {
            $items[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $price,
            ];
        }
    }

    if (!empty($items)) {
        if ($invoiceModel->create(['customer_name' => trim($_POST['customer_name'] ?? ''), 'items' => $items], $currentUser['id'])) {
            $message = 'Facture enregistrée et stock mis à jour.';
        } else {
            $message = 'Échec : vérifiez les quantités et les produits.';
        }
    }
}

$invoices = $invoiceModel->all();
$products = $productModel->all();
?>
<?php include 'includes/header.php'; ?>
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3">Facturation</h1>
        <p class="text-muted">Créez une facture et générez une sortie automatique du stock.</p>
    </div>
</div>
<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<div class="row gy-4">
    <div class="col-xl-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Nouvelle facture</h5>
            </div>
            <div class="card-body">
                <form method="post" id="invoiceForm">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label">Client</label>
                        <input type="text" class="form-control" name="customer_name" required placeholder="Nom du client">
                    </div>
                    <div id="invoiceLines">
                        <div class="invoice-line row gx-2 align-items-end mb-3">
                            <div class="col-6">
                                <label class="form-label">Produit</label>
                                <select class="form-select" name="product_id[]" required>
                                    <option value="">Sélectionner</option>
                                    <?php foreach ($products as $product): ?>
                                        <option value="<?= $product['id'] ?>" data-price="<?= $product['price'] ?>"><?= htmlspecialchars($product['name']) ?> (<?= intval($product['quantity']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-3">
                                <label class="form-label">Quantité</label>
                                <input type="number" class="form-control" name="quantity[]" required min="1" value="1">
                            </div>
                            <div class="col-3">
                                <label class="form-label">Prix</label>
                                <input type="number" step="0.01" class="form-control" name="price[]" required value="0.00">
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mb-3" id="addLine">Ajouter une ligne</button>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-muted">Total facture</div>
                        <strong id="invoiceTotal">0.00 €</strong>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Valider la facture</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0">Factures récentes</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Émis par</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices as $invoice): ?>
                                <tr>
                                    <td><?= $invoice['id'] ?></td>
                                    <td><?= htmlspecialchars($invoice['customer_name']) ?></td>
                                    <td><?= htmlspecialchars($invoice['user_name']) ?></td>
                                    <td><?= number_format((float) ($invoice['total_amount'] ?? 0), 2, ',', ' ') ?> €</td>
                                    <td><?= htmlspecialchars($invoice['created_at']) ?></td>
                                    <td class="text-end">
                                        <a href="view_invoice.php?id=<?= $invoice['id'] ?>" class="btn btn-sm btn-outline-secondary">Détail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
