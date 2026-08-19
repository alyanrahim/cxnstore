<?php

require_once "config.php";


// Agar cart empty hai to cart page par bhej do
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}


// Cart ka total calculate karo
$total = 0;

foreach ($_SESSION['cart'] as $productId => $quantity) {

    $stmt = $pdo->prepare(
        "SELECT price, stock
         FROM products
         WHERE id = ?"
    );

    $stmt->execute([$productId]);

    $product = $stmt->fetch();

    if (!$product) {
        continue;
    }

    // Stock check
    if ($quantity > $product['stock']) {
        die("One of the products does not have enough stock.");
    }

    $total += $product['price'] * $quantity;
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

    <title>Checkout | Alyan & Rohail</title>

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

        <a href="cart.php">
            🛒 Cart
        </a>

    </nav>

</header>



<div class="checkout">

    <h1>
        Checkout
    </h1>


    <p>
        Please enter your information to place your order.
    </p>


    <form
        action="place_order.php"
        method="POST"
    >


        <!-- Customer Name -->

        <label for="name">
            Full Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Enter your full name"
            required
        >



        <!-- Email -->

        <label for="email">
            Email Address
        </label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="example@email.com"
            required
        >



        <!-- Phone -->

        <label for="phone">
            Phone Number
        </label>

        <input
            type="text"
            id="phone"
            name="phone"
            placeholder="03XXXXXXXXX"
            required
        >



        <!-- City -->

        <label for="city">
            City
        </label>

        <input
            type="text"
            id="city"
            name="city"
            placeholder="Enter your city"
            required
        >



        <!-- Address -->

        <label for="address">
            Complete Delivery Address
        </label>

        <textarea
            id="address"
            name="address"
            rows="5"
            placeholder="House number, street, area..."
            required
        ></textarea>



        <!-- Payment -->

        <label>
            Payment Method
        </label>

        <div class="payment-option">

            <input
                type="radio"
                name="payment_method"
                value="COD"
                checked
            >

            <span>
                Cash on Delivery
            </span>

        </div>



        <!-- Total -->

        <div class="checkout-total">

            <span>
                Order Total:
            </span>

            <strong>
                Rs. <?= number_format($total) ?>
            </strong>

        </div>



        <!-- Submit -->

        <button
            type="submit"
            class="btn full"
        >
            Place Order
        </button>


    </form>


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
