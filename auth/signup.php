<?php
$title_page = "Sign Up";
require_once __dir__ . '/../includes/header.php';
require_once __dir__ . '/../includes/center.php';
?>

<div class="page_login">
    <form class="container_login" action="/sm/auth/login.php">
        <h1>Sign Up</h1>
        <input class="input_signup_full_name" placeholder="Full Name" required>
        <input class="input_signup_no_hp_wa" placeholder="No. HP/WA" required>
        <input class="input_signup_username" placeholder="Username" required>
        <input class="input_signup_password" placeholder="Password" required>
        <button class="button_signup_submit" type="submit">Sign Up</button>
        <a class="link_login" href="/sm/auth/login.php">Login</a>
    </form>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>