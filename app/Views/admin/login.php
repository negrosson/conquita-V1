<section class="relative min-h-[75vh] flex items-center justify-center px-4 py-16 overflow-hidden">
  <img src="<?= e(base_url('/assets/img/hero-volcan.jpg')) ?>" alt="Acceso conquista Gestión"
       class="absolute inset-0 w-full h-full object-cover opacity-35">
  <div class="absolute inset-0 bg-gradient-to-t from-[#0B1120] via-[#0B1120]/80 to-[#070C17]/90"></div>

  <div class="relative z-10 w-full max-w-md sport-card rounded-2xl p-7 backdrop-blur-md">
    <span class="text-xs font-bold uppercase tracking-widest text-[#84CC16]">Uso Interno Productora</span>
    <h1 class="font-display text-3xl font-extrabold text-white uppercase mt-1">conquista Gestión</h1>
    <p class="text-xs text-slate-400 mt-1 mb-6">Centro de mando operativo para Omar y el equipo de Conquista Chile.</p>

    <!-- Acceso directo Demo -->
    <form method="post" action="<?= e(base_url('/admin/login')) ?>" class="mb-6 pb-6 border-b border-[#1E293B]">
      <input type="hidden" name="action" value="demo_omar">
      <button type="submit" class="w-full py-3 rounded-xl bg-[#84CC16] hover:bg-lime-400 text-slate-950 font-extrabold text-xs uppercase tracking-wider transition shadow-lg shadow-lime-950/40">
        ⚡ Entrar rápido como Omar (Modo Demo)
      </button>
    </form>

    <form method="post" action="<?= e(base_url('/admin/login')) ?>" class="space-y-4">
      <div>
        <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Correo</label>
        <input type="email" name="email" value="omar@conquistachile.cl" required
               class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
      </div>
      <div>
        <label class="block text-xs font-bold uppercase text-slate-300 mb-1">Contraseña</label>
        <input type="password" name="password" value="conquista2026" required
               class="w-full rounded-lg bg-[#0B1120] border border-[#1E293B] px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#EA580C]">
      </div>
      <button type="submit" class="w-full py-2.5 rounded-lg bg-[#EA580C] hover:bg-[#C2410C] text-white font-bold text-xs uppercase tracking-wider transition">
        Ingresar con Credenciales
      </button>
    </form>
  </div>
</section>
