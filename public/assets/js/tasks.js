document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('.save-task').forEach(btn=>btn.addEventListener('click',async()=>{
  const card=btn.closest('.task'),feedback=card.querySelector('.task-feedback');btn.disabled=true;feedback.textContent='Saving...';
  try{const r=await fetch('ajax/update_task.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id:card.dataset.id,status:card.querySelector('.task-status').value,csrf:window.CF_CSRF})});
   const d=await r.json();if(!r.ok||!d.success)throw Error(d.message||'Update failed');feedback.textContent=d.message;
  }catch(e){feedback.textContent=e.message;}finally{btn.disabled=false;}
 }));
});
