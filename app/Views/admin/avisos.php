<?php require __DIR__ . '/_nav.php'; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="mb-8">
    <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Cumplimiento Ley de Protección de Datos (Dic. 2026)</span>
    <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white uppercase mt-1">Convocatorias &amp; Avisos</h1>
    <p class="text-sm text-slate-400">Segmenta por disciplina, país o trayectoria. Quienes revocaron su permiso quedan excluidos automáticamente.</p>
  </div>

  <!-- Filtros de Segmentación -->
  <form method="get" action="<?= e(base_url('/admin/avisos')) ?>" class="sport-card rounded-2xl p-5 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <div>
      <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Disciplina</label>
      <select name="filtro_disciplina" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white">
        <option value="Todas">Todas</option>
        <?php foreach ($disciplinas as $d): ?>
          <option value="<?= e($d['nombre']) ?>" <?= $fDisciplina === $d['nombre'] ? 'selected' : '' ?>><?= e($d['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">País</label>
      <select name="filtro_pais" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white">
        <option value="Todos">Todos</option>
        <?php foreach ($paises as $p): ?>
          <option value="<?= e($p['pais']) ?>" <?= $fPais === $p['pais'] ? 'selected' : '' ?>><?= e($p['pais']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Carreras mínimas</label>
      <input type="number" name="filtro_min_carreras" min="0" value="<?= (int) $fMinCarreras ?>"
             class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white">
    </div>
    <button type="submit" class="py-2.5 rounded-xl bg-[#1E293B] hover:bg-[#EA580C] text-white font-bold text-xs uppercase tracking-wider transition">
      Aplicar Filtro
    </button>
  </form>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
    <!-- Redactar Convocatoria + Plantillas rápidas -->
    <div class="lg:col-span-7 sport-card rounded-2xl p-6">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h2 class="font-display text-2xl font-bold text-white uppercase">Redactar Aviso</h2>
        <span class="px-3 py-1 rounded-lg bg-emerald-950/50 border border-emerald-800/50 text-emerald-300 text-xs font-bold">
          <?= count($autorizados) ?> destinatarios autorizados
        </span>
      </div>

      <!-- Plantillas de 1 clic para demo rápida -->
      <div class="flex flex-wrap gap-2 mb-4">
        <button type="button" onclick="fillTemplate('Preventa exclusiva CVO 2027 — Cupos preferenciales', 'Hola atleta, ya abrimos la preventa para Conquista Volcán Osorno 2027 en Las Cascadas. Revisa tu historial y asegura tu dorsal.')"
                class="px-2.5 py-1 rounded-lg bg-[#0B1120] border border-[#1E293B] hover:border-[#EA580C] text-[11px] font-semibold text-slate-300 transition">
          + Plantilla Preventa CVO
        </button>
        <button type="button" onclick="fillTemplate('Aviso de ruta Antillanca Trail — Equipamiento', 'Recordatorio oficial: se pronostica viento en filo Casablanca. Llevar cortaviento impermeable obligatorio en tu mochila.')"
                class="px-2.5 py-1 rounded-lg bg-[#0B1120] border border-[#1E293B] hover:border-[#EA580C] text-[11px] font-semibold text-slate-300 transition">
          + Plantilla Clima Antillanca
        </button>
      </div>

      <form method="post" action="<?= e(base_url('/admin/avisos')) ?>" class="space-y-4">
        <input type="hidden" name="action" value="send_aviso">
        <input type="hidden" name="filtro_disciplina" value="<?= e($fDisciplina) ?>">
        <input type="hidden" name="filtro_pais" value="<?= e($fPais) ?>">
        <input type="hidden" name="filtro_min_carreras" value="<?= (int) $fMinCarreras ?>">

        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Asunto</label>
          <input id="avisoAsunto" type="text" name="asunto" required placeholder="Ej. Preventa exclusiva CVO 2027 — Volcán Osorno"
                 class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
        </div>
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Mensaje</label>
          <textarea id="avisoMensaje" name="mensaje" rows="4" required placeholder="Escribe el comunicado para los corredores..."
                    class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]"></textarea>
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-orange-950/50 transition">
          Enviar a <?= count($autorizados) ?> Atletas Autorizados
        </button>
      </form>
    </div>

    <!-- Lista de Autorizados vs Excluidos por Privacidad -->
    <div class="lg:col-span-5 sport-card rounded-2xl p-6 space-y-4">
      <h2 class="font-display text-2xl font-bold text-white uppercase">Control de Privacidad</h2>

      <?php if (!empty($bloqueados)): ?>
        <div class="rounded-xl bg-red-950/40 border border-red-800/50 p-4">
          <div class="text-xs font-bold uppercase text-red-300 mb-2">
            ⛔ Excluidos automáticamente (<?= count($bloqueados) ?> sin permiso)
          </div>
          <ul class="text-xs text-red-200/80 space-y-1">
            <?php foreach ($bloqueados as $b): ?>
              <li>• <?= e($b['nombre_completo']) ?> (<?= e($b['email']) ?>)</li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="rounded-xl bg-[#0B1120] border border-[#1E293B] p-4">
        <div class="text-xs font-bold uppercase text-emerald-300 mb-2">
          ✓ Habilitados para recibir aviso (<?= count($autorizados) ?>)
        </div>
        <div class="max-h-56 overflow-y-auto space-y-1.5 text-xs text-slate-300">
          <?php foreach ($autorizados as $a): ?>
            <div class="flex items-center justify-between border-b border-[#1E293B]/60 pb-1.5">
              <span>
                <span class="px-1 py-0.5 rounded bg-[#1E293B] text-[9px] font-bold mr-1"><?= e(country_code($a['pais'])) ?></span>
                <?= e($a['nombre_completo']) ?>
              </span>
              <span class="text-slate-400 font-mono"><?= (int) $a['total_carreras'] ?> carr.</span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Historial de envíos -->
  <div class="sport-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-[#1E293B] bg-[#0B1120]">
      <h3 class="font-display text-xl font-bold text-white uppercase">Registro de Envíos Auditados</h3>
    </div>
    <div class="divide-y divide-[#1E293B] text-xs">
      <?php foreach ($historialAvisos as $av): ?>
        <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div>
            <div class="font-bold text-white text-sm"><?= e($av['asunto']) ?></div>
            <div class="text-slate-400">Filtros: <?= e($av['filtro_disciplina']) ?> · <?= e($av['filtro_pais']) ?> · Min <?= (int) $av['filtro_min_carreras'] ?> carr.</div>
          </div>
          <div class="flex items-center gap-2.5">
            <span class="px-2.5 py-1 rounded bg-emerald-950/50 border border-emerald-800/50 text-emerald-300 font-bold"><?= (int) $av['total_destinatarios'] ?> enviados</span>
            <span class="px-2.5 py-1 rounded bg-red-950/50 border border-red-800/50 text-red-300 font-bold"><?= (int) $av['bloqueados_sin_consentimiento'] ?> excluidos</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
function fillTemplate(asunto, mensaje) {
  document.getElementById('avisoAsunto').value = asunto;
  document.getElementById('avisoMensaje').value = mensaje;
}
</script>
