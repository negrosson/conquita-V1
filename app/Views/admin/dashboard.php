<?php require __DIR__ . '/_nav.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
$waPhone = function (?string $tel): string {
    return preg_replace('/\D+/', '', (string) $tel);
};
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
      <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Centro de Mando · Base Única</span>
      <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white uppercase mt-1">Hola, Omar</h1>
      <p class="text-sm text-slate-400">Resumen operativo de corredores, fidelización y respaldo en Los Lagos.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
      <a href="<?= e(base_url('/admin?backup=csv')) ?>" class="px-4 py-2.5 rounded-xl bg-[#0F172A] hover:bg-[#1E293B] border border-[#1E293B] text-slate-200 text-xs font-bold uppercase tracking-wider transition">
        ↓ Respaldo Base (CSV)
      </a>
      <?php if ((int) $kpis['pendientes_revision'] > 0): ?>
        <a href="<?= e(base_url('/admin/importar')) ?>" class="px-4 py-2.5 rounded-xl bg-amber-500/15 border border-amber-500/40 text-amber-200 text-xs font-bold uppercase tracking-wider hover:bg-amber-500/25 transition">
          ⚠ <?= (int) $kpis['pendientes_revision'] ?> registros CSV por revisar
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- 4 Tarjetas: Solución directa a los 4 Dolores de Conquista Chile (Ev1.pptx) -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8 animate-fade-up">
    <!-- Dolor 1: Datos dispersos -->
    <div class="sport-card rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden">
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-[#EA580C]"></div>
      <div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-[#EA580C]">01 · Datos Dispersos</div>
        <div class="font-display text-4xl font-extrabold text-white mt-1.5"><?= (int) $kpis['atletas_unicos'] ?> <span class="text-base font-sans font-normal text-slate-400">en base única</span></div>
        <p class="text-xs text-slate-400 mt-1">
          <?= (int) $kpis['pendientes_revision'] ?> registros en bandeja para cruce sin duplicar.
        </p>
      </div>
      <a href="<?= e(base_url('/admin/importar')) ?>" class="mt-4 pt-3 border-t border-[#1E293B] text-xs font-bold text-slate-200 hover:text-[#EA580C] flex items-center justify-between transition">
        <span>Importar &amp; Revisar Duplicados</span>
        <span>→</span>
      </a>
    </div>

    <!-- Dolor 2: Fidelización -->
    <div class="sport-card rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden">
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-amber-400"></div>
      <div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-amber-300">02 · Fidelización</div>
        <div class="font-display text-4xl font-extrabold text-white mt-1.5"><?= count($cuadroHonor) ?> <span class="text-base font-sans font-normal text-slate-400">Cuadro Honor</span></div>
        <p class="text-xs text-slate-400 mt-1">
          <?= e((string) $kpis['tasa_recurrencia']) ?>% de recurrencia (2+ carreras).
        </p>
      </div>
      <a href="<?= e(base_url('/admin/corredores')) ?>" class="mt-4 pt-3 border-t border-[#1E293B] text-xs font-bold text-slate-200 hover:text-amber-300 flex items-center justify-between transition">
        <span>Ver Trayectoria &amp; Tiempos</span>
        <span>→</span>
      </a>
    </div>

    <!-- Dolor 3: Trabajo manual y Ley de Datos 2026 -->
    <div class="sport-card rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden">
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-emerald-400"></div>
      <div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-300">03 · Avisos &amp; Ley 2026</div>
        <div class="font-display text-4xl font-extrabold text-white mt-1.5"><?= e((string) $kpis['pct_consentimiento']) ?>% <span class="text-base font-sans font-normal text-slate-400">autorizados</span></div>
        <p class="text-xs text-slate-400 mt-1">
          Segmentación automática sin mensajes masivos ilegales.
        </p>
      </div>
      <a href="<?= e(base_url('/admin/avisos')) ?>" class="mt-4 pt-3 border-t border-[#1E293B] text-xs font-bold text-slate-200 hover:text-emerald-300 flex items-center justify-between transition">
        <span>Enviar Aviso Segmentado</span>
        <span>→</span>
      </a>
    </div>

    <!-- Dolor 4: Reportes para Auspiciadores -->
    <div class="sport-card rounded-2xl p-5 flex flex-col justify-between relative overflow-hidden">
      <div class="absolute top-0 left-0 right-0 h-0.5 bg-sky-400"></div>
      <div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-sky-300">04 · Datos para Auspicios</div>
        <div class="font-display text-4xl font-extrabold text-white mt-1.5"><?= $crecimientoPct >= 0 ? '+' : '' ?><?= e((string) $crecimientoPct) ?>% <span class="text-base font-sans font-normal text-slate-400">vs 2025</span></div>
        <p class="text-xs text-slate-400 mt-1">
          <?= (int) $kpis['turistas_extranjeros'] ?> atletas extranjeros · Datos agrupados.
        </p>
      </div>
      <a href="<?= e(base_url('/admin/reportes')) ?>" class="mt-4 pt-3 border-t border-[#1E293B] text-xs font-bold text-slate-200 hover:text-sky-300 flex items-center justify-between transition">
        <span>Reportes Anonimizados</span>
        <span>→</span>
      </a>
    </div>
  </div>

  <!-- Gráfico + Cumpleaños del Mes -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 animate-fade-up-delay-1">
    <div class="lg:col-span-2 sport-card rounded-2xl p-6">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
        <h2 class="font-display text-2xl font-bold text-white uppercase">Inscritos 2025 vs. 2026 por Disciplina</h2>
        <span class="px-2.5 py-1 rounded-md bg-emerald-950/50 border border-emerald-800/50 text-emerald-300 text-xs font-bold">
          <?= $crecimientoPct >= 0 ? '+' : '' ?><?= e((string) $crecimientoPct) ?>% vs 2025
        </span>
      </div>
      <div class="h-64">
        <canvas id="chartComparativa"></canvas>
      </div>
    </div>

    <!-- Cumpleaños del Mes con Acción Directa -->
    <div class="sport-card rounded-2xl p-6">
      <h2 class="font-display text-2xl font-bold text-white uppercase mb-1">Cumpleaños del Mes</h2>
      <p class="text-xs text-slate-400 mb-4">Solo corredores con consentimiento activo.</p>
      <?php if (empty($cumpleanos)): ?>
        <p class="text-xs text-slate-500">Sin cumpleaños autorizados este mes.</p>
      <?php else: ?>
        <div class="space-y-3">
          <?php foreach ($cumpleanos as $c): ?>
            <?php
              $telClean = $waPhone($c['telefono'] ?? '');
              $waMsg = rawurlencode("¡Hola {$c['nombre_completo']}! El equipo de Conquista Chile te desea un feliz cumpleaños y te regala un 15% dcto en tu próxima carrera.");
            ?>
            <div class="rounded-xl bg-[#0B1120] border border-[#1E293B] p-3.5">
              <div class="flex items-center justify-between gap-2">
                <div>
                  <div class="text-sm font-bold text-white"><?= e($c['nombre_completo']) ?></div>
                  <div class="text-xs text-slate-400"><?= e(date('d/m', strtotime($c['fecha_nacimiento']))) ?> · <?= e($c['ciudad'] ?: $c['pais']) ?></div>
                </div>
                <span class="text-xs font-mono text-slate-300"><?= (int) $c['total_carreras'] ?> carr.</span>
              </div>
              <div class="flex flex-wrap items-center gap-2 mt-3 pt-2.5 border-t border-[#1E293B]/80">
                <form method="post" action="<?= e(base_url('/admin')) ?>">
                  <input type="hidden" name="action" value="send_birthday">
                  <input type="hidden" name="nombre" value="<?= e($c['nombre_completo']) ?>">
                  <button type="submit" class="px-2.5 py-1 rounded bg-[#EA580C] hover:bg-[#C2410C] text-white text-[10px] font-bold uppercase transition">
                    ✉ Enviar saludo
                  </button>
                </form>
                <?php if ($telClean !== ''): ?>
                  <a href="https://wa.me/<?= e($telClean) ?>?text=<?= $waMsg ?>" target="_blank" rel="noopener"
                     class="px-2.5 py-1 rounded bg-[#0F172A] border border-[#1E293B] hover:border-emerald-600/60 text-emerald-300 text-[10px] font-bold uppercase transition">
                    WhatsApp ↗
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Cuadro de Honor Interactivo + Ocupación / Consultas -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 animate-fade-up-delay-2">
    <!-- Cuadro de Honor con enlaces a Ficha, Correo y WhatsApp -->
    <div class="lg:col-span-6 sport-card rounded-2xl overflow-hidden">
      <div class="px-6 py-4 border-b border-[#1E293B] bg-[#0B1120] flex items-center justify-between">
        <h2 class="font-display text-xl font-bold text-white uppercase">★ Cuadro de Honor (5+ Carreras)</h2>
        <a href="<?= e(base_url('/admin/corredores')) ?>" class="text-xs font-semibold text-slate-300 hover:text-white">Ver todos →</a>
      </div>
      <div class="divide-y divide-[#1E293B]">
        <?php foreach ($cuadroHonor as $ch): ?>
          <?php
            $telClean = $waPhone($ch['telefono'] ?? '');
            $mailSubj = rawurlencode('Reconocimiento Cuadro de Honor — Conquista Chile');
            $mailBody = rawurlencode("Hola {$ch['nombre_completo']}, gracias por tus {$ch['total_carreras']} carreras con nosotros. Tienes acceso preferencial a nuestras próximas fechas.");
            $waText = rawurlencode("Hola {$ch['nombre_completo']}, te escribimos de Conquista Chile para agradecerte por tus {$ch['total_carreras']} carreras en nuestro Cuadro de Honor.");
            $permitido = (int) $ch['consentimiento_avisos'] === 1;
          ?>
          <div class="px-5 py-3.5 hover:bg-[#1E293B]/35 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
              <a href="<?= e(base_url('/atleta?id=' . (int) $ch['id'])) ?>" class="font-bold text-white hover:text-[#EA580C] transition flex items-center gap-2">
                <span><?= e($ch['nombre_completo']) ?></span>
                <span class="font-display text-lg text-slate-300">· <?= (int) $ch['total_carreras'] ?> carr.</span>
              </a>
              <div class="text-xs text-slate-400"><?= e(($ch['ciudad'] ? $ch['ciudad'] . ', ' : '') . $ch['pais']) ?> · <?= e($ch['disciplina'] ?? 'General') ?></div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
              <a href="<?= e(base_url('/atleta?id=' . (int) $ch['id'])) ?>"
                 class="px-2.5 py-1 rounded bg-[#0B1120] border border-[#1E293B] hover:border-slate-500 text-slate-300 text-[10px] font-bold uppercase transition">
                Ficha
              </a>
              <?php if ($permitido): ?>
                <a href="mailto:<?= e($ch['email']) ?>?subject=<?= $mailSubj ?>&body=<?= $mailBody ?>"
                   class="px-2.5 py-1 rounded bg-[#0B1120] border border-[#1E293B] hover:border-[#EA580C] text-slate-200 text-[10px] font-bold uppercase transition">
                  ✉ Correo
                </a>
                <?php if ($telClean !== ''): ?>
                  <a href="https://wa.me/<?= e($telClean) ?>?text=<?= $waText ?>" target="_blank" rel="noopener"
                     class="px-2.5 py-1 rounded bg-emerald-950/50 border border-emerald-800/50 hover:border-emerald-500 text-emerald-300 text-[10px] font-bold uppercase transition">
                    WhatsApp
                  </a>
                <?php endif; ?>
              <?php else: ?>
                <span class="px-2 py-1 rounded bg-red-950/40 text-red-300 text-[10px] font-bold uppercase">Sin consentimiento</span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Columna derecha: Ocupación Próximas Fechas + Consultas del Portal -->
    <div class="lg:col-span-6 space-y-6">
      <!-- Ocupación de próximos eventos -->
      <div class="sport-card rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-display text-xl font-bold text-white uppercase">Ocupación Próximas Fechas</h2>
          <a href="<?= e(base_url('/admin/eventos')) ?>" class="text-xs font-semibold text-slate-300 hover:text-white">Gestionar →</a>
        </div>
        <div class="space-y-3">
          <?php foreach ($proximosEventos as $pe): ?>
            <?php $pct = (int) $pe['cupos_totales'] > 0 ? min(100, round(((int) $pe['cupos_ocupados'] / (int) $pe['cupos_totales']) * 100)) : 0; ?>
            <div>
              <div class="flex justify-between text-xs mb-1">
                <span class="font-semibold text-slate-200"><?= e($pe['nombre']) ?></span>
                <span class="font-mono text-slate-400"><?= (int) $pe['cupos_ocupados'] ?>/<?= (int) $pe['cupos_totales'] ?> (<?= $pct ?>%)</span>
              </div>
              <div class="w-full h-1.5 rounded-full bg-[#0B1120] overflow-hidden">
                <div class="h-full bg-[#EA580C] rounded-full" style="width: <?= $pct ?>%"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Últimas Consultas del Portal -->
      <div class="sport-card rounded-2xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-[#1E293B] bg-[#0B1120]">
          <h2 class="font-display text-xl font-bold text-white uppercase">Últimas Consultas del Portal</h2>
        </div>
        <div class="divide-y divide-[#1E293B]">
          <?php foreach ($mensajesRecientes as $m): ?>
            <div class="px-5 py-3.5 flex items-start justify-between gap-3">
              <div>
                <div class="flex items-center gap-2 text-xs">
                  <span class="font-bold text-white"><?= e($m['nombre']) ?> <span class="text-slate-400 font-normal">(<?= e($m['pais']) ?>)</span></span>
                  <span class="px-2 py-0.5 rounded bg-[#1E293B] text-slate-300 text-[10px] font-bold uppercase"><?= e($m['categoria']) ?></span>
                </div>
                <p class="text-xs text-slate-300 mt-1 line-clamp-2"><?= e($m['mensaje']) ?></p>
              </div>
              <?php if ($m['estado'] !== 'respondido'): ?>
                <form method="post" action="<?= e(base_url('/admin')) ?>" class="shrink-0">
                  <input type="hidden" name="action" value="mark_contact">
                  <input type="hidden" name="mensaje_id" value="<?= (int) $m['id'] ?>">
                  <button type="submit" class="px-2.5 py-1 rounded bg-[#0B1120] border border-[#1E293B] hover:border-emerald-500 text-[10px] font-bold uppercase text-slate-300 hover:text-emerald-300 transition">
                    ✓ Marcar listo
                  </button>
                </form>
              <?php else: ?>
                <span class="px-2 py-0.5 rounded bg-emerald-950/50 text-emerald-300 text-[10px] font-bold uppercase shrink-0">Respondido</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
new Chart(document.getElementById('chartComparativa'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($comparativa, 'disciplina')) ?>,
    datasets: [
      {
        label: 'Inscritos 2025',
        data: <?= json_encode(array_map('intval', array_column($comparativa, 'inscritos_2025'))) ?>,
        backgroundColor: '#334155',
        borderRadius: 6
      },
      {
        label: 'Inscritos 2026',
        data: <?= json_encode(array_map('intval', array_column($comparativa, 'inscritos_2026'))) ?>,
        backgroundColor: '#EA580C',
        borderRadius: 6
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { labels: { color: '#CBD5E1' } } },
    scales: {
      x: { ticks: { color: '#94A3B8' }, grid: { color: '#1E293B' } },
      y: { ticks: { color: '#94A3B8' }, grid: { color: '#1E293B' } }
    }
  }
});
</script>
