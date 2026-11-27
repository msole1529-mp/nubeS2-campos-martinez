<?php
/**
 * Servicio de la API — API de Reclamos Vecinales
 * Computación en la Nube — Evaluación Final
 * NO MODIFICAR ESTE ARCHIVO.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, $datos): void
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

function variable(string $nombre): string
{
    $valor = getenv($nombre);
    if ($valor === false || $valor === '') {
        responder(500, ['error' => "Falta la variable de entorno $nombre"]);
    }
    return $valor;
}

function conexion(): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        variable('DB_HOST'),
        variable('DB_PORT'),
        variable('DB_NAME')
    );
    return new PDO($dsn, variable('DB_USER'), variable('DB_PASSWORD'), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT            => 3,
    ]);
}

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$ruta   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

try {
    if ($metodo === 'GET' && $ruta === '/health') {
        conexion()->query('SELECT 1');
        responder(200, ['estado' => 'ok', 'servicio' => 'reclamos']);
    }

    if ($metodo === 'GET' && $ruta === '/api/categorias') {
        $filas = conexion()->query('SELECT id, nombre FROM categorias ORDER BY id')->fetchAll();
        responder(200, $filas);
    }

    if ($metodo === 'GET' && $ruta === '/api/reclamos') {
        $sql = 'SELECT r.id, r.titulo, c.nombre AS categoria, r.estado, r.creado_en
                FROM reclamos r
                JOIN categorias c ON c.id = r.categoria_id
                ORDER BY r.id';
        responder(200, conexion()->query($sql)->fetchAll());
    }

    if ($metodo === 'POST' && $ruta === '/api/reclamos') {
        $cuerpo = json_decode(file_get_contents('php://input') ?: '', true);
        $titulo = trim((string)($cuerpo['titulo'] ?? ''));
        $categoria = (int)($cuerpo['categoria_id'] ?? 0);
        if ($titulo === '' || $categoria <= 0) {
            responder(400, ['error' => 'Se requiere titulo y categoria_id']);
        }
        $db = conexion();
        $st = $db->prepare("INSERT INTO reclamos (titulo, categoria_id, estado) VALUES (?, ?, 'abierto')");
        $st->execute([$titulo, $categoria]);
        responder(201, ['id' => (int)$db->lastInsertId(), 'titulo' => $titulo]);
    }

    responder(404, ['error' => 'Ruta no encontrada']);
} catch (PDOException $e) {
    error_log('[api] Error de base de datos: ' . $e->getMessage());
    responder(503, ['error' => 'Base de datos no disponible', 'detalle' => $e->getMessage()]);
}
