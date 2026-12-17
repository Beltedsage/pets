<?php
    include_once "../db.php";
    include_once "../user.php";
    
    // if ( ! isset($_POST["email"])) {
    //     header("location: /");
    //     exit();
    // }

    $user = new User($connection);
    $user->set_email($_POST["email"]);
    $user->set_password($_POST["password"]);
    $user->insert();
    var_dump($_POST);
?>

<br>
<a href="../login_homepage.php">Return to home</a>