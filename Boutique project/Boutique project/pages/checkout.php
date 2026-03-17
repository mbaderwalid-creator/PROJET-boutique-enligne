<?php
$pageTitle = 'Commande — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';
require_once '../includes/promo.php';
Auth::requireLogin('../pages/login.php');

$client_id = $_SESSION['client_id'];
$items     = Cart::getItems($pdo);
$reduction = Promo::getActiveReduction();
$total     = Cart::getTotal($pdo, $reduction);
$error     = '';

if (empty($items)) {
    header('Location: panier.php');
    exit;
}

// Fetch client info for prefill
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        // Create order
        $stmt = $pdo->prepare("INSERT INTO commandes (client_id, total, statut) VALUES (?, ?, 'en_attente')");
        $stmt->execute([$client_id, $total]);
        $commande_id = $pdo->lastInsertId();

        // Insert lines & reduce stock
        $stmtLine  = $pdo->prepare("INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?,?,?,?)");
        $stmtStock = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ? AND stock >= ?");

        foreach ($items as $item) {
            $stmtLine->execute([$commande_id, $item['id'], $item['quantite'], $item['prix']]);
            $rows = $stmtStock->execute([$item['quantite'], $item['id'], $item['quantite']]);
            if ($stmtStock->rowCount() === 0) {
                throw new Exception("Stock insuffisant pour : " . $item['nom']);
            }
        }

        $pdo->commit();
        Cart::clear();
        Promo::clearFromSession();
        header("Location: compte.php?commande=$commande_id&success=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>

<div class="container mt-4" style="max-width:780px;">
    <h2 class="section-title">Finaliser la commande</h2>
    <div class="section-line"></div>

    <?php if ($error): ?>
        <div class="alert alert-danger" style="border-radius:2px;font-size:.88rem;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row g-4">
            <!-- Order recap -->
            <div class="col-md-7">
                <div class="filter-panel">
                    <h6>Récapitulatif</h6>
                    <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2 py-2"
                         style="border-bottom:1px solid var(--border);">
                        <div>
                            <span style="font-size:.9rem;font-weight:500;"><?= htmlspecialchars($item['nom']) ?></span>
                            <br>
                            <small style="color:var(--muted);"><?= $item['quantite'] ?> × <?= number_format($item['prix'], 2) ?> MAD</small>
                        </div>
                        <strong><?= number_format($item['sous_total'], 2) ?> MAD</strong>
                    </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between mt-3">
                        <span>Total <?php if($reduction>0): ?><small style="color:green;">(−<?=$reduction?>%)</small><?php endif;?></span>
                        <strong style="font-family:'Playfair Display',serif;font-size:1.1rem;"><?= number_format($total, 2) ?> MAD</strong>
                    </div>
                </div>
            </div>

            <!-- Confirm -->
            <div class="col-md-5">
                <div class="cart-summary">
                    <h5>Adresse de livraison</h5>
                    <p style="font-size:.9rem;color:var(--muted);"><?= nl2br(htmlspecialchars($client['adresse'] ?? '—')) ?></p>
                    <p style="font-size:.85rem;color:var(--muted);">
                        Pour modifier votre adresse, <a href="compte.php">accédez à votre compte</a>.
                    </p>
                    <hr>
                    <p style="font-size:.82rem;color:var(--muted);">
                        En passant commande, vous acceptez nos conditions générales de vente.
                    </p>
                    <button type="submit" class="btn-checkout">
                        Confirmer la commande →
                    </button>
                    <a href="panier.php" class="d-block text-center mt-2"
                       style="font-size:.82rem;color:var(--muted);">← Retour au panier</a>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
