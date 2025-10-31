<div id="side-browser" class="sb-container" aria-label="Navegador lateral" aria-live="polite" hidden>
  <div class="sb-resizer" title="Arrastrar para redimensionar" role="separator" aria-orientation="vertical"></div>
  <div class="sb-header">
    <div class="sb-tabs" role="tablist" aria-label="Pestañas del navegador">
      <!-- Pestañas dinámicas -->
    </div>
    <button class="sb-btn sb-add-tab" title="Nueva pestaña" aria-label="Nueva pestaña"><i class="fa fa-plus"></i></button>
  </div>
  <div class="sb-toolbar" role="region" aria-label="Controles del navegador">
    <div class="btn-group mr-2" role="group" aria-label="Navegación">
      <button class="sb-btn sb-back" title="Atrás" aria-label="Atrás"><i class="fa fa-chevron-left"></i></button>
      <button class="sb-btn sb-forward" title="Adelante" aria-label="Adelante"><i class="fa fa-chevron-right"></i></button>
      <button class="sb-btn sb-reload" title="Recargar" aria-label="Recargar"><i class="fa fa-refresh"></i></button>
      <button class="sb-btn sb-home" title="Inicio" aria-label="Inicio"><i class="fa fa-home"></i></button>
    </div>
    <form class="sb-address-form" role="search" aria-label="Barra de direcciones" onsubmit="return false;">
      <input type="text" class="sb-address" placeholder="Introducir URL (https://...)" aria-label="URL" />
      <button class="sb-btn sb-go" title="Ir" aria-label="Ir"><i class="fa fa-arrow-right"></i></button>
    </form>
    <button class="sb-btn sb-hide" title="Cerrar panel" aria-label="Cerrar panel"><i class="fa fa-times"></i></button>
  </div>
  <div class="sb-content" role="tabpanel" aria-label="Contenido de pestañas">
    <!-- iframes dinámicos por pestaña -->
  </div>
</div>
