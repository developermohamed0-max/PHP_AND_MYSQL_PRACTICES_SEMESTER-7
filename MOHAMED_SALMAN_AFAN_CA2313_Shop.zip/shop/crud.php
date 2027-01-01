<?php
require 'config.php';

// Read and clean values sent from the form.
function clean($conn, $key) {
    return $conn->real_escape_string(trim($_POST[$key] ?? ''));
}

// CREATE: add a new product.
function CreateProduct($conn) {
    $name = clean($conn, 'name');
    $category = clean($conn, 'category');
    $price = (float) ($_POST['price'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($name == '' || $price <= 0 || $quantity < 0) {
        return ['status' => false, 'message' => 'Enter a name, a price greater than 0, and a quantity of 0 or more'];
    }

    $check = $conn->query("SELECT id FROM products WHERE name = '$name'");
    if ($check->num_rows > 0) {
        return ['status' => false, 'message' => 'Product already exists'];
    }

    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '$category', $price, $quantity)";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Product added successfully'];
    }
    return ['status' => false, 'message' => 'Product could not be added'];
}

// UPDATE: change a product using its ID.
function UpdateProduct($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = clean($conn, 'name');
    $category = clean($conn, 'category');
    $price = (float) ($_POST['price'] ?? 0);
    $quantity = (int) ($_POST['quantity'] ?? 0);

    if ($id <= 0 || $name == '' || $price <= 0 || $quantity < 0) {
        return ['status' => false, 'message' => 'Enter a valid ID, name, price and quantity'];
    }

    $check = $conn->query("SELECT id FROM products WHERE id = $id");
    if ($check->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    $sql = "UPDATE products SET name = '$name', category = '$category',
            price = $price, quantity = $quantity WHERE id = $id";

    if ($conn->query($sql)) {
        return ['status' => true, 'message' => 'Product updated successfully'];
    }
    return ['status' => false, 'message' => 'Product update failed'];
}

// DELETE: remove a product using its ID.
function DeleteProduct($conn) {
    $id = (int) ($_POST['id'] ?? 0);

    $check = $conn->query("SELECT id FROM products WHERE id = $id");
    if ($id <= 0 || $check->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    if ($conn->query("DELETE FROM products WHERE id = $id")) {
        return ['status' => true, 'message' => 'Product deleted'];
    }
    return ['status' => false, 'message' => 'Product delete failed'];
}

// READ ONE: find one product using its ID.
function readone($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $result = $conn->query("SELECT * FROM products WHERE id = $id");

    if ($id <= 0 || $result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    return ['status' => true, 'message' => 'Product found', 'data' => $result->fetch_assoc()];
}

// READ ALL: get all products.
function ReadAll($conn) {
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = [];

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    return ['status' => true, 'message' => 'Products found', 'data' => $products];
}

// EXTRA TASK 4: find products by part of their name.
function readname($conn) {
    $name = clean($conn, 'name');
    $result = $conn->query("SELECT * FROM products WHERE name LIKE '%$name%'");
    $products = [];

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    if ($result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }
    return ['status' => true, 'message' => 'Matching products found', 'data' => $products];
}

// EXTRA TASK 5: sell some quantity from the stock.
function SellProduct($conn) {
    $id = (int) ($_POST['id'] ?? 0);
    $sold = (int) ($_POST['quantity'] ?? 0);

    if ($sold <= 0) {
        return ['status' => false, 'message' => 'Quantity sold must be greater than 0'];
    }

    $result = $conn->query("SELECT quantity FROM products WHERE id = $id");
    if ($id <= 0 || $result->num_rows == 0) {
        return ['status' => false, 'message' => 'Product not found'];
    }

    $product = $result->fetch_assoc();
    $stock = (int) $product['quantity'];

    if ($sold > $stock) {
        return ['status' => false, 'message' => 'Not enough stock'];
    }

    $newQuantity = $stock - $sold;
    if ($conn->query("UPDATE products SET quantity = $newQuantity WHERE id = $id")) {
        return ['status' => true, 'message' => 'Product sold successfully. Remaining stock: ' . $newQuantity];
    }
    return ['status' => false, 'message' => 'Sale failed'];
}

// EXTRA TASK 6: return a stock report as JSON.
function StockReport($conn) {
    $sql = "SELECT COUNT(*) AS products, SUM(quantity) AS items,
            SUM(price * quantity) AS total_value, MAX(price) AS highest_price
            FROM products";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    return ['report' => [
        'status' => true,
        'message' => 'Stock report',
        'data' => [
            'products' => $row['products'],
            'items' => $row['items'] ?? 0,
            'total_value' => $row['total_value'] ?? '0.00',
            'highest_price' => $row['highest_price'] ?? '0.00'
        ]
    ]];
}

// Receive the form request and call the selected function.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'createproduct') {
        $response = CreateProduct($conn);
    } elseif ($action == 'updateproduct') {
        $response = UpdateProduct($conn);
    } elseif ($action == 'deleteproduct') {
        $response = DeleteProduct($conn);
    } elseif ($action == 'readone') {
        $response = readone($conn);
    } elseif ($action == 'readall') {
        $response = ReadAll($conn);
    } elseif ($action == 'readname') {
        $response = readname($conn);
    } elseif ($action == 'sellproduct') {
        $response = SellProduct($conn);
    } elseif ($action == 'report') {
        $response = StockReport($conn);
    } else {
        $response = ['status' => false, 'message' => 'Invalid action'];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    $conn->close();
}
?>
