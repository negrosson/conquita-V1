<?php
/**
 * Front Controller / Router principal — Plataforma Conquista
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Helpers/app.php';
require_once __DIR__ . '/../app/Services/OtpAuthService.php';
require_once __DIR__ . '/../app/Services/CsvImportService.php';
require_once __DIR__ . '/../app/Services/ReportesService.php';
require_once __DIR__ . '/../app/Controllers/Publico/PortalController.php';
require_once __DIR__ . '/../app/Controllers/Admin/AdminController.php';

$db = Database::getConnection();
$otpService = new OtpAuthService($db);
$csvService = new CsvImportService($db);
$reportesService = new ReportesService($db);

$portal = new PortalController($db, $otpService);
$admin  = new AdminController($db, $csvService, $reportesService);

// Resolver ruta limpia (soporta /ruta y subcarpetas en Laragon)
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$basePath = rtrim($basePath, '/');

if ($basePath !== '' && str_starts_with($requestUri, $basePath)) {
    $route = substr($requestUri, strlen($basePath));
} else {
    $route = $requestUri;
}

if (isset($_GET['r'])) {
    $route = '/' . ltrim((string) $_GET['r'], '/');
}

$route = '/' . trim((string) $route, '/');
if ($route === '/index.php') {
    $route = '/';
}

switch ($route) {
    case '/':
    case '/eventos':
        $portal->eventos();
        break;
    case '/preferencias':
        $portal->setPreferencias();
        break;
    case '/resultados':
        $portal->resultados();
        break;
    case '/atleta':
        $portal->atleta();
        break;
    case '/historial':
        $portal->historial();
        break;
    case '/sostenibilidad':
        $portal->sostenibilidad();
        break;
    case '/contacto':
        $portal->contacto();
        break;

    // Panel Administrador (conquista Gestión)
    case '/admin/login':
        $admin->login();
        break;
    case '/admin/logout':
        $admin->logout();
        break;
    case '/admin':
        $admin->dashboard();
        break;
    case '/admin/eventos':
        $admin->eventos();
        break;
    case '/admin/importar':
        $admin->importar();
        break;
    case '/admin/corredores':
        $admin->corredores();
        break;
    case '/admin/avisos':
        $admin->avisos();
        break;
    case '/admin/reportes':
        $admin->reportes();
        break;

    default:
        http_response_code(404);
        render_view('publico/404', ['title' => '404 — Ruta no encontrada', 'activeNav' => '']);
        break;
}
