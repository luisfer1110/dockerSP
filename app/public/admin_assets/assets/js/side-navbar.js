/* Sidebar: colapsado/expandido (desktop) y apertura/cierre (móvil) con overlay y ARIA */
(function(){
  var body = document.body;
  var sidebar = document.getElementById('adminSidebar');
  var toggleBtn = document.getElementById('sidebarToggle');
  var overlay = document.getElementById('sidebarOverlay');

  if (!sidebar || !toggleBtn) return;

  var LS_KEY = 'admin.sidebar.collapsed';
  var mq = window.matchMedia('(max-width: 991.98px)');

  function isMobile(){ return mq.matches; }
  function setCollapsed(collapsed){
    if (collapsed) body.classList.add('sidebar-collapsed'); else body.classList.remove('sidebar-collapsed');
    try { localStorage.setItem(LS_KEY, collapsed ? '1' : '0'); } catch(e){}
    toggleBtn.setAttribute('aria-expanded', (!collapsed).toString());
  }
  function setOpen(open){
    if (open) body.classList.add('sidebar-open'); else body.classList.remove('sidebar-open');
    toggleBtn.setAttribute('aria-expanded', open.toString());
  }
  function initFromStorage(){
    var saved = null; try { saved = localStorage.getItem(LS_KEY); } catch(e){}
    if (!isMobile()) { setCollapsed(saved === '1'); setOpen(false); }
    else { setOpen(false); body.classList.remove('sidebar-collapsed'); }
  }

  toggleBtn.addEventListener('click', function(){
    if (isMobile()) setOpen(!body.classList.contains('sidebar-open'));
    else setCollapsed(!body.classList.contains('sidebar-collapsed'));
  });
  if (overlay) overlay.addEventListener('click', function(){ setOpen(false); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && isMobile()) setOpen(false); });

  if (mq.addEventListener) mq.addEventListener('change', initFromStorage); else mq.addListener(initFromStorage);
  initFromStorage();
})();

