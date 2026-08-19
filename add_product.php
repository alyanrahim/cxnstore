<?php

require_once "config.php";

if (!isAdmin()) {
    header("Location: login.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);

    $imagePath = "";

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = "Image upload failed.";
        } else {

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
                'image/gif'
            ];

            $fileType = mime_content_type(
                $_FILES['image']['tmp_name']
            );

            if (!in_array($fileType, $allowedTypes, true)) {

                $error = "Only JPG, PNG, WEBP or GIF images are allowed.";

            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {

                $error = "Image must be smaller than 5MB.";

            } else {

                $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . "uploads";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = strtolower(
                    pathinfo(
                        $_FILES['image']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $fileName =
                    uniqid('product_', true) .
                    '.' .
                    $extension;

                $destination =
                    $uploadDir .
                    DIRECTORY_SEPARATOR .
                    $fileName;

                if (
                    move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $destination
                    )
                ) {

                    $imagePath = "uploads/" . $fileName;

                } else {

                    $error = "Could not save the image.";

                }
            }
        }
    }

    if (empty($error)) {

        if (empty($name)) {

            $error = "Product name is required.";

        } elseif ($price <= 0) {

            $error = "Please enter a valid price.";

        } elseif ($stock < 0) {

            $error = "Stock cannot be negative.";

        } else {

            try {

                $stmt = $pdo->prepare("
                    INSERT INTO products
                    (name, description, price, image, stock)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $description,
                    $price,
                    $imagePath,
                    $stock
                ]);

                header("Location: admin.php#products");
                exit;

            } catch (PDOException $e) {

                if (
                    !empty($imagePath) &&
                    file_exists(__DIR__ . "/" . $imagePath)
                ) {
                    unlink(__DIR__ . "/" . $imagePath);
                }

                $error = "Product could not be added.";
            }
        }
    }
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

    <title>Add Product | Alyan & Rohail</title>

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

        <a href="admin.php">
            Dashboard
        </a>

        <a href="index.php">
            Store
        </a>

    </nav>

</header>

<div class="form-page">

    <div class="form-header">

        <h1>Add New Product</h1>

        <p>
            Add a product with an image from your laptop.
        </p>

    </div>

    <?php if (!empty($error)): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form
        method="POST"
        enctype="multipart/form-data"
    >

        <label for="name">
            Product Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            placeholder="Example: Premium Black T-Shirt"
            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
            required
        >

        <label for="description">
            Product Description
        </label>

        <textarea
            id="description"
            name="description"
            rows="5"
            placeholder="Write product details..."
        ><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

        <label for="price">
            Price (Rs.)
        </label>

        <input
            type="number"
            id="price"
            name="price"
            min="0.01"
            step="0.01"
            placeholder="1999"
            value="<?= htmlspecialchars($_POST['price'] ?? '') ?>"
            required
        >

        <label for="stock">
            Stock Quantity
        </label>

        <input
            type="number"
            id="stock"
            name="stock"
            min="0"
            placeholder="20"
            value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>"
            required
        >

        <label for="image">
            Product Image
        </label>

        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp,image/gif"
        >

        <p class="form-help">
            JPG, PNG, WEBP ya GIF — maximum 5MB.
        </p>

        <div class="form-buttons">

            <a
                href="admin.php#products"
                class="btn secondary"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="btn"
            >
                + Add Product
            </button>

        </div>

    </form>

</div>

<footer>

    <h3>Alyan & Rohail</h3>

    <p>
        © <?= date("Y") ?>
        Alyan & Rohail.
        All rights reserved.
    </p>

</footer>

</body>

</html>
