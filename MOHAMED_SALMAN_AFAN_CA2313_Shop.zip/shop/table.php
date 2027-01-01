<?php
require 'crud.php';
$response = ReadAll($conn);
$products = $response['data'];

// EXTRA TASK 2: count products using SQL COUNT(*).
$countResult = $conn->query("SELECT COUNT(*) AS total_products FROM products");
$countRow = $countResult->fetch_assoc();
$productCount = $countRow['total_products'];

// Add the value of every product: price multiplied by quantity.
$totalValue = 0;
foreach ($products as $product) {
    $totalValue = $totalValue + ($product['price'] * $product['quantity']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="table-page">
    <div class="summary">
        <div><strong>Number of products:</strong> <?php echo $productCount; ?></div>
        <div><strong>Total value:</strong> $<?php echo $totalValue; ?></div>
    </div>

    <h2>Products List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) { ?>
                <tr class="<?php if ($product['quantity'] < 5) { echo 'low'; } ?>">
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['category'] ?? ''; ?></td>
                    <td><?php echo $product['price']; ?></td>
                    <td><?php echo $product['quantity']; ?></td>
                </tr>
            <?php } ?>
            <?php if ($productCount == 0) { ?>
                <tr><td colspan="5">No products found.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
