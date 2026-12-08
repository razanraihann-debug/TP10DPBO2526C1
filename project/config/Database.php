<?php
/**
 * Koneksi database (PDO + MySQL).
 * Ubah konstanta di bawah ini sesuai environment XAMPP / Laragon kamu.
 * Nilai juga bisa di-override lewat environment variable (DB_HOST, DB_NAME, DB_USER, DB_PASS).
 */
class Database
{
    private const DEFAULT_HOST = '127.0.0.1';
    private const DEFAULT_NAME = 'perpustakaan_db';
    private const DEFAULT_USER = 'root';
    private const DEFAULT_PASS = '';

    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $host = getenv('DB_HOST') ?: self::DEFAULT_HOST;
            $name = getenv('DB_NAME') ?: self::DEFAULT_NAME;
            $user = getenv('DB_USER') !== false ? getenv('DB_USER') : self::DEFAULT_USER;
            $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : self::DEFAULT_PASS;

            $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

            self::$connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$connection;
    }
}
