import plant from '../../node_modules/@tabler/icons/icons/outline/plant-2.svg';
import arrow from '../../node_modules/@tabler/icons/icons/outline/arrow-up-right.svg';
import left from '../../node_modules/@tabler/icons/icons/outline/arrow-left.svg';
import right from '../../node_modules/@tabler/icons/icons/outline/arrow-right.svg';
import menu from '../../node_modules/@tabler/icons/icons/outline/menu-2.svg';
import whatsapp from '../../node_modules/@tabler/icons/icons/outline/brand-whatsapp.svg';

const icons = {'plant-2':plant,'arrow-up-right':arrow,'arrow-left':left,'arrow-right':right,'menu-2':menu,'brand-whatsapp':whatsapp};
document.querySelectorAll('[data-icon]').forEach(icon => {
    icon.style.mask = `url("${icons[icon.dataset.icon]}") center / contain no-repeat`;
});

const toggle = document.querySelector('.menu');
const links = document.querySelector('#links');
function expand(open) {
    toggle.setAttribute('aria-expanded',open);
    links.classList.toggle('open',open);
}
toggle?.addEventListener('click',()=>expand(!links.classList.contains('open')));
links?.addEventListener('click',()=>expand(false));

const scenes = document.querySelectorAll('.scene');
let index = 0;
document.querySelectorAll('[data-step]').forEach(button => {
    button.addEventListener('click',()=>{
        scenes[index].classList.remove('shown');
        index = (index + Number(button.dataset.step) + scenes.length) % scenes.length;
        scenes[index].classList.add('shown');
        document.querySelector('.controls b').textContent = `0${index+1}`;
        document.querySelector('.track').style.setProperty('--index',index);
    });
});
