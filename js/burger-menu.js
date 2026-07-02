/* var openMenu = document.getElementById("menu-burger");
var closeMenu = document.getElementById("close-menu");
var menuBurger = document.getElementById("menu-principal");

function showMenu() {
    menuBurger.style.display = "block";
}

function hideMenu() {
    menuBurger.style.display = "none";
}

openMenu.addEventListener("click", showMenu);
closeMenu.addEventListener("click", hideMenu); */

/* document.querySelector(".toggle-menu").addEventListener("click", () => {
    document.querySelector(".menu-principal").classList.toggle("open");
});
 */

/* const menuButton = document.querySelectorAll(".toggle-menu");

for (let i = 0; i < menuButton.length; i++) {
    menuButton[i].addEventListener("click", function () {
        document.querySelector('.menu-principal').classList.toggle('open');
    });
} */

const menu = document.querySelector('#sidebar-bg');
const openButton = document.querySelector('#burger-menu');
const closeButton = document.querySelector('#burger-menu-close');

function closeAllSubmenus() {
    const submenus = document.querySelectorAll('.dropdown-button');
    submenus.forEach(submenu => {
        submenu.classList.remove("active");

        if (submenu.nextElementSibling) {
            submenu.nextElementSibling.style.maxHeight = null;
        }
    });
}


openButton.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('open');
    openButton.classList.toggle('burger-hidden', isOpen);
    closeButton.classList.toggle('burger-hidden', !isOpen);
});

closeButton.addEventListener('click', () => {
    const isOpen = menu.classList.toggle('open');
    openButton.classList.toggle('burger-hidden', isOpen);
    closeButton.classList.toggle('burger-hidden', !isOpen);
    closeAllSubmenus();
});



// Allow clicking outside menu to close it
overlay.addEventListener('click', () => {
    menu.classList.remove('open');
});