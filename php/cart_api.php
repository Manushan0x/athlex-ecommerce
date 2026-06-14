<?php


require_once __DIR__ . '/db.php';
startSession();

$action = $_GET['action'] ?? 'get';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// fetch all products in one query
function getCartWithDetails(): array {
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) return [];

    $db  = getDB();
    $ids = array_unique(array_column(array_values($cart), 'productId'));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $db->prepare(
        "SELECT id, name, category, brand, price, old_price, stock, image, badge
         FROM products WHERE id IN ($placeholders)"
    );
    $stmt->execute($ids);
    $products = [];
    foreach ($stmt->fetchAll() as $row) {
        $products[(int)$row['id']] = $row;
    }

    $out = [];
    foreach ($cart as $key => $item) {
        $pid = (int)$item['productId'];
        if (!isset($products[$pid])) continue;
        $p = $products[$pid];
        $out[] = [
            'key'       => $key,
            'productId' => $pid,
            'qty'       => (int)$item['qty'],
            'size'      => $item['size'] ?? '',
            'product'   => [
                'id'       => $pid,
                'name'     => $p['name'],
                'category' => $p['category'],
                'brand'    => $p['brand'],
                'price'    => (float)$p['price'],
                'oldPrice' => $p['old_price'] ? (float)$p['old_price'] : null,
                'stock'    => (int)$p['stock'],
                'image'    => $p['image'],
                'badge'    => $p['badge'],
            ],
        ];
    }
    return $out;
}

function cartTotal(): float {
    return array_reduce(getCartWithDetails(), fn($s, $i) => $s + $i['product']['price'] * $i['qty'], 0.0);
}

function cartResponse(): void {
    $items = getCartWithDetails();
    jsonResponse([
        'success' => true,
        'cart'    => $items,
        'count'   => array_sum(array_column($items, 'qty')),
        'total'   => round(array_reduce($items, fn($s, $i) => $s + $i['product']['price'] * $i['qty'], 0.0), 2),
    ]);
}

switch ($action) {

    case 'get':
        cartResponse();
        break;

    case 'add':
        $body      = json_decode(file_get_contents('php://input'), true) ?? [];
        $productId = (int)($body['productId'] ?? 0);
        $qty       = max(1, (int)($body['qty'] ?? 1));
        $size      = trim($body['size'] ?? '');

        if (!$productId) jsonResponse(['success' => false, 'error' => 'Product ID required.'], 400);

        $db   = getDB();
        $stmt = $db->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product)             jsonResponse(['success' => false, 'error' => 'Product not found.'], 404);
        if ($product['stock'] < 1) jsonResponse(['success' => false, 'error' => 'Out of stock.'], 400);

        $key = $productId . ($size ? '_' . $size : '');
        if (isset($_SESSION['cart'][$key])) {
            $newQty = $_SESSION['cart'][$key]['qty'] + $qty;
            $_SESSION['cart'][$key]['qty'] = min($newQty, $product['stock']);
        } else {
            $_SESSION['cart'][$key] = ['productId' => $productId, 'qty' => min($qty, $product['stock']), 'size' => $size];
        }

        cartResponse();
        break;

    case 'update':
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $key  = $body['key'] ?? '';
        $qty  = (int)($body['qty'] ?? 0);

        if (!$key) jsonResponse(['success' => false, 'error' => 'Key required.'], 400);

        if ($qty < 1) {
            unset($_SESSION['cart'][$key]);
        } elseif (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['qty'] = $qty;
        }

        cartResponse();
        break;

    case 'remove':
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $key  = $body['key'] ?? '';
        unset($_SESSION['cart'][$key]);
        cartResponse();
        break;

    case 'clear':
        $_SESSION['cart'] = [];
        jsonResponse(['success' => true, 'cart' => [], 'count' => 0, 'total' => 0.0]);
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Unknown action.'], 400);
}
