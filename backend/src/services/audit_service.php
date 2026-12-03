<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Bitácora de seguridad de EcoRuta.
 *
 * Registra eventos que no quedan cubiertos por las tablas de negocio
 * (historial_estados y factura_auditoria): inicios de sesión, fallos de
 * autenticación, altas de usuarios, cambios de rol/estado y cambios de
 * contraseña. La escritura nunca debe romper la operación principal.
 */

function auditEnsureTable(PDO $pdo): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    try {
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS auditoria_eventos (
                id_evento BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                evento VARCHAR(60) NOT NULL,
                resultado VARCHAR(20) NOT NULL DEFAULT 'exito',
                id_usuario INT NULL,
                correo VARCHAR(150) NULL,
                id_rol SMALLINT NULL,
                ip VARCHAR(45) NULL,
                user_agent VARCHAR(255) NULL,
                detalle VARCHAR(500) NULL,
                fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id_evento),
                KEY idx_auditoria_evento (evento, fecha),
                KEY idx_auditoria_usuario (id_usuario),
                KEY idx_auditoria_fecha (fecha)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
        $ready = true;
    } catch (Throwable $error) {
        error_log('Auditoría: no se pudo preparar la tabla: ' . $error->getMessage());
        $ready = false;
    }
    return $ready;
}

function auditClientIp(): ?string
{
    $candidates = [];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        foreach (explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']) as $part) {
            $candidates[] = trim($part);
        }
    }
    $candidates[] = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    foreach ($candidates as $ip) {
        if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }
    }
    return null;
}

/**
 * Registra un evento de seguridad. $data admite:
 * id_usuario, correo, id_rol, resultado (exito|fallo), detalle.
 */
function auditEvent(string $evento, array $data = []): void
{
    try {
        $pdo = database();
        if (!auditEnsureTable($pdo)) {
            return;
        }

        $resultado = (string) ($data['resultado'] ?? 'exito');
        if (!in_array($resultado, ['exito', 'fallo'], true)) {
            $resultado = 'exito';
        }
        $userId = isset($data['id_usuario']) && (int) $data['id_usuario'] > 0
            ? (int) $data['id_usuario']
            : null;
        $roleId = isset($data['id_rol']) && (int) $data['id_rol'] > 0
            ? (int) $data['id_rol']
            : null;
        $correo = isset($data['correo']) ? mb_substr(trim((string) $data['correo']), 0, 150) : null;
        $detalle = isset($data['detalle']) ? mb_substr(trim((string) $data['detalle']), 0, 500) : null;
        $agent = isset($_SERVER['HTTP_USER_AGENT']) ? mb_substr((string) $_SERVER['HTTP_USER_AGENT'], 0, 255) : null;

        $stmt = $pdo->prepare(
            'INSERT INTO auditoria_eventos (evento, resultado, id_usuario, correo, id_rol, ip, user_agent, detalle)
             VALUES (:evento, :resultado, :usuario, :correo, :rol, :ip, :agent, :detalle)'
        );
        $stmt->execute([
            'evento' => mb_substr($evento, 0, 60),
            'resultado' => $resultado,
            'usuario' => $userId,
            'correo' => $correo !== '' ? $correo : null,
            'rol' => $roleId,
            'ip' => auditClientIp(),
            'agent' => $agent !== '' ? $agent : null,
            'detalle' => $detalle !== '' ? $detalle : null,
        ]);
    } catch (Throwable $error) {
        // La auditoría es un extra de seguridad: jamás tumba el flujo principal.
        error_log('Auditoría: ' . $error->getMessage());
    }
}

/**
 * Consulta paginada de la bitácora para administradores.
 * Filtros: evento, resultado, id_usuario, correo, desde, hasta, limit.
 */
function listAuditEvents(array $filters): array
{
    $pdo = database();
    if (!auditEnsureTable($pdo)) {
        return ['eventos' => [], 'total' => 0];
    }

    $where = [];
    $params = [];

    if (!empty($filters['evento'])) {
        $where[] = 'evento = :evento';
        $params['evento'] = mb_substr(trim((string) $filters['evento']), 0, 60);
    }
    if (!empty($filters['resultado']) && in_array($filters['resultado'], ['exito', 'fallo'], true)) {
        $where[] = 'resultado = :resultado';
        $params['resultado'] = (string) $filters['resultado'];
    }
    if (!empty($filters['id_usuario']) && (int) $filters['id_usuario'] > 0) {
        $where[] = 'id_usuario = :usuario';
        $params['usuario'] = (int) $filters['id_usuario'];
    }
    if (!empty($filters['correo'])) {
        $where[] = 'correo LIKE :correo';
        $params['correo'] = '%' . trim((string) $filters['correo']) . '%';
    }
    foreach (['desde', 'hasta'] as $key) {
        if (!empty($filters[$key])) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $filters[$key])) {
                sendJson(['message' => "Filtro \"$key\" inválido: usá formato AAAA-MM-DD"], 422);
            }
        }
    }
    if (!empty($filters['desde'])) {
        $where[] = 'fecha >= :desde';
        $params['desde'] = $filters['desde'] . ' 00:00:00';
    }
    if (!empty($filters['hasta'])) {
        $where[] = 'fecha <= :hasta';
        $params['hasta'] = $filters['hasta'] . ' 23:59:59';
    }

    $limit = max(1, min(500, (int) ($filters['limit'] ?? 100)));
    $sql = 'SELECT id_evento, evento, resultado, id_usuario, correo, id_rol, ip, user_agent, detalle, fecha
            FROM auditoria_eventos';
    $countSql = 'SELECT COUNT(*) FROM auditoria_eventos';
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
        $countSql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= " ORDER BY id_evento DESC LIMIT $limit";

    $st = $pdo->prepare($sql);
    $st->execute($params);
    $count = $pdo->prepare($countSql);
    $count->execute($params);

    return [
        'eventos' => $st->fetchAll(PDO::FETCH_ASSOC),
        'total' => (int) $count->fetchColumn(),
    ];
}
