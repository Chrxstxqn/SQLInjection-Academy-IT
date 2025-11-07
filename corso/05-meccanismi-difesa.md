# 🛡️ Capitolo 5: Meccanismi di Difesa

## La Prevenzione è la Chiave

Impara come proteggere le applicazioni dagli attacchi SQL injection.

## 1. Prepared Statements (Query Parametrizzate)

### ✅ Lo Standard d'Oro

I prepared statements separano la logica SQL dai dati.

#### PHP (MySQLi)
```php
// SICURO
$stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();
```

#### PHP (PDO)
```php
// SICURO
$stmt = $pdo->prepare("SELECT * FROM utenti WHERE username = :username");
$stmt->execute(['username' => $username]);
$utente = $stmt->fetch();
```

#### Python (con MySQL)
```python
# SICURO
cursor = connection.cursor(prepared=True)
query = "SELECT * FROM utenti WHERE username = %s"
cursor.execute(query, (username,))
```

### Perché i Prepared Statements Funzionano

1. **Separazione di Codice e Dati**: La struttura SQL viene inviata prima, i parametri separatamente
2. **Escaping Automatico**: Il driver del database gestisce i caratteri speciali
3. **Type Safety**: I parametri sono tipizzati (stringa, intero, ecc.)
4. **Nessuna Concatenazione Stringhe**: I dati non diventano mai parte del comando SQL

## 2. Validazione Input

### Validazione Whitelist

```php
// Permetti solo username alfanumerici
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    die("Formato username non valido");
}

// Valida email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Formato email non valido");
}

// Valida ID intero
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($id === false) {
    die("ID non valido");
}
```

### Type Casting

```php
// Forza a intero
$id = (int)$_GET['id'];

// Usa intval
$pagina = intval($_GET['pagina']);
```

## 3. Principio del Minimo Privilegio

### Permessi Utente Database

```sql
-- Crea utente limitato
CREATE USER 'webapp'@'localhost' IDENTIFIED BY 'password_forte';

-- Concedi solo permessi necessari
GRANT SELECT, INSERT, UPDATE ON webapp_db.utenti TO 'webapp'@'localhost';
GRANT SELECT ON webapp_db.prodotti TO 'webapp'@'localhost';

-- NESSUN privilegio DROP, CREATE o amministrativo!
```

## 4. Gestione Errori

### ❌ NON Esporre Errori Database

```php
// MALE - Rivela struttura database
try {
    $result = $conn->query($query);
} catch (Exception $e) {
    die($e->getMessage()); // MAI FARE QUESTO!
}
```

### ✅ USA Messaggi di Errore Generici

```php
// BENE - Messaggio generico utente, log dettagli
try {
    $result = $conn->query($query);
} catch (Exception $e) {
    error_log($e->getMessage()); // Log per sviluppatori
    die("È verificato un errore. Riprova."); // Mostra all'utente
}
```

## Esempio Login Sicuro Completo

```php
<?php
session_start();
require_once 'config/database.php';

function loginSicuro($username, $password) {
    // 1. Validazione input
    if (empty($username) || empty($password)) {
        return ['successo' => false, 'messaggio' => 'Tutti i campi richiesti'];
    }
    
    // 2. Validazione whitelist
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        return ['successo' => false, 'messaggio' => 'Formato username non valido'];
    }
    
    // 3. Rate limiting
    if (isset($_SESSION['tentativi_login']) && $_SESSION['tentativi_login'] > 5) {
        return ['successo' => false, 'messaggio' => 'Troppi tentativi. Riprova dopo.'];
    }
    
    try {
        $conn = getConnection();
        
        // 4. Prepared statement
        $stmt = $conn->prepare("SELECT id, username, password, ruolo FROM utenti WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $utente = $result->fetch_assoc();
            
            // 5. Verifica password (hashed)
            if (password_verify($password, $utente['password'])) {
                // 6. Rigenera ID sessione
                session_regenerate_id(true);
                
                // 7. Imposta variabili sessione
                $_SESSION['user_id'] = $utente['id'];
                $_SESSION['username'] = $utente['username'];
                $_SESSION['tentativi_login'] = 0;
                
                return ['successo' => true, 'messaggio' => 'Login riuscito'];
            }
        }
        
        // 8. Incrementa tentativi falliti
        $_SESSION['tentativi_login'] = ($_SESSION['tentativi_login'] ?? 0) + 1;
        
        return ['successo' => false, 'messaggio' => 'Credenziali non valide'];
        
    } catch (Exception $e) {
        error_log("Errore login: " . $e->getMessage());
        return ['successo' => false, 'messaggio' => 'Si è verificato un errore'];
    }
}
?>
```

## Strategia Defense-in-Depth

### Livello 1: Validazione Input
- Whitelist caratteri consentiti
- Valida tipi di dati
- Controlla limiti lunghezza

### Livello 2: Query Parametrizzate
- Usa prepared statements
- Mai concatenare SQL
- Parametri type-safe

### Livello 3: Minimo Privilegio
- Permessi database minimi
- Utenti separati per funzioni diverse
- Nessun accesso admin da app

### Livello 4: Gestione Errori
- Log errori server-side
- Messaggi generici agli utenti
- Nessun stack trace in produzione

### Livello 5: Monitoraggio
- Log tutte le query database
- Alert su pattern sospetti
- Audit di sicurezza regolari

## Punti Chiave

- ✅ I prepared statements sono la difesa #1
- ✅ La validazione input aggiunge un livello extra
- ✅ Mai mostrare errori database agli utenti
- ✅ Usa minimo privilegio per utenti database
- ✅ Implementa defense-in-depth

## Quiz: Capitolo 5

### Domanda 1
Migliore difesa contro SQL injection?
- A) Validazione input
- B) Prepared statements ✅
- C) Escaping
- D) Firewall

### Domanda 2
Cosa dovrebbero mostrare gli errori database agli utenti?
- A) Messaggio errore completo
- B) Query SQL
- C) Messaggio generico ✅
- D) Stack trace

---

**[← Precedente: Capitolo 4](04-tecniche-base.md)**