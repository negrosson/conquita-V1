<?php
$bgImg = discipline_bg($atleta['disciplina_slug'] ?? 'antillanca-trail');
$partes = preg_split('/\s+/', trim($atleta['nombre_completo']));
$iniciales = strtoupper(substr($partes[0] ?? 'C', 0, 1) . substr($partes[1] ?? '', 0, 1));

// Agrupar disciplinas realizadas por el atleta para animar lo que hizo en cada deporte
$disciplinasHechas = [];
foreach ($participaciones as $p) {
    $slug = $p['disciplina_slug'];
    if (!isset($disciplinasHechas[$slug])) {
        $disciplinasHechas[$slug] = [
            'slug'   => $slug,
            'nombre' => $p['disciplina_nombre'],
            'km'     => 0.0,
            'dplus'  => 0,
            'count'  => 0,
            'ultimo' => $p['evento_nombre'],
        ];
    }
    $disciplinasHechas[$slug]['count']++;
    if ($p['estado'] === 'finalizado') {
        $disciplinasHechas[$slug]['km'] += (float) $p['distancia_km'];
        $disciplinasHechas[$slug]['dplus'] += (int) $p['altimetria_m'];
    }
}
?>
<!-- Cabecera Deportiva del Atleta -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e($bgImg) ?>" alt="<?= e($atleta['nombre_completo']) ?>"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-45">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/90 to-[#0B1120]/50"></div>

  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 relative z-10">
    <a href="<?= e(base_url('/resultados')) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white mb-5 transition">
      <?= e(t('back_results')) ?>
    </a>

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="flex items-center gap-4">
        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#0F172A]/90 border border-white/15 flex items-center justify-center font-display text-3xl sm:text-4xl font-extrabold text-white shadow-xl shrink-0">
          <?= e($iniciales) ?>
        </div>
        <div>
          <div class="flex flex-wrap items-center gap-2 mb-2">
            <span class="px-2.5 py-0.5 rounded bg-[#0B1120]/90 border border-[#334155] text-slate-200 text-[11px] font-bold uppercase tracking-wider">
              <?= e($atleta['disciplina_nombre'] ?? 'Atleta Conquista') ?>
            </span>
            <span class="px-2 py-0.5 rounded bg-white/10 text-slate-200 text-[11px] font-bold uppercase">
              <?= e(country_code($atleta['pais'])) ?>
            </span>
            <?php if ((int) $atleta['cuadro_honor'] === 1): ?>
              <span class="px-2.5 py-0.5 rounded bg-amber-950/70 border border-amber-600/40 text-amber-200 text-[11px] font-bold uppercase tracking-wider">
                ★ Cuadro de Honor
              </span>
            <?php endif; ?>
          </div>
          <h1 class="font-display text-4xl sm:text-6xl font-extrabold text-white uppercase leading-none">
            <?= e($atleta['nombre_completo']) ?>
          </h1>
          <p class="text-sm text-slate-300 mt-2">
            <?= e(($atleta['ciudad'] ? $atleta['ciudad'] . ', ' : '') . $atleta['pais']) ?>
          </p>
        </div>
      </div>

      <a href="<?= e(base_url('/historial')) ?>" class="px-5 py-3 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase tracking-wider shadow-lg shadow-orange-950/60 transition self-start md:self-auto">
        ¿Eres tú? Ir a Mi Pasaporte (OTP)
      </a>
    </div>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <!-- KPIs deportivos públicos sobrios -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8 animate-fade-up">
    <div class="sport-card rounded-2xl p-5">
      <div class="text-[11px] uppercase text-slate-400 font-semibold">Carreras Totales</div>
      <div class="font-display text-4xl font-extrabold text-white mt-1"><?= (int) $atleta['total_carreras'] ?></div>
    </div>
    <div class="sport-card rounded-2xl p-5">
      <div class="text-[11px] uppercase text-slate-400 font-semibold">Metas Cruzadas</div>
      <div class="font-display text-4xl font-extrabold text-white mt-1"><?= (int) $totalFinalizadas ?></div>
    </div>
    <div class="sport-card rounded-2xl p-5">
      <div class="text-[11px] uppercase text-slate-400 font-semibold">Mejor Pos. General</div>
      <div class="font-display text-4xl font-extrabold text-[#EA580C] mt-1">
        <?= $mejorPosicion !== null ? '#' . (int) $mejorPosicion : '—' ?>
      </div>
    </div>
    <div class="sport-card rounded-2xl p-5">
      <div class="text-[11px] uppercase text-slate-400 font-semibold">Estatus</div>
      <div class="font-display text-2xl font-extrabold text-slate-200 uppercase mt-2">
        <?= (int) $atleta['cuadro_honor'] === 1 ? 'Leyenda' : ((int) $atleta['total_carreras'] >= 2 ? 'Recurrente' : 'Debutante') ?>
      </div>
    </div>
  </div>

  <!-- Animación Interactiva por Deporte Realizado -->
  <?php if (!empty($disciplinasHechas)): ?>
    <div class="mb-8 animate-fade-up-delay-1">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-bold uppercase tracking-widest text-slate-300">Desempeño Animado por Disciplina</span>
        <span class="text-xs text-slate-500">Basado en su historial oficial</span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <?php foreach ($disciplinasHechas as $dh): ?>
          <?php
            $slug = $dh['slug'];
            $accent = match ($slug) {
                'mtb-cvo'          => '#EA580C',
                'antillanca-trail' => '#84CC16',
                'naf-aguas-frias'  => '#38BDF8',
                default            => '#34D399',
            };
          ?>
          <div class="sport-card rounded-2xl p-5 overflow-hidden relative">
            <div class="flex items-center justify-between gap-2 mb-3">
              <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Disciplina Practicada</div>
                <h3 class="font-display text-2xl font-extrabold text-white uppercase"><?= e($dh['nombre']) ?></h3>
              </div>
              <div class="text-right">
                <div class="font-mono text-sm font-bold text-white"><?= number_format($dh['km'], 1, '.', '') ?> km</div>
                <div class="text-[11px] text-slate-400">
                  <?= $dh['dplus'] > 0 ? '+' . number_format($dh['dplus'], 0, ',', '.') . ' m D+' : $dh['count'] . ' participaciones' ?>
                </div>
              </div>
            </div>

            <!-- Escena SVG Animada según el deporte -->
            <div class="rounded-xl bg-[#070C17] border border-[#1E293B] p-3 relative overflow-hidden">
              <?php if ($slug === 'mtb-cvo'): ?>
                <!-- MTB: Ascenso volcánico con ciclista animado sobre el perfil -->
                <svg viewBox="0 0 360 95" class="w-full h-24">
                  <defs>
                    <linearGradient id="gradMtb" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#EA580C" stop-opacity="0.28"/>
                      <stop offset="100%" stop-color="#EA580C" stop-opacity="0"/>
                    </linearGradient>
                  </defs>
                  <path d="M0 82 L55 72 L115 44 L180 18 L245 48 L305 62 L360 78 L360 95 L0 95 Z" fill="url(#gradMtb)"/>
                  <path id="trackMtb" d="M8 80 L55 72 L115 44 L180 18 L245 48 L305 62 L352 77" fill="none" stroke="#EA580C" stroke-width="2.5" stroke-linecap="round"/>
                  <g>
                    <animateMotion dur="5.5s" repeatCount="indefinite" rotate="auto">
                      <mpath href="#trackMtb"/>
                    </animateMotion>
                    <circle cx="-6" cy="-6" r="4" fill="none" stroke="#F8FAFC" stroke-width="1.8"/>
                    <circle cx="6" cy="-6" r="4" fill="none" stroke="#F8FAFC" stroke-width="1.8"/>
                    <path d="M-6 -6 L0 -12 L6 -6 M0 -12 L-2 -16" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="0" cy="-18" r="2.2" fill="#F8FAFC"/>
                  </g>
                </svg>
                <div class="text-[11px] text-slate-400 mt-1 flex justify-between">
                  <span>Circuito Volcán Osorno · MTB/Gravel</span>
                  <span class="text-slate-300 font-semibold"><?= (int) $dh['count'] ?>x edición</span>
                </div>

              <?php elseif ($slug === 'antillanca-trail'): ?>
                <!-- Trail Running: Cresta cordillerana con corredor animado -->
                <svg viewBox="0 0 360 95" class="w-full h-24">
                  <defs>
                    <linearGradient id="gradTrail" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#84CC16" stop-opacity="0.25"/>
                      <stop offset="100%" stop-color="#84CC16" stop-opacity="0"/>
                    </linearGradient>
                  </defs>
                  <path d="M0 84 L65 65 L125 30 L175 45 L230 16 L295 55 L360 76 L360 95 L0 95 Z" fill="url(#gradTrail)"/>
                  <path id="trackTrail" d="M8 82 L65 65 L125 30 L175 45 L230 16 L295 55 L352 74" fill="none" stroke="#84CC16" stroke-width="2.5" stroke-dasharray="4 3"/>
                  <g>
                    <animateMotion dur="5s" repeatCount="indefinite">
                      <mpath href="#trackTrail"/>
                    </animateMotion>
                    <circle cx="0" cy="-14" r="3" fill="#F8FAFC"/>
                    <path d="M0 -11 L-1 -4 L-5 0 M-1 -4 L4 0 M-4 -8 L4 -7" fill="none" stroke="#84CC16" stroke-width="2.2" stroke-linecap="round"/>
                  </g>
                </svg>
                <div class="text-[11px] text-slate-400 mt-1 flex justify-between">
                  <span>Ascenso Técnico Antillanca · Trail</span>
                  <span class="text-slate-300 font-semibold"><?= (int) $dh['count'] ?>x edición</span>
                </div>

              <?php elseif ($slug === 'naf-aguas-frias'): ?>
                <!-- Natación en Aguas Frías: Olas suaves y nadador con boya -->
                <svg viewBox="0 0 360 95" class="w-full h-24">
                  <path d="M0 58 Q 45 48, 90 58 T 180 58 T 270 58 T 360 58 L360 95 L0 95 Z" fill="#38BDF8" fill-opacity="0.14"/>
                  <path id="trackSwim" d="M12 52 Q 60 44, 110 52 T 210 52 T 310 52 L 348 52" fill="none" stroke="#38BDF8" stroke-width="2" stroke-opacity="0.6"/>
                  <g>
                    <animateMotion dur="6s" repeatCount="indefinite">
                      <mpath href="#trackSwim"/>
                    </animateMotion>
                    <!-- Boya de seguridad -->
                    <circle cx="-12" cy="-5" r="3.2" fill="#EA580C"/>
                    <line x1="-9" y1="-4" x2="-3" y2="-2" stroke="#94A3B8" stroke-width="1"/>
                    <!-- Nadador -->
                    <path d="M-4 -2 L7 -2" stroke="#F8FAFC" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="10" cy="-3" r="2.6" fill="#F8FAFC"/>
                  </g>
                </svg>
                <div class="text-[11px] text-slate-400 mt-1 flex justify-between">
                  <span>Travesía Aguas Frías · Lago Rupanco</span>
                  <span class="text-slate-300 font-semibold"><?= (int) $dh['count'] ?>x edición</span>
                </div>

              <?php else: ?>
                <!-- SwimRun: Transición Agua + Sendero -->
                <svg viewBox="0 0 360 95" class="w-full h-24">
                  <path d="M0 64 Q 45 56, 90 64 T 180 64 L180 95 L0 95 Z" fill="#38BDF8" fill-opacity="0.15"/>
                  <path d="M180 64 L240 42 L300 26 L360 48 L360 95 L180 95 Z" fill="#34D399" fill-opacity="0.18"/>
                  <path id="trackSwimRun" d="M10 60 Q 50 54, 95 60 T 180 62 L240 42 L300 26 L350 45" fill="none" stroke="#34D399" stroke-width="2.5"/>
                  <g>
                    <animateMotion dur="5.8s" repeatCount="indefinite">
                      <mpath href="#trackSwimRun"/>
                    </animateMotion>
                    <circle cx="0" cy="-6" r="4.5" fill="#34D399"/>
                    <circle cx="0" cy="-6" r="7.5" fill="#34D399" fill-opacity="0.25"/>
                  </g>
                </svg>
                <div class="text-[11px] text-slate-400 mt-1 flex justify-between">
                  <span>Transición Agua &amp; Trail · SwimRun</span>
                  <span class="text-slate-300 font-semibold"><?= (int) $dh['count'] ?>x edición</span>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Historial completo de participaciones -->
  <div class="sport-card rounded-2xl overflow-hidden animate-fade-up-delay-2">
    <div class="px-6 py-4 border-b border-[#1E293B] bg-[#0B1120] flex items-center justify-between">
      <h2 class="font-display text-2xl font-bold text-white uppercase">Historial Oficial en Conquista Chile</h2>
      <span class="text-xs text-slate-400"><?= count($participaciones) ?> registros</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-[#0B1120]/60 border-b border-[#1E293B] text-xs uppercase text-slate-400">
          <tr>
            <th class="px-5 py-3">Fecha</th>
            <th class="px-5 py-3">Evento / Sede</th>
            <th class="px-5 py-3">Dorsal</th>
            <th class="px-5 py-3">Categoría</th>
            <th class="px-5 py-3">Tiempo Oficial</th>
            <th class="px-5 py-3">Pos. Gral</th>
            <th class="px-5 py-3">Estado</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#1E293B]">
          <?php foreach ($participaciones as $p): ?>
            <tr class="hover:bg-[#1E293B]/40 transition">
              <td class="px-5 py-3.5 text-xs text-slate-400 whitespace-nowrap"><?= e(date('d/m/Y', strtotime($p['fecha_evento']))) ?></td>
              <td class="px-5 py-3.5">
                <div class="font-semibold text-white"><?= e($p['evento_nombre']) ?></div>
                <div class="text-xs text-slate-400"><?= e($p['disciplina_nombre']) ?> · <?= e($p['lugar']) ?></div>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <span class="inline-block px-2.5 py-0.5 rounded border font-mono text-xs font-bold whitespace-nowrap <?= discipline_plate_class($p['disciplina_slug']) ?>">
                  <?= e($p['dorsal']) ?>
                </span>
              </td>
              <td class="px-5 py-3.5 text-slate-300"><?= e($p['categoria']) ?></td>
              <td class="px-5 py-3.5 font-mono font-bold text-white whitespace-nowrap"><?= e($p['tiempo_oficial'] ?: 'Por disputar') ?></td>
              <td class="px-5 py-3.5 font-bold text-slate-200 whitespace-nowrap">
                <?= $p['posicion_general'] ? '#' . (int) $p['posicion_general'] : '—' ?>
              </td>
              <td class="px-5 py-3.5 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded border text-[10px] font-bold uppercase <?= $p['estado'] === 'finalizado' ? 'bg-emerald-950/40 border-emerald-800/50 text-emerald-300' : 'bg-slate-800/70 border-slate-700 text-slate-300' ?>">
                  <?= e($p['estado']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
