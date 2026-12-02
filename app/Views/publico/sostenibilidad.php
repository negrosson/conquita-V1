<?php
$indicadorImgs = [
    base_url('/assets/img/eds-comercio.jpg'),
    base_url('/assets/img/eds-reciclaje.jpg'),
    base_url('/assets/img/hero-volcan.jpg'),
    base_url('/assets/img/eds-guias.jpg'),
];
$comercioImgs = [
    base_url('/assets/img/eds-comercio.jpg'),
    base_url('/assets/img/eds-refugio.jpg'),
    base_url('/assets/img/eds-guias.jpg'),
    base_url('/assets/img/eds-reciclaje.jpg'),
];
?>

<!-- Banner inmersivo Bosque Valdiviano EDS -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e(base_url('/assets/img/bg-eds.jpg')) ?>" alt="Sostenibilidad Impacto EDS Bosque Valdiviano"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-50">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/85 to-[#0B1120]/40"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 relative z-10">
    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0B1120]/85 border border-[#84CC16]/40 text-xs font-bold uppercase tracking-widest text-[#84CC16]">
      Modelo de Eventos Deportivos Sostenibles
    </span>
    <h1 class="font-display text-4xl sm:text-6xl font-extrabold text-white uppercase mt-3"><?= e(t('eds_title')) ?></h1>
    <p class="text-sm sm:text-base text-slate-200 mt-3 max-w-3xl leading-relaxed">
      <?= e(t('eds_sub')) ?>
    </p>

    <!-- 3 Dimensiones del Desarrollo Sostenible -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 max-w-4xl">
      <div class="rounded-xl bg-[#0B1120]/80 backdrop-blur border border-[#1E293B] p-4">
        <div class="text-xs font-bold uppercase text-[#84CC16]"><?= e(t('eds_dim_env')) ?></div>
        <div class="text-xs text-slate-300 mt-1">Hidratación con vasos reutilizables, compostaje en ruta y cero folletería impresa.</div>
      </div>
      <div class="rounded-xl bg-[#0B1120]/80 backdrop-blur border border-[#1E293B] p-4">
        <div class="text-xs font-bold uppercase text-[#EA580C]"><?= e(t('eds_dim_eco')) ?></div>
        <div class="text-xs text-slate-300 mt-1">Retorno directo 5X hacia hospedajes, cafeterías artesanales y guías locales.</div>
      </div>
      <div class="rounded-xl bg-[#0B1120]/80 backdrop-blur border border-[#1E293B] p-4">
        <div class="text-xs font-bold uppercase text-sky-400"><?= e(t('eds_dim_soc')) ?></div>
        <div class="text-xs text-slate-300 mt-1">Integración de corredores locales y turistas internacionales en múltiples idiomas.</div>
      </div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <!-- Indicadores Visuales Impacto EDS -->
  <div class="mb-6">
    <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]">EDS®</span>
    <h2 class="font-display text-3xl font-extrabold text-white uppercase mt-1"><?= e(t('eds_how')) ?></h2>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-14">
    <?php foreach ($indicadores as $idx => $ind): ?>
      <?php $img = $indicadorImgs[$idx % count($indicadorImgs)]; ?>
      <div class="sport-card rounded-2xl overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative h-40 overflow-hidden border-b border-[#1E293B]">
            <img src="<?= e($img) ?>" alt="<?= e($ind['titulo']) ?>" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0B1120]/30 to-transparent"></div>
            <div class="absolute bottom-3 left-4">
              <div class="font-display text-4xl font-extrabold text-[#84CC16] leading-none drop-shadow"><?= e($ind['metrica_valor']) ?></div>
              <div class="text-[10px] uppercase tracking-wider text-white font-bold drop-shadow"><?= e($ind['metrica_unidad']) ?></div>
            </div>
          </div>
          <div class="p-5">
            <h3 class="font-display text-xl font-bold text-white uppercase"><?= e($ind['titulo']) ?></h3>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed"><?= e($ind['descripcion']) ?></p>
          </div>
        </div>
        <div class="px-5 py-3 border-t border-[#1E293B] bg-[#0B1120]/60 text-[11px] text-slate-400 uppercase font-semibold">
          📍 <?= e($ind['localidad']) ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Guía Visual de Comercios Locales Aliados -->
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
    <div>
      <span class="text-xs font-bold uppercase tracking-widest text-[#EA580C]">Turismo Deportivo & Red Local</span>
      <h2 class="font-display text-3xl sm:text-4xl font-extrabold text-white uppercase mt-1"><?= e(t('eds_local_biz')) ?></h2>
      <p class="text-sm text-slate-400">Emprendimientos certificados en Puyehue, Puerto Octay y Osorno con beneficios presentando tu dorsal.</p>
    </div>
    <a href="<?= e(base_url('/contacto?categoria=comercio_local')) ?>" class="px-4 py-2 rounded-lg bg-[#0F172A] border border-[#84CC16]/40 text-xs font-bold uppercase text-[#84CC16] hover:bg-[#1E293B] transition">
      + Postular mi emprendimiento local
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php foreach ($comercios as $idx => $com): ?>
      <?php $cImg = $comercioImgs[$idx % count($comercioImgs)]; ?>
      <div class="sport-card rounded-2xl overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative h-48 overflow-hidden border-b border-[#1E293B]">
            <img src="<?= e($cImg) ?>" alt="<?= e($com['titulo']) ?>" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0B1120]/35 to-transparent"></div>
            <div class="absolute top-3 left-4 right-4 flex items-center justify-between gap-2">
              <span class="px-2.5 py-1 rounded bg-[#0B1120]/85 backdrop-blur border border-[#84CC16]/40 text-[#84CC16] text-[11px] font-bold uppercase">
                <?= e($com['categoria']) ?>
              </span>
              <span class="px-2.5 py-1 rounded bg-[#0B1120]/85 backdrop-blur border border-[#1E293B] text-xs font-semibold text-white">
                📍 <?= e($com['localidad']) ?>
              </span>
            </div>
            <div class="absolute bottom-3 left-5 right-5">
              <h3 class="font-display text-2xl sm:text-3xl font-bold text-white uppercase drop-shadow"><?= e($com['titulo']) ?></h3>
              <div class="text-xs font-semibold text-[#EA580C] drop-shadow"><?= e($com['subtitulo']) ?></div>
            </div>
          </div>

          <div class="p-5">
            <p class="text-sm text-slate-300 leading-relaxed"><?= e($com['descripcion']) ?></p>
          </div>
        </div>
        <div class="px-5 py-3.5 border-t border-[#1E293B] bg-[#0B1120]/70 flex items-center justify-between text-xs">
          <span class="px-2.5 py-1 rounded bg-lime-950/60 border border-[#84CC16]/40 text-[#84CC16] font-bold">
            <?= e($com['metrica_valor']) ?> · <?= e($com['metrica_unidad']) ?>
          </span>
          <?php if (!empty($com['contacto_web'])): ?>
            <span class="text-slate-400 font-mono text-[11px]"><?= e($com['contacto_web']) ?></span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
