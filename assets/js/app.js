// Support assistant: sends the question to api/assistant.php and renders the answers.
const f=document.getElementById('ai-form');
if(f){f.addEventListener('submit',async ev=>{
  ev.preventDefault();
  const out=document.getElementById('ai-answers'), q=document.getElementById('ai-q').value.trim();
  if(!q) return; out.textContent='Searching…';
  try{
    const r=await fetch(CC_BASE+'/api/assistant.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({q})});
    const d=await r.json(); out.innerHTML='';
    const add=(t,h)=>{const div=document.createElement('div');div.className='ans';
      if(h){const b=document.createElement('strong');b.textContent=h;div.append(b,document.createElement('br'));}
      div.append(document.createTextNode(t));out.append(div);};
    if(d.summary) add(d.summary,'Suggested answer');
    (d.results||[]).forEach(x=>add(x.answer,x.question));
    if(!d.summary && !(d.results||[]).length) add('No matching answer yet. Please submit a support request and our team will help.');
  }catch(e){out.textContent='The assistant is unavailable right now. Please try again.';}
});}
