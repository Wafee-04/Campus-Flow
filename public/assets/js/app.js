document.addEventListener('DOMContentLoaded',()=>{
 const b=document.getElementById('themeButton');if(!b)return;
 b.addEventListener('click',()=>{const next=document.documentElement.dataset.theme==='dark'?'light':'dark';
 document.cookie='cf_theme='+next+'; max-age=2592000; path=/; SameSite=Lax';
 document.documentElement.dataset.theme=next;
 });
});
