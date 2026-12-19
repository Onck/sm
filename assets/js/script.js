/*========== navbar top ==========*/
const navbar_top_menu = document.getElementById('navbar_top_menu');
const navbar_top_profil = document.getElementById('navbar_top_profil');

/*menu*/
const menu = document.getElementById('menu');
const menu_back = document.getElementById('menu_back');

/*profil*/
const navbar_top_panel_menu_pofil = document.getElementById('navbar_top_panel_menu_pofil');
const profil_back = document.getElementById('profil_back');

/*========== navbar top ==========*/
navbar_top_menu.addEventListener('click', () => {
    menu.classList.toggle('open');
    menu_back.classList.toggle('open');
    navbar_top_panel_menu_pofil.classList.remove('open');
    profil_back.classList.remove('open');
});

navbar_top_profil.addEventListener('click', () => {
    navbar_top_panel_menu_pofil.classList.toggle('open');
    profil_back.classList.toggle('open');
});

/*menu*/
menu_back.addEventListener('click', () => {
    menu.classList.remove('open');
    menu_back.classList.remove('open');
});

/*profil*/
profil_back.addEventListener('click', () => {
    navbar_top_panel_menu_pofil.classList.remove('open');
    profil_back.classList.remove('open');
});
