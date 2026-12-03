<?php
/**
 * Class Database (MySQLi + prepared statement)
 *
 * Semua nilai dari pengguna dikirim sebagai parameter (tanda ?), tidak pernah
 * digabung langsung ke string SQL. Nama tabel/kolom tidak bisa menjadi parameter,
 * jadi divalidasi dengan pola huruf/angka/underscore sebelum dipakai.
 */
class Database
{
    protected $conn;

    /**
     * @param string|null $dbName nama database; kosong = pakai config.php
     */
    public function __construct($dbName = null)
    {
        require __DIR__ . '/../config.php';   // menghasilkan $config

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $dbName ?? $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());   // detail hanya ke log, bukan ke layar
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- util internal ---------- */

    private function ident($name)
    {
        if (!is_string($name) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    private function types(array $params)
    {
        $t = "";
        foreach ($params as $p) {
            $t .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
        }
        return $t;
    }

    /* ---------- query umum ---------- */

    /** Menjalankan SQL ber-parameter, mengembalikan mysqli_stmt. */
    public function query($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param($this->types($params), ...array_values($params));
        }
        $stmt->execute();
        return $stmt;
    }

    /** Semua baris hasil SELECT sebagai array asosiatif. */
    public function fetchAll($sql, array $params = [])
    {
        $stmt = $this->query($sql, $params);
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Satu baris pertama, atau null jika tidak ada. */
    public function fetchOne($sql, array $params = [])
    {
        $rows = $this->fetchAll($sql, $params);
        return $rows[0] ?? null;
    }

    /** Nilai kolom pertama dari baris pertama (cocok untuk COUNT). */
    public function fetchValue($sql, array $params = [])
    {
        $row = $this->fetchOne($sql, $params);
        return $row ? array_values($row)[0] : null;
    }

    /* ---------- operasi data ---------- */

    /** INSERT; mengembalikan id baru (insert_id). */
    public function insert($table, array $data)
    {
        if (!$data) throw new InvalidArgumentException("Data insert kosong.");
        $cols = array_map([$this, "ident"], array_keys($data));
        $mark = implode(", ", array_fill(0, count($data), "?"));
        $sql  = "INSERT INTO " . $this->ident($table)
              . " (" . implode(", ", $cols) . ") VALUES ($mark)";
        $stmt = $this->query($sql, array_values($data));
        $id = $this->conn->insert_id;
        $stmt->close();
        return $id;
    }

    /** UPDATE ... WHERE kolom = ? AND ...; mengembalikan jumlah baris berubah. */
    public function update($table, array $data, array $where)
    {
        if (!$data || !$where) throw new InvalidArgumentException("Data/kondisi update kosong.");
        $set = [];
        foreach (array_keys($data) as $c) $set[] = $this->ident($c) . " = ?";
        $cond = [];
        foreach (array_keys($where) as $c) $cond[] = $this->ident($c) . " = ?";
        $sql = "UPDATE " . $this->ident($table)
             . " SET " . implode(", ", $set)
             . " WHERE " . implode(" AND ", $cond);
        $stmt = $this->query($sql, array_merge(array_values($data), array_values($where)));
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    /** DELETE ... WHERE kolom = ? AND ...; mengembalikan jumlah baris terhapus. */
    public function delete($table, array $where)
    {
        if (!$where) throw new InvalidArgumentException("Kondisi delete kosong.");
        $cond = [];
        foreach (array_keys($where) as $c) $cond[] = $this->ident($c) . " = ?";
        $sql = "DELETE FROM " . $this->ident($table) . " WHERE " . implode(" AND ", $cond);
        $stmt = $this->query($sql, array_values($where));
        $n = $stmt->affected_rows;
        $stmt->close();
        return $n;
    }

    /** Jumlah baris tabel, opsional dengan kondisi kesamaan. */
    public function count($table, array $where = [])
    {
        $sql = "SELECT COUNT(*) FROM " . $this->ident($table);
        if ($where) {
            $cond = [];
            foreach (array_keys($where) as $c) $cond[] = $this->ident($c) . " = ?";
            $sql .= " WHERE " . implode(" AND ", $cond);
        }
        return (int) $this->fetchValue($sql, array_values($where));
    }

    public function close()
    {
        $this->conn->close();
    }
}
