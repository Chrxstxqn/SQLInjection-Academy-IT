# 🎓 Capitolo 1: Introduzione alla SQL Injection

## Cos'è la SQL Injection?

La SQL Injection (SQLi) è una **tecnica di code injection** che sfrutta vulnerabilità di sicurezza nel livello database di un'applicazione. Gli attaccanti possono inserire istruzioni SQL malevole nei campi di input, manipolando il database backend.

## Perché Studiare la SQL Injection?

1. **Consapevolezza della Sicurezza**: Comprendere le vulnerabilità aiuta a costruire applicazioni sicure
2. **Ethical Hacking**: Competenza essenziale per penetration tester e ricercatori di sicurezza
3. **Impatto Reale**: SQLi è costantemente classificata tra le prime 10 vulnerabilità OWASP
4. **Sviluppo Carriera**: Alta domanda di professionisti della cybersecurity

## Come Funziona la SQL Injection

### Esempio di Query Normale
```sql
SELECT * FROM utenti WHERE username='admin' AND password='password123'
```

### Codice Vulnerabile
```php
$query = "SELECT * FROM utenti WHERE username='$username' AND password='$password'";
```

### Attacco SQL Injection
Se un attaccante inserisce: `admin' --` come username

La query diventa:
```sql
SELECT * FROM utenti WHERE username='admin' -- ' AND password='password123'
```

Il `--` commenta il resto della query, bypassando la verifica della password!

## Tipi di SQL Injection

### 1. 🟢 In-Band SQLi (Classica)
- Error-based SQLi
- Union-based SQLi

### 2. 🟡 Inferential SQLi (Blind)
- Boolean-based Blind SQLi
- Time-based Blind SQLi

### 3. 🔴 Out-of-Band SQLi
- Esfiltrazione DNS
- Richieste HTTP

## Impatto nel Mondo Reale

### Attacchi Famosi di SQL Injection

**2008 - Heartland Payment Systems**
- 134 milioni di carte di credito rubate
- $140 milioni di danni

**2011 - Sony PlayStation Network**
- 77 milioni di account compromessi
- Network offline per 23 giorni

**2012 - Yahoo Voices**
- 450.000 password trapelate
- Password archiviate in testo semplice

**2017 - Equifax**
- 147 milioni di persone colpite
- Informazioni creditizie esposte

## OWASP Top 10 (2021)

La SQL Injection rientra in **A03:2021 – Injection**

Classifica: **#3** rischio di sicurezza più critico per applicazioni web

## Obiettivi di Apprendimento

Alla fine di questo corso, saprai:

- ✅ Comprendere le vulnerabilità SQL injection
- ✅ Identificare pattern di codice vulnerabile
- ✅ Eseguire attacchi SQL injection base (in ambienti controllati)
- ✅ Implementare pratiche di programmazione sicure
- ✅ Utilizzare prepared statements e query parametrizzate
- ✅ Applicare validazione e sanitizzazione degli input

## Prerequisiti

- Comprensione base di SQL
- Familiarità con PHP o qualsiasi linguaggio backend
- Comprensione delle richieste HTTP
- Conoscenza base della riga di comando

## Considerazioni Etiche

### ⚠️ Avvertenza Legale

**Testa solo sistemi di tua proprietà o per i quali hai permesso esplicito!**

- L'accesso non autorizzato è **ILLEGALE**
- Ottieni sempre permesso scritto
- Usa solo in ambienti di laboratorio controllati
- Segui pratiche di disclosure responsabile

### Codice Etico

1. **Rispetta la Privacy**: Non accedere o condividere mai dati non autorizzati
2. **Ottieni Permesso**: Ottieni sempre autorizzazione esplicita
3. **Non Danneggiare**: Non danneggiare sistemi o dati
4. **Disclosure Responsabile**: Segnala le vulnerabilità correttamente
5. **Apprendimento Continuo**: Rimani aggiornato sulle best practices di sicurezza

## Struttura del Corso

```
Capitolo 1: Introduzione (Sei qui)
Capitolo 2: Ripasso SQL Base
Capitolo 3: Identificazione Vulnerabilità
Capitolo 4: Tecniche SQL Injection Base
Capitolo 5: SQL Injection Avanzata
Capitolo 6: Blind SQL Injection
Capitolo 7: Meccanismi di Difesa
Capitolo 8: Pratiche di Programmazione Sicure
Capitolo 9: Strumenti di Testing Automatizzati
Capitolo 10: Scenari del Mondo Reale
```

## Prossimi Passi

Continua con **[Capitolo 2: Ripasso SQL Base](02-sql-base.md)**

---

## Quiz: Capitolo 1

### Domanda 1
Cosa sfrutta la SQL Injection?
- A) Protocolli di rete
- B) Vulnerabilità del livello database ✅
- C) Difetti del sistema operativo
- D) Sicurezza del browser

### Domanda 2
Cosa fa `--` in SQL?
- A) Divide numeri
- B) Commenta il codice ✅
- C) Sottrae valori
- D) Concatena stringhe

### Domanda 3
Qual è la difesa più efficace contro la SQL Injection?
- A) Solo validazione input
- B) Prepared statements ✅
- C) Nascondere messaggi di errore
- D) Usare password complesse

### Domanda 4
Qual è il requisito legale per testare SQL injection?
- A) Basta stare attenti
- B) Usare una VPN
- C) Ottenere permesso scritto esplicito ✅
- D) Nessun requisito

---

**[Continua al Capitolo 2 →](02-sql-base.md)**