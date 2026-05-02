<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Password default XAMPP memang kosong
define('DB_NAME', 'spk_mahasiswa');

// Tambahkan Base URL agar link tidak "double" atau Not Found
// Sesuaikan nama folder jika kamu mengubah nama folder di htdocs
$base_url = "http://localhost/seleksi%20mh/";

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Koneksi Gagal: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Fungsi Escape String - Penting untuk keamanan input
function escape($str) {
    global $conn;
    return $conn->real_escape_string($str);
}

// Fungsi Query
function query($sql) {
    global $conn;
    $result = $conn->query($sql);
    if (!$result) {
        die("Query Error: " . $conn->error);
    }
    return $result;
}

// Fungsi Fetch Array
function fetchArray($result) {
    return $result->fetch_assoc();
}

// Fungsi Fetch All
function fetchAll($result) {
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi Get Single Row
function getRow($sql) {
    $result = query($sql);
    return fetchArray($result);
}

// Fungsi Get All Rows
function getAllRows($sql) {
    $result = query($sql);
    return fetchAll($result);
}

// Fungsi Insert (Sudah diperbaiki dengan escape string otomatis)
function insert($table, $data) {
    global $conn;
    $columns = implode(", ", array_keys($data));
    $escaped_values = array_map(function($val) use ($conn) {
        return "'" . $conn->real_escape_string($val) . "'";
    }, array_values($data));
    $values = implode(", ", $escaped_values);
    $sql = "INSERT INTO $table ($columns) VALUES ($values)";
    return query($sql);
}

// Fungsi Update (Sudah diperbaiki dengan escape string otomatis)
function update($table, $data, $where) {
    global $conn;
    $set = [];
    foreach ($data as $key => $value) {
        $escaped_val = $conn->real_escape_string($value);
        $set[] = "$key = '$escaped_val'";
    }
    $set = implode(", ", $set);
    $sql = "UPDATE $table SET $set WHERE $where";
    return query($sql);
}

// Fungsi Delete
function delete($table, $where) {
    $sql = "DELETE FROM $table WHERE $where";
    return query($sql);
}

// Session Start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>