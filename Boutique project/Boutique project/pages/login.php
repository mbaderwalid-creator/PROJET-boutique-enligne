<?php
$pageTitle = 'Connexion — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';

$error = '';
$redirect = $_GET['redirect'] ?? 'compte.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = Auth::login($_POST['email'] ?? '', $_POST['password'] ?? '', $pdo);
    if ($result['success']) {
        header('Location: ' . $redirect);
        exit;
    }
    $error = $result['message'];
}
?>

<div class="container mt-5">
    <div class="form-card">
        <h2>Connexion</h2>
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:24px;">
            Pas encore de compte ? <a href="register.php">Créer un compte</a>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger" style="font-size:.88rem;border-radius:2px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
