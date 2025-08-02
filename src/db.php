<?php
require_once __DIR__ . '/config.php';

function get_db_connection() {
    static $conn; // Static variable to hold the connection

    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            // In production, log this error instead of dying
            die("Connection failed: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
    }
    return $conn;
}
?>