<?php
/**
 * Nepali-specific helper functions.
 */

/**
 * Convert Arabic numerals to Devanagari (Nepali) numerals.
 */
function toDevanagari(string|int|float $number): string
{
    // Not needed anymore since we are using English, just returning the string
    return (string)$number;
}

/**
 * Format amount as Nepali Rupees.
 */
function formatCurrency(float $amount): string
{
    return 'Rs. ' . number_format($amount, 2);
}

/**
 * Get Nepali greeting based on time of day.
 */
function greeting(): string
{
    $hour = (int)date('H');
    if ($hour < 12) return 'Good morning';
    if ($hour < 17) return 'Good afternoon';
    if ($hour < 20) return 'Good evening';
    return 'Good night';
}

/**
 * Nepali month names.
 */
function nepaliMonths(): array
{
    return [
        'बैशाख', 'जेठ', 'असार', 'श्रावण',
        'भदौ', 'असोज', 'कार्तिक', 'मंसिर',
        'पुष', 'माघ', 'फाल्गुन', 'चैत्र'
    ];
}

/**
 * Get relative time string.
 */
function timeAgo(string $datetime): string
{
    $now = new \DateTime();
    $then = new \DateTime($datetime);
    $diff = $now->diff($then);

    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) {
        if ($diff->d === 1) return 'Yesterday';
        return $diff->d . ' days ago';
    }
    if ($diff->h > 0) return $diff->h . ' hr' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' min ago';
    return 'Just now';
}

/**
 * Escape HTML output.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Get app URL.
 */
function url(string $path = ''): string
{
    $base = App\Core\App::getInstance()->config('app_url');
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/**
 * Check if current URI matches a path (for active nav states).
 */
function isActive(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return str_starts_with($current, $path);
}
