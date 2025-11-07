<?php
/**
 * PAGINA DI LOGIN SICURA
 * ✅ Questa pagina dimostra pratiche di programmazione sicure
 * Sicura da utilizzare come riferimento per il codice di produzione
 */

session_start();
require_once '../config/database.php';

$errore = '';
$successo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // SICURO: Utilizzo di prepared statements
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $utente = $result->fetch_assoc();
        
        // Verifica password usando password_verify
        if (password_verify($password, $utente['password'])) {
            $_SESSION['user_id'] = $utente['id'];
            $_SESSION['username'] = $utente['username'];
            $_SESSION['ruolo'] = $utente['ruolo'];
            $successo = "Login riuscito! Benvenuto " . htmlspecialchars($utente['username']);
            header('refresh:2;url=dashboard.php');
        } else {
            $errore = "Credenziali non valide!";
        }
    } else {
        $errore = "Credenziali non valide!";
    }
    
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sicuro - SQLInjection Academy</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="container">
        <div class="login-box secure">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="SQLInjection Academy" onerror="this.style.display='none'">
                <h1>🔒 Login Sicuro</h1>
            </div>
            <div class="success-banner">
                ✅ Questa pagina utilizza prepared statements ed è sicura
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
            
            <div class="demo-credentials">
                <h3>🔑 Credenziali Demo</h3>
                <ul>
                    <li><strong>Admin:</strong> admin / admin123</li>
                    <li><strong>Utente:</strong> mario_rossi / password123</li>
                </ul>
            </div>
            
            <div class="links">
                <a href="../vulnerabile/login.php">Prova Versione Vulnerabile</a>
                <a href="../index.html">Torna alla Home</a>
            </div>
        </div>
    </div>
</body>
</html>