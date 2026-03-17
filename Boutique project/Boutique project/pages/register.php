<?php
$pageTitle = 'Inscription — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom']       ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';
    $adresse   = trim($_POST['adresse']   ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if ($password !== $password2) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit faire au moins 6 caractères.';
    } else {
        $result = Auth::register($nom, $email, $password, $adresse, $telephone, $pdo);
        if ($result['success']) {
            header('Location: compte.php');
            exit;
        }
        $error = $result['message'];
    }
}
?>

<div class="container mt-5">
    <div class="form-card" style="max-width:540px;">
        <h2>Créer un compte</h2>
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:24px;">
            Déjà inscrit ? <a href="login.php">Se connecter</a>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="font-size:.88rem;border-radius:2px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" name="nom" class="form-control" required
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirmer *</label>
                    <input type="password" name="password2" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Adresse de livraison</label>
                    <textarea name="adresse" class="form-control" rows="2"><?= htmlspecialchars($_POST['adresse'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="telephone" class="form-control"
                           value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
                </div>
                <div class="col-12 mt-2">
                    <button type="submit" class="btn-submit">Créer mon compte</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
