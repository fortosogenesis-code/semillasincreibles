<?php
$servidor   = getenv('MYSQLHOST') ?: ($_ENV['MYSQLHOST'] ?? ($_SERVER['MYSQLHOST'] ?? ''));
$usuario    = getenv('MYSQLUSER') ?: ($_ENV['MYSQLUSER'] ?? ($_SERVER['MYSQLUSER'] ?? ''));
$contrasena = getenv('MYSQLPASSWORD') ?: ($_ENV['MYSQLPASSWORD'] ?? ($_SERVER['MYSQLPASSWORD'] ?? ''));
$basedatos  = getenv('MYSQLDATABASE') ?: ($_ENV['MYSQLDATABASE'] ?? ($_SERVER['MYSQLDATABASE'] ?? 'semillasincreiblesgenesisssf507'));
$puerto     = getenv('MYSQLPORT') ?: ($_ENV['MYSQLPORT'] ?? ($_SERVER['MYSQLPORT'] ?? 3306));

if ($servidor === '' || $usuario === '') {
    die("Faltan variables de MySQL en el servicio semillasincreibles (MYSQLHOST, MYSQLUSER, etc.).");
}

try {
    $dsn = "mysql:host={$servidor};port=" . (int)$puerto . ";dbname={$basedatos};charset=utf8mb4";
    $pdo = new PDO($dsn, $usuario, $contrasena, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Error de conexión PDO a MySQL: " . htmlspecialchars($e->getMessage()));
}

class ResultadoCompat {
    private array $filas;
    public int $num_rows;
    private int $indice = 0;

    public function __construct(array $filas) {
        $this->filas = $filas;
        $this->num_rows = count($filas);
    }

    public function fetch_assoc(): ?array {
        if ($this->indice >= $this->num_rows) {
            return null;
        }
        return $this->filas[$this->indice++];
    }
}

class ConexionCompat {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function query(string $sql): ResultadoCompat|bool {
        $stmt = $this->pdo->query($sql);
        if (stripos(trim($sql), 'SELECT') === 0) {
            return new ResultadoCompat($stmt->fetchAll());
        }
        return true;
    }

    public function real_escape_string(string $valor): string {
        $quoted = $this->pdo->quote($valor);
        return substr($quoted, 1, -1);
    }
}

$conexion = new ConexionCompat($pdo);
