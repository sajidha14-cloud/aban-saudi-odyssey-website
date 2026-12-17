<?php
function get_db_connection(): ?mysqli {
    $host = getenv('DB_HOST') ?: '';
    $port = (int) (getenv('DB_PORT') ?: 4000);
    $user = getenv('DB_USER') ?: '';
    $pass = getenv('DB_PASS') ?: '';
    $name = getenv('DB_NAME') ?: 'book_db';

    if ($host === '' || $user === '') {
        return null;
    }

    try {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = mysqli_init();
        if (!$conn) {
            return null;
        }

        // TiDB Cloud requires TLS/SSL connections
        mysqli_ssl_set($conn, null, null, null, null, null);
        $connected = mysqli_real_connect(
            $conn,
            $host,
            $user,
            $pass,
            $name,
            $port,
            null,
            MYSQLI_CLIENT_SSL
        );

        if (!$connected) {
            return null;
        }

        mysqli_set_charset($conn, 'utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $e) {
        error_log('TiDB connection failed: ' . $e->getMessage());
        return null;
    }
}
