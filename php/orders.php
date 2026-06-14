<?php


require_once __DIR__ . '/db.php';
startSession();

$method = $_SERVER['REQUEST_METHOD'];
$user   = getCurrentUser();
$db     = getDB();

switch ($method) {

    case 'POST':
        // Place a new order
        $body    = json_decode(file_get_contents('php://input'), true) ?? [];
        $items   = $body['items']   ?? [];
        $total   = $body['total']   ?? 0;

        if (empty($items)) {
            jsonResponse(['success' => false, 'error' => 'Cart is empty.'], 400);
        }

        
        $addrFields = $body['address'] ?? [];
        $addressJson = is_array($addrFields)
            ? json_encode($addrFields)
            : json_encode(['raw' => $addrFields]);

        // Contact info
        $contact = [
            'firstName' => $body['firstName'] ?? '',
            'lastName'  => $body['lastName']  ?? '',
            'email'     => $body['email']     ?? '',
            'phone'     => $body['phone']     ?? '',
        ];

        $orderId = 'ATH-' . time() . rand(100, 999);
        $userId  = $user ? $user['id'] : null;

  
        $fullAddress = json_encode([
            'contact' => $contact,
            'address' => is_array($addrFields) ? $addrFields : ['raw' => $addrFields],
        ]);

        $stmt = $db->prepare("
            INSERT INTO orders (id, user_id, items, total, address)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$orderId, $userId, json_encode($items), (float)$total, $fullAddress]);

        jsonResponse(['success' => true, 'orderId' => $orderId], 201);
        break;

    case 'GET':
        if (!$user) {
            jsonResponse(['success' => false, 'error' => 'Login required.'], 401);
        }

        if (isset($_GET['all']) && $user['role'] === 'admin') {
            
            $rows = $db->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
        } else {
            
            $stmt = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$user['id']]);
            $rows = $stmt->fetchAll();
        }

        $orders = array_map(function($row) {
            
            $rawAddr = $row['address'];
            $decoded = json_decode($rawAddr, true);
            $contact = [];
            $address = [];
            if (is_array($decoded) && isset($decoded['contact'])) {
                $contact = $decoded['contact'];
                $address = $decoded['address'] ?? [];
                
                $addrParts = array_filter([
                    $address['street']     ?? '',
                    $address['street2']    ?? '',
                    $address['city']       ?? '',
                    $address['district']   ?? '',
                    $address['province']   ?? '',
                    $address['postcode']   ?? '',
                    $address['country']    ?? '',
                ]);
                $addrString = implode(', ', $addrParts);
            } else {
                $addrString = $rawAddr; 
            }
            return [
                'id'         => $row['id'],
                'userId'     => $row['user_id'],
                'items'      => json_decode($row['items'], true),
                'total'      => (float)$row['total'],
                'status'     => $row['status'],
                'address'    => $addrString,
                'addressFull'=> $address,
                'contact'    => $contact,
                'date'       => $row['created_at'],
            ];
        }, $rows);

        jsonResponse(['success' => true, 'orders' => $orders]);
        break;

    case 'PUT':
        // Update order status (admin only)
        if (!$user || $user['role'] !== 'admin') {
            jsonResponse(['success' => false, 'error' => 'Admin access required.'], 403);
        }

        $orderId = $_GET['id'] ?? '';
        $body    = json_decode(file_get_contents('php://input'), true) ?? [];
        $status  = $body['status'] ?? '';

        if (!$orderId || !$status) {
            jsonResponse(['success' => false, 'error' => 'Order ID and status required.'], 400);
        }

        $allowed = ['Processing', 'Shipped', 'Delivered', 'Cancelled'];
        if (!in_array($status, $allowed)) {
            jsonResponse(['success' => false, 'error' => 'Invalid status.'], 400);
        }

        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $orderId]);

        jsonResponse(['success' => true, 'message' => 'Order updated.']);
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
}
