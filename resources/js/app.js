import plant from '../../node_modules/@tabler/icons/icons/outline/plant-2.svg';
import arrow from '../../node_modules/@tabler/icons/icons/outline/arrow-up-right.svg';
import left from '../../node_modules/@tabler/icons/icons/outline/arrow-left.svg';
import right from '../../node_modules/@tabler/icons/icons/outline/arrow-right.svg';
import menu from '../../node_modules/@tabler/icons/icons/outline/menu-2.svg';
import whatsapp from '../../node_modules/@tabler/icons/icons/outline/brand-whatsapp.svg';

import photo from '../../node_modules/@tabler/icons/icons/outline/photo.svg';
import settings from '../../node_modules/@tabler/icons/icons/outline/settings.svg';
import plus from '../../node_modules/@tabler/icons/icons/outline/plus.svg';
import play from '../../node_modules/@tabler/icons/icons/outline/player-play.svg';
import close from '../../node_modules/@tabler/icons/icons/outline/x.svg';

const icons = {photo,settings,plus,play,close,'plant-2':plant,'arrow-up-right':arrow,'arrow-left':left,'arrow-right':right,'menu-2':menu,'brand-whatsapp':whatsapp};
document.querySelectorAll('[data-icon]').forEach(icon => {
    icon.style.mask = `url("${icons[icon.dataset.icon]}") center / contain no-repeat`;
});

const toggle = document.querySelector('.menu');
document.querySelectorAll('[data-open]').forEach(button => {
    button.addEventListener('click', () => document.getElementById(button.dataset.open).showModal());
});
document.querySelectorAll('.portfolio dialog').forEach(dialog => {
    dialog.querySelector('[data-close]').onclick = () => dialog.close();
    dialog.onclose = () => dialog.querySelectorAll('video').forEach(video => video.pause());
});
document.querySelector('#project-search')?.addEventListener('input', event => {
    const query = event.target.value.trim().toLowerCase();
    document.querySelectorAll('[data-title]').forEach(card => {
        card.hidden = !card.dataset.title.toLowerCase().includes(query);
    });
    document.querySelector('#no-results').hidden = !!document.querySelector('[data-title]:not([hidden])');
});
document.querySelector('#media-files')?.addEventListener('change', event => {
    const input = event.target;
    const previews = document.querySelector('#previews');
    previews.querySelectorAll('[src]').forEach(item => URL.revokeObjectURL(item.src));
    previews.replaceChildren();
    input.setCustomValidity(input.files.length > 10 ? 'Pilih sehingga 10 fail.' : '');
    for (const file of input.files) {
        if (file.size > 50 * 1024 * 1024) input.setCustomValidity('Had setiap fail ialah 50 MB.');
        if (!input.reportValidity()) break;
        const item = document.createElement(file.type.startsWith('video/') ? 'video' : 'img');
        item.src = URL.createObjectURL(file);
        item.controls = true;
        item.alt = file.name;
        previews.append(item);
    }
});
document.querySelector('.editor')?.addEventListener('submit', event => {
    const button = event.target.querySelector('button');
    button.disabled = true;
    button.textContent = 'Menyimpan…';
});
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
