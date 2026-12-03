<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/account_service.php';
require_once __DIR__ . '/audit_service.php';

/**
 * Gestión del equipo (solo rol 3): listar usuarios, activar/desactivar cuentas,
 * cambiar roles y crear usuarios. Los repartidores que figuran en el listado
 * se cruzan con su actividad del día para que el administrador elija bien.
 */

function requireAdministrator(object $claims): void
{
    if ((int) ($claims->rol ?? 0) !== 3) {
        sendJson(['message' => 'Solo los administradores pueden gestionar usuarios'], 403);
    }
}

function listUsers(): array
{
    return database()->query(
        'SELECT u.id_usuario, u.id_rol, r.nombre AS rol, u.correo, u.documento_identidad,
                u.nombre_completo, u.telefono, u.activo, u.debe_cambiar_contraseña,
                u.fecha_ultimo_acceso
         FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol
         ORDER BY u.nombre_completo'
    )->fetchAll();
}

function setUserStatus(object $claims, int $userId, array $body): array
{
    if (!array_key_exists('activo', $body) && !array_key_exists('id_rol', $body)) {
        sendJson(['message' => 'No hay cambios para aplicar'], 422);
    }
    if (isset($body['activo']) && !is_bool($body['activo']) && !in_array((string) $body['activo'], ['0', '1', 'true', 'false'], true)) {
        sendJson(['message' => 'El campo activo debe ser un booleano'], 422);
    }

    $pdo = database();
    $target = $pdo->prepare('SELECT id_rol, correo, activo, nombre_completo FROM usuarios WHERE id_usuario = :id LIMIT 1');
    $target->execute(['id' => $userId]);
    $before = $target->fetch();
    if (!$before) {
        sendJson(['message' => 'Usuario no encontrado'], 404);
    }

    $actorId = (int) ($claims->sub ?? 0);
    $actorRole = (int) ($claims->rol ?? 0);

    if (isset($body['id_rol'])) {
        $role = (int) $body['id_rol'];
        $roles = $pdo->prepare('SELECT id_rol FROM roles WHERE id_rol = :role LIMIT 1');
        $roles->execute(['role' => $role]);
        if (!$roles->fetch()) {
            sendJson(['message' => 'El rol seleccionado no existe'], 422);
        }
        $pdo->prepare('UPDATE usuarios SET id_rol = :role WHERE id_usuario = :id')
            ->execute(['role' => $role, 'id' => $userId]);
        if ((int) $before['id_rol'] !== $role) {
            auditEvent('rol_usuario_cambiado', [
                'id_usuario' => $actorId,
                'id_rol' => $actorRole,
                'detalle' => "Usuario #{$userId} ({$before['correo']}): rol {$before['id_rol']} -> {$role}",
            ]);
        }
    }

    if (isset($body['activo'])) {
        $active = in_array((string) $body['activo'], ['1', 'true'], true) || $body['activo'] === true;
        $pdo->prepare('UPDATE usuarios SET activo = :active WHERE id_usuario = :id')
            ->execute(['active' => $active ? 1 : 0, 'id' => $userId]);
        if ((bool) $before['activo'] !== $active) {
            auditEvent('estado_usuario_cambiado', [
                'id_usuario' => $actorId,
                'id_rol' => $actorRole,
                'detalle' => "Usuario #{$userId} ({$before['correo']}): " . ($active ? 'activado' : 'desactivado'),
            ]);
        }
    }

    return [
        'message' => '¡Usuario actualizado!',
        'user' => listUserById($userId),
    ];
}

function listUserById(int $userId): array
{
    $statement = database()->prepare(
        'SELECT u.id_usuario, u.id_rol, r.nombre AS rol, u.correo, u.documento_identidad,
                u.nombre_completo, u.telefono, u.activo, u.debe_cambiar_contraseña,
                u.fecha_ultimo_acceso
         FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol
         WHERE u.id_usuario = :id LIMIT 1'
    );
    $statement->execute(['id' => $userId]);
    $row = $statement->fetch();
    if (!$row) {
        sendJson(['message' => 'Usuario no encontrado'], 404);
    }
    return $row;
}

function listRepartidores(): array
{
    $statement = database()->query(
        'SELECT r.id_repartidor, u.id_usuario, u.nombre_completo, u.correo, u.telefono,
                r.tipo_vehiculo, r.matricula, r.disponible,
                (SELECT COUNT(*) FROM pedidos p
                  WHERE p.id_repartidor = r.id_repartidor
                    AND p.id_estado IN (2, 3)) AS entregas_en_curso,
                (SELECT COUNT(*) FROM pedidos p
                  WHERE p.id_repartidor = r.id_repartidor
                    AND p.id_estado = 4
                    AND DATE(p.fecha_entrega) = CURDATE()) AS entregas_hoy
         FROM repartidores r
         JOIN usuarios u ON u.id_usuario = r.id_usuario
         ORDER BY r.disponible DESC, u.nombre_completo'
    );

    return array_map(
        static fn (array $row): array => [
            'id_repartidor' => (int) $row['id_repartidor'],
            'id_usuario' => (int) $row['id_usuario'],
            'nombre_completo' => $row['nombre_completo'],
            'correo' => $row['correo'],
            'telefono' => $row['telefono'],
            'tipo_vehiculo' => $row['tipo_vehiculo'],
            'matricula' => $row['matricula'],
            'disponible' => (bool) $row['disponible'],
            'entregas_en_curso' => (int) $row['entregas_en_curso'],
            'entregas_hoy' => (int) $row['entregas_hoy'],
        ],
        $statement->fetchAll()
    );
}

function createUserByAdministrator(object $claims, array $body): array
{
    requireFields($body, ['nombre_completo', 'documento_identidad', 'correo', 'contraseña', 'id_rol']);

    $name = trim((string) $body['nombre_completo']);
    $document = trim((string) $body['documento_identidad']);
    $email = strtolower(trim((string) $body['correo']));
    $password = (string) $body['contraseña'];
    $role = (int) $body['id_rol'];

    if (strlen($name) < 3 || strlen($document) < 5 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(['message' => 'Revisá los datos del usuario: el nombre, el documento y el correo deben ser válidos'], 422);
    }
    validatePasswordPolicy($password, [
        'correo' => $email,
        'nombre_completo' => $name,
        'documento_identidad' => $document,
    ]);

    $roles = database()->prepare('SELECT id_rol FROM roles WHERE id_rol = :role LIMIT 1');
    $roles->execute(['role' => $role]);
    if (!$roles->fetch()) {
        sendJson(['message' => 'El rol seleccionado no existe'], 422);
    }

    $pdo = database();
    $pdo->beginTransaction();
    try {
        $statement = $pdo->prepare(
            'INSERT INTO usuarios (id_rol, correo, contraseña_hash, documento_identidad, nombre_completo, telefono, activo, debe_cambiar_contraseña)
             VALUES (:role, :email, :password, :document, :name, :phone, TRUE, TRUE)'
        );
        $statement->execute([
            'role' => $role,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'document' => $document,
            'name' => $name,
            'phone' => trim((string) ($body['telefono'] ?? '')) ?: null,
        ]);
        $newUserId = (int) $pdo->lastInsertId();

        // Igual que el auto-registro: cada rol recibe su perfil operativo para
        // que pueda empezar a trabajar sin quedar bloqueado por el control de
        // pertenencia (comercio del pedido / repartidor asignado).
        if ($role === 1) {
            $pdo->prepare(
                'INSERT INTO comercios (id_usuario, razon_social, ruc, direccion_origen, ciudad, tarifa_base)
                 VALUES (:user, :name, :document, :address, :city, :fee)'
            )->execute([
                'user' => $newUserId,
                'name' => $name,
                'document' => $document,
                'address' => 'Dirección por configurar',
                'city' => 'Concepción',
                'fee' => 12000,
            ]);
        } elseif ($role === 2) {
            $vehicle = trim((string) ($body['tipo_vehiculo'] ?? ''));
            if (!in_array($vehicle, ['Bicicleta', 'Vehículo Eléctrico'], true)) {
                $vehicle = 'Bicicleta';
            }
            $pdo->prepare(
                'INSERT INTO repartidores (id_usuario, tipo_vehiculo, matricula, disponible)
                 VALUES (:user, :vehicle, :matricula, 1)'
            )->execute([
                'user' => $newUserId,
                'vehicle' => $vehicle,
                'matricula' => trim((string) ($body['matricula'] ?? '')) ?: null,
            ]);
        }
        $pdo->commit();
    } catch (PDOException $error) {
        $pdo->rollBack();
        if ($error->getCode() === '23000') {
            sendJson(['message' => 'Ya existe un usuario con ese correo o documento'], 409);
        }
        throw $error;
    }

    auditEvent('usuario_creado', [
        'id_usuario' => (int) ($claims->sub ?? 0),
        'id_rol' => (int) ($claims->rol ?? 0),
        'detalle' => "Administrador creó al usuario #{$newUserId} ({$email}) con rol {$role}",
    ]);

    return authenticatedUser($newUserId);
}