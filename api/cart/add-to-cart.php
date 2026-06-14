<?php
session_start();
include('../../config/db.php');

header('Content-Type: application/json');

// 🔹 1️⃣ Login Check
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Please login first'
    ]);
    exit;
}

$user_id   = (int) $_SESSION['user_id'];
$product_id = (int) $_POST['product_id'];
$size      = mysqli_real_escape_string($conn, $_POST['size']);
$color     = mysqli_real_escape_string($conn, $_POST['color']);
$quantity  = (int) $_POST['quantity'];

// 🔹 2️⃣ Basic Validation
if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid data'
    ]);
    exit;
}

// 🔹 3️⃣ Product Check
$productQuery = mysqli_query($conn, 
    "SELECT stock_quantity FROM products WHERE product_id = $product_id"
);

if (mysqli_num_rows($productQuery) == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Product not found'
    ]);
    exit;
}

$productData = mysqli_fetch_assoc($productQuery);
$stock = (int) $productData['stock_quantity'];

// 🔹 4️⃣ Stock Validation
if ($quantity > $stock) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Only '.$stock.' items available in stock'
    ]);
    exit;
}

// 🔹 5️⃣ Already in Cart Check (same size + color)
$cartCheck = mysqli_query($conn, "
    SELECT quantity FROM cart
    WHERE user_id = $user_id
    AND product_id = $product_id
    AND size = '$size'
    AND color = '$color'
");

if (mysqli_num_rows($cartCheck) > 0) {

    // 🔹 Update quantity
    $existing = mysqli_fetch_assoc($cartCheck);
    $newQty = $existing['quantity'] + $quantity;

    // Stock re-check after adding
    if ($newQty > $stock) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Stock limit exceeded'
        ]);
        exit;
    }

    mysqli_query($conn, "
        UPDATE cart
        SET quantity = $newQty
        WHERE user_id = $user_id
        AND product_id = $product_id
        AND size = '$size'
        AND color = '$color'
    ");

} else {

    // 🔹 Insert new item
    mysqli_query($conn, "
        INSERT INTO cart (user_id, product_id, size, color, quantity)
        VALUES ($user_id, $product_id, '$size', '$color', $quantity)
    ");
}

// 🔹 6️⃣ Return Updated Cart Count
$countQuery = mysqli_query($conn, "
    SELECT SUM(quantity) as total 
    FROM cart 
    WHERE user_id = $user_id
");

$countData = mysqli_fetch_assoc($countQuery);
$cart_count = $countData['total'] ? $countData['total'] : 0;

echo json_encode([
    'status' => 'success',
    'message' => 'Product added to cart successfully',
    'cart_count' => $cart_count
]);

mysqli_close($conn);
?>