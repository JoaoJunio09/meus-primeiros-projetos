var btnMenu = document.getElementById('btn-menu');
var nav = document.getElementById('nav');

btnMenu.addEventListener('click', function()
{
	
	nav.classList.toggle('mostrar');
	
});

// Animação dos GRIDS com CSS:

const MyObserver = new IntersectionObserver((entries) => 
{
	entries.forEach( (entry) => 
	{
		if (entry.isIntersecting) 
		{
			entry.target.classList.add('show')
		} else 
		{
			entry.target.classList.remove('show')
		}
	})
})

const elements = document.querySelectorAll('.hidden')

	elements.forEach((element) => MyObserver.observe (element))	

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


function Enviar() 
{
	
		alert('Enviado com sucesso!');
	
}










































































