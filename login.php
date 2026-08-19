<?php

require_once "config.php";


// Agar admin already login hai
// to dashboard par bhej do

if (isAdmin()) {

    header("Location: admin.php");

    exit;
}


$error = "";


/*
|--------------------------------------------------------------------------
| Login Form
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim(
        $_POST['username'] ?? ''
    );

    $password = $_POST['password'] ?? '';


    if (
        empty($username) ||
        empty($password)
    ) {

        $error =
            "Please enter username and password.";

    } else {


        // Admin database se find karo

        $stmt = $pdo->prepare(
            "SELECT *
             FROM admins
             WHERE username = ?
             LIMIT 1"
        );


        $stmt->execute([
            $username
        ]);


        $admin = $stmt->fetch();


        /*
        |--------------------------------------------------------------------------
        | Password Check
        |--------------------------------------------------------------------------
        */

        if (
            $admin &&
            password_verify(
                $password,
                $admin['password']
            )
        ) {


            // Session ID change
            session_regenerate_id(true);


            // Admin session save
            $_SESSION['admin_id'] =
                $admin['id'];

            $_SESSION['admin_username'] =
                $admin['username'];


            // Dashboard
            header("Location: admin.php");

            exit;


        } else {

            $error =
                "Invalid username or password.";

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

    <title>
        Admin Login | Alyan & Rohail
    </title>

    <link
        rel="stylesheet"
        href="assets/style.css"
    >

</head>


<body>


<div class="login">


    <div class="login-logo">

        Alyan <span>&</span> Rohail

    </div>


    <h1>
        Admin Login
    </h1>


    <p class="login-subtitle">
        Login to manage your online store.
    </p>


    <?php if (!empty($error)): ?>

        <div class="error">

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <form
        method="POST"
        action=""
    >


        <!-- Username -->

        <label for="username">
            Username
        </label>

        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter username"
            autocomplete="username"
            required
        >


        <!-- Password -->

        <label for="password">
            Password
        </label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter password"
            autocomplete="current-password"
            required
        >


        <!-- Login -->

        <button
            type="submit"
            class="btn full"
        >
            Login to Dashboard
        </button>


    </form>


    <br>


    <a
        href="index.php"
        class="back-home"
    >
        ← Back to Store
    </a>


</div>


</body>

</html>
