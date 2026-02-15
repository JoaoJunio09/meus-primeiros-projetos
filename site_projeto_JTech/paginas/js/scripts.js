const btnMenu = document.querySelector("#icon-menu");
const nav = document.querySelector("#nav");

btnMenu.addEventListener("click", function() {
    nav.classList.toggle("mostrar");
})