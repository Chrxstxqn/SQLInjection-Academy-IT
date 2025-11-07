<?php
/**
 * PAGINA DI LOGIN VULNERABILE
 * ⚠️ ATTENZIONE: Questa pagina è intenzionalmente vulnerabile a scopo educativo
 * NON utilizzare questo codice in ambienti di produzione!
 */

session_start();
require_once '../config/database.php';

$errore = '';
$successo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // VULNERABILE: Vulnerabilità SQL Injection
    $conn = getConnection();
    $query = "SELECT * FROM utenti WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $utente = $result->fetch_assoc();
        $_SESSION['user_id'] = $utente['id'];
        $_SESSION['username'] = $utente['username'];
        $_SESSION['ruolo'] = $utente['ruolo'];
        $successo = "Login riuscito! Benvenuto " . htmlspecialchars($utente['username']);
        header('refresh:2;url=dashboard.php');
    } else {
        $errore = "Credenziali non valide!";
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Vulnerabile - SQLInjection Academy</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="container">
        <div class="login-box vulnerable">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="SQLInjection Academy" onerror="this.style.display='none'">
                <h1>🔓 Login Vulnerabile</h1>
            </div>
            <div class="warning-banner">
                ⚠️ Questa pagina è intenzionalmente vulnerabile agli attacchi SQL injection
            </div>
            
            <?php if ($errore): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($errore); ?></div>
            <?php endif; ?>
            
            <?php if ($successo): ?>
                <div class="alert alert-success"><?php echo $successo; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Nome utente</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Accedi</button>
            </form>
            
            <div class="hints">
                <h3>💡 Suggerimenti per Test</h3>
                <ul>
                    <li>Prova: <code>admin' --</code></li>
                    <li>Prova: <code>' OR '1'='1</code></li>
                    <li>Prova: <code>admin' OR '1'='1' --</code></li>
                </ul>
            </div>
            
            <div class="links">
                <a href="../sicuro/login.php">Prova Versione Sicura</a>
                <a href="../index.html">Torna alla Home</a>
            </div>
        </div>
    </div>
</body>
</html>