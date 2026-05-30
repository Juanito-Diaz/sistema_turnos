<?php
require("vendor/autoload.php");
DB::$user = 'root';
DB::$password = 'root';
DB::$dbName = 'sistema_turnos';
DB::$host = 'localhost';

// ── Datos compartidos ──────────────────────────────────────────────
$servicios = DB::query("SELECT * FROM tipo_modulo ORDER BY id ASC");
$espera_all = DB::query("SELECT t.*, tm.nombre AS servicio FROM turno t JOIN tipo_modulo tm ON t.fk_tipo_modulo=tm.id WHERE t.fk_estado=1 ORDER BY t.id ASC");
$activos_all = DB::query("SELECT t.*, tm.nombre AS servicio FROM turno t JOIN tipo_modulo tm ON t.fk_tipo_modulo=tm.id WHERE t.fk_estado=2 ORDER BY t.fecha_hora_atencion DESC");
$completados_all = DB::query("SELECT t.*, tm.nombre AS servicio FROM turno t JOIN tipo_modulo tm ON t.fk_tipo_modulo=tm.id WHERE t.fk_estado=3 ORDER BY t.fecha_hora_atencion DESC LIMIT 20");
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema de Turnos | Simple & Clean</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --bg: #f9fafb;
      --surface: #ffffff;
      --primary: #2563eb;
      /* Professional Blue */
      --primary-soft: #eff6ff;
      --secondary: #64748b;
      --success: #059669;
      --danger: #dc2626;
      --text-main: #111827;
      --text-muted: #6b7280;
      --border: #e5e7eb;
      --radius: 12px;
      --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: var(--bg);
      color: var(--text-main);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.6;
    }

    /* ── TOPBAR ─────────────────────────────────────────────────────── */
    .topbar {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 32px;
      height: 64px;
      flex-shrink: 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--text-main);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .logo i {
      color: var(--primary);
    }

    #clock {
      font-weight: 500;
      font-size: 0.95rem;
      color: var(--secondary);
      background: var(--bg);
      padding: 6px 14px;
      border-radius: 8px;
      border: 1px solid var(--border);
    }

    /* ── NAVIGATION ─────────────────────────────────────────────────── */
    .nav-container {
      background: var(--surface);
      border-bottom: 1px solid var(--border);
      padding: 0 32px;
    }

    .tabs {
      display: flex;
      gap: 32px;
    }

    .tab {
      padding: 16px 0;
      cursor: pointer;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--text-muted);
      position: relative;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .tab:hover {
      color: var(--text-main);
    }

    .tab.active {
      color: var(--primary);
    }

    .tab.active::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 2px;
      background: var(--primary);
    }

    /* ── VIEWS ──────────────────────────────────────────────────────── */
    .view {
      display: none;
      flex: 1;
      padding: 40px;
    }

    .view.active {
      display: block;
    }

    /* ── KIOSKO ─────────────────────────────────────────────────────── */
    .kiosko-container {
      max-width: 480px;
      margin: 0 auto;
    }

    .kiosko-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 40px;
      box-shadow: var(--shadow-lg);
    }

    .kiosko-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .kiosko-header h2 {
      font-size: 1.75rem;
      margin-bottom: 8px;
      font-weight: 700;
      color: var(--text-main);
    }

    .kiosko-header p {
      color: var(--text-muted);
      font-size: 0.95rem;
    }

    .status-badge {
      background: var(--primary-soft);
      color: var(--primary);
      padding: 6px 12px;
      border-radius: 6px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 600;
      font-size: 0.85rem;
      margin-bottom: 24px;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 6px;
    }

    .input-group input,
    .input-group select {
      width: 100%;
      padding: 12px 16px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 8px;
      color: var(--text-main);
      font-family: inherit;
      font-size: 1rem;
      transition: border-color 0.2s;
    }

    .input-group input:focus,
    .input-group select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .btn-primary {
      width: 100%;
      padding: 14px;
      background: var(--primary);
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.2s;
    }

    .btn-primary:hover {
      opacity: 0.9;
    }

    .btn-primary:disabled {
      background: var(--border);
      cursor: not-allowed;
    }

    .ticket-result {
      margin-top: 32px;
      padding: 32px;
      background: var(--bg);
      border-radius: var(--radius);
      text-align: center;
      border: 2px dashed var(--border);
      display: none;
    }

    .ticket-result .folio {
      font-size: 4.5rem;
      font-weight: 800;
      line-height: 1;
      color: var(--primary);
      margin-bottom: 12px;
    }

    /* ── MONITOR ──────────────────────────────────────────────────── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 24px;
      margin-bottom: 40px;
    }

    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px;
      text-align: center;
      box-shadow: var(--shadow);
    }

    .stat-card h4 {
      font-size: 0.85rem;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 8px;
    }

    .stat-card .value {
      font-size: 2.25rem;
      font-weight: 700;
      color: var(--text-main);
    }

    .monitor-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 32px;
    }

    .col-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .col-header {
      padding: 16px 24px;
      background: var(--bg);
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .col-header h3 {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--secondary);
    }

    .turn-list {
      padding: 8px 0;
    }

    .turn-item {
      padding: 16px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid var(--bg);
    }

    .turn-item:last-child {
      border-bottom: none;
    }

    .turn-item .code {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
    }

    .turn-item .name {
      font-weight: 500;
      font-size: 1rem;
      color: var(--text-main);
    }

    /* ── PANELS ─────────────────────────────────────────────────────── */
    .panel-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }

    .full-width {
      grid-column: 1 / -1;
    }

    .table-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .table-card-header {
      padding: 16px 24px;
      background: var(--bg);
      border-bottom: 1px solid var(--border);
      font-weight: 700;
      font-size: 0.9rem;
      color: var(--secondary);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      padding: 12px 24px;
      font-size: 0.75rem;
      color: var(--text-muted);
      text-transform: uppercase;
      border-bottom: 1px solid var(--border);
    }

    td {
      padding: 16px 24px;
      border-bottom: 1px solid var(--border);
      font-size: 0.95rem;
    }

    .btn-action {
      padding: 8px 16px;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.85rem;
      cursor: pointer;
      transition: all 0.2s;
      border: 1px solid var(--border);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .btn-call {
      background: var(--primary);
      color: #fff;
      border-color: var(--primary);
    }

    .btn-done {
      background: var(--surface);
      color: var(--success);
      border-color: var(--success);
    }

    .btn-action:hover {
      opacity: 0.8;
    }

    /* ── UTILS ──────────────────────────────────────────────────────── */
    #toast {
      position: fixed;
      bottom: 32px;
      right: 32px;
      z-index: 2000;
      background: var(--text-main);
      color: #fff;
      border-radius: 8px;
      padding: 12px 20px;
      font-weight: 500;
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: var(--shadow-lg);
      transform: translateY(100px);
      opacity: 0;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    #toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: var(--bg);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--border);
      border-radius: 10px;
    }

    @media (max-width: 1024px) {
      .panel-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <div class="topbar">
    <div class="logo">
      <i class="bi bi-stack"></i>
      Topicos<span>de programación</span>
    </div>
    <div id="clock">00:00:00</div>
  </div>

  <div class="nav-container">
    <div class="tabs">
      <div class="tab active" onclick="switchTab('kiosko')" id="tab-kiosko">Kiosko</div>
      <div class="tab" onclick="switchTab('monitor')" id="tab-monitor">Pantalla Monitor</div>
      <div class="tab" onclick="switchTab('modulos')" id="tab-modulos">Administración</div>
    </div>
  </div>

  <div class="view active" id="view-kiosko">
    <div class="kiosko-container">
      <div class="kiosko-card">
        <div class="kiosko-header">
          <h2>Bienvenido</h2>
          <p>Obtén tu turno de atención en un paso.</p>
        </div>

        <div class="status-badge">
          <i class="bi bi-people-fill"></i>
          <span><strong id="cnt-kiosko"><?= count($espera_all) ?></strong> personas esperando</span>
        </div>

        <div class="input-group">
          <label>Nombre del Usuario</label>
          <input type="text" id="nombre_cliente" placeholder="Nombre completo" autocomplete="off">
        </div>

        <div class="input-group">
          <label>Servicio o Ventanilla</label>
          <select id="modulo_kiosko">
            <?php foreach ($servicios as $s): ?>
              <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <button class="btn-primary" id="btnGenerar" onclick="generarFolio()">GENERAR TURNO</button>

        <div class="ticket-result" id="resultBox">
          <div style="font-size: 0.85rem; font-weight: 600; color: var(--secondary); margin-bottom: 8px;">TU FOLIO ES
          </div>
          <div class="folio" id="folioNum">---</div>
          <div id="folioNombre" style="font-weight: 500; color: var(--text-main);"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="view" id="view-monitor">
    <div class="stats-grid">
      <div class="stat-card">
        <h4>En Espera</h4>
        <div class="value"><?= count($espera_all) ?></div>
      </div>
      <div class="stat-card">
        <h4>Atendiendo</h4>
        <div class="value"><?= count($activos_all) ?></div>
      </div>
      <div class="stat-card">
        <h4>Listos</h4>
        <div class="value"><?= count($completados_all) ?></div>
      </div>
    </div>

    <div class="monitor-grid">
      <div class="col-card">
        <div class="col-header">
          <h3>SIGUIENTES</h3>
        </div>
        <div class="turn-list">
          <?php foreach ($espera_all as $t): ?>
            <div class="turn-item">
              <div class="code"><?= $t['codigo'] ?></div>
              <div class="name"><?= htmlspecialchars($t['nombre_cliente']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-card">
        <div class="col-header">
          <h3>EN ATENCIÓN</h3>
        </div>
        <div class="turn-list">
          <?php foreach ($activos_all as $t): ?>
            <div class="turn-item">
              <div class="code" style="color: var(--success)"><?= $t['codigo'] ?></div>
              <div class="name"><?= htmlspecialchars($t['nombre_cliente']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-card">
        <div class="col-header">
          <h3>RECIENTES</h3>
        </div>
        <div class="turn-list">
          <?php foreach ($completados_all as $t): ?>
            <div class="turn-item">
              <div class="code" style="color: var(--secondary); opacity: 0.5"><?= $t['codigo'] ?></div>
              <div class="name" style="opacity: 0.5"><?= htmlspecialchars($t['nombre_cliente']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="view" id="view-modulos">
    <div style="margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between;">
      <h2 style="font-size: 1.5rem; font-weight: 700;">Panel de Atención</h2>
      <div style="display: flex; align-items: center; gap: 12px;">
        <span style="font-weight: 500; color: var(--text-muted);">Ventanilla Seleccionada:</span>
        <select id="mod-selector" onchange="filtrarModulo()"
          style="background: var(--surface); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--border); font-weight: 600;">
          <?php foreach ($servicios as $s): ?>
            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="panel-grid">
      <div class="table-card">
        <div class="table-card-header">PRÓXIMOS</div>
        <table>
          <thead>
            <tr>
              <th>Folio</th>
              <th>Nombre</th>
              <th style="text-align:right">Acción</th>
            </tr>
          </thead>
          <tbody id="tbody-mod-espera"></tbody>
        </table>
      </div>

      <div class="table-card">
        <div class="table-card-header" style="color: var(--primary)">ACTIVOS</div>
        <table>
          <thead>
            <tr>
              <th>Folio</th>
              <th>Nombre</th>
              <th style="text-align:right">Acción</th>
            </tr>
          </thead>
          <tbody id="tbody-mod-activo"></tbody>
        </table>
      </div>

      <div class="table-card full-width">
        <div class="table-card-header">HISTORIAL RECIENTE</div>
        <table>
          <thead>
            <tr>
              <th>Folio</th>
              <th>Nombre</th>
              <th style="text-align:right">Estado</th>
            </tr>
          </thead>
          <tbody id="tbody-mod-done"></tbody>
        </table>
      </div>
    </div>
  </div>

  <div id="toast"></div>

  <script>
    const ESPERA = <?= json_encode(array_values($espera_all)) ?>;
    const ACTIVOS = <?= json_encode(array_values($activos_all)) ?>;
    const COMPLETADOS = <?= json_encode(array_values($completados_all)) ?>;

    function tick() {
      document.getElementById('clock').textContent = new Date().toLocaleTimeString('es-MX');
    }
    setInterval(tick, 1000); tick();

    function switchTab(name) {
      document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
      document.getElementById('tab-' + name).classList.add('active');
      document.getElementById('view-' + name).classList.add('active');
      if (name === 'modulos') filtrarModulo();
    }

    function showToast(msg, type = 'success') {
      const t = document.getElementById('toast');
      t.innerHTML = `<span>${msg}</span>`;
      t.style.background = type === 'success' ? 'var(--text-main)' : 'var(--danger)';
      t.classList.add('show');
      setTimeout(() => t.classList.remove('show'), 3000);
    }

    function generarFolio() {
      const nombre = document.getElementById('nombre_cliente').value.trim();
      const id_tipo = document.getElementById('modulo_kiosko').value;
      if (!nombre) { showToast('Por favor escribe tu nombre', 'error'); return; }

      const btn = document.getElementById('btnGenerar');
      btn.disabled = true;
      btn.textContent = 'GENERANDO...';

      const fd = new FormData();
      fd.append('id_tipo', id_tipo); fd.append('nombre', nombre);

      fetch('genera.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            document.getElementById('folioNum').textContent = data.folio;
            document.getElementById('folioNombre').textContent = nombre;
            document.getElementById('resultBox').style.display = 'block';
            showToast('Turno generado correctamente');
            setTimeout(() => location.reload(), 3000);
          } else {
            showToast('Error al generar folio', 'error');
            btn.disabled = false;
            btn.textContent = 'GENERAR TURNO';
          }
        });
    }

    function filtrarModulo() {
      const modId = parseInt(document.getElementById('mod-selector').value);
      const miEspera = ESPERA.filter(t => t.fk_tipo_modulo == modId);
      const miActivos = ACTIVOS.filter(t => t.fk_tipo_modulo == modId);
      const miDone = COMPLETADOS.filter(t => t.fk_tipo_modulo == modId);

      document.getElementById('tbody-mod-espera').innerHTML = miEspera.map(t => `
    <tr>
      <td><span style="font-weight:700; color:var(--primary);">${t.codigo}</span></td>
      <td>${t.nombre_cliente}</td>
      <td style="text-align:right"><a href="atender_turno.php?id=${t.id}" class="btn-action btn-call">Llamar</a></td>
    </tr>`).join('') || '<tr><td colspan="3" style="text-align:center; padding:32px; color:var(--text-muted)">Vacío</td></tr>';

      document.getElementById('tbody-mod-activo').innerHTML = miActivos.map(t => `
    <tr>
      <td><span style="font-weight:700; color:var(--primary);">${t.codigo}</span></td>
      <td>${t.nombre_cliente}</td>
      <td style="text-align:right"><a href="finalizar_turno.php?id=${t.id}" class="btn-action btn-done">Listo</a></td>
    </tr>`).join('') || '<tr><td colspan="3" style="text-align:center; padding:32px; color:var(--text-muted)">Nadie activo</td></tr>';

      document.getElementById('tbody-mod-done').innerHTML = miDone.map(t => `
    <tr>
      <td><span style="font-weight:700; color:var(--secondary); opacity:0.6">${t.codigo}</span></td>
      <td style="opacity:0.6">${t.nombre_cliente}</td>
      <td style="text-align:right; color:var(--success); font-size:0.8rem; font-weight:700;">COMPLETADO</td>
    </tr>`).join('') || '<tr><td colspan="3" style="text-align:center; padding:32px; color:var(--text-muted)">Sin historial</td></tr>';
    }

    document.getElementById('mod-selector').dispatchEvent(new Event('change'));
  </script>
</body>

</html>