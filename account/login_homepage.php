<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include_once 'db.php';
    include_once 'user.php';
    include "../partials/menu.php";

    

    $logged_in = isset($_SESSION['user_email']);
    if (isset($_SESSION['user'])) {
        $logged_in = true;
        $user = unserialize($_SESSION['user']);
    }

?>

<html>
    <head>
        <link rel="stylesheet" type="text/css" href="../style.css">

    <style>
        p {
            font-size: 30px;
        }
    </style>

    </head>

    <body>
        <!-- hello world -->
        <?php if ($logged_in): ?>

            <?php if ($_SESSION['is_active'] === 0): ?>
                <?php include 'email.php'?>
            <?php endif; ?>

            <p>
                Hello <?= htmlspecialchars($_SESSION['user_email']); ?>
                <br>
                DEBUG: token: <?= htmlspecialchars($_SESSION['user_token']); ?>
            </p>

            <p><a href="email.php">Email</a></p>

            <p><a href="login/log-out.php">Log out</a></p>

        <?php else: ?>
                <p><a href="login/login.html">Log In</a></p>

                <p><a href="sign-up/sign-up.html">Sign up for an account</a></p>
        <?php endif; ?>
    </body>
</html>