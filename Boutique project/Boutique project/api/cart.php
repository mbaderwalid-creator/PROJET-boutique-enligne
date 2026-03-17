<?php
/**
 * api/cart.php — AJAX cart handler
 */
require_once '../config/database.php';
require_once '../includes/cart.php';
require_once '../includes/promo.php';

header('Content-Type: application/json');

$action     = $_POST['action'] ?? '';
$produit_id = (int)($_POST['produit_id'] ?? 0);
$quantite   = (int)($_POST['quantite']   ?? 1);

function cartResponse($extra = []) {
    global $pdo;
    Cart::init();
    $reduction = Promo::getActiveReduction();
    $total_before = Cart::getTotal($pdo);
    $total        = Cart::getTotal($pdo, $reduction);
    $items        = Cart::getItems($pdo);

    return array_merge([
        'success'      => true,
        'cart_count'   => Cart::count(),
        'total_before' => $total_before,
        'total'        => $total,
        'items'        => $items,
    ], $extra);
}

switch ($action) {
    case 'add':
        $result = Cart::add($produit_id, $quantite, $pdo);
        if ($result['success']) {
            echo json_encode(cartResponse(['message' => $result['message']]));
        } else {
            echo json_encode($result);
        }
        break;

    case 'update':
        $result = Cart::update($produit_id, $quantite, $pdo);
        if ($result['success']) {
            echo json_encode(cartResponse(['message' => $result['message']]));
        } else {
            echo json_encode($result);
        }
        break;

    case 'remove':
        Cart::remove($produit_id);
        echo json_encode(cartResponse(['message' => 'Produit retiré.']));
        break;

    case 'promo':
        $code   = trim($_POST['code'] ?? '');
        $result = Promo::applyToSession($code);
        if ($result['valid']) {
            echo json_encode(cartResponse([
                'message'   => 'Code appliqué.',
                'reduction' => $result['reduction'],
                'code'      => $result['code'],
            ]));
        } else {
            echo json_encode(['success' => false, 'message' => $result['message']]);
        }
        break;

    case 'count':
        Cart::init();
        echo json_encode(['count' => Cart::count()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action inconnue.']);
}
?>
