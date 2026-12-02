<?php
$tabs = [
    'dashboard'  => ['label' => 'Centro de Mando', 'url' => '/admin'],
    'eventos'    => ['label' => 'Eventos & Clima', 'url' => '/admin/eventos'],
    'importar'   => ['label' => 'Importar CSV', 'url' => '/admin/importar'],
    'corredores' => ['label' => 'Corredores & Tiempos', 'url' => '/admin/corredores'],
    'avisos'     => ['label' => 'Avisos Segmentados', 'url' => '/admin/avisos'],
    'reportes'   => ['label' => 'Reportes', 'url' => '/admin/reportes'],
];
?>
<div class="relative overflow-hidden border-b border-[#1E293B] bg-[#070C17]">
  <img src="<?= e(base_url('/assets/img/hero-volcan.jpg')) ?>" alt="" class="absolute inset-0 w-full h-full object-cover opacity-20 pointer-events-none">
  <div class="absolute inset-0 bg-gradient-to-r from-[#070C17] via-[#0B1120]/90 to-[#0B1120]/80"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-3 relative z-10">
    <div class="flex items-center gap-1.5 overflow-x-auto">
      <?php foreach ($tabs as $key => $tab): ?>
        <a href="<?= e(base_url($tab['url'])) ?>"
           class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wider whitespace-nowrap transition <?= ($adminTab ?? '') === $key ? 'bg-[#EA580C] text-white shadow-md shadow-orange-950/50' : 'bg-[#0F172A]/90 text-slate-300 hover:text-white border border-[#1E293B]' ?>">
          <?= e($tab['label']) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="hidden sm:flex items-center gap-2 text-xs text-slate-300 bg-[#0F172A]/90 px-3 py-1.5 rounded-lg border border-[#1E293B] whitespace-nowrap shrink-0">
      <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
      <span><?= e($admin['nombre'] ?? 'Omar') ?></span>
    </div>
  </div>
</div>
