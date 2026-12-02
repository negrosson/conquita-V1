<?php $preCat = $_GET['categoria'] ?? 'dorsal_inscripcion'; ?>

<!-- Banner deportivo superior -->
<section class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e(base_url('/assets/img/disc-swim.jpg')) ?>" alt="Contacto Conquista Chile"
       class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/90 to-[#0B1120]/50"></div>
  <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 relative z-10">
    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0B1120]/85 border border-[#84CC16]/40 text-xs font-bold uppercase tracking-widest text-[#84CC16]">
      <?= e(t('contact_badge')) ?>
    </span>
    <h1 class="font-display text-4xl sm:text-6xl font-extrabold text-white uppercase mt-3"><?= e(t('contact_title')) ?></h1>
    <p class="text-sm sm:text-base text-slate-300 mt-2 max-w-2xl"><?= e(t('contact_sub')) ?></p>
  </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

    <!-- Columna Izquierda: Tarjetas de Coordinación y Logística -->
    <div class="lg:col-span-5 space-y-4">
      <div class="sport-card rounded-2xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-28 h-28 bg-gradient-to-bl from-[#EA580C]/20 to-transparent pointer-events-none"></div>
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-xl bg-[#EA580C]/20 border border-[#EA580C]/40 flex items-center justify-center shrink-0 text-[#EA580C]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-[#84CC16]">Base Operativa</div>
            <h2 class="font-display text-2xl font-bold text-white uppercase">Osorno · Región de Los Lagos</h2>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
              Coordinación directa para Volcán Osorno (Las Cascadas), Parque Nacional Puyehue (Antillanca) y Lago Rupanco.
            </p>
          </div>
        </div>
      </div>

      <div class="sport-card rounded-2xl p-6">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-xl bg-[#84CC16]/15 border border-[#84CC16]/40 flex items-center justify-center shrink-0 text-[#84CC16]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-[#EA580C]">Atletas Internacionales</div>
            <h3 class="font-display text-xl font-bold text-white uppercase">Soporte Multi-Idioma</h3>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
              Atención para corredores de Argentina, Alemania y Suiza (ES / EN / DE·CH / FR·CH): traslados, arriendo de equipamiento y guías locales.
            </p>
          </div>
        </div>
      </div>

      <div class="sport-card rounded-2xl p-6">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-xl bg-sky-500/15 border border-sky-400/40 flex items-center justify-center shrink-0 text-sky-400">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <div class="text-xs font-bold uppercase tracking-wider text-sky-400">Trazabilidad & Respaldo</div>
            <h3 class="font-display text-xl font-bold text-white uppercase">Respuesta en &lt; 24 hrs</h3>
            <p class="text-xs text-slate-300 mt-1 leading-relaxed">
              Cada consulta queda respaldada en Plataforma Conquista para seguimiento de dorsales, comercios EDS® o auspicios.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Columna Derecha: Formulario -->
    <div class="lg:col-span-7">
      <form method="post" action="<?= e(base_url('/contacto')) ?>" class="sport-card rounded-2xl p-6 sm:p-8 space-y-5 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#EA580C] via-[#84CC16] to-sky-400"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5"><?= e(t('contact_name')) ?></label>
            <input type="text" name="nombre" required placeholder="Ej. Elena Meier"
                   class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C] transition">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5"><?= e(t('contact_email')) ?></label>
            <input type="email" name="email" required placeholder="correo@ejemplo.com"
                   class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C] transition">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5"><?= e(t('contact_category')) ?></label>
            <select name="categoria" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-4 py-3 text-sm text-white focus:outline-none focus:border-[#EA580C] transition">
              <option value="dorsal_inscripcion" <?= $preCat === 'dorsal_inscripcion' ? 'selected' : '' ?>><?= e(t('contact_cat_bib')) ?></option>
              <option value="turista_internacional" <?= $preCat === 'turista_internacional' ? 'selected' : '' ?>><?= e(t('contact_cat_tourist')) ?></option>
              <option value="comercio_local" <?= $preCat === 'comercio_local' ? 'selected' : '' ?>><?= e(t('contact_cat_local')) ?></option>
              <option value="auspicios" <?= $preCat === 'auspicios' ? 'selected' : '' ?>><?= e(t('contact_cat_sponsor')) ?></option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5"><?= e(t('contact_country')) ?></label>
            <select name="pais" class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-4 py-3 text-sm text-white focus:outline-none focus:border-[#EA580C] transition">
              <option value="Chile">🇨🇱 Chile</option>
              <option value="Suiza">🇨🇭 Suiza</option>
              <option value="Argentina">🇦🇷 Argentina</option>
              <option value="Alemania">🇩🇪 Alemania</option>
              <option value="Otro">Otro</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5"><?= e(t('contact_msg')) ?></label>
          <textarea name="mensaje" rows="5" required placeholder="<?= e(t('contact_msg_ph')) ?>"
                    class="w-full rounded-xl bg-[#0B1120] border border-[#1E293B] px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#EA580C] transition"></textarea>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#EA580C] to-[#C2410C] hover:from-[#F97316] hover:to-[#EA580C] text-white font-extrabold text-xs uppercase tracking-widest shadow-lg shadow-orange-950/60 transition">
          <?= e(t('contact_btn')) ?> →
        </button>
      </form>
    </div>

  </div>
</section>
