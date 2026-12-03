<?php
// helpers/functions.php - function umum (dilanjutkan dari Praktikum 9)

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string {
    $teks = trim($teks);
    if (mb_strlen($teks) <= $batas) return $teks;
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

/* ---------- tampilan & URL ---------- */

function e(?string $nilai): string {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// link bersih: /Lab10Web/user/index?id=3
function url(string $route, array $param = []): string {
    $link = BASE_URL . '/' . ltrim($route, '/');
    return $param ? $link . '?' . http_build_query($param) : $link;
}

function asset(string $path): string {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

// class "aktif" untuk menu yang modulnya sedang dibuka
function menuAktif(string $modul): string {
    global $module;
    return ($module === $modul) ? 'aktif' : '';
}

function redirect(string $route, array $param = []): void {
    header('Location: ' . url($route, $param));
    exit;
}

/* ---------- flash message ---------- */

function setFlash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilFlash(): string {
    if (empty($_SESSION['flash'])) return '';
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($f['tipe']) . '">' . e($f['pesan']) . '</div>';
}

/* ---------- CSRF ---------- */

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function cekCsrf(): bool {
    return isset($_POST['csrf']) && hash_equals(csrfToken(), (string) $_POST['csrf']);
}

/* ---------- login ---------- */

function sudahLogin(): bool {
    return isset($_SESSION['user']);
}
