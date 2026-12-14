(()=>{
'use strict';
const menu=document.querySelector('#menuToggle'),sidebar=document.querySelector('#sidebar'),backdrop=document.querySelector('#sidebarBackdrop');
function setMenu(open){sidebar?.classList.toggle('open',open);backdrop?.classList.toggle('open',open);document.body.style.overflow=open?'hidden':'';}
menu?.addEventListener('click',()=>setMenu(!sidebar.classList.contains('open')));
backdrop?.addEventListener('click',()=>setMenu(false));
document.addEventListener('keydown',e=>{if(e.key==='Escape')setMenu(false);});
// Keep tab/interactive controls usable with keyboard and no external CDNs.
})();
