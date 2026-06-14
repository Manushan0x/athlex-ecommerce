<?php


require_once __DIR__ . '/db.php';
startSession();

$action = $_GET['action'] ?? 'get';
$user   = getCurrentUser();

if (!$user) jsonResponse(['success' => false, 'error' => 'Login required.'], 401);

$db = getDB();

switch ($action) {
    case 'get':
        $stmt = $db->prepare("
            SELECT p.id, p.name, p.category, p.brand, p.price, p.old_price, p.image, p.badge, p.rating, p.reviews, p.stock
            FROM wishlist w JOIN products p ON w.product_id = p.id
            WHERE w.user_id = ?
        ");
        $stmt->execute([$user['id']]);
        $items = $stmt->fetchAll();
        $formatted = array_map(fn($r) => [
            'id'       => (int)$r['id'],
            'name'     => $r['name'],
            'category' => $r['category'],
            'brand'    => $r['brand'],
            'price'    => (float)$r['price'],
            'oldPrice' => $r['old_price'] ? (float)$r['old_price'] : null,
            'image'    => $r['image'],
            'badge'    => $r['badge'],
            'rating'   => (float)$r['rating'],
            'reviews'  => (int)$r['reviews'],
            'stock'    => (int)$r['stock'],
        ], $items);
        jsonResponse(['success' => true, 'wishlist' => $formatted, 'ids' => array_column($formatted, 'id')]);
        break;

    case 'toggle':
        $body      = json_decode(file_get_contents('php://input'), true) ?? [];
        $productId = (int)($body['productId'] ?? 0);
        if (!$productId) jsonResponse(['success' => false, 'error' => 'Product ID required.'], 400);

        $check = $db->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND product_id = ?");
        $check->execute([$user['id'], $productId]);

        if ($check->fetch()) {
            $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$user['id'], $productId]);
            jsonResponse(['success' => true, 'added' => false, 'message' => 'Removed from wishlist.']);
        } else {
            $db->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$user['id'], $productId]);
            jsonResponse(['success' => true, 'added' => true, 'message' => 'Added to wishlist.']);
        }
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Unknown action.'], 400);
}
