<?php
$lang = current_lang();
$currency = current_currency();
$flash = get_flash();
$isAdmin = ($activeNav ?? '') === 'admin';
?>
<!DOCTYPE html>
<html lang="<?= e(str_replace('_', '-', $lang)) ?>" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Plataforma Conquista — Conquista Chile') ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(base_url('/favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,600;0,700;0,800;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            night: '#0B1120',
            surface: '#0F172A',
            borderline: '#1E293B',
            summit: '#EA580C',
            eds: '#84CC16',
          },
          fontFamily: {
            display: ['"Barlow Condensed"', 'sans-serif'],
            sans: ['Inter', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #0B1120;
      color: #F1F5F9;
      font-family: 'Inter', sans-serif;
    }
    .font-display { font-family: 'Barlow Condensed', sans-serif; letter-spacing: 0.02em; }
    .sport-card {
      background: linear-gradient(180deg, rgba(15, 23, 42, 0.96) 0%, rgba(11, 17, 32, 0.98) 100%);
      border: 1px solid #1E293B;
      box-shadow: 0 10px 30px -15px rgba(0, 0, 0, 0.7);
    }
    .sport-card:hover {
      border-color: rgba(234, 88, 12, 0.45);
      box-shadow: 0 18px 40px -15px rgba(234, 88, 12, 0.16);
    }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmerGlow {
      0%, 100% { box-shadow: 0 0 18px rgba(132, 204, 22, 0.18); }
      50% { box-shadow: 0 0 28px rgba(234, 88, 12, 0.28); }
    }
    @keyframes topoDrift {
      0% { background-position: 0px 0px; }
      100% { background-position: 240px 120px; }
    }
    @keyframes orbFloat {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.35; }
      50% { transform: translateY(-28px) scale(1.08); opacity: 0.55; }
    }
    .topo-animated-bg {
      background-image: url("data:image/svg+xml,%3Csvg width='140' height='140' viewBox='0 0 140 140' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 70c24-22 46-22 70 0s46 22 70 0M0 35c28-14 48-14 70 0s42 14 70 0M0 105c28-14 48-14 70 0s42 14 70 0' fill='none' stroke='%23334155' stroke-width='1' stroke-opacity='0.45'/%3E%3C/svg%3E");
      animation: topoDrift 22s linear infinite;
    }
    .orb-float-left { animation: orbFloat 9s ease-in-out infinite; }
    .orb-float-right { animation: orbFloat 11s ease-in-out infinite reverse; }
    .animate-fade-up { animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .animate-fade-up-delay-1 { animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) 0.08s both; }
    .animate-fade-up-delay-2 { animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) 0.16s both; }
    .animate-glow-card { animation: shimmerGlow 4s ease-in-out infinite; }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-[#0B1120] text-slate-100 antialiased relative overflow-x-hidden">

  <!-- Ambient Backdrop Deportivo (visible en márgenes laterales / gutters) -->
  <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
    <div class="absolute inset-0 topo-animated-bg"></div>
    <div class="absolute -left-24 top-20 w-[26rem] h-[26rem] rounded-full bg-[#EA580C]/20 blur-3xl orb-float-left"></div>
    <div class="absolute -right-24 bottom-16 w-[28rem] h-[28rem] rounded-full bg-[#84CC16]/15 blur-3xl orb-float-right"></div>

    <!-- Silueta de cordillera volcánica en el horizonte inferior -->
    <svg class="absolute bottom-0 left-0 right-0 w-full h-36 opacity-25" viewBox="0 0 1440 160" preserveAspectRatio="none">
      <path d="M0 160 L0 110 L180 75 L340 120 L520 45 L660 95 L820 22 L970 98 L1140 58 L1300 105 L1440 70 L1440 160 Z" fill="#0F172A"/>
      <path d="M0 110 L180 75 L340 120 L520 45 L660 95 L820 22 L970 98 L1140 58 L1300 105 L1440 70" fill="none" stroke="#334155" stroke-width="1.5"/>
    </svg>

    <!-- Margen Izquierdo: Track de Ascenso Volcán Osorno animado -->
    <div class="hidden lg:flex flex-col items-center absolute left-3 top-28 bottom-16 w-20 justify-between opacity-75">
      <div class="text-[9px] font-mono font-bold tracking-widest text-[#EA580C] uppercase -rotate-90 origin-center whitespace-nowrap mt-10">
        VOLCÁN OSORNO · +2150M D+
      </div>
      <svg class="w-16 h-[55vh]" viewBox="0 0 64 500" fill="none">
        <path id="sideTrackL" d="M32 480 C 8 410, 56 350, 28 280 C 6 220, 54 160, 30 90 C 18 50, 40 25, 32 10" stroke="#EA580C" stroke-opacity="0.35" stroke-width="2" stroke-dasharray="6 6"/>
        <circle cx="32" cy="10" r="4" fill="#EA580C" fill-opacity="0.7"/>
        <circle cx="28" cy="280" r="3" fill="#94A3B8" fill-opacity="0.6"/>
        <circle cx="32" cy="480" r="4" fill="#84CC16" fill-opacity="0.7"/>
        <g>
          <animateMotion dur="7s" repeatCount="indefinite">
            <mpath href="#sideTrackL"/>
          </animateMotion>
          <circle r="6" fill="#EA580C" fill-opacity="0.35"/>
          <circle r="3.5" fill="#F8FAFC"/>
        </g>
      </svg>
      <div class="text-[9px] font-mono text-slate-500 uppercase">MTB · TRAIL</div>
    </div>

    <!-- Margen Derecho: Track Lago Rupanco & Antillanca animado -->
    <div class="hidden lg:flex flex-col items-center absolute right-3 top-28 bottom-16 w-20 justify-between opacity-75">
      <div class="text-[9px] font-mono font-bold tracking-widest text-[#84CC16] uppercase rotate-90 origin-center whitespace-nowrap mt-10">
        PATAGONIA · GPS TRACK
      </div>
      <svg class="w-16 h-[55vh]" viewBox="0 0 64 500" fill="none">
        <path id="sideTrackR" d="M32 10 C 56 80, 10 150, 36 220 C 58 290, 12 360, 34 430 C 42 460, 24 480, 32 490" stroke="#84CC16" stroke-opacity="0.35" stroke-width="2" stroke-dasharray="6 6"/>
        <circle cx="32" cy="10" r="4" fill="#84CC16" fill-opacity="0.7"/>
        <circle cx="36" cy="220" r="3" fill="#38BDF8" fill-opacity="0.7"/>
        <circle cx="32" cy="490" r="4" fill="#EA580C" fill-opacity="0.7"/>
        <g>
          <animateMotion dur="8.5s" repeatCount="indefinite">
            <mpath href="#sideTrackR"/>
          </animateMotion>
          <circle r="6" fill="#84CC16" fill-opacity="0.35"/>
          <circle r="3.5" fill="#F8FAFC"/>
        </g>
      </svg>
      <div class="text-[9px] font-mono text-slate-500 uppercase">SWIM · NAF</div>
    </div>
  </div>

  <!-- Barra superior fija: Turistas (Idioma/Divisa) + Switch Portal/Admin -->
  <header class="sticky top-0 z-50 border-b border-[#1E293B] bg-[#0B1120]/95 backdrop-blur-md">
    <!-- Sub-barra de evento y configuración turista -->
    <div class="border-b border-[#1E293B]/80 bg-[#070C17] text-xs">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-1.5 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 text-slate-300">
          <span class="inline-block w-2 h-2 rounded-full bg-[#84CC16] animate-pulse"></span>
          <span class="font-semibold tracking-wider uppercase text-[#84CC16]"><?= e(t('top_next_event')) ?></span>
          <span class="text-slate-200 font-medium"><?= e(t('top_next_event_detail')) ?></span>
        </div>

        <div class="flex items-center gap-3">
          <!-- Selector de Idioma -->
          <div class="flex items-center gap-1 bg-[#0F172A] border border-[#1E293B] rounded-md p-0.5">
            <?php foreach (['es' => 'ES', 'de_ch' => 'DE·CH', 'fr_ch' => 'FR·CH', 'en' => 'EN'] as $code => $label): ?>
              <a href="<?= e(base_url('/preferencias?lang=' . $code)) ?>"
                 class="px-2 py-0.5 rounded text-[11px] font-semibold transition <?= $lang === $code ? 'bg-[#EA580C] text-white' : 'text-slate-400 hover:text-white' ?>">
                <?= e($label) ?>
              </a>
            <?php endforeach; ?>
          </div>

          <!-- Selector de Divisa -->
          <div class="flex items-center gap-1 bg-[#0F172A] border border-[#1E293B] rounded-md p-0.5">
            <?php foreach (['CLP', 'USD', 'EUR', 'ARS'] as $cur): ?>
              <a href="<?= e(base_url('/preferencias?currency=' . $cur)) ?>"
                 class="px-2 py-0.5 rounded text-[11px] font-semibold transition <?= $currency === $cur ? 'bg-[#84CC16] text-slate-950' : 'text-slate-400 hover:text-white' ?>">
                <?= e($cur) ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Barra de navegación principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
      <a href="<?= e(base_url('/')) ?>" class="flex items-center gap-3 group">
        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-[#EA580C] to-[#C2410C] flex items-center justify-center shadow-lg shadow-orange-950/50">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6-10 4 6 3-4 5 8H3z"/>
          </svg>
        </div>
        <div class="leading-none">
          <span class="font-display text-2xl font-extrabold tracking-tight text-white uppercase">Conquista<span class="text-[#84CC16]">Chile</span></span>
          <span class="block text-[10px] tracking-[0.2em] uppercase text-slate-400">Experiencias Deportivas</span>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
        <a href="<?= e(base_url('/eventos')) ?>" class="px-3 py-2 rounded-lg transition <?= ($activeNav ?? '') === 'eventos' ? 'bg-[#1E293B] text-white' : 'text-slate-300 hover:text-white hover:bg-[#0F172A]' ?>">
          <?= e(t('nav_events')) ?>
        </a>
        <a href="<?= e(base_url('/resultados')) ?>" class="px-3 py-2 rounded-lg transition <?= ($activeNav ?? '') === 'resultados' ? 'bg-[#1E293B] text-white' : 'text-slate-300 hover:text-white hover:bg-[#0F172A]' ?>">
          <?= e(t('nav_results')) ?>
        </a>
        <a href="<?= e(base_url('/historial')) ?>" class="px-3 py-2 rounded-lg transition <?= ($activeNav ?? '') === 'historial' ? 'bg-[#1E293B] text-white' : 'text-slate-300 hover:text-white hover:bg-[#0F172A]' ?>">
          <?= e(t('nav_passport')) ?>
        </a>
        <a href="<?= e(base_url('/sostenibilidad')) ?>" class="px-3 py-2 rounded-lg transition <?= ($activeNav ?? '') === 'sostenibilidad' ? 'bg-[#1E293B] text-[#84CC16]' : 'text-slate-300 hover:text-[#84CC16] hover:bg-[#0F172A]' ?>">
          <?= e(t('nav_eds')) ?>
        </a>
        <a href="<?= e(base_url('/contacto')) ?>" class="px-3 py-2 rounded-lg transition <?= ($activeNav ?? '') === 'contacto' ? 'bg-[#1E293B] text-white' : 'text-slate-300 hover:text-white hover:bg-[#0F172A]' ?>">
          <?= e(t('nav_contact')) ?>
        </a>
      </nav>

      <div class="flex items-center gap-2">
        <?php if ($isAdmin && !empty($_SESSION['admin_user'])): ?>
          <a href="<?= e(base_url('/eventos')) ?>" class="px-3 py-2 rounded-lg border border-[#1E293B] bg-[#0F172A] text-xs font-semibold text-slate-300 hover:text-white transition">
            ← Portal Público
          </a>
          <a href="<?= e(base_url('/admin/logout')) ?>" class="px-3 py-2 rounded-lg bg-red-950/60 border border-red-800/60 text-xs font-semibold text-red-300 hover:bg-red-900/60 transition">
            Salir
          </a>
        <?php else: ?>
          <a href="<?= e(base_url('/admin')) ?>" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs font-bold uppercase tracking-wider shadow-md shadow-orange-950/50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            <?= e(t('nav_admin')) ?>
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Navegación móvil -->
    <div class="md:hidden border-t border-[#1E293B] px-4 py-2 flex items-center gap-2 overflow-x-auto text-xs">
      <a href="<?= e(base_url('/eventos')) ?>" class="px-2.5 py-1 rounded bg-[#0F172A] text-slate-200 whitespace-nowrap"><?= e(t('nav_events')) ?></a>
      <a href="<?= e(base_url('/resultados')) ?>" class="px-2.5 py-1 rounded bg-[#0F172A] text-slate-200 whitespace-nowrap"><?= e(t('nav_results')) ?></a>
      <a href="<?= e(base_url('/historial')) ?>" class="px-2.5 py-1 rounded bg-[#0F172A] text-slate-200 whitespace-nowrap"><?= e(t('nav_passport')) ?></a>
      <a href="<?= e(base_url('/sostenibilidad')) ?>" class="px-2.5 py-1 rounded bg-[#0F172A] text-[#84CC16] whitespace-nowrap"><?= e(t('nav_eds')) ?></a>
      <a href="<?= e(base_url('/contacto')) ?>" class="px-2.5 py-1 rounded bg-[#0F172A] text-slate-200 whitespace-nowrap"><?= e(t('nav_contact')) ?></a>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-4">
      <div class="rounded-lg border px-4 py-3 text-sm font-medium flex items-center justify-between <?= $flash['type'] === 'success' ? 'bg-lime-950/40 border-[#84CC16]/50 text-lime-200' : 'bg-red-950/40 border-red-700/60 text-red-200' ?>">
        <span><?= e($flash['message']) ?></span>
      </div>
    </div>
  <?php endif; ?>

  <main class="flex-1 relative z-10">
    <?= $content ?>
  </main>

  <footer class="border-t border-[#1E293B] bg-[#070C17] mt-16 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
      <div>
        <span class="font-display text-base font-bold text-white uppercase">Conquista<span class="text-[#84CC16]">Chile</span></span>
        <span class="mx-2">·</span>
        <span>Plataforma Conquista MVP — Región de Los Lagos & Patagonia</span>
      </div>
      <div class="flex items-center gap-4">
        <span class="text-[#84CC16] font-semibold">Impacto EDS®</span>
        <span>·</span>
        <span>Cumplimiento Ley Protección de Datos (Dic. 2026)</span>
      </div>
    </div>
  </footer>
</body>
</html>
