/* Side Browser: panel de navegador lateral con pestañas y barra de direcciones */
(function(){
  const SB_ID = 'side-browser';
  const el = document.getElementById(SB_ID);
  if(!el) return;

  const tabsEl = el.querySelector('.sb-tabs');
  const contentEl = el.querySelector('.sb-content');
  const addressInput = el.querySelector('.sb-address');
  const btnGo = el.querySelector('.sb-go');
  const btnBack = el.querySelector('.sb-back');
  const btnForward = el.querySelector('.sb-forward');
  const btnReload = el.querySelector('.sb-reload');
  const btnHome = el.querySelector('.sb-home');
  const btnHide = el.querySelector('.sb-hide');
  const btnAddTab = el.querySelector('.sb-add-tab');
  const resizer = el.querySelector('.sb-resizer');

  const state = {
    tabs: [], // {id, title, iframe, history:[], index:0}
    activeId: null,
    home: 'https://www.google.com'
  };

  // Helper: keep a CSS variable with current panel width and a body state class
  function updateBodyLayoutVars(){
    const w = el.getBoundingClientRect().width;
    document.body.style.setProperty('--side-browser-width', (el.hidden ? '0px' : (w + 'px')));
  }
  function setBodyOpenClass(open){
    document.body.classList.toggle('sb-open', !!open);
    updateBodyLayoutVars();
  }

  function sanitizeUrl(u){
    try{
      if(!u) return '';
      u = u.trim();
      if(!/^https?:\/\//i.test(u)) { u = 'https://' + u; }
      const url = new URL(u);
      return url.href;
    }catch(e){ return ''; }
  }

  function createTab(initialUrl){
    const id = 'tab_' + Date.now() + '_' + Math.floor(Math.random()*1000);
    const url = sanitizeUrl(initialUrl || state.home);
    const iframe = document.createElement('iframe');
    iframe.className = 'sb-iframe';
    iframe.src = url;
    contentEl.appendChild(iframe);

    const host = (function(){ try { return new URL(url).hostname; } catch(e){ return 'Nueva pestaña'; } })();
    const tabBtn = document.createElement('button');
    tabBtn.className = 'sb-tab';
    tabBtn.setAttribute('role','tab');
    tabBtn.innerHTML = `<span class="label">${host}</span><span class="close" title="Cerrar">×</span>`;
    tabsEl.appendChild(tabBtn);

    const tab = { id, title: host, iframe, history: [url], index: 0, tabBtn };
    state.tabs.push(tab);
    tabBtn.addEventListener('click', (ev)=>{
      if(ev.target.classList.contains('close')){ closeTab(id); return; }
      setActive(id);
    });
    setActive(id);
    return tab;
  }

  function setActive(id){
    state.activeId = id;
    state.tabs.forEach(t=>{
      const active = (t.id===id);
      t.iframe.style.display = active ? 'block':'none';
      t.tabBtn.classList.toggle('active', active);
      if(active){ addressInput.value = t.history[t.index] || ''; }
    });
  }

  function current(){ return state.tabs.find(t=>t.id===state.activeId) || null; }

  function navigate(url){
    const t = current(); if(!t) return;
    const u = sanitizeUrl(url); if(!u) return;
    t.history = t.history.slice(0, t.index+1);
    t.history.push(u); t.index = t.history.length-1;
    t.iframe.src = u;
    addressInput.value = u;
    try{ t.title = new URL(u).hostname; t.tabBtn.querySelector('.label').textContent = t.title; }catch(e){}
    updateNavButtons();
  }

  function back(){ const t = current(); if(!t) return; if(t.index>0){ t.index--; t.iframe.src = t.history[t.index]; addressInput.value = t.history[t.index]; } updateNavButtons(); }
  function forward(){ const t = current(); if(!t) return; if(t.index < t.history.length-1){ t.index++; t.iframe.src = t.history[t.index]; addressInput.value = t.history[t.index]; } updateNavButtons(); }
  function reload(){ const t = current(); if(!t) return; t.iframe.src = t.history[t.index]; }
  function home(){ navigate(state.home); }

  function closeTab(id){
    const i = state.tabs.findIndex(t=>t.id===id); if(i<0) return;
    const [t] = state.tabs.splice(i,1);
    t.iframe.remove(); t.tabBtn.remove();
    if(state.activeId===id){ const next = state.tabs[i] || state.tabs[i-1] || state.tabs[0]; if(next) setActive(next.id); else state.activeId=null; }
  }

  function updateNavButtons(){
    const t = current();
    const canBack = !!t && t.index>0;
    const canForward = !!t && t.index < t.history.length-1;
    btnBack.disabled = !canBack; btnForward.disabled = !canForward; btnReload.disabled = !t; btnHome.disabled = !t; btnGo.disabled = !t;
  }

  // Resizer
  (function(){
    let startX=0, startW=0, dragging=false;
    function onDown(e){ dragging=true; startX=e.clientX; startW=el.getBoundingClientRect().width; document.body.classList.add('sb-resizing'); }
    function onMove(e){ if(!dragging) return; const dx = startX - e.clientX; let w = startW + dx; const vw = Math.max(document.documentElement.clientWidth, window.innerWidth||0); w = Math.min(Math.max(w, 280), vw*0.75); el.style.width = w + 'px'; updateBodyLayoutVars(); }
    function onUp(){ dragging=false; document.body.classList.remove('sb-resizing'); }
    resizer.addEventListener('mousedown', onDown);
    window.addEventListener('mousemove', onMove);
    window.addEventListener('mouseup', onUp);
  })();

  // Eventos UI
  btnGo.addEventListener('click', ()=> navigate(addressInput.value));
  addressInput.addEventListener('keydown', (e)=>{ if(e.key==='Enter'){ navigate(addressInput.value); }});
  btnBack.addEventListener('click', back);
  btnForward.addEventListener('click', forward);
  btnReload.addEventListener('click', reload);
  btnHome.addEventListener('click', home);
  btnHide.addEventListener('click', ()=>{ el.hidden=true; setBodyOpenClass(false); });
  btnAddTab.addEventListener('click', ()=> createTab());

  // API global mínima
  window.SideBrowser = {
    show(initialUrl){ el.hidden=false; setBodyOpenClass(true); if(state.tabs.length===0) createTab(initialUrl); },
    hide(){ el.hidden=true; setBodyOpenClass(false); },
    toggle(){ el.hidden = !el.hidden; setBodyOpenClass(!el.hidden); if(!el.hidden && state.tabs.length===0) createTab(); }
  };

  // Crear una primera pestaña por defecto cuando el panel se muestre
  // No creamos pestañas si el panel está oculto al cargar
  updateBodyLayoutVars();
})();
