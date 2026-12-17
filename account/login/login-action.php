<?php

    include_once '../db.php';
    include_once '../user.php';

    $u = new User($connection);

    $u->set_email($_POST["email"]);
    $u->set_password($_POST["password"]);

    $u->authenticate();

    if ($u->is_logged_in()) {
        session_start();
        $_SESSION['user_email'] = $u->email;
        $_SESSION['user_id'] = $u->id;
        $_SESSION['user_token'] = $u->token;
        $_SESSION['is_active'] = (int)$u->is_active;
        // if ($u->is_active === 0) {
        //     header("Location: ../login_homepage.php?is_active=0");
        // } else {
        header("Location: ../login_homepage.php");
        // }
    } else {
        echo "Could not log in with these credentials.";
        echo "<br>";
        echo "<a href='../login_homepage.php'>Return to account</a>";
    }

?>