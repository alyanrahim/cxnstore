<?php

require_once "config.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


/*
|--------------------------------------------------------------------------
| Add / Remove Product
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $productId = intval($_POST['product_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($productId > 0 && $action === 'add') {

        $stmt = $pdo->prepare(
            "SELECT id, stock FROM products WHERE id = ?"
        );

        $stmt->execute([$productId]);

        $product = $stmt->fetch();

        if ($product && $product['stock'] > 0) {

            if (isset($_SESSION['cart'][$productId])) {

                if (
                    $_SESSION['cart'][$productId]
                    < $product['stock']
                ) {
                    $_SESSION['cart'][$productId]++;
                }

            } else {

                $_SESSION['cart'][$productId] = 1;
            }
        }
    }


    if ($productId > 0 && $action === 'remove') {

        unset($_SESSION['cart'][$productId]);
    }


    /*
    |--------------------------------------------------------------------------
    | Increase Quantity
    |--------------------------------------------------------------------------
    */

    if ($productId > 0 && $action === 'increase') {

        $stmt = $pdo->prepare(
            "SELECT stock FROM products WHERE id = ?"
        );

        $stmt->execute([$productId]);

        $product = $stmt->fetch();

        if ($product) {

            $currentQuantity =
                $_SESSION['cart'][$productId] ?? 0;

            if ($currentQuantity < $product['stock']) {

                $_SESSION['cart'][$productId]++;
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Decrease Quantity
    |--------------------------------------------------------------------------
    */

    if ($productId > 0 && $action === 'decrease') {

        if (isset($_SESSION['cart'][$productId])) {

            $_SESSION['cart'][$productId]--;

            if ($_SESSION['cart'][$productId] <= 0) {

                unset($_SESSION['cart'][$productId]);
            }
        }
    }


    header("Location: cart.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Get Products
|--------------------------------------------------------------------------
*/

$cart = $_SESSION['cart'];

$products = [];

if (!empty($cart)) {

    $ids = array_keys($cart);

    $placeholders =
        implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare(
        "SELECT * FROM products
         WHERE id IN ($placeholders)"
    );

    $stmt->execute($ids);

    $products = $stmt->fetchAll();
}


$total = 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Shopping Cart | Alyan & Rohail</title>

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



<div class="container">

    <h1>Your Shopping Cart</h1>


    <?php if (empty($products)): ?>

        <div class="empty">

            <h2>
                Your cart is empty.
            </h2>

            <br>

            <a
                href="index.php"
                class="btn"
            >
                Continue Shopping
            </a>

        </div>


    <?php else: ?>


        <div class="cart-list">


            <?php foreach ($products as $product): ?>


                <?php

                $quantity =
                    $cart[$product['id']];

                $subtotal =
                    $product['price'] * $quantity;

                $total += $subtotal;

                ?>


                <div class="cart-item">


                    <img
                        src="<?= htmlspecialchars($product['image']) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                    >


                    <div class="cart-product-info">


                        <h3>
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>


                        <p>

                            Price:

                            <strong>
                                Rs.
                                <?= number_format($product['price']) ?>
                            </strong>

                        </p>


                        <div class="quantity">

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= $product['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="decrease"
                                >

                                <button type="submit">
                                    −
                                </button>

                            </form>


                            <span>
                                <?= $quantity ?>
                            </span>


                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?= $product['id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="action"
                                    value="increase"
                                >

                                <button type="submit">
                                    +
                                </button>

                            </form>

                        </div>


                        <p>

                            Subtotal:

                            <strong>
                                Rs.
                                <?= number_format($subtotal) ?>
                            </strong>

                        </p>


                        <form method="POST">

                            <input
                                type="hidden"
                                name="product_id"
                                value="<?= $product['id'] ?>"
                            >

                            <input
                                type="hidden"
                                name="action"
                                value="remove"
                            >

                            <button
                                type="submit"
                                class="danger"
                            >
                                Remove
                            </button>

                        </form>


                    </div>

                </div>


            <?php endforeach; ?>


        </div>



        <div class="cart-total">

            <h2>

                Total:

                Rs.
                <?= number_format($total) ?>

            </h2>


            <br>


            <a
                href="checkout.php"
                class="btn"
            >
                Proceed to Checkout
            </a>

        </div>


    <?php endif; ?>


</div>


</body>

</html>
