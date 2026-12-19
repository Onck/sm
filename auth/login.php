<?php
$title_page = "Login";
require_once __dir__ . '/../includes/header.php';
require_once __dir__ . '/../includes/center.php';
?>

<div class="page_login">
    <form class="container_login" action="/sm/pages/home.php">
        <h1>Login</h1>
        <input class="input_login_username" placeholder="Username" required>
        <input class="input_login_password" placeholder="Password" required>
        <button class="button_login_submit" type="submit">Login</button>
        <a class="link_signup" href="/sm/auth/signup.php">Sign Up</a>
    </form>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>
