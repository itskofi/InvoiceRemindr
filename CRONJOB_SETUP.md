# Cronjob Setup für automatische Reminder

Dieses Dokument beschreibt, wie Sie den automatischen Versand von Zahlungserinnerungen einrichten.

## Übersicht

Der Reminder-Service verwendet den Laravel Command `reminders:send`, der regelmäßig ausgeführt werden muss, um Mahnungen zum richtigen Zeitpunkt zu versenden.

**Empfehlung:** Führen Sie den Command alle 30 Minuten aus, um eine Toleranz von ±30 Minuten zur konfigurierten Sendezeit zu ermöglichen.

## Option 1: Laravel Scheduler (Empfohlen)

Laravel bietet einen eingebauten Scheduler, der die Verwaltung von wiederkehrenden Aufgaben vereinfacht.

### Schritt 1: Scheduler in Kernel registrieren

Die Datei `app/Console/Kernel.php` sollte bereits existieren. Öffnen Sie sie und fügen Sie den Scheduler hinzu:

```php
<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Reminder-Command alle 30 Minuten ausführen
        $schedule->command('reminders:send')
            ->everyThirtyMinutes()
            ->withoutOverlapping()
            ->runInBackground();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
```

### Schritt 2: System-Cronjob einrichten

Jetzt müssen Sie nur **einen** Cronjob im System einrichten, der den Laravel Scheduler startet:

#### Für Laravel Sail (Docker):

1. Öffnen Sie die Crontab des Host-Systems:
```bash
crontab -e
```

2. Fügen Sie diese Zeile hinzu:
```bash
* * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && ./vendor/bin/sail artisan schedule:run >> /dev/null 2>&1
```

**Oder** führen Sie den Scheduler im Container aus:

1. Verbinden Sie sich mit dem Container:
```bash
./vendor/bin/sail shell
```

2. Im Container, öffnen Sie die Crontab:
```bash
crontab -e
```

3. Fügen Sie hinzu:
```bash
* * * * * cd /var/www/html && php artisan schedule:run >> /dev/null 2>&1
```

### Schritt 3: Queue Worker einrichten

Da die Reminders als Jobs in die Queue gestellt werden, stellen Sie sicher, dass der Queue Worker läuft:

```bash
./vendor/bin/sail artisan queue:work --daemon
```

**Hinweis:** Der Queue Worker läuft bereits automatisch über die `docker-compose.yaml` Konfiguration.

---

## Option 2: Direkter Cronjob (Alternative)

Falls Sie den Laravel Scheduler nicht verwenden möchten, können Sie den Command direkt als Cronjob ausführen.

### Für Laravel Sail (Docker):

```bash
crontab -e
```

Fügen Sie hinzu:
```bash
# Reminder-Command alle 30 Minuten ausführen
*/30 * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && ./vendor/bin/sail artisan reminders:send >> /dev/null 2>&1
```

### Für Produktions-Server (ohne Docker):

```bash
crontab -e
```

Fügen Sie hinzu:
```bash
# Reminder-Command alle 30 Minuten ausführen
*/30 * * * * cd /pfad/zu/InvoiceRemindr/invoiceremindr && php artisan reminders:send >> /dev/null 2>&1
```

---

## Cronjob-Konfigurationen

### Verschiedene Zeitintervalle

Je nach Anforderung können Sie verschiedene Intervalle verwenden:

```bash
# Jede Stunde
0 * * * * cd /pfad && ./vendor/bin/sail artisan reminders:send

# Alle 30 Minuten (empfohlen)
*/30 * * * * cd /pfad && ./vendor/bin/sail artisan reminders:send

# Alle 15 Minuten (für präzisere Zeitsteuerung)
*/15 * * * * cd /pfad && ./vendor/bin/sail artisan reminders:send

# Nur zu Geschäftszeiten (8:00-18:00, Mo-Fr)
*/30 8-18 * * 1-5 cd /pfad && ./vendor/bin/sail artisan reminders:send
```

### Mit Logging

Für Debugging können Sie die Ausgabe in eine Log-Datei umleiten:

```bash
*/30 * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && ./vendor/bin/sail artisan reminders:send >> /Users/business/Documents/InvoiceRemindr/cronjob.log 2>&1
```

---

## Überprüfung

### Cronjob-Status prüfen

Listen Sie alle aktiven Cronjobs auf:
```bash
crontab -l
```

### Manueller Test

Testen Sie den Command manuell:
```bash
cd /Users/business/Documents/InvoiceRemindr/invoiceremindr
./vendor/bin/sail artisan reminders:send
```

### Laravel Scheduler testen

```bash
# Scheduler ohne tatsächliche Ausführung anzeigen
./vendor/bin/sail artisan schedule:list

# Scheduler manuell ausführen
./vendor/bin/sail artisan schedule:run
```

### Logs überprüfen

Prüfen Sie die Laravel Logs:
```bash
./vendor/bin/sail artisan tail
# oder
tail -f storage/logs/laravel.log
```

---

## Produktions-Setup

### Supervisor für Queue Worker (Empfohlen)

Auf Produktionsservern sollten Sie Supervisor verwenden, um den Queue Worker dauerhaft laufen zu lassen.

**Supervisor Konfiguration** (`/etc/supervisor/conf.d/invoiceremindr-worker.conf`):

```ini
[program:invoiceremindr-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /pfad/zu/invoiceremindr/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/pfad/zu/invoiceremindr/storage/logs/worker.log
stopwaitsecs=3600
```

Nach der Konfiguration:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start invoiceremindr-worker:*
```

---

## Zeitzone beachten

Stellen Sie sicher, dass die Zeitzone in `config/app.php` korrekt eingestellt ist:

```php
'timezone' => 'Europe/Zurich', // oder 'Europe/Berlin', 'Europe/Vienna'
```

Die Uhrzeit in den Reminder-Schedules wird in dieser Zeitzone interpretiert.

---

## Troubleshooting

### Problem: Cronjob läuft nicht

**Lösung 1:** Prüfen Sie die Berechtigung:
```bash
ls -la /Users/business/Documents/InvoiceRemindr/invoiceremindr/artisan
chmod +x /Users/business/Documents/InvoiceRemindr/invoiceremindr/artisan
```

**Lösung 2:** Verwenden Sie absolute Pfade im Cronjob

**Lösung 3:** Prüfen Sie Cron-Logs:
```bash
# macOS
tail -f /var/log/system.log | grep cron

# Linux
tail -f /var/log/syslog | grep CRON
```

### Problem: Jobs werden nicht verarbeitet

Prüfen Sie ob der Queue Worker läuft:
```bash
./vendor/bin/sail ps
```

Wenn nicht, starten Sie ihn neu:
```bash
./vendor/bin/sail restart queue
```

### Problem: Reminder werden zur falschen Zeit gesendet

- Überprüfen Sie die Zeitzone in `config/app.php`
- Überprüfen Sie die System-Zeit: `date`
- Prüfen Sie die `send_time` Werte in der Datenbank

---

## Best Practices

1. ✅ **Laravel Scheduler verwenden** - Einfacher zu verwalten als mehrere Cronjobs
2. ✅ **Queue Worker mit Supervisor** - Automatischer Neustart bei Fehlern
3. ✅ **Monitoring einrichten** - Benachrichtigungen bei Fehlern
4. ✅ **Logs regelmäßig prüfen** - Frühzeitige Fehlererkennung
5. ✅ **Backup-Strategie** - Regelmäßige Datenbank-Backups

---

## Zusammenfassung

**Minimale Einrichtung:**
```bash
# 1. Scheduler im System aktivieren (nur einmal)
crontab -e
# Zeile hinzufügen:
* * * * * cd /Users/business/Documents/InvoiceRemindr/invoiceremindr && ./vendor/bin/sail artisan schedule:run >> /dev/null 2>&1

# 2. Queue Worker läuft bereits via docker-compose.yaml
# (Nichts zu tun)

# 3. Fertig!
```

Der Scheduler kümmert sich dann automatisch um den `reminders:send` Command alle 30 Minuten.

