<?php require __DIR__ . '/_nav.php'; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="mb-8">
    <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]">Centralización de Planillas</span>
    <h1 class="font-display text-4xl font-extrabold text-white uppercase mt-1">Importador CSV & Detector de Duplicados</h1>
    <p class="text-sm text-slate-400">Cruza automáticamente por RUT/Pasaporte o Email antes de tocar la base única.</p>
  </div>

  <!-- Formulario de subida CSV -->
  <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6 mb-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
      <h2 class="font-display text-xl font-bold text-white uppercase">Subir Planilla Externa (.csv)</h2>
      <form method="post" action="<?= e(base_url('/admin/importar')) ?>">
        <input type="hidden" name="action" value="demo_batch">
        <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0B1120] hover:bg-[#1E293B] border border-[#84CC16]/50 text-[#84CC16] text-xs font-bold uppercase tracking-wider transition">
          ⚡ Cargar Lote Demo (Welcu)
        </button>
      </form>
    </div>
    <form method="post" action="<?= e(base_url('/admin/importar')) ?>" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
      <input type="hidden" name="action" value="upload_csv">
      <div class="sm:col-span-3">
        <label class="block text-xs uppercase text-slate-400 mb-1">Plataforma origen</label>
        <select name="fuente" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white">
          <option value="Welcu">Welcu</option>
          <option value="Cronometraje Instantáneo">Cronometraje Instantáneo</option>
          <option value="Excel Histórico">Excel Histórico</option>
        </select>
      </div>
      <div class="sm:col-span-6">
        <label class="block text-xs uppercase text-slate-400 mb-1">Archivo CSV (columnas: nombre_completo, rut_pasaporte, email, pais, evento, dorsal, categoria, tiempo_oficial)</label>
        <input type="file" name="csv_file" accept=".csv" required
               class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-slate-300 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-[#1E293B] file:text-white file:text-xs file:font-bold">
      </div>
      <div class="sm:col-span-3">
        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider transition">
          Analizar y Detectar Duplicados
        </button>
      </div>
    </form>
  </div>

  <!-- Bandeja de Revisión Humana -->
  <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-[#1E293B] bg-[#0B1120] flex items-center justify-between">
      <h2 class="font-display text-2xl font-bold text-white uppercase">Bandeja de Revisión Humana (<?= count($pendientes) ?> pendientes)</h2>
    </div>

    <?php if (empty($pendientes)): ?>
      <div class="p-8 text-center text-slate-400 text-sm">
        No hay registros pendientes en la bandeja. Sube un CSV o revisa el historial inferior.
      </div>
    <?php else: ?>
      <div class="divide-y divide-[#1E293B]">
        <?php foreach ($pendientes as $p): ?>
          <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-[#1E293B] text-slate-300 text-[11px] font-bold uppercase"><?= e($p['fuente']) ?></span>
                <span class="text-xs text-slate-500"><?= e($p['archivo_origen']) ?></span>
                <?php if (!empty($p['corredor_sugerido_id'])): ?>
                  <span class="px-2 py-0.5 rounded bg-amber-500/20 border border-amber-500/40 text-amber-300 text-[11px] font-bold uppercase">
                    ⚠ <?= e($p['motivo_coincidencia']) ?>
                  </span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded bg-lime-950/60 border border-[#84CC16]/40 text-[#84CC16] text-[11px] font-bold uppercase">
                    ✓ <?= e($p['motivo_coincidencia']) ?>
                  </span>
                <?php endif; ?>
              </div>

              <div class="text-base font-bold text-white">
                <?= e($p['nombre_completo']) ?>
                <span class="text-xs font-normal text-slate-400">· <?= e($p['rut_pasaporte'] ?: 'Sin RUT') ?> · <?= e($p['email']) ?> · <?= e($p['pais']) ?></span>
              </div>
              <div class="text-xs text-slate-300">
                Evento: <strong class="text-white"><?= e($p['evento_nombre']) ?></strong> · Dorsal: <span class="font-mono text-[#84CC16]"><?= e($p['dorsal'] ?: '—') ?></span> · Cat: <?= e($p['categoria']) ?>
              </div>

              <?php if (!empty($p['corredor_sugerido_id'])): ?>
                <div class="mt-2 rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-xs text-slate-300">
                  <strong class="text-amber-300">Atleta existente sugerido:</strong>
                  <?= e($p['sug_nombre']) ?> (<?= e($p['sug_rut']) ?> · <?= e($p['sug_email']) ?> · <strong><?= (int) $p['sug_carreras'] ?> carreras actuales</strong>)
                </div>
              <?php endif; ?>
            </div>

            <div class="flex flex-wrap gap-2 shrink-0">
              <?php if (!empty($p['corredor_sugerido_id'])): ?>
                <form method="post" action="<?= e(base_url('/admin/importar')) ?>">
                  <input type="hidden" name="action" value="fusionar">
                  <input type="hidden" name="staging_id" value="<?= (int) $p['id'] ?>">
                  <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#84CC16] hover:bg-lime-400 text-slate-950 text-xs font-extrabold uppercase transition">
                    Fusionar Historial
                  </button>
                </form>
              <?php endif; ?>

              <form method="post" action="<?= e(base_url('/admin/importar')) ?>">
                <input type="hidden" name="action" value="crear_nuevo">
                <input type="hidden" name="staging_id" value="<?= (int) $p['id'] ?>">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase transition">
                  Agregar Atleta Nuevo
                </button>
              </form>

              <form method="post" action="<?= e(base_url('/admin/importar')) ?>">
                <input type="hidden" name="action" value="descartar">
                <input type="hidden" name="staging_id" value="<?= (int) $p['id'] ?>">
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0B1120] border border-[#1E293B] hover:border-red-500 text-slate-300 hover:text-red-300 text-xs font-bold uppercase transition">
                  Descartar
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Historial reciente -->
  <?php if (!empty($historialImport)): ?>
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-5">
      <h3 class="font-display text-lg font-bold text-white uppercase mb-3">Últimas Resoluciones</h3>
      <div class="space-y-2 text-xs text-slate-400">
        <?php foreach ($historialImport as $h): ?>
          <div class="flex items-center justify-between border-b border-[#1E293B]/60 pb-2">
            <span><strong class="text-slate-200"><?= e($h['nombre_completo']) ?></strong> (<?= e($h['evento_nombre']) ?>)</span>
            <span class="px-2 py-0.5 rounded bg-[#1E293B] text-[#84CC16] font-bold uppercase"><?= e($h['estado']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
