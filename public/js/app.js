// ============================================================
//  Inventario TI — app.js MEJORADO v2.0
//  Nuevas funciones: ordenamiento de tablas, debounce en búsqueda,
//  modales, shortcuts de teclado, loading states, accordion, tabs
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── Sidebar toggle ────────────────────────────────────────
  const sidebar       = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const menuMobile    = document.getElementById('menuMobile');
  const COLLAPSED_KEY = 'sidebar_collapsed';

  if (localStorage.getItem(COLLAPSED_KEY) === '1') {
    sidebar?.classList.add('collapsed');
    document.body.classList.add('sidebar-collapsed');
  }

  sidebarToggle?.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
    document.body.classList.toggle('sidebar-collapsed');
    localStorage.setItem(COLLAPSED_KEY, sidebar.classList.contains('collapsed') ? '1' : '0');
  });

  menuMobile?.addEventListener('click', () => sidebar?.classList.toggle('open'));

  // Cerrar sidebar en móvil al hacer clic fuera
  document.addEventListener('click', (e) => {
    if (window.innerWidth <= 768 &&
        sidebar?.classList.contains('open') &&
        !sidebar.contains(e.target) &&
        e.target !== menuMobile) {
      sidebar.classList.remove('open');
    }
  });

  // ── Flash auto-dismiss ────────────────────────────────────
  const flash = document.getElementById('flashMsg');
  if (flash) {
    flash.style.transition = 'opacity .5s';
    setTimeout(() => flash.style.opacity = '0', 4000);
    setTimeout(() => flash.remove(), 4500);
  }

  // ── Confirm delete ────────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.dataset.confirm || '¿Confirmas esta acción?')) e.preventDefault();
    });
  });

  // ── Loading state en botones de submit ───────────────────
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('[type=submit]');
      if (btn && !btn.classList.contains('no-loading')) {
        setTimeout(() => {
          btn.classList.add('loading');
          btn.disabled = true;
        }, 10);
      }
    });
  });

  // ── Ordenamiento de tablas ────────────────────────────────
  document.querySelectorAll('table[data-sortable]').forEach(table => {
    const headers = table.querySelectorAll('thead th');
    let sortCol = -1, sortAsc = true;

    headers.forEach((th, idx) => {
      if (th.dataset.nosort !== undefined) return;
      th.style.cursor = 'pointer';
      th.title = 'Clic para ordenar';

      th.addEventListener('click', () => {
        if (sortCol === idx) {
          sortAsc = !sortAsc;
        } else {
          sortCol = idx;
          sortAsc = true;
        }
        headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
        th.classList.add(sortAsc ? 'sort-asc' : 'sort-desc');

        const tbody = table.querySelector('tbody');
        const rows  = Array.from(tbody.querySelectorAll('tr')).filter(r => r.cells.length > 1);
        rows.sort((a, b) => {
          const aText = a.cells[idx]?.innerText?.trim() ?? '';
          const bText = b.cells[idx]?.innerText?.trim() ?? '';
          const aNum  = parseFloat(aText.replace(/[^0-9.-]/g, ''));
          const bNum  = parseFloat(bText.replace(/[^0-9.-]/g, ''));
          let cmp = isNaN(aNum) || isNaN(bNum) ? aText.localeCompare(bText, 'es') : aNum - bNum;
          return sortAsc ? cmp : -cmp;
        });
        rows.forEach(r => tbody.appendChild(r));
      });
    });
  });

  // ── Búsqueda local con debounce ───────────────────────────
  function debounce(fn, ms) {
    let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), ms); };
  }

  const localSearch = document.getElementById('localSearch');
  if (localSearch) {
    const target = document.querySelector(localSearch.dataset.target || '[data-searchable]');
    const debouncedSearch = debounce((q) => {
      const query = q.toLowerCase();
      target?.querySelectorAll('tbody tr').forEach(tr => {
        const match = tr.textContent.toLowerCase().includes(query);
        tr.style.display = match ? '' : 'none';
      });
      // Mostrar mensaje si no hay resultados
      const noResults = target?.querySelector('.no-results-row');
      const visible = target?.querySelectorAll('tbody tr:not([style*="none"])') ?? [];
      if (noResults) noResults.style.display = visible.length === 0 ? '' : 'none';
    }, 200);

    localSearch.addEventListener('input', (e) => debouncedSearch(e.target.value));
    // Limpiar con Escape
    localSearch.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') { localSearch.value = ''; debouncedSearch(''); }
    });
  }

  // ── Exportar CSV ──────────────────────────────────────────
  document.querySelectorAll('[data-export-table]').forEach(btn => {
    btn.addEventListener('click', () => {
      const table = document.querySelector(btn.dataset.exportTable);
      if (!table) return;
      const rows = [...table.querySelectorAll('tr')];
      const csv  = rows.map(r =>
        [...r.querySelectorAll('th,td')]
          .slice(0, -1) // excluir columna acciones
          .map(c => `"${c.innerText.replace(/"/g, '""').trim()}"`)
          .join(',')
      ).join('\n');
      const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href  = URL.createObjectURL(blob);
      link.download = btn.dataset.filename || `export_${Date.now()}.csv`;
      link.click();

      // Feedback visual
      const orig = btn.innerHTML;
      btn.innerHTML = '<i class="fa-solid fa-check"></i> Descargado';
      btn.classList.add('btn-success');
      setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('btn-success'); }, 2000);
    });
  });

  // ── Tabs ──────────────────────────────────────────────────
  document.querySelectorAll('.tabs').forEach(tabsEl => {
    const tabs = tabsEl.querySelectorAll('.tab');
    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const target = tab.dataset.tab;
        document.querySelectorAll('[data-tab-content]').forEach(panel => {
          panel.style.display = panel.dataset.tabContent === target ? '' : 'none';
        });
      });
    });
  });

  // ── Accordion ─────────────────────────────────────────────
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const item = header.closest('.accordion-item');
      item.classList.toggle('open');
    });
  });

  // ── Dropdown menus ────────────────────────────────────────
  document.querySelectorAll('[data-dropdown]').forEach(trigger => {
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const menu = document.getElementById(trigger.dataset.dropdown);
      const isOpen = menu.style.display === 'block';
      // Cerrar todos los demás
      document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
      menu.style.display = isOpen ? 'none' : 'block';
    });
  });
  document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
  });

  // ── Modal ──────────────────────────────────────────────────
  // Abrir modal: data-modal-open="modal-id"
  document.querySelectorAll('[data-modal-open]').forEach(trigger => {
    trigger.addEventListener('click', () => {
      const modal = document.getElementById(trigger.dataset.modalOpen);
      if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        modal.querySelector('[autofocus]')?.focus();
      }
    });
  });
  // Cerrar modal: data-modal-close o clic en overlay
  document.querySelectorAll('[data-modal-close]').forEach(btn => {
    btn.addEventListener('click', () => closeModal(btn.closest('.modal-overlay')));
  });
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeModal(overlay);
    });
  });
  function closeModal(overlay) {
    if (!overlay) return;
    overlay.style.opacity = '0';
    overlay.style.transition = 'opacity .2s';
    setTimeout(() => { overlay.style.display = 'none'; overlay.style.opacity = ''; document.body.style.overflow = ''; }, 200);
  }

  // ── Mostrar/ocultar contraseña ────────────────────────────
  document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.previousElementSibling;
      const isText = input.type === 'text';
      input.type = isText ? 'password' : 'text';
      btn.querySelector('i')?.classList.toggle('fa-eye', isText);
      btn.querySelector('i')?.classList.toggle('fa-eye-slash', !isText);
    });
  });

  // ── Animación de conteo en KPI cards ─────────────────────
  document.querySelectorAll('.kpi-value[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count, 10);
    if (isNaN(target)) return;
    let start = 0;
    const duration = 600;
    const step = (timestamp) => {
      if (!start) start = timestamp;
      const progress = Math.min((timestamp - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
      el.textContent = el.dataset.prefix
        ? el.dataset.prefix + Math.floor(eased * target).toLocaleString()
        : Math.floor(eased * target).toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  });

  // ── Clics en filas de tabla ───────────────────────────────
  document.querySelectorAll('table tbody tr[data-href]').forEach(tr => {
    tr.style.cursor = 'pointer';
    tr.addEventListener('click', (e) => {
      if (e.target.closest('a, button, [data-confirm]')) return;
      window.location.href = tr.dataset.href;
    });
  });

  // ── Shortcuts de teclado ──────────────────────────────────
  document.addEventListener('keydown', (e) => {
    // / → enfocar búsqueda
    if (e.key === '/' && !['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) {
      e.preventDefault();
      const search = document.getElementById('localSearch') || document.querySelector('[name=buscar]');
      search?.focus();
    }
    // Escape → cerrar modal/sidebar móvil
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-overlay').forEach(closeModal);
      if (window.innerWidth <= 768) sidebar?.classList.remove('open');
    }
    // Ctrl+N → nuevo (si hay botón con class btn-new)
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
      const newBtn = document.querySelector('.btn-new');
      if (newBtn) { e.preventDefault(); newBtn.click(); }
    }
  });

  // ── Auto-resize textarea ──────────────────────────────────
  document.querySelectorAll('textarea[data-autoresize]').forEach(ta => {
    const resize = () => { ta.style.height = 'auto'; ta.style.height = ta.scrollHeight + 'px'; };
    ta.addEventListener('input', resize);
    resize();
  });

  // ── Copy to clipboard ─────────────────────────────────────
  document.querySelectorAll('[data-copy]').forEach(el => {
    el.style.cursor = 'pointer';
    el.title = 'Clic para copiar';
    el.addEventListener('click', () => {
      navigator.clipboard.writeText(el.dataset.copy || el.textContent.trim());
      const orig = el.title;
      el.title = '¡Copiado!';
      el.style.color = 'var(--green)';
      setTimeout(() => { el.title = orig; el.style.color = ''; }, 1500);
    });
  });

  // ── Selección masiva de filas ─────────────────────────────
  const selectAll = document.getElementById('selectAll');
  if (selectAll) {
    const checkboxes = () => document.querySelectorAll('tbody input[type=checkbox][name="ids[]"]');
    selectAll.addEventListener('change', () => {
      checkboxes().forEach(cb => cb.checked = selectAll.checked);
      updateBulkBar();
    });
    document.addEventListener('change', (e) => {
      if (e.target.matches('tbody input[type=checkbox][name="ids[]"]')) {
        const all = checkboxes();
        selectAll.checked = [...all].every(c => c.checked);
        selectAll.indeterminate = !selectAll.checked && [...all].some(c => c.checked);
        updateBulkBar();
      }
    });
    function updateBulkBar() {
      const count = document.querySelectorAll('tbody input[type=checkbox][name="ids[]"]:checked').length;
      const bar   = document.getElementById('bulkActionBar');
      const cnt   = document.getElementById('bulkCount');
      if (bar) { bar.style.display = count > 0 ? 'flex' : 'none'; }
      if (cnt) cnt.textContent = count;
    }
  }

  // ── Confirmación visual inline (reemplaza alert nativo) ───
  window.confirmInline = function(message, onConfirm) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.style.display = 'flex';
    overlay.innerHTML = `
      <div class="modal" style="max-width:380px">
        <div class="modal-header">
          <span class="modal-title"><i class="fa-solid fa-triangle-exclamation" style="color:var(--yellow)"></i> Confirmar acción</span>
        </div>
        <p style="font-size:13px;line-height:1.6;color:var(--text-muted)">${message}</p>
        <div class="modal-footer">
          <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">Cancelar</button>
          <button class="btn btn-danger" id="confirmBtn">Confirmar</button>
        </div>
      </div>`;
    document.body.appendChild(overlay);
    document.getElementById('confirmBtn').addEventListener('click', () => {
      overlay.remove();
      onConfirm?.();
    });
  };

  // ── Progreso SLA visual dinámico ─────────────────────────
  document.querySelectorAll('.sla-bar').forEach(bar => {
    const pct   = parseInt(bar.dataset.pct || '0', 10);
    const fill  = bar.querySelector('.sla-bar-fill');
    if (!fill) return;
    const color = pct >= 100 ? 'var(--red)' : pct >= 75 ? 'var(--yellow)' : 'var(--green)';
    fill.style.background = color;
    // Animar la barra al cargar
    fill.style.width = '0%';
    setTimeout(() => { fill.style.width = Math.min(pct, 100) + '%'; fill.style.transition = 'width .6s ease'; }, 100);
  });

});

// ── Función global: mostrar toast ────────────────────────────
window.showToast = function(message, type = 'success') {
  const toast = document.createElement('div');
  toast.className = `alert alert-${type}`;
  toast.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;min-width:280px;max-width:400px;box-shadow:0 8px 24px rgba(0,0,0,.4)';
  toast.innerHTML = `
    <i class="fa-solid ${type === 'success' ? 'fa-circle-check' : type === 'error' ? 'fa-circle-xmark' : 'fa-circle-info'}"></i>
    ${message}
    <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>`;
  document.body.appendChild(toast);
  setTimeout(() => { toast.style.opacity = '0'; toast.style.transition = 'opacity .4s'; setTimeout(() => toast.remove(), 400); }, 4000);
};
