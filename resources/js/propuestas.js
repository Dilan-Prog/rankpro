/**
 * Módulo Propuestas — Propuesta de Continuidad SEO.
 *
 * Índice: filtros client-side (como reportes.js), modal "Nueva Propuesta"
 * (fetch + navegación al show_url, igual que reportes/ads/seo), borrado con
 * window.confirm() nativo.
 *
 * Editor (show.blade.php): 6 pestañas, cada una con UN payload JSON por
 * sección — mismo patrón que initFasePanel() en seo.js (debounce 800ms en
 * input/change + guardado inmediato en blur) — adaptado para también leer
 * listas de filas repetibles (arreglos de objetos y de strings sueltos).
 * En vez de escribir una función de alta/baja por tabla (habría ~10 casi
 * idénticas), hay UN solo motor genérico de "row-list" que:
 *   - agrega una fila clonando la última fila existente y vaciando sus
 *     valores (todo row-list siempre tiene al menos una fila sembrada por
 *     Plantilla::vacio(), así que siempre hay algo que clonar);
 *   - lee cada fila vía [data-field] para armar el arreglo del payload;
 *   - respeta un mínimo (no deja bajar de data-row-list-min) y opcionalmente
 *     un máximo (data-row-list-max, usado solo por estadisticas_destacadas).
 */
(function () {
  "use strict";

  const { toast, debounce, openModal, closeModal } = window.AgencyOS;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  function escapeHtml(value) {
    return String(value == null ? "" : value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }

  function jsonHeaders() {
    return {
      "Content-Type": "application/json",
      Accept: "application/json",
      "X-CSRF-TOKEN": csrfToken,
    };
  }

  /** Como request() de reportes.js: rechaza con err.status/err.body en cualquier respuesta no-2xx. */
  function request(url, method, payload) {
    return fetch(url, {
      method,
      headers: jsonHeaders(),
      body: method === "GET" ? undefined : JSON.stringify(payload || {}),
    }).then((res) =>
      res
        .json()
        .catch(() => ({}))
        .then((body) => {
          if (!res.ok) {
            const error = new Error("request_failed");
            error.status = res.status;
            error.body = body;
            throw error;
          }
          return body;
        })
    );
  }

  function urlTemplate(template, id) {
    return String(template || "").replace("__ID__", id);
  }

  // ==========================================================================
  // Índice
  // ==========================================================================

  function initPropuestaFiltros() {
    const search = document.getElementById("propuestaSearch");
    const clienteFilter = document.getElementById("propuestaClienteFilter");
    const estadoFilter = document.getElementById("propuestaEstadoFilter");
    if (!search || !clienteFilter || !estadoFilter) return;

    const noResults = document.getElementById("propuestaNoResults");

    function applyFilters() {
      const rows = document.querySelectorAll("[data-propuesta-row]");
      const term = search.value.trim().toLowerCase();
      const cliente = clienteFilter.value;
      const estado = estadoFilter.value;
      let visible = 0;

      rows.forEach((row) => {
        const show =
          (!term || (row.dataset.search || "").includes(term)) &&
          (cliente === "all" || row.dataset.cliente === cliente) &&
          (estado === "all" || row.dataset.estado === estado);
        row.style.display = show ? "" : "none";
        if (show) visible++;
      });

      if (noResults) noResults.hidden = visible !== 0 || rows.length === 0;
    }

    search.addEventListener("input", debounce(applyFilters, 150));
    clienteFilter.addEventListener("change", applyFilters);
    estadoFilter.addEventListener("change", applyFilters);
  }

  /**
   * campanasPorCliente llega serializado por PropuestaController::index()
   * como objeto {cliente_id: [{id, cliente_id, nombre}, ...]} — mismo patrón
   * que el banco de keywords embebido en seo/show.blade.php + seo.js
   * (getKeywordBank()): un solo JSON parseado una vez, filtrado en JS, sin
   * ida y vuelta al servidor por cliente elegido.
   */
  function initPropuestaModal() {
    const form = document.getElementById("propuestaForm");
    if (!form) return;

    let campanasPorCliente = {};
    try {
      campanasPorCliente = JSON.parse(form.dataset.campanasPorCliente || "{}");
    } catch (e) {
      campanasPorCliente = {};
    }

    const clienteSelect = document.getElementById("pf_cliente_id");
    const campanaSelect = document.getElementById("pf_seo_campana_id");

    function rebuildCampanas() {
      const clienteId = clienteSelect.value;
      if (!clienteId) {
        campanaSelect.disabled = true;
        campanaSelect.innerHTML = '<option value="">Elige primero un cliente</option>';
        return;
      }
      campanaSelect.disabled = false;
      const campanas = campanasPorCliente[clienteId] || [];
      const options = ['<option value="">— Sin campaña —</option>'].concat(
        campanas.map((c) => `<option value="${c.id}">${escapeHtml(c.nombre)}</option>`)
      );
      campanaSelect.innerHTML = options.join("");
    }

    clienteSelect.addEventListener("change", rebuildCampanas);

    document.querySelectorAll("[data-open-propuesta-modal]").forEach((btn) => {
      btn.addEventListener("click", () => {
        form.reset();
        form.querySelectorAll("[data-error-for]").forEach((el) => (el.textContent = ""));
        rebuildCampanas();
        openModal("propuestaModal");
      });
    });

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      form.querySelectorAll("[data-error-for]").forEach((el) => (el.textContent = ""));

      const payload = {
        cliente_id: clienteSelect.value || null,
        seo_campana_id: campanaSelect.value || null,
        titulo: form.querySelector("#pf_titulo").value,
      };

      const submitBtn = form.querySelector("[data-propuesta-submit]");
      if (submitBtn) submitBtn.disabled = true;

      request(form.dataset.storeAction, "POST", payload)
        .then((data) => {
          // Nace con la plantilla de las 5 secciones sembrada: directo al editor.
          window.location.href = data.show_url;
        })
        .catch((error) => {
          if (submitBtn) submitBtn.disabled = false;
          const errores = error.body && error.body.errors;
          if (errores) {
            Object.keys(errores).forEach((campo) => {
              const slot = form.querySelector(`[data-error-for="${campo}"]`);
              if (slot) slot.textContent = errores[campo][0];
            });
            return;
          }
          toast("No se pudo crear la propuesta.", "error");
        });
    });
  }

  function initPropuestaDelete() {
    const tabla = document.querySelector("[data-propuestas-tabla]");
    if (!tabla) return;

    const destroyUrl = tabla.dataset.propuestaDestroyUrl;

    tabla.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-delete-propuesta]");
      if (!btn) return;
      const row = btn.closest("[data-propuesta-row]");
      if (!window.confirm("¿Eliminar esta propuesta? Esta acción no se puede deshacer.")) return;

      request(urlTemplate(destroyUrl, btn.dataset.deletePropuesta), "DELETE")
        .then(() => {
          row.remove();
          toast("Propuesta eliminada.", "success");
          if (!document.querySelector("[data-propuesta-row]")) {
            tabla.hidden = true;
            const empty = document.querySelector("[data-propuestas-empty]");
            if (empty) empty.hidden = false;
          }
        })
        .catch(() => toast("No se pudo eliminar la propuesta.", "error"));
    });
  }

  // ==========================================================================
  // Editor — motor genérico de listas de filas repetibles
  // ==========================================================================

  function rowListMin(container) {
    return parseInt(container.dataset.rowListMin || "0", 10) || 0;
  }

  function rowListMax(container) {
    const raw = container.dataset.rowListMax;
    if (!raw) return null;
    const max = parseInt(raw, 10);
    return Number.isNaN(max) ? null : max;
  }

  function rowsOf(container) {
    return Array.from(container.querySelectorAll(":scope > [data-row]"));
  }

  /** Clona la última fila (siempre hay al menos una: Plantilla::vacio() siembra todas las listas) y vacía sus valores. */
  function cloneEmptyRow(container) {
    const rows = rowsOf(container);
    const last = rows[rows.length - 1];
    if (!last) return null;
    const clone = last.cloneNode(true);
    clone.querySelectorAll("input, textarea").forEach((el) => {
      el.value = "";
    });
    clone.querySelectorAll("select").forEach((el) => {
      el.selectedIndex = 0;
    });
    return clone;
  }

  /** Ganchos cosméticos por lista: renumerar "BLOQUE N" y las letras A/B/C tras agregar/quitar filas. */
  const ROW_LIST_HOOKS = {
    estadisticas_destacadas: (rows) => {
      rows.forEach((row, i) => {
        const badge = row.querySelector("[data-row-badge]");
        if (badge) badge.textContent = "BLOQUE " + (i + 1);
      });
    },
    opciones_renegociacion: (rows) => {
      rows.forEach((row, i) => {
        const letter = row.querySelector(".row-card__letter");
        if (letter) letter.textContent = String.fromCharCode(65 + i);
      });
    },
  };

  function updateRowListButtons(container) {
    const rows = rowsOf(container);
    const min = rowListMin(container);
    const max = rowListMax(container);
    const name = container.dataset.rowList;

    const addBtn = document.querySelector(`[data-row-add="${name}"]`);
    if (addBtn) addBtn.disabled = max !== null && rows.length >= max;

    rows.forEach((row) => {
      const removeBtn = row.querySelector("[data-row-remove]");
      if (removeBtn) removeBtn.disabled = rows.length <= min;
    });

    const hook = ROW_LIST_HOOKS[name];
    if (hook) hook(rows);
  }

  function initRowLists(root) {
    root.querySelectorAll("[data-row-list]").forEach(updateRowListButtons);

    root.addEventListener("click", (e) => {
      const addBtn = e.target.closest("[data-row-add]");
      if (addBtn) {
        if (addBtn.disabled) return;
        const name = addBtn.dataset.rowAdd;
        const container = root.querySelector(`[data-row-list="${name}"]`);
        if (!container) return;

        const clone = cloneEmptyRow(container);
        if (!clone) return;
        container.appendChild(clone);
        updateRowListButtons(container);

        const firstField = clone.querySelector("input, textarea");
        if (firstField) firstField.focus();

        savePanel(addBtn.closest("[data-tab-panel]"));
        return;
      }

      const removeBtn = e.target.closest("[data-row-remove]");
      if (removeBtn) {
        if (removeBtn.disabled) return;
        const row = removeBtn.closest("[data-row]");
        const container = removeBtn.closest("[data-row-list]");
        if (!row || !container) return;

        const rows = rowsOf(container);
        if (rows.length <= rowListMin(container)) {
          toast(`Debe quedar al menos ${rowListMin(container)} fila.`, "warning");
          return;
        }

        row.remove();
        updateRowListButtons(container);
        savePanel(removeBtn.closest("[data-tab-panel]"));
      }
    });
  }

  // ==========================================================================
  // Editor — colección del payload de una pestaña
  // ==========================================================================

  /** Convierte "periodo_comparacion[label_1]" en payload.periodo_comparacion.label_1 (una sola profundidad de corchetes, la única que usan las pestañas). */
  function setPath(payload, name, value) {
    const match = /^([^[\]]+)((?:\[[^[\]]*\])*)$/.exec(name || "");
    if (!match) return;
    const root = match[1];
    const keys = Array.from(match[2].matchAll(/\[([^[\]]*)\]/g)).map((m) => m[1]);

    if (!keys.length) {
      payload[root] = value;
      return;
    }

    if (typeof payload[root] !== "object" || payload[root] === null || Array.isArray(payload[root])) {
      payload[root] = {};
    }
    let target = payload[root];
    keys.forEach((key, i) => {
      if (i === keys.length - 1) {
        target[key] = value;
      } else {
        if (typeof target[key] !== "object" || target[key] === null) target[key] = {};
        target = target[key];
      }
    });
  }

  /**
   * Colectores propios por pestaña. La de Escenarios no se lee del DOM con
   * [data-autosave]/[data-field]: su estado vive en JS (ver initEscenarios) y
   * se registra aquí para que autosave y flushAllPanels la traten igual que
   * a las demás.
   */
  const PANEL_COLLECTORS = {};

  function collectPanelPayload(panel) {
    const collector = PANEL_COLLECTORS[panel.dataset.tabPanel];
    if (collector) return collector();

    const payload = {};

    panel.querySelectorAll("[data-autosave]").forEach((field) => {
      if (field.closest("[data-row]")) return; // los campos de fila se leen abajo, vía [data-field]
      setPath(payload, field.name || field.id, field.value);
    });

    panel.querySelectorAll("[data-row-list]").forEach((container) => {
      const key = container.dataset.rowList;
      const type = container.dataset.rowListType || "objects";

      payload[key] = rowsOf(container).map((row) => {
        if (type === "strings") {
          const field = row.querySelector("[data-field]");
          return field ? field.value : "";
        }
        const obj = {};
        row.querySelectorAll("[data-field]").forEach((f) => {
          obj[f.dataset.field] = f.value;
        });
        return obj;
      });
    });

    return payload;
  }

  // ==========================================================================
  // Editor — autoguardado por pestaña (debounce 800ms + guardado en blur)
  // ==========================================================================

  const panelState = new WeakMap();

  function stateOf(panel) {
    let st = panelState.get(panel);
    if (!st) {
      st = { timer: null, saving: null };
      panelState.set(panel, st);
    }
    return st;
  }

  function markSaving() {
    const note = document.querySelector("[data-autosave-note]");
    if (note) {
      note.textContent = "Guardando…";
      note.classList.remove("is-error");
    }
  }

  function markSaved(isError) {
    const note = document.querySelector("[data-autosave-note]");
    if (!note) return;
    note.textContent = isError ? "No se pudo guardar" : "Guardado ✓";
    note.classList.toggle("is-error", !!isError);
    clearTimeout(note._t);
    if (!isError) note._t = setTimeout(() => (note.textContent = ""), 1600);
  }

  function savePanel(panel) {
    if (!panel) return Promise.resolve();
    const st = stateOf(panel);
    clearTimeout(st.timer);
    st.timer = null;

    markSaving();
    st.saving = request(panel.dataset.autosaveUrl, "PATCH", collectPanelPayload(panel))
      .then((data) => {
        markSaved(false);
        limpiarErrores(panel);
        return data;
      })
      .catch((error) => {
        markSaved(true);
        const errores = error && error.status === 422 && error.body && error.body.errors;
        if (errores && Object.keys(errores).length) {
          marcarErrores(panel, errores);
          const primero = errores[Object.keys(errores)[0]];
          toast(Array.isArray(primero) ? primero[0] : String(primero), "error");
          return;
        }
        toast("No se pudo guardar la sección.", "error");
      });
    return st.saving;
  }

  function limpiarErrores(panel) {
    panel.querySelectorAll(".is-invalid").forEach((el) => {
      el.classList.remove("is-invalid");
      el.removeAttribute("title");
    });
  }

  /**
   * Marca los campos que el 422 señala. Las claves de Laravel ("planes.0.precio_mensual",
   * "base.etiquetas_meses.3") se buscan como [data-esc] o [name]; si no hay campo
   * exacto se recorta la clave desde el final hasta dar con el campo que la contiene
   * (p. ej. un elemento de una lista separada por comas).
   */
  function marcarErrores(panel, errores) {
    limpiarErrores(panel);
    Object.keys(errores).forEach((clave) => {
      const partes = clave.split(".");
      while (partes.length) {
        const ruta = partes.join(".");
        const campo = panel.querySelector(`[data-esc="${CSS.escape(ruta)}"], [name="${CSS.escape(ruta)}"]`);
        if (campo) {
          campo.classList.add("is-invalid");
          const mensaje = errores[clave];
          campo.title = Array.isArray(mensaje) ? mensaje[0] : String(mensaje);
          return;
        }
        partes.pop();
      }
    });
  }

  function scheduleSave(panel) {
    if (!panel) return;
    const st = stateOf(panel);
    clearTimeout(st.timer);
    st.timer = setTimeout(() => savePanel(panel), 800);
  }

  function initAutosavePanels(root) {
    const panels = Array.from(root.querySelectorAll("[data-tab-panel]"));

    panels.forEach((panel) => {
      panel.addEventListener("input", (e) => {
        if (e.target.matches("[data-autosave], [data-field]")) scheduleSave(panel);
      });
      panel.addEventListener("change", (e) => {
        if (!e.target.matches("[data-autosave], [data-field]")) return;
        if (e.target.tagName === "SELECT" || e.target.type === "checkbox") scheduleSave(panel);
      });
      // blur no burbujea: se captura en fase de captura sobre el panel completo.
      panel.addEventListener(
        "blur",
        (e) => {
          if (e.target && e.target.matches && e.target.matches("[data-autosave], [data-field]")) {
            savePanel(panel);
          }
        },
        true
      );
    });

    return panels;
  }

  /** Vacía cualquier guardado pendiente antes de navegar a Vista previa o Generar PDF (data-nav-flush). */
  function flushAllPanels(root) {
    const promises = [];
    root.querySelectorAll("[data-tab-panel]").forEach((panel) => {
      const st = stateOf(panel);
      if (st.timer) promises.push(savePanel(panel));
      else if (st.saving) promises.push(st.saving);
    });
    return Promise.all(promises);
  }

  function initNavFlush(root) {
    document.querySelectorAll("[data-nav-flush]").forEach((el) => {
      if (el.tagName === "A") {
        el.addEventListener("click", (e) => {
          e.preventDefault();
          const href = el.href;
          flushAllPanels(root).finally(() => {
            window.location.href = href;
          });
        });
      } else if (el.tagName === "FORM") {
        el.addEventListener("submit", (e) => {
          e.preventDefault();
          flushAllPanels(root).finally(() => el.submit());
        });
      }
    });
  }

  // ==========================================================================
  // Editor — pestañas, estado, subtotales, sugerir keywords
  // ==========================================================================

  function initPropuestaTabs() {
    const tabs = document.querySelectorAll("#propuestaTabs .tabs__item");
    if (!tabs.length) return;

    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        tabs.forEach((t) => t.classList.remove("is-active"));
        tab.classList.add("is-active");
        document.querySelectorAll("[data-tab-panel]").forEach((panel) => {
          panel.hidden = panel.dataset.tabPanel !== tab.dataset.tab;
        });
      });
    });
  }

  // Mismo mapeo de colores que components/badge.blade.php para 'borrador'/'enviada'/'aprobada'/'rechazada'.
  const ESTADO_BADGE = {
    borrador: ["Borrador", "badge--neutral"],
    enviada: ["Enviada", "badge--info"],
    aprobada: ["Aprobada", "badge--success"],
    rechazada: ["Rechazada", "badge--danger"],
  };

  function initEstadoSelect(root) {
    const select = document.getElementById("propuestaEstado");
    const badge = document.querySelector("[data-estado-badge]");
    if (!select) return;

    select.addEventListener("change", () => {
      const previous = select.dataset.previous || select.value;
      request(root.dataset.estadoUrl, "PUT", { estado: select.value })
        .then((data) => {
          select.dataset.previous = data.estado;
          const [label, cls] = ESTADO_BADGE[data.estado] || [data.estado_label, "badge--neutral"];
          if (badge) {
            badge.className = "badge " + cls;
            badge.textContent = label;
          }
          toast("Estado actualizado.", "success");
        })
        .catch(() => {
          select.value = previous;
          toast("No se pudo actualizar el estado.", "error");
        });
    });
    select.dataset.previous = select.value;
  }

  function initSubtotales(root) {
    const precioInput = document.getElementById("rf_precio_mensual");
    const horasInput = document.getElementById("rf_horas_mensuales");
    const tarifaInput = document.getElementById("rf_tarifa_hora");
    const desgloseOut = document.querySelector("[data-desglose-output]");
    const precioEcho = document.querySelector("[data-precio-echo]");
    const horasEcho = document.querySelector("[data-horas-echo]");
    const tarifaEcho = document.querySelector("[data-tarifa-echo]");
    const subtotalOut = document.querySelector("[data-subtotal-output]");
    if (!precioInput && !horasInput && !tarifaInput) return;

    function money(value) {
      if (value === null || value === undefined || value === "" || Number.isNaN(Number(value))) return null;
      return "$" + Number(value).toLocaleString("es-MX", { maximumFractionDigits: 2 });
    }

    function recompute() {
      const precio = precioInput ? precioInput.value : "";
      const horas = horasInput ? horasInput.value : "";
      const tarifa = tarifaInput ? tarifaInput.value : "";

      if (precioEcho) precioEcho.textContent = money(precio) ?? "—";
      if (horasEcho) horasEcho.textContent = horas !== "" ? horas : "—";
      if (tarifaEcho) tarifaEcho.textContent = money(tarifa) ?? "—";

      const horasNum = Number(horas);
      const tarifaNum = Number(tarifa);
      if (horas !== "" && tarifa !== "" && !Number.isNaN(horasNum) && !Number.isNaN(tarifaNum)) {
        const subtotal = money(horasNum * tarifaNum);
        if (desgloseOut) desgloseOut.textContent = `${horas} hrs × ${money(tarifaNum)} = ${subtotal}`;
        if (subtotalOut) subtotalOut.textContent = subtotal;
      } else {
        if (desgloseOut) desgloseOut.textContent = "—";
        if (subtotalOut) subtotalOut.textContent = "—";
      }
    }

    [precioInput, horasInput, tarifaInput].forEach((el) => {
      if (el) el.addEventListener("input", recompute);
    });
    recompute();
  }

  function tablaConsultasRowHtml(fila) {
    return `<tr data-row>
      <td><input class="input" type="text" data-field="consulta" value="${escapeHtml(fila.consulta)}"></td>
      <td><input class="input" type="text" data-field="posicion" value="${escapeHtml(fila.posicion)}"></td>
      <td><input class="input" type="text" data-field="impresiones" value="${escapeHtml(fila.impresiones)}"></td>
      <td><input class="input" type="text" data-field="clics" value="${escapeHtml(fila.clics)}"></td>
      <td><input class="input" type="text" data-field="oportunidad" value="${escapeHtml(fila.oportunidad)}"></td>
      <td><button type="button" class="btn--icon" data-row-remove title="Eliminar"><i class="fa-solid fa-trash"></i></button></td>
    </tr>`;
  }

  /** Llama al endpoint real (Propuesta::sugerirConsultasDesdeBanco()) — nunca un arreglo local fijo. */
  function initSugerirKeywords(root) {
    const btn = document.querySelector("[data-sugerir-keywords]");
    if (!btn) return;

    btn.addEventListener("click", () => {
      if (btn.disabled) return;
      const originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sugiriendo…';

      request(root.dataset.sugerirUrl, "POST", {})
        .then((data) => {
          const container = document.querySelector('[data-tab-panel="situacion"] [data-row-list="tabla_consultas"]');
          const filas = (data.situacion_actual && data.situacion_actual.tabla_consultas) || [];
          if (container && filas.length) {
            container.innerHTML = filas.map(tablaConsultasRowHtml).join("");
            updateRowListButtons(container);
          }
          toast(`${data.agregadas} consulta${data.agregadas === 1 ? "" : "s"} agregada${data.agregadas === 1 ? "" : "s"} desde el banco de keywords.`, "success");
        })
        .catch((error) => {
          const message = (error.body && error.body.message) || "No se pudo sugerir consultas.";
          toast(message, "error");
        })
        .finally(() => {
          btn.disabled = false;
          btn.innerHTML = originalHtml;
        });
    });
  }

  // ==========================================================================
  // Editor — visibilidad por elemento en el PDF
  // ==========================================================================

  /**
   * Interruptores [data-visible="clave"]: deciden qué se imprime en el PDF sin
   * borrar el dato. Van aparte del autosave de contenido (collectPanelPayload
   * lee field.value, que en un checkbox sería "on"): cada cambio manda un PATCH
   * inmediato a la ruta de la sección 'visibilidad' con {visibilidad: {clave: bool}};
   * el servidor fusiona y devuelve el mapa completo.
   *
   * Las claves sin punto (situacion, contexto, plan, condiciones) son la sección
   * entera: al apagarlas, los interruptores de sus bloques (clave "seccion.xxx")
   * se atenúan con .is-oculto para reflejar que el PDF no los imprimirá aunque
   * sigan marcados. La portada no tiene interruptor de sección.
   */
  function initVisibilidad(root) {
    const switches = Array.from(root.querySelectorAll("[data-visible]"));
    if (!switches.length) return;

    const url = root.dataset.visibilidadUrl;

    function seccionDe(clave) {
      const i = clave.indexOf(".");
      return i === -1 ? null : clave.slice(0, i);
    }

    /** Nombre legible para el toast: "Esta sección", el rótulo del campo o el título de la tarjeta. */
    function nombreDe(el) {
      const clave = el.dataset.visible;
      if (seccionDe(clave) === null) return "Esta sección";
      const fieldHead = el.closest(".prop-field-head");
      const th = el.closest("th");
      const card = el.closest(".card");
      const fuente =
        (fieldHead && fieldHead.querySelector(".field__label")) ||
        (th && th.querySelector(".prop-th-switch")) ||
        (card && card.querySelector(".card__header-title"));
      const texto = fuente ? fuente.firstChild && fuente.firstChild.textContent : "";
      return (texto || clave).trim() || clave;
    }

    function switchesDeSeccion(seccion) {
      return switches.filter((el) => seccionDe(el.dataset.visible) === seccion);
    }

    /** Aplica el estado de la sección a sus bloques (label atenuado + título accesible). */
    function reflejarSeccion(seccionSwitch) {
      const seccion = seccionSwitch.dataset.visible;
      const apagada = !seccionSwitch.checked;
      switchesDeSeccion(seccion).forEach((el) => {
        const label = el.closest(".prop-switch") || el;
        label.classList.toggle("is-oculto", apagada);
      });
      const panel = seccionSwitch.closest("[data-tab-panel]");
      if (panel) panel.classList.toggle("is-seccion-oculta", apagada);
    }

    function aplicarMapa(mapa) {
      if (!mapa || typeof mapa !== "object") return;
      switches.forEach((el) => {
        const clave = el.dataset.visible;
        if (Object.prototype.hasOwnProperty.call(mapa, clave)) el.checked = !!mapa[clave];
      });
      switches.filter((el) => seccionDe(el.dataset.visible) === null).forEach(reflejarSeccion);
    }

    switches.forEach((el) => {
      el.addEventListener("change", () => {
        const clave = el.dataset.visible;
        const valor = el.checked;
        const esSeccion = seccionDe(clave) === null;

        if (esSeccion) reflejarSeccion(el);
        el.disabled = true;

        request(url, "PATCH", { visibilidad: { [clave]: valor } })
          .then((data) => {
            aplicarMapa(data && data.visibilidad);
            // toast() escribe con textContent, así que el nombre va sin escapar.
            toast(`${nombreDe(el)}: ${valor ? "se imprimirá" : "no se imprimirá"} en el PDF. El dato se conserva.`, "success");
          })
          .catch((error) => {
            el.checked = !valor;
            if (esSeccion) reflejarSeccion(el);
            const message = (error.body && error.body.message) || "No se pudo guardar la visibilidad en el PDF.";
            toast(message, "error");
          })
          .finally(() => {
            el.disabled = false;
          });
      });
    });

    // Estado inicial: atenuar los bloques de las secciones que ya vienen apagadas.
    switches.filter((el) => seccionDe(el.dataset.visible) === null).forEach(reflejarSeccion);
  }

  // ==========================================================================
  // Editor — pestaña 5 · Escenarios (planes, matriz, gráficas, continuidad)
  // ==========================================================================

  /**
   * Esta pestaña no usa el motor row-list: los planes son columnas (hasta 4) y
   * cada fila de la matriz tiene una celda por plan, así que agregar o quitar un
   * plan reorganiza varias tarjetas a la vez. El estado vive en un objeto JS
   * (sembrado desde el <script type="application/json"> del Blade, o un esqueleto
   * vacío si la columna es null), cada campo [data-esc="ruta.con.puntos"] escribe
   * en él al teclear, y los cambios estructurales (alta/baja, plantilla) vuelven
   * a pintar. El payload es el estado tal cual, registrado en PANEL_COLLECTORS.
   *
   * Las rutas de data-esc coinciden con las claves de error de Laravel, así que
   * un 422 marca el campo exacto (marcarErrores).
   */
  const ESC_COLORES = ["#257de0", "#f47230", "#0FA37F", "#6a4ce2"];
  const ESC_VERDE = "#0FA37F";
  const ESC_MESES = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
  const ESC_MAX = { planes: 4, matriz: 20, items: 6, opciones: 3, meses: 24 };
  const ESC_PLANTILLA = [
    ["cons", "Conservador"],
    ["crec", "Crecimiento"],
    ["rec", "Recomendado"],
    ["agr", "Agresivo"],
  ];
  const ESC_PLAN_NUMEROS = [
    "precio_mensual", "arranque", "meses", "horas_mes", "piezas_mes",
    "meta_m6_min", "meta_m6_max", "meta_m12_min", "meta_m12_max",
    "impresiones_m12", "keywords_top10",
    "impacto_anio1_pct", "impacto_anio2_pct", "reservas_anio1", "reservas_anio2",
  ];

  function escPlanVacio(clave, nombre) {
    const plan = { clave: clave || "", nombre: nombre || "", lema: "", destacado: "", incluye: [] };
    ESC_PLAN_NUMEROS.forEach((k) => (plan[k] = null));
    plan.meses = 12; // mismo valor de partida que Escenarios::vacio()
    return plan;
  }

  function escObj(value) {
    return value && typeof value === "object" && !Array.isArray(value) ? value : {};
  }

  function escArr(value) {
    return Array.isArray(value) ? value : [];
  }

  function escNum(value) {
    if (value === null || value === undefined || value === "") return null;
    const n = Number(value);
    return Number.isNaN(n) ? null : n;
  }

  /** Completa cualquier dato guardado (o null) hasta la forma completa que espera el backend. */
  function escNormalizar(raw) {
    const d = escObj(raw);
    const base = escObj(d.base);
    const dist = escObj(d.distribucion);
    const cont = escObj(d.continuidad);

    const planes = escArr(d.planes).slice(0, ESC_MAX.planes).map((p) => {
      p = escObj(p);
      const plan = escPlanVacio(String(p.clave ?? ""), String(p.nombre ?? ""));
      plan.lema = String(p.lema ?? "");
      plan.destacado = typeof p.destacado === "string" ? p.destacado : "";
      plan.incluye = escArr(p.incluye).map(String);
      ESC_PLAN_NUMEROS.forEach((k) => (plan[k] = escNum(p[k])));
      return plan;
    });

    const estado = {
      titulo: String(d.titulo ?? ""),
      intro: String(d.intro ?? ""),
      moneda: "MXN",
      recomendado: String(d.recomendado ?? ""),
      base: {
        metrica_label: String(base.metrica_label ?? ""),
        valor_actual: escNum(base.valor_actual),
        periodo_actual: String(base.periodo_actual ?? ""),
        etiquetas_meses: escArr(base.etiquetas_meses).map(String).slice(0, ESC_MAX.meses),
        ingreso_anual: escNum(base.ingreso_anual),
      },
      planes,
      matriz: escArr(d.matriz).slice(0, ESC_MAX.matriz).map((r) => {
        r = escObj(r);
        return { concepto: String(r.concepto ?? ""), valores: escArr(r.valores).map((v) => String(v ?? "")) };
      }),
      distribucion: {
        titulo: String(dist.titulo ?? ""),
        centro_label: String(dist.centro_label ?? ""),
        items: escArr(dist.items).slice(0, ESC_MAX.items).map((it) => {
          it = escObj(it);
          return { etiqueta: String(it.etiqueta ?? ""), valor: escNum(it.valor), nota: String(it.nota ?? "") };
        }),
      },
      continuidad: {
        titulo: String(cont.titulo ?? ""),
        texto: String(cont.texto ?? ""),
        etiquetas: escArr(cont.etiquetas).map(String),
        serie_con: escArr(cont.serie_con).map(escNum).filter((n) => n !== null),
        serie_sin: escArr(cont.serie_sin).map(escNum).filter((n) => n !== null),
        corte_indice: escNum(cont.corte_indice),
        opciones: escArr(cont.opciones).slice(0, ESC_MAX.opciones).map((o) => {
          o = escObj(o);
          return { nombre: String(o.nombre ?? ""), precio_mensual: escNum(o.precio_mensual), descripcion: String(o.descripcion ?? "") };
        }),
      },
      supuestos: String(d.supuestos ?? ""),
    };
    escAjustarMatriz(estado);
    return estado;
  }

  /** Cada fila de la matriz lleva exactamente una celda por plan. */
  function escAjustarMatriz(estado) {
    const n = estado.planes.length;
    estado.matriz.forEach((fila) => {
      fila.valores = fila.valores.slice(0, n);
      while (fila.valores.length < n) fila.valores.push("");
    });
  }

  function escGet(obj, ruta) {
    return ruta.split(".").reduce((acc, k) => (acc == null ? undefined : acc[k]), obj);
  }

  function escSet(obj, ruta, valor) {
    const partes = ruta.split(".");
    const ultima = partes.pop();
    const destino = partes.reduce((acc, k) => (acc == null ? undefined : acc[k]), obj);
    if (destino != null) destino[ultima] = valor;
  }

  /** Valor del estado → texto del campo, según data-esc-type. */
  function escAlCampo(tipo, valor) {
    if (tipo === "csv" || tipo === "csvnum") return escArr(valor).join(", ");
    if (tipo === "lines") return escArr(valor).join("\n");
    return valor === null || valor === undefined ? "" : String(valor);
  }

  /** Texto del campo → valor del estado, según data-esc-type. */
  function escDelCampo(el) {
    const tipo = el.dataset.escType || "text";
    if (tipo === "bool") return el.checked;
    if (tipo === "num") return escNum(el.value);
    if (tipo === "int") {
      const n = escNum(el.value);
      return n === null ? null : Math.trunc(n);
    }
    if (tipo === "csv") return el.value.split(",").map((s) => s.trim()).filter(Boolean);
    if (tipo === "csvnum") {
      return el.value
        .split(",")
        .map((s) => s.trim())
        .filter((s) => s !== "")
        .map(Number)
        .filter((n) => !Number.isNaN(n));
    }
    if (tipo === "lines") return el.value.split(/\r?\n/).map((s) => s.trim()).filter(Boolean);
    return el.value;
  }

  function initEscenarios() {
    const panel = document.querySelector('[data-tab-panel="escenarios"]');
    if (!panel) return;

    let guardado = null;
    try {
      const nodo = panel.querySelector("[data-escenarios-json]");
      guardado = nodo ? JSON.parse(nodo.textContent || "null") : null;
    } catch (e) {
      guardado = null;
    }
    const estado = escNormalizar(guardado);

    PANEL_COLLECTORS.escenarios = () => JSON.parse(JSON.stringify(estado));

    const slot = (nombre) => panel.querySelector(`[data-esc-slot="${nombre}"]`);

    // ---------- Constructores de campos ----------

    function campo(etiqueta, ruta, opciones = {}) {
      const tipo = opciones.tipo || "text";
      const valor = escAlCampo(tipo, escGet(estado, ruta));
      const ph = opciones.placeholder ? ` placeholder="${escapeHtml(opciones.placeholder)}"` : "";
      const estilo = opciones.span ? ' style="grid-column: 1 / -1;"' : "";
      const hint = opciones.hint ? `<span class="field__hint">${escapeHtml(opciones.hint)}</span>` : "";
      let control;
      if (opciones.rows) {
        control = `<textarea class="textarea" rows="${opciones.rows}" data-esc="${ruta}" data-esc-type="${tipo}"${ph}>${escapeHtml(valor)}</textarea>`;
      } else {
        const esNumero = tipo === "num" || tipo === "int";
        const attrs = esNumero ? ` type="number" step="${tipo === "int" ? "1" : "any"}"${opciones.min !== undefined ? ` min="${opciones.min}"` : ""}` : ' type="text"';
        control = `<input class="input"${attrs} data-esc="${ruta}" data-esc-type="${tipo}" value="${escapeHtml(valor)}"${ph}>`;
      }
      return `<div class="field"${estilo}>${etiqueta ? `<label class="field__label">${escapeHtml(etiqueta)}</label>` : ""}${control}${hint}</div>`;
    }

    function nombrePlan(plan, i) {
      return plan.nombre.trim() || `Plan ${i + 1}`;
    }

    /**
     * Mismo criterio que Escenarios::claveRecomendada() (el PDF): la clave guardada
     * si existe entre los planes con nombre; si no, el 3.º cuando hay 4, y si no,
     * el último. Así el verde del editor coincide con lo que se imprimirá.
     */
    function recomendadoEfectivo() {
      const claves = estado.planes.filter((p) => p.nombre.trim() !== "").map((p) => p.clave);
      if (!claves.length) return null;
      if (estado.recomendado && claves.includes(estado.recomendado)) return estado.recomendado;
      return claves.length === 4 ? claves[2] : claves[claves.length - 1];
    }

    function colorPlan(plan, i) {
      return plan.clave && plan.clave === recomendadoEfectivo() ? ESC_VERDE : ESC_COLORES[i % ESC_COLORES.length];
    }

    // ---------- Pintado por tarjeta ----------

    function pintarGeneral() {
      const opciones = ['<option value="">— Automático —</option>']
        .concat(
          estado.planes.map(
            (p, i) =>
              `<option value="${escapeHtml(p.clave)}" ${p.clave && p.clave === estado.recomendado ? "selected" : ""}>${escapeHtml(nombrePlan(p, i))}</option>`
          )
        )
        .join("");
      slot("general").innerHTML = `
        <div class="form-grid form-grid--2">
          ${campo("Título de la sección", "titulo", { placeholder: "Escenarios de inversión" })}
          <div class="field">
            <label class="field__label">Plan recomendado</label>
            <select class="select" data-esc="recomendado" data-esc-type="text" ${estado.planes.length ? "" : "disabled"}>${opciones}</select>
            <span class="field__hint">${estado.planes.length ? "Se pinta en verde con la insignia «Recomendado». En automático, el PDF toma el 3.º de 4 planes o el último." : "Agrega planes para elegir el recomendado."}</span>
          </div>
          ${campo("Introducción", "intro", { rows: 3, span: true })}
          ${campo("Supuestos", "supuestos", { rows: 3, span: true, hint: "Nota al pie con los supuestos de la proyección." })}
        </div>`;
    }

    function pintarBase() {
      const hoy = new Date();
      const mesSiguiente = (hoy.getMonth() + 1) % 12;
      const anioSiguiente = hoy.getFullYear() + (hoy.getMonth() === 11 ? 1 : 0);
      const meses = ESC_MESES.map((m, i) => `<option value="${i}" ${i === mesSiguiente ? "selected" : ""}>${m}</option>`).join("");
      slot("base").innerHTML = `
        <div class="form-grid form-grid--2">
          ${campo("Métrica proyectada", "base.metrica_label", { placeholder: "Impresiones mensuales" })}
          ${campo("Valor actual", "base.valor_actual", { tipo: "num", min: 0 })}
          ${campo("Periodo del valor actual", "base.periodo_actual", { placeholder: "Nov 2026" })}
          <div class="field">
            <label class="field__label">Generar etiquetas de 12 meses</label>
            <div class="esc-generar">
              <select class="select" data-esc-gen-mes>${meses}</select>
              <input class="input" type="number" min="2000" max="2100" step="1" data-esc-gen-anio value="${anioSiguiente}">
              <button type="button" class="btn btn--sm btn--secondary" data-esc-action="meses-generar">Generar 12 meses</button>
            </div>
          </div>
          ${campo("Etiquetas de meses (separadas por coma)", "base.etiquetas_meses", {
            tipo: "csv",
            span: true,
            placeholder: "Ene 27, Feb 27, Mar 27…",
            hint: `Hasta ${ESC_MAX.meses} etiquetas; son el eje horizontal de las gráficas.`,
          })}
        </div>`;
    }

    function pintarImpacto() {
      slot("impacto").innerHTML = `
        <div class="form-grid form-grid--2">
          ${campo("Ingreso anual actual (MXN)", "base.ingreso_anual", { tipo: "num", min: 0, hint: "Base sobre la que se aplica el % de impacto de cada plan." })}
        </div>`;
    }

    function pintarPlanes() {
      const cont = slot("planes");
      if (!estado.planes.length) {
        cont.innerHTML = '<p class="field__hint">Aún no hay planes. Usa «+ Plan» o «Cargar plantilla de 4 planes».</p>';
        return;
      }
      cont.innerHTML = estado.planes
        .map((plan, i) => {
          const p = `planes.${i}`;
          return `
          <div class="esc-plan" data-esc-plan="${i}">
            <div class="esc-plan__strip" data-esc-strip></div>
            <div class="esc-plan__body">
              <div class="row-card__head">
                <span class="row-card__badge">PLAN ${i + 1}</span>
                <span class="badge badge--success" data-esc-badge hidden>Recomendado</span>
                <button type="button" class="row-card__remove" data-esc-action="plan-remove" data-index="${i}" title="Quitar plan"><i class="fa-solid fa-xmark"></i></button>
              </div>
              <div class="esc-plan__grid">
                ${campo("Nombre", `${p}.nombre`, { span: true, placeholder: "Crecimiento" })}
                ${campo("Clave", `${p}.clave`, { placeholder: "crec" })}
                ${campo("Destacado", `${p}.destacado`, { placeholder: "Más elegido" })}
                ${campo("Lema", `${p}.lema`, { span: true })}
                <p class="esc-plan__sub">Precio</p>
                ${campo("Precio mensual", `${p}.precio_mensual`, { tipo: "num", min: 0 })}
                ${campo("Arranque (pago único)", `${p}.arranque`, { tipo: "num", min: 0 })}
                <p class="esc-plan__sub">Esfuerzo</p>
                ${campo("Meses", `${p}.meses`, { tipo: "int", min: 0 })}
                ${campo("Horas / mes", `${p}.horas_mes`, { tipo: "num", min: 0 })}
                ${campo("Piezas / mes", `${p}.piezas_mes`, { tipo: "num", min: 0 })}
                ${campo("Keywords top 10", `${p}.keywords_top10`, { tipo: "num", min: 0 })}
                <p class="esc-plan__sub">Metas</p>
                ${campo("Mes 6 · mín", `${p}.meta_m6_min`, { tipo: "num", min: 0 })}
                ${campo("Mes 6 · máx", `${p}.meta_m6_max`, { tipo: "num", min: 0 })}
                ${campo("Mes 12 · mín", `${p}.meta_m12_min`, { tipo: "num", min: 0 })}
                ${campo("Mes 12 · máx", `${p}.meta_m12_max`, { tipo: "num", min: 0 })}
                ${campo("Impresiones mes 12", `${p}.impresiones_m12`, { tipo: "num", min: 0, span: true })}
                <p class="esc-plan__sub">Impacto</p>
                ${campo("Impacto año 1 (%)", `${p}.impacto_anio1_pct`, { tipo: "num" })}
                ${campo("Impacto año 2 (%)", `${p}.impacto_anio2_pct`, { tipo: "num" })}
                ${campo("Reservas año 1", `${p}.reservas_anio1`, { tipo: "num", min: 0 })}
                ${campo("Reservas año 2", `${p}.reservas_anio2`, { tipo: "num", min: 0 })}
                ${campo("Incluye (uno por línea)", `${p}.incluye`, { tipo: "lines", rows: 4, span: true })}
              </div>
            </div>
          </div>`;
        })
        .join("");
      refrescarRecomendado();
    }

    /** Franja de color + insignia, sin repintar las tarjetas (no roba el foco al teclear el nombre). */
    function refrescarRecomendado() {
      const efectivo = recomendadoEfectivo();
      panel.querySelectorAll("[data-esc-plan]").forEach((card) => {
        const i = +card.dataset.escPlan;
        const plan = estado.planes[i];
        if (!plan) return;
        const esRecomendado = !!plan.clave && plan.clave === efectivo;
        card.classList.toggle("is-recomendado", esRecomendado);
        card.querySelector("[data-esc-strip]").style.background = colorPlan(plan, i);
        card.querySelector("[data-esc-badge]").hidden = !esRecomendado;
      });
    }

    function pintarMatriz() {
      const cont = slot("matriz");
      if (!estado.planes.length) {
        cont.innerHTML = '<p class="field__hint">Agrega planes primero: cada plan es una columna de la matriz.</p>';
        return;
      }
      const cabeza = estado.planes
        .map((p, i) => `<th><span class="esc-th-dot" style="background:${colorPlan(p, i)};"></span>${escapeHtml(nombrePlan(p, i))}</th>`)
        .join("");
      const filas = estado.matriz.length
        ? estado.matriz
            .map(
              (fila, r) => `<tr>
                <td>${campo("", `matriz.${r}.concepto`, { placeholder: "Concepto" })}</td>
                ${fila.valores.map((_, c) => `<td>${campo("", `matriz.${r}.valores.${c}`)}</td>`).join("")}
                <td><button type="button" class="btn--icon" data-esc-action="matriz-remove" data-index="${r}" title="Eliminar"><i class="fa-solid fa-trash"></i></button></td>
              </tr>`
            )
            .join("")
        : `<tr><td colspan="${estado.planes.length + 2}"><span class="field__hint">Sin filas. Usa «+ Fila».</span></td></tr>`;
      cont.innerHTML = `<table class="table esc-matriz">
          <thead><tr><th style="width:24%;">Concepto</th>${cabeza}<th style="width:40px;"></th></tr></thead>
          <tbody>${filas}</tbody>
        </table>`;
    }

    function pintarDistribucion() {
      const items = estado.distribucion.items
        .map(
          (_, i) => `<div class="row-list__row esc-row--dist">
            ${campo("", `distribucion.items.${i}.etiqueta`, { placeholder: "Etiqueta" })}
            ${campo("", `distribucion.items.${i}.valor`, { tipo: "num", placeholder: "Valor" })}
            ${campo("", `distribucion.items.${i}.nota`, { placeholder: "Nota" })}
            <button type="button" class="btn--icon" data-esc-action="dist-remove" data-index="${i}" title="Eliminar"><i class="fa-solid fa-xmark"></i></button>
          </div>`
        )
        .join("");
      slot("distribucion").innerHTML = `
        <div class="form-grid form-grid--2">
          ${campo("Título de la gráfica", "distribucion.titulo", { placeholder: "¿A dónde va la inversión?" })}
          ${campo("Texto del centro", "distribucion.centro_label", { placeholder: "100% inversión" })}
        </div>
        <div class="row-list" style="margin-top: var(--space-4);">
          ${items || '<p class="field__hint">Sin segmentos. Usa «+ Segmento».</p>'}
        </div>`;
    }

    function conteoContinuidad() {
      const c = estado.continuidad;
      return `${c.etiquetas.length} etiquetas · ${c.serie_con.length} valores «con» · ${c.serie_sin.length} valores «sin»`;
    }

    function pintarContinuidad() {
      const c = estado.continuidad;
      const opciones = c.opciones
        .map(
          (_, i) => `<div class="row-card esc-opcion">
            <span class="row-card__letter">${String.fromCharCode(65 + i)}</span>
            <button type="button" class="row-card__remove esc-opcion__remove" data-esc-action="opcion-remove" data-index="${i}" title="Quitar"><i class="fa-solid fa-xmark"></i></button>
            ${campo("", `continuidad.opciones.${i}.nombre`, { placeholder: "Nombre de la opción" })}
            ${campo("", `continuidad.opciones.${i}.precio_mensual`, { tipo: "num", min: 0, placeholder: "Precio mensual" })}
            ${campo("", `continuidad.opciones.${i}.descripcion`, { rows: 3, placeholder: "Descripción" })}
          </div>`
        )
        .join("");
      slot("continuidad").innerHTML = `
        <div class="form-grid form-grid--2">
          ${campo("Título", "continuidad.titulo", { placeholder: "¿Qué pasa si se detiene?" })}
          ${campo("Corte (índice del mes)", "continuidad.corte_indice", { tipo: "int", min: 0, hint: "Posición (desde 0) en la que la serie «sin» se separa de la «con»." })}
          ${campo("Texto", "continuidad.texto", { rows: 3, span: true })}
          ${campo("Etiquetas (separadas por coma)", "continuidad.etiquetas", { tipo: "csv", span: true, placeholder: "M1, M2, M3…" })}
          ${campo("Serie con continuidad (números separados por coma)", "continuidad.serie_con", { tipo: "csvnum", placeholder: "100, 120, 150…" })}
          ${campo("Serie sin continuidad (números separados por coma)", "continuidad.serie_sin", { tipo: "csvnum", placeholder: "100, 95, 80…" })}
        </div>
        <p class="field__hint" data-esc-conteo>${conteoContinuidad()}</p>
        <div class="row-grid row-grid--3" style="margin-top: var(--space-4);">
          ${opciones || '<p class="field__hint">Sin opciones. Usa «+ Opción» (hasta 3).</p>'}
        </div>`;
    }

    function actualizarBotones() {
      const tope = {
        "plan-add": estado.planes.length >= ESC_MAX.planes,
        "matriz-add": estado.matriz.length >= ESC_MAX.matriz || !estado.planes.length,
        "dist-add": estado.distribucion.items.length >= ESC_MAX.items,
        "opcion-add": estado.continuidad.opciones.length >= ESC_MAX.opciones,
      };
      Object.keys(tope).forEach((accion) => {
        const btn = panel.querySelector(`[data-esc-action="${accion}"]`);
        if (btn) btn.disabled = tope[accion];
      });
    }

    function pintarTodo() {
      pintarGeneral();
      pintarBase();
      pintarPlanes();
      pintarImpacto();
      pintarMatriz();
      pintarDistribucion();
      pintarContinuidad();
      actualizarBotones();
    }

    /** Tras un cambio estructural: repintar, enfocar opcionalmente y guardar ya (como el alta/baja de row-list). */
    function cambioEstructural(enfocar) {
      pintarTodo();
      if (enfocar) {
        const el = panel.querySelector(`[data-esc="${enfocar}"]`);
        if (el) el.focus();
      }
      savePanel(panel);
    }

    function claveLibre() {
      const usadas = new Set(estado.planes.map((p) => p.clave));
      let n = estado.planes.length + 1;
      while (usadas.has(`plan${n}`)) n++;
      return `plan${n}`;
    }

    // ---------- Acciones (botones) ----------

    const ACCIONES = {
      "plan-add"() {
        if (estado.planes.length >= ESC_MAX.planes) return;
        estado.planes.push(escPlanVacio(claveLibre(), ""));
        escAjustarMatriz(estado);
        cambioEstructural(`planes.${estado.planes.length - 1}.nombre`);
      },
      "plan-remove"(i) {
        const plan = estado.planes[i];
        if (!plan) return;
        if (!window.confirm(`¿Quitar «${nombrePlan(plan, i)}»? También se borra su columna en la matriz.`)) return;
        estado.planes.splice(i, 1);
        estado.matriz.forEach((fila) => fila.valores.splice(i, 1));
        if (plan.clave && plan.clave === estado.recomendado) estado.recomendado = "";
        cambioEstructural();
      },
      plantilla() {
        const vacios = estado.planes.every((p) => !p.nombre.trim() && p.precio_mensual === null && !p.incluye.length);
        if (!vacios && !window.confirm("Esto reemplaza los planes actuales por la plantilla de 4 planes (Conservador, Crecimiento, Recomendado, Agresivo). ¿Continuar?")) return;
        estado.planes = ESC_PLANTILLA.map(([clave, nombre]) => escPlanVacio(clave, nombre));
        estado.recomendado = "rec";
        escAjustarMatriz(estado);
        cambioEstructural();
      },
      "matriz-add"() {
        if (estado.matriz.length >= ESC_MAX.matriz || !estado.planes.length) return;
        estado.matriz.push({ concepto: "", valores: estado.planes.map(() => "") });
        cambioEstructural(`matriz.${estado.matriz.length - 1}.concepto`);
      },
      "matriz-remove"(i) {
        estado.matriz.splice(i, 1);
        cambioEstructural();
      },
      "dist-add"() {
        if (estado.distribucion.items.length >= ESC_MAX.items) return;
        estado.distribucion.items.push({ etiqueta: "", valor: null, nota: "" });
        cambioEstructural(`distribucion.items.${estado.distribucion.items.length - 1}.etiqueta`);
      },
      "dist-remove"(i) {
        estado.distribucion.items.splice(i, 1);
        cambioEstructural();
      },
      "opcion-add"() {
        if (estado.continuidad.opciones.length >= ESC_MAX.opciones) return;
        estado.continuidad.opciones.push({ nombre: "", precio_mensual: null, descripcion: "" });
        cambioEstructural(`continuidad.opciones.${estado.continuidad.opciones.length - 1}.nombre`);
      },
      "opcion-remove"(i) {
        estado.continuidad.opciones.splice(i, 1);
        cambioEstructural();
      },
      "meses-generar"() {
        const mes = parseInt(panel.querySelector("[data-esc-gen-mes]").value, 10) || 0;
        const anio = parseInt(panel.querySelector("[data-esc-gen-anio]").value, 10);
        if (Number.isNaN(anio)) {
          toast("Indica el año de inicio.", "warning");
          return;
        }
        const etiquetas = [];
        for (let k = 0; k < 12; k++) {
          const m = (mes + k) % 12;
          const a = anio + Math.floor((mes + k) / 12);
          etiquetas.push(`${ESC_MESES[m]} ${String(a).slice(-2)}`);
        }
        if (estado.base.etiquetas_meses.length && !window.confirm("¿Reemplazar las etiquetas de meses actuales?")) return;
        estado.base.etiquetas_meses = etiquetas;
        const campoMeses = panel.querySelector('[data-esc="base.etiquetas_meses"]');
        if (campoMeses) campoMeses.value = escAlCampo("csv", etiquetas);
        savePanel(panel);
      },
    };

    panel.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-esc-action]");
      if (!btn || btn.disabled) return;
      const accion = ACCIONES[btn.dataset.escAction];
      if (accion) accion(parseInt(btn.dataset.index, 10));
    });

    // ---------- Campos: escribir en el estado y autoguardar ----------

    function aplicarCampo(el) {
      const ruta = el.dataset.esc;
      const valor = escDelCampo(el);
      el.classList.remove("is-invalid");

      // Renombrar la clave del plan recomendado arrastra la selección.
      const clave = /^planes\.(\d+)\.clave$/.exec(ruta);
      if (clave) {
        const anterior = estado.planes[+clave[1]].clave;
        if (anterior && anterior === estado.recomendado) estado.recomendado = valor;
      }

      escSet(estado, ruta, valor);

      // Lo que depende del nombre/clave de los planes se repinta sin tocar la tarjeta que se edita.
      if (/^planes\.\d+\.(nombre|clave)$/.test(ruta)) {
        pintarGeneral();
        pintarMatriz();
        refrescarRecomendado();
      }
      if (ruta.startsWith("continuidad.")) {
        const conteo = panel.querySelector("[data-esc-conteo]");
        if (conteo) conteo.textContent = conteoContinuidad();
      }
    }

    panel.addEventListener("input", (e) => {
      if (!e.target.matches("[data-esc]")) return;
      if (e.target.tagName === "SELECT" || e.target.type === "checkbox") return; // lo atiende change
      aplicarCampo(e.target);
      scheduleSave(panel);
    });

    panel.addEventListener("change", (e) => {
      if (!e.target.matches("[data-esc]")) return;
      if (e.target.tagName !== "SELECT" && e.target.type !== "checkbox") return;
      aplicarCampo(e.target);
      if (e.target.dataset.esc === "recomendado") {
        refrescarRecomendado();
        pintarMatriz();
      }
      scheduleSave(panel);
    });

    // blur no burbujea: fase de captura, igual que initAutosavePanels.
    panel.addEventListener(
      "blur",
      (e) => {
        const el = e.target;
        if (!el || !el.matches || !el.matches("[data-esc]")) return;
        if (stateOf(panel).timer) savePanel(panel);
      },
      true
    );

    pintarTodo();
  }

  document.addEventListener("shell:ready", () => {
    initPropuestaFiltros();
    initPropuestaModal();
    initPropuestaDelete();

    const root = document.querySelector("[data-propuesta-root]");
    if (!root) return;

    initRowLists(root);
    initAutosavePanels(root);
    initPropuestaTabs();
    initEstadoSelect(root);
    initSubtotales(root);
    initSugerirKeywords(root);
    initEscenarios();
    initVisibilidad(root);
    initNavFlush(root);
  });
})();
