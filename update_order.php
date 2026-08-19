<?php

require_once "config.php";


// Sirf admin order update kar sakta hai
if (!isAdmin()) {

    header("Location: login.php");

    exit;
}


// Order ID
$orderId = intval(
    $_POST['order_id'] ?? 0
);


// New status
$status = trim(
    $_POST['status'] ?? ''
);


// Allowed statuses
$allowedStatuses = [

    'Pending',

    'Processing',

    'Shipped',

    'Delivered',

    'Cancelled'

];


// Check
if (
    $orderId <= 0 ||
    !in_array(
        $status,
        $allowedStatuses,
        true
    )
) {

    header("Location: admin.php#orders");

    exit;
}


try {


    /*
    |--------------------------------------------------------------------------
    | Order check
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare(
        "SELECT id
         FROM orders
         WHERE id = ?"
    );

    $stmt->execute([
        $orderId
    ]);

    $order = $stmt->fetch();


    if (!$order) {

        die("Order not found.");

    }


    /*
    |--------------------------------------------------------------------------
    | Update Order
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare(
        "UPDATE orders
         SET status = ?
         WHERE id = ?"
    );


    $stmt->execute([

        $status,

        $orderId

    ]);


} catch (PDOException $e) {

    die(
        "Order status could not be updated."
    );

}


// Dashboard par wapas
header(
    "Location: admin.php#orders"
);

exit;

?>
