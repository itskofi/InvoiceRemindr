# Cronjob Schnellstart

## 🚀 Automatisches Setup (Empfohlen)

Führen Sie einfach das Setup-Skript aus:

```bash
cd /Users/business/Documents/InvoiceRemindr
./setup-cronjob.sh
```

Das Skript wird:
- ✅ Ihre Installation prüfen
- ✅ Den Laravel Scheduler testen
- ✅ Die richtige Cronjob-Zeile generieren
- ✅ Optional den Cronjob automatisch installieren

---

## 📝 Manuelles Setup

### Schritt 1: Crontab öffnen

```bash
crontab -e
```

### Schritt 2: Folgende Zeile hinzufügen

**Für Laravel Sail (Docker):**
```bash
* * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && ./vendor/bin/sail artisan schedule:run >> /dev/null 2>&1
```

**Für Standard-Installation:**
```bash
* * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && php artisan schedule:run >> /dev/null 2>&1
```

### Schritt 3: Speichern und Beenden

- In vim/vi: `:wq` und Enter
- In nano: Ctrl+X, dann Y, dann Enter

---

## ✅ Überprüfung

### Aktive Cronjobs anzeigen:
```bash
crontab -l
```

### Scheduler-Konfiguration anzeigen:
```bash
cd /Users/business/Documents/InvoiceRemindr/invoiceremindr
./vendor/bin/sail artisan schedule:list
```

Sie sollten sehen:
```
0 */30 * * * * reminders:send .......... Next Due: ...
```

### Manueller Test:
```bash
cd /Users/business/Documents/InvoiceRemindr/invoiceremindr
./vendor/bin/sail artisan reminders:send
```

---

## 📊 Was passiert jetzt?

1. **Jede Minute** führt der Cronjob den Laravel Scheduler aus
2. **Alle 30 Minuten** führt der Scheduler den `reminders:send` Command aus
3. Der Command prüft alle unbezahlten Rechnungen
4. Für Rechnungen mit passendem Tag UND passender Uhrzeit (±30 Min) wird ein Reminder-Job in die Queue gestellt
5. Der Queue Worker (läuft bereits via Docker) verarbeitet die Jobs und versendet die E-Mails

---

## ⏰ Zeitkonfiguration

Die Sendezeit wird in den **Reminder Schedules** konfiguriert:

1. Öffnen Sie InvoiceRemindr im Browser
2. Gehen Sie zu **Reminder Schedules**
3. Erstellen oder bearbeiten Sie einen Schedule
4. Für jeden Offset können Sie die Uhrzeit festlegen (z.B. `09:00`)

**Beispiel:**
- "7 Tage vor Fälligkeit um 09:00 Uhr"
- "Am Fälligkeitstag um 14:00 Uhr"
- "3 Tage überfällig um 10:30 Uhr"

---

## 🔧 Troubleshooting

### Reminder werden nicht versendet?

**Prüfen Sie:**

1. **Läuft der Cronjob?**
   ```bash
   crontab -l
   ```

2. **Läuft der Queue Worker?**
   ```bash
   ./vendor/bin/sail ps
   ```
   Sie sollten den `queue-1` Container sehen.

3. **Gibt es Fehler in den Logs?**
   ```bash
   ./vendor/bin/sail logs queue
   # oder
   tail -f invoiceremindr/storage/logs/laravel.log
   ```

4. **Ist die Zeitzone richtig?**
   Prüfen Sie `invoiceremindr/config/app.php`:
   ```php
   'timezone' => 'Europe/Zurich',
   ```

5. **Sind SMTP-Einstellungen konfiguriert?**
   Gehen Sie zu **Settings** > **SMTP Settings** in der App

### Queue Worker neu starten:
```bash
./vendor/bin/sail restart queue
```

### Scheduler manuell testen:
```bash
./vendor/bin/sail artisan schedule:run
```

---

## 📚 Weitere Informationen

Für detaillierte Informationen siehe:
- **CRONJOB_SETUP.md** - Ausführliche Dokumentation
- **QUEUE_SETUP.md** - Queue-Konfiguration
- **README.md** - Allgemeine Projektdokumentation

---

## 🎉 Fertig!

Ihr automatisches Reminder-System ist jetzt eingerichtet und läuft!

Die Mahnungen werden automatisch zum konfigurierten Zeitpunkt versendet. 🚀

