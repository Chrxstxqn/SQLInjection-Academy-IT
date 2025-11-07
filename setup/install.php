<?php
require_once '../config/database.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html><html lang='it'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Setup Database - SQLInjection Academy IT</title><link rel='stylesheet' href='../assets/css/style.css'></head><body><div class='container'><div class='dashboard'><h1>🛠️ Setup Database</h1>";

try {
    echo "<p>⏳ Inizializzazione database...</p>";
    initDatabase();
    echo "<div class='success-message'><p><strong>✅ Successo!</strong> Setup database completato.</p><ul style='text-align:left;margin:20px 0;'><li>✅ Database 'sqli_academy_it' creato</li><li>✅ Tabella 'utenti' creata</li><li>✅ Utenti demo inseriti</li></ul></div>";
    echo "<h2>🔑 Credenziali Demo</h2><table style='width:100%;margin:20px 0;border-collapse:collapse;'><tr style='background:rgba(52,152,219,0.1);'><th style='padding:12px;text-align:left;border-bottom:2px solid #0f3460;'>Username</th><th style='padding:12px;text-align:left;border-bottom:2px solid #0f3460;'>Password</th><th style='padding:12px;text-align:left;border-bottom:2px solid #0f3460;'>Ruolo</th></tr>";
    $utenti = [['admin','admin123','admin'],['mario_rossi','password123','utente'],['laura_bianchi','laura2024','utente'],['giuseppe_verdi','sicuro456','utente'],['francesca_neri','francesca789','moderatore']];
    foreach($utenti as $u) echo "<tr><td style='padding:12px;border-bottom:1px solid #0f3460;'>$u[0]</td><td style='padding:12px;border-bottom:1px solid #0f3460;'><code>$u[1]</code></td><td style='padding:12px;border-bottom:1px solid #0f3460;'>$u[2]</td></tr>";
    echo "</table><div class='actions'><a href='../vulnerabile/login.php' class='btn btn-primary'>🔓 Prova Login Vulnerabile</a><a href='../sicuro/login.php' class='btn btn-secondary'>🔒 Prova Login Sicuro</a><a href='../index.html' class='btn btn-secondary'>🏠 Torna alla Home</a></div>";
} catch(Exception $e) {
    echo "<div class='alert alert-error'><p><strong>❌ Errore:</strong> ".htmlspecialchars($e->getMessage())."</p><p style='margin-top:10px;'><strong>Risoluzione:</strong></p><ul style='text-align:left;margin:10px 0;'><li>Assicurati che MySQL/MariaDB sia in esecuzione</li><li>Controlla credenziali in config/database.php</li><li>Assicurati che l'utente database abbia privilegi CREATE</li></ul></div>";
}
echo "</div></div></body></html>";
?>