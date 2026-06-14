<?php


require_once __DIR__ . '/db.php';
startSession();

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;


function formatProduct(array $row): array {
    $colorImages = [];
    if (!empty($row['color_images'])) {
        $decoded = json_decode($row['color_images'], true);
        if (is_array($decoded)) $colorImages = $decoded;
    }
    return [
        'id'          => (int)$row['id'],
        'name'        => $row['name'],
        'category'    => $row['category'],
        'brand'       => $row['brand'],
        'price'       => (float)$row['price'],
        'oldPrice'    => $row['old_price'] ? (float)$row['old_price'] : null,
        'stock'       => (int)$row['stock'],
        'sizes'       => $row['sizes'] ? explode(',', $row['sizes']) : [],
        'image'       => $row['image'],
        'badge'       => $row['badge'],
        'description' => $row['description'],
        'rating'      => (float)$row['rating'],
        'reviews'     => (int)$row['reviews'],
        'colorImages' => $colorImages,
    ];
}

$db = getDB();

switch ($method) {

    // ── GET: fetch products ────────────────────────────────────────
    case 'GET':
        if ($id) {
            // Single product
            $stmt = $db->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if (!$row) {
                jsonResponse(['success' => false, 'error' => 'Product not found.'], 404);
            }
            jsonResponse(['success' => true, 'product' => formatProduct($row)]);
        }

        // Build query with optional filters
        $where  = [];
        $params = [];

        // Support both ?category= and ?cat= (used by frontend links)
        $cat = $_GET['category'] ?? $_GET['cat'] ?? '';
        if (!empty($cat)) {
            $where[]  = "category = ?";
            $params[] = $cat;
        }

        // Support both ?search= and ?q= (used by search bar)
        $q = $_GET['search'] ?? $_GET['q'] ?? '';
        if (!empty($q)) {
            $where[]  = "(name LIKE ? OR description LIKE ? OR brand LIKE ?)";
            $term     = '%' . $q . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        // Support ?sale=1 to show discounted products only
        if (!empty($_GET['sale'])) {
            $where[] = "old_price IS NOT NULL AND old_price > price";
        }

        $sql  = "SELECT * FROM products";
        if ($where) $sql .= " WHERE " . implode(' AND ', $where);
        $sql .= " ORDER BY id ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        jsonResponse([
            'success'  => true,
            'products' => array_map('formatProduct', $rows),
            'total'    => count($rows),
        ]);
        break;

    //create product
    case 'POST':
        $user = getCurrentUser();
        if (!$user || $user['role'] !== 'admin') {
            jsonResponse(['success' => false, 'error' => 'Admin access required.'], 403);
        }

        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $required = ['name', 'category', 'price'];
        foreach ($required as $field) {
            if (empty($body[$field])) {
                jsonResponse(['success' => false, 'error' => "Field '$field' is required."], 400);
            }
        }

        $sizes = is_array($body['sizes'] ?? null) ? implode(',', $body['sizes']) : ($body['sizes'] ?? '');

        $colorImagesJson = isset($body['colorImages']) && is_array($body['colorImages'])
            ? json_encode($body['colorImages'])
            : '[]';

        $stmt = $db->prepare("
            INSERT INTO products (name, category, brand, price, old_price, stock, sizes, image, badge, description, rating, reviews, color_images)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $body['name'],
            $body['category'],
            $body['brand']       ?? '',
            (float)$body['price'],
            isset($body['oldPrice']) ? (float)$body['oldPrice'] : null,
            (int)($body['stock'] ?? 0),
            $sizes,
            $body['image']       ?? '',
            $body['badge']       ?? '',
            $body['description'] ?? '',
            (float)($body['rating'] ?? 4.0),
            (int)($body['reviews'] ?? 0),
            $colorImagesJson,
        ]);
        $newId = $db->lastInsertId();

        $stmt2 = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt2->execute([$newId]);
        jsonResponse(['success' => true, 'product' => formatProduct($stmt2->fetch())], 201);
        break;

    // update product
    case 'PUT':
        $user = getCurrentUser();
        if (!$user || $user['role'] !== 'admin') {
            jsonResponse(['success' => false, 'error' => 'Admin access required.'], 403);
        }
        if (!$id) {
            jsonResponse(['success' => false, 'error' => 'Product ID required.'], 400);
        }

        $body  = json_decode(file_get_contents('php://input'), true) ?? [];
        $sizes = is_array($body['sizes'] ?? null) ? implode(',', $body['sizes']) : ($body['sizes'] ?? '');

        $colorImagesJson = isset($body['colorImages']) && is_array($body['colorImages'])
            ? json_encode($body['colorImages'])
            : null;

        $stmt = $db->prepare("
            UPDATE products SET
                name         = COALESCE(?, name),
                category     = COALESCE(?, category),
                brand        = COALESCE(?, brand),
                price        = COALESCE(?, price),
                old_price    = ?,
                stock        = COALESCE(?, stock),
                sizes        = COALESCE(?, sizes),
                image        = COALESCE(?, image),
                badge        = COALESCE(?, badge),
                description  = COALESCE(?, description),
                rating       = COALESCE(?, rating),
                reviews      = COALESCE(?, reviews),
                color_images = COALESCE(?, color_images)
            WHERE id = ?
        ");
        $stmt->execute([
            $body['name']        ?? null,
            $body['category']    ?? null,
            $body['brand']       ?? null,
            isset($body['price'])      ? (float)$body['price']    : null,
            isset($body['oldPrice'])   ? (float)$body['oldPrice'] : null,
            isset($body['stock'])      ? (int)$body['stock']      : null,
            $sizes ?: null,
            $body['image']       ?? null,
            $body['badge']       ?? null,
            $body['description'] ?? null,
            isset($body['rating'])   ? (float)$body['rating']  : null,
            isset($body['reviews'])  ? (int)$body['reviews']   : null,
            $colorImagesJson,
            $id,
        ]);

        $stmt2 = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt2->execute([$id]);
        $row = $stmt2->fetch();
        if (!$row) jsonResponse(['success' => false, 'error' => 'Product not found.'], 404);
        jsonResponse(['success' => true, 'product' => formatProduct($row)]);
        break;

    // remove product
    case 'DELETE':
        $user = getCurrentUser();
        if (!$user || $user['role'] !== 'admin') {
            jsonResponse(['success' => false, 'error' => 'Admin access required.'], 403);
        }
        if (!$id) {
            jsonResponse(['success' => false, 'error' => 'Product ID required.'], 400);
        }

        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            jsonResponse(['success' => false, 'error' => 'Product not found.'], 404);
        }
        jsonResponse(['success' => true, 'message' => 'Product deleted.']);
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
}
