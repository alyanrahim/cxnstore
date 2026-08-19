<?php
require_once "config.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

$cartCount = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cartCount += $qty;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alyan & Rohail | Online Store</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<header class="navbar">

    <div class="logo">
        Alyan <span>&</span> Rohail
    </div>

    <nav>
        <a href="index.php">Home</a>

        <a href="#products">Products</a>

        <a href="#about">About</a>

        <a href="cart.php" class="cart">
            🛒 Cart
            <b><?= $cartCount ?></b>
        </a>
    </nav>

</header>


<section class="hero">

    <div class="hero-content">

        <h1>Welcome to Alyan & Rohail</h1>

        <p>
            Discover premium products at affordable prices.
        </p>

        <a href="#products" class="btn">
            Shop Now
        </a>

    </div>

</section>


<section id="products" class="products-section">

    <h2>Our Products</h2>

    <div class="products">

        <?php if (empty($products)): ?>

            <p>No products available yet.</p>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <img
                        src="<?= htmlspecialchars($product['image']) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                    >

                    <div class="product-info">

                        <h3>
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>

                        <p>
                            <?= htmlspecialchars($product['description']) ?>
                        </p>

                        <div class="product-bottom">

                            <strong>
                                Rs. <?= number_format($product['price']) ?>
                            </strong>

                            <?php if ($product['stock'] > 0): ?>

                                <form action="cart.php" method="POST">

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?= $product['id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="add"
                                    >

                                    <button type="submit" class="btn">
                                        Add to Cart
                                    </button>

                                </form>

                            <?php else: ?>

                                <button class="btn" disabled>
                                    Out of Stock
                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>


<section id="about" class="about">

    <h2>About Alyan & Rohail</h2>

    <p>
        Alyan & Rohail is an online store created to provide
        quality products with simple and reliable shopping.
    </p>

</section>


<footer>

    <h3>Alyan & Rohail</h3>

    <p>
        © <?= date("Y") ?> Alyan & Rohail.
        All rights reserved.
    </p>

</footer>


<script src="assets/app.js"></script>

</body>
</html>
