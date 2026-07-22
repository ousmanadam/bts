<?php
// app/Core/Database.php

class Database {
    private static $instance = null;

    public static function getInstance() {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$instance->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:2rem;color:#dc2626;background:#fef2f2;border-radius:8px;margin:2rem auto;max-width:600px;">
                    <h3>Erreur de connexion à la base de données</h3>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p style="font-size:.85rem;color:#6b7280;">Vérifiez que WAMP est démarré et que la base <strong>anti</strong> existe.</p>
                </div>');
            }
        }
        return self::$instance;
    }

    private function __construct() {}
    private function __clone() {}
}
