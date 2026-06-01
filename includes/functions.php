<?php

function loadJson(string $file, $default = [])
{
    $path = DATA_PATH . '/' . $file;

    if (!file_exists($path)) {
        return $default;
    }

    $data = json_decode(file_get_contents($path), true);

    return is_array($data) ? $data : $default;
}

function saveJson(string $file, array $data): bool
{
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }

    return (bool) file_put_contents(
        DATA_PATH . '/' . $file,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

function getSettings(): array
{
    return loadJson('settings.json', []);
}

function getProducts(): array
{
    return loadJson('products.json', []);
}

function getProduct(string $id): ?array
{
    foreach (getProducts() as $product) {
        if (($product['id'] ?? '') === $id) {
            return $product;
        }
    }

    return null;
}

function getTestimonials(): array
{
    return loadJson('testimonials.json', []);
}

function getArticles(): array
{
    return loadJson('articles.json', []);
}

function getArticle(int $index): ?array
{
    $articles = getArticles();

    return $articles[$index] ?? null;
}

function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function waNumber(string $phone): string
{
    $digits = preg_replace('/\D/', '', $phone);

    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    }

    return $digits;
}

function waLink(string $message = ''): string
{
    $settings = getSettings();
    $number = waNumber($settings['whatsapp'] ?? '081234567890');
    $url = 'https://wa.me/' . $number;

    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }

    return $url;
}

function imageUrl(string $image, string $folder = 'uploads'): string
{
    if ($image === '') {
        return 'assets/img/hero.jpg';
    }

    if (str_starts_with($image, 'http') || str_starts_with($image, 'assets/')) {
        return $image;
    }

    $candidates = [
        'uploads/' . $image,
        $folder . '/' . $image,
        $image,
    ];

    foreach ($candidates as $path) {
        if (file_exists(BASE_PATH . '/' . $path)) {
            return $path;
        }
    }

    return 'assets/img/hero.jpg';
}

function uploadImage(array $file, string $subdir = ''): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    if (!in_array($file['type'], $allowed, true)) {
        return null;
    }

    $dir = UPLOAD_PATH . ($subdir ? '/' . $subdir : '');

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $target = $dir . '/' . $name;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return null;
    }

    return ($subdir ? $subdir . '/' : '') . $name;
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_logged_in']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

function isHoneypotFilled(): bool
{
    return trim($_POST['website'] ?? '') !== '';
}

function recordVisit(): int
{
    $stats = loadJson('stats.json', ['visits' => 0, 'last_visit' => '']);
    $stats['visits'] = (int) ($stats['visits'] ?? 0) + 1;
    $stats['last_visit'] = date('Y-m-d H:i:s');
    saveJson('stats.json', $stats);

    return $stats['visits'];
}

function pageBase(): string
{
    $script = basename($_SERVER['PHP_SELF'] ?? '');

    return $script === 'index.php' ? '' : 'index.php';
}

function anchor(string $id): string
{
    $base = pageBase();

    return ($base !== '' ? $base : '') . '#' . $id;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function starsHtml(int $rating): string
{
    $html = '<div class="rating">';

    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating
            ? '<i class="fa-solid fa-star"></i>'
            : '<i class="fa-regular fa-star"></i>';
    }

    $html .= '</div>';

    return $html;
}
