<?php
    include_once "../db.php";
    include_once "../user.php";
    include_once "../../partials/menu.php";
    
    // if ( ! isset($_POST["email"])) {
    //     header("location: /");
    //     exit();
    // }

    $user = new User($connection);
    $user->set_email($_POST["email"]);
    $user->set_password($_POST["password"]);

    if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        exit('Please enter a valid email address (@ and .).');
    }
    
    if (!$user->insert()) {
        exit('That email address is already registered.');
    }

?>

<link rel="stylesheet" href="../../style.css">

<style>
    .loginFont {
        font-size: 40px;
    }
</style>

<br>
<p class="loginFont">Account created! Log in to verify your email address.</p>
<a href="../login/login.html" class="loginFont">Login</a><br><br>
<a href="../login_homepage.php">Return to account</a>