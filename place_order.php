<?php

require_once "config.php";


// Sirf POST request allow karo
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}


// Cart check
if (empty($_SESSION['cart'])) {
    die("Your cart is empty.");
}


// Customer information
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$city = trim($_POST['city'] ?? '');
$address = trim($_POST['address'] ?? '');


// Payment method
$paymentMethod = $_POST['payment_method'] ?? 'COD';


// Basic validation
if (
    empty($name) ||
    empty($email) ||
    empty($phone) ||
    empty($city) ||
    empty($address)
) {
    die("Please fill in all required fields.");
}


// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}


// Ab database transaction start hogi
try {

    $pdo->beginTransaction();


    $total = 0;

    $items = [];


    /*
    |--------------------------------------------------------------------------
    | Products check
    |--------------------------------------------------------------------------
    */

    foreach ($_SESSION['cart'] as $productId => $quantity) {

        $productId = intval($productId);
        $quantity = intval($quantity);


        if ($quantity <= 0) {
            continue;
        }


        // Product ko lock karke check kar rahe hain
        $stmt = $pdo->prepare(
            "SELECT *
             FROM products
             WHERE id = ?
             FOR UPDATE"
        );

        $stmt->execute([$productId]);

        $product = $stmt->fetch();


        if (!$product) {

            throw new Exception(
                "A product in your cart was not found."
            );

        }


        // Stock check
        if ($product['stock'] < $quantity) {

            throw new Exception(
                $product['name'] .
                " does not have enough stock."
            );

        }


        // Subtotal
        $subtotal =
            $product['price'] * $quantity;


        $total += $subtotal;


        // Item save karo
        $items[] = [

            'product' => $product,

            'quantity' => $quantity,

            'subtotal' => $subtotal

        ];

    }


    // Agar koi valid item nahi
    if (empty($items)) {

        throw new Exception(
            "Your cart is empty."
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Order create
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare(
        "INSERT INTO orders
        (
            customer_name,
            email,
            phone,
            address,
            city,
            total,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );


    $stmt->execute([

        $name,

        $email,

        $phone,

        $address,

        $city,

        $total,

        'Pending'

    ]);


    // New order ID
    $orderId = $pdo->lastInsertId();


    /*
    |--------------------------------------------------------------------------
    | Order items
    |--------------------------------------------------------------------------
    */

    foreach ($items as $item) {

        $product = $item['product'];

        $quantity = $item['quantity'];


        // Order item save
        $stmt = $pdo->prepare(
            "INSERT INTO order_items
            (
                order_id,
                product_id,
                product_name,
                price,
                quantity
            )
            VALUES (?, ?, ?, ?, ?)"
        );


        $stmt->execute([

            $orderId,

            $product['id'],

            $product['name'],

            $product['price'],

            $quantity

        ]);


        // Stock kam karo
        $stmt = $pdo->prepare(
            "UPDATE products
             SET stock = stock - ?
             WHERE id = ?"
        );


        $stmt->execute([

            $quantity,

            $product['id']

        ]);

    }


    /*
    |--------------------------------------------------------------------------
    | Transaction complete
    |--------------------------------------------------------------------------
    */

    $pdo->commit();


    // Cart empty
    $_SESSION['cart'] = [];


} catch (Exception $e) {

    // Error ki surat mein sab changes reverse
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }


    die(
        "Order could not be placed: " .
        htmlspecialchars($e->getMessage())
    );

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Order Confirmed | Alyan & Rohail
    </title>

    <link
        rel="stylesheet"
        href="assets/style.css"
    >

</head>


<body>


<header class="navbar">

    <div class="logo">

        Alyan <span>&</span> Rohail

    </div>


    <nav>

        <a href="index.php">
            Home
        </a>

    </nav>

</header>



<div class="success">

    <div class="success-icon">
        ✓
    </div>


    <h1>
        Order Confirmed!
    </h1>


    <p>
        Thank you,
        <strong>
            <?= htmlspecialchars($name) ?>
        </strong>
    </p>


    <p>
        Your order has been successfully received.
    </p>


    <div class="order-info">

        <p>

            Order Number:

            <strong>
                #<?= htmlspecialchars($orderId) ?>
            </strong>

        </p>


        <p>

            Payment:

            <strong>
                Cash on Delivery
            </strong>

        </p>


        <p>

            Total:

            <strong>
                Rs. <?= number_format($total) ?>
            </strong>

        </p>

    </div>


    <p>
        We will contact you on
        <strong>
            <?= htmlspecialchars($phone) ?>
        </strong>
        regarding your order.
    </p>


    <br>


    <a
        href="index.php"
        class="btn"
    >
        Continue Shopping
    </a>


</div>



<footer>

    <h3>
        Alyan & Rohail
    </h3>

    <p>
        © <?= date("Y") ?> Alyan & Rohail.
        All rights reserved.
    </p>

</footer>


</body>

</html>
