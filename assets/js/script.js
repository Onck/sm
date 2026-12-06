const btn_navbar_menu = document.getElementById('btn_navbar_menu');
const btn_menu_back = document.getElementById('btn_menu_back');
const pnl_menu = document.getElementById('pnl_menu');
const btn_navbar_login = document.getElementById('btn_navbar_login');
const btn_navbar_sign_up = document.getElementById('btn_navbar_sign_up');
const btn_navbar_profil = document.getElementById('btn_navbar_profil');
const pnl_switch_profil = document.getElementById('pnl_switch_profil');
const pnl_switch_profil_background = document.getElementById('pnl_switch_profil_background');
const btn_select_home = document.getElementById('btn_select_home');
const btn_select_chat = document.getElementById('btn_select_chat');
const btn_select_help = document.getElementById('btn_select_help');
const btn_select_about = document.getElementById('btn_select_about');
const pnl_menu_background = document.getElementById('pnl_menu_background');
const navbar_home = document.getElementById('navbar_home');
const navbar_chat = document.getElementById('navbar_chat');
const navbar_tambah = document.getElementById('navbar_tambah');
const navbar_help = document.getElementById('navbar_help');
const navbar_about = document.getElementById('navbar_about');

//========== Navbar Top ==========

btn_navbar_menu.addEventListener('click', () => {
    pnl_menu_background.classList.toggle('open');
    pnl_menu.classList.toggle('open');
});

pnl_menu_background.addEventListener('click', () => {
    pnl_menu_background.classList.remove('open');
    pnl_menu.classList.remove('open');
});

btn_navbar_profil.addEventListener('click', () => {
    pnl_switch_profil.classList.toggle('open');
    pnl_switch_profil_background.classList.toggle('open');
});

pnl_switch_profil_background.addEventListener('click', () => {
    pnl_switch_profil.classList.remove('open');
    pnl_switch_profil_background.classList.remove('open');
});

btn_navbar_login.addEventListener('click', () => {
    window.location.href = '/sm/pages/login.php';
});

btn_navbar_sign_up.addEventListener('click', () => {
    window.location.href = '/sm/pages/sign_up.php';
});

//========== Button Select Menu ==========

btn_select_home.addEventListener('click', () => {
    window.location.href = '/sm/pages/home.php';
});

btn_select_chat.addEventListener('click', () => {
    window.location.href = '/sm/pages/cht.php';
});

btn_select_help.addEventListener('click', () => {
    window.location.href = '/sm/pages/help.php';
});

btn_select_about.addEventListener('click', () => {
    window.location.href = '/sm/pages/about.php';
});

//========== Navbar Bottom ==========

navbar_home.addEventListener('click', () => {
    window.location.href = '/sm/pages/home.php';
});

navbar_chat.addEventListener('click', () => {
    window.location.href = '/sm/pages/cht.php';
});

navbar_tambah.addEventListener('click', () => {
    window.location.href = '/sm/pages/add.php';
});

navbar_help.addEventListener('click', () => {
    window.location.href = '/sm/pages/order.php';
});

navbar_about.addEventListener('click', () => {
    window.location.href = '/sm/pages/you.php';
});
