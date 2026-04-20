<?php
require_once 'includes/db.php';

// Ensure icon column exists
try {
    $pdo->exec("ALTER TABLE products ADD COLUMN icon TEXT DEFAULT '🍱'");
} catch (Exception $e) {
    // Column likely already exists
}

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'get_products') {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY category, name");
        jsonResponse($stmt->fetchAll());
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'save_order') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || empty($input['items'])) {
            jsonResponse(['error' => 'Invalid order data'], 400);
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO orders (total_amount, customer_name, payment_method) VALUES (?, ?, ?)");
            $stmt->execute([$input['total'], $input['customer_name'] ?? 'Guest', $input['payment_method'] ?? 'Cash']);
            $order_id = $pdo->lastInsertId();

            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($input['items'] as $item) {
                $stmtItem->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            jsonResponse(['success' => true, 'order_id' => $order_id]);
        } catch (Exception $e) {
            $pdo->rollBack();
            jsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    if ($action === 'save_product') {
        $input = json_decode(file_get_contents('php://input'), true);
        if (isset($input['id']) && $input['id']) {
            $stmt = $pdo->prepare("UPDATE products SET name = ?, price = ?, category = ?, icon = ? WHERE id = ?");
            $stmt->execute([$input['name'], $input['price'], $input['category'], $input['icon'], $input['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO products (name, price, category, icon) VALUES (?, ?, ?, ?)");
            $stmt->execute([$input['name'], $input['price'], $input['category'], $input['icon']]);
        }
        jsonResponse(['success' => true]);
    }

    if ($action === 'delete_product') {
        $id = $_GET['id'];
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        jsonResponse(['success' => true]);
    }
}