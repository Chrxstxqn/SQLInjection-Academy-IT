# 🔍 Capitolo 3: Identificazione delle Vulnerabilità

## Riconoscere il Codice Vulnerabile

Impara a identificare le vulnerabilità SQL injection nel codice reale.

## Pattern di Codice Vulnerabile

### ❌ Pattern 1: Concatenazione Diretta di Stringhe

```php
// VULNERABILE!
$username = $_POST['username'];
$query = "SELECT * FROM utenti WHERE username='" . $username . "'";
$result = mysqli_query($conn, $query);
```

**Perché è vulnerabile:** L'input utente viene inserito direttamente nella query SQL.

### ❌ Pattern 2: Interpolazione di Stringhe

```php
// VULNERABILE!
$username = $_GET['user'];
$query = "SELECT * FROM utenti WHERE username='$username'";
```

### ❌ Pattern 3: Format Strings

```python
# VULNERABILE!
username = request.form['username']
query = "SELECT * FROM utenti WHERE username='%s'" % username
cursor.execute(query)
```

## Test per SQL Injection

### Metodo 1: Test Single Quote

Inserisci un apice singolo: `'`

**Risposta vulnerabile:**
```
Hai un errore nella tua sintassi SQL vicino a ''' alla riga 1
```

**Risposta sicura:**
- Nessun errore, o messaggio generico "Input non valido"

### Metodo 2: Test Logica Booleana

Prova questi input:
```
' OR '1'='1
' OR '1'='2
admin' --
admin' #
```

Se il comportamento cambia, l'applicazione è probabilmente vulnerabile.

### Metodo 3: Test Time Delay

```sql
-- MySQL
' OR SLEEP(5) --

-- SQL Server
' WAITFOR DELAY '00:00:05' --

-- PostgreSQL
' OR pg_sleep(5) --
```

Se la risposta è ritardata, è presente SQL injection.

### Metodo 4: Rilevamento Error-Based

Forza un errore:
```
'
admin''
admin' AND '1'='2
```

Cerca:
- Messaggi di errore del database
- Stack trace
- Comportamento di risposta diverso

## Codice Vulnerabile vs Sicuro

### Esempio 1: Autenticazione Login

#### ❌ VULNERABILE
```php
$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM utenti WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo "Login riuscito!";
}
```

#### ✅ SICURO
```php
$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM utenti WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $utente = $result->fetch_assoc();
    if (password_verify($password, $utente['password'])) {
        echo "Login riuscito!";
    }
}
```

## Errori Comuni

### Errore 1: Solo Validazione Client-Side

```javascript
// NON SUFFICIENTE!
function validateUsername(username) {
    if (username.includes("'")) {
        alert("Carattere non valido!");
        return false;
    }
    return true;
}
```

**Perché:** La validazione client-side può essere facilmente bypassata.

### Errore 2: Filtraggio Blacklist

```php
// PROTEZIONE DEBOLE!
$username = str_replace("'", "", $_POST['username']);
$username = str_replace('"', "", $username);
```

**Perché:** Gli attaccanti possono usare encoding, virgolette doppie o altre tecniche di bypass.

### Errore 3: Solo Escaping

```php
// MEGLIO, MA NON PERFETTO
$username = mysqli_real_escape_string($conn, $_POST['username']);
$query = "SELECT * FROM utenti WHERE username='$username'";
```

**Perché:** Può ancora essere bypassato in certi contesti. I prepared statements sono migliori.

## Checklist di Rilevamento

### Checklist Code Review

- [ ] Controlla tutte le query al database
- [ ] Cerca concatenazione di stringhe con input utente
- [ ] Identifica costruzione dinamica di SQL
- [ ] Verifica l'uso di prepared statements
- [ ] Controlla implementazione validazione input
- [ ] Rivedi gestione errori (non esporre errori DB)
- [ ] Testa con input malevoli

### Checklist Test Black-Box

- [ ] Testa tutti i campi di input
- [ ] Prova apici singoli negli input
- [ ] Testa con logica booleana
- [ ] Tenta injection time-based
- [ ] Controlla parametri URL
- [ ] Testa dati POST
- [ ] Esamina cookie
- [ ] Testa header HTTP

## Esercizio Lab 3.1: Code Review

Identifica le vulnerabilità in questo codice:

```php
<?php
$conn = new mysqli($host, $user, $pass, $db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM utenti WHERE username='$username' AND password='$password'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        header('Location: dashboard.php');
    } else {
        echo "Credenziali non valide!";
    }
}
?>
```

**Vulnerabilità Trovate:**
1. ❌ SQL Injection nel campo username
2. ❌ SQL Injection nel campo password
3. ❌ Hashing MD5 (debole, non salato)
4. ❌ Nessun prepared statement
5. ❌ Nessuna validazione input

## Punti Chiave

- ✅ Concatenazione di stringhe con input utente = vulnerabile
- ✅ Il test single quote è il metodo di rilevamento più veloce
- ✅ I prepared statements prevengono SQL injection
- ✅ La validazione client-side non è sicurezza
- ✅ Non fidarti mai dell'input utente

## Quiz: Capitolo 3

### Domanda 1
Quale input testa per SQL injection?
- A) test@email.com
- B) ' ✅
- C) password123
- D) admin

### Domanda 2
Qual è la migliore difesa?
- A) Filtraggio input
- B) Blacklisting
- C) Prepared statements ✅
- D) Validazione client

### Domanda 3
Perché la validazione client-side è insufficiente?
- A) È lenta
- B) Può essere bypassata ✅
- C) Non è user-friendly
- D) Richiede JavaScript

---

**[← Precedente: Capitolo 2](02-sql-base.md)** | **[Successivo: Capitolo 4 →](04-tecniche-base.md)**