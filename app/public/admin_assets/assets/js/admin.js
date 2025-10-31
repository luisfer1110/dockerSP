/* JS específico del panel IndustriaSP: navegación y utilidades */
(function(){
  'use strict';

  function setActiveNav(){
    var path = location.pathname.toLowerCase();
    var links = document.querySelectorAll('.page-sidebar .menu > li > a');
    [].forEach.call(links, function(a){
      var href = a.getAttribute('href');
      var li = a.parentNode;
      if(href && path.indexOf(href.toLowerCase()) !== -1){
        li.classList.add('active');
        a.setAttribute('aria-current','page');
      } else {
        li.classList.remove('active');
        a.removeAttribute('aria-current');
      }
    });
  }

  function initSparklines(){
    if(typeof jQuery === 'undefined' || !jQuery.fn.sparkline) return;
    jQuery('.sparkline').each(function(){
      var points = jQuery(this).data('points');
      jQuery(this).sparkline(points.split(','), {
        type: 'line', width: '100%', height: '40px', lineColor: '#1f4f8a', fillColor: '#cfe0f5', spotColor: '#0f2848'
      });
    });
  }

  function bindSettingsForm(){
    var form = document.getElementById('systemSettingsForm');
    if(!form) return;
    form.addEventListener('submit', function(ev){
      ev.preventDefault();
      // En producción, aquí se enviaría via AJAX
      alert('Configuración guardada (demo).');
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    setActiveNav();
    initSparklines();
    bindSettingsForm();
  });
})();
  // Accesibilidad: manejo de toggle con teclado
  document.addEventListener('keydown', function(e){
    var toggle = document.querySelector('.sidebar_toggle');
    if(!toggle) return;
    if((e.key === 'Enter' || e.key === ' ') && document.activeElement === toggle){
      e.preventDefault();
      toggle.click();
    }
  });
