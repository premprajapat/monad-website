const menu=document.querySelector('header .toggle'), nav=document.querySelector('header nav');
menu?.addEventListener('click',()=>menu.setAttribute('aria-expanded',String(nav.classList.toggle('open'))));
document.querySelectorAll('header .group').forEach(el=>el.addEventListener('toggle',()=>{if(el.open)document.querySelectorAll('header .group').forEach(v=>{if(v!==el)v.open=false})}));
function closeMenus(e){if(e.key==='Escape'||!e.target.closest('header')){nav?.classList.remove('open');menu?.setAttribute('aria-expanded','false');document.querySelectorAll('header details').forEach(v=>v.open=false)}}
document.addEventListener('click',closeMenus);document.addEventListener('keydown',e=>{if(e.key==='Escape')closeMenus(e)});
const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('seen')}));
document.querySelectorAll('section').forEach(el=>observer.observe(el));
