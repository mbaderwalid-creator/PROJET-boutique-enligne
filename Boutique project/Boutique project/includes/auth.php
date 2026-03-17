<?php
if (session_status() === PHP_SESSION_NONE) session_start();

class Auth {

    public static function login($email, $password, $pdo) {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch();

        if ($client && password_verify($password, $client['mot_de_passe'])) {
            $_SESSION['client_id']  = $client['id'];
            $_SESSION['client_nom'] = $client['nom'];
            return ['success' => true];
        }
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect.'];
    }

    public static function register($nom, $email, $password, $adresse, $telephone, $pdo) {
        // Check duplicate
        $stmt = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO clients (nom, email, mot_de_passe, adresse, telephone) VALUES (?,?,?,?,?)");
        $stmt->execute([$nom, $email, $hash, $adresse, $telephone]);

        $id = $pdo->lastInsertId();
        $_SESSION['client_id']  = $id;
        $_SESSION['client_nom'] = $nom;
        return ['success' => true];
    }

    public static function logout() {
        unset($_SESSION['client_id'], $_SESSION['client_nom']);
    }

    public static function isLoggedIn() {
        return !empty($_SESSION['client_id']);
    }

    public static function requireLogin($redirect = 'login.php') {
        if (!self::isLoggedIn()) {
            header("Location: $redirect");
            exit;
        }
    }
}
?>
