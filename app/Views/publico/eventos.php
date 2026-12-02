<!-- Hero Sport-Tech / Outdoor con fondo Volcán Osorno -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e(base_url('/assets/img/hero-volcan.jpg')) ?>" alt="Conquista Chile Trail Volcán Osorno"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-55">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/85 to-[#0B1120]/35"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-[#0B1120] via-transparent to-transparent"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20 relative z-10">
    <div class="max-w-3xl">
      <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0B1120]/85 backdrop-blur border border-[#84CC16]/40 text-[11px] font-bold tracking-widest text-[#84CC16] uppercase">
        <span class="w-2 h-2 rounded-full bg-[#84CC16] animate-pulse"></span>
        <?= e(t('hero_badge')) ?>
      </span>
      <h1 class="font-display text-5xl sm:text-7xl font-extrabold text-white uppercase leading-[0.92] mt-4 drop-shadow-lg">
        <?= e(t('hero_title')) ?>
      </h1>
      <p class="text-slate-200 text-base sm:text-lg mt-4 max-w-2xl leading-relaxed drop-shadow">
        <?= e(t('hero_sub')) ?>
      </p>

      <div class="flex flex-wrap items-center gap-3 mt-7">
        <a href="#calendario" class="px-6 py-3.5 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-sm uppercase tracking-wider shadow-xl shadow-orange-950/60 transition">
          <?= e(t('btn_view_calendar')) ?>
        </a>
        <a href="<?= e(base_url('/historial')) ?>" class="px-6 py-3.5 rounded-xl bg-[#0F172A]/90 hover:bg-[#1E293B] backdrop-blur border border-[#1E293B] text-white font-semibold text-sm transition">
          <?= e(t('nav_passport')) ?> (OTP)
        </a>
      </div>
    </div>

    <!-- Métricas de marca Conquista Chile -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-12 pt-8 border-t border-white/10 max-w-4xl">
      <div>
        <div class="font-display text-4xl sm:text-5xl font-extrabold text-[#84CC16]">8</div>
        <div class="text-xs uppercase tracking-wider text-slate-300 font-semibold"><?= e(t('stat_events_year')) ?></div>
      </div>
      <div>
        <div class="font-display text-4xl sm:text-5xl font-extrabold text-[#84CC16]">6</div>
        <div class="text-xs uppercase tracking-wider text-slate-300 font-semibold"><?= e(t('stat_disciplines')) ?></div>
      </div>
      <div>
        <div class="font-display text-4xl sm:text-5xl font-extrabold text-[#84CC16]">12</div>
        <div class="text-xs uppercase tracking-wider text-slate-300 font-semibold"><?= e(t('stat_years')) ?></div>
      </div>
      <div>
        <div class="font-display text-4xl sm:text-5xl font-extrabold text-[#84CC16]">5X</div>
        <div class="text-xs uppercase tracking-wider text-slate-300 font-semibold"><?= e(t('stat_eds')) ?></div>
      </div>
    </div>
  </div>
</section>

<!-- Calendario y Filtros por Disciplina -->
<section id="calendario" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
      <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white uppercase"><?= e(t('calendar_title')) ?></h2>
      <p class="text-sm text-slate-400"><?= e(t('calendar_sub')) ?> (<?= e(lang_label(current_lang())) ?>) · <?= e(t('ref_currency')) ?> <?= e(current_currency()) ?></p>
    </div>

    <div class="flex flex-wrap gap-2">
      <a href="<?= e(base_url('/eventos?disciplina=todos')) ?>"
         class="px-3.5 py-2 rounded-lg text-xs font-bold uppercase tracking-wider border transition <?= $disciplinaSlug === 'todos' ? 'bg-[#EA580C] border-[#EA580C] text-white' : 'bg-[#0F172A] border-[#1E293B] text-slate-300 hover:text-white' ?>">
        <?= e(t('filter_all')) ?>
      </a>
      <?php foreach ($disciplinas as $d): ?>
        <a href="<?= e(base_url('/eventos?disciplina=' . urlencode($d['slug']))) ?>"
           class="px-3.5 py-2 rounded-lg text-xs font-bold uppercase tracking-wider border transition <?= $disciplinaSlug === $d['slug'] ? 'bg-[#EA580C] border-[#EA580C] text-white' : 'bg-[#0F172A] border-[#1E293B] text-slate-300 hover:text-white' ?>">
          <?= e($d['nombre']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if (empty($eventos)): ?>
    <div class="sport-card rounded-2xl p-10 text-center text-slate-400">
      No hay eventos próximos para esta disciplina.
    </div>
  <?php else: ?>
    <?php
      $mesesCortos = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-7">
      <?php foreach ($eventos as $ev): ?>
        <?php
          $ocupados = (int) $ev['cupos_ocupados'];
          $totales = (int) $ev['cupos_totales'];
          $pctOcupado = $totales > 0 ? min(100, round(($ocupados / $totales) * 100)) : 0;

          $ts = strtotime($ev['fecha_evento']);
          $diaNum = date('d', $ts);
          $mesTxt = $mesesCortos[(int) date('n', $ts) - 1] ?? date('M', $ts);
          $anioNum = date('Y', $ts);
          $horaCorta = trim(str_replace('hrs', '', (string) $ev['hora_largada']));

          $climaBadge = match ($ev['estado_climatico']) {
              'rojo'     => ['dot' => 'bg-red-500', 'text' => 'text-red-300', 'label' => t('route_alert')],
              'amarillo' => ['dot' => 'bg-amber-400', 'text' => 'text-amber-300', 'label' => t('route_warn')],
              default    => ['dot' => 'bg-emerald-400', 'text' => 'text-emerald-300', 'label' => t('route_ok')],
          };
          $imgUrl = discipline_bg($ev['disciplina_slug']);
          $gearItems = array_filter(array_map('trim', preg_split('/[,;]+/', (string) $ev['equipamiento_obligatorio'])));
        ?>
        <article class="group sport-card rounded-2xl overflow-hidden flex flex-col justify-between transition">
          <div>
            <!-- Cabecera fotográfica amplia con zoom suave y fecha tipo calendario deportivo -->
            <div class="relative h-52 overflow-hidden border-b border-[#1E293B]">
              <img src="<?= e($imgUrl) ?>" alt="<?= e($ev['tr_titulo']) ?>"
                   class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0B1120]/50 to-transparent"></div>

              <div class="absolute top-4 left-5 right-5 flex items-start justify-between gap-2">
                <span class="px-2.5 py-1 rounded-md bg-[#0B1120]/85 backdrop-blur border border-white/15 text-slate-200 text-[11px] font-bold uppercase tracking-wider">
                  <?= e($ev['disciplina_nombre']) ?>
                </span>

                <!-- Bloque de fecha estilo calendario -->
                <div class="rounded-xl bg-[#0B1120]/90 backdrop-blur border border-white/15 px-3 py-1.5 text-center leading-tight shadow-lg">
                  <div class="font-display text-xl font-extrabold text-white"><?= e($diaNum) ?> <?= e($mesTxt) ?></div>
                  <div class="text-[10px] font-mono text-slate-400"><?= e($anioNum) ?> · <?= e($horaCorta) ?></div>
                </div>
              </div>

              <div class="absolute bottom-4 left-6 right-6">
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-white uppercase drop-shadow-md leading-tight">
                  <?= e($ev['tr_titulo']) ?>
                </h3>
              </div>
            </div>

            <div class="px-6 pt-5 pb-4">
              <p class="text-sm text-slate-300 leading-relaxed">
                <?= e($ev['tr_descripcion']) ?>
              </p>

              <!-- Métricas editoriales sin cajas (separadas por líneas sutiles) -->
              <div class="grid grid-cols-3 divide-x divide-[#1E293B] border-y border-[#1E293B] my-5 py-3.5 text-center sm:text-left">
                <div class="pr-3">
                  <div class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold"><?= e(t('distance')) ?></div>
                  <div class="font-display text-2xl font-extrabold text-white mt-0.5"><?= e((string) $ev['distancia_km']) ?> km</div>
                </div>
                <div class="px-4">
                  <div class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold"><?= e(t('elevation')) ?></div>
                  <div class="font-display text-2xl font-extrabold text-white mt-0.5">+<?= e((string) $ev['altimetria_m']) ?> m</div>
                </div>
                <div class="pl-4">
                  <div class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold"><?= e(t('difficulty')) ?></div>
                  <div class="font-display text-2xl font-extrabold text-slate-200 mt-0.5"><?= e($ev['dificultad']) ?></div>
                </div>
              </div>

              <!-- Punto de encuentro y Estado de Ruta limpios (sin sub-cajas) -->
              <div class="space-y-2.5 text-xs">
                <div class="flex items-start gap-2.5 text-slate-300">
                  <svg class="w-4 h-4 text-[#EA580C] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <span><strong class="text-slate-200 uppercase"><?= e(t('meeting_point')) ?>:</strong> <?= e($ev['punto_encuentro']) ?></span>
                </div>

                <div class="flex items-center gap-2.5 text-slate-300">
                  <span class="w-2 h-2 rounded-full shrink-0 ml-1 <?= $climaBadge['dot'] ?>"></span>
                  <span>
                    <strong class="uppercase <?= $climaBadge['text'] ?>"><?= e($climaBadge['label']) ?>:</strong>
                    <?= e($ev['mensaje_clima']) ?>
                  </span>
                </div>
              </div>

              <!-- Acordeón minimalista -->
              <details class="mt-4 pt-3 border-t border-[#1E293B]/70 group/det">
                <summary class="cursor-pointer list-none flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-white transition">
                  <span><?= e(t('view_tech_details')) ?></span>
                  <span class="text-[#EA580C] group-open/det:rotate-180 transition-transform">▾</span>
                </summary>
                <div class="mt-3 space-y-3 text-xs">
                  <div>
                    <div class="text-[10px] font-bold uppercase text-slate-500 mb-1.5"><?= e(t('mandatory_gear')) ?></div>
                    <div class="flex flex-wrap gap-1.5">
                      <?php foreach ($gearItems as $item): ?>
                        <span class="px-2.5 py-0.5 rounded-md bg-[#0B1120] border border-[#1E293B] text-slate-200 text-[11px]"><?= e(rtrim($item, '.')) ?></span>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <div>
                    <div class="text-[10px] font-bold uppercase text-slate-500 mb-1"><?= e(t('guide_itinerary')) ?></div>
                    <p class="text-slate-300 leading-relaxed"><?= e($ev['itinerario_guia']) ?></p>
                  </div>
                </div>
              </details>
            </div>
          </div>

          <div class="px-6 py-4 bg-[#0B1120]/70 border-t border-[#1E293B] flex flex-wrap items-center justify-between gap-4">
            <div>
              <div class="text-[10px] uppercase tracking-wider text-slate-400"><?= e(t('entry_fee')) ?></div>
              <div class="font-display text-2xl font-extrabold text-white"><?= e(format_currency((int) $ev['valor_clp'])) ?></div>
            </div>
            <div class="flex-1 max-w-[180px]">
              <div class="flex justify-between text-[11px] text-slate-400 mb-1.5">
                <span><?= $ocupados ?> / <?= $totales ?> <?= e(t('registered_short')) ?></span>
                <span class="text-slate-300 font-semibold"><?= $pctOcupado ?>%</span>
              </div>
              <div class="w-full h-1.5 rounded-full bg-[#1E293B] overflow-hidden">
                <div class="h-full bg-[#EA580C] rounded-full" style="width: <?= $pctOcupado ?>%"></div>
              </div>
            </div>
            <a href="<?= e(base_url('/contacto?categoria=dorsal_inscripcion')) ?>" class="px-5 py-2.5 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase tracking-wider shadow-md shadow-orange-950/50 transition">
              <?= e(t('btn_inquire')) ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
