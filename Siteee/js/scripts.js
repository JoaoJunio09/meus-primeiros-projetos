var btnMenu = document.getElementById('btn-menu')
var nav = document.getElementById('nav')

btnMenu.addEventListener('click', function() {
	
	nav.classList.toggle('mostrar')
	
});

// MODAL 

const openModalButton = document.querySelector('#open-modal');
const closeModalButton = document.querySelector('#close-modal');
const modal = document.querySelector('#modal');
const fade = document.querySelector('#fade');

const toggleModal = () => 
{
	modal.classList.toggle('hide');
	fade.classList.toggle('hide');
} 

[openModalButton, closeModalButton, fade].forEach((el) => 
{
	el.addEventListener('click', () => toggleModal());
});	