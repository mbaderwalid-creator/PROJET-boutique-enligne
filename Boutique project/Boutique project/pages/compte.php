<?php
$pageTitle = 'Mon Compte — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';
Auth::requireLogin('../pages/login.php');

$client_id = $_SESSION['client_id'];

// Get client info
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

// Get orders with line counts
$stmt = $pdo->prepare("
    SELECT c.*, 
           COUNT(lc.id) AS nb_articles
    FROM commandes c
    LEFT JOIN lignes_commande lc ON c.id = lc.commande_id
    WHERE c.client_id = ?
    GROUP BY c.id
    ORDER BY c.date_commande DESC
");
$stmt->execute([$client_id]);
$commandes = $stmt->fetchAll();

// Detail lines if viewing a specific order
$detail_id = isset($_GET['commande']) ? (int)$_GET['commande'] : null;
$detail_lines = [];
if ($detail_id) {
    $stmt = $pdo->prepare("
        SELECT lc.*, p.nom AS produit_nom, p.image
        FROM lignes_commande lc
        LEFT JOIN produits p ON lc.produit_id = p.id
        WHERE lc.commande_id = ? AND (SELECT client_id FROM commandes WHERE id = ?) = ?
    ");
    $stmt->execute([$detail_id, $detail_id, $client_id]);
    $detail_lines = $stmt->fetchAll();
}

$statuts = [
    'en_attente' => 'En attente',
    'payee'      => 'Payée',
    'expediee'   => 'Expédiée',
    'livree'     => 'Livrée',
];
?>

<div class="container mt-4">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-lg-3 mb-4">
            <div class="filter-panel">
                <h6>Mon Compte</h6>
                <p style="font-size:.95rem;font-weight:500;"><?= htmlspecialchars($client['nom']) ?></p>
                <p style="font-size:.82rem;color:var(--muted);"><?= htmlspecialchars($client['email']) ?></p>
                <?php if ($client['telephone']): ?>
                    <p style="font-size:.82rem;color:var(--muted);">📞 <?= htmlspecialchars($client['telephone']) ?></p>
                <?php endif; ?>
                <?php if ($client['adresse']): ?>
                    <p style="font-size:.82rem;color:var(--muted);">📍 <?= nl2br(htmlspecialchars($client['adresse'])) ?></p>
                <?php endif; ?>
                <hr>
                <a href="logout.php" style="font-size:.82rem;color:var(--muted);">Se déconnecter</a>
            </div>
        </aside>

        <!-- Orders -->
        <div class="col-lg-9">
            <h2 class="section-title">Mes Commandes</h2>
            <div class="section-line"></div>

            <?php if (empty($commandes)): ?>
                <p style="color:var(--muted);">Vous n'avez pas encore passé de commande.</p>
                <a href="catalogue.php" class="btn-hero">Découvrir le catalogue</a>
            <?php else: ?>
                <?php foreach ($commandes as $cmd): ?>
                <div class="order-card">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <span class="order-id">Commande #<?= $cmd['id'] ?></span>
                            <br>
                            <small style="color:var(--muted);">
                                <?= date('d/m/Y à H:i', strtotime($cmd['date_commande'])) ?>
                                &nbsp;·&nbsp; <?= $cmd['nb_articles'] ?> article(s)
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge-statut statut-<?= $cmd['statut'] ?>">
                                <?= $statuts[$cmd['statut']] ?? $cmd['statut'] ?>
                            </span>
                            <strong><?= number_format($cmd['total'], 2) ?> MAD</strong>
                        </div>
                    </div>

                    <div class="mt-2 d-flex gap-2 flex-wrap">
                        <a href="?commande=<?= $cmd['id'] ?>"
                           style="font-size:.82rem;color:var(--warm);text-decoration:none;">
                            Voir le détail ↓
                        </a>
                        <a href="facture.php?commande=<?= $cmd['id'] ?>"
                           style="font-size:.82rem;color:var(--muted);text-decoration:none;">
                            📄 Facture PDF
                        </a>
                    </div>

                    <!-- Order detail lines (if selected) -->
                    <?php if ($detail_id == $cmd['id'] && !empty($detail_lines)): ?>
                    <div class="mt-3" style="border-top:1px solid var(--border);padding-top:14px;">
                        <?php foreach ($detail_lines as $line): ?>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <?php if ($line['image'] && file_exists('../uploads/' . $line['image'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($line['image']) ?>"
                                     style="width:40px;height:40px;object-fit:cover;border-radius:2px;">
                            <?php else: ?>
                                <div style="width:40px;height:40px;background:var(--warm-lt);border-radius:2px;display:flex;align-items:center;justify-content:center;">🛍</div>
                            <?php endif; ?>
                            <div style="flex:1;">
                                <span style="font-size:.9rem;font-weight:500;"><?= htmlspecialchars($line['produit_nom']) ?></span>
                                <br>
                                <small style="color:var(--muted);">
                                    <?= $line['quantite'] ?> × <?= number_format($line['prix_unitaire'], 2) ?> MAD
                                </small>
                            </div>
                            <strong style="font-size:.9rem;">
                                <?= number_format($line['quantite'] * $line['prix_unitaire'], 2) ?> MAD
                            </strong>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
