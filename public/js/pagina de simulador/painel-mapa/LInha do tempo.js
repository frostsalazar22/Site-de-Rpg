/* =============================== */
/* ⏳ REGISTRO TEMPORAL FUNCIONAL  */
/* =============================== */
(function () {
  'use strict';

  const STORAGE_KEY = 'arena-registro-temporal-eventos';
  const VISIBILITY_KEY = 'arena-registro-temporal-visivel';
  const MAX_EVENTS = 80;
  let events = loadEvents();
  let elements = null;
  let didBindControls = false;
  let observer = null;

  function loadEvents() {
    try {
      const parsed = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
      return Array.isArray(parsed) ? parsed.slice(0, MAX_EVENTS) : [];
    } catch (_) {
      return [];
    }
  }

  function saveEvents() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(events.slice(0, MAX_EVENTS)));
  }

  function getVisibility() {
    return localStorage.getItem(VISIBILITY_KEY) !== 'false';
  }

  function setVisibility(visible) {
    localStorage.setItem(VISIBILITY_KEY, visible ? 'true' : 'false');

    if (elements?.dock) {
      elements.dock.hidden = !visible;
      elements.dock.classList.toggle('is-hidden', !visible);
    }

    if (elements?.toggle) {
      elements.toggle.hidden = !visible;
      elements.toggle.classList.toggle('is-hidden', !visible);
    }

    if (!visible) closePanel();

    const input = document.querySelector('[data-control="timeline-visible"]');
    if (input) input.checked = visible;

    if (visible) window.requestAnimationFrame(positionTimelineDock);
  }

  function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>'"]/g, (char) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;'
    }[char]));
  }

  function formatDateTime(dateValue) {
    const date = dateValue ? new Date(dateValue) : new Date();
    return date.toLocaleString('pt-BR', {
      day: '2-digit',
      month: '2-digit',
      hour: '2-digit',
      minute: '2-digit'
    });
  }

  function ensureMarkup() {
    const map = document.getElementById('battleMap') || document.querySelector('.map');
    const host = document.querySelector('.map-area') || document.getElementById('map-shell') || document.getElementById('vttRoot') || map;
    if (!map || !host) return null;

    let dock = document.getElementById('timelineDock');
    let toggle = document.getElementById('timelineToggle');
    let panel = document.getElementById('timelinePanel');

    if (!dock) {
      dock = document.createElement('div');
      dock.className = 'timeline-dock';
      dock.id = 'timelineDock';
      host.appendChild(dock);
    }

    if (!host.contains(dock)) host.appendChild(dock);

    if (!toggle) {
      toggle = document.createElement('button');
      toggle.className = 'timeline-toggle';
      toggle.id = 'timelineToggle';
      toggle.type = 'button';
      toggle.title = 'Registro Temporal';
      toggle.setAttribute('aria-controls', 'timelinePanel');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.innerHTML = '<span class="timeline-toggle-icon">⏳</span><span class="timeline-toggle-text">Registro Temporal</span>';
    }

    if (!panel) {
      panel = document.createElement('aside');
      panel.className = 'timeline-panel';
      panel.id = 'timelinePanel';
      panel.setAttribute('aria-hidden', 'true');
      panel.innerHTML = `
        <header class="timeline-header">
          <span>⏳ Registro Temporal</span>
          <button id="timelineClose" type="button" aria-label="Fechar Registro Temporal">✕</button>
        </header>
        <div class="timeline-content" id="timelineContent">
          <div class="timeline-empty">Nenhuma ação registrada ainda.</div>
        </div>
      `;
    }

    if (!dock.contains(toggle)) dock.appendChild(toggle);
    if (!dock.contains(panel)) dock.appendChild(panel);

    elements = {
      host,
      map,
      dock,
      toggle,
      panel,
      close: document.getElementById('timelineClose'),
      content: document.getElementById('timelineContent')
    };

    return elements;
  }

  function positionTimelineDock() {
    if (!elements?.dock || !elements?.map || !elements?.host) return;
    if (elements.dock.hidden) return;

    const hostRect = elements.host.getBoundingClientRect();
    const mapRect = elements.map.getBoundingClientRect();
    const toggleRect = elements.toggle.getBoundingClientRect();
    const gap = 12;
    const width = Math.max(toggleRect.width || 0, 46);
    const height = Math.max(toggleRect.height || 0, 42);

    const tries = [
      {
        name: 'right',
        left: mapRect.right - hostRect.left + gap,
        top: mapRect.bottom - hostRect.top - height
      },
      {
        name: 'left',
        left: mapRect.left - hostRect.left - width - gap,
        top: mapRect.bottom - hostRect.top - height
      },
      {
        name: 'below',
        left: mapRect.right - hostRect.left - width,
        top: mapRect.bottom - hostRect.top + gap
      },
      {
        name: 'above',
        left: mapRect.right - hostRect.left - width,
        top: mapRect.top - hostRect.top - height - gap
      }
    ];

    let chosen = tries.find((pos) => (
      pos.left >= gap &&
      pos.top >= gap &&
      pos.left + width <= hostRect.width - gap &&
      pos.top + height <= hostRect.height - gap
    ));

    if (!chosen) {
      chosen = {
        name: 'fallback',
        left: Math.max(gap, Math.min(hostRect.width - width - gap, mapRect.right - hostRect.left + gap)),
        top: Math.max(gap, Math.min(hostRect.height - height - gap, mapRect.bottom - hostRect.top - height))
      };
    }

    elements.dock.style.setProperty('--timeline-dock-left', `${Math.round(chosen.left)}px`);
    elements.dock.style.setProperty('--timeline-dock-top', `${Math.round(chosen.top)}px`);
    elements.dock.dataset.position = chosen.name;

    const panelWidth = Math.min(330, Math.max(260, hostRect.width - 24));
    const hasRoomAbove = chosen.top >= 280;
    const hasRoomBelow = chosen.top + height + 260 <= hostRect.height - gap;
    elements.dock.classList.toggle('panel-below', !hasRoomAbove && hasRoomBelow);
    elements.dock.classList.toggle('align-left', chosen.left + width < panelWidth + gap);
  }

  function render() {
    if (!elements?.content) return;

    if (!events.length) {
      elements.content.innerHTML = '<div class="timeline-empty">Nenhuma ação registrada ainda.</div>';
      return;
    }

    elements.content.innerHTML = events.map((event) => `
      <article class="timeline-event ${escapeHtml(event.tipo || 'info')}">
        <div class="time">${escapeHtml(formatDateTime(event.createdAt))}</div>
        <div class="text">${escapeHtml(event.texto || 'Ação executada.')}</div>
      </article>
    `).join('');
  }

  function openPanel() {
    if (!elements) return;
    setVisibility(true);
    positionTimelineDock();
    elements.panel.classList.add('open');
    elements.panel.setAttribute('aria-hidden', 'false');
    elements.toggle.setAttribute('aria-expanded', 'true');
  }

  function closePanel() {
    if (!elements) return;
    elements.panel.classList.remove('open');
    elements.panel.setAttribute('aria-hidden', 'true');
    elements.toggle.setAttribute('aria-expanded', 'false');
  }

  function togglePanel(event) {
    event?.stopPropagation();
    if (!elements) return;
    if (elements.panel.classList.contains('open')) {
      closePanel();
    } else {
      openPanel();
    }
  }

  function bindControls() {
    if (!elements || didBindControls) return;
    didBindControls = true;

    elements.toggle.addEventListener('click', togglePanel);
    elements.close?.addEventListener('click', (event) => {
      event.stopPropagation();
      closePanel();
    });

    document.addEventListener('click', (event) => {
      if (!elements?.panel?.classList.contains('open')) return;
      if (elements.panel.contains(event.target) || elements.toggle.contains(event.target)) return;
      closePanel();
    });

    document.addEventListener('change', (event) => {
      const target = event.target;
      if (!target.matches?.('[data-control="timeline-visible"]')) return;
      setVisibility(target.checked);
      window.addTimelineEvent({
        tipo: 'info',
        texto: target.checked ? 'Ícone do Registro Temporal exibido.' : 'Ícone do Registro Temporal ocultado.'
      });
    });

    document.addEventListener('click', (event) => {
      const action = event.target.closest?.('[data-action]')?.dataset.action;
      if (action === 'timeline-open') {
        setVisibility(true);
        openPanel();
      }
      if (action === 'timeline-clear') {
        events = [];
        saveEvents();
        render();
      }
    });

    window.addEventListener('resize', positionTimelineDock);
    window.addEventListener('orientationchange', () => window.setTimeout(positionTimelineDock, 120));
  }

  function startObserver() {
    if (observer) return;
    observer = new MutationObserver(() => {
      if (ensureMarkup()) {
        bindControls();
        setVisibility(getVisibility());
        render();
        positionTimelineDock();
      }
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  function initWhenMapExists(tries = 0) {
    if (ensureMarkup()) {
      bindControls();
      setVisibility(getVisibility());
      render();
      window.requestAnimationFrame(positionTimelineDock);
      window.setTimeout(positionTimelineDock, 250);
      return;
    }

    if (tries < 80) {
      window.setTimeout(() => initWhenMapExists(tries + 1), 100);
    } else {
      startObserver();
    }
  }

  window.addTimelineEvent = function addTimelineEvent(payload = {}) {
    const texto = typeof payload === 'string' ? payload : (payload.texto || payload.text || 'Ação executada.');
    const tipo = typeof payload === 'object' ? (payload.tipo || payload.type || 'info') : 'info';

    events.unshift({
      tipo: String(tipo).replace(/[^a-z0-9_-]/gi, '').toLowerCase() || 'info',
      texto,
      createdAt: new Date().toISOString()
    });

    events = events.slice(0, MAX_EVENTS);
    saveEvents();
    render();
  };

  window.RegistroTemporal = {
    open: openPanel,
    close: closePanel,
    clear: () => {
      events = [];
      saveEvents();
      render();
    },
    setVisible: setVisibility,
    reposition: positionTimelineDock,
    getEvents: () => events.slice()
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initWhenMapExists(), { once: true });
  } else {
    initWhenMapExists();
  }
})();
