<?php require __DIR__ . '/_nav.php'; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="mb-8">
    <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]">Operaciones de Carrera</span>
    <h1 class="font-display text-4xl font-extrabold text-white uppercase mt-1">Gestión de Eventos y Estado de Ruta</h1>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Crear evento -->
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6">
      <h2 class="font-display text-2xl font-bold text-white uppercase mb-4">Crear Nuevo Evento</h2>
      <form method="post" action="<?= e(base_url('/admin/eventos')) ?>" class="space-y-3 text-sm">
        <input type="hidden" name="action" value="create_event">
        <div>
          <label class="block text-xs uppercase text-slate-400 mb-1">Nombre oficial</label>
          <input type="text" name="nombre" required placeholder="Ej. Gravel Puyehue 2027"
                 class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Disciplina</label>
            <select name="disciplina_id" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
              <?php foreach ($disciplinas as $d): ?>
                <option value="<?= (int) $d['id'] ?>"><?= e($d['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Año</label>
            <input type="number" name="edicion_anio" value="2027" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Fecha</label>
            <input type="date" name="fecha_evento" required value="2027-02-14" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Valor CLP</label>
            <input type="number" name="valor_clp" value="55000" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
        </div>
        <div>
          <label class="block text-xs uppercase text-slate-400 mb-1">Lugar / Punto de encuentro</label>
          <input type="text" name="lugar" required placeholder="Ej. Lago Puyehue, Entre Lagos"
                 class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
        </div>
        <div class="grid grid-cols-3 gap-2">
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Dist. (km)</label>
            <input type="number" step="0.1" name="distancia_km" value="45" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Altim. (m)</label>
            <input type="number" name="altimetria_m" value="1100" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
          <div>
            <label class="block text-xs uppercase text-slate-400 mb-1">Cupos</label>
            <input type="number" name="cupos_totales" value="250" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-white">
          </div>
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider transition">
          Publicar Evento
        </button>
      </form>
    </div>

    <!-- Lista y Semáforo Climático -->
    <div class="lg:col-span-2 space-y-4">
      <?php foreach ($eventos as $ev): ?>
        <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-5">
          <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div>
              <span class="text-[11px] font-bold uppercase text-[#84CC16]"><?= e($ev['disciplina_nombre']) ?> · <?= (int) $ev['edicion_anio'] ?></span>
              <h3 class="font-display text-2xl font-bold text-white uppercase"><?= e($ev['nombre']) ?></h3>
              <div class="text-xs text-slate-400"><?= e(date('d/m/Y', strtotime($ev['fecha_evento']))) ?> · <?= e($ev['lugar']) ?> · Cupos: <?= (int) $ev['cupos_ocupados'] ?>/<?= (int) $ev['cupos_totales'] ?></div>
            </div>
          </div>

          <form method="post" action="<?= e(base_url('/admin/eventos')) ?>" class="grid grid-cols-1 sm:grid-cols-12 gap-2 pt-3 border-t border-[#1E293B]">
            <input type="hidden" name="action" value="update_weather">
            <input type="hidden" name="evento_id" value="<?= (int) $ev['id'] ?>">
            <div class="sm:col-span-3">
              <select name="estado_climatico" class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-xs font-bold text-white">
                <option value="verde" <?= $ev['estado_climatico'] === 'verde' ? 'selected' : '' ?>>🟢 Verde (Normal)</option>
                <option value="amarillo" <?= $ev['estado_climatico'] === 'amarillo' ? 'selected' : '' ?>>🟡 Amarillo (Precaución)</option>
                <option value="rojo" <?= $ev['estado_climatico'] === 'rojo' ? 'selected' : '' ?>>🔴 Rojo (Cambio Ruta)</option>
              </select>
            </div>
            <div class="sm:col-span-7">
              <input type="text" name="mensaje_clima" value="<?= e($ev['mensaje_clima']) ?>"
                     class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-xs text-white">
            </div>
            <div class="sm:col-span-2">
              <button type="submit" class="w-full py-2 rounded-lg bg-[#1E293B] hover:bg-[#EA580C] text-white text-xs font-bold uppercase transition">
                Actualizar
              </button>
            </div>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
