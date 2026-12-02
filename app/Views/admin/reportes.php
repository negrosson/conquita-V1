<?php require __DIR__ . '/_nav.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
      <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]">Estadísticas Agrupadas · Sin Datos Sensibles</span>
      <h1 class="font-display text-4xl font-extrabold text-white uppercase mt-1">Reportes para Auspiciadores</h1>
      <p class="text-sm text-slate-400">Indicadores demográficos y de participación listos para presentar a marcas y fondos regionales.</p>
    </div>
    <a href="<?= e(base_url('/admin/reportes?export=csv')) ?>" class="px-5 py-3 rounded-xl bg-[#84CC16] hover:bg-lime-400 text-slate-950 font-extrabold text-xs uppercase tracking-wider transition">
      ↓ Exportar CSV Agrupado (Anonimizado)
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6">
      <h2 class="font-display text-xl font-bold text-white uppercase mb-4">Participación por País de Origen</h2>
      <div class="h-60"><canvas id="chartPais"></canvas></div>
    </div>
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6">
      <h2 class="font-display text-xl font-bold text-white uppercase mb-4">Distribución por Tramo Etario</h2>
      <div class="h-60"><canvas id="chartEdad"></canvas></div>
    </div>
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6">
      <h2 class="font-display text-xl font-bold text-white uppercase mb-4">Participación por Género</h2>
      <div class="h-60"><canvas id="chartGenero"></canvas></div>
    </div>
    <div class="rounded-2xl bg-[#0F172A] border border-[#1E293B] p-6">
      <h2 class="font-display text-xl font-bold text-white uppercase mb-4">Preferencia por Disciplina</h2>
      <div class="h-60"><canvas id="chartDisciplina"></canvas></div>
    </div>
  </div>
</section>

<script>
const palette = ['#EA580C', '#84CC16', '#38BDF8', '#F59E0B', '#A855F7'];

function makeChart(id, type, labels, values) {
  new Chart(document.getElementById(id), {
    type,
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: palette,
        borderColor: '#0F172A',
        borderWidth: 2,
        borderRadius: type === 'bar' ? 6 : 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: type !== 'bar', labels: { color: '#CBD5E1' } } },
      scales: type === 'bar' ? {
        x: { ticks: { color: '#94A3B8' }, grid: { color: '#1E293B' } },
        y: { ticks: { color: '#94A3B8', stepSize: 1 }, grid: { color: '#1E293B' } }
      } : {}
    }
  });
}

makeChart('chartPais', 'bar', <?= json_encode(array_column($datos['por_pais'], 'etiqueta')) ?>, <?= json_encode(array_map('intval', array_column($datos['por_pais'], 'total'))) ?>);
makeChart('chartEdad', 'bar', <?= json_encode(array_column($datos['por_edad'], 'etiqueta')) ?>, <?= json_encode(array_map('intval', array_column($datos['por_edad'], 'total'))) ?>);
makeChart('chartGenero', 'doughnut', <?= json_encode(array_column($datos['por_genero'], 'etiqueta')) ?>, <?= json_encode(array_map('intval', array_column($datos['por_genero'], 'total'))) ?>);
makeChart('chartDisciplina', 'doughnut', <?= json_encode(array_column($datos['por_disciplina'], 'etiqueta')) ?>, <?= json_encode(array_map('intval', array_column($datos['por_disciplina'], 'total'))) ?>);
</script>
