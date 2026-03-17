<?php
/**
 * facture.php — HTML invoice (print-friendly)
 * Can be printed or saved as PDF from browser
 */
require_once '../config/database.php';
require_once '../includes/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

Auth::requireLogin('login.php');
$client_id   = $_SESSION['client_id'];
$commande_id = (int)($_GET['commande'] ?? 0);

if (!$commande_id) { header('Location: compte.php'); exit; }

// Fetch order (must belong to client)
$stmt = $pdo->prepare("
    SELECT c.*, cl.nom AS client_nom, cl.email, cl.adresse, cl.telephone
    FROM commandes c
    JOIN clients cl ON c.client_id = cl.id
    WHERE c.id = ? AND c.client_id = ?
");
$stmt->execute([$commande_id, $client_id]);
$commande = $stmt->fetch();
if (!$commande) { header('Location: compte.php'); exit; }

// Fetch lines
$stmt = $pdo->prepare("
    SELECT lc.*, p.nom AS produit_nom
    FROM lignes_commande lc
    LEFT JOIN produits p ON lc.produit_id = p.id
    WHERE lc.commande_id = ?
");
$stmt->execute([$commande_id]);
$lines = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture #<?= $commande_id ?> — BoutiqueXO</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --warm:#c8a96e; --charcoal:#1a1a1a; --border:#e8e2d9; --cream:#f9f5f0; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; color: var(--charcoal); background: #fff; padding: 40px; font-size: 14px; }
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; }
        .brand-x { color: var(--warm); }
        .invoice-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--warm); }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .meta-box { background: var(--cream); border-radius: 3px; padding: 16px 20px; }
        .meta-box h6 { font-size: .72rem; text-transform: uppercase; letter-spacing: 1.5px; color: #888; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead th { border-bottom: 2px solid var(--charcoal); padding: 10px 8px; font-size:.75rem; text-transform:uppercase; letter-spacing:1px; color:#888; font-weight:400; text-align:left; }
        tbody td { padding: 10px 8px; border-bottom: 1px solid var(--border); }
        .total-row td { font-weight: 700; font-family: 'Playfair Display', serif; font-size: 1.1rem; border-top: 2px solid var(--charcoal); border-bottom: none; }
        .text-right { text-align: right; }
        .footer-note { text-align: center; font-size: .8rem; color: #aaa; margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border); }
        .btn-print { display: inline-block; background: var(--charcoal); color: #fff; padding: 10px 24px; border-radius: 2px; text-decoration: none; font-size: .85rem; margin-bottom: 24px; cursor: pointer; border: none; }
        .btn-back { display: inline-block; color: #888; text-decoration: none; font-size: .82rem; margin-left: 16px; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="no-print" style="margin-bottom:20px;">
    <button class="btn-print" onclick="window.print()">🖨️ Imprimer / Sauvegarder PDF</button>
    <a href="compte.php" class="btn-back">← Retour</a>
</div>

<div class="invoice-header">
    <div>
        <div class="brand"><span class="brand-x">X</span>O boutique</div>
        <p style="font-size:.82rem;color:#888;margin-top:4px;">votre-adresse@boutique.ma · +212 6 00 00 00 00</p>
    </div>
    <div style="text-align:right;">
        <div class="invoice-title">FACTURE</div>
        <p style="font-size:.85rem;color:#888;margin-top:4px;">N° <?= str_pad($commande_id, 6, '0', STR_PAD_LEFT) ?></p>
        <p style="font-size:.85rem;color:#888;">Date : <?= date('d/m/Y', strtotime($commande['date_commande'])) ?></p>
    </div>
</div>

<div class="meta">
    <div class="meta-box">
        <h6>Facturé à</h6>
        <strong><?= htmlspecialchars($commande['client_nom']) ?></strong><br>
        <?= htmlspecialchars($commande['email']) ?><br>
        <?php if ($commande['telephone']): ?><?= htmlspecialchars($commande['telephone']) ?><br><?php endif; ?>
        <?php if ($commande['adresse']): ?><?= nl2br(htmlspecialchars($commande['adresse'])) ?><?php endif; ?>
    </div>
    <div class="meta-box">
        <h6>Commande</h6>
        Référence : <strong>#<?= str_pad($commande_id, 6, '0', STR_PAD_LEFT) ?></strong><br>
        Date : <?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?><br>
        Statut : <?= ucfirst(str_replace('_', ' ', $commande['statut'])) ?>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Désignation</th>
            <th class="text-right">Prix unitaire</th>
            <th class="text-right">Quantité</th>
            <th class="text-right">Sous-total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as $line): ?>
        <tr>
            <td><?= htmlspecialchars($line['produit_nom']) ?></td>
            <td class="text-right"><?= number_format($line['prix_unitaire'], 2) ?> MAD</td>
            <td class="text-right"><?= $line['quantite'] ?></td>
            <td class="text-right"><?= number_format($line['quantite'] * $line['prix_unitaire'], 2) ?> MAD</td>
        </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="3" class="text-right">Total TTC</td>
            <td class="text-right"><?= number_format($commande['total'], 2) ?> MAD</td>
        </tr>
    </tbody>
</table>

<p style="font-size:.82rem;color:#888;">Paiement à réception · TVA incluse</p>

<div class="footer-note">
    Merci pour votre confiance — BoutiqueXO<br>
    Pour toute question : contact@boutique.ma
</div>
</body>
</html>
