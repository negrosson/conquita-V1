# Plataforma Conquista — Conquista Chile (MVP V1)

Plataforma web deportiva y de gestión interna para la productora **Conquista Chile** (Región de Los Lagos y Patagonia), desarrollada en **PHP 8+**, **MySQL / MariaDB** y **Tailwind CSS**.

## Módulos Principales
* **Portal Público (Corredores & Turistas):**
  * **Eventos 2026–2027:** Filtro por disciplina, fichas técnicas traducidas (`ES`, `DE·CH`, `FR·CH`, `EN`), divisa referencial (`CLP`, `USD`, `EUR`, `ARS`) y estado de ruta.
  * **Resultados Oficiales:** Tabs de circuito, Podio Top 3, telemetría, Gap al líder, ritmo y Ficha Pública del Atleta con animación por disciplina.
  * **Mi Historial (Pasaporte del Corredor):** Acceso por correo + código OTP de 6 dígitos, progreso al Cuadro de Honor (5+ carreras), logros y control de consentimiento legal.
  * **Impacto EDS® & Contacto:** Indicadores ambientales, comercios locales aliados y formulario categorizado.
* **Panel `conquista Gestión` (`/admin`):**
  * **Centro de Mando:** KPIs, comparativa 2025 vs 2026, Cuadro de Honor (Correo/WhatsApp), cumpleaños autorizados y respaldo CSV.
  * **Importador CSV + Revisión Humana:** Carga de planillas Welcu/Cronometraje y detección de duplicados por RUT/Pasaporte o Email.
  * **Atletas & Tiempos, Eventos, Avisos Segmentados (Ley 2026) y Reportes para Auspiciadores.**

## Instalación rápida en Laragon
1. Clonar el proyecto dentro de `C:\laragon\www\conquista` (o enlazarlo con `mklink /J`).
2. Iniciar **Apache** y **MySQL** en Laragon.
3. Importar `database/schema.sql` y luego `database/seed.sql` en MySQL (`127.0.0.1`, usuario `root`, clave vacía).
4. Abrir `http://conquista.test` o `http://localhost/conquista/public/`.
5. Acceso demo admin: `/admin/login` → **"Entrar rápido como Omar (Modo Demo)"**.
