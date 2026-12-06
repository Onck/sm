<?php 
$page_title = "Sign Up";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page_login">
    <div class="container_daftar">
        <h1 class="title_login">Sign Up</h1>
        <form class="form_login" action="/sm/pages/login.php" method="POST">
            <input class="input_login" id="full_name" name="full_name" placeholder="Full name" type="text" required>
            <input class="input_login" id="no_hp_wa" name="no_hp_wa" placeholder="No. hp/wa" type="text" required>
            <input class="input_login" id="username" name="username" placeholder="Username" type="text" required>
            <input class="input_login" id="password" name="password" placeholder="Password" type="password" required>
            <button class="btn_login" type="submit">Sign Up</button>
        </form>
        <a href="/sm/pages/login.php?login" class="btn_daftar">Login</a>
    </div>
</div>

<?php 
require_once __DIR__ . '/../includes/footer.php'; 
?>
