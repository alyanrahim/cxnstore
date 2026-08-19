<?php

require_once "config.php";


// Admin login check
if (!isAdmin()) {
    header("Location: login.php");
    exit;
}


// Total sales
$totalSales = $pdo->query("
    SELECT COALESCE(SUM(total), 0)
    FROM orders
    WHERE status != 'Cancelled'
")->fetchColumn();


// Total orders
$totalOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
")->fetchColumn();


// Pending orders
$pendingOrders = $pdo->query("
    SELECT COUNT(*)
    FROM orders
    WHERE status = 'Pending'
")->fetchColumn();


// Total products
$totalProducts = $pdo->query("
    SELECT COUNT(*)
    FROM products
")->fetchColumn();


// Recent orders
$orders = $pdo->query("
    SELECT *
    FROM orders
    ORDER BY id DESC
")->fetchAll();


// Products
$products = $pdo->query("
    SELECT *
    FROM products
    ORDER BY id DESC
")->fetchAll();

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
        Admin Dashboard | Alyan & Rohail
    </title>

    <link
        rel="stylesheet"
        href="assets/style.css"
    >

</head>


<body>


<div class="admin-layout">


    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-logo">

            Alyan <span>&</span> Rohail

        </div>


        <p class="admin-label">
            ADMIN PANEL
        </p>


        <a
            href="#dashboard"
            class="sidebar-link active"
        >
            📊 Dashboard
        </a>


        <a
            href="#orders"
            class="sidebar-link"
        >
            📦 Orders
        </a>


        <a
            href="#products"
            class="sidebar-link"
        >
            🛍️ Products
        </a>


        <a
            href="index.php"
            class="sidebar-link"
        >
            🌐 View Store
        </a>


        <a
            href="logout.php"
            class="sidebar-link logout-link"
        >
            🚪 Logout
        </a>

    </aside>



    <!-- MAIN DASHBOARD -->

    <main class="dashboard">


        <!-- HEADER -->

        <div class="dashboard-header">

            <div>

                <h1 id="dashboard">
                    Dashboard
                </h1>

                <p>
                    Manage your Alyan & Rohail store.
                </p>

            </div>


            <div class="admin-user">

                👤

                <?= htmlspecialchars(
                    $_SESSION['admin_username']
                ) ?>

            </div>

        </div>



        <!-- STAT CARDS -->

        <div class="stats">


            <!-- SALES -->

            <div class="stat-card">

                <div class="stat-icon green">
                    💰
                </div>

                <div>

                    <p>
                        Total Sales
                    </p>

                    <h2>
                        Rs.
                        <?= number_format(
                            $totalSales
                        ) ?>
                    </h2>

                </div>

            </div>



            <!-- ORDERS -->

            <div class="stat-card">

                <div class="stat-icon blue">
                    📦
                </div>

                <div>

                    <p>
                        Total Orders
                    </p>

                    <h2>
                        <?= $totalOrders ?>
                    </h2>

                </div>

            </div>



            <!-- PENDING -->

            <div class="stat-card">

                <div class="stat-icon orange">
                    🔔
                </div>

                <div>

                    <p>
                        Pending Orders
                    </p>

                    <h2>
                        <?= $pendingOrders ?>
                    </h2>

                </div>

            </div>



            <!-- PRODUCTS -->

            <div class="stat-card">

                <div class="stat-icon purple">
                    🛍️
                </div>

                <div>

                    <p>
                        Products
                    </p>

                    <h2>
                        <?= $totalProducts ?>
                    </h2>

                </div>

            </div>


        </div>



        <!-- ORDERS -->

        <section
            id="orders"
            class="admin-section"
        >

            <div class="section-header">

                <div>

                    <h2>
                        Orders
                    </h2>

                    <p>
                        Manage customer orders.
                    </p>

                </div>

            </div>


            <div class="table-container">

                <?php if (empty($orders)): ?>

                    <div class="empty">

                        <h3>
                            No orders yet.
                        </h3>

                        <p>
                            Customer orders will appear here.
                        </p>

                    </div>

                <?php else: ?>


                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Order
                                </th>

                                <th>
                                    Customer
                                </th>

                                <th>
                                    Phone
                                </th>

                                <th>
                                    City
                                </th>

                                <th>
                                    Total
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Date
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $orders
                                as $order
                            ): ?>


                                <tr>


                                    <td>

                                        <strong>
                                            #<?= $order['id'] ?>
                                        </strong>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $order['customer_name']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $order['phone']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $order['city']
                                        ) ?>

                                    </td>


                                    <td>

                                        <strong>

                                            Rs.

                                            <?= number_format(
                                                $order['total']
                                            ) ?>

                                        </strong>

                                    </td>


                                    <td>


                                        <form
                                            action="update_order.php"
                                            method="POST"
                                        >


                                            <input
                                                type="hidden"
                                                name="order_id"
                                                value="<?= $order['id'] ?>"
                                            >


                                            <select
                                                name="status"
                                                onchange="this.form.submit()"
                                            >

                                                <?php

                                                $statuses = [

                                                    'Pending',

                                                    'Processing',

                                                    'Shipped',

                                                    'Delivered',

                                                    'Cancelled'

                                                ];

                                                ?>


                                                <?php foreach (
                                                    $statuses
                                                    as $status
                                                ): ?>


                                                    <option
                                                        value="<?= $status ?>"
                                                        <?= $order['status'] === $status
                                                            ? 'selected'
                                                            : '' ?>
                                                    >

                                                        <?= $status ?>

                                                    </option>


                                                <?php endforeach; ?>


                                            </select>


                                        </form>


                                    </td>


                                    <td>

                                        <?= date(
                                            'd M Y',
                                            strtotime(
                                                $order['created_at']
                                            )
                                        ) ?>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>


                <?php endif; ?>

            </div>

        </section>



        <!-- PRODUCTS -->

        <section
            id="products"
            class="admin-section"
        >


            <div class="section-header">

                <div>

                    <h2>
                        Products
                    </h2>

                    <p>
                        Manage your store products.
                    </p>

                </div>


                <a
                    href="add_product.php"
                    class="btn"
                >
                    + Add Product
                </a>

            </div>



            <div class="table-container">


                <?php if (empty($products)): ?>

                    <div class="empty">

                        <h3>
                            No products yet.
                        </h3>

                    </div>


                <?php else: ?>


                    <table>

                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Product
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Stock
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>


                            <?php foreach (
                                $products
                                as $product
                            ): ?>


                                <tr>


                                    <td>
                                        #<?= $product['id'] ?>
                                    </td>


                                    <td>

                                        <?= htmlspecialchars(
                                            $product['name']
                                        ) ?>

                                    </td>


                                    <td>

                                        Rs.

                                        <?= number_format(
                                            $product['price']
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php if (
                                            $product['stock'] > 0
                                        ): ?>

                                            <span class="stock-good">

                                                <?= $product['stock'] ?>

                                            </span>

                                        <?php else: ?>

                                            <span class="stock-out">

                                                Out of stock

                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <a
                                            href="delete_product.php?id=<?= $product['id'] ?>"
                                            class="danger"
                                            onclick="
                                                return confirm(
                                                    'Are you sure you want to delete this product?'
                                                );
                                            "
                                        >

                                            Delete

                                        </a>

                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        </tbody>

                    </table>


                <?php endif; ?>


            </div>


        </section>


    </main>


</div>


</body>

</html>
