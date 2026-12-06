<?php 
$page_title = "Login";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page_login">
    <div class="container_login">
        <h1 class="title_login">Login</h1>
        <form class="form_login" action="/sm/pages/home.php" method="POST">
            <input class="input_login" id="username" name="username" placeholder="Username" type="text" required>
            <input class="input_login" id="password" name="password" placeholder="Password" type="password" required>
            <button class="btn_login" id="btn_login" type="submit">Login</button>
        </form>
        <a href="/sm/pages/sign_up.php" class="btn_daftar">Sign Up</a>
    </div>
</div>

<?php 
require_once __DIR__ . '/../includes/footer.php'; 
?>
