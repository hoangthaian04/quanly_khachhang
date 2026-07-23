<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money_vnd(float|string|int $amount): string
{
    return number_format((float) $amount, 0, ',', '.') . 'đ';
}

function setting_value(string $key, string $default = ''): string
{
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = :setting_key LIMIT 1');
    $stmt->execute(['setting_key' => $key]);
    $value = $stmt->fetchColumn();

    return $value === false ? $default : (string) $value;
}

function point_value_vnd(): int
{
    return max(1, (int) setting_value('point_value_vnd', '1000'));
}

function date_vi(?string $date): string
{
    if (!$date) {
        return '';
    }

    return date('d/m/Y', strtotime($date));
}

function rank_badge_class(?string $rankName): string
{
    return match ($rankName) {
        'Kim Cương' => 'badge-diamond',
        'Vàng' => 'badge-gold',
        'Bạc' => 'badge bg-secondary',
        default => 'badge-bronze',
    };
}

function order_status_label(string $status): string
{
    return match ($status) {
        'Pending' => 'Chờ xử lý',
        'Shipping' => 'Đang giao',
        'Completed' => 'Đã giao',
        'Cancelled' => 'Đã hủy',
        default => $status,
    };
}

function order_status_badge(string $status): string
{
    return match ($status) {
        'Pending' => 'bg-secondary',
        'Shipping' => 'bg-warning text-dark',
        'Completed' => 'bg-success',
        'Cancelled' => 'bg-danger',
        default => 'bg-light text-dark',
    };
}
