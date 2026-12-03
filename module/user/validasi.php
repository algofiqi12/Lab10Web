<?php
// module/user/validasi.php - validasi server-side form tambah & ubah
function validasiUser(array $data, Database $db, ?int $idKecuali = null, bool $wajibPassword = true): array {
    $error = [];

    if (trim($data['nama']) === '') {
        $error['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($data['nama']) > 100) {
        $error['nama'] = 'Nama maksimal 100 karakter.';
    }

    if (!validasiEmail($data['email']) || mb_strlen($data['email']) > 100) {
        $error['email'] = 'Format email tidak valid.';
    } else {
        $sql    = "SELECT COUNT(*) FROM users WHERE email = ?";
        $params = [$data['email']];
        if ($idKecuali) {
            $sql .= " AND id != ?";
            $params[] = $idKecuali;
        }
        if ((int) $db->fetchValue($sql, $params) > 0) {
            $error['email'] = 'Email sudah dipakai pengguna lain.';
        }
    }

    if ($wajibPassword || $data['password'] !== '') {
        if (strlen($data['password']) < 6) {
            $error['password'] = 'Password minimal 6 karakter.';
        }
    }

    return $error;
}
