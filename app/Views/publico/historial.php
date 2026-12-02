<?php
$bannerImg = $corredor ? discipline_bg($corredor['disciplina_slug'] ?? 'antillanca-trail') : base_url('/assets/img/hero-volcan.jpg');
?>
<!-- Banner deportivo superior -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e($bannerImg) ?>" alt="Pasaporte del Corredor"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/90 to-[#0B1120]/50"></div>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 relative z-10">
    <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]"><?= e(t('nav_passport')) ?></span>
    <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-white uppercase mt-1"><?= e(t('passport_title')) ?></h1>
    <p class="text-sm text-slate-300 mt-1"><?= e(t('passport_sub')) ?></p>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <?php if (!$corredor): ?>
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 animate-fade-up">
      <!-- Acceso OTP -->
      <div class="lg:col-span-3 sport-card rounded-2xl p-6 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#EA580C] to-[#84CC16]"></div>
        <h2 class="font-display text-2xl font-bold text-white uppercase"><?= e(t('otp_title')) ?></h2>
        <p class="text-xs text-slate-400 mt-1 mb-5">Ingresa tu correo registrado para generar un código temporal de 6 dígitos.</p>

        <?php if (!empty($demoOtp)): ?>
          <div class="mb-5 rounded-xl bg-lime-950/50 border border-[#84CC16]/60 p-4 animate-fade-up">
            <div class="text-xs font-bold uppercase text-[#84CC16]">Modo Demo Local — Código OTP Generado</div>
            <div class="font-mono text-3xl font-extrabold text-white tracking-[0.25em] mt-1"><?= e($demoOtp) ?></div>
            <div class="text-[11px] text-slate-300 mt-1">Copia o escribe este código de 6 dígitos en el paso 2 para ingresar.</div>
          </div>
        <?php endif; ?>

        <!-- Paso 1: Solicitar OTP -->
        <form method="post" action="<?= e(base_url('/historial')) ?>" class="space-y-3 mb-6 pb-6 border-b border-[#1E293B]">
          <input type="hidden" name="action" value="request_otp">
          <label class="block text-xs font-semibold uppercase text-slate-300">1. Correo registrado del corredor</label>
          <div class="flex gap-2">
            <input type="email" name="email" required value="<?= e($pendingEmail) ?>" placeholder="ej. carlos.munoz@osorno.cl"
                   class="flex-1 rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C]">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase tracking-wider transition">
              <?= e(t('otp_send')) ?>
            </button>
          </div>
        </form>

        <!-- Paso 2: Verificar OTP -->
        <form method="post" action="<?= e(base_url('/historial')) ?>" class="space-y-3">
          <input type="hidden" name="action" value="verify_otp">
          <label class="block text-xs font-semibold uppercase text-slate-300">2. Ingresa tu código de 6 dígitos</label>
          <input type="hidden" name="email" value="<?= e($pendingEmail) ?>">
          <?php if (empty($pendingEmail)): ?>
            <input type="email" name="email" required placeholder="Confirma tu correo"
                   class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#84CC16]">
          <?php endif; ?>
          <div class="flex gap-2">
            <input type="text" name="codigo" maxlength="6" required placeholder="000000"
                   class="flex-1 rounded-xl bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm font-mono tracking-widest text-white placeholder-slate-500 focus:outline-none focus:border-[#84CC16]">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#84CC16] hover:bg-lime-400 text-slate-950 text-xs font-bold uppercase tracking-wider transition">
              <?= e(t('otp_verify')) ?>
            </button>
          </div>
        </form>
      </div>

      <!-- Correos de prueba -->
      <div class="lg:col-span-2 sport-card rounded-2xl p-6">
        <h3 class="font-display text-xl font-bold text-white uppercase">Atletas de Prueba (Demo)</h3>
        <p class="text-xs text-slate-400 mt-1 mb-4">Haz clic en un correo para probar el flujo OTP:</p>
        <div class="space-y-2.5">
          <?php foreach ($demoCorreos as $dc): ?>
            <form method="post" action="<?= e(base_url('/historial')) ?>">
              <input type="hidden" name="action" value="request_otp">
              <input type="hidden" name="email" value="<?= e($dc['email']) ?>">
              <button type="submit" class="w-full text-left rounded-xl bg-[#0B1120] hover:bg-[#1E293B] border border-[#1E293B] hover:border-[#EA580C]/50 p-3 transition">
                <div class="flex items-center justify-between">
                  <span class="font-semibold text-sm text-white"><?= e($dc['nombre_completo']) ?></span>
                  <span class="text-[11px] font-bold text-[#84CC16]"><?= (int) $dc['total_carreras'] ?> carreras</span>
                </div>
                <div class="text-xs text-slate-400 mt-0.5"><?= e($dc['email']) ?></div>
              </button>
            </form>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  <?php else: ?>
    <?php
      $totalCarreras = (int) $corredor['total_carreras'];
      $esHonor = (int) $corredor['cuadro_honor'] === 1;
      $pctHonor = min(100, round(($totalCarreras / 5) * 100));
      $faltanHonor = max(0, 5 - $totalCarreras);
      $partes = preg_split('/\s+/', trim($corredor['nombre_completo']));
      $iniciales = strtoupper(substr($partes[0] ?? 'C', 0, 1) . substr($partes[1] ?? '', 0, 1));

      $insignias = [
          [
              'icon' => '🏔️',
              'title' => 'Conquistador Volcánico',
              'desc' => 'Completó MTB Volcán Osorno o Trail Antillanca',
              'unlocked' => in_array('mtb-cvo', $stats['disciplinas'], true) || in_array('antillanca-trail', $stats['disciplinas'], true),
          ],
          [
              'icon' => '🌊',
              'title' => 'Aguas Frías del Sur',
              'desc' => 'Participó en NAF Lago Rupanco o SwimRun',
              'unlocked' => in_array('naf-aguas-frias', $stats['disciplinas'], true) || in_array('swimrun', $stats['disciplinas'], true),
          ],
          [
              'icon' => '🔥',
              'title' => 'Atleta Recurrente',
              'desc' => '2 o más carreras en Conquista Chile',
              'unlocked' => $totalCarreras >= 2,
          ],
          [
              'icon' => '🏆',
              'title' => 'Leyenda · Cuadro Honor',
              'desc' => '5+ carreras oficiales acumuladas',
              'unlocked' => $esHonor,
          ],
      ];
    ?>

    <!-- Credencial Digital Animada del Atleta -->
    <div class="sport-card rounded-2xl p-6 sm:p-7 mb-6 relative overflow-hidden animate-fade-up <?= $esHonor ? 'border-amber-400/50 animate-glow-card' : '' ?>">
      <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#EA580C] via-[#84CC16] to-sky-400"></div>
      <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-[#EA580C]/10 blur-2xl pointer-events-none"></div>

      <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 pb-6 border-b border-[#1E293B]">
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#EA580C] to-[#C2410C] flex items-center justify-center font-display text-3xl font-extrabold text-white shadow-lg shadow-orange-950/60 shrink-0">
            <?= e($iniciales) ?>
          </div>
          <div>
            <div class="flex flex-wrap items-center gap-2.5">
              <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white uppercase leading-none">
                <?= country_flag($corredor['pais']) ?> <?= e($corredor['nombre_completo']) ?>
              </h2>
              <?php if ($esHonor): ?>
                <span class="px-3 py-1 rounded-full bg-amber-500/20 border border-amber-400/60 text-amber-300 text-xs font-extrabold uppercase tracking-wider">
                  ★ Cuadro de Honor
                </span>
              <?php endif; ?>
            </div>
            <div class="text-sm text-slate-400 mt-1.5">
              <?= e($corredor['email']) ?> · <?= e(($corredor['ciudad'] ? $corredor['ciudad'] . ', ' : '') . $corredor['pais']) ?>
              <?php if (!empty($corredor['disciplina_nombre'])): ?>
                · Base: <strong class="text-[#84CC16]"><?= e($corredor['disciplina_nombre']) ?></strong>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <a href="<?= e(base_url('/atleta?id=' . (int) $corredor['id'])) ?>" class="px-3.5 py-2 rounded-xl border border-[#1E293B] bg-[#0B1120] hover:border-[#84CC16]/60 text-xs font-bold text-[#84CC16] transition">
            Ver Ficha Pública ↗
          </a>
          <form method="post" action="<?= e(base_url('/historial')) ?>">
            <input type="hidden" name="action" value="logout_runner">
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-[#1E293B] bg-[#0B1120] hover:border-red-500/50 text-xs font-semibold text-slate-300 hover:text-white transition">
              Cerrar Pasaporte
            </button>
          </form>
        </div>
      </div>

      <!-- Progreso hacia Cuadro de Honor -->
      <div class="py-5 border-b border-[#1E293B]">
        <div class="flex items-center justify-between text-xs mb-2">
          <span class="font-bold uppercase tracking-wider text-slate-300">
            <?= $esHonor ? '★ Estatus Cuadro de Honor Desbloqueado' : 'Camino al Cuadro de Honor (5 carreras)' ?>
          </span>
          <span class="font-mono font-bold text-[#84CC16]">
            <?= $totalCarreras ?> / 5 <?= $esHonor ? '· Preventa Preferencial Activa' : "· Te faltan {$faltanHonor}" ?>
          </span>
        </div>
        <div class="w-full h-2.5 rounded-full bg-[#0B1120] border border-[#1E293B] overflow-hidden">
          <div class="h-full rounded-full bg-gradient-to-r from-[#EA580C] via-amber-400 to-[#84CC16] transition-all duration-700" style="width: <?= $pctHonor ?>%"></div>
        </div>
      </div>

      <!-- Switch Moderno de Consentimiento Legal -->
      <form method="post" action="<?= e(base_url('/historial')) ?>" class="pt-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <input type="hidden" name="action" value="toggle_consent">
        <div>
          <div class="text-sm font-bold text-white">Consentimiento para Avisos Deportivos y Preventas</div>
          <div class="text-xs text-slate-400">
            Ley de Protección de Datos (Dic. 2026). Activa o revoca tus avisos segmentados cuando quieras.
          </div>
        </div>
        <div class="flex items-center gap-3">
          <label class="relative inline-flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="consentimiento" value="1" <?= (int) $corredor['consentimiento_avisos'] === 1 ? 'checked' : '' ?> class="sr-only peer">
            <div class="w-11 h-6 bg-[#1E293B] rounded-full peer peer-checked:bg-[#84CC16] after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
            <span class="text-xs font-bold uppercase <?= (int) $corredor['consentimiento_avisos'] === 1 ? 'text-[#84CC16]' : 'text-red-400' ?>">
              <?= (int) $corredor['consentimiento_avisos'] === 1 ? 'Activo' : 'Revocado' ?>
            </span>
          </label>
          <button type="submit" class="px-4 py-2 rounded-xl bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase transition">
            Guardar
          </button>
        </div>
      </form>
    </div>

    <!-- 4 KPIs Personales del Atleta -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 animate-fade-up-delay-1">
      <div class="sport-card rounded-2xl p-5 hover:-translate-y-0.5 transition">
        <div class="text-[11px] uppercase text-slate-400 font-bold">Carreras Totales</div>
        <div class="font-display text-4xl font-extrabold text-[#84CC16] mt-1"><?= $totalCarreras ?></div>
      </div>
      <div class="sport-card rounded-2xl p-5 hover:-translate-y-0.5 transition">
        <div class="text-[11px] uppercase text-slate-400 font-bold">Distancia Conquistada</div>
        <div class="font-display text-4xl font-extrabold text-white mt-1"><?= number_format($stats['km_totales'], 1, '.', '') ?> <span class="text-lg text-slate-400">km</span></div>
      </div>
      <div class="sport-card rounded-2xl p-5 hover:-translate-y-0.5 transition">
        <div class="text-[11px] uppercase text-slate-400 font-bold">Desnivel Acumulado</div>
        <div class="font-display text-4xl font-extrabold text-[#EA580C] mt-1">+<?= number_format($stats['desnivel_total'], 0, ',', '.') ?> <span class="text-lg text-slate-400">m D+</span></div>
      </div>
      <div class="sport-card rounded-2xl p-5 hover:-translate-y-0.5 transition">
        <div class="text-[11px] uppercase text-slate-400 font-bold">Mejor Pos. General</div>
        <div class="font-display text-4xl font-extrabold text-amber-300 mt-1">
          <?= $stats['mejor_pos'] !== null ? '#' . (int) $stats['mejor_pos'] : '—' ?>
        </div>
      </div>
    </div>

    <!-- Próxima Largada (si tiene inscripción activa) + Vitrina de Insignias -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6 animate-fade-up-delay-2">
      <?php if (!empty($stats['proxima'])): ?>
        <?php
          $prox = $stats['proxima'];
          $dias = max(0, (int) floor((strtotime($prox['fecha_evento']) - time()) / 86400));
        ?>
        <div class="lg:col-span-5 sport-card rounded-2xl p-6 relative overflow-hidden border-[#EA580C]/50">
          <div class="text-xs font-bold uppercase tracking-widest text-[#EA580C]">Tu Próxima Largada</div>
          <h3 class="font-display text-2xl font-extrabold text-white uppercase mt-1"><?= e($prox['evento_nombre']) ?></h3>
          <p class="text-xs text-slate-400 mt-1"><?= e($prox['lugar']) ?> · <?= e(date('d/m/Y', strtotime($prox['fecha_evento']))) ?></p>
          <div class="mt-5 flex items-center justify-between rounded-xl bg-[#0B1120] border border-[#1E293B] p-4">
            <div>
              <div class="text-[10px] uppercase text-slate-400">Tu Dorsal</div>
              <div class="font-mono text-xl font-extrabold text-[#84CC16]"><?= e($prox['dorsal']) ?></div>
            </div>
            <div class="text-right">
              <div class="font-display text-3xl font-extrabold text-white leading-none"><?= $dias ?>d</div>
              <div class="text-[10px] uppercase text-slate-400">para largar</div>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="<?= !empty($stats['proxima']) ? 'lg:col-span-7' : 'lg:col-span-12' ?> sport-card rounded-2xl p-6">
        <div class="text-xs font-bold uppercase tracking-widest text-[#84CC16] mb-3">Vitrina de Logros Conquista Chile</div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <?php foreach ($insignias as $ins): ?>
            <div class="rounded-xl p-3.5 border transition <?= $ins['unlocked'] ? 'bg-[#0B1120] border-[#84CC16]/40' : 'bg-[#0B1120]/40 border-[#1E293B] opacity-50 grayscale' ?>">
              <div class="flex items-center gap-3">
                <span class="text-2xl"><?= $ins['icon'] ?></span>
                <div>
                  <div class="text-xs font-extrabold uppercase text-white flex items-center gap-1.5">
                    <?= e($ins['title']) ?>
                    <?php if ($ins['unlocked']): ?>
                      <span class="text-[#84CC16]">✓</span>
                    <?php endif; ?>
                  </div>
                  <div class="text-[11px] text-slate-400"><?= e($ins['desc']) ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Historial de Participaciones -->
    <div class="sport-card rounded-2xl overflow-hidden">
      <div class="px-6 py-4 border-b border-[#1E293B] bg-[#0B1120] flex items-center justify-between">
        <h3 class="font-display text-xl font-bold text-white uppercase">Trayectoria Histórica en Conquista Chile</h3>
        <span class="text-xs text-slate-400"><?= count($participaciones) ?> registros</span>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-[#1E293B] text-xs uppercase text-slate-400 bg-[#0B1120]/50">
            <tr>
              <th class="px-5 py-3">Fecha</th>
              <th class="px-5 py-3">Carrera / Disciplina</th>
              <th class="px-5 py-3">Dorsal</th>
              <th class="px-5 py-3">Categoría</th>
              <th class="px-5 py-3">Tiempo</th>
              <th class="px-5 py-3">Pos. Gral</th>
              <th class="px-5 py-3">Estado</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#1E293B]">
            <?php foreach ($participaciones as $p): ?>
              <tr class="hover:bg-[#1E293B]/40 transition">
                <td class="px-5 py-3 text-xs text-slate-400"><?= e(date('d/m/Y', strtotime($p['fecha_evento']))) ?></td>
                <td class="px-5 py-3">
                  <div class="font-semibold text-white"><?= e($p['evento_nombre']) ?></div>
                  <div class="text-xs text-[#84CC16]"><?= e($p['disciplina_nombre']) ?> · <?= e($p['lugar']) ?></div>
                </td>
                <td class="px-5 py-3">
                  <span class="inline-block px-2 py-0.5 rounded border font-mono text-xs font-bold <?= discipline_plate_class($p['disciplina_slug']) ?>">
                    <?= e($p['dorsal']) ?>
                  </span>
                </td>
                <td class="px-5 py-3 text-slate-300"><?= e($p['categoria']) ?></td>
                <td class="px-5 py-3 font-mono font-bold text-white"><?= e($p['tiempo_oficial'] ?: 'Por disputar') ?></td>
                <td class="px-5 py-3 font-bold text-slate-200"><?= $p['posicion_general'] ? '#' . (int) $p['posicion_general'] : '—' ?></td>
                <td class="px-5 py-3">
                  <span class="px-2 py-0.5 rounded text-[11px] font-bold uppercase <?= $p['estado'] === 'finalizado' ? 'bg-lime-950/60 text-[#84CC16]' : 'bg-sky-950/60 text-sky-300' ?>">
                    <?= e($p['estado']) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</section>
