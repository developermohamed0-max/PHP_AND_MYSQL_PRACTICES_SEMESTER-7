<?php
require 'config.php';

// EXTRA TASK 7: JSON data supplied in the assignment.
$json = '[{"name":"Tea","price":2.50,"quantity":30},
         {"name":"Milk","price":1.20,"quantity":15}]';

// Convert the JSON text into a PHP associative array.
$products = json_decode($json, true);

// Insert each product into the database. Category is left empty.
foreach ($products as $product) {
    $name = $conn->real_escape_string($product['name']);
    $price = $product['price'];
    $quantity = $product['quantity'];

    $check = $conn->query("SELECT id FROM products WHERE name = '$name'");
    if ($check->num_rows == 0) {
        $sql = "INSERT INTO products (name, price, quantity)
                VALUES ('$name', $price, $quantity)";
        $conn->query($sql);
    }
}

echo "Tea and Milk import completed. <a href='crud.html'>Return to Shop</a>";
$conn->close();
?>
