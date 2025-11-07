# 🇮🇹 SQLInjection Academy - Versione Italiana

<div align="center">

![SQL Injection](https://img.shields.io/badge/Topic-SQL%20Injection-e74c3c)
![Educativo](https://img.shields.io/badge/Scopo-Educativo-27ae60)
![License](https://img.shields.io/badge/License-MIT-3498db)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?logo=mysql)

**Impara la SQL Injection Attraverso la Pratica**

*Piattaforma di apprendimento completa con pagine di login vulnerabili, laboratori interattivi e tutorial di sicurezza per l'educazione all'ethical hacking.*

</div>

---

## 👁️ Panoramica

SQLInjection Academy è una piattaforma educativa completa progettata per insegnare le vulnerabilità SQL injection attraverso esperienza pratica. Questa repository contiene:

- **Pagina Login PHP Vulnerabile** - Intenzionalmente insicura per apprendimento
- **Pagina Login PHP Sicura** - Implementazione best practices
- **Materiale Corso Completo** - 5 capitoli che coprono dalla teoria alle tecniche avanzate
- **Laboratori Interattivi** - Esercizi pratici con codice reale

## ✨ Caratteristiche

### 📚 Curriculum Completo
- Dalle basi alle tecniche SQL injection avanzate
- Teoria supportata da esempi pratici
- Quiz ed esercizi di laboratorio
- Scenari di attacco del mondo reale

### 🛡️ Apprendimento Pratico
- Implementazioni login vulnerabili e sicure live
- Confronto codice fianco a fianco
- Setup e configurazione database
- Guide exploitation passo-passo

## 🚀 Avvio Rapido

### Prerequisiti

```bash
# Richiesto
- PHP 7.4 o superiore
- MySQL 8.0 o MariaDB 10.3+
- Web server (Apache/Nginx) o XAMPP/MAMP
```

### Installazione

1. **Clona la repository**
```bash
git clone https://github.com/Chrxstxqn/SQLInjection-Academy-IT.git
cd SQLInjection-Academy-IT
```

2. **Configura database**
```bash
# Modifica config/database.php con le tue credenziali MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sqli_academy_it');
```

3. **Setup database**
```bash
# Visita la pagina setup nel browser
http://localhost/SQLInjection-Academy-IT/setup/install.php
```

4. **Verifica installazione**
```bash
# Apri homepage
http://localhost/SQLInjection-Academy-IT/
```

### Test Rapido

**Prova Login Vulnerabile:**
```
URL: http://localhost/SQLInjection-Academy-IT/vulnerabile/login.php
Username: admin' --
Password: (qualsiasi)
Risultato: ✅ Autenticazione bypassata!
```

**Prova Login Sicuro:**
```
URL: http://localhost/SQLInjection-Academy-IT/sicuro/login.php
Username: admin
Password: admin123
Risultato: ✅ Autenticazione corretta
```

## 📚 Contenuti Corso

### [Capitolo 1: Introduzione alla SQL Injection](corso/01-introduzione.md)
- Cos'è la SQL Injection?
- Impatto reale e violazioni famose
- Classifica OWASP Top 10
- Considerazioni etiche e avvertenze legali

### [Capitolo 2: Ripasso SQL Base](corso/02-sql-base.md)
- Fondamenti SQL (SELECT, WHERE, UNION)
- Commenti SQL (--, #, /* */)
- Operatori e manipolazione stringhe
- Information schema

### [Capitolo 3: Identificazione Vulnerabilità](corso/03-identificazione-vulnerabilita.md)
- Riconoscere pattern codice vulnerabile
- Pericoli concatenazione stringhe
- Metodologie di testing
- Confronto codice vulnerabile vs sicuro

### [Capitolo 4: Tecniche SQL Injection Base](corso/04-tecniche-base.md)
- Metodi bypass autenticazione
- Exploitation basata su commenti
- Attacchi basati su OR
- Estrazione dati basata su UNION
- Scenari mondo reale

### [Capitolo 5: Meccanismi di Difesa](corso/05-meccanismi-difesa.md)
- Prepared statements (standard d'oro)
- Strategie validazione input
- Principio minimo privilegio
- Best practices gestione errori
- Implementazione sicura completa

## 🔑 Credenziali Demo

| Username | Password | Ruolo |
|----------|----------|------|
| admin | admin123 | admin |
| mario_rossi | password123 | utente |
| laura_bianchi | laura2024 | utente |
| giuseppe_verdi | sicuro456 | utente |
| francesca_neri | francesca789 | moderatore |

## ⚠️ Disclaimer Legale

### 🚨 IMPORTANTE: LEGGI PRIMA DELL'USO

**Questa repository è SOLO per SCOPO EDUCATIVO.**

Il codice in questa repository è intenzionalmente vulnerabile per scopi di apprendimento. Devi:

- ❌ **MAI** utilizzare queste tecniche su sistemi che non possiedi
- ❌ **MAI** testare senza permesso scritto esplicito
- ❌ **MAI** utilizzare per scopi malevoli
- ✅ **SEMPRE** praticare in ambienti di laboratorio isolati
- ✅ **SEMPRE** seguire le linee guida ethical hacking
- ✅ **SEMPRE** rispettare la legge

**L'accesso non autorizzato a sistemi informatici è illegale e punibile per legge.**

## 👥 Contributi

I contributi sono benvenuti! Ecco come:

1. **Forka la repository**
2. **Crea un branch feature** (`git checkout -b feature/nuovo-capitolo`)
3. **Fai le tue modifiche**
4. **Commit con messaggi chiari** (`git commit -m "Aggiungi: Capitolo 6"`)
5. **Push al tuo fork** (`git push origin feature/nuovo-capitolo`)
6. **Apri una Pull Request**

## 📝 Licenza

Questo progetto è rilasciato sotto Licenza MIT - vedi il file [LICENSE](LICENSE) per i dettagli.

## 👨‍💻 Autore

**Christian Schito** ([@Chrxstxqn](https://github.com/Chrxstxqn))

- 🚀 Sviluppatore Flutter & TypeScript
- 🔐 Appassionato di Cybersecurity
- 🎓 Educatore & Contributore Open Source

## ⭐ Supporto

Se trovi utile questo progetto:
- ⭐ Metti una stella a questa repository
- 👁️ Watch per aggiornamenti
- 💌 Condividi con altri
- 🐛 Segnala problemi
- 💡 Suggerisci miglioramenti

---

<div align="center">

**Costruito con ❤️ per l'Educazione alla Sicurezza**

[Segnala Bug](https://github.com/Chrxstxqn/SQLInjection-Academy-IT/issues) · [Richiedi Feature](https://github.com/Chrxstxqn/SQLInjection-Academy-IT/issues)

</div>