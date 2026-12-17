<?php

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include 'db.php';
    include '../partials/menu.php';
?>

<link rel="stylesheet" href="../style.css">

<?php

    $token = $_GET['token'] ?? '';

    if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
        exit('Invalid verification link.<br><a href="login_homepage.php">Return to account</a>');
    }

    $stmt = mysqli_prepare($connection, 'SELECT id, is_active FROM users WHERE token = ?');
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        exit('Invalid verification link.<br><a href="login_homepage.php">Return to account</a>');
    }

    if ((int)$user['is_active'] === 1) {
        exit('You have already verified this email address.<br><a href="login_homepage.php">Return to account</a>');
    }

    $update = mysqli_prepare($connection, 'UPDATE users SET is_active = 1 WHERE id = ?');
    mysqli_stmt_bind_param($update, 'i', $user['id']);
    mysqli_stmt_execute($update);

    if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$user['id']) {
        $_SESSION['is_active'] = 1;
    }

    echo 'Thanks, your email address is now verified.<br><a href="login_homepage.php">Return to account</a>';

?>