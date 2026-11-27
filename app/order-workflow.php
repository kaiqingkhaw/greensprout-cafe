<?php
declare(strict_types=1);

function order_next_statuses(string $status): array
{
    return [
        'pending' => ['preparing', 'cancelled'],
        'preparing' => ['ready', 'cancelled'],
        'ready' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ][$status] ?? [];
}

function order_transition_allowed(string $from, string $to): bool
{
    return in_array($to, order_next_statuses($from), true);
}

function order_history(array $order): array
{
    $history = json_decode($order['status_history'] ?? '[]', true);
    return is_array($history) ? $history : [];
}

function order_event(?string $from, string $to, ?int $actorId, string $actor): array
{
    return ['from' => $from, 'to' => $to, 'actor_id' => $actorId, 'actor' => $actor,
        'at' => date(DATE_ATOM)];
}
