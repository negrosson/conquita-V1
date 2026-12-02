<!-- Banner deportivo superior -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e(base_url('/assets/img/disc-mtb.jpg')) ?>" alt="Resultados Conquista Chile"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/90 to-[#0B1120]/55"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 relative z-10">
    <span class="text-xs font-bold uppercase tracking-widest text-slate-400"><?= e(t('results_badge')) ?></span>
    <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white uppercase mt-1"><?= e(t('results_title')) ?></h1>
    <p class="text-sm text-slate-300 mt-1 max-w-2xl"><?= e(t('results_sub')) ?></p>

    <!-- Selector Rápido de Carreras ("Tabs de Circuito") -->
    <div class="flex flex-wrap gap-2 mt-6">
      <a href="<?= e(base_url('/resultados')) ?>"
         class="px-3.5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider border transition <?= $eventoId === 0 && $disciplina === '' && $q === '' ? 'bg-[#EA580C] border-[#EA580C] text-white' : 'bg-[#0B1120]/80 border-[#1E293B] text-slate-300 hover:text-white' ?>">
        Todos los Circuitos
      </a>
      <?php foreach ($eventosChips as $chip): ?>
        <a href="<?= e(base_url('/resultados?evento_id=' . (int) $chip['id'])) ?>"
           class="px-3.5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider border transition <?= $eventoId === (int) $chip['id'] ? 'bg-[#EA580C] border-[#EA580C] text-white' : 'bg-[#0B1120]/80 border-[#1E293B] text-slate-300 hover:text-white' ?>">
          <?= e($chip['nombre']) ?> <span class="opacity-60 ml-1">(<?= (int) $chip['total_reg'] ?>)</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <!-- Buscador -->
  <form method="get" action="<?= e(base_url('/resultados')) ?>" class="sport-card rounded-2xl p-4 mb-8 grid grid-cols-1 sm:grid-cols-4 gap-3 animate-fade-up">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search_placeholder')) ?>"
           class="sm:col-span-2 rounded-lg bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C]">
    <select name="disciplina" class="rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
      <option value=""><?= e(t('filter_all')) ?></option>
      <?php foreach ($disciplinas as $d): ?>
        <option value="<?= e($d['slug']) ?>" <?= $disciplina === $d['slug'] ? 'selected' : '' ?>><?= e($d['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="flex gap-2">
      <select name="edicion" class="flex-1 rounded-lg bg-[#0B1120] border border-[#1E293B] px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
        <option value="">2025–2027</option>
        <?php foreach ($ediciones as $ed): ?>
          <option value="<?= (int) $ed['edicion_anio'] ?>" <?= (string) $ed['edicion_anio'] === $edicion ? 'selected' : '' ?>><?= (int) $ed['edicion_anio'] ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="px-4 py-2.5 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider transition">
        <?= e(t('btn_search')) ?>
      </button>
    </div>
  </form>

  <!-- Podio Visual Top 3 con imagen deportiva de fondo por disciplina -->
  <?php if (count($podio) >= 3): ?>
    <?php
      $p1 = $podio[0];
      $p2 = $podio[1];
      $p3 = $podio[2];
      $ordenPodio = [
          ['data' => $p2, 'rank' => '02', 'label' => '2° Lugar', 'topBar' => 'from-slate-300 to-slate-500', 'pill' => 'bg-slate-200/15 text-slate-200 border-slate-400/30', 'lift' => 'md:mt-6'],
          ['data' => $p1, 'rank' => '01', 'label' => '1° Lugar', 'topBar' => 'from-amber-300 via-amber-400 to-[#EA580C]', 'pill' => 'bg-amber-400/15 text-amber-200 border-amber-400/40', 'lift' => ''],
          ['data' => $p3, 'rank' => '03', 'label' => '3° Lugar', 'topBar' => 'from-orange-400 to-amber-800', 'pill' => 'bg-orange-400/15 text-orange-200 border-orange-500/30', 'lift' => 'md:mt-8'],
      ];
    ?>
    <div class="mb-8 animate-fade-up-delay-1">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-bold uppercase tracking-widest text-slate-300">Podio Oficial</span>
        <span class="text-xs text-slate-500">Clic en cualquier atleta para abrir su ficha</span>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <?php foreach ($ordenPodio as $slot): ?>
          <?php
            $a = $slot['data'];
            $podioImg = discipline_bg($a['disciplina_slug']);
          ?>
          <a href="<?= e(base_url('/atleta?id=' . (int) $a['corredor_id'])) ?>"
             class="group rounded-2xl border border-[#1E293B] hover:border-slate-500 bg-[#0F172A] hover:-translate-y-1 transition-all duration-300 block relative overflow-hidden shadow-xl <?= $slot['lift'] ?>">
            <!-- Imagen de fondo deportiva -->
            <img src="<?= e($podioImg) ?>" alt="<?= e($a['disciplina_nombre']) ?>"
                 class="absolute inset-0 w-full h-full object-cover opacity-35 group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-[#090E1A] via-[#0B1120]/85 to-[#0B1120]/50"></div>
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r <?= $slot['topBar'] ?>"></div>

            <!-- Número gigante sutil de fondo -->
            <div class="absolute right-4 top-2 font-display text-7xl font-extrabold text-white/[0.06] leading-none select-none pointer-events-none">
              <?= e($slot['rank']) ?>
            </div>

            <div class="relative z-10 p-5">
              <div class="flex items-center justify-between mb-4">
                <span class="px-2.5 py-1 rounded-md border text-[11px] font-bold uppercase tracking-wider backdrop-blur <?= $slot['pill'] ?>">
                  <?= e($slot['label']) ?>
                </span>
                <span class="px-2.5 py-1 rounded border font-mono text-[11px] font-bold whitespace-nowrap <?= discipline_plate_class($a['disciplina_slug']) ?>">
                  <?= e($a['dorsal']) ?>
                </span>
              </div>

              <div class="flex items-center gap-2">
                <span class="px-1.5 py-0.5 rounded bg-white/10 text-[10px] font-bold text-slate-200"><?= e(country_code($a['pais'])) ?></span>
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white uppercase leading-tight group-hover:text-[#EA580C] transition">
                  <?= e($a['nombre_completo']) ?>
                </h3>
              </div>
              <div class="text-xs text-slate-400 mt-1"><?= e($a['evento_nombre']) ?> · <?= e($a['categoria']) ?></div>

              <div class="mt-5 pt-3 border-t border-white/10 flex items-end justify-between">
                <div>
                  <div class="text-[10px] uppercase tracking-wider text-slate-400">Tiempo Oficial</div>
                  <div class="font-mono text-2xl font-extrabold text-white"><?= e($a['tiempo_oficial']) ?></div>
                </div>
                <span class="text-xs font-semibold text-slate-300 group-hover:text-white transition">Ver ficha →</span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Franja de Telemetría Sobria -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6 animate-fade-up-delay-2">
    <div class="rounded-xl bg-[#0F172A] border border-[#1E293B] px-4 py-3">
      <div class="text-[10px] uppercase text-slate-400 font-bold">Finalistas</div>
      <div class="font-display text-2xl font-extrabold text-white"><?= (int) $totalFinalistas ?></div>
    </div>
    <div class="rounded-xl bg-[#0F172A] border border-[#1E293B] px-4 py-3">
      <div class="text-[10px] uppercase text-slate-400 font-bold">Mejor Crono</div>
      <div class="font-mono text-xl font-extrabold text-white mt-0.5"><?= e($mejorTiempoGlobal ?: '—') ?></div>
    </div>
    <div class="rounded-xl bg-[#0F172A] border border-[#1E293B] px-4 py-3">
      <div class="text-[10px] uppercase text-slate-400 font-bold">Países en Meta</div>
      <div class="flex flex-wrap gap-1.5 mt-1.5">
        <?php foreach ($paisesUnicos as $pu): ?>
          <span class="px-1.5 py-0.5 rounded bg-[#1E293B] text-[10px] font-bold text-slate-200"><?= e(country_code($pu)) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="rounded-xl bg-[#0F172A] border border-[#1E293B] px-4 py-3">
      <div class="text-[10px] uppercase text-slate-400 font-bold">Cuadro de Honor</div>
      <div class="font-display text-2xl font-extrabold text-amber-200"><?= (int) $honorCount ?> <span class="text-xs font-sans text-slate-400 font-normal">atletas</span></div>
    </div>
  </div>

  <!-- Tabla de Resultados Sobria y Profesional -->
  <div class="sport-card rounded-2xl overflow-x-auto">
    <table class="w-full text-left text-sm">
      <thead class="bg-[#0B1120] border-b border-[#1E293B] text-xs uppercase text-slate-400">
        <tr>
          <th class="px-4 py-3.5"><?= e(t('th_bib')) ?></th>
          <th class="px-4 py-3.5"><?= e(t('th_athlete_click')) ?></th>
          <th class="px-4 py-3.5"><?= e(t('th_event')) ?></th>
          <th class="px-4 py-3.5"><?= e(t('th_category')) ?></th>
          <th class="px-4 py-3.5"><?= e(t('th_time')) ?></th>
          <th class="px-4 py-3.5">Gap / Ritmo</th>
          <th class="px-4 py-3.5"><?= e(t('th_pos')) ?></th>
          <th class="px-4 py-3.5"><?= e(t('th_status')) ?></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-[#1E293B]">
        <?php if (empty($resultados)): ?>
          <tr>
            <td colspan="8" class="px-4 py-8 text-center text-slate-400">No se encontraron resultados con esos criterios.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($resultados as $r): ?>
            <?php
              $atletaUrl = base_url('/atleta?id=' . (int) $r['corredor_id']);
              $sec = time_to_seconds($r['tiempo_oficial']);
              $eid = (int) $r['evento_id'];
              $gapText = '—';
              if ($r['estado'] === 'finalizado' && $sec !== null && isset($leaderByEvent[$eid])) {
                  $gapText = format_gap($sec - $leaderByEvent[$eid]);
              }
              $paceText = calc_pace((float) $r['distancia_km'], $sec, $r['disciplina_slug']);
            ?>
            <tr onclick="window.location='<?= e($atletaUrl) ?>'" class="hover:bg-[#1E293B]/45 transition cursor-pointer group">
              <td class="px-4 py-3.5 whitespace-nowrap">
                <span class="inline-block px-2.5 py-1 rounded border font-mono text-xs font-bold tracking-wide whitespace-nowrap <?= discipline_plate_class($r['disciplina_slug']) ?>">
                  <?= e($r['dorsal']) ?>
                </span>
              </td>
              <td class="px-4 py-3.5">
                <a href="<?= e($atletaUrl) ?>" class="block">
                  <div class="font-semibold text-white group-hover:text-[#EA580C] transition flex flex-wrap items-center gap-2">
                    <span class="px-1.5 py-0.5 rounded bg-[#1E293B] text-[10px] font-bold text-slate-300"><?= e(country_code($r['pais'])) ?></span>
                    <span><?= e($r['nombre_completo']) ?></span>
                    <?php if ((int) $r['cuadro_honor'] === 1): ?>
                      <span class="px-1.5 py-0.5 rounded bg-amber-950/60 border border-amber-700/40 text-amber-200 text-[10px] font-semibold uppercase">★ Honor</span>
                    <?php endif; ?>
                  </div>
                  <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-2">
                    <span><?= e(($r['ciudad'] ? $r['ciudad'] . ', ' : '') . $r['pais']) ?></span>
                    <span class="text-slate-600">·</span>
                    <span class="text-slate-300"><?= (int) $r['total_carreras'] ?> carreras</span>
                    <span class="text-[#EA580C] opacity-0 group-hover:opacity-100 transition font-semibold"><?= e(t('view_profile')) ?></span>
                  </div>
                </a>
              </td>
              <td class="px-4 py-3.5">
                <div class="text-slate-200 font-medium"><?= e($r['evento_nombre']) ?></div>
                <div class="text-xs text-slate-500"><?= e($r['disciplina_nombre']) ?></div>
              </td>
              <td class="px-4 py-3.5 text-slate-300"><?= e($r['categoria']) ?></td>
              <td class="px-4 py-3.5 font-mono font-bold text-white whitespace-nowrap"><?= e($r['tiempo_oficial'] ?: '—') ?></td>
              <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                <div class="font-mono font-semibold <?= $gapText === 'LÍDER' ? 'text-white' : 'text-slate-400' ?>"><?= e($gapText) ?></div>
                <div class="text-slate-500"><?= e($paceText) ?></div>
              </td>
              <td class="px-4 py-3.5 whitespace-nowrap">
                <?php if ($r['posicion_general']): ?>
                  <?php $pos = (int) $r['posicion_general']; ?>
                  <span class="font-bold <?= $pos <= 3 ? 'text-amber-200' : 'text-slate-300' ?>">
                    #<?= $pos ?>
                  </span>
                <?php else: ?>
                  <span class="text-slate-500">—</span>
                <?php endif; ?>
              </td>
              <td class="px-4 py-3.5 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded border text-[10px] font-bold uppercase <?= $r['estado'] === 'finalizado' ? 'bg-emerald-950/40 border-emerald-800/50 text-emerald-300' : 'bg-slate-800/70 border-slate-700 text-slate-300' ?>">
                  <?= e($r['estado']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
