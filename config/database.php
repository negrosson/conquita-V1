<?php
/**
 * Configuración de conexión PDO a MySQL / MariaDB (Laragon por defecto)
 */

declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private const DB_HOST = '127.0.0.1';
    private const DB_PORT = '3306';
    private const DB_NAME = 'plataforma_conquista';
    private const DB_USER = 'root';
    private const DB_PASS = '';

    public static function getConnection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            self::DB_HOST,
            self::DB_PORT,
            self::DB_NAME
        );

        try {
            self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return self::$instance;
        } catch (PDOException $e) {
            http_response_code(500);
            $msg = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
            echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Error de Conexión — Plataforma Conquista</title>
  <style>
    body { background:#0B1120; color:#E2E8F0; font-family:system-ui,sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; padding:24px; }
    .card { background:#0F172A; border:1px solid #1E293B; border-radius:12px; max-width:620px; padding:28px; }
    h1 { color:#EA580C; margin-top:0; font-size:22px; }
    code { background:#1E293B; padding:2px 6px; border-radius:4px; color:#84CC16; }
  </style>
</head>
<body>
  <div class="card">
    <h1>No se pudo conectar a la base de datos</h1>
    <p>Verifica que MySQL/MariaDB esté activo en <strong>Laragon</strong> y que hayas importado <code>database/schema.sql</code> y <code>database/seed.sql</code>.</p>
    <p><strong>Detalle técnico:</strong> <code>{$msg}</code></p>
  </div>
</body>
</html>
HTML;
            exit;
        }
    }
}
