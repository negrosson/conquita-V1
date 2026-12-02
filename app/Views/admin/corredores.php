<?php require __DIR__ . '/_nav.php'; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="mb-8">
    <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Directorio Histórico</span>
    <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white uppercase mt-1">Atletas &amp; Carga de Tiempos</h1>
    <p class="text-sm text-slate-400">Consulta la ficha de cualquier corredor o registra un tiempo oficial para actualizar su historial.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
    <!-- Registrar Tiempo Oficial -->
    <div class="lg:col-span-4 sport-card rounded-2xl p-6 self-start">
      <h2 class="font-display text-xl font-bold text-white uppercase mb-1">Subir Tiempo Oficial</h2>
      <p class="text-xs text-slate-400 mb-4">Actualiza el crono y suma automáticamente la carrera al atleta.</p>

      <form method="post" action="<?= e(base_url('/admin/corredores')) ?>" class="space-y-3.5 text-sm">
        <input type="hidden" name="action" value="add_result">
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Corredor</label>
          <select name="corredor_id" required class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
            <?php foreach ($corredores as $c): ?>
              <option value="<?= (int) $c['id'] ?>"><?= e($c['nombre_completo']) ?> (<?= e($c['pais']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Carrera</label>
          <select name="evento_id" required class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
            <?php foreach ($eventos as $ev): ?>
              <option value="<?= (int) $ev['id'] ?>"><?= e($ev['nombre']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
          <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dorsal</label>
            <input type="text" name="dorsal" required placeholder="CVO-501" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-white focus:outline-none focus:border-[#EA580C]">
          </div>
          <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tiempo</label>
            <input type="text" name="tiempo_oficial" placeholder="03:45:12" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm font-mono text-white focus:outline-none focus:border-[#EA580C]">
          </div>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
          <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Categoría</label>
            <input type="text" name="categoria" value="General" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-white focus:outline-none focus:border-[#EA580C]">
          </div>
          <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Pos. General</label>
            <input type="number" name="posicion_general" placeholder="10" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-white focus:outline-none focus:border-[#EA580C]">
          </div>
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-orange-950/50 transition">
          Guardar Tiempo Oficial
        </button>
      </form>
    </div>

    <!-- Directorio y Buscador -->
    <div class="lg:col-span-8 sport-card rounded-2xl p-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-xl font-bold text-white uppercase">Buscador de Corredores</h2>
        <span class="text-xs text-slate-400"><?= count($corredores) ?> atletas encontrados</span>
      </div>

      <form method="get" action="<?= e(base_url('/admin/corredores')) ?>" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 mb-5">
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Nombre, RUT, pasaporte o correo..."
               class="sm:col-span-5 rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C]">
        <select name="disciplina" class="sm:col-span-3 rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-white">
          <option value="">Disciplina: Todas</option>
          <?php foreach ($disciplinas as $d): ?>
            <option value="<?= e($d['slug']) ?>" <?= $disc === $d['slug'] ? 'selected' : '' ?>><?= e($d['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
        <select name="pais" class="sm:col-span-2 rounded-xl bg-[#0B1120] border border-[#1E293B] px-3 py-2 text-sm text-white">
          <option value="">País: Todos</option>
          <?php foreach ($paises as $p): ?>
            <option value="<?= e($p['pais']) ?>" <?= $pais === $p['pais'] ? 'selected' : '' ?>><?= e($p['pais']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="sm:col-span-2 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider transition">
          Filtrar
        </button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-[#0B1120] border-b border-[#1E293B] uppercase text-slate-400">
            <tr>
              <th class="px-3 py-3">Atleta</th>
              <th class="px-3 py-3">RUT / Pasaporte</th>
              <th class="px-3 py-3">Origen</th>
              <th class="px-3 py-3">Carreras</th>
              <th class="px-3 py-3">Avisos</th>
              <th class="px-3 py-3 text-right">Acción</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#1E293B]">
            <?php if (empty($corredores)): ?>
              <tr>
                <td colspan="6" class="px-3 py-8 text-center text-slate-400">No hay corredores con esos filtros.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($corredores as $c): ?>
                <tr class="hover:bg-[#1E293B]/35 transition">
                  <td class="px-3 py-3">
                    <a href="<?= e(base_url('/atleta?id=' . (int) $c['id'])) ?>" class="font-bold text-white text-sm hover:text-[#EA580C] transition flex items-center gap-1.5">
                      <span><?= e($c['nombre_completo']) ?></span>
                      <?php if ((int) $c['cuadro_honor'] === 1): ?>
                        <span class="text-amber-300 text-xs" title="Cuadro de Honor">★</span>
                      <?php endif; ?>
                    </a>
                    <div class="text-slate-400"><?= e($c['email']) ?></div>
                  </td>
                  <td class="px-3 py-3 font-mono text-slate-300 whitespace-nowrap"><?= e($c['rut_pasaporte'] ?: '—') ?></td>
                  <td class="px-3 py-3 text-slate-300">
                    <span class="px-1.5 py-0.5 rounded bg-[#1E293B] text-[10px] font-bold text-slate-200 mr-1"><?= e(country_code($c['pais'])) ?></span>
                    <?= e($c['ciudad'] ?: $c['pais']) ?>
                  </td>
                  <td class="px-3 py-3 font-display text-xl font-extrabold text-white whitespace-nowrap">
                    <?= (int) $c['total_carreras'] ?>
                  </td>
                  <td class="px-3 py-3 whitespace-nowrap">
                    <?php if ((int) $c['consentimiento_avisos'] === 1): ?>
                      <span class="px-2 py-0.5 rounded bg-emerald-950/50 border border-emerald-800/50 text-emerald-300 text-[10px] font-bold uppercase">Autorizado</span>
                    <?php else: ?>
                      <span class="px-2 py-0.5 rounded bg-red-950/50 border border-red-800/50 text-red-300 text-[10px] font-bold uppercase">Sin permiso</span>
                    <?php endif; ?>
                  </td>
                  <td class="px-3 py-3 text-right whitespace-nowrap">
                    <a href="<?= e(base_url('/atleta?id=' . (int) $c['id'])) ?>" class="px-2.5 py-1 rounded bg-[#0B1120] border border-[#1E293B] hover:border-slate-500 text-slate-300 hover:text-white text-[10px] font-bold uppercase transition">
                      Ficha →
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
