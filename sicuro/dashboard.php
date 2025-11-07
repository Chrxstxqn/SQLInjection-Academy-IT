<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$ruolo = $_SESSION['ruolo'];

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM utenti WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$utente = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SQLInjection Academy</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <h1>🎉 Benvenuto, <?php echo htmlspecialchars($username); ?>!</h1>
            <div class="success-message">
                <p>✅ Hai effettuato l'accesso alla versione sicura con successo!</p>
                <p><strong>Ruolo:</strong> <?php echo htmlspecialchars($ruolo); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($utente['email']); ?></p>
            </div>
            
            <div class="user-info">
                <h2>Informazioni Utente</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <td><?php echo htmlspecialchars($utente['id']); ?></td>
                    </tr>
                    <tr>
                        <th>Nome utente</th>
                        <td><?php echo htmlspecialchars($utente['username']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($utente['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Ruolo</th>
                        <td><?php echo htmlspecialchars($utente['ruolo']); ?></td>
                    </tr>
                    <tr>
                        <th>Creato</th>
                        <td><?php echo htmlspecialchars($utente['creato_il']); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="actions">
                <a href="logout.php" class="btn btn-secondary">Logout</a>
                <a href="../index.html" class="btn btn-primary">Torna alla Home</a>
            </div>
        </div>
    </div>
</body>
</html>