<?php

require_once "config.php";


// Sirf admin delete kar sakta hai
if (!isAdmin()) {

    header("Location: login.php");

    exit;
}


// Product ID
$id = intval(
    $_GET['id'] ?? 0
);


// Agar valid ID hai
if ($id > 0) {


    try {


        /*
        |--------------------------------------------------------------------------
        | Product Check
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare(
            "SELECT id
             FROM products
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        $product = $stmt->fetch();


        /*
        |--------------------------------------------------------------------------
        | Delete
        |--------------------------------------------------------------------------
        */

        if ($product) {

            $stmt = $pdo->prepare(
                "DELETE FROM products
                 WHERE id = ?"
            );

            $stmt->execute([$id]);

        }


    } catch (PDOException $e) {

        die(
            "Product could not be deleted."
        );

    }

}


// Dashboard par wapas
header(
    "Location: admin.php#products"
);

exit;

?>
