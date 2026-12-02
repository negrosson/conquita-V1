<?php
/**
 * Helpers globales, i18n (ES, DE·CH, FR·CH, EN) y conversión de divisas
 */

declare(strict_types=1);

function base_url(string $path = ''): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $dir = str_replace('\\', '/', dirname($scriptName));
    $dir = rtrim($dir, '/');
    if ($dir === '') {
        $dir = '';
    }
    $path = '/' . ltrim($path, '/');
    if ($path === '/') {
        return $dir === '' ? '/' : $dir . '/';
    }
    return $dir . $path;
}

function redirect_to(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function current_lang(): string
{
    $allowed = ['es', 'de_ch', 'fr_ch', 'en'];
    $lang = $_SESSION['lang'] ?? 'es';
    return in_array($lang, $allowed, true) ? $lang : 'es';
}

function current_currency(): string
{
    $allowed = ['CLP', 'USD', 'EUR', 'ARS'];
    $cur = $_SESSION['currency'] ?? 'CLP';
    return in_array($cur, $allowed, true) ? $cur : 'CLP';
}

function format_currency(int $clp, ?string $currency = null): string
{
    $cur = $currency ?? current_currency();
    return match ($cur) {
        'USD' => 'US$ ' . number_format($clp / 950, 0, ',', '.'),
        'EUR' => '€ ' . number_format($clp / 1030, 0, ',', '.'),
        'ARS' => 'ARS $ ' . number_format($clp * 1.05, 0, ',', '.'),
        default => '$' . number_format($clp, 0, ',', '.') . ' CLP',
    };
}

function lang_label(string $lang): string
{
    return match ($lang) {
        'de_ch' => 'DE·CH',
        'fr_ch' => 'FR·CH',
        'en'    => 'EN',
        default => 'ES',
    };
}

function t(string $key, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();

    static $dict = [
        'nav_events' => [
            'es' => 'Eventos', 'en' => 'Events', 'de_ch' => 'Wettkämpfe', 'fr_ch' => 'Épreuves'
        ],
        'nav_results' => [
            'es' => 'Resultados', 'en' => 'Results', 'de_ch' => 'Resultate', 'fr_ch' => 'Résultats'
        ],
        'nav_passport' => [
            'es' => 'Mi Historial', 'en' => 'My Passport', 'de_ch' => 'Mein Pass', 'fr_ch' => 'Mon Passeport'
        ],
        'nav_eds' => [
            'es' => 'Impacto EDS®', 'en' => 'EDS® Impact', 'de_ch' => 'EDS® Nachhaltigkeit', 'fr_ch' => 'Impact EDS®'
        ],
        'nav_contact' => [
            'es' => 'Contacto', 'en' => 'Contact', 'de_ch' => 'Kontakt', 'fr_ch' => 'Contact'
        ],
        'nav_admin' => [
            'es' => 'conquista Gestión', 'en' => 'conquista Admin', 'de_ch' => 'conquista Verwaltung', 'fr_ch' => 'conquista Gestion'
        ],
        'hero_badge' => [
            'es' => 'TEMPORADA 2026–2027 · REGIÓN DE LOS LAGOS & PATAGONIA',
            'en' => '2026–2027 SEASON · LOS LAGOS & PATAGONIA',
            'de_ch' => 'SAISON 2026–2027 · LOS LAGOS & PATAGONIEN',
            'fr_ch' => 'SAISON 2026–2027 · LOS LAGOS & PATAGONIE',
        ],
        'hero_title' => [
            'es' => 'DESAFÍA TUS LÍMITES EN EL SUR DE CHILE.',
            'en' => 'CHALLENGE YOUR LIMITS IN SOUTHERN CHILE.',
            'de_ch' => 'FORDERE DEINE GRENZEN IN SÜDCHILE HERAUS.',
            'fr_ch' => 'DÉFIEZ VOS LIMITES DANS LE SUD DU CHILI.',
        ],
        'hero_sub' => [
            'es' => 'Experiencias deportivas outdoor sostenibles en Volcán Osorno, Antillanca y Lago Rupanco. Tu libreta digital de carreras, fichas técnicas y comunidad.',
            'en' => 'Sustainable outdoor endurance races across Osorno Volcano, Antillanca and Lake Rupanco. Official race passport, technical briefs and local community.',
            'de_ch' => 'Nachhaltige Outdoor-Ausdauerrennen am Vulkan Osorno, Antillanca und Lago Rupanco. Offizieller Rennpass, technische Briefings und lokale Gemeinschaft.',
            'fr_ch' => 'Courses outdoor durables autour du volcan Osorno, Antillanca et lac Rupanco. Passeport coureur officiel, fiches techniques et communauté locale.',
        ],
        'filter_all' => [
            'es' => 'Todos', 'en' => 'All', 'de_ch' => 'Alle', 'fr_ch' => 'Tous'
        ],
        'elevation' => [
            'es' => 'Altimetría', 'en' => 'Elevation Gain', 'de_ch' => 'Höhenmeter', 'fr_ch' => 'Dénivelé'
        ],
        'distance' => [
            'es' => 'Distancia', 'en' => 'Distance', 'de_ch' => 'Distanz', 'fr_ch' => 'Distance'
        ],
        'difficulty' => [
            'es' => 'Dificultad', 'en' => 'Difficulty', 'de_ch' => 'Schwierigkeit', 'fr_ch' => 'Difficulté'
        ],
        'meeting_point' => [
            'es' => 'Punto de Encuentro', 'en' => 'Meeting Point', 'de_ch' => 'Treffpunkt', 'fr_ch' => 'Point de Rendez-vous'
        ],
        'mandatory_gear' => [
            'es' => 'Equipamiento Obligatorio', 'en' => 'Mandatory Gear', 'de_ch' => 'Pflichtausrüstung', 'fr_ch' => 'Équipement Obligatoire'
        ],
        'guide_itinerary' => [
            'es' => 'Itinerario y Guía Local', 'en' => 'Schedule & Local Guide', 'de_ch' => 'Zeitplan & Lokaler Guide', 'fr_ch' => 'Itinéraire & Guide Local'
        ],
        'entry_fee' => [
            'es' => 'Inscripción Referencial', 'en' => 'Reference Entry Fee', 'de_ch' => 'Richtpreis Startgeld', 'fr_ch' => 'Tarif Indicatif'
        ],
        'spots_left' => [
            'es' => 'Cupos disponibles', 'en' => 'Spots available', 'de_ch' => 'Freie Startplätze', 'fr_ch' => 'Places disponibles'
        ],
        'weather_status' => [
            'es' => 'Estado de Ruta', 'en' => 'Route Status', 'de_ch' => 'Streckenstatus', 'fr_ch' => 'État du Parcours'
        ],
        'route_ok' => [
            'es' => 'Ruta Confirmada', 'en' => 'Confirmed', 'de_ch' => 'Bestätigt', 'fr_ch' => 'Confirmé'
        ],
        'route_warn' => [
            'es' => 'Precaución', 'en' => 'Caution', 'de_ch' => 'Vorsicht', 'fr_ch' => 'Prudence'
        ],
        'route_alert' => [
            'es' => 'Cambio de Ruta', 'en' => 'Route Change', 'de_ch' => 'Routenänderung', 'fr_ch' => 'Changement'
        ],
        'view_tech_details' => [
            'es' => 'Equipamiento obligatorio e itinerario',
            'en' => 'Mandatory gear & race schedule',
            'de_ch' => 'Pflichtausrüstung & Zeitplan',
            'fr_ch' => 'Équipement obligatoire & programme',
        ],
        'registered_short' => [
            'es' => 'inscritos', 'en' => 'registered', 'de_ch' => 'angemeldet', 'fr_ch' => 'inscrits'
        ],
        'results_title' => [
            'es' => 'RESULTADOS OFICIALES', 'en' => 'OFFICIAL RESULTS', 'de_ch' => 'OFFIZIELLE RESULTATE', 'fr_ch' => 'RÉSULTATS OFFICIELS'
        ],
        'passport_title' => [
            'es' => 'PASAPORTE DEL CORREDOR', 'en' => 'ATHLETE PASSPORT', 'de_ch' => 'ATHLETEN-PASS', 'fr_ch' => 'PASSEPORT COUREUR'
        ],
        'eds_title' => [
            'es' => 'SOSTENIBILIDAD & IMPACTO EDS®', 'en' => 'SUSTAINABILITY & EDS® IMPACT', 'de_ch' => 'NACHHALTIGKEIT & EDS® IMPACT', 'fr_ch' => 'DURABILITÉ & IMPACT EDS®'
        ],
        'contact_title' => [
            'es' => 'CONTACTO Y COORDINACIÓN', 'en' => 'CONTACT & COORDINATION', 'de_ch' => 'KONTAKT & KOORDINATION', 'fr_ch' => 'CONTACT & COORDINATION'
        ],
        'top_next_event' => [
            'es' => 'PRÓXIMO EVENTO:', 'en' => 'NEXT EVENT:', 'de_ch' => 'NÄCHSTER EVENT:', 'fr_ch' => 'PROCHAIN ÉVÉNEMENT :'
        ],
        'top_next_event_detail' => [
            'es' => 'CVO 2027 · 23 Y 24 DE ENERO · VOLCÁN OSORNO',
            'en' => 'CVO 2027 · JAN 23–24 · OSORNO VOLCANO',
            'de_ch' => 'CVO 2027 · 23.–24. JANUAR · VULKAN OSORNO',
            'fr_ch' => 'CVO 2027 · 23–24 JANVIER · VOLCAN OSORNO',
        ],
        'btn_view_calendar' => [
            'es' => 'Ver Calendario 2026–2027', 'en' => 'View 2026–2027 Calendar', 'de_ch' => 'Kalender 2026–2027 ansehen', 'fr_ch' => 'Voir le Calendrier 2026–2027'
        ],
        'stat_events_year' => [
            'es' => 'Eventos al año', 'en' => 'Events per year', 'de_ch' => 'Events pro Jahr', 'fr_ch' => 'Événements par an'
        ],
        'stat_disciplines' => [
            'es' => 'Disciplinas Outdoor', 'en' => 'Outdoor Disciplines', 'de_ch' => 'Outdoor-Disziplinen', 'fr_ch' => 'Disciplines Outdoor'
        ],
        'stat_years' => [
            'es' => 'Años en Los Lagos', 'en' => 'Years in Los Lagos', 'de_ch' => 'Jahre in Los Lagos', 'fr_ch' => 'Ans à Los Lagos'
        ],
        'stat_eds' => [
            'es' => 'Impacto EDS® Local', 'en' => 'Local EDS® Impact', 'de_ch' => 'Lokaler EDS® Impact', 'fr_ch' => 'Impact Local EDS®'
        ],
        'calendar_title' => [
            'es' => 'Calendario Oficial 2026–2027', 'en' => 'Official 2026–2027 Calendar', 'de_ch' => 'Offizieller Kalender 2026–2027', 'fr_ch' => 'Calendrier Officiel 2026–2027'
        ],
        'calendar_sub' => [
            'es' => 'Fichas técnicas traducidas', 'en' => 'Translated technical briefs', 'de_ch' => 'Übersetzte technische Briefings', 'fr_ch' => 'Fiches techniques traduites'
        ],
        'ref_currency' => [
            'es' => 'Valores referenciales en', 'en' => 'Reference fees in', 'de_ch' => 'Richtpreise in', 'fr_ch' => 'Tarifs indicatifs en'
        ],
        'btn_inquire' => [
            'es' => 'Ver Ficha / Consultar', 'en' => 'Details / Inquire', 'de_ch' => 'Details / Anfrage', 'fr_ch' => 'Détails / Contact'
        ],
        'results_badge' => [
            'es' => 'Archivo Histórico Oficial', 'en' => 'Official Historical Archive', 'de_ch' => 'Offizielles Rennarchiv', 'fr_ch' => 'Archives Historiques Officielles'
        ],
        'results_sub' => [
            'es' => 'Consulta tiempos oficiales, dorsales, categorías y haz clic en cualquier atleta para ver su trayectoria completa.',
            'en' => 'Check official times, bib numbers, categories and click any athlete to view their full race history.',
            'de_ch' => 'Offizielle Zeiten, Startnummern, Kategorien prüfen und auf einen Athleten klicken für seine komplette Historie.',
            'fr_ch' => 'Consultez les temps officiels, dossards, catégories et cliquez sur un athlète pour voir son palmarès complet.',
        ],
        'search_placeholder' => [
            'es' => 'Nombre, dorsal (ej. CVO-104) o categoría...',
            'en' => 'Name, bib (e.g. CVO-104) or category...',
            'de_ch' => 'Name, Startnummer (z.B. CVO-104) oder Kategorie...',
            'fr_ch' => 'Nom, dossard (ex. CVO-104) ou catégorie...',
        ],
        'btn_search' => [
            'es' => 'Buscar', 'en' => 'Search', 'de_ch' => 'Suchen', 'fr_ch' => 'Rechercher'
        ],
        'th_bib' => [
            'es' => 'Dorsal', 'en' => 'Bib', 'de_ch' => 'Startnr.', 'fr_ch' => 'Dossard'
        ],
        'th_athlete_click' => [
            'es' => 'Atleta (clic para ver ficha)', 'en' => 'Athlete (click for profile)', 'de_ch' => 'Athlet (Klick für Profil)', 'fr_ch' => 'Athlète (cliquer pour profil)'
        ],
        'th_event' => [
            'es' => 'Evento / Disciplina', 'en' => 'Event / Discipline', 'de_ch' => 'Event / Disziplin', 'fr_ch' => 'Épreuve / Discipline'
        ],
        'th_category' => [
            'es' => 'Categoría', 'en' => 'Category', 'de_ch' => 'Kategorie', 'fr_ch' => 'Catégorie'
        ],
        'th_time' => [
            'es' => 'Tiempo Oficial', 'en' => 'Official Time', 'de_ch' => 'Offizielle Zeit', 'fr_ch' => 'Temps Officiel'
        ],
        'th_pos' => [
            'es' => 'Pos. Gral', 'en' => 'Overall', 'de_ch' => 'Gesamt', 'fr_ch' => 'Classement'
        ],
        'th_status' => [
            'es' => 'Estado', 'en' => 'Status', 'de_ch' => 'Status', 'fr_ch' => 'Statut'
        ],
        'view_profile' => [
            'es' => 'Ver ficha →', 'en' => 'View profile →', 'de_ch' => 'Profil ansehen →', 'fr_ch' => 'Voir profil →'
        ],
        'back_results' => [
            'es' => '← Volver a Resultados Oficiales', 'en' => '← Back to Official Results', 'de_ch' => '← Zurück zu den Resultaten', 'fr_ch' => '← Retour aux Résultats'
        ],
        'passport_sub' => [
            'es' => 'Consulta tu historial oficial de carreras, insignia de Cuadro de Honor y gestiona tu consentimiento de avisos.',
            'en' => 'Access your official race history, Hall of Honor badge and manage your notification consent.',
            'de_ch' => 'Sieh deine offizielle Rennhistorie, Ehrenabzeichen und verwalte deine Benachrichtigungs-Einwilligung.',
            'fr_ch' => 'Consultez votre historique officiel, votre badge Tableau d\'Honneur et gérez votre consentement.',
        ],
        'otp_title' => [
            'es' => 'Acceso Verificado por Correo (OTP)', 'en' => 'Verified Email Access (OTP)', 'de_ch' => 'Verifizierter E-Mail-Zugang (OTP)', 'fr_ch' => 'Accès Vérifié par E-mail (OTP)'
        ],
        'otp_send' => [
            'es' => 'Enviar OTP', 'en' => 'Send OTP', 'de_ch' => 'OTP senden', 'fr_ch' => 'Envoyer OTP'
        ],
        'otp_verify' => [
            'es' => 'Verificar Acceso', 'en' => 'Verify Access', 'de_ch' => 'Zugang bestätigen', 'fr_ch' => 'Vérifier Accès'
        ],
        'eds_sub' => [
            'es' => 'Cada carrera de Conquista Chile une deporte outdoor, conservación de ecosistemas y economía local en la Región de Los Lagos: cero plástico de un solo uso, avisos 100% digitales y red directa de pymes sureñas.',
            'en' => 'Every Conquista Chile race connects outdoor sport, ecosystem conservation and local economy in Los Lagos: zero single-use plastics, 100% digital notices and local SME network.',
            'de_ch' => 'Jedes Rennen von Conquista Chile verbindet Outdoorsport, Naturschutz und lokale Wirtschaft in Los Lagos: kein Einwegplastik, 100% digitale Infos und lokale KMU.',
            'fr_ch' => 'Chaque course Conquista Chile allie sport outdoor, préservation des écosystèmes et économie locale : zéro plastique à usage unique, avis 100% numériques et PME locales.',
        ],
        'eds_dim_env' => [
            'es' => 'Dimensión Ambiental', 'en' => 'Environmental Dimension', 'de_ch' => 'Ökologische Dimension', 'fr_ch' => 'Dimension Environnementale'
        ],
        'eds_dim_eco' => [
            'es' => 'Dimensión Económica', 'en' => 'Economic Dimension', 'de_ch' => 'Ökonomische Dimension', 'fr_ch' => 'Dimension Économique'
        ],
        'eds_dim_soc' => [
            'es' => 'Dimensión Social', 'en' => 'Social Dimension', 'de_ch' => 'Soziale Dimension', 'fr_ch' => 'Dimension Sociale'
        ],
        'eds_how' => [
            'es' => 'Cómo funciona el Impacto EDS®', 'en' => 'How EDS® Impact Works', 'de_ch' => 'Wie EDS® Impact funktioniert', 'fr_ch' => 'Comment fonctionne l\'Impact EDS®'
        ],
        'eds_local_biz' => [
            'es' => 'Comercios Locales Aliados', 'en' => 'Partner Local Businesses', 'de_ch' => 'Lokale Partnerbetriebe', 'fr_ch' => 'Commerces Locaux Partenaires'
        ],
        'contact_badge' => [
            'es' => 'Canal Oficial Conquista Chile', 'en' => 'Official Conquista Chile Channel', 'de_ch' => 'Offizieller Kanal Conquista Chile', 'fr_ch' => 'Canal Officiel Conquista Chile'
        ],
        'contact_sub' => [
            'es' => 'Tu mensaje queda registrado directamente en la bandeja del equipo de Omar en Osorno.',
            'en' => 'Your message is logged directly in Omar’s operations inbox in Osorno.',
            'de_ch' => 'Deine Nachricht geht direkt im Posteingang von Omars Team in Osorno ein.',
            'fr_ch' => 'Votre message est enregistré directement dans la boîte de l’équipe d’Omar à Osorno.',
        ],
        'contact_name' => [
            'es' => 'Nombre completo', 'en' => 'Full name', 'de_ch' => 'Vollständiger Name', 'fr_ch' => 'Nom complet'
        ],
        'contact_email' => [
            'es' => 'Correo electrónico', 'en' => 'Email address', 'de_ch' => 'E-Mail-Adresse', 'fr_ch' => 'Adresse e-mail'
        ],
        'contact_category' => [
            'es' => 'Categoría de consulta', 'en' => 'Inquiry category', 'de_ch' => 'Anfrage-Kategorie', 'fr_ch' => 'Catégorie de demande'
        ],
        'contact_cat_bib' => [
            'es' => 'Dudas de dorsal / inscripción', 'en' => 'Bib / registration inquiry', 'de_ch' => 'Startnummer / Anmeldung', 'fr_ch' => 'Dossard / inscription'
        ],
        'contact_cat_tourist' => [
            'es' => 'Logística turista internacional', 'en' => 'International athlete logistics', 'de_ch' => 'Logistik für internationale Athleten', 'fr_ch' => 'Logistique athlète international'
        ],
        'contact_cat_local' => [
            'es' => 'Comercio local aliado (EDS®)', 'en' => 'Local partner business (EDS®)', 'de_ch' => 'Lokaler Partnerbetrieb (EDS®)', 'fr_ch' => 'Commerce local partenaire (EDS®)'
        ],
        'contact_cat_sponsor' => [
            'es' => 'Auspicios y marcas', 'en' => 'Sponsorships & brands', 'de_ch' => 'Sponsoring & Marken', 'fr_ch' => 'Parrainages & marques'
        ],
        'contact_country' => [
            'es' => 'País de origen', 'en' => 'Country of origin', 'de_ch' => 'Herkunftsland', 'fr_ch' => 'Pays d\'origine'
        ],
        'contact_msg' => [
            'es' => 'Mensaje', 'en' => 'Message', 'de_ch' => 'Nachricht', 'fr_ch' => 'Message'
        ],
        'contact_msg_ph' => [
            'es' => 'Cuéntanos cómo podemos ayudarte...', 'en' => 'Tell us how we can help you...', 'de_ch' => 'Erzähl uns, wie wir dir helfen können...', 'fr_ch' => 'Dites-nous comment nous pouvons vous aider...'
        ],
        'contact_btn' => [
            'es' => 'Enviar Mensaje a Conquista Chile', 'en' => 'Send Message to Conquista Chile', 'de_ch' => 'Nachricht an Conquista Chile senden', 'fr_ch' => 'Envoyer le message à Conquista Chile'
        ],
    ];

    return $dict[$key][$lang] ?? $dict[$key]['es'] ?? $key;
}

function render_view(string $viewPath, array $data = [], string $layout = 'layouts/main'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../Views/' . $viewPath . '.php';
    $layoutFile = __DIR__ . '/../Views/' . $layout . '.php';

    if (!file_exists($viewFile)) {
        http_response_code(404);
        echo 'Vista no encontrada: ' . e($viewPath);
        exit;
    }

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    require $layoutFile;
}

function discipline_bg(string $slug): string
{
    return match ($slug) {
        'mtb-cvo'         => base_url('/assets/img/disc-mtb.jpg'),
        'naf-aguas-frias',
        'swimrun'         => base_url('/assets/img/disc-swim.jpg'),
        default           => base_url('/assets/img/hero-volcan.jpg'),
    };
}

function country_flag(string $pais): string
{
    $p = strtolower(trim($pais));
    return match ($p) {
        'chile'     => '🇨🇱',
        'argentina' => '🇦🇷',
        'alemania', 'germany' => '🇩🇪',
        'suiza', 'switzerland' => '🇨🇭',
        default     => '🌍',
    };
}

function time_to_seconds(?string $time): ?int
{
    if (!$time || !preg_match('/^(\d+):(\d{2}):(\d{2})$/', trim($time), $m)) {
        return null;
    }
    return ((int) $m[1] * 3600) + ((int) $m[2] * 60) + (int) $m[3];
}

function format_gap(int $diffSeconds): string
{
    if ($diffSeconds <= 0) {
        return 'LÍDER';
    }
    $h = intdiv($diffSeconds, 3600);
    $m = intdiv($diffSeconds % 3600, 60);
    $s = $diffSeconds % 60;
    return sprintf('+%02d:%02d:%02d', $h, $m, $s);
}

function calc_pace(float $km, ?int $seconds, string $discSlug): string
{
    if ($km <= 0 || !$seconds || $seconds <= 0) {
        return '—';
    }
    if ($discSlug === 'mtb-cvo') {
        $kmh = $km / ($seconds / 3600);
        return number_format($kmh, 1, '.', '') . ' km/h';
    }
    $minPerKm = ($seconds / 60) / $km;
    $mins = (int) floor($minPerKm);
    $secs = (int) round(($minPerKm - $mins) * 60);
    if ($secs === 60) {
        $mins++;
        $secs = 0;
    }
    return sprintf('%d:%02d /km', $mins, $secs);
}

function discipline_plate_class(string $slug): string
{
    return match ($slug) {
        'mtb-cvo'          => 'bg-[#0B1120] border-[#1E293B] border-l-2 border-l-[#EA580C] text-slate-100',
        'antillanca-trail' => 'bg-[#0B1120] border-[#1E293B] border-l-2 border-l-[#84CC16] text-slate-100',
        'naf-aguas-frias'  => 'bg-[#0B1120] border-[#1E293B] border-l-2 border-l-sky-400 text-slate-100',
        'swimrun'          => 'bg-[#0B1120] border-[#1E293B] border-l-2 border-l-emerald-400 text-slate-100',
        default            => 'bg-[#0B1120] border-[#1E293B] text-slate-200',
    };
}

function country_code(string $pais): string
{
    $p = strtolower(trim($pais));
    return match ($p) {
        'chile'                => 'CL',
        'argentina'            => 'AR',
        'alemania', 'germany'  => 'DE',
        'suiza', 'switzerland' => 'CH',
        default                => 'INT',
    };
}


