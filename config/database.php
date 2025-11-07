<?php
/**
 * Configurazione Database
 * SQLInjection Academy - Solo Scopo Educativo
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sqli_academy_it');

/**
 * Crea connessione al database
 * @return mysqli|false
 */
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connessione fallita: " . $conn->connect_error);
    }
    
    return $conn;
}

/**
 * Inizializza il database e crea le tabelle
 */
function initDatabase() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    // Crea database se non esiste
    $sql = "CREATE DATABASE IF NOT EXISTS sqli_academy_it";
    $conn->query($sql);
    
    $conn->select_db('sqli_academy_it');
    
    // Crea tabella utenti
    $sql = "CREATE TABLE IF NOT EXISTS utenti (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        ruolo VARCHAR(20) DEFAULT 'utente',
        creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);
    
    // Inserisci utenti demo
    $utenti = [
        ['admin', 'admin123', 'admin@sqli-academy.local', 'admin'],
        ['mario_rossi', 'password123', 'mario@example.com', 'utente'],
        ['laura_bianchi', 'laura2024', 'laura@example.com', 'utente'],
        ['giuseppe_verdi', 'sicuro456', 'giuseppe@example.com', 'utente'],
        ['francesca_neri', 'francesca789', 'francesca@example.com', 'moderatore']
    ];
    
    foreach ($utenti as $utente) {
        $stmt = $conn->prepare("INSERT IGNORE INTO utenti (username, password, email, ruolo) VALUES (?, ?, ?, ?)");
        $hashedPassword = password_hash($utente[1], PASSWORD_DEFAULT);
        $stmt->bind_param("ssss", $utente[0], $hashedPassword, $utente[2], $utente[3]);
        $stmt->execute();
    }
    
    $conn->close();
}
?>