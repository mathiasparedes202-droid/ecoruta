<?php

declare(strict_types=1);

require_once __DIR__ . '/../middleware/request.php';
require_once __DIR__ . '/../services/orders_service.php';

function getOrders(object $claims): never
{
    $repartidorId = isset($_GET['repartidor_id']) && ctype_digit((string) $_GET['repartidor_id'])
        ? (int) $_GET['repartidor_id']
        : null;
    sendJson(listOrders($claims, $repartidorId));
}

function getOrdersByCommerce(object $claims, int $commerceId): never
{
    $role = (int) ($claims->rol ?? 0);
    if ($role === 1) {
        if ($commerceId !== orderCommerceIdForUser((int) $claims->sub)) {
            sendJson(['message' => 'Solo podés ver los pedidos de tu comercio'], 403);
        }
    } elseif ($role !== 3) {
        sendJson(['message' => 'No tenés permisos para ver estos pedidos'], 403);
    }
    sendJson(listOrdersByCommerce($commerceId));
}

function storeOrder(object $claims): never
{
    sendJson(createOrder(requestBody(), $claims), 201);
}

function changeOrderStatus(object $claims, int $orderId): never
{
    sendJson(updateOrderStatus($orderId, $claims, requestBody()));
}

function assignOrder(object $claims, int $orderId): never
{
    sendJson(assignOrderToRepartidor($orderId, $claims, requestBody()));
}

function cancelOrderController(object $claims, int $orderId): never
{
    sendJson(cancelOrder($orderId, $claims, requestBody()));
}

function updateOrderController(object $claims, int $orderId): never
{
    sendJson(updateOrder($orderId, $claims, requestBody()));
}

function updatePaymentController(object $claims, int $orderId): never
{
    sendJson(updateOrderPayment($orderId, $claims, requestBody()));
}
