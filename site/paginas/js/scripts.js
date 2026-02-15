const btnMenu = document.querySelector("#icon-menu");
const btnFecharMenu = document.querySelector("#icon-fechar-menu");
const nav = document.querySelector("#nav");

btnMenu.addEventListener("click", function() {
    nav.classList.toggle("transition-nav");
});

btnFecharMenu.addEventListener("click", function() {
    nav.classList.remove("transition-nav");
});

const btnSaibaMais1 = document.querySelector("#btn-saiba-mais-1");
const btnSaibaMais2 = document.querySelector("#btn-saiba-mais-2");

const btnExitModal1 = document.querySelector("#btn-exit-modal-1");
const btnExitModal2 = document.querySelector("#btn-exit-modal-2");

// modal div:
const divMODAL1 = document.querySelector(".div-saiba-mais-1");
const divMODAL2 = document.querySelector(".div-saiba-mais-2");

btnSaibaMais1.addEventListener("click", function() {
    divMODAL1.classList.toggle("transition-1");
});

btnSaibaMais2.addEventListener("click", function() {
    divMODAL2.classList.toggle("transition-2");
});

btnExitModal1.addEventListener("click", function() {
    divMODAL1.classList.remove("transition-1");
});

btnExitModal2.addEventListener("click", function() {
    divMODAL2.classList.remove("transition-2");
});