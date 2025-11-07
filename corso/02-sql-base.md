# 📘 Capitolo 2: Ripasso SQL Base

## Fondamenti SQL

Prima di immergerci nella SQL injection, rivediamo i concetti SQL essenziali.

## Comandi SQL Base

### Istruzione SELECT
```sql
-- Recupera tutte le colonne
SELECT * FROM utenti;

-- Recupera colonne specifiche
SELECT username, email FROM utenti;

-- Con condizione
SELECT * FROM utenti WHERE id = 1;
```

### Clausola WHERE
```sql
-- Uguaglianza
SELECT * FROM utenti WHERE username = 'admin';

-- Condizioni multiple (AND)
SELECT * FROM utenti WHERE username = 'admin' AND ruolo = 'admin';

-- Condizioni multiple (OR)
SELECT * FROM utenti WHERE ruolo = 'admin' OR ruolo = 'moderatore';

-- Operatore LIKE
SELECT * FROM utenti WHERE email LIKE '%@gmail.com';
```

### Istruzione INSERT
```sql
INSERT INTO utenti (username, password, email) 
VALUES ('nuovoutente', 'pass123', 'utente@example.com');
```

### Istruzione UPDATE
```sql
UPDATE utenti 
SET email = 'nuovaemail@example.com' 
WHERE username = 'admin';
```

### Istruzione DELETE
```sql
DELETE FROM utenti WHERE id = 5;
```

## Commenti SQL

I commenti sono cruciali per gli attacchi SQL injection:

### Commenti Single-line
```sql
-- Questo è un commento
SELECT * FROM utenti; -- Commento inline
```

### Commenti Multi-line
```sql
/* Questo è un
   commento
   multi-riga */
SELECT * FROM utenti;
```

### Commenti Hash (MySQL)
```sql
# Anche questo è un commento in MySQL
SELECT * FROM utenti;
```

## Operatori SQL

### Operatori di Confronto
```sql
=   -- Uguale
!=  -- Diverso
<>  -- Diverso (alternativo)
>   -- Maggiore di
<   -- Minore di
>=  -- Maggiore o uguale
<=  -- Minore o uguale
```

### Operatori Logici
```sql
AND  -- Entrambe le condizioni devono essere vere
OR   -- Almeno una condizione deve essere vera
NOT  -- Nega una condizione
```

### Operatori Speciali
```sql
IN     -- Corrisponde a qualsiasi valore in una lista
LIKE   -- Pattern matching
BETWEEN -- Controllo intervallo
IS NULL -- Controlla valori NULL
```

## Manipolazione Stringhe

### Concatenazione
```sql
-- MySQL
SELECT CONCAT(username, '@', dominio) FROM utenti;

-- SQL Server
SELECT username + '@' + dominio FROM utenti;

-- PostgreSQL
SELECT username || '@' || dominio FROM utenti;
```

### Funzioni Stringa
```sql
-- Lunghezza
SELECT LENGTH(username) FROM utenti;

-- Sottostringa
SELECT SUBSTRING(email, 1, 5) FROM utenti;

-- Maiuscolo/Minuscolo
SELECT UPPER(username) FROM utenti;
SELECT LOWER(email) FROM utenti;
```

## Operatore UNION

Combina risultati da più istruzioni SELECT:

```sql
SELECT username FROM utenti
UNION
SELECT email FROM clienti;
```

**Requisiti:**
- Stesso numero di colonne
- Tipi di dati compatibili
- L'ordine delle colonne conta

## Information Schema Database

### MySQL Information Schema
```sql
-- Lista tutti i database
SELECT schema_name FROM information_schema.schemata;

-- Lista tutte le tabelle
SELECT table_name FROM information_schema.tables 
WHERE table_schema = 'nome_database';

-- Lista tutte le colonne
SELECT column_name FROM information_schema.columns 
WHERE table_name = 'utenti';
```

## Contesto SQL Injection

### Come i Commenti Rompono le Query

**Query originale:**
```sql
SELECT * FROM utenti WHERE username='INPUT1' AND password='INPUT2'
```

**Attacco con commento:**
```
INPUT1: admin' --
```

**Query risultante:**
```sql
SELECT * FROM utenti WHERE username='admin' -- ' AND password='INPUT2'
```

### Come le Condizioni OR Bypassano l'Autenticazione

**Attacco con OR:**
```
INPUT1: ' OR '1'='1
```

**Query risultante:**
```sql
SELECT * FROM utenti WHERE username='' OR '1'='1' AND password='INPUT2'
```

Poiché `'1'='1'` è sempre vero, la query restituisce tutti gli utenti!

## Esercizi Pratici

### Esercizio 2.1: Query Base
Scrivi query SQL per i seguenti casi:

1. Seleziona tutti gli utenti con ruolo 'admin'
2. Trova utenti la cui email contiene 'gmail'
3. Conta il numero totale di utenti
4. Ottieni i 5 utenti creati più recentemente

**Soluzioni:**
```sql
-- 1.
SELECT * FROM utenti WHERE ruolo = 'admin';

-- 2.
SELECT * FROM utenti WHERE email LIKE '%gmail%';

-- 3.
SELECT COUNT(*) FROM utenti;

-- 4.
SELECT * FROM utenti ORDER BY creato_il DESC LIMIT 5;
```

### Esercizio 2.2: Comprensione Commenti
Cosa restituiranno queste query?

```sql
-- Query 1
SELECT * FROM utenti WHERE username='admin' -- AND password='sbagliata';

-- Query 2
SELECT * FROM utenti WHERE username='admin' /* AND password='sbagliata' */;

-- Query 3
SELECT * FROM utenti WHERE username='admin' # AND password='sbagliata';
```

**Risposta:** Tutte e tre le query restituiscono l'utente admin perché il controllo della password è commentato!

## Punti Chiave

- ✅ I commenti SQL (`--`, `#`, `/* */`) possono terminare le query prematuramente
- ✅ Le condizioni OR possono bypassare la logica di autenticazione
- ✅ UNION può combinare dati da tabelle diverse
- ✅ Information schema rivela la struttura del database
- ✅ La concatenazione di stringhe varia per tipo di database

## Quiz: Capitolo 2

### Domanda 1
Quale sintassi di commento SQL funziona in MySQL?
- A) // 
- B) -- ✅
- C) %%
- D) ##

### Domanda 2
Cosa richiede UNION?
- A) Stesso numero di colonne ✅
- B) Stessi nomi di tabella
- C) Stesso database
- D) Accesso amministratore

### Domanda 3
A cosa corrisponde `'1'='1'`?
- A) Errore
- B) Falso
- C) Vero ✅
- D) NULL

---

**[← Precedente: Capitolo 1](01-introduzione.md)** | **[Successivo: Capitolo 3 →](03-identificazione-vulnerabilita.md)**