document.addEventListener('DOMContentLoaded',()=>{
 const q=document.getElementById('search'),st=document.getElementById('status'),pr=document.getElementById('priority'),body=document.getElementById('rows'),fb=document.getElementById('feedback');
 const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 let timer;
 async function refresh(){
  const p=new URLSearchParams({q:q.value,status:st.value,priority:pr.value});fb.textContent='Loading...';
  try{const r=await fetch('ajax/search.php?'+p);const d=await r.json();if(!r.ok)throw Error(d.error||'Search failed');
   body.innerHTML=d.map(c=>`<tr><td>${esc(c.complaint_code)}</td><td>${esc(c.title)}</td><td>${esc(c.student_name)}</td><td>${esc(c.location)}</td><td>${esc(c.priority)}</td><td>${esc(c.status)}</td><td><a href="?page=details&id=${Number(c.id)}">View</a></td></tr>`).join('');
   fb.textContent=d.length+' result(s)';
  }catch(e){fb.textContent=e.message;}
 }
 q.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(refresh,250)});st.addEventListener('change',refresh);pr.addEventListener('change',refresh);
});
